<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $event->title }}</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            @if (session('success'))
                <p class="bg-green-100 text-green-700 px-4 py-3 rounded mb-4">{{ session('success') }}</p>
            @endif

            <div class="bg-white shadow rounded-lg overflow-hidden">
                @if ($event->flyer_path)
                    <img src="{{ asset('storage/' . $event->flyer_path) }}" alt="{{ $event->title }}のフライヤー" class="w-full">
                @endif

                <div class="p-6">
                    <div class="flex flex-wrap gap-2 text-sm">
                        <span class="bg-indigo-100 text-indigo-700 px-2 py-1 rounded">{{ $event->genre->name }}</span>
                        @if ($event->is_beginner_ok)
                            <span class="bg-green-100 text-green-700 px-2 py-1 rounded">初心者OK</span>
                        @endif
                    </div>

                    <dl class="mt-4 grid grid-cols-1 sm:grid-cols-[8rem_1fr] gap-x-4 gap-y-2 text-gray-700">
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
                </div>
            </div>

            <div class="mt-6">
                <a href="{{ route('events.index') }}" class="text-indigo-600 hover:underline">← 一覧に戻る</a>
            </div>
        </div>
    </div>
</x-app-layout>
