<?php

// 会員登録・ログイン・プロフィールで使うエラーメッセージ
// （イベントの投稿・編集のメッセージは StoreEventRequest に書いている）
return [
    'required' => ':attributeを入力してください。',
    'string' => ':attributeは文字で入力してください。',
    'email' => ':attributeの形式が正しくありません。',
    'lowercase' => ':attributeは小文字で入力してください。',
    'unique' => 'この:attributeはすでに使われています。',
    'confirmed' => ':attributeが確認用と一致しません。',
    'current_password' => 'パスワードが違います。',
    'max' => [
        'string' => ':attributeは:max文字以内で入力してください。',
    ],
    'min' => [
        'string' => ':attributeは:min文字以上で入力してください。',
    ],

    'attributes' => [
        'name' => '名前',
        'email' => 'メールアドレス',
        'password' => 'パスワード',
        'current_password' => '今のパスワード',
    ],
];
