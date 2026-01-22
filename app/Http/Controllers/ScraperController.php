<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;
use DOMDocument;
use DOMXPath;

class ScraperController extends Controller
{
    public function index()
    {
        // URLs to scrape: Homepage for newest, Archives for older
        $urlsToScrape = [
            'https://www.theverge.com',
            'https://www.theverge.com/archives'
        ];

        $articles = [];
        $cutoffDate = Carbon::createFromDate(2022, 1, 1);

        // User-Agent to prevent being blocked
        $options = [
            "http" => [
                "header" => "User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.124 Safari/537.36\r\n"
            ]
        ];
        $context = stream_context_create($options);

        foreach ($urlsToScrape as $url) {
            // Fetch HTML
            $html = @file_get_contents($url, false, $context);

            if (!$html) continue; // Skip if a URL fails

            // Parse HTML
            $dom = new DOMDocument();
            libxml_use_internal_errors(true);
            $dom->loadHTML($html);
            libxml_clear_errors();

            $xpath = new DOMXPath($dom);

            // Find all links (<a> tags)
            $links = $xpath->query("//a");

            foreach ($links as $node) {
                if (!$node instanceof \DOMElement) continue;
                
                $linkUrl = $node->getAttribute('href');
                $title = trim(
                    $node->getAttribute('aria-label') ?: $node->nodeValue
                );


                // 1. Filter: Must be a Verge link
                if (str_starts_with($linkUrl, '/')) {
                    $linkUrl = 'https://www.theverge.com' . $linkUrl;
                }
                if (!str_contains($linkUrl, 'theverge.com')) {
                    continue;
                }

                // 2. Filter: Must have a title
                if (empty($title)) {
                    continue;
                }

                // 3. Filter: Must have a date in the URL >= Jan 1, 2022
                if (preg_match('/\/(\d{4})\/(\d{1,2})\/(\d{1,2})\//', $linkUrl, $matches)) {
                    $year = $matches[1];
                    $month = $matches[2];
                    $day = $matches[3];

                    $articleDate = Carbon::createFromDate($year, $month, $day);

                    if ($articleDate->gte($cutoffDate)) {

                        // 4. Filter: Prevent duplicates
                        $exists = false;
                        foreach ($articles as $a) {
                            if ($a['url'] === $linkUrl) $exists = true;
                        }

                        if (!$exists) {
                            $articles[] = [
                                'title' => $title,
                                'url' => $linkUrl,
                                'date' => $articleDate->format('Y-m-d')
                            ];
                        }
                    }
                }
            }
        }

        // Sort by Date (Latest on Top)
        usort($articles, function ($a, $b) {
            return strtotime($b['date']) - strtotime($a['date']);
        });

        return view('welcome', compact('articles'));
    }
}
