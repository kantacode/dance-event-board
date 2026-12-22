{{-- 「投稿しました」などのメッセージ（5秒で消える。× でも閉じられる） --}}
@if (session('success'))
    <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)" x-transition
         class="flex items-start justify-between gap-4 bg-green-100 text-green-800 px-4 py-3 rounded mb-4">
        <p>{{ session('success') }}</p>
        <button type="button" @click="show = false" class="text-green-700 hover:text-green-900" aria-label="閉じる">×</button>
    </div>
@endif
