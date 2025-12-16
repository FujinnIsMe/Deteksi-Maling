<?php

$antares_url = "https://platform.antares.id:8443/~/antares-cse/antares-id/YourApp/YourDevice/downlink";
$api_key = "API_KEY_KAMU";

$data = [
  "m2m:cin" => [
    "con" => "AA00" // DISARM
  ]
];

$ch = curl_init($antares_url);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
  "X-M2M-Origin: $api_key",
  "Content-Type: application/json;ty=4"
]);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

$response = curl_exec($ch);
curl_close($ch);

echo "Sistem berhasil di-DISARM";
