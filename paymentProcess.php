<?php

$amount = 10000;
$merchant_id = 1227199;
$order_id = uniqid();

// IMPORTANT: Paste your raw Merchant Secret from PayHere Dashboard here
// Go to: PayHere Dashboard > Integrations > Domain & Credentials > Copy "Merchant Secret"
// It looks like a long string of letters/numbers (NOT base64 encoded)
$merchant_secret = "MTA4MjMxNjAxNjM1NjQwMjk1NjQyODk4ODA1MDUxMjY3MzYxNTMzNw=="; // <-- Replace this

$currency = "LKR";
$item = "films";

// Hash must be generated using the RAW merchant secret (not base64 encoded)
$hash = strtoupper(
    md5(
        $merchant_id .
            $order_id .
            number_format($amount, 2, '.', '') .
            $currency .
            strtoupper(md5($merchant_secret))
    )
);

$array = [];

$array["items"] = $item;
$array["amount"] = $amount;
$array["merchant_id"] = $merchant_id;
$array["order_id"] = $order_id;
$array["currency"] = $currency;
$array["hash"] = $hash;
$array["first_name"] =  "Pavithra";
$array["last_name"] = "Dilshan";
$array["email"] = "meriyandilshan323@gmail.com";
$array["phone"] = "0703247559";
$array["address"] = "Akkara 50, Thirappane";
$array["city"] = "Anuradhapura";
$array["country"] = "Sri Lanka";

$jsonObj = json_encode($array);
echo $jsonObj;

?>
