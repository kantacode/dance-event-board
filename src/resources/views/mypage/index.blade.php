<x-app-layout title="マイページ">
    <div class="profile">
        <span class="av" aria-hidden="true">{{ mb_strtoupper(mb_substr(Auth::user()->name, 0, 1)) }}</span>
        <h1>{{ Auth::user()->name }}</h1>
        <div class="profile-links">
            <a class="mini" href="{{ route('profile.edit') }}">プロフィール編集</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="mini">ログアウト</button>
            </form>
        </div>
    </div>

    {{-- タブの切り替え（Alpine.js） --}}
    <div x-data="{ tab: 'wanted' }" class="pb-12">
        <div class="tabs" role="tablist" aria-label="マイページ">
            <button type="button" class="tab" role="tab" id="t-wanted" aria-controls="p-wanted" aria-selected="true" :aria-selected="(tab === 'wanted').toString()" @click="tab = 'wanted'">
                出たいイベント<span class="c">{{ $wantedEvents->count() }}</span>
            </button>
            <button type="button" class="tab" role="tab" id="t-mine" aria-controls="p-mine" aria-selected="false" :aria-selected="(tab === 'mine').toString()" @click="tab = 'mine'">
                投稿したイベント<span class="c">{{ $myEvents->count() }}</span>
            </button>
        </div>

        {{-- 「出たい」で保存したイベント --}}
        <div role="tabpanel" id="p-wanted" aria-labelledby="t-wanted" x-show="tab === 'wanted'">
            @if ($wantedEvents->isEmpty())
                <div class="empty">
                    <b>保存したイベントはありません</b>
                    一覧でハートの「出たい」を押すと、ここに集まります。<br>
                    <a class="btn" href="{{ route('events.index') }}">イベントを探す</a>
                </div>
            @else
                <ul class="cards">
                    @foreach ($wantedEvents as $event)
                        <x-event-card :event="$event" :wanted="true" :index="$loop->index" />
                    @endforeach
                </ul>
            @endif
        </div>

        {{-- 自分が投稿したイベント --}}
        <div role="tabpanel" id="p-mine" aria-labelledby="t-mine" x-show="tab === 'mine'" x-cloak>
            @if ($myEvents->isEmpty())
                <div class="empty">
                    <b>まだ投稿していません</b>
                    出演者を集めたいイベントを投稿しましょう。<br>
                    <a class="btn primary" href="{{ route('events.create') }}">イベントを投稿する</a>
                </div>
            @else
                <ul class="cards">
                    @foreach ($myEvents as $event)
                        <x-event-card :event="$event" owner :index="$loop->index" />
                    @endforeach
                </ul>
            @endif
        </div>
    </div>

    <x-delete-modal />
</x-app-layout>
