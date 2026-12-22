<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">イベントを投稿する</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white shadow rounded-lg p-6">
                {{-- 画像を送るフォームには enctype="multipart/form-data" が必要 --}}
                <form method="POST" action="{{ route('events.store') }}" enctype="multipart/form-data" class="space-y-5">
                    @csrf

                    @include('events._form')

                    <div class="flex items-center justify-between pt-2">
                        <a href="{{ route('events.index') }}" class="text-sm text-gray-600 hover:underline">一覧に戻る</a>
                        <x-primary-button>投稿する</x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
