# ルール: 前提・スコープ（MVP）

## 目的
このドキュメント群は「就労B向け 動画学習進捗管理アプリ」の実装・設計・コード生成でブレないための“ルール集”です。

## MVPで扱うロール
- **learner（利用者）**: 動画視聴、ミニテスト回答、自分の進捗確認
- **staff（スタッフ）**: 利用者一覧/進捗閲覧、日次1文要約（コピーして外部ソフトへ貼り付け）
- **admin（施設管理者）**: スタッフ機能 + 施設設定（要約テンプレ、匿名モード等）

> ロール値は `users.role` に `learner|staff|admin` を保存する（列挙はアプリ側で厳格化）。

## スコープ（超重要）
- すべてのデータは **facility（施設）スコープ**で隔離される
- **他施設IDの差し込み**を防ぐため、`exists` だけでなく **facility_id一致**まで検証する（Validation/Policy/QueryScopeで担保）

## 成果物（コピー対象）
- スタッフが外部ソフトに貼り付ける1文は **daily_summaries.summary_text** に保存する  
  - 「コピーしやすさ」最優先（装飾不要）
  - 「生成した日」「対象日」を持つ（target_date / generated_at）

## 集計テーブル（採用方針）
- **LearnerStats（集計）採用**
  - 利用者一覧の表示を速くするための“キャッシュ/集計”
  - 正は `view_logs` / `progresses` / `test_attempts` の履歴側  
  - Statsは **再計算できる**設計に寄せる

- **DailySummary（成果物）採用**
  - 人に貼り付けられる「文章」なので **削除より保全**寄り（onDeleteは慎重）

## “古い設計”の扱い
過去ドキュメントに以下の名称違いがあるが、今後は本ルールを正とする。
- facility_settings: `privacy_mode` → **anonymize_mode（boolean）**
- daily_summaries: `text` → **summary_text**
- test_attempts: `test_id -> mini_tests` → **video_test_id -> video_tests**
- users: `password_hash` → **password（bcrypt hash）**、`login_id(255)` → **login_id(64)**
