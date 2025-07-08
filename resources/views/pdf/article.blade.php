<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $article->titre }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        .article-title {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 20px;
        }
        .article-content {
            font-size: 16px;
            line-height: 1.5;
        }
    </style>
</head>
<body>
    <div class="article-title">
        {{ $article->titre }}
    </div>
    <div class="article-content">
        {{ $article->description }}
    </div>
</body>
</html>
