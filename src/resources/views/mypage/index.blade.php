<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">マイページ</h2>
    </x-slot>

    {{-- タブの切り替え（Alpine.js） --}}
    <div class="py-6 sm:py-8" x-data="{ tab: 'wanted' }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-flash-message />

            <div class="flex gap-2 border-b mb-6">
                <button type="button" @click="tab = 'wanted'"
                        :class="tab === 'wanted' ? 'border-pink-600 text-pink-600' : 'border-transparent text-gray-500 hover:text-gray-700'"
                        class="px-4 py-2 border-b-2 font-semibold -mb-px">
                    出たいイベント（{{ $wantedEvents->count() }}）
                </button>
                <button type="button" @click="tab = 'mine'"
                        :class="tab === 'mine' ? 'border-indigo-600 text-indigo-600' : 'border-transparent text-gray-500 hover:text-gray-700'"
                        class="px-4 py-2 border-b-2 font-semibold -mb-px">
                    投稿したイベント（{{ $myEvents->count() }}）
                </button>
            </div>

            {{-- 「出たい」で保存したイベント --}}
            <section x-show="tab === 'wanted'">
                @if ($wantedEvents->isEmpty())
                    <div class="bg-white rounded-lg shadow p-8 text-center text-gray-600">
                        まだ「出たい」を押したイベントはありません。
                        <a href="{{ route('events.index') }}" class="text-indigo-600 hover:underline">イベントを探す →</a>
                    </div>
                @else
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                        @foreach ($wantedEvents as $event)
                            <x-event-card :event="$event" :wanted="true" />
                        @endforeach
                    </div>
                @endif
            </section>

            {{-- 自分が投稿したイベント --}}
            <section x-show="tab === 'mine'" x-cloak>
                @if ($myEvents->isEmpty())
                    <div class="bg-white rounded-lg shadow p-8 text-center text-gray-600">
                        まだイベントを投稿していません。
                        <a href="{{ route('events.create') }}" class="text-indigo-600 hover:underline">イベントを投稿する →</a>
                    </div>
                @else
                    <div class="bg-white rounded-lg shadow divide-y">
                        @foreach ($myEvents as $event)
                            <div class="p-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                                <div>
                                    <a href="{{ route('events.show', $event) }}" class="font-bold text-gray-900 hover:text-indigo-700">{{ $event->title }}</a>
                                    <p class="text-sm text-gray-600">
                                        {{ $event->genre->name }} ／ 開催 {{ $event->held_at->format('Y/m/d H:i') }} ／
                                        <span class="{{ $event->entry_deadline->lt(today()) ? 'text-gray-400' : 'text-red-600' }}">
                                            締切 {{ $event->entry_deadline->format('Y/m/d') }}{{ $event->entry_deadline->lt(today()) ? '（募集終了）' : '' }}
                                        </span>
                                        ／ 出たい {{ $event->wanted_by_count }}人
                                    </p>
                                </div>
                                <div class="flex gap-2 shrink-0">
                                    <a href="{{ route('events.show', $event) }}" class="text-sm px-3 py-1 rounded border hover:bg-gray-50">詳細</a>
                                    <a href="{{ route('events.edit', $event) }}" class="text-sm px-3 py-1 rounded border border-indigo-300 text-indigo-700 hover:bg-indigo-50">編集</a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>
        </div>
    </div>
</x-app-layout>
