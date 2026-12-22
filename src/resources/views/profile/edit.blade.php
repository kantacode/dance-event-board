<x-app-layout title="プロフィール">
    <a class="back" href="{{ route('mypage') }}">‹ マイページに戻る</a>
    <div class="head"><h1>プロフィール</h1></div>

    <div class="panels">
        <div class="panel">@include('profile.partials.update-profile-information-form')</div>
        <div class="panel">@include('profile.partials.update-password-form')</div>
        <div class="panel">@include('profile.partials.delete-user-form')</div>
    </div>
</x-app-layout>
