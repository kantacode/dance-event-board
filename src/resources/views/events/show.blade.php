<x-app-layout :title="$event->title">
    <a class="back" href="{{ route('events.index') }}">‹ 一覧に戻る</a>

    <article class="detail">
        <div class="poster">
            <span class="tape l"></span><span class="tape r"></span>
            <x-event-flyer :event="$event" />
        </div>

        <div class="d-body">
            <div>
                <p class="tags">
                    <span class="tag g">{{ $event->genre->name }}</span>
                    @if ($event->is_beginner_ok)
                        <span class="tag b">初心者OK</span>
                    @endif
                    @can('update', $event)
                        <span class="tag mine">あなたの投稿</span>
                    @endcan
                </p>
                <h1 class="break-words">{{ $event->title }}</h1>
            </div>

            <div class="ticket">
                <dl>
                    <dt>開催日時</dt><dd>{{ $event->held_at->isoFormat('YYYY/M/D(dd) H:mm') }}</dd>
                    <dt>会場</dt><dd>{{ $event->venue }}（{{ $event->prefecture }}）</dd>
                    <dt>締切</dt><dd>{{ $event->entry_deadline->isoFormat('YYYY/M/D(dd)') }}</dd>
                    <dt>投稿者</dt><dd>{{ $event->user->name }}</dd>
                </dl>
                <div class="stub">
                    <small>エントリー費</small>
                    <strong>{{ $event->entry_fee === 0 ? '無料' : number_format($event->entry_fee) . '円' }}</strong>
                    <x-event-deadline :event="$event" />
                </div>
            </div>

            <section class="sec">
                <h2>説明</h2>
                {{-- {{ }} でエスケープしつつ、改行は CSS（.desc）でそのまま表示する --}}
                <p class="desc">{{ $event->description }}</p>
            </section>

            <section class="sec">
                <h2>申込方法・連絡先</h2>
                {{-- 「@xxx」が入っていれば ID だけを、なければ全部をコピーする --}}
                <div class="contact" x-data="{
                    async copy() {
                        const text = $refs.contact.textContent;
                        const value = (text.match(/@[\w.]+/) || [text])[0];
                        try {
                            await navigator.clipboard.writeText(value);
                            $dispatch('toast', value + ' をコピーしました');
                        } catch (e) {
                            $dispatch('toast', 'コピーできませんでした。長押しで選択してください');
                        }
                    }
                }">
                    <span x-ref="contact">{{ $event->contact }}</span>
                    <button type="button" class="mini" @click="copy()">コピー</button>
                </div>
            </section>

            <div class="act">
                <x-want-button :event="$event" :wanted="$isWanted" :count="$event->wanted_by_count" big />
            </div>

            {{-- 編集・削除ボタンは、投稿した本人にだけ表示する（Policy） --}}
            @can('update', $event)
                <div class="own pb-12">
                    <a class="btn" href="{{ route('events.edit', $event) }}">編集する</a>
                    <x-delete-button :event="$event" class="btn danger">削除する</x-delete-button>
                </div>
            @endcan
        </div>
    </article>

    @can('delete', $event)
        <x-delete-modal />
    @endcan
</x-app-layout>
