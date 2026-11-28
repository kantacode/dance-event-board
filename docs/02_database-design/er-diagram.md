# ER図

```mermaid
erDiagram
    users ||--o{ events : "投稿する"
    genres ||--o{ events : "分類する"
    users ||--o{ event_wants : "出たいを押す"
    events ||--o{ event_wants : "出たいを押される"

    users {
        bigint id PK
        varchar name
        varchar email UK
        varchar password
    }
    genres {
        bigint id PK
        varchar name UK
    }
    events {
        bigint id PK
        bigint user_id FK
        bigint genre_id FK
        varchar title
        text description
        datetime held_at
        varchar venue
        varchar prefecture
        date entry_deadline
        int entry_fee
        varchar contact
        boolean is_beginner_ok
        varchar flyer_path
    }
    event_wants {
        bigint id PK
        bigint user_id FK
        bigint event_id FK
    }
```

## リレーション
| 関係 | 種類 | 説明 |
|---|---|---|
| users → events | 1対多 | 1人のユーザーは複数のイベントを投稿できる |
| genres → events | 1対多 | 1つのジャンルに複数のイベントがある。イベントのジャンルは1つ |
| users ⇔ events（event_wants） | 多対多 | 1人が複数のイベントに「出たい」を押せる。1つのイベントに複数人が押せる |

## Eloquent のリレーション（実装の予定）
| モデル | メソッド | 種類 |
|---|---|---|
| User | events() | hasMany(Event) |
| User | wantedEvents() | belongsToMany(Event, 'event_wants') |
| Genre | events() | hasMany(Event) |
| Event | user() | belongsTo(User) |
| Event | genre() | belongsTo(Genre) |
| Event | wantedUsers() | belongsToMany(User, 'event_wants') |
