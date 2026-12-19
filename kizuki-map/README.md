# キヅキマップ — チームE 完成版相当 v2（開発・授業デモ向け）

地域の道路・街灯・倒木などの「気づき」を地図上で共有するWebアプリです。元のペーパープロトタイピング（全11枚）を土台に、前の初期版から**追加実装**しました。すべての機能を一般公開向けの本番水準で検証したものではありません。

## 1. 主な機能

- 新規登録、ログイン、ログアウト、30日ログイン保持（端末を選んで利用）
- パスワード再設定（30分期限・1回限りのトークン。開発用ログ方式とmail方式）
- 地図・位置情報・距離順・カテゴリ／ピクトグラム／優先度／対応状況による絞り込み
- 投稿：本文、日付、緯度・経度、写真、カテゴリ、状態の種類、緊急度
- **ピクトグラム8種**：道路破損／歩道／街灯／建物／倒木／害虫／浸水／その他
- ピンの**色**：緊急度（赤=高、黄=中、緑=低）、**チェック**：対応済み、**点線輪郭**：対応中
- 投稿詳細、いいね、保存、コメント、通報、投稿者のブロック、投稿削除
- マイページ（投稿・いいね・保存・活動実績）、プロフィール画像・表示名・所在地の変更
- 画面内通知（投稿、いいね、コメント、保存した投稿の対応済み）と通知ON/OFF
- 管理者向け：投稿の状況変更、通報の処理、投稿の非公開／再公開

優先度と対応状況は公的機関の公式発表ではありません。子どもや個人を特定できる情報を投稿しないでください。

## 2. 必須環境

- PHP 8.1以上（拡張 `pdo_mysql`, `mbstring`, `fileinfo`, **`gd`**）
- MySQL 8.0以上（使用許可のあるDBにCREATE/ALTER権限）
- ブラウザ、インターネット（Leaflet 1.9.4 CDNとOSM地図タイル）
- Node.jsはJavaScript構文の検査だけに使用可能で、アプリの動作には不要

PHP拡張確認：`php -m | grep -Ei 'pdo_mysql|mbstring|fileinfo|gd'`

**デザインだけ先に見る**：`http://127.0.0.1:8000/pins-preview.html` にアクセスすると、DBなしで8種のピンを確認できます。

## 3. DBを導入する（**2通りのどちらか**）

**A. 新しく空のデータベースに入れる場合**

```bash
mysql -h HOST -u USER -p DBNAME < db/schema.sql
mysql -h HOST -u USER -p DBNAME < db/migrations/002_final_features.sql
```

**B. 初期版をすでに動かしている場合**

```bash
# ※既存のテーブルを作り直さない！ バックアップを取ってから、追加SQLのみ1回実行
mysqldump -h HOST -u USER -p DBNAME > kizuki_backup.sql
mysql -h HOST -u USER -p DBNAME < db/migrations/002_final_features.sql
```

`db/schema.sql` を再実行しないでください。追加SQLは再実行非対応です。既存の投稿は`issue_type='other'`で表示されます（あとから適切なピクトグラムへの変更は管理用SQL等で行ってください）。DBで異なる移行が済んでいる場合は、その差分を確認してから実行します。

**既存投稿画像には位置情報EXIFが残っている可能性があります**。本版で新規アップロードした画像のみJPEG再エンコードでメタデータを除去します。公開前に旧画像も点検・再処理するか削除してください。

## 4. アプリの設定

1. `config/config.php.example` → `config/config.php` にコピー。
2. DB接続情報を設定。`base_url` にはブラウザからアクセスする**実際のURL**を指定（例 `http://127.0.0.1:8000`）。
3. `reset_delivery` の選択：
   - 開発中：`'log'`（再設定リンクをプロジェクト内 `storage/reset-links.log` に書く。**絶対に公開しない**）
   - メール環境があるとき：`'mail'`（PHP `mail()` を使用。SMTP等の環境が必要で、届くとは限りません）
4. `config/config.php` と `storage` のログは `.gitignore` でGit管理対象外。

### 起動

```bash
php -S 127.0.0.1:8000 -t public
```

ブラウザで `http://127.0.0.1:8000/register.php` にアクセス。

VS Code Remote SSHのサーバで起動する場合は**VS Codeポート転送**を利用してください。ブラウザの位置情報は原則HTTPSまたはlocalhostで有効です。

### パスワード再設定の試し方

`login.php` →「パスワードを忘れた方」→登録メールを入力 → **サーバのターミナルで** `cat storage/reset-links.log` →表示された最新URLをブラウザで開きます。ログのURLは他人に見せないでください。本番用には`reset_delivery='mail'`と実用的なメール送信環境、HTTPSが必要です。

### 管理者の設定（DB管理担当者のみ）

一般ユーザーとして登録してから権限を付与します。

```sql
UPDATE users SET is_admin=1 WHERE email='管理者の登録メール';
```

## 5. 開発の進め方（現在sampleブランチを使うチーム向け）

- `sample` は**試作用統合ブランチ**として残し、更新は別ブランチ `feature/final-ui` で実施後、`sample` にPull Request。
- 既にチームメンバーが追加したコードがあるなら、ファイルを無条件に上書きしない。差分を確認する。
- `front-end` 担当：`public/assets`, `public/index.php`, 投稿や詳細のHTML部分。
- `back-end` 担当：`app`, `db`, `public/api`, 認証・管理画面・フォーム処理。
- `main` はチェック済みの安定版だけをマージする。
- `config/config.php`（DBパスワード）はコミットしない。

## 6. プロジェクトの主要フォルダ

```text
app/                     DB・共通処理・認証とアップロード支援
config/config.php.example  接続設定テンプレート（config.phpはGitに含めない）
db/schema.sql             初期版のDB定義
db/migrations/           追加機能のDB移行SQL
public/                   Web公開ディレクトリ
public/assets/            CSS、地図JS、ピクトグラムSVG
public/api/               投稿一覧と評価API
public/uploads/           投稿写真・アイコンの保存先
storage/                  再設定リンクの開発用ログ（非公開領域）
テスト項目.md              チームの受け入れテスト一覧
仕様書.md                  完成版の追加仕様・画面・DB・API
```

## 7. 重要な制約・一般公開前の作業

- ここで提供するコードは**授業・チーム開発用の完成版相当**です。一般公開用の本番完成品ではありません。
- 実行環境でDB接続・メール・GD拡張・実画像アップロードを含む結合試験が必要です。
- メール認証（本人のメール所有確認）、コメント通報・モデレーション、ログイン/投稿のより厳密な利用制限、ユーザー削除、問い合わせ、監査ログ、バックアップ、運用者体制、規約とプライバシーポリシーは今後の運用課題。
- `login_attempts`・期限切れの `remember_tokens`・`password_resets` は定期的に古い行を削除してください。
- 一般公開は本番のHTTPS、Webサーバ設定、監査、テスト後に行うこと。**PHP開発用Webサーバを公開しない**。
- OSM標準タイルは表示元の制約とクレジット表記があり、大量公開のための専用配信ではありません。https://operations.osmfoundation.org/policies/tiles/

## 8. 確認方法

```bash
find app public -name '*.php' -print0 | xargs -0 -n1 php -l
node --check public/assets/map.js
node --check public/assets/issue-form.js
```

DB接続・画像・メールの統合テストは `テスト項目.md` を参照してください。
