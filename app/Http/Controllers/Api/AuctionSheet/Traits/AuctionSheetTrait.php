<?php


namespace App\Http\Controllers\Api\AuctionSheet\Traits;


use App\Classes\JazzCash;
use App\Mail\AuctionSheetMail;
use App\Models\AuctionSheet;
use App\Models\AuctionSheetDetail;
use App\Models\AuctionSheetQuota;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Dompdf\Exception;
use GuzzleHttp\Client;
use GuzzleHttp\Psr7\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

trait AuctionSheetTrait
{

    public function checkIfAuctionSheetReportAlreadyExists($chassis_no, $auction_id = null)
    {
        return AuctionSheetDetail::where('chassis_number', '=', $chassis_no)
            ->whereHas('auctionSheet')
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


    public function useQuota($quotaId,$sheetId)
    {
        try {
            $quota = AuctionSheetQuota::find($quotaId);
//            dd($quota->quota);
            if($quota->quota==0)
            {
                return false;
            }
            $params['transaction_number'] = $quota->transaction_number;
            $params['payment_method'] = $quota->payment_method;
            $params['payment_status'] = 'paid';
            $params['auction_sheet_quota_id'] = $quota->id;

            AuctionSheetDetail::where('id', $sheetId)->update($params);
            //$quota->decrement('quota');
            return "true";
        } catch (\Exception $e) {
            //return $e->getMessage();
            return false;
        }
    }

    public function jazzCash($transactionId, $amount, $request)
    {

        try {
            $jazz = new JazzCash();
            $response = $jazz->createTransaction($request->number, $request->cnic, $amount, $transactionId, $transactionId);
            $responseArray = json_decode(json_encode($response), true);
            $jazzCashResponseJson = json_encode($responseArray);

            if ($response->pp_ResponseCode == '000' && $response->pp_TxnRefNo) {
                $captureResponse = $jazz->capturePayment($response->pp_TxnRefNo);
                if ($captureResponse->pp_ResponseCode == '000') {
                    $Params['transaction_number'] = $response->pp_TxnRefNo;
                    $Params['payment_status'] = 'paid';
                    $Params['jazzcash_response'] = $jazzCashResponseJson;
                    AuctionSheetDetail::where('transaction_id', $transactionId)->update($Params);

                    $auctionDetail = AuctionSheetDetail::where('transaction_id', $transactionId)->first();
                    if ($auctionDetail) {
                        $auctionSheet = AuctionSheet::find($auctionDetail->auction_sheet_id);
                        if ($auctionSheet) {
                            $emailData = [
                                'name' => $auctionDetail->name,
                                'email' => $auctionDetail->email,
                                'id' => $auctionSheet->auction_id,
                                'chassis_number' => $auctionSheet->chassis_number
                            ];

                            try {
                                Mail::to($emailData['email'])->send(new AuctionSheetMail($emailData));
                            } catch (\Exception $e) {
                                Log::error('Email sending failed: ' . $e->getMessage());
                            }
                        }
                    }
                    return response()->json([
                        'success'=>true,
                        'message'=>$response,
                    ]);
                } else {
                    AuctionSheetDetail::where('transaction_id', $transactionId)->update([
                        'payment_status' => 'fail',
                        'jazzcash_response' => $jazzCashResponseJson,
                    ]);
                    return $response->pp_ResponseMessage;
                }
            } else {
                AuctionSheetDetail::where('transaction_id', $transactionId)->update([
                    'payment_status' => 'fail',
                    'jazzcash_response' => $jazzCashResponseJson,
                ]);
                return $response->pp_ResponseMessage;
            }
        } catch (\Exception $e) {

            return $e->getMessage();
        }

    }

    public function findOrCreateAuctionSheetReport(string $chassis_no, ?string $auction_id = null)
    {
        //$auctionSheetDetail = $this->checkIfAuctionSheetReportAlreadyExists($chassis_no);
        $auctionSheet = AuctionSheet::where('chassis_number',$chassis_no)->first();
        if (!$auctionSheet) {
            try {
                $data = $this->requestAuctionSheet($auction_id);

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

    public function sendSms($name, $number)
    {
        try {
            $number = preg_replace('/^(920|0|92)/', '', $number);
            $sendsms = 'Dear ' . $name . ',Your payment has been successfully verified. Thank you for using wisewheels';
            $key = '7f1941e77f2336913111bc4ac9ce17af';
            $sender = 'Wise Market';
            $url = 'https://bsms.its.com.pk/api.php?key=' . $key . '&receiver=92' . $number . '&sender=' . $sender . '&message=' . $sendsms .
                '&response_type=json';
            $url = str_replace(' ', '%20', $url);
            $ch = curl_init();
            $timeout = 0; // no timeout
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_POST, 1);
            curl_setopt($ch, CURLOPT_POSTFIELDS, '');
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, $timeout);
            $content = curl_exec($ch);

            if (json_decode($content)->response->status == 'Success') {
            } else {
                Log::info($content);
            }

        } catch (\Exception $e) {

            Log::info(exception_handler($e));
        }
    }


}