<?php

namespace App\Http\Controllers;

use Illuminate\Routing\Controller;

// Make sure it extends Controller (no 's')
class MusicController extends Controller
{
    public function index()
    {
        // データベースから曲一覧（アーティスト情報付き）を取得
        $songs = Song::with('artist')->get(); 

        // home.blade.php にデータを渡して表示
        return view('home', compact('songs'));
    }
}