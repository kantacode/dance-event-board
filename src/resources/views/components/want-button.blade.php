{{-- 「出たい」ボタン（動きは resources/js/want-button.js） --}}
@props(['event', 'wanted' => false, 'count' => 0, 'big' => false])

@php($heart = 'M12 20.5s-7.4-4.5-9.4-9C1 8 3.2 4.5 6.8 4.5c2.1 0 3.7 1.1 5.2 3 1.5-1.9 3.1-3 5.2-3 3.6 0 5.8 3.5 4.2 7-2 4.5-9.4 9-9.4 9z')

@auth
    <button type="button"
            x-data="wantButton(@js([
                'url' => route('events.want', $event),
                'loginUrl' => route('login'),
                'wanted' => (bool) $wanted,
                'count' => (int) $count,
            ]))"
            @click="toggle()"
            :disabled="loading"
            :class="popped && 'pop'"
            :aria-pressed="wanted.toString()"
            :aria-label="`出たい（${count}人）`"
            aria-pressed="{{ $wanted ? 'true' : 'false' }}"
            class="like {{ $big ? 'big' : '' }}">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="{{ $heart }}"/></svg>
        <span class="lt" x-text="wanted ? '出たいに保存済み' : '出たい'">出たい</span>
        <span class="n" x-text="count">{{ $count }}</span>
        <template x-if="popped && wanted">
            <span class="burst"><template x-for="i in 8"><i :style="`--a:${i * 45}deg`"></i></template></span>
        </template>
    </button>
@else
    {{-- ログインしていないときは、ログイン画面へ --}}
    <a href="{{ route('login') }}" class="like {{ $big ? 'big' : '' }}" aria-label="ログインして「出たい」に保存（{{ $count }}人）">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="{{ $heart }}"/></svg>
        <span class="lt">ログインして「出たい」</span>
        <span class="n">{{ $count }}</span>
    </a>
@endauth
