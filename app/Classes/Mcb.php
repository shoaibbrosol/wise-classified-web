<?php

namespace App\Classes;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use GuzzleHttp\Client;
use Illuminate\Support\Str;

class Mcb
{
    private $merchantId;
    private $apiUsername;
    private $apiPassword;
    private $apiUrl;
    private $returnUrl;
    private $client;

    public function __construct()
    {
        $mode = config('mcb.mode', 'sandbox');
        $this->merchantId = config("mcb.{$mode}.merchant_id");
        $this->apiUsername = config("mcb.{$mode}.api_username");
        $this->apiPassword = config("mcb.{$mode}.api_password");
        $this->returnUrl = config("mcb.{$mode}.return_url") . '/mcb/update-payment-status';

        if (empty($this->merchantId) || empty($this->apiUsername) || empty($this->apiPassword)) {
            Log::error('MCB Configuration Error', [
                'merchantId' => $this->merchantId,
                'apiUsername' => $this->apiUsername,
                'apiPassword' => $this->apiPassword ? '***' : null,
                'mode' => $mode,
            ]);
            throw new \Exception('MCB configuration is incomplete. Please check merchant_id, api_username, and api_password.');
        }

        $this->apiUrl = config("mcb.{$mode}.test_mode")
            ? 'https://test-mcbpk.mtf.gateway.mastercard.com/api/rest/version/63/merchant/' . $this->merchantId . '/'
            : 'https://mcbpk.gateway.mastercard.com/api/rest/version/63/merchant/' . $this->merchantId . '/';
        $this->client = new Client();
    }

    public function sendTransaction(Request $request, $transaction)
    {
        $transactionId = $transaction->transaction_id ?? 'TXN_' . Str::random(12);
        $amount = $transaction->amount ?? $request->input('amount', 999);

        if (!is_numeric($amount) || $amount <= 0) {
            Log::error('MCB Invalid Amount', ['amount' => $amount, 'transactionId' => $transactionId]);
            return [
                'status' => 'error',
                'message' => 'Invalid transaction amount.',
            ];
        }

        $payload = [
            'apiOperation' => 'INITIATE_CHECKOUT',
            'interaction' => [
                'operation' => 'PURCHASE',
                'returnUrl' => $this->returnUrl . '?transactionId=' . $transactionId,
                'cancelUrl' => $this->returnUrl . '/cancel?transactionId=' . $transactionId,
                'merchant' => [
                    'name' => config('app.name', 'WiseWheels'),
                    'url' => config('app.url', 'https://yourdomain.com'),
                ],
            ],
            'order' => [
                'id' => $transactionId,
                'amount' => number_format((float)$amount, 2, '.', ''),
                'currency' => 'PKR',
                'description' => 'Auction Sheet Payment',
            ],
        ];

        try {
            Log::info('MCB Send Transaction Request', [
                'url' => $this->apiUrl . 'session',
                'payload' => $payload,
                'transactionId' => $transactionId,
            ]);

            $response = $this->client->post($this->apiUrl . 'session', [
                'auth' => [$this->apiUsername, $this->apiPassword],
                'headers' => [
                    'Content-Type' => 'application/json',
                    'Accept' => 'application/json',
                    'User-Agent' => 'WiseWheels/1.0 (Laravel; PHP ' . phpversion() . ')',
                ],
                'json' => $payload,
            ]);

            $responseData = json_decode($response->getBody(), true);

            if (isset($responseData['session']['id'])) {
                Log::info('MCB Send Transaction Success', [
                    'sessionId' => $responseData['session']['id'],
                    'transactionId' => $transactionId,
                ]);
                return [
                    'status' => 'success',
                    'sessionId' => $responseData['session']['id'],
                    'transactionId' => $transactionId,
                    'successIndicator' => $responseData['successIndicator'] ?? null,
                ];
            }

            Log::error('MCB Initiate Checkout Failed', [
                'response' => $responseData,
                'transactionId' => $transactionId,
            ]);

            return [
                'status' => 'error',
                'message' => $responseData['error']['explanation'] ?? 'Failed to initiate checkout.',
            ];
        } catch (\GuzzleHttp\Exception\ClientException $e) {
            $responseBody = $e->getResponse() ? $e->getResponse()->getBody()->getContents() : 'No response body';
            Log::error('MCB Client Exception', [
                'error' => $e->getMessage(),
                'transactionId' => $transactionId,
                'response' => $responseBody,
            ]);
            return [
                'status' => 'error',
                'message' => 'Failed to initiate checkout: ' . $e->getMessage() . ' Response: ' . $responseBody,
            ];
        } catch (\Exception $e) {
            Log::error('MCB General Exception', [
                'error' => $e->getMessage(),
                'transactionId' => $transactionId,
            ]);
            return [
                'status' => 'error',
                'message' => 'Failed to initiate checkout: ' . $e->getMessage(),
            ];
        }
    }

    public function checkStatus($transactionId)
    {
        try {
            $response = $this->client->get($this->apiUrl . 'transaction/' . $transactionId, [
                'auth' => [$this->apiUsername, $this->apiPassword],
                'headers' => [
                    'Accept' => 'application/json',
                    'User-Agent' => 'WiseWheels/1.0 (Laravel; PHP ' . phpversion() . ')',
                ],
            ]);

            $responseData = json_decode($response->getBody(), true);

            return [
                'status' => $responseData['result'] ?? 'UNKNOWN',
                'transactionId' => $transactionId,
                'response' => $responseData,
            ];
        } catch (\Exception $e) {
            return [
                'status' => 'error',
                'message' => 'Failed to check transaction status: ' . $e->getMessage(),
            ];
        }
    }
}