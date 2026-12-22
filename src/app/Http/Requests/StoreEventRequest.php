<?php

namespace App\Http\Requests;

use App\Models\Event;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreEventRequest extends FormRequest
{
    /**
     * ログインしているかどうかはルートの auth ミドルウェアで確認するので true にする
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * エントリー費が空欄なら 0（無料）として扱う
     */
    protected function prepareForValidation(): void
    {
        if (! $this->filled('entry_fee')) {
            $this->merge(['entry_fee' => 0]);
        }
    }

    public function rules(): array
    {
        return [
            'genre_id' => ['required', 'exists:genres,id'],
            'title' => ['required', 'string', 'max:100'],
            'description' => ['required', 'string', 'max:2000'],
            'held_at' => ['required', 'date', 'after_or_equal:today'],
            'venue' => ['required', 'string', 'max:100'],
            'prefecture' => ['required', Rule::in(Event::PREFECTURES)],
            // 締切は今日以降、かつ開催日時より前（設計書の「entry_deadline は held_at の日付以前」）
            'entry_deadline' => ['required', 'date', 'after_or_equal:today', 'before_or_equal:held_at'],
            'entry_fee' => ['required', 'integer', 'min:0', 'max:100000'],
            'contact' => ['required', 'string', 'max:255'],
            'is_beginner_ok' => ['nullable', 'boolean'],
            // jpg・png、5MB 以内（設計書の非機能要件）
            'flyer' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:5120'],
        ];
    }

    /**
     * エラーメッセージに出す項目名
     */
    public function attributes(): array
    {
        return [
            'genre_id' => 'ジャンル',
            'title' => 'イベント名',
            'description' => '説明',
            'held_at' => '開催日時',
            'venue' => '会場名',
            'prefecture' => 'エリア',
            'entry_deadline' => 'エントリー締切日',
            'entry_fee' => 'エントリー費',
            'contact' => '申込方法・連絡先',
            'is_beginner_ok' => '初心者OK',
            'flyer' => 'フライヤー画像',
        ];
    }

    /**
     * エラーメッセージ（日本語）
     */
    public function messages(): array
    {
        return [
            'required' => ':attributeを入力してください。',
            'genre_id.required' => 'ジャンルを選んでください。',
            'prefecture.required' => 'エリアを選んでください。',
            'max' => ':attributeは:max文字以内で入力してください。',
            'entry_fee.max' => 'エントリー費は:max円以内で入力してください。',
            'flyer.max' => 'フライヤー画像は5MB以内にしてください。',
            'min' => ':attributeは:min以上にしてください。',
            'integer' => ':attributeは数字で入力してください。',
            'date' => ':attributeを正しい日付で入力してください。',
            'after_or_equal' => ':attributeは今日以降の日付にしてください。',
            'entry_deadline.before_or_equal' => 'エントリー締切日は、開催日時より前の日付にしてください。',
            'image' => ':attributeは画像ファイルを選んでください。',
            'mimes' => ':attributeは jpg または png にしてください。',
            'exists' => '選んだ:attributeが見つかりません。',
            'in' => '選んだ:attributeが正しくありません。',
        ];
    }
}
