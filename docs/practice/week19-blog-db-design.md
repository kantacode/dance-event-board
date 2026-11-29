# 練習課題2: ブログシステムのDB設計

## 想定
記事を投稿・公開でき、記事にコメントとタグを付けられるブログシステム。

## テーブル一覧
| テーブル名 | 論理名 | 説明 |
|---|---|---|
| users | ユーザー | 会員 |
| posts | 記事 | ユーザーが書いた記事 |
| comments | コメント | 記事に付いたコメント |
| tags | タグ | 記事の分類（例: Laravel、Docker） |
| post_tag | 記事とタグの中間テーブル | 1つの記事に複数のタグ、1つのタグに複数の記事 |

---

## users（ユーザー）
| カラム名 | 型 | NULL | デフォルト | 説明 |
|---|---|---|---|---|
| id | BIGINT UNSIGNED | NO | AUTO | ユーザーID（PK） |
| name | VARCHAR(50) | NO | - | ユーザー名 |
| email | VARCHAR(255) | NO | - | メールアドレス |
| password | VARCHAR(255) | NO | - | パスワード（ハッシュ） |
| created_at | TIMESTAMP | YES | NULL | 作成日時 |
| updated_at | TIMESTAMP | YES | NULL | 更新日時 |

【インデックス】
- PRIMARY KEY (id)
- UNIQUE KEY (email)

【制約】
- password: 8文字以上

---

## posts（記事）
| カラム名 | 型 | NULL | デフォルト | 説明 |
|---|---|---|---|---|
| id | BIGINT UNSIGNED | NO | AUTO | 記事ID（PK） |
| user_id | BIGINT UNSIGNED | NO | - | 書いたユーザーID（FK） |
| title | VARCHAR(200) | NO | - | タイトル |
| content | TEXT | NO | - | 本文 |
| published | BOOLEAN | NO | false | 公開状態（true: 公開 / false: 下書き） |
| published_at | TIMESTAMP | YES | NULL | 公開日時 |
| created_at | TIMESTAMP | YES | NULL | 作成日時 |
| updated_at | TIMESTAMP | YES | NULL | 更新日時 |

【インデックス】
- PRIMARY KEY (id)
- INDEX (user_id)
- INDEX (published, published_at)（公開済みの記事を新しい順に出すため）

【外部キー】
- user_id REFERENCES users(id) ON DELETE CASCADE

---

## comments（コメント）
| カラム名 | 型 | NULL | デフォルト | 説明 |
|---|---|---|---|---|
| id | BIGINT UNSIGNED | NO | AUTO | コメントID（PK） |
| post_id | BIGINT UNSIGNED | NO | - | 記事ID（FK） |
| user_id | BIGINT UNSIGNED | NO | - | コメントしたユーザーID（FK） |
| body | VARCHAR(1000) | NO | - | コメント本文 |
| created_at | TIMESTAMP | YES | NULL | 作成日時 |
| updated_at | TIMESTAMP | YES | NULL | 更新日時 |

【インデックス】
- PRIMARY KEY (id)
- INDEX (post_id)
- INDEX (user_id)

【外部キー】
- post_id REFERENCES posts(id) ON DELETE CASCADE（記事が消えたらコメントも消す）
- user_id REFERENCES users(id) ON DELETE CASCADE

---

## tags（タグ）
| カラム名 | 型 | NULL | デフォルト | 説明 |
|---|---|---|---|---|
| id | BIGINT UNSIGNED | NO | AUTO | タグID（PK） |
| name | VARCHAR(50) | NO | - | タグ名 |
| created_at | TIMESTAMP | YES | NULL | 作成日時 |
| updated_at | TIMESTAMP | YES | NULL | 更新日時 |

【インデックス】
- PRIMARY KEY (id)
- UNIQUE KEY (name)（同じ名前のタグを2つ作らない）

---

## post_tag（記事とタグの中間テーブル）
| カラム名 | 型 | NULL | デフォルト | 説明 |
|---|---|---|---|---|
| id | BIGINT UNSIGNED | NO | AUTO | ID（PK） |
| post_id | BIGINT UNSIGNED | NO | - | 記事ID（FK） |
| tag_id | BIGINT UNSIGNED | NO | - | タグID（FK） |
| created_at | TIMESTAMP | YES | NULL | 作成日時 |
| updated_at | TIMESTAMP | YES | NULL | 更新日時 |

【インデックス】
- PRIMARY KEY (id)
- UNIQUE KEY (post_id, tag_id)（同じ記事に同じタグを2回付けない）
- INDEX (tag_id)（タグから記事を探すため）

【外部キー】
- post_id REFERENCES posts(id) ON DELETE CASCADE
- tag_id REFERENCES tags(id) ON DELETE CASCADE

【補足】
- タグを posts に「Laravel,Docker」のようにカンマ区切りで入れると、タグでの検索や件数の集計がしにくい。そのため中間テーブルに分けた（第1正規形）。

---

## ER図
```mermaid
erDiagram
    users ||--o{ posts : "書く"
    users ||--o{ comments : "コメントする"
    posts ||--o{ comments : "コメントされる"
    posts ||--o{ post_tag : ""
    tags ||--o{ post_tag : ""

    users {
        bigint id PK
        varchar name
        varchar email UK
        varchar password
    }
    posts {
        bigint id PK
        bigint user_id FK
        varchar title
        text content
        boolean published
        timestamp published_at
    }
    comments {
        bigint id PK
        bigint post_id FK
        bigint user_id FK
        varchar body
    }
    tags {
        bigint id PK
        varchar name UK
    }
    post_tag {
        bigint id PK
        bigint post_id FK
        bigint tag_id FK
    }
```

## リレーション
| 関係 | 種類 | Eloquent |
|---|---|---|
| users → posts | 1対多 | User::posts() hasMany / Post::user() belongsTo |
| users → comments | 1対多 | User::comments() hasMany / Comment::user() belongsTo |
| posts → comments | 1対多 | Post::comments() hasMany / Comment::post() belongsTo |
| posts ⇔ tags | 多対多（post_tag） | Post::tags() belongsToMany / Tag::posts() belongsToMany |

## マイグレーションの作成順
1. users
2. tags
3. posts（users を参照）
4. comments（posts・users を参照）
5. post_tag（posts・tags を参照）
