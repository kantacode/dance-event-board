<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\Genre;
use App\Models\User;
use Database\Seeders\EventSeeder;
use Database\Seeders\GenreSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class EventTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_and_index_with_filters(): void
    {
        $this->seed(GenreSeeder::class);
        $this->seed(EventSeeder::class);
        $this->assertSame(20, Event::count());
        $this->get('/events')->assertOk()->assertViewHas('events', fn ($events) => $events->total() === 16);
        $g = Genre::first();
        $this->get('/events?genre='.$g->id.'&prefecture=東京都&beginner=1&keyword=vol')->assertOk();
        $this->get('/events?page=2')->assertOk();
        $u = User::first();
        $this->actingAs($u)->get('/events')->assertOk()->assertSee('出たい');
    }

    public function test_crud_and_policy(): void
    {
        $this->seed(GenreSeeder::class);
        Storage::fake('public');
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $genre = Genre::first();
        $data = [
            'genre_id' => $genre->id, 'title' => 'UCHRONIA', 'description' => 'desc',
            'held_at' => now()->addDays(20)->format('Y-m-d\TH:i'), 'venue' => 'v', 'prefecture' => '東京都',
            'entry_deadline' => now()->addDays(10)->format('Y-m-d'), 'entry_fee' => 1000, 'contact' => '@x',
            'is_beginner_ok' => '1', 'flyer' => UploadedFile::fake()->image('a.png'),
        ];
        $this->actingAs($owner)->get('/events/create')->assertOk();
        $this->actingAs($owner)->post('/events', $data)->assertRedirect();
        $event = Event::first();
        $this->assertNotNull($event->flyer_path);
        Storage::disk('public')->assertExists($event->flyer_path);
        $old = $event->flyer_path;

        $this->actingAs($owner)->get("/events/{$event->id}")->assertOk()->assertSee('編集する');
        $this->actingAs($other)->get("/events/{$event->id}")->assertOk()->assertDontSee('編集する');
        $this->get("/events/{$event->id}")->assertOk();

        $this->actingAs($other)->get("/events/{$event->id}/edit")->assertForbidden();
        $this->actingAs($other)->put("/events/{$event->id}", $data)->assertForbidden();
        $this->actingAs($other)->delete("/events/{$event->id}")->assertForbidden();

        $this->actingAs($owner)->get("/events/{$event->id}/edit")->assertOk()->assertSee('UCHRONIA');
        $data['title'] = 'UCHRONIA 2';
        $data['flyer'] = UploadedFile::fake()->image('b.png');
        unset($data['is_beginner_ok']);
        $this->actingAs($owner)->put("/events/{$event->id}", $data)->assertRedirect("/events/{$event->id}");
        $event->refresh();
        $this->assertSame('UCHRONIA 2', $event->title);
        $this->assertFalse($event->is_beginner_ok);
        Storage::disk('public')->assertMissing($old);

        // validation: deadline after held_at
        $bad = $data;
        $bad['entry_deadline'] = now()->addDays(30)->format('Y-m-d');
        $this->actingAs($owner)->from('/events/create')->post('/events', $bad)->assertSessionHasErrors('entry_deadline');

        $this->actingAs($owner)->delete("/events/{$event->id}")->assertRedirect('/mypage');
        $this->assertSame(0, Event::count());
    }

    public function test_want_toggle_ajax_and_mypage(): void
    {
        $this->seed(GenreSeeder::class);
        $u = User::factory()->create();
        $event = Event::factory()->create();
        $this->postJson("/events/{$event->id}/want")->assertUnauthorized();
        $this->actingAs($u)->postJson("/events/{$event->id}/want")->assertOk()->assertJson(['wanted' => true, 'count' => 1]);
        $this->actingAs($u)->get('/mypage')->assertOk()->assertSee($event->title);
        $this->actingAs($u)->get("/events/{$event->id}")->assertOk()->assertSee('出たい');
        $this->actingAs($u)->postJson("/events/{$event->id}/want")->assertOk()->assertJson(['wanted' => false, 'count' => 0]);
        $this->actingAs($u)->postJson('/events/99999/want')->assertNotFound();
        $this->actingAs($u)->get('/dashboard')->assertRedirect('/mypage');
    }

    public function test_guest(): void
    {
        $this->get('/mypage')->assertRedirect('/login');
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/events/create')->assertRedirect('/login');
    }

    public function test_filters_only_show_matching_events(): void
    {
        $this->seed(GenreSeeder::class);
        [$hiphop, $jazz] = Genre::whereIn('name', ['HIPHOP', 'JAZZ'])->orderBy('id')->get();
        $base = ['genre_id' => $hiphop->id, 'prefecture' => '東京都', 'is_beginner_ok' => true];
        Event::factory()->create([...$base, 'title' => '全部合うイベント']);
        Event::factory()->create([...$base, 'title' => 'ジャンル違い', 'genre_id' => $jazz->id]);
        Event::factory()->create([...$base, 'title' => 'エリア違い', 'prefecture' => '大阪府']);
        Event::factory()->create([...$base, 'title' => '経験者向け', 'is_beginner_ok' => false]);
        Event::factory()->closed()->create([...$base, 'title' => '締切後']);

        $this->get('/events?'.http_build_query(['genre' => $hiphop->id, 'prefecture' => '東京都', 'beginner' => 1]))
            ->assertOk()
            ->assertSee('全部合うイベント')
            ->assertDontSee('ジャンル違い')
            ->assertDontSee('エリア違い')
            ->assertDontSee('経験者向け')
            ->assertDontSee('締切後');

        $this->get('/events?'.http_build_query(['keyword' => '合う']))
            ->assertSee('全部合うイベント')
            ->assertDontSee('エリア違い');
    }

    public function test_multiple_prefectures_can_be_selected(): void
    {
        $this->seed(GenreSeeder::class);
        foreach (['東京都', '神奈川県', '大阪府'] as $prefecture) {
            Event::factory()->create(['title' => $prefecture.'のイベント', 'prefecture' => $prefecture]);
        }

        // 選んだ2つのどちらかに合うイベントが出る
        $this->get('/events?'.http_build_query(['prefecture' => ['東京都', '神奈川県']]))
            ->assertOk()
            ->assertSee('東京都のイベント')
            ->assertSee('神奈川県のイベント')
            ->assertDontSee('大阪府のイベント');

        // 都道府県の一覧にない値は無視して、全部表示する
        $this->get('/events?'.http_build_query(['prefecture' => ['存在しない県']]))
            ->assertOk()
            ->assertSee('大阪府のイベント');
    }

    public function test_regions_cover_all_prefectures(): void
    {
        $this->assertEqualsCanonicalizing(Event::PREFECTURES, array_merge(...array_values(Event::REGIONS)));
    }

    public function test_required_fields_and_flyer_type_are_validated(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/events', [])
            ->assertSessionHasErrors(['title', 'genre_id', 'description', 'held_at', 'venue', 'prefecture', 'entry_deadline', 'contact']);

        // PDF と 5MB を超える画像は登録できない
        $this->actingAs($user)->post('/events', ['flyer' => UploadedFile::fake()->create('a.pdf', 100, 'application/pdf')])
            ->assertSessionHasErrors('flyer');
        $this->actingAs($user)->post('/events', ['flyer' => UploadedFile::fake()->image('big.png')->size(5121)])
            ->assertSessionHasErrors('flyer');

        $this->assertSame(0, Event::count());
    }

    public function test_owner_can_edit_after_deadline(): void
    {
        $this->seed(GenreSeeder::class);
        $event = Event::factory()->closed()->create();

        $this->actingAs($event->user)->put("/events/{$event->id}", [
            'genre_id' => $event->genre_id,
            'title' => $event->title,
            'description' => $event->description,
            'held_at' => $event->held_at->format('Y-m-d\TH:i'),
            'venue' => '新しい会場',
            'prefecture' => $event->prefecture,
            'entry_deadline' => $event->entry_deadline->format('Y-m-d'),
            'entry_fee' => '', // 空欄は無料（0円）になる
            'contact' => $event->contact,
        ])->assertSessionHasNoErrors();

        $event->refresh();
        $this->assertSame('新しい会場', $event->venue);
        $this->assertSame(0, $event->entry_fee);
    }

    public function test_user_input_is_escaped(): void
    {
        $this->seed(GenreSeeder::class);
        $event = Event::factory()->create(['title' => '<script>alert(1)</script>']);

        $this->get('/events')->assertDontSee('<script>alert(1)</script>', false);
        $this->get("/events/{$event->id}")->assertDontSee('<script>alert(1)</script>', false);
    }

    public function test_index_does_not_have_n_plus_one(): void
    {
        $this->seed(GenreSeeder::class);

        // ログの SQL の数を数える。イベントが2件でも10件でも同じ数なら N+1 は起きていない
        $count = function () {
            DB::flushQueryLog();
            DB::enableQueryLog();
            $this->get('/events')->assertOk();

            return count(DB::getQueryLog());
        };

        Event::factory(2)->create();
        $few = $count();
        Event::factory(8)->create();

        $this->assertSame($few, $count());
    }

    public function test_https_urls_are_used_behind_proxy(): void
    {
        $response = $this->get('/login', ['X-Forwarded-Proto' => 'https', 'X-Forwarded-Host' => 'dance.okan-techblog.com']);

        $response->assertSee('action="https://dance.okan-techblog.com/login"', false);
    }
}
