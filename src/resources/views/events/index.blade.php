<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">出演者募集中のイベント</h2>
            @auth
                <a href="{{ route('events.create') }}" class="shrink-0 bg-indigo-600 text-white text-sm px-4 py-2 rounded hover:bg-indigo-700">
                    ＋ 投稿する
                </a>
            @endauth
        </div>
    </x-slot>

    @php($filtered = request()->hasAny(['genre', 'prefecture', 'beginner', 'keyword']))

    <div class="py-6 sm:py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-flash-message />

            {{-- 絞り込みフォーム。スマホでは「絞り込み」ボタンで開閉する（Alpine.js） --}}
            <div x-data="{ open: @js($filtered) }" class="bg-white rounded-lg shadow mb-6">
                <button type="button" @click="open = !open" class="sm:hidden w-full flex items-center justify-between px-4 py-3 font-semibold text-gray-700">
                    <span>絞り込み・検索 @if ($filtered)<span class="text-indigo-600 text-sm">（条件あり）</span>@endif</span>
                    <span x-text="open ? '▲' : '▼'"></span>
                </button>

                <form method="GET" action="{{ route('events.index') }}" x-show="open" x-cloak
                      class="p-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 items-end sm:!grid">
                    <div class="lg:col-span-2">
                        <label for="keyword" class="block text-sm font-medium text-gray-700">キーワード</label>
                        <input id="keyword" name="keyword" type="search" value="{{ request('keyword') }}" placeholder="イベント名・説明で検索"
                               class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label for="genre" class="block text-sm font-medium text-gray-700">ジャンル</label>
                        <select id="genre" name="genre" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">すべて</option>
                            @foreach ($genres as $genre)
                                <option value="{{ $genre->id }}" @selected(request('genre') == $genre->id)>{{ $genre->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="prefecture" class="block text-sm font-medium text-gray-700">エリア</label>
                        <select id="prefecture" name="prefecture" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">すべて</option>
                            @foreach ($prefectures as $prefecture)
                                <option value="{{ $prefecture }}" @selected(request('prefecture') === $prefecture)>{{ $prefecture }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex flex-col gap-2">
                        <label class="inline-flex items-center gap-2 text-sm text-gray-700">
                            <input type="checkbox" name="beginner" value="1" class="rounded border-gray-300 text-indigo-600" @checked(request()->boolean('beginner'))>
                            初心者OKのみ
                        </label>
                        <div class="flex gap-2">
                            <button type="submit" class="flex-1 bg-indigo-600 text-white text-sm px-4 py-2 rounded hover:bg-indigo-700">絞り込む</button>
                            @if ($filtered)
                                <a href="{{ route('events.index') }}" class="text-sm text-gray-600 px-3 py-2 rounded border hover:bg-gray-50">クリア</a>
                            @endif
                        </div>
                    </div>
                </form>
            </div>

            <p class="text-sm text-gray-600 mb-4">{{ $events->total() }}件のイベント</p>

            @if ($events->isEmpty())
                <div class="bg-white rounded-lg shadow p-8 text-center text-gray-600">
                    @if ($filtered)
                        条件に合うイベントが見つかりませんでした。条件を変えてみてください。
                    @else
                        募集中のイベントはまだありません。
                    @endif
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                    @foreach ($events as $event)
                        <x-event-card :event="$event" :wanted="in_array($event->id, $wantedIds)" />
                    @endforeach
                </div>

                <div class="mt-6">
                    {{ $events->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
