<?php
/**
 * Example 5: HTML Parsing with DomCrawler
 *
 * This example demonstrates how to parse HTML and extract data
 * using Symfony's DomCrawler with XPath selectors.
 */

require __DIR__ . '/../vendor/autoload.php';

use GuzzleHttp\Client;
use Symfony\Component\DomCrawler\Crawler;

$client = new Client();
$response = $client->request('GET', 'https://news.ycombinator.com/');
$html = (string) $response->getBody();

$crawler = new Crawler($html);
$stories = [];

echo "Extracting Hacker News stories...\n\n";

$crawler->filterXPath('//tr[@class="athing"]')->each(function (Crawler $node) use (&$stories) {
    $titleNode = $node->filterXPath('.//span[@class="titleline"]/a')->first();

    $story = [
        'title' => $titleNode->text(),
        'url' => $titleNode->attr('href'),
        'id' => $node->attr('id')
    ];

    $stories[] = $story;
});

// Extract additional data (points, comments)
$crawler->filterXPath('//tr[@class="athing"]/following-sibling::tr[1]')->each(function (Crawler $node, $i) use (&$stories) {
    $scoreNode = $node->filterXPath('.//span[@class="score"]');
    $commentsNode = $node->filterXPath('.//a[contains(text(), "comment")]');

    if ($scoreNode->count() > 0) {
        $stories[$i]['points'] = $scoreNode->text();
    }

    if ($commentsNode->count() > 0) {
        $stories[$i]['comments'] = $commentsNode->text();
    }
});

echo "Found " . count($stories) . " stories:\n\n";

foreach (array_slice($stories, 0, 5) as $i => $story) {
    echo ($i + 1) . ". {$story['title']}\n";
    echo "   URL: {$story['url']}\n";
    if (isset($story['points'])) {
        echo "   {$story['points']}";
        if (isset($story['comments'])) {
            echo " | {$story['comments']}";
        }
        echo "\n";
    }
    echo "\n";
}

echo "... and " . (count($stories) - 5) . " more stories\n";
