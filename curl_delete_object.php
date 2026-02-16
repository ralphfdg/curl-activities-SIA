<?php

$id = "ff8081819c5368bb019c65fd78eb1944"; 
$url = "https://api.restful-api.dev/objects/" . $id;

$ch = curl_init($url);

curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "DELETE"); 

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

if(curl_errno($ch)){
    echo 'Request Error:' . curl_error($ch);
} else {
    echo "HTTP Status Code: " . $httpCode . "\n";
    echo "Response: " . $response;
}

curl_close($ch);
?>