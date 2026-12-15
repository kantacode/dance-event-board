<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $fillable = [
        'user_id',
        'genre_id',
        'title',
        'description',
        'held_at',
        'venue',
        'prefecture',
        'entry_deadline',
        'entry_fee',
        'contact',
        'is_beginner_ok',
        'flyer_path',
    ];

    // 日時・日付・true/false を、使いやすい形に自動で変換する
    protected function casts(): array
    {
        return [
            'held_at' => 'datetime',
            'entry_deadline' => 'date',
            'is_beginner_ok' => 'boolean',
        ];
    }

    // このイベントを投稿したユーザー
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // このイベントのジャンル
    public function genre()
    {
        return $this->belongsTo(Genre::class);
    }
}
