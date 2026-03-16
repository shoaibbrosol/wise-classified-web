<?php

namespace App\Classes;
use GuzzleHttp\Client;
use DateTime;
use DateTimeZone;
use Illuminate\Support\Facades\Log;

class JazzCash
{
    private $merchantID;
    private $password;
    private $hashKey;
    private $postURL;
    private $client;
    public function __construct()
    {

//        $this->postURL    = config('jazzcash.post_url');
//        $this->merchantID = config('jazzcash.id');
//        $this->password   = config('jazzcash.password');
//        $this->hashKey    = config('jazzcash.hash_key');


        $mode = config('jazzcash.mode');
        $jazz = config("jazzcash.{$mode}");
        $this->postURL = $jazz['post_url'];
        $this->merchantID = $jazz['merchant_id'];
        $this->password = $jazz['password'];
        $this->hashKey = $jazz['hash_key'];

        $this->client = new Client();
    }
    public function generateSecureHash($params)
    {

        // Sort parameters A-Z and concatenate with hash key
        ksort($params);
        $sortedString =  $this->hashKey;
        foreach ($params as $key => $value) {
            if (!empty($value)) {
                $sortedString .= "&" . $value;
            }
        }
        // Return the SHA-256 HMAC hash
        return hash_hmac('sha256', $sortedString, $this->hashKey);
    }
    public function createTransaction($phone_number,$cnic_number,$amount, $billReference, $description)
    {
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
            'pp_MerchantID' => $this->merchantID,
            'pp_MobileNumber' => $phone_number,
            'pp_Password' => $this->password,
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
        $params['pp_SecureHash'] = $this->generateSecureHash($params);
        Log::info(json_encode($params));

        try {
            // Send POST request using Guzzle
            $response = $this->client->post($this->postURL.'/2.0/Purchase/DoMWalletTransaction', [
                'form_params' => $params
            ]);

            // Parse and return response
            return (object) json_decode($response->getBody()->getContents());
        } catch (\Exception $e) {
            // Handle exceptions
            return 'Error: ' . $e->getMessage();
        }
    }
    public function capturePayment($txnRefNo){
        $params = [
            'pp_TxnRefNo' => $txnRefNo,
            'pp_MerchantID' => $this->merchantID,
            'pp_Password' => $this->password,
        ];
        $params['pp_SecureHash'] = $this->generateSecureHash($params);

        try {
            // Send POST request using Guzzle for Status Inquiry
            $response = $this->client->post($this->postURL.'/PaymentInquiry/Inquire', [
                'form_params' => $params
            ]);

            // Parse and return response
            return (object) json_decode($response->getBody()->getContents());


        } catch (\Exception $e) {
            // Log error
            return 'Error: ' . $e->getMessage();
        }
    }
}