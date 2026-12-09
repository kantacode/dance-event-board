# 設計概要（確定版）

Week 18〜20 の初版を Week 21 で見直して確定させた、総合プロジェクトの設計書一式です。

## アプリの概要
- **名前**: dance-event-board
- **ひとことで**: 出演者を募集しているダンスイベントを投稿・絞り込みでき、気になる募集を「出たい」で保存できる掲示板
- **目的**: ダンサーが、知り合いからの誘いや Instagram に頼らず、自分で出演の機会を探せるようにする

## 設計書の一覧
| No | 設計書 | ファイル | 内容 |
|---|---|---|---|
| 0 | 要件定義書 | [requirements.md](requirements.md) | 背景・ペルソナ・MVP・ユーザーストーリー・機能要件・非機能要件 |
| 1 | 画面設計 | [01_screen-design/figma.md](01_screen-design/figma.md) | Figma のワイヤーフレーム、画面一覧、画面遷移図 |
| 2 | DB設計 | [02_database-design/](02_database-design/) | [テーブル定義書](02_database-design/table-definitions.md)、[ER図](02_database-design/er-diagram.md)、[マイグレーション計画](02_database-design/migration-plan.md) |
| 3 | ルーティング設計 | [03_routing-design/routing.md](03_routing-design/routing.md) | 画面と URL・HTTP メソッドの一覧、Ajax の JSON |
| 4 | スプリント計画 | [sprint-plan.md](sprint-plan.md) | 3スプリントの計画・工数・完了の定義（確定版）。工数の初版は [04_estimation/](04_estimation/)、見積書は [estimate.md](estimate.md) |
| 5 | インフラ構成図 | [05_infrastructure/infrastructure.md](05_infrastructure/infrastructure.md) | デプロイ先 A（AWS）の構成図 |
| 6 | 技術選定資料 | [tech-stack.md](tech-stack.md) | 使用技術一覧、デプロイ先 A の選定理由 |

## 必須の機能と設計の対応
| 必須の機能 | 機能要件 | 画面 | テーブル | ルート |
|---|---|---|---|---|
| ログイン・ログアウト（Breeze） | F1 | ⑥ログイン | users | Breeze のルート |
| 主要なデータの CRUD | F2〜F5 | ①一覧・②詳細・③投稿・④編集 | events | events.index / show / create / store / edit / update / destroy |
| 自分のデータだけ編集・削除（Policy） | F6 | ②詳細（自分のイベントだけ編集・削除ボタン） | events.user_id | events.edit / update / destroy に EventPolicy |
| 検索・絞り込み | F7 | ①一覧の絞り込み | events.genre_id / prefecture / is_beginner_ok | events.index のパラメータ |
| 画像アップロード | F8 | ③投稿・④編集 | events.flyer_path | events.store / update |
| Ajax の操作 | F9 | ①一覧・②詳細の「出たい」ボタン | event_wants | events.want（JSON を返す） |
| （MVP）マイページ | F10 | ⑤マイページ | event_wants | mypage |

## 技術構成
| 項目 | 内容 |
|---|---|
| 言語・フレームワーク | PHP 8.2 / Laravel 12 |
| 画面 | Blade（routes/web.php のルート）、Tailwind CSS、Alpine.js |
| 認証 | Laravel Breeze |
| データベース | MySQL 8.0（本番は RDS） |
| 画像の保存先 | ローカル（storage/app/public）。S3 は発展課題 |
| 開発環境 | Docker |
| デプロイ先 | **A: AWS**（ブログアプリと同じ EC2・RDS に同居。GitHub Actions でデプロイ） |

## 設計で決めたこと
- ジャンルは別テーブル（genres）に分け、表記ゆれを防ぐ（正規化）
- 「出たい」は中間テーブル（event_wants）で持ち、同じイベントに二重に押せないよう UNIQUE を付ける
- 一覧に出すのは締切が今日以降のイベントだけ
- アプリ内でのエントリー申込は作らず、申込方法・連絡先を載せる（スコープ外）
- 見積もりが使える時間（60時間）を超えたため、環境構築を Week 21 に前倒しする
- マイページの「出たい一覧」（F10）はログイン後の移動先なので Must にし、「投稿一覧」（F11）は Should にする

## Week 21 で見直したこと
- 要件定義書にペルソナ（2名）・MVP・ストーリーごとの優先度と受け入れ基準・Could/Won't を追加した
- 要件定義書の F7（絞り込み）に「初心者OK」を追加した（DB設計・ルーティング設計と合わせた）
- Figma の一覧画面の「検索」は、キーワード検索（F13）として Could にした
- マイページ（出たい一覧）を Must に上げ、スプリント計画を [sprint-plan.md](sprint-plan.md) に確定させた
- 技術選定資料（[tech-stack.md](tech-stack.md)）を追加した
