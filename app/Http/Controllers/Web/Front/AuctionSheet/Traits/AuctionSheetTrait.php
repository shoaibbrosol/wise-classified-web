<?php


namespace App\Http\Controllers\Web\Front\AuctionSheet\Traits;


use App\Models\AuctionSheet;
use App\Models\AuctionSheetDetail;
use Barryvdh\DomPDF\Facade\Pdf;
use Dompdf\Exception;
use GuzzleHttp\Client;
use GuzzleHttp\Psr7\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

trait AuctionSheetTrait
{
    public function findOrCreateAuctionSheetReport(string $chassis_no, ?string $auction_id = null)
    {
        //$auctionSheetDetail = $this->checkIfAuctionSheetReportAlreadyExists($chassis_no);
        $auctionSheet = AuctionSheet::where('chassis_number',$chassis_no)->first();
        if (!$auctionSheet) {
            try {
                $data = $this->requestAuctionSheet($auction_id);
                $data = $this->downloadImageFromUrl($data,$auction_id);

                $chassisNumberFromReport = isset($data['data'][0]['chassis_number'])&&$data['data'][0]['chassis_number']!='' ?$data['data'][0]['chassis_number']: $chassis_no;
                $auctionSheet = new AuctionSheet();
                $auctionSheet->auction_id = $auction_id;
                $auctionSheet->chassis_number = $chassisNumberFromReport;
                $auctionSheet->dpf_path = "/";
                $auctionSheet->report_data = json_encode($data);
                $auctionSheet->save();
                return $auctionSheet;
            } catch (\Exception $e) {
                throw new \Exception($e->getMessage());
            }
        }
        return $auctionSheet;
    }
    public function downloadImageFromUrl($data,$auction_id)
    {
        $dir = public_path("auction-sheets/{$auction_id}");
        if (!File::exists($dir)) {
            File::makeDirectory($dir, 0775, true);
        }
        foreach ($data['data'][0]['images'] as $index => $image){
            if ($image){
            $base = basename($image);
            $ext = pathinfo($base, PATHINFO_EXTENSION);
            if (!$ext) $base .= '.jpg';
            $fileName =Str::uuid().'-'.$base.$ext;
            try {
                $bin = @file_get_contents($image);
                if ($bin === false) continue;

                File::put($dir . DIRECTORY_SEPARATOR . $fileName, $bin);
                $data['data'][0]['images'][$index] = "/auction-sheets/{$auction_id}/{$fileName}";
            }catch (\Exception $e){
                activity('Auction download image')
                    ->withProperties([
                        'message' => $e->getMessage()
                    ])
                    ->log("Auction download image");
                continue;
            }
            }
        }
       return $data;
    }
    public function checkIfAuctionSheetReportAlreadyExists($chassis_no, $auction_id_no = null,$userId=null)
    {
        return AuctionSheetDetail::where('chassis_number', $chassis_no)
            ->when(!is_null($userId), function ($query) use ($userId) {
                $query->where('user_id', $userId);
            })
            ->whereHas('auctionSheet', function ($query) use ($auction_id_no) {
                $query->when(!is_null($auction_id_no), function ($q) use ($auction_id_no) {
                    $q->where('auction_id', $auction_id_no);
                });
            })
            ->with('auctionSheet')
            ->first();
    }
    public function requestAuctionSheet($auction_id)
    {
        try {
            $client = new Client();
            $headers = [
                'Aleado-Api-User-Id' => 'wisewheels',
                'Aleado-Api-Key' => 'xuR5Oe5alaDcqOqmHS5xubGxkqFWyD9F'
            ];
            $request = new Request('GET', 'https://api.aleado.com/stats/v1/lot-info?id=' . $auction_id, $headers);
            $response = $client->sendAsync($request)->wait();

            return json_decode($response->getBody(), true);
        } catch (\GuzzleHttp\Exception\ClientException $e) {
            $response = $e->getResponse();
            $statusCode = $response->getStatusCode();
            $body = json_decode($response->getBody(), true);

            if ($statusCode == 422) {
                // Extract message from response body
                $errorMessage = $body['error']['message'] ?? 'Unprocessable entity';
                throw new \Exception("API Error: $errorMessage");
            }

            throw new \Exception("Unexpected Error: " . $e->getMessage());
        } catch (\Exception $e) {
            throw new \Exception(exception_handler($e));
        }


    }
    public function generateAuctionPDF($chassis_no, $auction_id)
    {
        $auctionSheetDetail = $this->checkIfAuctionSheetReportAlreadyExists($chassis_no, $auction_id);

        if ($auctionSheetDetail && $auctionSheetDetail->auctionSheet) {
            $auctionSheet = $auctionSheetDetail->auctionSheet;
        } else {
            $auctionSheet = $this->findOrCreateAuctionSheetReport($chassis_no, $auction_id);
        }

        if (!$auctionSheet) {
            abort(404, 'Auction Sheet not found.');
        }

        $data = json_decode($auctionSheet->report_data);

        foreach ($data->data[0]->images as $key => $imageUrl) {
            $imageData = @file_get_contents($imageUrl);
            if ($imageData) {
                $data->data[0]->images[$key] = 'data:image/jpeg;base64,' . base64_encode($imageData);
            }
        }

        // $pdf = PDF::loadView('front.auctionsheet.auction-report-pdf', ['data' => $data]);
        return view('front.auctionsheet.auction-report-pdf', ['data' => $data,'chassis_no'=>$chassis_no]);

        // $fileName = 'auction-sheet-' . $chassis_no . '.pdf';
        // return $pdf->download($fileName);
    }

    public function getLotOfAuctionSheets(string $chassis_no)
    {

        try {
            $client = new Client();
            $headers = [
                'Aleado-Api-User-Id' => 'wisewheels',
                'Aleado-Api-Key' => 'xuR5Oe5alaDcqOqmHS5xubGxkqFWyD9F'
            ];
            $request = new Request('GET', 'https://api.aleado.com/stats/v1/chassis-info?chassis_number=' . $chassis_no, $headers);
            $response = $client->sendAsync($request)->wait();
            return $this->filterAuctionLot(json_decode($response->getBody(), true),$chassis_no);
        } catch (\GuzzleHttp\Exception\ClientException $e) {

            $response = $e->getResponse();
            $statusCode = $response->getStatusCode();
            $body = json_decode($response->getBody(), true);
            if ($statusCode == 422) {

                return [
                    'error' => true,
                    'message' => $body['error']['message'] ?? 'Invalid chassis number. Please check and try again.',
                    'data' => []
                ];
            }

            if ($statusCode == 402) {
                return [
                    'error' => true,
                    'message' => 'Service is currently unavailable. Please contact our helpline at 042 1111 09473 to get your auction sheet report.',
                    'popup' => true,
                    'data' => []
                ];
            }

            throw new \Exception("Unexpected Error: " . $e->getMessage());
        } catch (\Exception $e) {


            throw new \Exception(exception_handler($e));
        }
    }

    private function filterAuctionLot($auctionLot,$chassis_nu) {

        if (empty($auctionLot) || !is_array($auctionLot) || !isset($auctionLot['data'])) {
            throw new Exception("Unexpected Error");
        }
        if(count($auctionLot['data'])>0){
            $firstLot = $auctionLot['data'][0];
            $validTypes = ['exact', 'manual', 'recognized'];
            if (in_array($firstLot['type'], $validTypes) && $firstLot['diff'] == 0) {
                return ['status' => 'success', 'data' => [$firstLot],'error'=>[]];
            }
            DB::table('not_found_auction_sheets')
                ->insert([
                    'auth_user_id'=>auth()->user()->id,
                    'chassis_no'=>$chassis_nu,
                    'data'=>json_encode($firstLot),
                    'created_at'=>now(),
                    'updated_at'=>now(),
                ]);
        }
        return [
            'error' => true,
            'message' => 'Chassis number not found',
            'popup' => true,
            'data' => []
        ];
    }


}