<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Title Aggregator</title>
    <style>
        /* "Simple, Black and White" */
        body {
            font-family: 'Courier New', Courier, monospace; /* Monospace looks "techy" */
            background-color: #ffffff;
            color: #000000;
            max-width: 800px;
            margin: 0 auto;
            padding: 40px;
        }
        h1 {
            text-transform: uppercase;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
            text-align: center;
        }
        .article-list {
            list-style: none;
            padding: 0;
        }
        .article-item {
            padding: 15px 0;
            border-bottom: 1px solid #ddd;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .article-item a {
            color: #000;
            text-decoration: none;
            font-weight: bold;
            font-size: 18px;
        }
        .article-item a:hover {
            text-decoration: underline;
        }
        .date {
            font-size: 12px;
            color: #555; /* Dark grey is okay, or make it #000 */
        }
    </style>
</head>
<body>

    <h1>The Verge Aggregator</h1>
    <p style="text-align: center; font-size: 12px;">Monitoring since Jan 1, 2022</p>

    <ul class="article-list">
        @forelse($articles as $article)
            <li class="article-item">
                <a href="{{ $article['url'] }}" target="_blank">{{ $article['title'] }}</a>
                <span class="date">{{ $article['date'] }}</span>
            </li>
        @empty
            <li class="article-item">No articles found. (Scraping might be blocked or structure changed)</li>
        @endforelse
    </ul>

</body>
</html>