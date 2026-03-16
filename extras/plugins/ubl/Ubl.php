<?php

namespace extras\plugins\ubl;

use App\Helpers\Num;
use App\Models\Package;
use App\Models\Post;
use App\Models\User;
use App\Services\Payment;
use extras\plugins\ubl\app\Traits\InstallTrait;
use Illuminate\Http\Request;
use GuzzleHttp\Client;


class Ubl extends Payment
{
    use InstallTrait;
    private static $Customer;
    private static $password;
    private static $UserName;
    private static $URL;

    public static function init()
    {
        self::$URL = config('payment.ubl.mode') == 'sandbox' ? "https://demo-ipg.ctdev.comtrust.ae:2443" : "https://ipg.comtrust.ae:2443";

        self::$Customer = config('payment.ubl.customer');
        self::$password = config('payment.ubl.password');
        self::$UserName = config('payment.ubl.username');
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

        $referenceId =  substr(hash('sha256', uniqid('', true)), 0, 16);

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
        $client = new Client();
       // $url = 'https://demo-ipg.ctdev.comtrust.ae:2443'; // Replace with the actual API endpoint
        $headers = [
            'Content-Type' => 'application/json',
            'Accept' => 'application/json',
        ];

        $requestBody = [
            "Registration" => [
                "Currency" => "PKR",
                "ReturnPath" => $paymentReturnUrl,
                "TransactionHint" => "CPT:Y;VCC:Y;",
                "OrderID" => $referenceId,
                "Store" => "0000",
                "Terminal" => "0000",
                "Channel" => "Web",
                "Amount" => $amount,
                "Customer" => self::$Customer,
                "OrderName" => "Paybill",
                "UserName" => self::$UserName,
                "Password" => self::$password
            ]
        ];

        // Local Parameters
        $localParams = parent::getLocalParameters($request, $payable, $package);

        // Try to make the Payment
        try {

            $response = $client->post(self::$URL, [
                'headers' => $headers,
                'json' => $requestBody
            ]);
            $result = json_decode($response->getBody()->getContents(),true);

            $reUrl = $result['Transaction']['PaymentPortal'];
            $localParams['transaction_id'] = $result['Transaction']['TransactionID'];
            // Save local parameters into session
            session()->put('params', $localParams);
            session()->save(); // If redirection to an external URL will be done using PHP header() function

            // Redirect the user to the payment page
            redirectUrl($reUrl);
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
	{
        self::init();
    // Replace patterns in URLs
        parent::$uri = parent::replacePatternsInUrls($payable, parent::$uri);

        $client = new Client();
       // $url = 'https://demo-ipg.ctdev.comtrust.ae:2443'; // Replace with the actual API endpoint
        $headers = [
            'Content-Type' => 'application/json',
            'Accept' => 'application/json',
        ];

        $requestBody = [
            "Finalization" => [
                "TransactionID" => $params['transaction_id'],
                "Customer" => self::$Customer,
                "UserName" => self::$UserName,
                "Password" => self::$password
            ]
        ];
        // Try to make the Payment
        try {
            $response = $client->post(self::$URL, [
                'headers' => $headers,
                'json' => $requestBody
            ]);
            $result = json_decode($response->getBody()->getContents(),true);
            if ($result['Transaction']['ResponseCode'] == 0){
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