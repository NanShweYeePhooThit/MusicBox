@extends('layouts.app')

@section('content')

<nav class="navbar">
    <div class="logo">🎵 MusicBox</div>
    <ul>
        <li><a href="#">Home</a></li>
        <li><a href="#">Library</a></li>
        <li><a href="#">Playlist</a></li>
        <li><a href="#">Favorite</a></li>
    </ul>
</nav>

<section class="hero">
    <h1>Listen Anytime, Anywhere</h1>
    <p>Offline Music Player for Everyone</p>
    <a href="#" class="btn">Browse Music</a>
</section>

<section class="songs">
    <h2>Recently Added</h2>

    <!-- データベースから取得した曲をループで表示 -->
    @foreach($songs as $song)
    <div class="card">
        <!-- カバー画像がある場合は表示 -->
        <img src="{{ asset($song->cover_image) }}" alt="{{ $song->title }}" width="50">
        <h3>🎵 {{ $song->title }}</h3>
        <p>Artist: {{ $song->artist->name ?? 'Unknown' }}</p>
        
        <!-- オーディオプレイヤーの設置（mp3の再生用）[cite: 1] -->
        <audio controls>
            <source src="{{ asset($song->file_path) }}" type="audio/mpeg">
            お使いのブラウザはオーディオ要素をサポートしていません。
        </audio>
    </div>
    @endforeach

</section>

<footer>
    © 2026 MusicBox[cite: 3]
</footer>

@endsection