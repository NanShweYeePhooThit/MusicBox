<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Song extends Model
{
    protected $table = 'songs'; // テーブル名を明示指定[cite: 1]

    // 💡 このリレーション設定が必要です！
    public function artist()
    {
        return $this->belongsTo(Artist::class, 'artist_id');
    }
}