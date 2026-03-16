<?php

namespace extras\plugins\jazzcash;

use App\Helpers\Num;
use App\Models\Post;
use App\Models\User;
use extras\plugins\jazzcash\app\Traits\InstallTrait;
use GuzzleHttp\Client;
use Illuminate\Http\Request;
use App\Services\Payment;
use App\Models\Package;
use DateTime;
use DateTimeZone;


class Jazzcash extends Payment
{
	use InstallTrait;
    private static $merchantID;
    private static $password;
    private static $hashKey;
    private static $returnURL;
    private static $postURL;
    private static $client;
    public static function init()
    {
        self::$postURL = env('JAZZ_CASH_MOD', 'sandbox') == 'sandbox' ? "https://sandbox.jazzcash.com.pk/ApplicationAPI/Api" : "https://payments.jazzcash.com.pk/ApplicationAPI/Api";
        // JazzCash credentials (replace with actual credentials)
        self::$merchantID = env('JAZZ_CASH_ID', 'MC125554');
        self::$password = env('JAZZ_CASH_PASSWORD', 'e999yvx9yy');
        self::$hashKey = env('JAZZ_CASH_HASHKEY', 's13179syt5'); // Integrity salt
        // Guzzle client setup
        self::$client = new Client();
    }
    public static function generateSecureHash($params)
    {

        // Sort parameters A-Z and concatenate with hash key
        ksort($params);
        $sortedString =  self::$hashKey;
        foreach ($params as $key => $value) {
            if (!empty($value)) {
                $sortedString .= "&" . $value;
            }
        }
        // Return the SHA-256 HMAC hash
        return hash_hmac('sha256', $sortedString, self::$hashKey);
    }
    public static function createTransaction($phone_number,$cnic_number,$amount, $billReference, $description)
    {
        self::init();
        $txnDateTime = date('YmdHis');
        $txnExpiryDateTime = date('YmdHis', strtotime('+3 Days'));
        $now = new DateTime('now', new DateTimeZone('Asia/Karachi'));
        $txnRefNumber = $now->format('YmdHis');
        $randomString = substr(str_shuffle("9123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ"), 0, 6);
        $txnRefNumber .= $randomString;

        $params = [
            'pp_Amount' => $amount * 100,
            'pp_BillReference' => $billReference,
            'pp_CNIC' => $cnic_number,
            'pp_Description' => $description,
            'pp_Language' => 'EN',
            'pp_MerchantID' => self::$merchantID,
            'pp_MobileNumber' => $phone_number,
            'pp_Password' => self::$password,
            'pp_TxnCurrency' => 'PKR',
            'pp_TxnDateTime' => $txnDateTime,
            'pp_TxnExpiryDateTime' => $txnExpiryDateTime,
            'pp_TxnRefNo' => $txnRefNumber, // Ensure it's now 20 characters
            'ppmpf_1' => '',
            'ppmpf_2' => '',
            'ppmpf_3' => '',
            'ppmpf_4' => '',
            'ppmpf_5' => '',
        ];
        $params['pp_SecureHash'] = self::generateSecureHash($params);
        try {
            // Send POST request using Guzzle
            $response = self::$client->post(self::$postURL.'/2.0/Purchase/DoMWalletTransaction', [
                'form_params' => $params
            ]);

            // Parse and return response
            return (object) json_decode($response->getBody()->getContents());
        } catch (\Exception $e) {
            // Handle exceptions
            return 'Error: ' . $e->getMessage();
        }
    }
    public static function capturePayment($txnRefNo){
        $params = [
            'pp_TxnRefNo' => $txnRefNo,
            'pp_MerchantID' => self::$merchantID,
            'pp_Password' => self::$password,
        ];
        $params['pp_SecureHash'] = self::generateSecureHash($params);

        try {
            // Send POST request using Guzzle for Status Inquiry
            $response = self::$client->post(self::$postURL.'/PaymentInquiry/Inquire', [
                'form_params' => $params
            ]);

            // Parse and return response
            return (object) json_decode($response->getBody()->getContents());


        } catch (\Exception $e) {
            // Log error
            return 'Error: ' . $e->getMessage();
        }
    }
    /**
	 * Send Payment
	 *
	 * @param \Illuminate\Http\Request $request
	 * @param \App\Models\Post|\App\Models\User $payable
	 * @param array $resData
	 * @return \Illuminate\Http\JsonResponse|\Illuminate\Http\RedirectResponse
	 */
    public static function sendPayment(Request $request, Post|User $payable, array $resData = [])
	{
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

        $referenceId = uniqid( true);


        // Local Parameters
        $localParams = parent::getLocalParameters($request, $payable, $package);

// Try to make the Payment
try {
    $response = self::createTransaction($request->phone_number,$request->cnic_number,$amount, $referenceId,$referenceId);

    if($response->pp_ResponseCode=='000'&& $response->pp_TxnRefNo){

            $captureResponse = self::capturePayment($response->pp_TxnRefNo);
            if ($captureResponse->pp_ResponseCode=='000') {
                $localParams['transaction_id'] = $response->pp_TxnRefNo;
                return parent::paymentConfirmationActions($payable, $localParams);
            }else{
                // Apply actions when Payment failed
                return parent::paymentFailureActions($payable, 'Error during JazzCash order creation.');
            }

        }else{
            // Apply actions when Payment failed
            return parent::paymentFailureActions($payable, 'Error during JazzCash order creation.');
        }
    } catch (\Exception $e) {

        // Apply actions when API failed
        return parent::paymentApiErrorActions($payable, $e);

    }
    }

}
