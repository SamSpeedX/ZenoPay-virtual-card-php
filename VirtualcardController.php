<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Exception;

class VirtualcardController extends Controller
{
    private string $baseUrl;
    private string $apiKey;

    public function __construct()
    {
        $this->baseUrl = 'https://zenoapi.com/api/payments';
        $this->apiKey = env('ZENOPAY_API_KEY'); // weka API yako kwenye .env
    }

    private function request(string $method, string $endpoint, array $data = []): array
    {
        $url = $this->baseUrl . $endpoint;
        $ch = curl_init($url);
        $headers = [
            "x-api-key: {$this->apiKey}",
            "Content-Type: application/json"
        ];

        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        if ($method === 'POST') {
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        }

        $response = curl_exec($ch);
        $error = curl_error($ch);
        $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($error) {
            throw new Exception("Curl error: $error");
        }

        $decoded = json_decode($response, true);
        if ($code >= 400) {
            throw new Exception("ZenoPay error ($code): " . ($decoded['message'] ?? $response));
        }

        return $decoded;
    }

    // ✅ Create cardholder
    public function createCardholder(Request $request)
    {
        $validated = $request->validate([
            'firstName' => 'required|string',
            'lastName' => 'required|string',
            'email' => 'required|email',
            'phone' => 'required|string',
            'dateOfBirth' => 'required|date',
            'gender' => 'required|string',
            'address' => 'required|string',
            'city' => 'required|string',
            'state' => 'required|string',
            'zipCode' => 'required|string',
            'country' => 'required|string',
            'documentType' => 'required|string',
        ]);

        try {
            $response = $this->request('POST', '/cardholders/', $validated);
            if (!$response['SUCCESS']) {
                return response()->json([
                    'status' => 'info',
                    "message" => "",
                    "data" => $response
                ]);
            }
            return response()->json([
                'status' => 'success',
                "data" => $response
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'message' => 'Internal server error!'
            ]);
        }
    }

    // ✅ List all cardholders
    public function listCardholders()
    {
        $response = $this->request('GET', '/my_cardholders/');
        return response()->json($response);
    }

    // ✅ Get cardholder by ID
    public function getCardholderById($id)
    {
        $response = $this->request('GET', "/my_cardholders_byId/{$id}/");
        return response()->json($response);
    }

    // ✅ Create Virtual Card for a cardholder
    public function createVirtualCard(Request $request)
    {
        $validated = $request->validate([
            'cardholderId' => 'required|string',
            'cardLimit' => 'required|numeric',
            'currency' => 'nullable|string',
            'cardName' => 'nullable|string',
        ]);

        $payload = [
            'cardholderId' => $validated['cardholderId'],
            'currency' => $validated['currency'] ?? 'TZS',
            'cardType' => 'VIRTUAL',
            'cardLimit' => $validated['cardLimit'],
            'cardName' => $validated['cardName'] ?? 'My Virtual Card'
        ];

        $response = $this->request('POST', '/virtual_cards/', $payload);
        return response()->json($response);
    }
}
