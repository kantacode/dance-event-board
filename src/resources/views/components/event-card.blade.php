{{-- イベントのカード（一覧・マイページで使う） --}}
@props(['event', 'wanted' => false])

<div class="bg-white rounded-lg shadow hover:shadow-lg transition overflow-hidden flex flex-col">
    <a href="{{ route('events.show', $event) }}" class="block">
        @if ($event->flyer_path)
            <img src="{{ asset('storage/' . $event->flyer_path) }}" alt="{{ $event->title }}のフライヤー" class="w-full h-48 object-cover">
        @else
            <div class="w-full h-48 bg-gradient-to-br from-indigo-100 to-pink-100 flex items-center justify-center text-gray-400 text-sm">NO IMAGE</div>
        @endif
    </a>

    <div class="p-4 flex flex-col flex-1">
        <div class="flex flex-wrap gap-2 text-xs">
            <span class="bg-indigo-100 text-indigo-700 px-2 py-1 rounded">{{ $event->genre->name }}</span>
            <span class="bg-gray-100 text-gray-700 px-2 py-1 rounded">{{ $event->prefecture }}</span>
            @if ($event->is_beginner_ok)
                <span class="bg-green-100 text-green-700 px-2 py-1 rounded">初心者OK</span>
            @endif
            @if ($event->entry_deadline->gte(today()) && $event->isDeadlineSoon())
                <span class="bg-red-100 text-red-700 px-2 py-1 rounded font-semibold">締切間近</span>
            @endif
        </div>

        <a href="{{ route('events.show', $event) }}" class="block mt-2">
            <h3 class="text-lg font-bold text-gray-900 hover:text-indigo-700">{{ $event->title }}</h3>
        </a>

        <dl class="text-sm text-gray-600 mt-2 space-y-1">
            <div class="flex gap-2"><dt class="font-semibold">開催</dt><dd>{{ $event->held_at->format('Y/m/d H:i') }}</dd></div>
            <div class="flex gap-2"><dt class="font-semibold text-red-600">締切</dt><dd class="text-red-600">{{ $event->entry_deadline->format('Y/m/d') }}</dd></div>
        </dl>

        <div class="mt-auto pt-4 flex items-center justify-between">
            <x-want-button :event="$event" :wanted="$wanted" :count="$event->wanted_by_count ?? 0" />
            <a href="{{ route('events.show', $event) }}" class="text-sm text-indigo-600 hover:text-indigo-800 font-medium">詳細 →</a>
        </div>
    </div>
</div>
