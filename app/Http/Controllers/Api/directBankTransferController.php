<?php

namespace App\Http\Controllers\Api;
use App\Models\AuctionSheet;
use App\Models\AuctionSheetDetail;
use GuzzleHttp\Client;
use Illuminate\Http\Request;
use DB;
use Illuminate\Support\Facades\Http;
use Carbon\Carbon;
use App\Http\Requests\Api\directBankTransferRequest;
/**
 * @group Listings
 */
class directBankTransferController extends BaseController
{
    public function store(directBankTransferRequest $request)
    {
        $transaction_number = $request->transaction_number;
        $amount = $request->amount;
        $chassisNumber = $request->chassis;
        $auction_id = $request->auction_id;
        $name = $request->name;
        $email = $request->email;
        $phone_number = $request->phone_number;
        $payment = 'direct-bank';
        $images = $request->images;
        $nextId = AuctionSheetDetail::getNextId();
        $paddedId = str_pad($nextId, 3, '0', STR_PAD_LEFT);
        $transactionId = 'AU-' . $paddedId . '-SH';

        $exist_record = DB::table('auction_sheets')->where('auction_id', $auction_id)->first();

        $image1 = null;
        $image2 = null;

        if (isset($images) && is_array($images)) {
            foreach ($images as $key => $base64Image) {
                if (preg_match('/^data:image\/(\w+);base64,/', $base64Image, $type)) {
                    $image = substr($base64Image, strpos($base64Image, ',') + 1);
                    $image = base64_decode($image);
                    $extension = $type[1];

                    $filename = time() . '_' . uniqid() . '.' . $extension;
                    $path = 'payments/' . $filename;
                    file_put_contents(public_path($path), $image);

                    if ($key === 0) $image1 = $path;
                    if ($key === 1) $image2 = $path;
                }
            }
        }


        if (is_null($exist_record)) {
            $client = new Client();
            $response = Http::withHeaders([
                'Aleado-Api-User-Id' => 'wisewheels',
                'Aleado-Api-Key' => 'xuR5Oe5alaDcqOqmHS5xubGxkqFWyD9F',
            ])->get("https://api.aleado.com/stats/v1/lot-info?id={$auction_id}");

            $apiResponse = json_decode($response->getBody(), true);
            foreach ($apiResponse['data'] as $item) {

                $sheet = AuctionSheet::firstOrCreate(
                    [
                        'chassis_number' => $chassisNumber,
                        'auction_id' => $auction_id,
                    ],
                    [
                        'dpf_path' => null,
                        'report_data' => json_encode([
                            'data' => [$item],
                            'error' => []
                        ]),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]
                );


                DB::table('auction_sheet_details')->insert([
                    'auction_sheet_id' => $sheet->id,
                    'transaction_id' => $transactionId,
                    'name' => $name,
                    'email' => $email,
                    'phone_number' => $phone_number,
                    'chassis_number' => $chassisNumber,
                    'payment_method' => $payment,
                    'payment_status' => 'pending',
                    'transaction_number' => $transaction_number,
                    'image1' => $image1,
                    'image2' => $image2,
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ]);

            }

            return response()->json([
                'success' => true,
                'message' => 'Payment has been submitted successfully.'
            ], 200);


        }
            else {

            DB::table('auction_sheet_details')->insert([
                'auction_sheet_id' => $exist_record->id,
                'transaction_id' => $transactionId,
                'name' =>$name,
                'email'=> $email,
                'phone_number'=>$phone_number,
                'chassis_number'=>$chassisNumber,
                'payment_method'=> $payment,
                'payment_status'=> 'pending',
                'transaction_number' =>$transactionId,
                'image1' => $image1,
                'image2' => $image2,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]);

                return response()->json([
                    'success' => true,
                    'message' => 'Payment has been submitted successfully.'
                ], 200);

        }
    }
}

