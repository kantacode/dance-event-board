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
        // 会場名 => 都道府県（会場とエリアが食い違わないように、セットで選ぶ）
        $venues = [
            '渋谷 club asia' => '東京都',
            '新宿 MARZ' => '東京都',
            '池袋 bed' => '東京都',
            '下北沢 SHELTER' => '東京都',
            '横浜 BAYSIS' => '神奈川県',
            '大宮 Hearts' => '埼玉県',
            '千葉 LOOK' => '千葉県',
            '梅田 CLUB QUATTRO' => '大阪府',
            '名古屋 club JB\'s' => '愛知県',
            '福岡 Kieth Flack' => '福岡県',
        ];
        $venue = fake()->randomElement(array_keys($venues));

        // 締切は今日から60日後までのどこか。開催日は締切の3〜20日後
        $deadline = today()->addDays(fake()->numberBetween(0, 60));
        $heldAt = $deadline->copy()->addDays(fake()->numberBetween(3, 20))->setTime(fake()->randomElement([13, 15, 18, 19]), 0);

        return [
            'user_id' => User::factory(),
            'genre_id' => fn () => Genre::inRandomOrder()->value('id'),
            'title' => fake()->randomElement($titles).' vol.'.fake()->numberBetween(1, 30),
            'description' => "ショーケース出演者を募集しています！\n1チーム3分以内、人数は自由です。\nリハーサルは当日15時からを予定しています。",
            'held_at' => $heldAt,
            'venue' => $venue,
            'prefecture' => $venues[$venue],
            'entry_deadline' => $deadline,
            'entry_fee' => fake()->randomElement([0, 1000, 1500, 2000, 3000]),
            'contact' => 'Instagram @'.fake()->userName(),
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
