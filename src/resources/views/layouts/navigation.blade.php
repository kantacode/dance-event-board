<header class="bar">
    <div class="wrap bar-in">
        <a class="logo" href="{{ route('events.index') }}">DanceEvents</a>

        <nav class="bar-nav" aria-label="メイン">
            @auth
                <a class="me" href="{{ route('mypage') }}">
                    <span class="av" aria-hidden="true">{{ mb_strtoupper(mb_substr(Auth::user()->name, 0, 1)) }}</span>
                    <span class="me-t">マイページ</span>
                </a>
                <a class="post-btn" href="{{ route('events.create') }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>投稿する
                </a>
            @else
                <a class="bar-link" href="{{ route('login') }}">ログイン</a>
                <a class="post-btn" href="{{ route('register') }}">会員登録</a>
            @endauth
        </nav>
    </div>
</header>
