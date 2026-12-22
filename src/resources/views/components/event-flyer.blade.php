{{-- フライヤー。画像があれば画像、なければジャンルの色で自動で描く（resources/js/flyer.js） --}}
@props(['event'])

@if ($event->flyer_path)
    <img src="{{ asset('storage/' . $event->flyer_path) }}" alt="{{ $event->title }}のフライヤー">
@else
    <div data-flyer="{{ json_encode([
        'seed' => 'event-' . $event->id,
        'name' => $event->title,
        'genre' => $event->genre->name,
        'area' => $event->prefecture,
        'date' => $event->held_at->format('Y-m-d\TH:i'),
    ]) }}"></div>
@endif
