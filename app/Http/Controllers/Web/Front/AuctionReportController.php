<?php

namespace App\Http\Controllers\Web\Front;

use App\Classes\Alfalah;
use App\Classes\JazzCash;
use App\Classes\Mcb;
use App\Http\Controllers\Web\Front\AuctionSheet\Traits\AuctionSheetTrait;
use App\Http\Requests\AuctionSheet;
use App\Jobs\AuctionImagesDownload;
use App\Mail\AuctionSheetMail;
use App\Mail\NewAuctionRequestEmail;
use App\Mail\PaymentRejectEmail;
use App\Mail\PaymentVerificationEmail;
use App\Models\AuctionSheet as AuctionSheetModel;
use App\Models\AuctionSheetDetail;
use App\Models\AuctionSheetQuota;
use Carbon\Carbon;
use DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Larapen\LaravelMetaTags\Facades\MetaTag;

class AuctionReportController extends FrontController
{
    use AuctionSheetTrait;

    public function auctionFrontView()
    {
        // Meta Tags
        [$title, $description, $keywords] = getMetaTag('auction-sheet');
        MetaTag::set('title', $title);
        MetaTag::set('description', strip_tags($description));
        MetaTag::set('keywords', $keywords);

        // Open Graph
        $this->og->title($title)->description($description)->type('website');
        view()->share('og', $this->og);

        return view('front.auctionsheet.index');
    }

    public function viewAuctionSheet($id)
    {
        $url = config('app.wisemarket_url');
        $apiUrl = $url."/api/dashboard/v3/car-inspection/{$id}/details";
        try {
            $response = Http::get($apiUrl);
            if ($response->successful()) {
                $data = $response->json();

                // dd($data['data']);
                return view('front.auctionsheet.auction-sheet-new', ['data' => $data['data']]);
            } else {
                return abort(404, 'Inspection report not found');
            }
        } catch (\Exception $e) {
            return abort(500, 'Failed to fetch inspection data');
        }
    }

    public function downloadAuctionSheet($id)
    {
        $url = config('app.wisemarket_url');
        $apiUrl = $url."/api/dashboard/v3/car-inspection/{$id}/details";
        try {
            $response = Http::get($apiUrl);
            if ($response->successful()) {
                $data = $response->json();

                // dd($data['data']);
                return view('front.auctionsheet.auction-sheet-newpdf', ['data' => $data['data']]);
            } else {
                return abort(404, 'Inspection report not found');
            }
        } catch (\Exception $e) {
            return abort(500, 'Failed to fetch inspection data');
        }
    }

    public function index(Request $request)
    {
        $detail = null;
        $chassis = null;
        if (isset($request->id) && ! empty($request->id)) {
            $detail = AuctionSheetDetail::where('transaction_id', '=', $request->id)->first();
            $chassis = $detail->chassis_number;
        } elseif (! isset($request->auction_id) && isset($request->chassis)) {
            $chassis = request()->get('chassis');
            $auctionSheetExists = $this->checkIfAuctionSheetReportAlreadyExists($chassis, $request->auction_id, auth('sanctum')->user() ? auth('sanctum')->user()->id : null);
            if (! $auctionSheetExists) {
                return redirect()->to('/auction-sheet-lot/'.$chassis);
            }
        } else {
            $chassis = request()->get('chassis');
        }
        $detail = auth('sanctum')->user();
        $checkQuota = $this->checkQuota();

        // Meta Tags
        [$title, $description, $keywords] = getMetaTag('auction-sheet');
        MetaTag::set('title', $title);
        MetaTag::set('description', strip_tags($description));
        MetaTag::set('keywords', $keywords);

        // Open Graph
        $this->og->title($title)->description($description)->type('website');
        view()->share('og', $this->og);

        return view('front.auctionsheet.auction-report', compact('detail', 'chassis', 'checkQuota'));
    }

    public function auctionSheetList($chassis)
    {
        // Meta Tags
        [$title, $description, $keywords] = getMetaTag('auction-sheet');
        MetaTag::set('title', $title);
        MetaTag::set('description', strip_tags($description));
        MetaTag::set('keywords', $keywords);
        // Open Graph
        $this->og->title($title)->description($description)->type('website');
        view()->share('og', $this->og);
        //        return view('front.auctionsheet.auction-report',compact('detail','chassis'));

        $response = $this->getLotOfAuctionSheets($chassis);
        $error = $response['error'] ?? false;
        $error_message = $response['message'] ?? null;

        return view('front.auctionsheet.list-auction-lot', [
            'chassis_list' => $response['data'] ?? [],
            'chassis' => $chassis,
            'error' => $error,
            'error_message' => $error_message,
            'popup' => $response['popup'] ?? false,
        ]);
    }

    public function checkAuctionRecord(Request $request)
    {
        $auctionId = $request->query('auction_id');
        if (! $auctionId) {
            return response()->json(['error' => 'Auction ID is required'], 400);
        }

        $response = Http::withHeaders([
            'Aleado-Api-User-Id' => 'wisewheels',
            'Aleado-Api-Key' => 'xuR5Oe5alaDcqOqmHS5xubGxkqFWyD9F',
        ])->get("https://api.aleado.com/stats/v1/lot-info?id={$auctionId}");

        return response()->json($response->json(), $response->status());
    }

    public function storeDetail(AuctionSheet $request)
    {
        $amount = (int) $request->amount;
        $source = request()->header('User-Agent') === 'PostmanRuntime/7.29.2' ? 'mobile' : 'web';
        $user = auth('sanctum')->user();
        $transactionId = 'AU-0'.AuctionSheetDetail::getNextId().'-SH';
        $data['transaction_id'] = $transactionId;
        $data['name'] = $request->name;
        $data['user_id'] = $user->id;
        $data['email'] = $request->email;
        $data['phone_number'] = $request->number;
        $data['chassis_number'] = $request->chassis;
        $data['payment_method'] = $request->payment_method;
        $data['payment_status'] = 'pending';
        $data['auction_sheet_hash_id'] = request()->get('auction_id');
        $data['source'] = $source;
        $auctionSheetDetail = AuctionSheetDetail::create($data);

        if (isset($request->quota_id)) {
            $message = $this->useQuota($request->quota_id, $auctionSheetDetail->id);
        } else {
            if ($request->payment_method == 'jazzcash') {
                $message = $this->jazzCash($transactionId, $amount, $request);
            } elseif ($request->payment_method == 'bank-alfalah') {
                $message = $this->alfalah($transactionId, $amount, $request);
            } elseif ($request->payment_method == 'direct-bank') {
                $message = $this->directBank($transactionId, $amount, $request);
            } elseif ($request->payment_method == 'mcb') {
                return $this->processMcbPayment($request, $auctionSheetDetail);
            }
        }

        // Meta Tags
        [$title, $description, $keywords] = getMetaTag('auction-sheet');
        MetaTag::set('title', $title);
        MetaTag::set('description', strip_tags($description));
        MetaTag::set('keywords', $keywords);
        // Open Graph
        $this->og->title($title)->description($description)->type('website');
        view()->share('og', $this->og);
        $chassis = $request->chassis;

        if ($message == 'true' && $request->payment_method != 'direct-bank') {
            $auction_id = request()->get('auction_id');
            $auctionSheet = AuctionSheetModel::where('chassis_number', $request->chassis)->first();
            if (! $auctionSheet) {
                $auctionSheet = $this->findOrCreateAuctionSheetReport($request->chassis, $auction_id);
                $auctionSheetDetail->auction_sheet_id = $auctionSheet->id;
                $auctionSheetDetail->save();
            } else {
                $auctionSheetDetail->auction_sheet_id = $auctionSheet->id;
                $auctionSheetDetail->save();
            }

            // Update payment status to 'paid' for successful non-quota payments
            if (! isset($request->quota_id)) {
                // $auctionSheetDetail->update(['payment_status' => 'paid']);
                $title = 'Auction Sheet Notification';
                $body = 'Dear '.$request->name.' your auction sheet of chassis number '.$request->chassis.' ready ';
                try {
                    $result = sendFirebaseNotification($request->email, $title, $body);

                } catch (\Exception $e) {
                }
                $num_array = ['090078601', '03900000000', '03900000001', '03900000002', '03900000003', '03900000004'];
                if (! in_array($request->number, $num_array)) {
                    $medium = config('app.sms_medium');
                    $sendsms = 'Dear '.$request->name.',Your payment has been successfully verified. Thank you for using wisewheels';
                    if ($medium == 'whatsapp') {
                        $this->whatsAppMessage($sendsms, $request->number);
                    } else {
                        $this->sendSms($sendsms, $request->number);
                    }
                } else {
                    activity('SMS Bypass')
                        ->withProperties([
                            'message' => 'SMS Bypass',
                        ])
                        ->log('SMS Bypass');
                }
                $this->sendEmails($request, $data); // Ensure email is sent
            } else {
                $quota = AuctionSheetQuota::find($request->quota_id);
                $quota->decrement('quota');
                $auctionSheetDetail->update(['payment_status' => 'paid']); // Ensure status is updated
                $this->sendEmails($request, $data); // Send email for quota-based payments
                $this->autoMail($auctionSheetDetail, $auctionSheet);
            }
        } else {
            // Handle failed payment by updating status
            if (! isset($request->quota_id) && $request->payment_method != 'direct-bank') {
                $auctionSheetDetail->update(['payment_status' => 'fail']);
            }
        }

        return view('front.auctionsheet.success', compact('message', 'chassis', 'transactionId'));
    }

    public function processMcbPayment(Request $request, ?AuctionSheetDetail $auctionSheetDetail = null)
    {
        try {
            session()->forget(['mcbTransactionId', 'mcbSuccessIndicator']);
            // Initiate payment
            $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email',
                'number' => 'required|regex:/^0[0-9]{10}$/',
                'chassis' => 'required|string',
                'amount' => 'required|numeric|min:0.01',
            ]);

            $user = auth('sanctum')->user();
            $transactionId = $auctionSheetDetail ? $auctionSheetDetail->transaction_id : 'AU-0'.AuctionSheetDetail::getNextId().'-SH';
            $amount = $request->input('amount', 999);
            $source = $request->header('User-Agent') === 'PostmanRuntime/7.29.2' ? 'mobile' : 'web';

            if (! $auctionSheetDetail) {
                $data = [
                    'transaction_id' => $transactionId,
                    'name' => $request->input('name'),
                    'user_id' => $user->id,
                    'email' => $request->input('email'),
                    'phone_number' => $request->input('number'),
                    'chassis_number' => $request->input('chassis'),
                    'payment_method' => 'mcb',
                    'payment_status' => 'pending',
                    'source' => $source,
                ];
                $auctionSheetDetail = AuctionSheetDetail::create($data);
            }

            $mcb = new Mcb;
            $response = $mcb->sendTransaction($request, (object) [
                'transaction_id' => $transactionId,
                'amount' => $amount,
            ]);
            activity('MCB')
                ->withProperties([
                    'message' => json_encode($response),
                ])
                ->log('MCB');

            if ($response['status'] === 'success') {
                $auctionSheetDetail->update([
                    'session_id' => $response['sessionId'],
                    'transaction_number' => $response['transactionId'],
                ]);
                session(['mcbTransactionId' => $transactionId, 'mcbSuccessIndicator' => $response['successIndicator']]);

                return response()->json([
                    'status' => 'success',
                    'sessionId' => $response['sessionId'],
                    'transactionId' => $transactionId,
                    'merchantId' => config('mcb.'.config('mcb.mode').'.merchant_id'),
                    'successIndicator' => $response['successIndicator'],
                ]);
            }
            $auctionSheetDetail->update(['payment_status' => 'fail']);

            return response()->json([
                'status' => 'error',
                'message' => $response['message'] ?? 'Failed to initiate MCB payment.',
            ], 400);
        } catch (\Exception $e) {
            if (isset($auctionSheetDetail)) {
                $auctionSheetDetail->update(['payment_status' => 'fail']);
            }

            return response()->json([
                'status' => 'error',
                'message' => 'Failed to process MCB payment: '.$e->getMessage(),
            ], 500);
        }
    }

    public function updateMcbPaymentStatus(Request $request)
    {
        try {
            $request->validate([
                'transactionId' => 'required|string',
                'resultIndicator' => 'required|string',
            ]);

            $transactionId = $request->input('transactionId');
            $resultIndicator = $request->input('resultIndicator');
            $storedSuccessIndicator = session('mcbSuccessIndicator');

            $auctionSheetDetail = AuctionSheetDetail::where('transaction_id', $transactionId)->first();
            if (! $auctionSheetDetail) {
                return $this->handleFailure($request, 'Transaction not found.', $transactionId);
            }

            // Skip if already processed
            if (in_array($auctionSheetDetail->payment_status, ['paid', 'fail'])) {
                $message = $auctionSheetDetail->payment_status === 'paid' ? 'true' : 'false';
                $chassis = $auctionSheetDetail->chassis_number;

                $view = $auctionSheetDetail->payment_status === 'paid'
                    ? ($auctionSheetDetail->source === 'mobile' ? 'front.auctionsheet.mcb_mobile_success' : 'front.auctionsheet.success')
                    : 'front.auctionsheet.failed';

                $routeName = $auctionSheetDetail->payment_status === 'paid'
                    ? ($auctionSheetDetail->source === 'mobile' ? 'auctionsheet.mcb_mobile_success' : 'auctionsheet.success')
                    : 'auctionsheet.failed';

                return $request->expectsJson()
                    ? response()->json([
                        'message' => $message,
                        'redirect' => route($routeName, [
                            'message' => $message,
                            'chassis' => $chassis,
                            'transactionId' => $transactionId,
                        ]),
                    ])
                    : view($view, compact('message', 'chassis', 'transactionId'));
            }

            if ($auctionSheetDetail) {
                $auction_id = $request->input('auction_id');
                $auctionSheet = AuctionSheetModel::where('chassis_number', $auctionSheetDetail->chassis_number)->first();
                if (! $auctionSheet) {
                    $auctionSheet = $this->findOrCreateAuctionSheetReport($auctionSheetDetail->chassis_number, $auction_id);
                }

                $auctionSheetDetail->update([
                    'auction_sheet_id' => $auctionSheet->id,
                    'payment_status' => 'paid',
                ]);

                $data = [
                    'transaction_id' => $auctionSheetDetail->transaction_id,
                    'name' => $auctionSheetDetail->name,
                    'user_id' => $auctionSheetDetail->user_id,
                    'email' => $auctionSheetDetail->email,
                    'phone_number' => $auctionSheetDetail->phone_number,
                    'chassis_number' => $auctionSheetDetail->chassis_number,
                    'payment_method' => $auctionSheetDetail->payment_method,
                    'payment_status' => 'paid',
                    'source' => $auctionSheetDetail->source,
                ];

                $request->merge(['email' => $auctionSheetDetail->email]);
                $this->sendEmails($request, $data);
                $num_array = ['090078601', '03900000000', '03900000001', '03900000002', '03900000003', '03900000004'];
                if (! in_array($request->number, $num_array)) {
                    $medium = config('app.sms_medium');
                    $sendsms = 'Dear '.$request->name.',Your payment has been successfully verified. Thank you for using wisewheels';
                    if ($medium == 'whatsapp') {
                        $this->whatsAppMessage($sendsms, $request->number);
                    } else {
                        $this->sendSms($sendsms, $auctionSheetDetail->phone_number);
                    }
                } else {
                    activity('SMS Bypass')
                        ->withProperties([
                            'message' => 'SMS Bypass',
                        ])
                        ->log('SMS Bypass');
                }

                session()->forget(['mcbTransactionId', 'mcbSuccessIndicator']);

                $message = 'true';
                $chassis = $auctionSheetDetail->chassis_number;

                $view = $auctionSheetDetail->source === 'mobile' ? 'front.auctionsheet.mcb_mobile_success' : 'front.auctionsheet.success';
                $routeName = $auctionSheetDetail->source === 'mobile' ? 'auctionsheet.mcb_mobile_success' : 'auctionsheet.success';

                return $request->expectsJson()
                    ? response()->json([
                        'message' => $message,
                        'redirect' => route($routeName, [
                            'message' => $message,
                            'chassis' => $chassis,
                            'transactionId' => $transactionId,
                        ]),
                    ])
                    : view($view, compact('message', 'chassis', 'transactionId'));
            }

            $auctionSheetDetail->update(['payment_status' => 'fail']);
            session()->forget(['mcbTransactionId', 'mcbSuccessIndicator']);

            return $this->handleFailure($request, 'Payment verification failed.', $transactionId);
        } catch (\Exception $e) {
            if (isset($auctionSheetDetail)) {
                $auctionSheetDetail->update(['payment_status' => 'fail']);
            }
            session()->forget(['mcbTransactionId', 'mcbSuccessIndicator']);

            return $this->handleFailure($request, 'Failed to update payment status: '.$e->getMessage(), $transactionId ?? null);
        }
    }

    protected function handleFailure(Request $request, string $errorMessage, ?string $transactionId = null)
    {
        $chassis = $request->input('chassis', 'N/A');
        $message = 'false';

        return $request->expectsJson()
            ? response()->json([
                'status' => 'error',
                'message' => $errorMessage,
                'redirect' => route('auctionsheet.failed', [
                    'message' => $message,
                    'chassis' => $chassis,
                    'transactionId' => $transactionId,
                ]),
            ], 400)
            : view('front.auctionsheet.success', compact('message', 'chassis', 'transactionId'));
    }

    public function sendEmails($request, $data)
    {
        try {
            Mail::to($request->email)->send(new PaymentVerificationEmail($data, 'Auction Sheet Payment'));
        } catch (\Exception $e) {
            Log::info(exception_handler($e));
            activity('Error Mail')
                ->withProperties([
                    'message' => $e->getMessage(),
                ])
                ->log('Error Mail');
        }
        try {
            $users = DB::select('SELECT users.email 
                        FROM users
                        JOIN model_has_roles ON model_has_roles.model_id = users.id
                        JOIN roles ON roles.id = model_has_roles.role_id
                        WHERE roles.name = ? AND model_has_roles.model_type = ?
                    ', ['Customer Support', 'App\\Models\\User']);
            $emails = array_column($users, 'email');
            if (count($emails) > 0) {
                Mail::to($emails)->send(new NewAuctionRequestEmail($data, 'New Auction Request Notification'));
            }
        } catch (\Exception $e) {
            Log::info(exception_handler($e));
            activity('Error Mail')
                ->withProperties([
                    'message' => $e->getMessage(),
                ])
                ->log('Error Mail');
        }
    }

    public function autoMail($auctionSheetDetail, $auctionSheet)
    {
        $emailData = [
            'name' => $auctionSheetDetail->name,
            'email' => $auctionSheetDetail->email,
            'id' => $auctionSheet->auction_id,
            'chassis_number' => $auctionSheet->chassis_number,
        ];

        try {
            Mail::to($emailData['email'])->send(new AuctionSheetMail($emailData));
            $auctionSheetDetail->email_count = ($auctionSheetDetail->email_count ?? 0) + 1;
            $auctionSheetDetail->save();
        } catch (\Exception $e) {
            Log::info(exception_handler($e));
            activity('Error Mail')
                ->withProperties([
                    'message' => $e->getMessage(),
                ])
                ->log('Error Mail');
        }
    }

    public function sendSms($sendsms, $number)
    {
        try {
            $number = preg_replace('/^(920|0|92)/', '', $number);
            // $sendsms = 'Dear ' . $name . ',Your payment has been successfully verified. Thank you for using wisewheels';
            $key = '7f1941e77f2336913111bc4ac9ce17af';
            $sender = 'Wise Market';
            $url = 'https://bsms.its.com.pk/api.php?key='.$key.'&receiver=92'.$number.'&sender='.$sender.'&message='.$sendsms.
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
                return true;
            } else {
                Log::info($content);

                return false;
            }
        } catch (\Exception $e) {

            Log::info(exception_handler($e));

            return false;
        }
    }

    public function jazzCash($transactionId, $amount, $request)
    {
        try {
            $jazz = new JazzCash;
            $response = $jazz->createTransaction($request->phone_number, $request->cnic, $amount, $transactionId, $transactionId);
            Log::info(json_encode($response));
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
                        $auctionSheet = AuctionSheetModel::find($auctionDetail->auction_sheet_id);
                        if ($auctionSheet) {
                            $emailData = [
                                'name' => $auctionDetail->name,
                                'email' => $auctionDetail->email,
                                'id' => $auctionSheet->auction_id,
                                'chassis_number' => $auctionSheet->chassis_number,
                            ];

                            try {
                                Mail::to($emailData['email'])->send(new AuctionSheetMail($emailData));
                            } catch (\Exception $e) {
                                Log::error('Email sending failed: '.$e->getMessage());
                                activity('Error Mail')
                                    ->withProperties([
                                        'message' => $e->getMessage(),
                                    ])
                                    ->log('Error Mail');
                            }
                        }
                    }

                    return 'true';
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

    public function alfalah($transactionId, $amount, $request)
    {
        try {
            $paymentReturnUrl = url('/alfalah-return-url');

            session()->put('transactionId', $transactionId);
            session()->save();
            session()->put('name', $request->name);
            session()->save();
            session()->put('email', $request->email);
            session()->save();
            session()->put('ph_number', $request->number);
            session()->save();

            $alfalah = new Alfalah;
            $token = null;
            $hashRequest2 = null;
            $maxRetries = 5; // Set a retry limit to avoid infinite loops
            $retryCount = 0;

            while (empty($token) || empty($hashRequest2)) {
                if ($retryCount >= $maxRetries) {
                    return 'Token or HashRequest2 is missing after multiple retries.';
                }

                $token = $alfalah->getToken($paymentReturnUrl, $transactionId);
                if (! empty($token)) {
                    $hashRequest2 = $alfalah->getHash2(
                        $token,
                        $alfalah->channelId,
                        $paymentReturnUrl,
                        $alfalah->merchantId,
                        $alfalah->storeId,
                        $alfalah->merchantHash,
                        $alfalah->merchantUsername,
                        $alfalah->merchantPassword,
                        $transactionId,
                        $amount
                    );
                }

                if (empty($token) || empty($hashRequest2)) {
                    sleep(1); // Wait 1 second before retrying
                    $retryCount++;
                }
            }

            $alfalah->redirectForm($token, $hashRequest2, $transactionId, $amount, $paymentReturnUrl);
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }

    public function alfalahReturn(Request $request)
    {
        try {

            $transactionId = session()->get('transactionId');
            $dataset['name'] = session()->get('name');
            $email = session()->get('email');
            $phone = session()->get('ph_number');

            if ($request['RC'] && $request['RC'] == '00' && $request['TS'] && $request['TS'] == 'P') {
                $params['transaction_number'] = $request['RC'];
                $Params['payment_status'] = 'paid';

                $auction = AuctionSheetDetail::where('transaction_id', $transactionId)->first();
                $chassis = $auction->chassis_number;
                $name = $auction->name;
                // $phone = $auction->phone_number;
                $auction->update($Params);
                $message = 'true';
            } else {
                AuctionSheetDetail::where('transaction_id', $transactionId)->update(['payment_status' => 'fail']);
                $chassis = '';
                $message = 'Error during Alfalah payment creation.';
            }
            session()->forget('transactionId');
            session()->forget('name');
            session()->forget('email');
            session()->forget('ph_number');
        } catch (\Exception $e) {
            $chassis = '';
            $message = $e->getMessage();
        }
        // Meta Tags
        [$title, $description, $keywords] = getMetaTag('auction-sheet');
        MetaTag::set('title', $title);
        MetaTag::set('description', strip_tags($description));
        MetaTag::set('keywords', $keywords);

        // Open Graph
        $this->og->title($title)->description($description)->type('website');
        view()->share('og', $this->og);

        if ($message == 'true') {

            $num_array = ['090078601', '03900000000', '03900000001', '03900000002', '03900000003', '03900000004'];
            if (! in_array($request->number, $num_array)) {
                $medium = config('app.sms_medium');
                $sendsms = 'Dear '.$request->name.',Your payment has been successfully verified. Thank you for using wisewheels';
                if ($medium == 'whatsapp') {
                    $this->whatsAppMessage($sendsms, $request->number);
                } else {
                    $this->sendSms($sendsms, $phone);
                }
            } else {
                activity('SMS Bypass')
                    ->withProperties([
                        'message' => 'SMS Bypass',
                    ])
                    ->log('SMS Bypass');
            }

            try {
                Mail::to($email)->send(new PaymentVerificationEmail($dataset, 'Auction Sheet Payment'));
            } catch (\Exception $e) {
                activity('Error Mail')
                    ->withProperties([
                        'message' => $e->getMessage(),
                    ])
                    ->log('Error Mail');
            }
        }

        return view('front.auctionsheet.success', compact('message', 'chassis', 'transactionId'));
    }

    public function directBank($transactionId, $amount, $request)
    {
        try {
            if ($request->hasFile('first_image') && $request->hasFile('second_image') && $request->transaction_number) {
                // Get file
                $file1 = $request->file('first_image');
                $file2 = $request->file('second_image');

                // Generate a unique name for the file
                $fileName1 = time().'_'.$file1->getClientOriginalName();
                $fileName2 = time().'_'.$file2->getClientOriginalName();

                $file1->move(public_path('uploads/auction/'), $fileName1);
                $file2->move(public_path('uploads/auction/'), $fileName2);
                $params['transaction_number'] = $request->transaction_number;
                $params['image1'] = 'uploads/auction/'.$fileName1;
                $params['image2'] = 'uploads/auction/'.$fileName2;
                $params['payment_status'] = 'pending';

                AuctionSheetDetail::where('transaction_id', $transactionId)->update($params);

                return 'true';
            } else {
                return 'Please complete Form';
            }
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }

    public function auctionPayments(Request $request)
    {
        $query = AuctionSheetDetail::query();

        if ($request->has('search') && ! empty($request->search)) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('transaction_id', 'LIKE', "%{$search}%")
                    ->orWhere('name', 'LIKE', "%{$search}%")
                    ->orWhere('email', 'LIKE', "%{$search}%")
                    ->orWhere('phone_number', 'LIKE', "%{$search}%")
                    ->orWhere('chassis_number', 'LIKE', "%{$search}%");
            });
        }

        $auctionPayment = $query->orderBy('id', 'desc')->paginate(20);

        return view('admin.auction-payment-list', compact('auctionPayment'));
    }

    public function auctionSheetPDF($chassis_no, $auction_id)
    {
        return $this->generateAuctionPDF($chassis_no, $auction_id);
    }

    public function proxyImage(Request $request)
    {
        $url = $request->query('url'); // Correct way to get query parameters

        if (! $url) {
            return response('Missing image URL', 400);
        }

        $headers = [
            'Aleado-Api-User-Id' => 'wisewheels',
            'Aleado-Api-Key' => 'xuR5Oe5alaDcqOqmHS5xubGxkqFWyD9F',
        ];

        // Fetch image with authentication headers
        $response = Http::withHeaders($headers)->get($url);

        if ($response->failed()) {
            return response('Image not found or unauthorized', 401);
        }

        return response($response->body(), 200)
            ->header('Content-Type', $response->header('Content-Type'));
    }

    public function auctionPaymentsStatus(Request $request)
    {
        $auction = AuctionSheetDetail::find($request->id);

        if ($auction && $auction->payment_status === 'pending' && $auction->payment_method === 'bank_transfer') {
            $auction->payment_status = 'paid';
            if (! $auction->auction_sheet_id && $auction->auction_sheet_hash_id) {
                $auctionSheet = $this->findOrCreateAuctionSheetReport($auction->chassis_number, $auction->auction_sheet_hash_id);
                $auction->auction_sheet_id = $auctionSheet->id;
            }
            $auction->save();
            $auctionSheet = AuctionSheetModel::find($auction->auction_sheet_id);

            if ($auctionSheet) {
                $emailData = [
                    'name' => $auction->name,
                    'email' => $auction->email,
                    'id' => $auctionSheet->auction_id,
                    'chassis_number' => $auctionSheet->chassis_number,
                ];

                try {
                    Mail::to($emailData['email'])->send(new AuctionSheetMail($emailData));

                    $auction->email_count = ($auction->email_count ?? 0) + 1;
                    $auction->save();

                    return response()->json([
                        'success' => true,
                        'message' => 'Payment confirmed and email sent successfully.',
                    ]);
                } catch (\Exception $e) {
                    activity('Error Mail')
                        ->withProperties([
                            'message' => $e->getMessage(),
                        ])
                        ->log('Error Mail');

                    return response()->json([
                        'success' => true,
                        'message' => 'Payment confirmed, but email sending failed.',
                    ]);
                }
            } else {
                return response()->json([
                    'success' => true,
                    'message' => 'Payment confirmed, but auction sheet data not found for email.',
                ]);
            }
        }

        return response()->json(['success' => false, 'message' => 'Invalid request']);
    }

    public function sendEmailReceipt(Request $request)
    {
        $request->validate([
            'id' => 'required|integer',
        ]);

        $auctionDetail = AuctionSheetDetail::find($request->id);

        if (! $auctionDetail) {
            return response()->json(['success' => false, 'message' => 'Auction payment not found.']);
        }

        if ($auctionDetail->payment_status !== 'paid') {
            return response()->json(['success' => false, 'message' => 'Payment is not completed.']);
        }

        $auctionSheet = AuctionSheetModel::find($auctionDetail->auction_sheet_id);

        if (! $auctionSheet) {
            return response()->json(['success' => false, 'message' => 'Auction sheet data not found.']);
        }

        $emailData = [
            'name' => $auctionDetail->name,
            'email' => $auctionDetail->email,
            'id' => $auctionSheet->auction_id,
            'chassis_number' => $auctionSheet->chassis_number,
        ];

        try {
            Mail::to($emailData['email'])->send(new AuctionSheetMail($emailData));

            $auctionDetail->email_count = ($auctionDetail->email_count ?? 0) + 1;
            $auctionDetail->save();

            return response()->json(['success' => true, 'message' => 'Email sent successfully.']);
        } catch (\Exception $e) {
            Log::info($e->getMessage());
            activity('Error Mail')
                ->withProperties([
                    'message' => $e->getMessage(),
                ])
                ->log('Error Mail');

            return response()->json(['success' => false, 'message' => 'Email sending failed.']);
        }
    }

    public function checkQuota()
    {
        $user = auth('sanctum')->user();
        $quota = AuctionSheetQuota::with('user')->where('user_id', $user->id)
            ->where('quota', '>', 0)
            ->whereDate('valid_date', '>=', Carbon::today())
            ->first();

        return $quota;
    }

    public function useQuota($quotaId, $sheetId)
    {
        try {

            $quota = AuctionSheetQuota::find($quotaId);
            $params['transaction_number'] = $quota->transaction_number;
            $params['payment_method'] = $quota->payment_method;
            $params['payment_status'] = 'paid';
            $params['auction_sheet_quota_id'] = $quota->id;

            AuctionSheetDetail::where('id', $sheetId)->update($params);

            return 'true';
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }

    public function auctionPaymentsReject(Request $request)
    {
        $auction = AuctionSheetDetail::find($request->id);

        if ($auction && $auction->payment_status === 'pending' && $auction->payment_method === 'bank_transfer') {
            $auction->payment_status = 'Rejected';
            $auction->save();

            $emailData = [
                'name' => $auction->name,
                'email' => $auction->email,
            ];

            try {
                Mail::to($emailData['email'])->send(new PaymentRejectEmail($emailData, 'Payment Rejected'));

                return response()->json([
                    'success' => true,
                    'message' => 'Payment Rejected and email sent successfully.',
                ]);
            } catch (\Exception $e) {
                activity('Error Mail')
                    ->withProperties([
                        'message' => $e->getMessage(),
                    ])
                    ->log('Error Mail');

                return response()->json([
                    'success' => true,
                    'message' => 'Payment Rejected, but email sending failed.',
                ]);
            }

        }

        return response()->json(['success' => false, 'message' => 'Invalid request']);
    }

    public function normalizePakistaniPhoneNumber($number)
    {
        // Remove all non-numeric characters
        $number = preg_replace('/\D/', '', $number);

        // If number starts with '0' -> replace with '92'
        if (Str::startsWith($number, '0')) {
            $number = '92'.substr($number, 1);
        }

        // If number starts with '920' -> remove the extra 0
        elseif (Str::startsWith($number, '920')) {
            $number = '92'.substr($number, 3);
        }

        // If number does not start with '92', add it
        elseif (! Str::startsWith($number, '92')) {
            $number = '92'.$number;
        }

        return $number;
    }

    public function errorMail($response)
    {
        try {
            Mail::to('admin@oztechwork.com')->send(new \App\Mail\EmaillNotification(strip_tags(trim(preg_replace('/\s+/', ' ', $response))), 'WhatsApp Error'));
        } catch (\Exception $e) {
            activity('Error Mail')
                ->withProperties([
                    'message' => $e->getMessage(),
                ])
                ->log('Error Mail');
        }
    }

    public function whatsAppMessage($message, $phone_number)
    {
        try {
            $url = config('app.whats_app_api_url');
            $id = config('app.whats_app_api_key');
            $token = config('app.whats_app_api_token');

            $checkAvailability = $url.'/waInstance'.$id.'/checkWhatsapp/'.$token;
            $checkStatus = $url.'/waInstance'.$id.'/getStatusInstance/'.$token;
            $sendMessage = $url.'/waInstance'.$id.'/sendMessage/'.$token;

            $phone_number = $this->normalizePakistaniPhoneNumber($phone_number);

            $chatId = $phone_number.'@c.us';

            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
            ])->post($checkAvailability, [
                'phoneNumber' => $phone_number,
            ]);

            if ($response->successful()) {
                $data = $response->json();
                if ($data['existsWhatsapp']) {
                    $response1 = Http::get($checkStatus);
                    $data1 = $response1->json();
                    if ($data1['statusInstance'] == 'online') {

                        $response2 = Http::withHeaders([
                            'Content-Type' => 'application/json',
                        ])->post($sendMessage, [
                            'chatId' => $chatId,
                            'message' => $message,
                        ]);
                        if ($response2->successful()) {
                            // dd($response2->json());
                            return true;
                        } else {
                            // $result = $this->sendSms($message, $phone_number);
                            $this->errorMail($response2->body());
                            activity('Whatsapp SMS Error')
                                ->withProperties([
                                    'message' => $response2->body(),
                                ])
                                ->log('Whatsapp SMS Error');

                            return $response2->body();
                        }
                    } else {
                        // $result = $this->sendSms($message, $phone_number);
                        $this->errorMail('WhatsApp Link status is offline');
                        activity('Whatsapp SMS Error')
                            ->withProperties([
                                'message' => 'WhatsApp Link status is offline',
                            ])
                            ->log('Whatsapp SMS Error');

                        return 'WhatsApp Link status is offline';
                    }
                } else {
                    // $result = $this->sendSms($message, $phone_number);
                    return 'WhatsApp not exist on this number';
                }

            } else {
                // $result = $this->sendSms($message, $phone_number);
                $this->errorMail($response->body());
                activity('Whatsapp SMS Error')
                    ->withProperties([
                        'message' => $response->body(),
                    ])
                    ->log('Whatsapp SMS Error');

                return $response->body();
            }

        } catch (\Exception $e) {
            // $result = $this->sendSms($message, $phone_number);
            $this->errorMail($e->getMessage());
            activity('Whatsapp SMS Error')
                ->withProperties([
                    'message' => $e->getMessage(),
                ])
                ->log('Whatsapp SMS Error');

            return $e->getMessage();
        }
    }

    public function auctionImageDownload($id)
    {
        set_time_limit(0);
        ini_set('memory_limit', '-1');
        ini_set('max_execution_time', '0');
        $sheets = \App\Models\AuctionSheet::where('auction_id', $id)->get();

        foreach ($sheets as $sheet) {
            $data = json_decode($sheet->report_data, true);
            $dat = $this->downloadImageFromUrl($data, $sheet->auction_id);
            $sheet->update(['report_data' => json_encode($dat)]);
        }

        // AuctionImagesDownload::dispatch();
        return 'Images downloaded';
    }
}
