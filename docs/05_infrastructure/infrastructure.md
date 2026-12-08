# インフラ構成図

## デプロイ先
**A: AWS を使い続ける**（Week 11〜16 で作った EC2 + Docker + GitHub Actions の構成）

ブログアプリ（laravel-docker-app）と同じ EC2・RDS に、2つ目のアプリとして同居させる。
新しいサーバーを作らないので、追加の料金がかからない。

## 構成図
```mermaid
graph TB
    Client[ブラウザ / スマートフォン] -->|HTTPS 443| Domain[サブドメイン<br>dance.okan-techblog.com]
    Domain --> HostNginx

    subgraph EC2[EC2 インスタンス Ubuntu Server LTS]
        HostNginx[Nginx<br>Let's Encrypt の SSL 証明書<br>server_name でアプリを振り分け]
        subgraph Docker[Docker compose]
            BlogWeb[ブログアプリ<br>127.0.0.1:8000]
            DanceWeb[nginx コンテナ<br>127.0.0.1:8001]
            DanceApp[app コンテナ<br>Laravel 12 / PHP 8.2]
            Storage[(storage ボリューム<br>フライヤー画像)]
        end
        HostNginx -->|okan-techblog.com| BlogWeb
        HostNginx -->|dance.okan-techblog.com| DanceWeb
        DanceWeb --> DanceApp
        DanceApp --> Storage
    end

    DanceApp -->|TCP 3306 SSL| RDS[(RDS MySQL<br>DB: dance_event_board)]

    GitHub[GitHub リポジトリ] -->|push| GHA[GitHub Actions]
    GHA -->|イメージを push| DockerHub[Docker Hub]
    GHA -->|main への push で SSH デプロイ| EC2
    DockerHub -->|docker compose pull| Docker
```

## 構成の説明
| 要素 | 内容 |
|---|---|
| クライアント | PC・スマートフォンのブラウザ |
| ドメイン | Week 13 で取得した okan-techblog.com のサブドメイン（dance.okan-techblog.com）を使う予定 |
| Web サーバー | EC2 の Nginx。HTTPS（Let's Encrypt）を受け、server_name でブログと総合プロジェクトに振り分ける |
| アプリ | Docker の nginx コンテナ ＋ app コンテナ（Laravel 12 / PHP 8.2）。ブログと重ならないよう 127.0.0.1:8001 を使う |
| データベース | RDS（MySQL）。ブログと同じインスタンスに、別のデータベース（dance_event_board）とユーザーを作る |
| 画像の保存先 | Docker の storage ボリューム（ローカル）。コンテナを作り直しても消えない。S3 は発展課題 |
| イメージの置き場所 | Docker Hub |
| CI/CD | GitHub Actions。push でテスト・静的解析、main への push でイメージをビルドして EC2 にデプロイ |

## セキュリティ
- 外から入れるのは 80（HTTPS へリダイレクト）・443・22（SSH）だけ。8001 番は EC2 の中からしか接続できない
- RDS は EC2 のセキュリティグループからだけ接続でき、SSL で暗号化する
- APP_KEY や DB のパスワードは、EC2 の .env.production にだけ置き、Git には入れない

## 注意点・リスク
| リスク | 対策 |
|---|---|
| 1台の EC2 に2つのアプリを載せるので、メモリが足りなくなる可能性がある | デプロイ後に `docker stats` でメモリを確認する。足りなければスワップを追加する |
| 画像がサーバー1台のボリュームにしかない | EC2 が壊れると消える。今回は許容し、S3 への移行は発展課題とする |
| AWS の無料クレジットが切れると料金がかかる | 請求アラートを設定し、Week 24 のあとで残すか削除するかを決める |