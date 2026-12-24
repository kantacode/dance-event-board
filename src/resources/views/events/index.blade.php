<x-app-layout title="出演者募集中のイベント">
    {{-- 何か1つでも条件が入っているか --}}
    @php($filtered = $selectedPrefectures || request()->anyFilled(['genre', 'beginner', 'keyword']))

    <div class="layout">
        {{-- 絞り込み。ジャンル・初心者OK は選んだらすぐ送信、エリアとキーワードはボタン（か Enter）で送信 --}}
        <form class="filters" role="search" aria-label="イベントを絞り込む" method="GET" action="{{ route('events.index') }}"
              x-data @change="if (['genre', 'beginner'].includes($event.target.name)) $el.requestSubmit()">
            <div>
                <p class="flabel">ジャンル</p>
                <div class="chips" x-init="const c = $el.querySelector(':checked'); if (c) $el.scrollLeft = c.parentElement.offsetLeft - $el.offsetLeft - 16">
                    <label class="chip"><input type="radio" name="genre" value="" @checked(! request()->filled('genre'))><span>すべて</span></label>
                    @foreach ($genres as $genre)
                        <label class="chip"><input type="radio" name="genre" value="{{ $genre->id }}" @checked(request('genre') == $genre->id)><span>{{ $genre->name }}</span></label>
                    @endforeach
                </div>
            </div>

            {{-- エリアは複数選べる。選び終わったら「このエリアで絞り込む」で送信（動きは resources/js/area-picker.js） --}}
            <div x-data="areaPicker(@js($selectedPrefectures))">
                <p class="flabel" id="area-label">エリア（複数選べます）</p>
                <details class="area" @click.outside="$el.open = false" @keydown.escape="$el.open = false">
                    <summary class="sel" aria-labelledby="area-label area-value"><span id="area-value" x-text="label">{{ $selectedPrefectures ? implode('、', $selectedPrefectures) : 'すべての地域' }}</span></summary>

                    <div class="area-panel">
                        <div class="area-list">
                            @foreach ($regions as $region => $names)
                                <div class="area-group" role="group" aria-label="{{ $region }}">
                                    <div class="area-head">
                                        <b>{{ $region }}</b>
                                        <button type="button" class="area-all" @click="toggleRegion(@js($names))" x-text="hasAll(@js($names)) ? 'すべて外す' : 'すべて選ぶ'"></button>
                                    </div>
                                    <div class="area-chips">
                                        @foreach ($names as $name)
                                            <label class="chip"><input type="checkbox" name="prefecture[]" value="{{ $name }}" x-model="selected" @checked(in_array($name, $selectedPrefectures))><span>{{ $name }}</span></label>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <button type="submit" class="btn primary">このエリアで絞り込む</button>
                    </div>
                </details>
            </div>

            <label class="switch"><input type="checkbox" name="beginner" value="1" role="switch" @checked(request()->boolean('beginner'))>初心者OK</label>

            <div>
                <label class="flabel" for="keyword">キーワード</label>
                <div class="search">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg>
                    <input class="in" id="keyword" name="keyword" type="search" value="{{ request('keyword') }}" placeholder="イベント名・説明で探す">
                </div>
            </div>

            <button type="submit" class="btn primary">検索</button>

            @if ($filtered)
                <a class="clear inline-flex items-center" href="{{ route('events.index') }}">条件をクリア</a>
            @endif
        </form>

        <section aria-labelledby="h-list">
            <div class="head">
                <h1 id="h-list">出演者募集中のイベント</h1>
                <span class="count"><b>{{ $events->total() }}</b>件</span>
            </div>

            @if ($events->isEmpty())
                <div class="empty">
                    @if ($filtered)
                        <b>条件に合うイベントがありません</b>
                        ジャンルやエリアを変えて探してみてください。<br>
                        <a class="btn" href="{{ route('events.index') }}">条件をクリア</a>
                    @else
                        <b>募集中のイベントはまだありません</b>
                        出演者を集めたいイベントを投稿しましょう。<br>
                        <a class="btn primary" href="{{ route('events.create') }}">イベントを投稿する</a>
                    @endif
                </div>
            @else
                <ul class="cards">
                    @foreach ($events as $event)
                        <x-event-card :event="$event" :wanted="in_array($event->id, $wantedIds)" :index="$loop->index" />
                    @endforeach
                </ul>

                {{ $events->links('components.pager') }}
            @endif

            <div class="pb-12"></div>
        </section>
    </div>
</x-app-layout>
