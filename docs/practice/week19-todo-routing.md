# 練習課題3: ToDoアプリのルーティング設計

## 想定
ログインしたユーザーが自分のタスクを登録・管理する ToDo アプリ。
Blade の Web アプリ（Breeze のログイン、routes/web.php のルート）として作る。

- タスクは自分のものだけが見える・操作できる
- 未完了 / 完了で絞り込める
- 完了チェックは、ページを再読み込みせずに切り替えられる（Ajax）

## ルート一覧
| 画面・操作 | メソッド | URL | ルート名 | コントローラー@アクション | ログイン | 権限（Policy） |
|---|---|---|---|---|---|---|
| トップ | GET | / | - | （/tasks にリダイレクト） | 必要 | - |
| タスク一覧（絞り込み） | GET | /tasks?status=todo\|done | tasks.index | TaskController@index | 必要 | 自分のタスクだけ表示 |
| タスク作成フォーム | GET | /tasks/create | tasks.create | TaskController@create | 必要 | - |
| タスクの保存 | POST | /tasks | tasks.store | TaskController@store | 必要 | - |
| タスク詳細 | GET | /tasks/{task} | tasks.show | TaskController@show | 必要 | 自分のタスクだけ |
| タスク編集フォーム | GET | /tasks/{task}/edit | tasks.edit | TaskController@edit | 必要 | 自分のタスクだけ |
| タスクの更新 | PUT | /tasks/{task} | tasks.update | TaskController@update | 必要 | 自分のタスクだけ |
| タスクの削除 | DELETE | /tasks/{task} | tasks.destroy | TaskController@destroy | 必要 | 自分のタスクだけ |
| 完了の切り替え（Ajax） | PATCH | /tasks/{task}/toggle | tasks.toggle | TaskController@toggle | 必要 | 自分のタスクだけ |

※ ログイン・ログアウト・会員登録の画面は Breeze が作るルートを使う
※ 一覧（index）は、ログインしているユーザーのタスクだけを取得する（`auth()->user()->tasks()`）

## 絞り込みのパラメータ（tasks.index）
| パラメータ | 値 | 内容 |
|---|---|---|
| status | todo | 未完了のタスクだけ |
| status | done | 完了したタスクだけ |
| （なし） | - | すべてのタスク。期限が近い順 |

## 完了の切り替え（Ajax）
画面を返さず、JSON を返す。

**リクエスト**: `PATCH /tasks/{task}/toggle`（CSRF トークンをヘッダーに付ける）

**レスポンス（200 OK）**
```json
{
  "id": 5,
  "is_done": true
}
```

**エラー時**
| 状況 | ステータス |
|---|---|
| ログインしていない | 401 Unauthorized |
| 他人のタスク | 403 Forbidden |
| タスクが存在しない | 404 Not Found |

## routes/web.php のイメージ
```php
Route::middleware('auth')->group(function () {
    Route::get('/', fn () => redirect()->route('tasks.index'));
    Route::resource('tasks', TaskController::class);
    Route::patch('/tasks/{task}/toggle', [TaskController::class, 'toggle'])->name('tasks.toggle');
});

require __DIR__.'/auth.php';
```

## 設計の確認
| 確認すること | 結果 |
|---|---|
| 他人のタスクを見る・編集・削除できるルートがないか | show・edit・update・destroy・toggle に TaskPolicy を付ける。index は自分のタスクだけ取得する |
| Ajax で呼ぶルートがあるか | tasks.toggle（JSON を返す） |
| 状態を変えるだけの操作に GET を使っていないか | 完了の切り替えは PATCH にした（GET だとリンクを開いただけで状態が変わってしまうため） |
