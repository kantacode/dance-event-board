{{-- 削除ボタン。押すと、確認の画面（delete-modal）を開く --}}
@props(['event'])

<button type="button" x-data
        @click="$dispatch('open-delete', @js(['title' => $event->title, 'url' => route('events.destroy', $event)]))"
        {{ $attributes }}>{{ $slot }}</button>
