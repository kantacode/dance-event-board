{{-- 投稿・編集で共通のフォーム。$event があれば編集（今の値を初期値にする）
     x-model を付けた項目は、右側の「一覧ではこう表示されます」にすぐ反映される（resources/js/event-form.js） --}}
@php
    $event = $event ?? null;
    $genreId = old('genre_id', $event?->genre_id);
    $preview = [
        'name' => old('title', $event?->title) ?? '',
        'genre' => $genres->firstWhere('id', $genreId)?->name ?? '',
        'prefecture' => old('prefecture', $event?->prefecture) ?? '',
        'venue' => old('venue', $event?->venue) ?? '',
        'date' => old('held_at', $event?->held_at?->format('Y-m-d\TH:i')) ?? '',
        'deadline' => old('entry_deadline', $event?->entry_deadline?->format('Y-m-d')) ?? '',
        // エラーで戻ったときは old() を見る（チェックを外した状態も残すため）
        'beginner' => session()->hasOldInput() ? (bool) old('is_beginner_ok') : (bool) $event?->is_beginner_ok,
        'image' => $event?->flyer_path ? asset('storage/' . $event->flyer_path) : null,
        'seed' => 'event-' . $event?->id,
    ];
@endphp

<div class="fwrap" x-data="eventForm(@js($preview))">
    {{-- 画像を送るフォームには enctype="multipart/form-data" が必要 --}}
    <form class="form" method="POST" action="{{ $action }}" enctype="multipart/form-data">
        @csrf
        @if ($event)
            @method('PUT')
        @endif

        <div class="fgrid">
            <x-field name="title" label="イベント名" required class="full">
                <input class="in" id="title" name="title" type="text" maxlength="100" placeholder="例: 渋谷ダンスバトル vol.5" value="{{ $preview['name'] }}" x-model="name">
            </x-field>

            <x-field name="genre_id" label="ジャンル" required>
                <select class="sel" id="genre_id" name="genre_id" @change="genre = $event.target.value ? $event.target.selectedOptions[0].text : ''">
                    <option value="">選んでください</option>
                    @foreach ($genres as $genre)
                        <option value="{{ $genre->id }}" @selected($genreId == $genre->id)>{{ $genre->name }}</option>
                    @endforeach
                </select>
            </x-field>

            <x-field name="prefecture" label="エリア（都道府県）" required>
                <select class="sel" id="prefecture" name="prefecture" x-model="prefecture">
                    <option value="">選んでください</option>
                    @foreach ($prefectures as $prefecture)
                        <option value="{{ $prefecture }}" @selected($preview['prefecture'] === $prefecture)>{{ $prefecture }}</option>
                    @endforeach
                </select>
            </x-field>

            <x-field name="held_at" label="開催日時" required>
                <input class="in" id="held_at" name="held_at" type="datetime-local" value="{{ $preview['date'] }}" x-model="date">
            </x-field>

            <x-field name="entry_deadline" label="エントリー締切日" required>
                <input class="in" id="entry_deadline" name="entry_deadline" type="date" value="{{ $preview['deadline'] }}" x-model="deadline">
            </x-field>

            <x-field name="venue" label="会場名" required>
                <input class="in" id="venue" name="venue" type="text" maxlength="100" placeholder="例: 渋谷 STUDIO VORTEX" value="{{ $preview['venue'] }}" x-model="venue">
            </x-field>

            <x-field name="entry_fee" label="エントリー費（円）" hint="空欄か 0 なら無料と表示します">
                <input class="in" id="entry_fee" name="entry_fee" type="number" min="0" inputmode="numeric" placeholder="0" value="{{ old('entry_fee', $event?->entry_fee) }}">
            </x-field>

            <div class="field full">
                <label class="switch"><input type="checkbox" name="is_beginner_ok" value="1" role="switch" @checked($preview['beginner']) x-model="beginner">初心者も参加できる</label>
            </div>

            <x-field name="contact" label="申込方法・連絡先" required class="full" hint="Instagram の ID や申込フォームの URL">
                <input class="in" id="contact" name="contact" type="text" maxlength="255" placeholder="例: Instagram @shibuya_battle に DM" value="{{ old('contact', $event?->contact) }}">
            </x-field>

            <x-field name="description" label="説明" required class="full">
                <textarea class="in" id="description" name="description" rows="6" maxlength="2000" placeholder="イベントの内容、出演条件、観覧料など">{{ old('description', $event?->description) }}</textarea>
            </x-field>

            <div class="field full {{ $errors->has('flyer') ? 'err' : '' }}" :class="fileError && 'err'">
                <span class="lab">フライヤー画像</span>
                <label class="drop" :class="over && 'over'" @dragover.prevent="over = true" @dragleave.prevent="over = false" @drop.prevent="drop($event)">
                    <input type="file" name="flyer" accept="image/jpeg,image/png" x-ref="file" @change="choose($event)">
                    <span class="pv" x-html="art"></span>
                    <span>
                        <b>{{ $event?->flyer_path ? '画像を変更' : 'フライヤー画像を選ぶ' }}</b>
                        <span x-text="fileName || 'ここにドラッグしても追加できます'"></span><br>
                        <span>jpg・png、5MB まで。なくても投稿できます</span>
                    </span>
                </label>
                <p class="msg" role="alert" x-show="fileError" x-text="fileError" x-cloak></p>
                @error('flyer')
                    <p class="msg" role="alert" x-show="!fileError">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <button type="submit" class="btn primary wide">{{ $submit }}</button>
    </form>

    {{-- PC の幅のときだけ表示する --}}
    <aside class="preview" aria-hidden="true">
        <p class="flabel">一覧ではこう表示されます</p>
        <ul class="cards">
            <li class="card">
                <div class="thumb"><div x-html="art"></div></div>
                <div class="info">
                    <p class="tags">
                        <span class="tag g" x-show="genre" x-text="genre"></span>
                        <span class="tag b" x-show="beginner">初心者OK</span>
                    </p>
                    <p class="name" x-text="name || 'イベント名'"></p>
                    <p class="meta"><time x-text="dateText"></time><br><span x-text="placeText"></span></p>
                    <div class="foot"><span class="dl" x-text="deadlineText"></span></div>
                </div>
            </li>
        </ul>
        <p class="hint">画像がない場合は、ジャンルの色でフライヤーを自動で作ります。</p>
    </aside>
</div>
