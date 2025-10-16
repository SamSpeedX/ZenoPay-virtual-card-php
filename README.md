# 💳 ZenoPay Virtual Card PHP API

This PHP class provides a simple wrapper around [ZenoPay](https://zenopay.net/) APIs to manage cardholders and create virtual cards programmatically.

---

## 🧰 Features

- ✅ Create a Cardholder  
- 📃 List all Cardholders  
- 🔍 Retrieve a Cardholder by ID  
- 💳 Create a Virtual Card for a Cardholder  
- ⚡ Lightweight PHP class using cURL  

---

## 📦 Installation

1. Clone or download this project.  
2. Make sure your PHP version supports **PHP 7.4+** (or newer).  
3. Place `ZenoPayAPI.php` in your project directory.  

```bash
composer require ext-curl
```
---


🔐 Setup
```php
<?php
require 'ZenoPayAPI.php';

$apiKey = "YOUR_API_KEY_HAPA"; // Get from https://zenopay.net/
$zeno = new ZenoPayAPI($apiKey);
```

🧠 Usage Examples
1️⃣ Create Cardholder
```php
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
```

2️⃣ List All Cardholders
```php
$allCardholders = $zeno->listCardholders();
print_r($allCardholders);
```

3️⃣ Get Cardholder by ID
```php
$cardholder = $zeno->getCardholderById($cardholderId);
print_r($cardholder);
```

4️⃣ Create a Virtual Card
```php
if ($cardholderId) {
    $virtualCard = $zeno->createVirtualCard($cardholderId, 50000, 'TZS');
    print_r($virtualCard);
}
```
---

📄 Methods Summary
Method	Parameters	Description
createCardholder(array)	Cardholder data array	Creates a new cardholder
listCardholders()	None	Returns all cardholders
getCardholderById(string)	Cardholder ID	Returns cardholder details
createVirtualCard(string, float, string)	Cardholder ID, limit, currency	Creates a virtual card for a cardholder
⚠️ Notes

Always keep your API key secure; do not commit it to public repos.

Supported currencies: TZS by default, can change according to ZenoPay docs.

Ensure cURL extension is enabled in your PHP environment.

🔗 Useful Links

🌐 ZenoPay Website: https://zenopay.net

---

✨ Author

SAM OCHU — Fullstack Developer 🇹🇿
💻 Focused on building fintech solutions and APIs


---
