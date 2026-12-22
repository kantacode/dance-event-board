# デプロイ手順（AWS）

ブログアプリと同じ EC2・RDS に、2つ目のアプリとして置く。**1〜6 は最初の1回だけ**行う。そのあとは `main` にマージすれば自動で反映される。

> 順番に注意: 1〜6 を終えてから `main` にマージする。先にマージすると、EC2 にフォルダや `.env.production` がないため、デプロイのジョブが失敗する（失敗しても、準備のあとに Actions の画面から再実行すればよい）。

## 1. DNS（Route 53）
`okan-techblog.com` のホストゾーンに、レコードを1つ追加する。

| 名前 | タイプ | 値 |
|---|---|---|
| dance | A | EC2 の Elastic IP |

## 2. RDS にデータベースとユーザーを作る
EC2 に SSH で入って実行する。

```bash
sudo apt update && sudo apt install -y mysql-client
mysql -h RDSのエンドポイント -u admin -p
```

```sql
CREATE DATABASE dance_event_board CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'dance'@'%' IDENTIFIED BY 'ここに新しいパスワード';
GRANT ALL PRIVILEGES ON dance_event_board.* TO 'dance'@'%';
```

`dance` ユーザーは `dance_event_board` だけを操作できる。ブログのデータベースには触れない。

## 3. EC2 にフォルダを用意する
```bash
cd ~
git clone https://github.com/kantacode/dance-event-board.git
cd dance-event-board
mkdir -p certs
curl -o certs/global-bundle.pem https://truststore.pki.rds.amazonaws.com/global/global-bundle.pem
nano .env.production
```

`.env.production` には、リポジトリの `.env.production.example` の中身を貼り、次の3つを入れる。

| 項目 | 値 |
|---|---|
| APP_KEY | 自分の PC で `docker compose exec app php artisan key:generate --show` を実行して表示された値 |
| DB_HOST | RDS のエンドポイント |
| DB_PASSWORD | 2 で決めたパスワード |

```bash
chmod 600 .env.production   # 自分だけが読めるようにする
```

## 4. EC2 の Nginx にサブドメインを追加する
```bash
sudo nano /etc/nginx/sites-available/dance.conf
```

```nginx
server {
    listen 80;
    server_name dance.okan-techblog.com;

    client_max_body_size 10M;   # フライヤー画像（5MB まで）を受け取れるようにする

    location / {
        proxy_pass         http://127.0.0.1:8001;
        proxy_http_version 1.1;
        proxy_set_header   Host $host;
        proxy_set_header   X-Real-IP $remote_addr;
        proxy_set_header   X-Forwarded-For $proxy_add_x_forwarded_for;
        proxy_set_header   X-Forwarded-Proto $scheme;
    }
}
```

```bash
sudo ln -s /etc/nginx/sites-available/dance.conf /etc/nginx/sites-enabled/
sudo nginx -t && sudo systemctl reload nginx
```

## 5. HTTPS にする
1 の DNS が反映されてから実行する（`dig dance.okan-techblog.com +short` で IP が返れば OK）。

```bash
sudo certbot --nginx -d dance.okan-techblog.com
```

## 6. GitHub の Secrets を登録する
このリポジトリの Settings → Secrets and variables → Actions に、ブログアプリと同じ値を登録する。

- `DOCKERHUB_USERNAME` / `DOCKERHUB_TOKEN`
- `SERVER_HOST` / `SERVER_USERNAME` / `SERVER_SSH_KEY`

## 7. デプロイする
PR を `main` にマージすると、Actions で test → build-and-push → deploy の順に動く。

## 8. 確認する
```bash
cd ~/dance-event-board
docker compose -f docker-compose.prod.yml ps   # app が healthy、nginx が Up
docker stats --no-stream                       # メモリの空きを見る
free -h
```

ブラウザで https://dance.okan-techblog.com を開き、次を確かめる。

- [ ] 会員登録・ログイン・ログアウト
- [ ] 画像付きの投稿・編集・削除。画像が表示される
- [ ] 別のユーザーで `/events/{id}/edit` を開くと 403 になる
- [ ] 絞り込み・キーワード検索
- [ ] 「出たい」がページの再読み込みなしで切り替わる
- [ ] スマートフォンでの表示
- [ ] ブログ（https://okan-techblog.com）も今までどおり動く

## 困ったとき
| 症状 | 確認すること |
|---|---|
| 502 Bad Gateway | `docker compose -f docker-compose.prod.yml ps` でコンテナが動いているか |
| 500 エラー | `docker compose -f docker-compose.prod.yml logs app --tail 50` |
| メモリが足りずコンテナが落ちる | スワップを足す: `sudo fallocate -l 1G /swapfile && sudo chmod 600 /swapfile && sudo mkswap /swapfile && sudo swapon /swapfile`（再起動後も使うなら `/etc/fstab` に `/swapfile none swap sw 0 0` を追加） |
| deploy が SSH でタイムアウトする | EC2 が起動しているか、セキュリティグループの 22 番がブログのデプロイのときと同じ設定か |

## 前のバージョンに戻す
Docker Hub にコミットごとのイメージ（例: `abc1234`）が残っている。

```bash
cd ~/dance-event-board
IMAGE_TAG=abc1234 docker compose -f docker-compose.prod.yml up -d
```
