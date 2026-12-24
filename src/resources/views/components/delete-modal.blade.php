{{-- 削除の確認画面。1ページに1つ置いておき、delete-button から開く --}}
<div class="modal" role="dialog" aria-modal="true" aria-labelledby="del-h" x-cloak
     x-data="{ open: false, title: '', url: '' }"
     x-show="open"
     :class="open && 'open'"
     @open-delete.window="title = $event.detail.title; url = $event.detail.url; open = true; $nextTick(() => $refs.cancel.focus())"
     @keydown.escape.window="open = false"
     @click.self="open = false">
    <div class="box">
        <h2 id="del-h">イベントを削除しますか？</h2>
        <p>「<span x-text="title"></span>」を削除します。「出たい」に保存した人の一覧からも消え、元に戻せません。</p>
        <form method="POST" :action="url" class="own">
            @csrf
            @method('DELETE')
            <button type="button" class="btn" x-ref="cancel" @click="open = false">やめる</button>
            <button type="submit" class="btn solid-danger">削除する</button>
        </form>
    </div>
</div>
