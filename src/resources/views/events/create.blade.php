<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">イベントを投稿する</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white shadow rounded-lg p-6">
                {{-- 画像を送るフォームには enctype="multipart/form-data" が必要 --}}
                <form method="POST" action="{{ route('events.store') }}" enctype="multipart/form-data" class="space-y-5">
                    @csrf

                    <div>
                        <x-input-label for="title" value="イベント名 *" />
                        <x-text-input id="title" name="title" type="text" class="mt-1 block w-full" :value="old('title')" maxlength="100" />
                        <x-input-error :messages="$errors->get('title')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="genre_id" value="ジャンル *" />
                        <select id="genre_id" name="genre_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                            <option value="">選んでください</option>
                            @foreach ($genres as $genre)
                                <option value="{{ $genre->id }}" @selected(old('genre_id') == $genre->id)>{{ $genre->name }}</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('genre_id')" class="mt-2" />
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <x-input-label for="held_at" value="開催日時 *" />
                            <x-text-input id="held_at" name="held_at" type="datetime-local" class="mt-1 block w-full" :value="old('held_at')" />
                            <x-input-error :messages="$errors->get('held_at')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="entry_deadline" value="エントリー締切日 *" />
                            <x-text-input id="entry_deadline" name="entry_deadline" type="date" class="mt-1 block w-full" :value="old('entry_deadline')" />
                            <x-input-error :messages="$errors->get('entry_deadline')" class="mt-2" />
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <x-input-label for="venue" value="会場名 *" />
                            <x-text-input id="venue" name="venue" type="text" class="mt-1 block w-full" :value="old('venue')" maxlength="100" />
                            <x-input-error :messages="$errors->get('venue')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="prefecture" value="エリア（都道府県） *" />
                            <select id="prefecture" name="prefecture" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                                <option value="">選んでください</option>
                                @foreach ($prefectures as $prefecture)
                                    <option value="{{ $prefecture }}" @selected(old('prefecture') === $prefecture)>{{ $prefecture }}</option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('prefecture')" class="mt-2" />
                        </div>
                    </div>

                    <div>
                        <x-input-label for="entry_fee" value="エントリー費（円。無料なら 0） *" />
                        <x-text-input id="entry_fee" name="entry_fee" type="number" min="0" class="mt-1 block w-full" :value="old('entry_fee', 0)" />
                        <x-input-error :messages="$errors->get('entry_fee')" class="mt-2" />
                    </div>

                    <div>
                        <label class="inline-flex items-center gap-2">
                            <input type="checkbox" name="is_beginner_ok" value="1" class="rounded border-gray-300" @checked(old('is_beginner_ok'))>
                            <span class="text-sm text-gray-700">初心者OK</span>
                        </label>
                    </div>

                    <div>
                        <x-input-label for="description" value="説明（イベントの内容、出演条件など） *" />
                        <textarea id="description" name="description" rows="6" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">{{ old('description') }}</textarea>
                        <x-input-error :messages="$errors->get('description')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="contact" value="申込方法・連絡先（Instagram の ID、申込フォームの URL など） *" />
                        <x-text-input id="contact" name="contact" type="text" class="mt-1 block w-full" :value="old('contact')" />
                        <x-input-error :messages="$errors->get('contact')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="flyer" value="フライヤー画像（jpg・png、5MBまで。なくてもOK）" />
                        <input id="flyer" name="flyer" type="file" accept="image/jpeg,image/png" class="mt-1 block w-full text-sm">
                        <x-input-error :messages="$errors->get('flyer')" class="mt-2" />
                    </div>

                    <div class="flex items-center justify-between pt-2">
                        <a href="{{ route('events.index') }}" class="text-sm text-gray-600 hover:underline">一覧に戻る</a>
                        <x-primary-button>投稿する</x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
