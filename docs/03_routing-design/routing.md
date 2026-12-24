# ルーティング設計

## ルート一覧
| 画面・操作 | メソッド | URL | ルート名 | コントローラー@アクション | ログイン | 権限（Policy） |
|---|---|---|---|---|---|---|
| トップ | GET | / | - | （/events にリダイレクト） | 不要 | - |
| イベント一覧（絞り込み） | GET | /events?genre=...&prefecture=...&beginner=1 | events.index | EventController@index | 不要 | - |
| イベント詳細 | GET | /events/{event} | events.show | EventController@show | 不要 | - |
| イベント投稿フォーム | GET | /events/create | events.create | EventController@create | 必要 | - |
| イベントの保存 | POST | /events | events.store | EventController@store | 必要 | - |
| イベント編集フォーム | GET | /events/{event}/edit | events.edit | EventController@edit | 必要 | 自分のイベントだけ |
| イベントの更新 | PUT | /events/{event} | events.update | EventController@update | 必要 | 自分のイベントだけ |
| イベントの削除 | DELETE | /events/{event} | events.destroy | EventController@destroy | 必要 | 自分のイベントだけ |
| 「出たい」の切り替え（Ajax） | POST | /events/{event}/want | events.want | EventWantController@toggle | 必要 | - |
| マイページ | GET | /mypage | mypage | MyPageController@index | 必要 | - |

※ ログイン・ログアウト・会員登録・パスワードリセット・プロフィール編集の画面は、Breeze が作るルートを使う
※ Breeze のログイン後の移動先（/dashboard）は、/mypage に変更する

## 絞り込みのパラメータ（events.index）
| パラメータ | 例 | 内容 |
|---|---|---|
| genre | genre=1 | ジャンルID で絞り込む |
| prefecture | prefecture[]=東京都&prefecture[]=神奈川県 | 都道府県で絞り込む。複数選べる（Week 24 で変更。1つだけの prefecture=東京都 も使える） |
| beginner | beginner=1 | 初心者OK のイベントだけにする |
| keyword | keyword=バトル | イベント名か説明に、その言葉を含むものだけにする（Week 23 で追加） |

- パラメータは組み合わせられる（例: `/events?genre=1&prefecture=東京都`）
- どの条件でも、締切が今日以降のイベントだけを、締切が近い順に表示する
- 1ページ10件（ページネーション）

## 「出たい」の切り替え（Ajax）
画面を返さず、JSON を返す。

**リクエスト**: `POST /events/{event}/want`（CSRF トークンをヘッダーに付ける）

**レスポンス（200 OK）**
```json
{
  "wanted": true,
  "count": 12
}
```
| キー | 内容 |
|---|---|
| wanted | 押したあと「出たい」の状態か（true: 保存した / false: 解除した） |
| count | そのイベントの「出たい」の数 |

**エラー時**
| 状況 | ステータス |
|---|---|
| ログインしていない | 401 Unauthorized |
| イベントが存在しない | 404 Not Found |

## routes/web.php のイメージ
```php
Route::get('/', fn () => redirect()->route('events.index'));

// ログインが必要なルートを先に登録する（下の「ルートの順番」を参照）
Route::middleware('auth')->group(function () {
    Route::resource('events', EventController::class)->except(['index', 'show']);
    Route::post('/events/{event}/want', [EventWantController::class, 'toggle'])->name('events.want');
    Route::get('/mypage', [MyPageController::class, 'index'])->name('mypage');
});

// ログインしなくても見られるルート（一覧・詳細）は後に登録する
Route::resource('events', EventController::class)->only(['index', 'show']);

require __DIR__.'/auth.php';
```

### ルートの順番（Week 22 で修正）
最初の設計では、一覧・詳細（`index`・`show`）を先に登録していた。この順番だと、`GET /events/create` が先に登録された `GET /events/{event}`（詳細）に一致し、`create` をイベントの ID として探して **404** になる。Laravel のルートは上から順に照合されるため、`/events/create` を含むログイン必須のグループを先に、`/events/{event}` を含む一覧・詳細を後に登録する。

## 設計の確認
| 確認すること | 結果 |
|---|---|
| MVP の機能要件（F1〜F10）と Should（F11）がすべてどれかのルートで実現できるか | F1: Breeze / F2: events.index / F3: events.show / F4: events.create・store / F5: events.edit・update・destroy / F6: Policy / F7: events.index のパラメータ / F8: events.store・update / F9: events.want / F10・F11: mypage / F13（Could）: events.index に keyword パラメータを足す |
| 他人のイベントを編集・削除できるルートがないか | edit・update・destroy に EventPolicy を付ける |
| Ajax で呼ぶルートが1つ以上あるか | events.want（JSON を返す） |