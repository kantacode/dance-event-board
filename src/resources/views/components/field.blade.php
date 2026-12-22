{{-- 入力欄1つ分（項目名・入力欄・説明・エラーメッセージ） --}}
@props(['name', 'label', 'required' => false, 'hint' => null])

<div {{ $attributes->class(['field', 'err' => $errors->has($name)]) }}>
    <label for="{{ $name }}">{{ $label }}@if ($required)<span class="req">*</span>@endif</label>
    {{ $slot }}
    @if ($hint)
        <p class="hint">{{ $hint }}</p>
    @endif
    @error($name)
        <p class="msg" role="alert">{{ $message }}</p>
    @enderror
</div>
