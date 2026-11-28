# テーブル定義書

## テーブル一覧
| テーブル名 | 論理名 | 説明 |
|---|---|---|
| users | ユーザー | 会員。Breeze が作るテーブルをそのまま使う |
| genres | ジャンル | ダンスのジャンル（マスタ） |
| events | イベント | 出演者募集のイベント |
| event_wants | 出たい | 誰がどのイベントに「出たい」を押したか（中間テーブル） |

---

## users（ユーザー）
| カラム名 | 型 | NULL | デフォルト | 説明 |
|---|---|---|---|---|
| id | BIGINT UNSIGNED | NO | AUTO | ユーザーID（PK） |
| name | VARCHAR(255) | NO | - | ユーザー名（ダンサー名） |
| email | VARCHAR(255) | NO | - | メールアドレス |
| email_verified_at | TIMESTAMP | YES | NULL | メール確認日時 |
| password | VARCHAR(255) | NO | - | パスワード（ハッシュ） |
| remember_token | VARCHAR(100) | YES | NULL | ログイン状態の保持用 |
| created_at | TIMESTAMP | YES | NULL | 作成日時 |
| updated_at | TIMESTAMP | YES | NULL | 更新日時 |

【インデックス】
- PRIMARY KEY (id)
- UNIQUE KEY (email)

【制約】
- password: 8文字以上（Breeze のバリデーション）

---

## genres（ジャンル）
| カラム名 | 型 | NULL | デフォルト | 説明 |
|---|---|---|---|---|
| id | BIGINT UNSIGNED | NO | AUTO | ジャンルID（PK） |
| name | VARCHAR(50) | NO | - | ジャンル名 |
| created_at | TIMESTAMP | YES | NULL | 作成日時 |
| updated_at | TIMESTAMP | YES | NULL | 更新日時 |

【インデックス】
- PRIMARY KEY (id)
- UNIQUE KEY (name)

【初期データ（Seeder で登録）】
HIPHOP / JAZZ / LOCK / POP / HOUSE / BREAKING / WAACK / K-POP / その他

【補足】
- ジャンルを events に文字で直接書くと、「HIPHOP」「ヒップホップ」のように表記がバラバラになり絞り込みができないため、別テーブルに分けた（正規化）。
- ユーザーはジャンルを追加できない。選択肢から選ぶだけ。

---

## events（イベント）
| カラム名 | 型 | NULL | デフォルト | 説明 |
|---|---|---|---|---|
| id | BIGINT UNSIGNED | NO | AUTO | イベントID（PK） |
| user_id | BIGINT UNSIGNED | NO | - | 投稿したユーザーID（FK） |
| genre_id | BIGINT UNSIGNED | NO | - | ジャンルID（FK） |
| title | VARCHAR(100) | NO | - | イベント名 |
| description | TEXT | NO | - | 説明（イベントの内容、出演条件など） |
| held_at | DATETIME | NO | - | 開催日時 |
| venue | VARCHAR(100) | NO | - | 会場名 |
| prefecture | VARCHAR(10) | NO | - | エリア（都道府県） |
| entry_deadline | DATE | NO | - | エントリー締切日 |
| entry_fee | INT UNSIGNED | NO | 0 | エントリー費（円）。0 は無料 |
| contact | VARCHAR(255) | NO | - | 申込方法・連絡先（Instagram の ID、申込フォームの URL など） |
| is_beginner_ok | BOOLEAN | NO | false | 初心者OKかどうか |
| flyer_path | VARCHAR(255) | YES | NULL | フライヤー画像の保存パス |
| created_at | TIMESTAMP | YES | NULL | 作成日時 |
| updated_at | TIMESTAMP | YES | NULL | 更新日時 |

【インデックス】
- PRIMARY KEY (id)
- INDEX (user_id)
- INDEX (genre_id)
- INDEX (prefecture)
- INDEX (entry_deadline)

【外部キー】
- user_id REFERENCES users(id) ON DELETE CASCADE（退会したらそのユーザーのイベントも消す）
- genre_id REFERENCES genres(id) ON DELETE RESTRICT（使われているジャンルは消せない）

【制約・ルール】
- entry_deadline は held_at の日付以前にする（バリデーションで確認）
- 一覧に出すのは、entry_deadline が今日以降のイベント（募集中のもの）だけ
- flyer_path: jpg・png、5MB 以内（非機能要件より）。画像なしでも投稿できる
- is_beginner_ok: 一覧で「初心者OKのみ」の絞り込みに使う。true / false の2種類しかないため、インデックスは付けない

---

## event_wants（出たい）
| カラム名 | 型 | NULL | デフォルト | 説明 |
|---|---|---|---|---|
| id | BIGINT UNSIGNED | NO | AUTO | ID（PK） |
| user_id | BIGINT UNSIGNED | NO | - | 「出たい」を押したユーザーID（FK） |
| event_id | BIGINT UNSIGNED | NO | - | イベントID（FK） |
| created_at | TIMESTAMP | YES | NULL | 作成日時（押した日時） |
| updated_at | TIMESTAMP | YES | NULL | 更新日時 |

【インデックス】
- PRIMARY KEY (id)
- UNIQUE KEY (user_id, event_id)（同じイベントに2回「出たい」を押せない）
- INDEX (event_id)

【外部キー】
- user_id REFERENCES users(id) ON DELETE CASCADE
- event_id REFERENCES events(id) ON DELETE CASCADE（イベントが消えたら「出たい」も消す）