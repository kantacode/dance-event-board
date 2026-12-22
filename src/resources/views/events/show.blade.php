<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $event->title }}</h2>
    </x-slot>

    <div class="py-6 sm:py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-flash-message />

            <div class="bg-white shadow rounded-lg overflow-hidden">
                @if ($event->flyer_path)
                    <img src="{{ asset('storage/' . $event->flyer_path) }}" alt="{{ $event->title }}のフライヤー" class="w-full">
                @endif

                <div class="p-6">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div class="flex flex-wrap gap-2 text-sm">
                            <span class="bg-indigo-100 text-indigo-700 px-2 py-1 rounded">{{ $event->genre->name }}</span>
                            @if ($event->is_beginner_ok)
                                <span class="bg-green-100 text-green-700 px-2 py-1 rounded">初心者OK</span>
                            @endif
                            @if ($event->entry_deadline->lt(today()))
                                <span class="bg-gray-200 text-gray-700 px-2 py-1 rounded font-semibold">募集終了</span>
                            @elseif ($event->isDeadlineSoon())
                                <span class="bg-red-100 text-red-700 px-2 py-1 rounded font-semibold">締切間近</span>
                            @endif
                        </div>

                        <x-want-button :event="$event" :wanted="$isWanted" :count="$event->wanted_by_count" />
                    </div>

                    <dl class="mt-5 grid grid-cols-1 sm:grid-cols-[8rem_1fr] gap-x-4 gap-y-2 text-gray-700">
                        <dt class="font-semibold">開催日時</dt>
                        <dd>{{ $event->held_at->format('Y年n月j日 H:i') }}</dd>

                        <dt class="font-semibold">会場</dt>
                        <dd>{{ $event->venue }}（{{ $event->prefecture }}）</dd>

                        <dt class="font-semibold text-red-600">エントリー締切</dt>
                        <dd class="text-red-600">{{ $event->entry_deadline->format('Y年n月j日') }}</dd>

                        <dt class="font-semibold">エントリー費</dt>
                        <dd>{{ $event->entry_fee === 0 ? '無料' : number_format($event->entry_fee) . '円' }}</dd>

                        <dt class="font-semibold">申込方法・連絡先</dt>
                        <dd class="break-all">{{ $event->contact }}</dd>

                        <dt class="font-semibold">投稿者</dt>
                        <dd>{{ $event->user->name }}</dd>
                    </dl>

                    <h3 class="font-semibold mt-6 mb-2">説明</h3>
                    {{-- {{ }} でエスケープしつつ、改行はそのまま表示する --}}
                    <p class="whitespace-pre-line text-gray-700">{{ $event->description }}</p>

                    {{-- 編集・削除ボタンは、投稿した本人にだけ表示する（Policy） --}}
                    @can('update', $event)
                        <div class="mt-8 pt-6 border-t flex flex-wrap gap-3">
                            <a href="{{ route('events.edit', $event) }}" class="bg-indigo-600 text-white text-sm px-4 py-2 rounded hover:bg-indigo-700">編集する</a>

                            <form method="POST" action="{{ route('events.destroy', $event) }}"
                                  onsubmit="return confirm('このイベントを削除します。よろしいですか？（元に戻せません）');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-white text-red-600 border border-red-300 text-sm px-4 py-2 rounded hover:bg-red-50">削除する</button>
                            </form>
                        </div>
                    @endcan
                </div>
            </div>

            <div class="mt-6">
                <a href="{{ route('events.index') }}" class="text-indigo-600 hover:underline">← 一覧に戻る</a>
            </div>
        </div>
    </div>
</x-app-layout>
