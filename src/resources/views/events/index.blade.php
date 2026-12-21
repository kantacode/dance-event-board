<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">出演者募集中のイベント</h2>
            @auth
                <a href="{{ route('events.create') }}" class="bg-indigo-600 text-white text-sm px-4 py-2 rounded hover:bg-indigo-700">
                    イベントを投稿する
                </a>
            @endauth
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if ($events->isEmpty())
                <p class="text-gray-600">募集中のイベントはまだありません。</p>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach ($events as $event)
                        <a href="{{ route('events.show', $event) }}" class="block bg-white rounded-lg shadow hover:shadow-md transition overflow-hidden">
                            @if ($event->flyer_path)
                                <img src="{{ asset('storage/' . $event->flyer_path) }}" alt="{{ $event->title }}のフライヤー" class="w-full h-48 object-cover">
                            @else
                                <div class="w-full h-48 bg-gray-200 flex items-center justify-center text-gray-400">NO IMAGE</div>
                            @endif

                            <div class="p-4">
                                <div class="flex flex-wrap gap-2 text-xs">
                                    <span class="bg-indigo-100 text-indigo-700 px-2 py-1 rounded">{{ $event->genre->name }}</span>
                                    <span class="bg-gray-100 text-gray-700 px-2 py-1 rounded">{{ $event->prefecture }}</span>
                                    @if ($event->is_beginner_ok)
                                        <span class="bg-green-100 text-green-700 px-2 py-1 rounded">初心者OK</span>
                                    @endif
                                </div>

                                <h3 class="text-lg font-bold mt-2">{{ $event->title }}</h3>

                                <dl class="text-sm text-gray-600 mt-2 space-y-1">
                                    <div class="flex gap-2"><dt class="font-semibold">開催</dt><dd>{{ $event->held_at->format('Y/m/d H:i') }}</dd></div>
                                    <div class="flex gap-2"><dt class="font-semibold text-red-600">締切</dt><dd class="text-red-600">{{ $event->entry_deadline->format('Y/m/d') }}</dd></div>
                                </dl>
                            </div>
                        </a>
                    @endforeach
                </div>

                <div class="mt-6">
                    {{ $events->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
