<?php

namespace extras\plugins\askari;

use App\Helpers\Num;
use App\Models\Package;
use App\Models\Post;
use App\Models\User;
use App\Services\Payment;
use extras\plugins\askari\app\Traits\InstallTrait;
use Illuminate\Http\Request;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Http;

class Askari extends Payment
{
    use InstallTrait;

    private static $tokenUrl;
    private static $paymentUrl;
    private static $institution_id;
    private static $secured_key;

    public static function init()
    {
        self::$tokenUrl = config('payment.askari.mode') == 'sandbox' ? "https://testcheckout.kuickpay.com/api/KPToken" : "https://checkout.kuickpay.com/api/KPToken";
        self::$paymentUrl = config('payment.askari.mode') == 'sandbox' ? "https://testcheckout.kuickpay.com/api/Redirection" : "https://checkout.kuickpay.com/api/Redirection";
        self::$institution_id = config('payment.askari.institution_id');
        self::$secured_key = config('payment.askari.secured_key');

    }
    private static function accessToken()
    {
        try {


            $response = Http::withHeaders([
                'Accept' => 'application/json',
                'Content-Type' => 'application/json',
            ])->post( self::$tokenUrl, [
                'institutionID' =>  self::$institution_id,
                'kuickpaySecuredKey' =>  self::$secured_key
            ]);

            $body = $response->json();

            if (!isset($body['auth_token'])) {
                throw new \Exception("Authentication token missing in response. Response: " . json_encode($body));
            }

            return $body['auth_token'];

        } catch (\Exception $e) {
            throw new \Exception("Failed to retrieve access token.");
        }
    }
    /**
     * Send Payment
     *
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Post|\App\Models\User $payable
     * @param array $resData
     * @return \Illuminate\Http\JsonResponse|\Illuminate\Http\RedirectResponse
     * @throws \Exception
     */
    public static function sendPayment(Request $request, Post|User $payable, array $resData = [])
	{
	    self::init();
		// Set the right URLs
		parent::setRightUrls($resData);

		// Get the Package
		$package = Package::find($request->input('package_id'));

		// Don't make a payment if 'price' = 0 or null
		if (empty($package) || $package->price <= 0) {
			return redirect()->to(parent::$uri['previousUrl'] . '?error=package')->withInput();
		}

        // Don't make payment if selected Package is not compatible with payable (Post|User)
        if (!parent::isPayableCompatibleWithPackage($payable, $package)) {
            return redirect()->to(parent::$uri['previousUrl'] . '?error=packageType')->withInput();
        }

        // Get the amount
        $amount = Num::toFloat($package->price);

        $referenceId =   rand(0,1786612);

        // Get the current session ID
        $sessionId = session()->getId();

        // Get the payment callback URL
        $paymentReturnUrl = parent::$uri['paymentReturnUrl'];
        $paymentReturnUrl .= str_contains($paymentReturnUrl, '?') ? '&' : '?';
        $paymentReturnUrl .= 'sessionId=' . $sessionId;

        // Get the payment cancel callback URL
        $paymentCancelUrl = parent::$uri['paymentCancelUrl'];
        $paymentCancelUrl .= str_contains($paymentCancelUrl, '?') ? '&' : '?';
        $paymentCancelUrl .= 'sessionId=' . $sessionId;

                // API Parameters
        $authToken = self::accessToken();

        if (!$authToken) {
            throw new \Exception("Failed to retrieve authentication token.");
        }

        $signature = md5(self::$institution_id . $referenceId . $amount . self::$secured_key);
        $postData = [
            'InstitutionID'          => self::$institution_id,
            'OrderID'                => $referenceId,
            'MerchantName'           => 'WiseMarket',
            'Amount'                 => $amount,
            'TransactionDescription' => 'Order Payment',
            'CustomerMobileNumber'   => '923364817963',
            'CustomerEmail'          => $payable->email,
            'SuccessUrl'             => $paymentReturnUrl,
            'FailureUrl'             => $paymentCancelUrl,
            'OrderDate'              => now()->format('Y-m-d'),
            'CheckoutUrl'            => $paymentReturnUrl,
            'Token'                  => $authToken,
            'Signature'              => $signature
        ];


// Local Parameters
        $localParams = parent::getLocalParameters($request, $payable, $package);

        // Try to make the Payment
        try {

            $response = Http::withHeaders([
                'Accept' => 'application/json',
                'Content-Type' => 'application/json'
            ])->asForm()->post(self::$paymentUrl, $postData);

            if ($response->successful()) {
                $data = $response->handlerStats();
                if (isset($body['error'])) {
                    throw new \Exception("Payment request failed: " . $data['url']['error']);
                }

                // Save local parameters into session
                session()->put('params', $localParams);
                session()->save(); // If redirection to an external URL will be done using PHP header() function

                // Redirect the user to the payment page
                redirectUrl($data['url']);
            } else {
                throw new \Exception("Payment request failed with status: " . $response->status());
            }


        } catch (\Exception $e) {
            // Apply actions when API failed
            return parent::paymentApiErrorActions($payable, $e);

        }
}

/**
 * NOTE: Not managed by a route.
 * Check the method: \App\Http\Controllers\Api\Payment\MakePayment::paymentConfirmation()
 *
 * @param \App\Models\Post|\App\Models\User $payable
 * @param array $params
 * @return \Illuminate\Http\JsonResponse|\Illuminate\Http\RedirectResponse
 * @throws \Exception
 */
    public static function paymentConfirmation(Post|User $payable, array $params)
	{dd($_GET);

        // Replace patterns in URLs
        parent::$uri = parent::replacePatternsInUrls($payable, parent::$uri);

        // Try to make the Payment
        try {
            if ($_GET['response_code'] == '00'){
                $params['transaction_id'] = $_GET['response_code'];
                // Apply actions after successful Payment
                return parent::paymentConfirmationActions($payable, $params);
            }
            else {
                // Apply actions when Payment failed
                return parent::paymentFailureActions($payable);
            }

        } catch (\Exception $e) {
            // Apply actions when API failed
            return parent::paymentApiErrorActions($payable, $e);

        }
    }
}