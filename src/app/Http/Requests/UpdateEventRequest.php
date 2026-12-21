<?php

namespace App\Http\Requests;

/**
 * 更新のバリデーション
 * ルール・項目名・エラーメッセージは投稿（StoreEventRequest）と同じなので、そのまま引き継ぐ
 * 「自分のイベントか」はコントローラーで Policy を使って確認する
 */
class UpdateEventRequest extends StoreEventRequest
{
}
