<?php

namespace Database\Factories;

use App\Models\Event;
use App\Models\Genre;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * テスト用のイベントを作る（開発環境のみ）
 *
 * @extends Factory<Event>
 */
class EventFactory extends Factory
{
    public function definition(): array
    {
        $titles = ['NEXT STAGE', 'GROOVE NIGHT', 'STEP UP SHOWCASE', 'FREESTYLE JAM', 'DANCE FES', 'MIDNIGHT FUNK',
            'FRESH FACES', 'CYPHER SESSION', 'SPOTLIGHT', 'RHYTHM NATION', 'NEW WAVE', 'BEAT CONNECTION'];
        $venues = ['渋谷 club asia', '新宿 MARZ', '池袋 bed', '横浜 BAYSIS', '大宮 Hearts', '梅田 CLUB QUATTRO',
            '名古屋 club JB\'s', '福岡 Kieth Flack', '千葉 LOOK', '下北沢 SHELTER'];
        $prefectures = ['東京都', '東京都', '東京都', '神奈川県', '埼玉県', '千葉県', '大阪府', '愛知県', '福岡県'];

        // 締切は今日から60日後までのどこか。開催日は締切の3〜20日後
        $deadline = today()->addDays(fake()->numberBetween(0, 60));
        $heldAt = $deadline->copy()->addDays(fake()->numberBetween(3, 20))->setTime(fake()->randomElement([13, 15, 18, 19]), 0);

        return [
            'user_id' => User::factory(),
            'genre_id' => fn () => Genre::inRandomOrder()->value('id'),
            'title' => fake()->randomElement($titles) . ' vol.' . fake()->numberBetween(1, 30),
            'description' => "ショーケース出演者を募集しています！\n1チーム3分以内、人数は自由です。\nリハーサルは当日15時からを予定しています。",
            'held_at' => $heldAt,
            'venue' => fake()->randomElement($venues),
            'prefecture' => fake()->randomElement($prefectures),
            'entry_deadline' => $deadline,
            'entry_fee' => fake()->randomElement([0, 1000, 1500, 2000, 3000]),
            'contact' => 'Instagram @' . fake()->userName(),
            'is_beginner_ok' => fake()->boolean(40),
            'flyer_path' => null,
        ];
    }

    /**
     * 締切が過ぎたイベント（一覧に出ないことを確かめる用）
     */
    public function closed(): static
    {
        return $this->state(function () {
            $deadline = today()->subDays(fake()->numberBetween(1, 30));

            return [
                'entry_deadline' => $deadline,
                'held_at' => $deadline->copy()->addDays(7)->setTime(18, 0),
            ];
        });
    }
}
