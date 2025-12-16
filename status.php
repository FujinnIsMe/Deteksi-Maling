<?php

$antares_url = "https://platform.antares.id:8443/~/antares-cse/antares-id/YourApp/YourDevice/la";
$api_key = "API_KEY_KAMU";

$ch = curl_init($antares_url);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
  "X-M2M-Origin: $api_key",
  "Accept: application/json"
]);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

$response = curl_exec($ch);
curl_close($ch);

$data = json_decode($response, true);
$status = $data["m2m:cin"]["con"] ?? "Tidak ada data";

echo $status;
