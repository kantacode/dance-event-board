<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\Genre;
use App\Models\User;
use Database\Seeders\GenreSeeder;
use Database\Seeders\EventSeeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EventTest extends TestCase
{
    use RefreshDatabase;


    public function test_seeder_and_index_with_filters(): void
    {
        $this->withoutVite();
        $this->seed(GenreSeeder::class);
    $this->seed(EventSeeder::class);
    $this->assertSame(20, Event::count());
    $this->get('/events')->assertOk()->assertSee('16件のイベント');
    $g = Genre::first();
    $this->get('/events?genre='.$g->id.'&prefecture=東京都&beginner=1&keyword=vol')->assertOk();
    $this->get('/events?page=2')->assertOk();
    $u = User::first();
    $this->actingAs($u)->get('/events')->assertOk()->assertSee('出たい');
    }

    public function test_crud_and_policy(): void
    {
        $this->withoutVite();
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
    $data['title'] = 'UCHRONIA 2'; $data['flyer'] = UploadedFile::fake()->image('b.png'); unset($data['is_beginner_ok']);
    $this->actingAs($owner)->put("/events/{$event->id}", $data)->assertRedirect("/events/{$event->id}");
    $event->refresh();
    $this->assertSame('UCHRONIA 2', $event->title); $this->assertFalse($event->is_beginner_ok);
    Storage::disk('public')->assertMissing($old);

    // validation: deadline after held_at
    $bad = $data; $bad['entry_deadline'] = now()->addDays(30)->format('Y-m-d');
    $this->actingAs($owner)->from('/events/create')->post('/events', $bad)->assertSessionHasErrors('entry_deadline');

    $this->actingAs($owner)->delete("/events/{$event->id}")->assertRedirect('/mypage');
    $this->assertSame(0, Event::count());
    }

    public function test_want_toggle_ajax_and_mypage(): void
    {
        $this->withoutVite();
        $this->seed(GenreSeeder::class);
    $u = User::factory()->create();
    $event = Event::factory()->create();
    $this->postJson("/events/{$event->id}/want")->assertUnauthorized();
    $this->actingAs($u)->postJson("/events/{$event->id}/want")->assertOk()->assertJson(['wanted' => true, 'count' => 1]);
    $this->actingAs($u)->get('/mypage')->assertOk()->assertSee($event->title);
    $this->actingAs($u)->get("/events/{$event->id}")->assertOk()->assertSee('出たい');
    $this->actingAs($u)->postJson("/events/{$event->id}/want")->assertOk()->assertJson(['wanted' => false, 'count' => 0]);
    $this->actingAs($u)->postJson("/events/99999/want")->assertNotFound();
    $this->actingAs($u)->get('/dashboard')->assertRedirect('/mypage');
    }

    public function test_guest(): void
    {
        $this->get('/mypage')->assertRedirect('/login');
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/events/create')->assertRedirect('/login');
    }
}
