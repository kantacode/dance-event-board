# DanceEvents（dance-event-board）

出演者を募集しているダンスイベント（バトル・ショーケース・発表会など）を投稿・検索できる掲示板です。
知り合いからの誘いや Instagram に頼らず、ダンサーが自分で出演の機会を探せるようにします。

- **公開 URL**: https://dance.okan-techblog.com
- **設計書**: [docs/00_overview.md](docs/00_overview.md)

![イベント一覧](docs/screenshots/index.png)

## 主な機能

| 機能 | 内容 |
|---|---|
| 会員登録・ログイン・ログアウト | Laravel Breeze。ログインしなくても一覧と詳細は見られる |
| イベントの投稿・一覧・詳細・編集・削除 | 一覧には募集中のイベントだけを、締切が近い順に10件ずつ表示する |
| 権限管理（Policy） | 編集・削除できるのは投稿した本人だけ。URL を直接開いても 403 になる |
| 絞り込み・検索 | ジャンル、エリア（都道府県。複数選べる）、初心者OK、キーワード。組み合わせられる |
| フライヤー画像のアップロード | jpg・png、5MB まで。画像がないイベントには、ジャンルの色のフライヤーを自動で表示する |
| 「出たい」ボタン（Ajax） | ページを再読み込みせずに保存・解除でき、人数もその場で変わる |
| マイページ | 「出たい」で保存したイベントと、自分が投稿したイベントを見られる |
| 締切間近の表示 | 締切まで3日以内のイベントに印を付ける |

## スクリーンショット

| 詳細 | 投稿 |
|---|---|
| ![イベント詳細](docs/screenshots/show.png) | ![イベント投稿](docs/screenshots/create.png) |

| マイページ | スマートフォン |
|---|---|
| ![マイページ](docs/screenshots/mypage.png) | <img src="docs/screenshots/mobile.png" alt="スマートフォンの一覧" width="260"> |

## 技術スタック

| 分類 | 使ったもの |
|---|---|
| バックエンド | PHP 8.2 / Laravel 12 / MySQL |
| フロントエンド | Blade / Tailwind CSS / Alpine.js / Vite |
| 開発環境 | Docker（nginx・PHP-FPM・MySQL 8.0・phpMyAdmin・Mailpit） |
| 本番環境 | AWS（EC2 + Docker、RDS）/ Nginx / Let's Encrypt |
| CI/CD | GitHub Actions / Docker Hub |
| テスト | PHPUnit / Laravel Pint |

選んだ理由は [技術選定資料](docs/tech-stack.md) にまとめています。

## セットアップ方法

Docker Desktop と Node.js 22 が必要です。

```bash
# 1. クローンと設定ファイルの用意
git clone https://github.com/kantacode/dance-event-board.git
cd dance-event-board
cp .env.example .env            # Docker 用（ポート番号）
cp src/.env.example src/.env    # Laravel 用（DB の接続先は設定済み）

# 2. 起動とライブラリのインストール
docker compose up -d --build
docker compose exec app composer install
docker compose exec app php artisan key:generate

# 3. テーブルとジャンルの作成、画像を表示するためのリンク
docker compose exec app php artisan migrate --seed
docker compose exec app php artisan storage:link

# 4. テスト用のユーザー3人とイベント20件（任意）
docker compose exec app php artisan db:seed --class=EventSeeder

# 5. CSS・JavaScript（自分の PC で実行）
cd src
npm install
npm run dev
```

http://localhost を開くと表示されます（`.env` の `APP_PORT` を変えた場合は、そのポート番号を付ける）。
4 を実行した場合は、`test-a@example.com` / `password` でログインできます。

## テスト

```bash
docker compose exec app php artisan test
```

メモリ上の SQLite を使うので、開発用のデータは消えません。CRUD、他人のイベントを編集できないこと、絞り込み、「出たい」、入力チェック、XSS 対策、N+1 が起きていないことなどを確認しています。

## 工夫した点

- **他人のイベントを操作できないようにした**: 画面のボタンを隠すだけでなく、編集・更新・削除のすべてで EventPolicy を確認しています。
- **一覧の SQL を増やさない**: `with()` と `withCount()` でまとめて取得し、件数が増えても SQL の数が変わらないことをテストで確認しています。
- **画像がなくても見やすい一覧**: フライヤーがないイベントには、ジャンル・日付・エリアを入れた SVG を JavaScript で描いています（`src/resources/js/flyer.js`）。
- **スマートフォンで使いやすく**: 主な利用者はスマートフォンで情報を探すダンサーなので、スマホ幅から画面を作りました。端末のダークモードにも対応しています。

## デプロイ

`main` にマージすると、GitHub Actions がテスト、イメージの作成、EC2 への反映を自動で行います。
EC2 の初期設定は [デプロイ手順](docs/05_infrastructure/deploy.md)、構成は [インフラ構成図](docs/05_infrastructure/infrastructure.md) を見てください。

## 今後の拡張予定

- フライヤー画像の S3 保存
- SNS への共有ボタン
- 開催済みイベントの一覧
- パスワード再設定メールの送信（今はログに出すだけ）

## 学習記録

techmeets の AI 駆動開発カリキュラム（6ヶ月）の総合プロジェクトとして、要件定義・設計・実装・テスト・デプロイまでを1人で行いました。
計画と実績は [スプリント計画](docs/sprint-plan.md) に残しています。

作成者: [@kantacode](https://github.com/kantacode)
