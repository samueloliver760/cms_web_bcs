<?php

$ch = curl_init();

curl_setopt($ch, CURLOPT_URL, 'https://bcs-web-event.s3.ap-southeast-2.amazonaws.com');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

$result = curl_exec($ch);

echo "cURL errno: " . curl_errno($ch) . PHP_EOL;
echo "cURL error: " . curl_error($ch) . PHP_EOL;

curl_close($ch);