<x-app-layout title="イベントを編集">
    <a class="back" href="{{ route('events.show', $event) }}">‹ 詳細に戻る</a>
    <div class="head"><h1>イベントを編集</h1></div>

    @include('events._form', ['action' => route('events.update', $event), 'submit' => '更新する'])
</x-app-layout>
