<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class MobileMoneyService
{
    protected string $baseUrl;

    public function __construct()
    {
        $this->baseUrl = config('services.mobile_money.base_url', '');
    }

    public function processPayment(array $data): array
    {
        $response = Http::withHeaders([
            'Authorization' => 'Bearer '.config('services.mobile_money.api_key'),
            'Content-Type' => 'application/json',
        ])->post($this->baseUrl.'/payments', $data);

        if ($response->successful()) {
            return [
                'success' => true,
                'transaction_id' => $response->json('transaction_id'),
                'message' => 'Payment processed successfully',
            ];
        }

        Log::error('Mobile Money payment failed', [
            'response' => $response->body(),
            'data' => $data,
        ]);

        return [
            'success' => false,
            'message' => $response->json('message', 'Payment processing failed'),
        ];
    }

    public function verifyPayment(string $transactionId): array
    {
        $response = Http::withHeaders([
            'Authorization' => 'Bearer '.config('services.mobile_money.api_key'),
        ])->get($this->baseUrl.'/payments/verify/'.$transactionId);

        if ($response->successful()) {
            return [
                'success' => true,
                'status' => $response->json('status'),
                'amount' => $response->json('amount'),
            ];
        }

        return [
            'success' => false,
            'message' => 'Unable to verify payment',
        ];
    }
}