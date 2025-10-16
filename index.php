<?php

class ZenoPayAPI {
    private string $baseUrl;
    private string $apiKey;

    public function __construct(string $apiKey) {
        $this->baseUrl = 'https://zenoapi.com/api/payments';
        $this->apiKey = $apiKey;
    }

    private function request(string $method, string $endpoint, array $data = []): array {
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

    public function createCardholder(array $data): array {
        return $this->request('POST', '/cardholders/', $data);
    }

    public function listCardholders(): array {
        return $this->request('GET', '/my_cardholders/');
    }

    public function getCardholderById(string $id): array {
        return $this->request('GET', "/my_cardholders_byId/{$id}/");
    }

    public function createVirtualCard(string $cardholderId, float $limit, string $currency = 'TZS'): array {
        $payload = [
            'cardholderId' => $cardholderId,
            'currency' => $currency,
            'cardType' => 'VIRTUAL',
            'cardLimit' => $limit,
            'cardName' => 'My Virtual Card'
        ];
        return $this->request('POST', '/virtual_cards/', $payload);
    }
}

// 🧪 Example usage
try {
    $zeno = new ZenoPayAPI('YOUR_API_KEY_HAPA');

    // 1. Create cardholder
    $cardholder = $zeno->createCardholder([
        'firstName' => 'Jumlpanji',
        'lastName' => 'Komplba',
        'email' => 'customer@mail.com',
        'phone' => '+255652534449389',
        'dateOfBirth' => '1990-02-28',
        'gender' => 'MALE',
        'address' => 'Sinza Mori',
        'city' => 'Dar es salaam',
        'state' => 'Dar es salaam',
        'zipCode' => '12345',
        'country' => 'TZ',
        'documentType' => 'NATIONAL_ID'
    ]);

    $cardholderId = $cardholder['cardholderId'] ?? null;

    // 2. Create virtual card for the cardholder
    if ($cardholderId) {
        $virtualCard = $zeno->createVirtualCard($cardholderId, 50000);
        print_r($virtualCard);
    }

} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage();
}
