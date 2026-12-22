<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * テスト用のユーザー3人とイベント20件（開発環境のみ。本番では実行しない）
 * 実行: php artisan db:seed --class=EventSeeder
 */
class EventSeeder extends Seeder
{
    public function run(): void
    {
        $users = collect([
            ['name' => 'テストダンサーA', 'email' => 'test-a@example.com'],
            ['name' => 'テストダンサーB', 'email' => 'test-b@example.com'],
            ['name' => 'テストダンサーC', 'email' => 'test-c@example.com'],
        ])->map(fn ($u) => User::firstOrCreate(
            ['email' => $u['email']],
            ['name' => $u['name'], 'password' => 'password'] // パスワードは「password」
        ));

        // 募集中16件 + 締切が過ぎた4件
        Event::factory(16)->sequence(fn ($seq) => ['user_id' => $users[$seq->index % 3]->id])->create();
        Event::factory(4)->closed()->sequence(fn ($seq) => ['user_id' => $users[$seq->index % 3]->id])->create();
    }
}
