<?php
/**
 * Example 3: Synchronous Requests with Guzzle
 *
 * This example demonstrates making synchronous HTTP requests
 * using Guzzle. Note how much slower this is compared to async.
 */

require __DIR__ . '/../vendor/autoload.php';

use GuzzleHttp\Client;

$client = new Client();
$start = microtime(true);

echo "Fetching 10 pages synchronously...\n";

for ($i = 1; $i <= 10; $i++) {
    $response = $client->request('GET', "https://news.ycombinator.com/news?p={$i}");
    echo "Page {$i} fetched (Status: {$response->getStatusCode()})\n";
}

$end = microtime(true);
$duration = round($end - $start, 2);

echo "\nTime taken: {$duration} seconds\n";
echo "Average: " . round($duration / 10, 2) . " seconds per request\n";
