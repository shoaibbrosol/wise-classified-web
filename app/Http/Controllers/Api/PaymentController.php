<?php
/*
 * LaraClassifier - Classified Ads Web Application
 * Copyright (c) BeDigit. All Rights Reserved
 *
 * Website: https://laraclassifier.com
 * Author: Mayeul Akpovi (BeDigit - https://bedigit.com)
 *
 * LICENSE
 * -------
 * This software is provided under a license agreement and may only be used or copied
 * in accordance with its terms, including the inclusion of the above copyright notice.
 * As this software is sold exclusively on CodeCanyon,
 * please review the full license details here: https://codecanyon.net/licenses/standard
 */

namespace App\Http\Controllers\Api;

use App\Classes\Mcb;
use App\Http\Controllers\Api\Payment\Promotion\MultiStepsPayment;
use App\Http\Controllers\Api\Payment\Subscription\SubscriptionPayment;
use App\Http\Controllers\Api\AuctionSheet\Traits\AuctionSheetTrait;
use App\Http\Requests\Api\AuctionRequest;
use App\Http\Requests\Front\PackageRequest;
use App\Mail\AuctionSheetMail;
use App\Mail\NewAuctionRequestEmail;
use App\Mail\PaymentVerificationEmail;
use App\Models\AuctionSheet as AuctionSheetModel;
use App\Models\AuctionSheetDetail;
use App\Models\AuctionSheetQuota;
use App\Models\Payment;
use App\Http\Resources\EntityCollection;
use App\Http\Resources\PaymentResource;
use App\Models\Post;
use App\Models\Scopes\ReviewedScope;
use App\Models\Scopes\StrictActiveScope;
use App\Models\Scopes\ValidPeriodScope;
use App\Models\Scopes\VerifiedScope;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Http\Request;

/**
 * @group Payments
 */
class PaymentController extends BaseController
{
    use MultiStepsPayment;
    use AuctionSheetTrait;
    use SubscriptionPayment;


    /**
     * List payments
     *
     * @authenticated
     * @header Authorization Bearer {YOUR_AUTH_TOKEN}
     *
     * @queryParam embed string Comma-separated list of the payment relationships for Eager Loading - Possible values: payable,paymentMethod,package,currency. Example: null
     * @queryParam valid boolean Allow getting the valid payment list. Possible value: 0 or 1. Example: 0
     * @queryParam active boolean Allow getting the active payment list. Possible value: 0 or 1. Example: 0
     * @queryParam sort string The sorting parameter (Order by DESC with the given column. Use "-" as prefix to order by ASC). Possible values: created_at. Example: created_at
     * @queryParam perPage int Items per page. Can be defined globally from the admin settings. Cannot be exceeded 100. Example: 2
     *
     * @param int|null $payableId
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(?int $payableId = null): \Illuminate\Http\JsonResponse
    {
        if (!auth('sanctum')->check()) {
            return apiResponse()->unauthorized();
        }

        $embed = explode(',', request()->input('embed'));
        $isValid = (request()->filled('valid') && request()->integer('valid') == 1);
        $isActive = (request()->filled('active') && request()->integer('active') == 1);
        $perPage = getNumberOfItemsPerPage('payments', request()->integer('perPage'));

        $authUser = auth('sanctum')->user();

        $type = getRequestSegment(3);
        $isPromoting = ($type == 'promotion');
        $isSubscripting = ($type == 'subscription');

        $payments = Payment::query()
            ->withoutGlobalScopes([ValidPeriodScope::class, StrictActiveScope::class]);

        if (!empty($payableId)) {
            $payments->$type()->where('payable_id', $payableId);
        }

        if ($isPromoting) {
            $payments->whereHasMorph('payable', Post::class, function ($query) use ($authUser) {
                $query->inCountry();
                $query->whereHas('user', fn($q) => $q->where('user_id', $authUser->getAuthIdentifier()));
            });
        }
        if ($isSubscripting) {
            $payments->whereHasMorph('payable', User::class, function ($query) use ($authUser) {
                $query->where('id', $authUser->getAuthIdentifier());
            });
            if (in_array('posts', $embed)) {
                $postScopes = [VerifiedScope::class, ReviewedScope::class];
                $payments->with(['posts' => fn($q) => $q->withoutGlobalScopes($postScopes)->unarchived()]);
            }
        }

        if (in_array('payable', $embed)) {
            $payments->with('payable');
        }
        if (in_array('paymentMethod', $embed)) {
            $payments->with('paymentMethod');
        }
        if (in_array('package', $embed)) {
            if (in_array('currency', $embed)) {
                $payments->with(['package' => fn($query) => $query->with('currency')]);
            } else {
                $payments->with('package');
            }
        }

        $payments->when($isValid, fn($query) => $query->valid());
        $payments->when($isActive, fn($query) => $query->active());

        // Sorting
        $payments = $this->applySorting($payments, ['created_at']);

        $payments = $payments->paginate($perPage);

        // If the request is made from the app's Web environment,
        // use the Web URL as the pagination's base URL
        $payments = setPaginationBaseUrl($payments);

        $collection = new EntityCollection(class_basename($this), $payments);

        $message = ($payments->count() <= 0)
            ? ($isSubscripting) ? t('no_subscriptions_found') : t('no_payments_found')
            : null;

        return apiResponse()->withCollection($collection, $message);
    }

    /**
     * Get payment
     *
     * @authenticated
     * @header Authorization Bearer {YOUR_AUTH_TOKEN}
     *
     * @queryParam embed string Comma-separated list of the payment relationships for Eager Loading - Possible values: payable,paymentMethod,package,currency. Example: null
     *
     * @urlParam id int required The payment's ID. Example: 2
     *
     * @param $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function show($id): \Illuminate\Http\JsonResponse
    {
        if (!auth('sanctum')->check()) {
            return apiResponse()->unauthorized();
        }

        $embed = explode(',', request()->input('embed'));

        $payment = Payment::query()->where('id', $id);

        if (in_array('payable', $embed)) {
            $payment->with('payable');
        }
        if (in_array('paymentMethod', $embed)) {
            $payment->with('paymentMethod');
        }
        if (in_array('package', $embed)) {
            if (in_array('currency', $embed)) {
                $payment->with(['package' => fn($query) => $query->with('currency')]);
            } else {
                $payment->with('package');
            }
        }

        $payment = $payment->first();

        abort_if(empty($payment), 404, t('payment_not_found'));

        $resource = new PaymentResource($payment);

        return apiResponse()->withResource($resource);
    }

    /**
     * Store payment
     *
     * Note: This endpoint is only available for the multi steps form edition.
     *
     * @authenticated
     * @header Authorization Bearer {YOUR_AUTH_TOKEN}
     *
     * @queryParam package int Selected package ID.
     *
     * @bodyParam country_code string required The code of the user's country. Example: US
     * @bodyParam payable_id int required The payable's ID (ID of the listing or user). Example: 2
     * @bodyParam payable_type string required The payable model's name - Possible values: Post,User. Example: Post
     * @bodyParam package_id int required The package's ID (Auto filled when the query parameter 'package' is set).
     * @bodyParam payment_method_id int The payment method's ID (required when the selected package's price is > 0). Example: 5
     *
     * @param \App\Http\Requests\Front\PackageRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(PackageRequest $request): \Illuminate\Http\JsonResponse
    {
        /*
         * IMPORTANT: Du to possible payment gateways' redirections,
         * the API payment storing's endpoint is not call from the app's web version.
         */
        $payableType = $request->input('payable_type');
        $isPromoting = (str_ends_with($payableType, 'Post'));
        $isSubscripting = (str_ends_with($payableType, 'User'));

        // promotion
        if ($isPromoting) {
            /*
             * Prevent developers to call the API payment endpoint to store payment
             * from the web version of the app when the Single-Step Form is enabled.
             */
            if (doesRequestIsFromWebClient()) {
                if (isSingleStepFormEnabled()) {
                    $message = 'This endpoint cannot be called from the app\'s web version when the Single-Step Form is enabled.';
                    abort(400, $message);
                }
            }

            /*
             * The same way to store payment is use both API call and the Web Multi-Steps Form process
             * i.e.: The payable ID and type are required
             */
            $this->setPaymentSettingsForPromotion();

            return $this->multiStepsPaymentStore($request);
        }

        // subscription
        if ($isSubscripting) {
            $this->setPaymentSettingsForSubscription();

            return $this->storeSubscriptionPayment($request);
        }

        abort(400, 'Payable type not found.');
    }


    public function storeAuctionPayment(AuctionRequest $request)
    {

        $source = request()->header('User-Agent') === 'PostmanRuntime/7.29.2' ? 'mobile' : 'web';
        try {

            $user = auth('sanctum')->user();
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Your login session has expired. Please login to continue',
                ], 401);

            }
            $chassis = request()->get('chassis');
            $auctionSheetExists = $this->checkIfAuctionSheetReportAlreadyExists($chassis);
            $amount = (int) $request->amount;
            $transactionId = 'AU-0' . AuctionSheetDetail::getNextId() . '-SH';
            $data['transaction_id'] = $transactionId;
            $data['name'] = $request->name;
            $data['user_id'] = $user->id;
            $data['email'] = $request->email;
            $data['phone_number'] = $request->phone_number;
            $data['chassis_number'] = $request->chassis;
            $data['payment_method'] = $request->payment_method;
            $data['payment_status'] = 'pending';
            $data['source'] = $source;
            $auctionSheetDetail = AuctionSheetDetail::create($data);
            $checkQuota = $this->checkQuota();
            $message = null;
            if (isset($request->quota_id)) {
                $message = $this->useQuota($request->quota_id, $auctionSheetDetail->id);
            } else {
                //                if ($request->payment_method == 'jazzcash') {
//                    $message = $this->jazzCash($transactionId, $amount, $request);
//                    $data = json_decode($message->getContent(), true);
//                }
                if ($request->payment_method == 'jazzcash') {
                    $paymentResponse = $this->jazzCash($transactionId, $amount, $request);
                    if (is_string($paymentResponse)) {
                        return response()->json([
                            'success' => false,
                            'message' => 'Payment Failed due to Wrong Information',
                        ], 500);
                    }
                    $message = $paymentResponse->getContent();
                    $data = json_decode($message, true);
                } elseif ($request->payment_method == 'direct-bank') {
                    $message = $this->directBank($transactionId, $amount, $request);
                } elseif ($request->payment_method == 'mcb') {
                    return $this->processMcbPayment($transactionId, $amount, $request, $auctionSheetDetail);
                }
            }


            if (!empty($data['success']) && $data['success'] === true) {
                $txnRefNo = $data['message']['pp_TxnRefNo'];
                $auction_id = request()->get('auction_id');
                //                $auctionSheet = AuctionSheetModel::where('auction_id', $auction_id)->first();
                $auctionSheet = AuctionSheetModel::where('chassis_number', $request->chassis)->first();
                if (!$auctionSheet) {
                    $auctionSheet = $this->findOrCreateAuctionSheetReport($request->chassis, $auction_id);
                    $auctionSheetDetail->auction_sheet_id = $auctionSheet->id;
                    $auctionSheetDetail->save();
                } else {
                    $auctionSheetDetail->auction_sheet_id = $auctionSheet->id;
                    $auctionSheetDetail->save();
                }

                $this->sendSms($request->name, $request->phone_number);
                $this->sendEmails($request, $data);

                return response()->json([
                    'success' => true,
                    'message' => 'Payment Successfull',
                    'transaction_number' => $txnRefNo ? $txnRefNo : Null,
                ]);

            }
            if ($message == true) {
                $auction_id = request()->get('auction_id');
                $auctionSheet = AuctionSheetModel::where('chassis_number', $request->chassis)->first();
                if (!$auctionSheet) {
                    $auctionSheet = $this->findOrCreateAuctionSheetReport($request->chassis, $auction_id);
                    $auctionSheetDetail->auction_sheet_id = $auctionSheet->id;
                    $auctionSheetDetail->save();
                } else {
                    $auctionSheetDetail->auction_sheet_id = $auctionSheet->id;
                    $auctionSheetDetail->save();
                }

                if ($request->payment_method == 'direct-bank') {
                    $this->sendEmails($request, $data);
                } else {
                    $quota = AuctionSheetQuota::find($request->quota_id);
                    $quota->decrement('quota');
                    $this->autoMail($auctionSheetDetail, $auctionSheet);
                }

                return response()->json([
                    'success' => true,
                    'message' => 'Payment Successfull',
                ]);

            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Payment Failed due to Quota',
                ], 500);
            }
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function checkQuota()
    {
        $user = auth('sanctum')->user();
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'your login session has been expired.Please login to continue',
                'data' => [
                    'isQuotaAvailable' => null
                ]
            ], 401);

        }
        $quota = AuctionSheetQuota::with('user')->where('user_id', $user->id)
            ->where('quota', '>', 0)
            ->where('status', 1)
            ->whereDate('valid_date', '>=', Carbon::today())
            ->first();

        if (!is_null($quota)) {
            return response()->json([
                'success' => true,
                'message' => 'Quota available.',
                'data' => [
                    'isQuotaAvailable' => true,
                    'quota' => $quota,
                ]
            ]);
        }
        return response()->json([
            'success' => false,
            'message' => 'No available quota found for the user.',
            'data' => [
                'isQuotaAvailable' => false
            ]
        ], 404);
    }

    public function directBank($transactionId, $amount, $request)
    {
        try {
            if ($request->images && $request->transaction_number) {

                $image1 = null;
                $image2 = null;
                $images = $request->images;
                $dir = public_path('uploads/auction');
                if (!file_exists($dir)) {
                    mkdir($dir, 0755, true);
                }
                foreach ($images as $key => $base64Image) {
                    if (preg_match('/^data:image\/(\w+);base64,/', $base64Image, $type)) {
                        $image = substr($base64Image, strpos($base64Image, ',') + 1);
                        $image = base64_decode($image);
                        $extension = $type[1];

                        $filename = time() . '_' . uniqid() . '.' . $extension;
                        $path = 'uploads/auction/' . $filename;
                        file_put_contents(public_path($path), $image);

                        if ($key === 0)
                            $image1 = $path;
                        if ($key === 1)
                            $image2 = $path;
                    }
                }


                $params['transaction_number'] = $request->transaction_number;
                $params['image1'] = $image1;
                $params['image2'] = $image2;
                AuctionSheetDetail::where('transaction_id', $transactionId)->update($params);

            }
            return response()->json([
                'success' => true,
                'message' => 'Payment has been submitted successfully.'
            ], 200);

        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }



    public function autoMail($auctionSheetDetail, $auctionSheet)
    {
        $emailData = [
            'name' => $auctionSheetDetail->name,
            'email' => $auctionSheetDetail->email,
            'id' => $auctionSheet->auction_id,
            'chassis_number' => $auctionSheet->chassis_number
        ];

        try {
            Mail::to($emailData['email'])->send(new AuctionSheetMail($emailData));
            $auctionSheetDetail->email_count = ($auctionSheetDetail->email_count ?? 0) + 1;
            $auctionSheetDetail->save();

        } catch (\Exception $e) {
            Log::info(exception_handler($e));
        }
    }

    public function sendEmails($request, $data)
    {
        try {
            $data = array_merge($data, [
                'name' => $request->name ?? 'Customer'
            ]);
            Mail::to($request->email)->send(new PaymentVerificationEmail($data, 'Auction Sheet Payment'));
        } catch (\Exception $e) {
            Log::info(exception_handler($e));
        }
        try {
            $users = \DB::select("SELECT users.email 
                        FROM users
                        JOIN model_has_roles ON model_has_roles.model_id = users.id
                        JOIN roles ON roles.id = model_has_roles.role_id
                        WHERE roles.name = ? AND model_has_roles.model_type = ?
                    ", ['Customer Support', 'App\\Models\\User']);
            $emails = array_column($users, 'email');
            if (count($emails) > 0) {
                Mail::to($emails)->send(new NewAuctionRequestEmail($data, 'New Auction Request Notification'));
            }
        } catch (\Exception $e) {
            Log::info(exception_handler($e));
        }
    }

    public function createMobileOrder(Request $request)
    {
        session()->forget(['mcbTransactionId', 'mcbSuccessIndicator', 'mcbSessionId']);

        $transactionId = 'AU-0' . AuctionSheetDetail::getNextId() . '-SH';
        $data = [
            'transaction_id' => $transactionId,
            'name' => $request->name,
            'email' => $request->email,
            'phone_number' => $request->number,
            'chassis_number' => $request->chassis,
            'payment_method' => 'mcb',
            'payment_status' => 'pending',
            'source' => 'mobile',
        ];
        $auctionSheetDetail = AuctionSheetDetail::create($data);

        $mcb = new Mcb();
        $response = $mcb->sendTransaction($request, (object) [
            'transaction_id' => $transactionId,
            'amount' => $request->input('amount', 999),
        ]);

        if ($response['status'] === 'success') {
            session([
                'mcbTransactionId' => $transactionId,
                'mcbSuccessIndicator' => $response['successIndicator'],
                'mcbSessionId' => $response['sessionId'],
            ]);

            return response()->json([
                'status' => 'success',
                'payment_url' => route('mcb.mobile.payment', ['transactionId' => $transactionId]) . '?sessionId=' . $response['sessionId'] . '&successIndicator=' . $response['successIndicator'],
                'transaction_id' => $transactionId,
                'session_id' => $response['sessionId'],
                'success_indicator' => $response['successIndicator'],
            ]);
        }

        $auctionSheetDetail->update(['payment_status' => 'fail']);
        return response()->json([
            'status' => 'error',
            'message' => $response['message'] ?? 'Failed to initiate MCB payment.',
        ], 400);
    }

    public function showMobilePaymentForm(Request $request, $transactionId)
    {
        $sessionId = $request->query('sessionId') ?? session('mcbSessionId');
        $successIndicator = $request->query('successIndicator') ?? session('mcbSuccessIndicator');

        if (!$sessionId || !$successIndicator) {
            abort(403, 'Invalid or missing session data.');
        }

        return view('front.auctionsheet.mcb_payment', [
            'sessionId' => $sessionId,
            'transactionId' => $transactionId,
            'merchantId' => config("mcb." . config('mcb.mode') . ".merchant_id"),
            'successIndicator' => $successIndicator,
        ]);
    }

    public function updatePaymentStatus(Request $request)
    {
        $transactionId = $request->input('transactionId');
        $auctionSheetDetail = AuctionSheetDetail::where('transaction_id', $transactionId)->first();

        $auctionSheetDetail->update([
            'payment_status' => 'paid',
            'updated_at' => now()
        ]);

        $data = [
            'transaction_id' => $auctionSheetDetail->transaction_id,
            'chassis_number' => $auctionSheetDetail->chassis_number,
            'email' => $auctionSheetDetail->email,
            'name' => $auctionSheetDetail->name,
        ];

        $this->sendEmails($request, $data);

        session()->forget(['mcbTransactionId', 'mcbSuccessIndicator', 'mcbSessionId']);

        return response()->json([
            'status' => 'success',
            'message' => 'true',
            'redirect' => route('auctionsheet.mcb_mobile_success', [
                'message' => 'true',
                'chassis' => $auctionSheetDetail->chassis_number,
                'transactionId' => $transactionId,
            ]),
        ]);
    }




}
