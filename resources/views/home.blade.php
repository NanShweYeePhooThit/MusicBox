<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MusicBox</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <!-- Font Awesome -->
    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body>

<div class="container">

    <header>

        <h1>🎵 MusicBox</h1>

        <p>Welcome back 👋</p>

    </header>

    <div class="search">

        <input type="text" placeholder="曲名・アーティスト検索">

    </div>

    <h2>カテゴリー</h2>

    <div class="category-grid">

        <div class="card">📚<br>勉強</div>

        <div class="card">😌<br>Relax</div>

        <div class="card">🏃<br>Workout</div>

        <div class="card">😴<br>Sleep</div>

    </div>

    <h2>最近再生した曲</h2>

    <div class="music-list">

        <div class="music">
            🎵 Study Music
        </div>

        <div class="music">
            🎵 Piano Relax
        </div>

        <div class="music">
            🎵 Workout Mix
        </div>

    </div>

    <nav>

        <i class="fa-solid fa-house"></i>

        <i class="fa-solid fa-heart"></i>

        <i class="fa-solid fa-music"></i>

        <i class="fa-solid fa-user"></i>

    </nav>

</div>

</body>
</html>