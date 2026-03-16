<?php
namespace App\Classes;

class Alfalah
{
    private $key1;
    private $key2;
    public $storeId;
    public $channelId;
    public $merchantId;
    public $merchantHash;
    public $merchantUsername;
    public $merchantPassword;
    private $URL;
    private $transactionTypeId;
    private $cipher;
    private $HS_IsRedirectionRequest;

    public function __construct()
    {
        $this->URL = config('payment.alfalah.mode') == 'sandbox' ? "https://sandbox.bankalfalah.com/HS/api/HSAPI/HSAPI" : "https://bankalfalah.com/HS/api/HSAPI/HSAPI";

        $this->key1 = config('payment.alfalah.key1');
        $this->key2 = config('payment.alfalah.key2');
        $this->storeId = config('payment.alfalah.storeId');
        $this->channelId = config('payment.alfalah.channelId');
        $this->merchantId = config('payment.alfalah.merchantId');
        $this->merchantHash = config('payment.alfalah.merchantHash');
        $this->merchantUsername = config('payment.alfalah.merchantUsername');
        $this->merchantPassword = config('payment.alfalah.merchantPassword');
        $this->transactionTypeId = "3";
        $this->cipher="aes-128-cbc";
        $this->HS_IsRedirectionRequest  = 0;

    }
    public function getHash($HS_ChannelId,$HS_IsRedirectionRequest,$HS_MerchantId, $HS_StoreId,$HS_ReturnURL,$HS_MerchantHash,$HS_MerchantUsername, $HS_MerchantPassword,$HS_TransactionReferenceNumber)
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
        $cipher_text = openssl_encrypt($mapString, $this->cipher, $this->key1,   OPENSSL_RAW_DATA , $this->key2);
        $hashRequest = base64_encode($cipher_text);
        return $hashRequest;
    }
    public function getHash2($AuthToken,$HS_ChannelId,$HS_ReturnURL,$HS_MerchantId,$HS_StoreId,$HS_MerchantHash,$HS_MerchantUsername,$HS_MerchantPassword,$HS_TransactionReferenceNumber,$TransactionAmount)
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

        $cipher_text = openssl_encrypt($mapStringSSo, $this->cipher, $this->key1,   OPENSSL_RAW_DATA , $this->key2);
        $hashRequest1 = base64_encode($cipher_text);
        return $hashRequest1;
    }

    public function getToken($HS_ReturnURL,$HS_TransactionReferenceNumber)
    {
        $hashRequest = $this->getHash($this->channelId,$this->HS_IsRedirectionRequest,$this->merchantId,$this->storeId,$HS_ReturnURL,$this->merchantHash,$this->merchantUsername,$this->merchantPassword,$HS_TransactionReferenceNumber);

        $fields = [
            "HS_ChannelId"=>$this->channelId,
            "HS_IsRedirectionRequest"=>$this->HS_IsRedirectionRequest,
            "HS_MerchantId"=> $this->merchantId,
            "HS_StoreId"=> $this->storeId,
            "HS_ReturnURL"=> $HS_ReturnURL,
            "HS_MerchantHash"=> $this->merchantHash,
            "HS_MerchantUsername"=> $this->merchantUsername,
            "HS_MerchantPassword"=> $this->merchantPassword,
            "HS_TransactionReferenceNumber"=> $HS_TransactionReferenceNumber,
            "HS_RequestHash"=> $hashRequest
        ];
        $fields_string = http_build_query($fields);
        try {
            //open connection
            $ch = curl_init();
            //set the url, number of POST vars, POST data
            curl_setopt($ch,CURLOPT_URL, $this->URL);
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
            //dd($e);
        }

    }
    public function redirectForm($token,$hashRequest2,$reference,$trans_amount,$reUrl)
    {
        $out = '<html lang="en">
                        <head>
                        
                        </head>
                        <body>
                          <form style="display: none" action="https://sandbox.bankalfalah.com/SSO/SSO/SSO" id="PageRedirectionForm" method="post" novalidate="novalidate">                                                              
                            <input id="AuthToken" name="AuthToken" type="hidden" value="'.$token.'">                                                                                                                                
                            <input id="RequestHash" name="RequestHash" type="hidden" value="'.$hashRequest2.'">                                                                                                                            
                            <input id="ChannelId" name="ChannelId" type="hidden" value="'.$this->channelId.'">                                                                                                                            
                            <input id="Currency" name="Currency" type="hidden" value="PKR">                                                                                                                               
                             <input id="IsBIN" name="IsBIN" type="hidden" value="0">                                                                                     
                            <input id="ReturnURL" name="ReturnURL" type="hidden" value="'.$reUrl.'">                                                                            
                             <input id="MerchantId" name="MerchantId" type="hidden" value="'.$this->merchantId.'">                                                                                                                           
                             <input id="StoreId" name="StoreId" type="hidden" value="'.$this->storeId.'">                                                                                                                     
                            <input id="MerchantHash" name="MerchantHash" type="hidden" value="'.$this->merchantHash.'">                                  
                            <input id="MerchantUsername" name="MerchantUsername" type="hidden" value="'.$this->merchantUsername.'">                                                                                                            
                            <input id="MerchantPassword" name="MerchantPassword" type="hidden" value="'.$this->merchantPassword.'">  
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
}
