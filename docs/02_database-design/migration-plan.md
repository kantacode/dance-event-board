# マイグレーション計画

## 作成順
外部キーで参照される側のテーブルを先に作る。

| 順番 | マイグレーション | 内容 | 依存するテーブル |
|---|---|---|---|
| 1 | create_users_table | users（Breeze インストール時に作られる） | なし |
| 2 | create_genres_table | genres | なし |
| 3 | create_events_table | events | users, genres |
| 4 | create_event_wants_table | event_wants | users, events |

※ Laravel 標準の cache・jobs・sessions などのテーブルは、そのまま使う。

## Seeder（初期データ・テストデータ）
| Seeder | 内容 | 本番でも実行するか |
|---|---|---|
| GenreSeeder | ジャンル9件（HIPHOP / JAZZ / LOCK / POP / HOUSE / BREAKING / WAACK / K-POP / その他） | する |
| UserSeeder | テスト用ユーザー3人 | しない（開発環境のみ） |
| EventSeeder | テスト用イベント20件（Factory で作成。締切が過去のものも混ぜる） | しない（開発環境のみ） |

## 実装の注意
- events の user_id・genre_id、event_wants の user_id・event_id は `foreignId()->constrained()` で外部キーを付ける
- events.genre_id は `->restrictOnDelete()`、それ以外の外部キーは `->cascadeOnDelete()`
- event_wants には `unique(['user_id', 'event_id'])` を付ける
- 画像は storage/app/public に保存するため、`php artisan storage:link` を実行する