<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;

    // エリア（都道府県）の選択肢
    public const PREFECTURES = [
        '北海道', '青森県', '岩手県', '宮城県', '秋田県', '山形県', '福島県',
        '茨城県', '栃木県', '群馬県', '埼玉県', '千葉県', '東京都', '神奈川県',
        '新潟県', '富山県', '石川県', '福井県', '山梨県', '長野県', '岐阜県',
        '静岡県', '愛知県', '三重県', '滋賀県', '京都府', '大阪府', '兵庫県',
        '奈良県', '和歌山県', '鳥取県', '島根県', '岡山県', '広島県', '山口県',
        '徳島県', '香川県', '愛媛県', '高知県', '福岡県', '佐賀県', '長崎県',
        '熊本県', '大分県', '宮崎県', '鹿児島県', '沖縄県',
    ];

    // 絞り込みの画面で、都道府県を地方ごとにまとめて表示するための分け方
    public const REGIONS = [
        '北海道・東北' => ['北海道', '青森県', '岩手県', '宮城県', '秋田県', '山形県', '福島県'],
        '関東' => ['茨城県', '栃木県', '群馬県', '埼玉県', '千葉県', '東京都', '神奈川県'],
        '中部' => ['新潟県', '富山県', '石川県', '福井県', '山梨県', '長野県', '岐阜県', '静岡県', '愛知県'],
        '近畿' => ['三重県', '滋賀県', '京都府', '大阪府', '兵庫県', '奈良県', '和歌山県'],
        '中国・四国' => ['鳥取県', '島根県', '岡山県', '広島県', '山口県', '徳島県', '香川県', '愛媛県', '高知県'],
        '九州・沖縄' => ['福岡県', '佐賀県', '長崎県', '熊本県', '大分県', '宮崎県', '鹿児島県', '沖縄県'],
    ];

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
            'entry_fee' => 'integer',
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

    // このイベントに「出たい」を押したユーザー（多対多）
    public function wantedBy()
    {
        return $this->belongsToMany(User::class, 'event_wants')->withTimestamps();
    }

    // 締切を過ぎたか（締切日の当日はまだ募集中）
    public function isClosed(): bool
    {
        return $this->entry_deadline->lt(today());
    }

    // 締切まで3日以内か（「締切間近」の印に使う）
    public function isDeadlineSoon(): bool
    {
        return ! $this->isClosed() && $this->entry_deadline->lte(today()->addDays(3));
    }
}
