<?php
/**
 * Example 1: Basic cURL Request
 *
 * This example demonstrates how to make a simple HTTP GET request
 * using PHP's native cURL library.
 */

$ch = curl_init();

$url = "https://news.ycombinator.com/";
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_HTTPGET, true);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);

$response = curl_exec($ch);

if (curl_errno($ch)) {
    echo 'Error: ' . curl_error($ch);
} else {
    echo "Successfully fetched " . strlen($response) . " bytes\n";
    echo "First 500 characters:\n";
    echo substr($response, 0, 500) . "...\n";
}

curl_close($ch);
