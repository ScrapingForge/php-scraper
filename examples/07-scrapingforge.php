<?php
/**
 * Example 7: Using ScrapingForge API
 *
 * This example shows how to use ScrapingForge to bypass anti-bot protection
 * and scrape websites that would normally block regular requests.
 *
 * Set your API key: export SCRAPINGFORGE_API_KEY="your_api_key"
 */

require __DIR__ . '/../vendor/autoload.php';

use GuzzleHttp\Client;
use Symfony\Component\DomCrawler\Crawler;

$apiKey = getenv('SCRAPINGFORGE_API_KEY');

if (!$apiKey) {
    echo "Error: SCRAPINGFORGE_API_KEY environment variable not set\n";
    echo "Usage: export SCRAPINGFORGE_API_KEY='your_api_key' && php 07-scrapingforge.php\n";
    exit(1);
}

$client = new Client([
    'base_uri' => 'https://api.scrapingforge.com/v1/scraper',
    'headers' => [
        'X-API-Key' => $apiKey
    ]
]);

echo "Using ScrapingForge to scrape Amazon...\n\n";

try {
    $response = $client->request('POST', 'scrape', [
        'json' => [
            'url' => 'https://www.amazon.com/s?k=laptop',
            'render_js' => true,
            'premium_proxy' => true
        ]
    ]);

    $html = (string) $response->getBody();
    $crawler = new Crawler($html);

    echo "Successfully retrieved HTML (" . strlen($html) . " bytes)\n";
    echo "Parsing results...\n\n";

    $products = [];
    $crawler->filter('.s-result-item')->each(function ($node) use (&$products) {
        try {
            $titleNode = $node->filter('h2 a span');
            $priceNode = $node->filter('.a-price-whole');

            if ($titleNode->count() > 0 && $priceNode->count() > 0) {
                $title = $titleNode->text('');
                $price = $priceNode->text('');

                if ($title && $price) {
                    $products[] = [
                        'title' => $title,
                        'price' => '$' . trim($price)
                    ];
                }
            }
        } catch (Exception $e) {
            // Skip items that don't have the expected structure
        }
    });

    echo "Found " . count($products) . " products:\n\n";

    foreach (array_slice($products, 0, 10) as $i => $product) {
        echo ($i + 1) . ". {$product['title']}\n";
        echo "   Price: {$product['price']}\n\n";
    }

    if (count($products) > 10) {
        echo "... and " . (count($products) - 10) . " more products\n";
    }

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    exit(1);
}
