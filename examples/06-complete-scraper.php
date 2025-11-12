<?php
/**
 * Example 6: Complete Hacker News Scraper
 *
 * This is a production-ready scraper that combines async requests,
 * HTML parsing, and proper error handling.
 */

require __DIR__ . '/../vendor/autoload.php';

use GuzzleHttp\Client;
use GuzzleHttp\Promise;
use Symfony\Component\DomCrawler\Crawler;

// Step 1: Establish global client
$client = new Client([
    'headers' => [
        'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36'
    ]
]);

// Step 2: Create asynchronous scraper
function scrapeHackerNews($client, $numPages = 5) {
    $promises = [];
    for ($i = 1; $i <= $numPages; $i++) {
        $promises[] = $client->getAsync("https://news.ycombinator.com/news?p={$i}");
    }
    return $promises;
}

// Step 3: Define parsing callbacks
function parseStories($html) {
    $crawler = new Crawler($html);
    $stories = [];

    $crawler->filterXPath('//tr[@class="athing"]')->each(function (Crawler $node) use (&$stories) {
        $titleNode = $node->filterXPath('.//span[@class="titleline"]/a')->first();

        $story = [
            'title' => $titleNode->text(),
            'url' => $titleNode->attr('href')
        ];

        $stories[] = $story;
    });

    return $stories;
}

// Step 4: Execute and parse
echo "Starting Hacker News scraper...\n";
echo "Fetching 3 pages asynchronously...\n\n";

$start = microtime(true);
$promises = scrapeHackerNews($client, 3);
$allStories = [];

try {
    $results = Promise\Utils::settle($promises)->wait();

    foreach ($results as $i => $result) {
        if ($result['state'] === 'fulfilled') {
            $html = (string) $result['value']->getBody();
            $stories = parseStories($html);
            $allStories = array_merge($allStories, $stories);
            echo "✓ Page " . ($i + 1) . " scraped successfully (" . count($stories) . " stories)\n";
        } else {
            // Step 5: Log failure information
            error_log("Request failed: " . $result['reason']);
            echo "✗ Page " . ($i + 1) . " failed\n";
        }
    }
} catch (Exception $e) {
    error_log("Error: " . $e->getMessage());
    echo "Fatal error: " . $e->getMessage() . "\n";
    exit(1);
}

$end = microtime(true);
$duration = round($end - $start, 2);

echo "\nScraping completed in {$duration} seconds\n";
echo "Total stories extracted: " . count($allStories) . "\n\n";

// Step 6: Return JSON data
$jsonOutput = json_encode($allStories, JSON_PRETTY_PRINT);

// Save to file
file_put_contents(__DIR__ . '/../output/stories.json', $jsonOutput);
echo "Results saved to output/stories.json\n";

// Display sample
echo "\nSample stories:\n";
foreach (array_slice($allStories, 0, 5) as $i => $story) {
    echo ($i + 1) . ". {$story['title']}\n";
}
