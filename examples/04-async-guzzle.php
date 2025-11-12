<?php
/**
 * Example 4: Asynchronous Requests with Guzzle
 *
 * This example shows how to make concurrent requests using Guzzle promises.
 * This is 10x faster than synchronous requests!
 */

require __DIR__ . '/../vendor/autoload.php';

use GuzzleHttp\Client;
use GuzzleHttp\Promise;

$client = new Client();
$start = microtime(true);
$promises = [];

echo "Fetching 10 pages asynchronously...\n";

for ($i = 1; $i <= 10; $i++) {
    $promises[] = $client->getAsync("https://news.ycombinator.com/news?p={$i}")
        ->then(function ($response) use ($i) {
            echo "Page {$i} fetched (Status: {$response->getStatusCode()})\n";
            return $response;
        });
}

$results = Promise\Utils::settle($promises)->wait();

$end = microtime(true);
$duration = round($end - $start, 2);

echo "\nTime taken: {$duration} seconds\n";
echo "Average: " . round($duration / 10, 2) . " seconds per request\n";

$successful = count(array_filter($results, fn($r) => $r['state'] === 'fulfilled'));
echo "Successful requests: {$successful}/10\n";
