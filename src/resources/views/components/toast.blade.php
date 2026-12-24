{{-- 画面の下に出る短いメッセージ（動きは resources/js/toast.js） --}}
<div class="toast" role="status" x-data="toast(@js(session('success')))" :class="open && 'show'" @toast.window="show($event.detail)">
    <span x-text="message"></span>
</div>
