<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\Api\VerifyAuctionSheetRequest;
use Dompdf\Exception;
use Illuminate\Http\Request;
use DB;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Http;

/**
 * @group Listings
 */
class AuctionSheetController extends BaseController
{
    public function verifyAuctionSheet(VerifyAuctionSheetRequest $request)
   // public function verifyAuctionSheet(Request $request)
    {
        $data=[];

        $exists = DB::table('auction_sheets')
            ->where('chassis_number', $request->chassis_number)
            ->exists();
        $data['chassisNumber'] = $request->chassis_number;
        $data['success'] = true;
        $data['message'] = empty($data['chassisNumber']) ? 'Chassis number is required.' : 'Chassis number is valid.';
        $data['auctionCharge'] = empty($data['chassisNumber']) ? 'Chassis number is required.' : 'Get your Auction Report for just 999 PKR instead of 1999 PKR!';
        $data['amount'] = !empty($data['chassisNumber']) ? 999 : '';
        $data['chassisExist'] = $exists;
        $data['account'] = [
            'account_title'=>'OZ TECHWORK (PRIVATE) LIMITED',
            'branch_code'=>1937,
            'bank_title'=>'UBL',
            'account_no'=>'PK38 UNIL 0109 0003 1607 4799',
        ];


        if (!empty($data['chassisNumber'])) {
            try {
                $client = new Client();
                $response = $client->request('GET', 'https://api.aleado.com/stats/v1/chassis-info', [
                    'headers' => [
                        'Aleado-Api-User-Id' => 'wisewheels',
                        'Aleado-Api-Key' => 'xuR5Oe5alaDcqOqmHS5xubGxkqFWyD9F'
                    ],
                    'query' => [
                        'chassis_number' => $data['chassisNumber']
                    ]
                ]);

                $apiResponse = json_decode($response->getBody(), true);

                function reArrangeAuctionId($list)
                {
                    if (!empty($list['data'])) {
                        foreach ($list['data'] as $i => $item) {
                            $queryParams = [];
                            $url = $item['info'] ?? '';
                            $queryString = parse_url($url, PHP_URL_QUERY); // get `id=...`
                            parse_str($queryString, $queryParams); // parse into array
                            if (!empty($queryParams['id'])) {
                                $list['data'][$i]['id'] = $queryParams['id']; // replace the ID
                            }
                        }
                    }
                    return $list;
                }

                $apiResponse = reArrangeAuctionId($apiResponse);

                $filteredLot = $this->filterAuctionLot($apiResponse, $data['chassisNumber']);
                return response()->json(array_merge($filteredLot, $data));

            } catch (\GuzzleHttp\Exception\ClientException $e) {
                $response = $e->getResponse();
                $statusCode = $response->getStatusCode();
                $body = json_decode($response->getBody(), true);
                $errorMessage = isset($body['error']['message']) ? $body['error']['message']: 'Invalid chassis number. Please check and try again.';
                if ($statusCode === 402) {

                    return response()->json([
                        'success' => false,
                        'key' => $statusCode,
                        'message' => $errorMessage,
                        'data' => [],
                    ]);
                }
                else
                {
                    return response()->json([
                        'success' => false,
                        'message' => $errorMessage,
                        'data' => [],
                    ]);

                }
            }

        }

    }


    private function filterAuctionLot($auctionLot,$chassis_nu) {

        $user = auth('sanctum')->user();
        if (empty($auctionLot) || !is_array($auctionLot) || !isset($auctionLot['data'])) {
            throw new Exception("Unexpected Error");
        }
        if(count($auctionLot['data'])>0){
            $firstLot = $auctionLot['data'][0];
            $validTypes = ['exact', 'manual', 'recognized'];
            if (in_array($firstLot['type'], $validTypes) && $firstLot['diff'] == 0) {
                return ['status' => 'success', 'data' => [$firstLot],'error'=>[]];
            }
            \Illuminate\Support\Facades\DB::table('not_found_auction_sheets')
                ->insert([
                    'auth_user_id'=>$user->id,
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
