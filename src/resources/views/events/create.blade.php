<x-app-layout title="イベントを投稿">
    <a class="back" href="{{ route('events.index') }}">‹ 一覧に戻る</a>
    <div class="head"><h1>イベントを投稿</h1></div>

    @include('events._form', ['action' => route('events.store'), 'submit' => '投稿する'])
</x-app-layout>
