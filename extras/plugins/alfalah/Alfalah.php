<?php

namespace extras\plugins\alfalah;

use App\Helpers\Num;
use App\Models\Package;
use App\Models\Post;
use App\Models\User;
use App\Services\Payment;
use extras\plugins\alfalah\app\Traits\InstallTrait;
use Illuminate\Http\Request;

class Alfalah extends Payment
{
    use InstallTrait;
    private static $key1;
    private static $key2;
    private static $storeId;
    private static $channelId;
    private static $merchantId;
    private static $merchantHash;
    private static $merchantUsername;
    private static $merchantPassword;
    private static $URL;
    private static $transactionTypeId;
    private static $cipher;
    private static $HS_IsRedirectionRequest;

    public static function init()
    {
        self::$URL = config('payment.alfalah.mode') == 'sandbox' ? "https://sandbox.bankalfalah.com/HS/api/HSAPI/HSAPI" : "https://bankalfalah.com/HS/api/HSAPI/HSAPI";

        self::$key1 = config('payment.alfalah.key1');
        self::$key2 = config('payment.alfalah.key2');
        self::$storeId = config('payment.alfalah.storeId');
        self::$channelId = config('payment.alfalah.channelId');
        self::$merchantId = config('payment.alfalah.merchantId');
        self::$merchantHash = config('payment.alfalah.merchantHash');
        self::$merchantUsername = config('payment.alfalah.merchantUsername');
        self::$merchantPassword = config('payment.alfalah.merchantPassword');
        self::$transactionTypeId = "3";
        self::$cipher="aes-128-cbc";
        self::$HS_IsRedirectionRequest  = 0;

    }
    public static function getHash($HS_ChannelId,$HS_IsRedirectionRequest,$HS_MerchantId, $HS_StoreId,$HS_ReturnURL,$HS_MerchantHash,$HS_MerchantUsername, $HS_MerchantPassword,$HS_TransactionReferenceNumber)
    {
        $mapString =
            "HS_ChannelId=$HS_ChannelId"
            . "&HS_IsRedirectionRequest=$HS_IsRedirectionRequest"
            . "&HS_MerchantId=$HS_MerchantId"
            . "&HS_StoreId=$HS_StoreId"
            . "&HS_ReturnURL=$HS_ReturnURL"
            . "&HS_MerchantHash=$HS_MerchantHash"
            . "&HS_MerchantUsername=$HS_MerchantUsername"
            . "&HS_MerchantPassword=$HS_MerchantPassword"
            . "&HS_TransactionReferenceNumber=$HS_TransactionReferenceNumber";
        $cipher_text = openssl_encrypt($mapString, self::$cipher, self::$key1,   OPENSSL_RAW_DATA , self::$key2);
        $hashRequest = base64_encode($cipher_text);
        return $hashRequest;
    }
    public static function getHash2($AuthToken,$HS_ChannelId,$HS_ReturnURL,$HS_MerchantId,$HS_StoreId,$HS_MerchantHash,$HS_MerchantUsername,$HS_MerchantPassword,$HS_TransactionReferenceNumber,$TransactionAmount)
    {
        //$AuthToken = self::getToken($HS_ReturnURL,$HS_TransactionReferenceNumber);

        $RequestHash1 = NULL;
        $Currency = "PKR";
        $IsBIN =0;
        $mapStringSSo =
            "AuthToken=$AuthToken"
            . "&RequestHash=$RequestHash1"
            . "&ChannelId=$HS_ChannelId"
            . "&Currency=$Currency"
            . "&IsBIN=$IsBIN"
            . "&ReturnURL=$HS_ReturnURL"
            . "&MerchantId=$HS_MerchantId"
            . "&StoreId=$HS_StoreId"
            . "&MerchantHash=$HS_MerchantHash"
            . "&MerchantUsername=$HS_MerchantUsername"
            . "&MerchantPassword=$HS_MerchantPassword"
            . "&TransactionTypeId=3"
            . "&TransactionReferenceNumber=$HS_TransactionReferenceNumber"
            . "&TransactionAmount=$TransactionAmount";

        $cipher_text = openssl_encrypt($mapStringSSo, self::$cipher, self::$key1,   OPENSSL_RAW_DATA , self::$key2);
        $hashRequest1 = base64_encode($cipher_text);
        return $hashRequest1;
    }

    public static function getToken($HS_ReturnURL,$HS_TransactionReferenceNumber)
    {
        $hashRequest = self::getHash(self::$channelId,self::$HS_IsRedirectionRequest,self::$merchantId,self::$storeId,$HS_ReturnURL,self::$merchantHash,self::$merchantUsername,self::$merchantPassword,$HS_TransactionReferenceNumber);

        $fields = [
            "HS_ChannelId"=>self::$channelId,
            "HS_IsRedirectionRequest"=>self::$HS_IsRedirectionRequest,
            "HS_MerchantId"=> self::$merchantId,
            "HS_StoreId"=> self::$storeId,
            "HS_ReturnURL"=> $HS_ReturnURL,
            "HS_MerchantHash"=> self::$merchantHash,
            "HS_MerchantUsername"=> self::$merchantUsername,
            "HS_MerchantPassword"=> self::$merchantPassword,
            "HS_TransactionReferenceNumber"=> $HS_TransactionReferenceNumber,
            "HS_RequestHash"=> $hashRequest
        ];
        $fields_string = http_build_query($fields);
        try {
            //open connection
            $ch = curl_init();
            //set the url, number of POST vars, POST data
            curl_setopt($ch,CURLOPT_URL, self::$URL);
            curl_setopt($ch,CURLOPT_POST, true);
            curl_setopt($ch,CURLOPT_POSTFIELDS, $fields_string);
            //So that curl_exec returns the contents of the cURL; rather than echoing it
            curl_setopt($ch,CURLOPT_RETURNTRANSFER, true);
            //execute post
            $result = curl_exec($ch);
            $handshake =  json_decode($result);
            $handshake =  json_decode($handshake);

            $AuthToken = $handshake->AuthToken;

            return $AuthToken;
        }catch (\Exception $e){
            dd($e);
        }

    }
    public static function redirectForm($token,$hashRequest2,$reference,$trans_amount,$reUrl)
    {
        $out = '<html lang="en">
                        <head>
                        
                        </head>
                        <body>
                          <form style="display: none" action="https://sandbox.bankalfalah.com/SSO/SSO/SSO" id="PageRedirectionForm" method="post" novalidate="novalidate">                                                              
                            <input id="AuthToken" name="AuthToken" type="hidden" value="'.$token.'">                                                                                                                                
                            <input id="RequestHash" name="RequestHash" type="hidden" value="'.$hashRequest2.'">                                                                                                                            
                            <input id="ChannelId" name="ChannelId" type="hidden" value="'.self::$channelId.'">                                                                                                                            
                            <input id="Currency" name="Currency" type="hidden" value="PKR">                                                                                                                               
                             <input id="IsBIN" name="IsBIN" type="hidden" value="0">                                                                                     
                            <input id="ReturnURL" name="ReturnURL" type="hidden" value="'.$reUrl.'">                                                                            
                             <input id="MerchantId" name="MerchantId" type="hidden" value="'.self::$merchantId.'">                                                                                                                           
                             <input id="StoreId" name="StoreId" type="hidden" value="'.self::$storeId.'">                                                                                                                     
                            <input id="MerchantHash" name="MerchantHash" type="hidden" value="'.self::$merchantHash.'">                                  
                            <input id="MerchantUsername" name="MerchantUsername" type="hidden" value="'.self::$merchantUsername.'">                                                                                                            
                            <input id="MerchantPassword" name="MerchantPassword" type="hidden" value="'.self::$merchantPassword.'">  
                        <input id="TransactionTypeId" name="TransactionTypeId" type="hidden" value="3"> 
                            <input autocomplete="off" id="TransactionReferenceNumber" name="TransactionReferenceNumber" placeholder="Order ID" type="hidden" value="'.$reference.'">                                  
                            <input autocomplete="off"  id="TransactionAmount" name="TransactionAmount" placeholder="Transaction Amount" type="hidden" value="'.$trans_amount.'">  
                                     <br>
                         <center>	<button type="submit" class="btn btn-custon-four btn-danger" id="run">PAY ONLINE</button>        </center>                                                                                                    
                         </form> 
                           <script>
                                document.addEventListener("DOMContentLoaded", function() {
                                   
                                    document.getElementById("PageRedirectionForm").submit();
                                });
                            </script>
                       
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

        $referenceId =   rand(0,1786612);

        // Get the current session ID
        $sessionId = session()->getId();

        // Get the payment callback URL
        $paymentReturnUrl = parent::$uri['paymentReturnUrl'];
//        $paymentReturnUrl .= str_contains($paymentReturnUrl, '?') ? '&' : '?';
//        $paymentReturnUrl .= 'sessionId=' . $sessionId;

        // Get the payment cancel callback URL
        $paymentCancelUrl = parent::$uri['paymentCancelUrl'];
        $paymentCancelUrl .= str_contains($paymentCancelUrl, '?') ? '&' : '?';
        $paymentCancelUrl .= 'sessionId=' . $sessionId;


        // Local Parameters
        $localParams = parent::getLocalParameters($request, $payable, $package);

        // Try to make the Payment
        try {
            $token = self::getToken($paymentReturnUrl,$referenceId);
            $hashRequest2 = self::getHash2($token,self::$channelId,$paymentReturnUrl,self::$merchantId,self::$storeId,self::$merchantHash,self::$merchantUsername,self::$merchantPassword,$referenceId,$amount);

            // Save local parameters into session
            session()->put('params', $localParams);
            session()->save(); // If redirection to an external URL will be done using PHP header() function
            self::redirectForm($token,$hashRequest2,$referenceId,$amount,$paymentReturnUrl);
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
        // Replace patterns in URLs
        parent::$uri = parent::replacePatternsInUrls($payable, parent::$uri);


        try {


            if ($_GET['RC'] && $_GET['RC'] == '00' && $_GET['TS'] && $_GET['TS'] == 'P'){
                $params['transaction_id'] = $_GET['RC'];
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
