<?php

namespace extras\plugins\faysalbank;

use App\Helpers\Num;
use App\Models\Package;
use App\Models\Post;
use App\Models\User;
use App\Services\Payment;
use extras\plugins\faysalbank\app\Traits\InstallTrait;
use Illuminate\Http\Request;
use GuzzleHttp\Client;

class Faysalbank extends Payment
{
    use InstallTrait;
    private static $url;
    private static $url2;
    private static $merchant_id;
    private static $secured_key;
    private static $currency_code;
    private static $client;
    private static $test_checkbox;

    public static function init()
    {
        self::$url = config('payment.faysalbank.mode') == 'sandbox'
            ? 'https://ipguat.apps.net.pk/Ecommerce/api/Transaction/GetAccessToken':
            'https://ipg1.apps.net.pk/Ecommerce/api/Transaction/GetAccessToken';
        self::$url2 = config('payment.faysalbank.mode') == 'sandbox'
            ? 'https://ipguat.apps.net.pk/Ecommerce/api/Transaction/PostTransaction':
            'https://ipg1.apps.net.pk/Ecommerce/api/Transaction/PostTransaction';
        self::$test_checkbox = config('payment.faysalbank.mode') == 'sandbox' ? 1: '';

        self::$merchant_id = config('payment.faysalbank.merchant_id');
        self::$secured_key = config('payment.faysalbank.secured_key');
        self::$currency_code = 'PKR';
        self::$client = new Client();

    }
    public static function getAccessToken($basket_id, $trans_amount)
    {
        // Prepare POST parameters
        $postData = [
            'MERCHANT_ID' => self::$merchant_id,
            'SECURED_KEY' => self::$secured_key,
            'BASKET_ID' => $basket_id,
            'TXNAMT' => $trans_amount,
            'CURRENCY_CODE' => self::$currency_code,
        ];

        try {
            // Send POST request using Guzzle
            $response =self::$client->post(self::$url, [
                'form_params' => $postData,
                'headers' => [
                    'User-Agent' => 'GuzzleHttp/PHP FaysalBank API',
                ],
            ]);

            $payload = json_decode($response->getBody()->getContents(), true);


            // Check for valid response
            if (!$payload || !isset($payload['ACCESS_TOKEN'])) {
                return new \Exception('Invalid response from FaysalBank API: '.json_encode($payload));
            }
            $payload['SIGNATURE'] = substr(str_shuffle('0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ'), 0, 30);;
            $payload['test_checkbox'] = self::$test_checkbox;

            return $payload;
        } catch (\Exception $e) {

            return 'Error: ' . $e->getMessage();
        }
    }
    public static function redirectForm($responce,$basket_id,$trans_amount,$reUrl,$fUrl,$payable)
    {
        $out = '<html lang="en">
                        <head>
                            <link rel="stylesheet" type="text/css" href="form.css">
                            <!-- CSS Bootstrap -->
                            <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
                        </head>
                        <body>
                         <h2 style="text-align: center;">PayFast Code For Redirection Payment Request</h2>
                           <form  style="text-align: center;" class="form-inline" id="PayFast_payment_form" name="PayFast-payment-form" method="post" action="'.self::$url2.'">
                            CURRENCY_CODE: <input type="TEXT" name="CURRENCY_CODE" value="'.self::$currency_code.'" /><br /> <br>
                            Merchant_ID: <input type="TEXT" name="MERCHANT_ID" value="'.self::$merchant_id.'" /><br /> <br>
                            MERCHANT_NAME: <input type="TEXT" name="MERCHANT_NAME" value="Wise Market" /><br /> <br>
                            TOKEN: <input type="TEXT" name="TOKEN" value="'.$responce['ACCESS_TOKEN'].'" /><br /> <br>
                            BASKET_ID: <input type="TEXT" name="BASKET_ID" value="'.$basket_id.'" /><br /> <br>
                            TXNAMT: <input type="TEXT" name="TXNAMT" value="'.$trans_amount.'" /><br /> <br>     
                            ORDER_DATE: <input type="TEXT" name="ORDER_DATE" value="'.date("Y-m-d H:i:s", time()).'" /><br /> <br>
                            SUCCESS_URL: <input type="TEXT" name="SUCCESS_URL" value="'.$reUrl.'" /><br /> <br>
                            FAILURE_URL: <input type="TEXT" name="FAILURE_URL" value="'.$fUrl.'" /><br /> <br>
                            CHECKOUT_URL: <input type="TEXT" name="CHECKOUT_URL" value="'.$reUrl.'" /><br /> <br>
                            CUSTOMER_EMAIL_ADDRESS: <input type="TEXT" name="CUSTOMER_EMAIL_ADDRESS" value="'.$payable->email.'" /><br /> <br>
                            CUSTOMER_MOBILE_NO: <input type="TEXT" name="CUSTOMER_MOBILE_NO" value="923364817967" /><br /> <br>
                            SIGNATURE: <input type="TEXT" name="SIGNATURE" value="'.$responce['SIGNATURE'].'" /><br /> <br>
                            VERSION: <input type="TEXT" name="VERSION" value="MERCHANT-CART-0.1" /><br /> <br>
                            Item Description: <input type="TEXT" name="TXNDESC" value="Item Purchased from Cart" /><br /> <br>
                            Proccode: <input type="TEXT" name="PROCCODE" value="00" /><br /> <br>
                            Transaction Type: <input type="TEXT" name="TRAN_TYPE" value="ECOMM_PURCHASE" /><br /> <br>
                            Store ID/Terminal ID (optional): <input type="TEXT" name="STORE_ID" value="" /><br /> <br>
                            Create Recurring Token: 
                            <SELECT name="RECURRING_TXN">
                                <option value="">Do NOT Create Token</option>
                                <option value="TRUE">YES, Create Token</option>
                            </SELECT>
                            <br /> <br>
                    
                            <!-- Hiden Values -->
                    
                            <INPUT TYPE="HIDDEN" NAME="MERCHANT_USERAGENT" value="Mozilla/5.0 (Windows NT 6.1; Win64; x64; rv:47.0) Gecko/20100101 Firefox/47.0">
                            <INPUT TYPE="HIDDEN" NAME="ITEMS[0][SKU]" value="SAMPLE-SKU-01">
                            <INPUT TYPE="HIDDEN" NAME="ITEMS[0][NAME]" value="Premium">
                            <INPUT TYPE="HIDDEN" NAME="ITEMS[0][PRICE]" value="'.$trans_amount.'">
                            <INPUT TYPE="HIDDEN" NAME="ITEMS[0][QTY]" value="1">
                           
                    
                            <!-- Hiden Values -->
                    
                            <!-- <input type="SUBMIT" value="SUBMIT"> -->
                            <div class="row">
                                <div class="col-md-12" style="text-align: center;">
                                    <input type="submit" id="submitBtn" value="Submit">
                                </div>
                            </div>
                        </form>
       <script>
//            document.addEventListener("DOMContentLoaded", function() {
//                document.getElementById("PayFast_payment_form").submit();
//            });
        </script>
                        <script src="form.js"></script>
                        <!-- JS Bootstrap -->
                        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
                        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>
                        
                        </body>
                    </html>';

        echo $out;
        exit();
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

        $referenceId =   'ITEM-AZ'.rand(1,9999);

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

        // Local Parameters
        $localParams = parent::getLocalParameters($request, $payable, $package);

        // Try to make the Payment
        try {
            $response = self::getAccessToken($referenceId,$amount);
            session()->put('params', $localParams);
            session()->save();
            self::redirectForm($response,$referenceId,$amount,$paymentReturnUrl,$paymentCancelUrl,$payable);

        } catch (\Exception $e) {dd($e);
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

        // Replace patterns in URLs
        parent::$uri = parent::replacePatternsInUrls($payable, parent::$uri);



        // Try to make the Payment
        try {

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