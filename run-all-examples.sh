#!/bin/bash

echo "================================"
echo "PHP Web Scraping Tutorial Examples"
echo "================================"
echo ""

examples=(
    "01-basic-curl.php"
    "02-curl-with-headers.php"
    "03-synchronous-guzzle.php"
    "04-async-guzzle.php"
    "05-html-parsing.php"
    "06-complete-scraper.php"
)

for example in "${examples[@]}"; do
    echo "Running: $example"
    echo "---"
    php "examples/$example"
    echo ""
    echo "================================"
    echo ""
    sleep 1
done

echo "All examples completed!"
echo ""
echo "Note: Example 07-scrapingforge.php requires an API key."
echo "Run it with: export SCRAPINGFORGE_API_KEY='your_key' && php examples/07-scrapingforge.php"
