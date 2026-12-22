{{-- イベントのカード（一覧・マイページで使う）
     owner を付けると、「出たい」ボタンの代わりに編集・削除ボタンを出す --}}
@props(['event', 'wanted' => false, 'owner' => false, 'index' => 0])

<li class="card" style="--i:{{ $index }}">
    <div class="thumb"><x-event-flyer :event="$event" /></div>

    <div class="info">
        <p class="tags">
            <span class="tag g">{{ $event->genre->name }}</span>
            @if ($event->is_beginner_ok)
                <span class="tag b">初心者OK</span>
            @endif
        </p>

        <h2 class="name"><a href="{{ route('events.show', $event) }}">{{ $event->title }}</a></h2>

        <p class="meta">
            <time datetime="{{ $event->held_at->format('Y-m-d\TH:i') }}">{{ $event->held_at->isoFormat('M/D(dd) H:mm') }}</time><br>
            {{ $event->venue }} / {{ $event->prefecture }}
            @if ($owner)
                <br>出たい {{ $event->wanted_by_count }}人
            @endif
        </p>

        <div class="foot">
            <x-event-deadline :event="$event" />

            @if ($owner)
                <span class="owner">
                    <a class="mini" href="{{ route('events.edit', $event) }}">編集</a>
                    <x-delete-button :event="$event" class="mini danger">削除</x-delete-button>
                </span>
            @else
                <x-want-button :event="$event" :wanted="$wanted" :count="$event->wanted_by_count ?? 0" />
            @endif
        </div>
    </div>
</li>
