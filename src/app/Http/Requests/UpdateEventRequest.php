<?php

namespace App\Http\Requests;

/**
 * 更新のバリデーション
 * 項目名・エラーメッセージは投稿（StoreEventRequest）と同じものを引き継ぐ
 * 「自分のイベントか」はコントローラーで Policy を使って確認する
 */
class UpdateEventRequest extends StoreEventRequest
{
    /**
     * 締切や開催日が過ぎたあとでも、会場や説明を直せるように、
     * 日付の「今日以降」のルールだけ外す（「締切は開催日時より前」は残す）
     */
    public function rules(): array
    {
        return array_merge(parent::rules(), [
            'held_at' => ['required', 'date'],
            'entry_deadline' => ['required', 'date', 'before_or_equal:held_at'],
        ]);
    }
}
