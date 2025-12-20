# ルール: DBスキーマ命名・カラム方針

## 命名規約（テーブル/カラム）
- テーブルは **snake_case 複数形**（例: `daily_summaries`）
- 外部キーは **{parent}_id**（例: `facility_id`, `video_test_id`）
- 日時は `*_at`（例: `generated_at`, `last_login_at`）
- 真偽は `is_*` または意味が明確な名（例: `is_active`, `passed`）

## ID型
- 原則 `id()`（BIGINT UNSIGNED）  
- **1:1（PK兼FK）**は `foreignId(...)->primary()` を使う（例: `facility_settings.facility_id`, `learner_stats.user_id`）

## 代表テーブルの“正”のカラム名（抜粋）
### users
- `facility_id` / `role` / `login_id(64)` / `name` / `password` / `is_active` / `last_login_at`
- `learner_code` は **任意**（採用するなら `facility_id + learner_code` の複合UQ）

### facility_settings（1施設=0..1）
- `facility_id(PK+FK)` / `summary_template(nullable)` / `anonymize_mode(boolean)` / `updated_by(nullable)`

### daily_summaries（成果物）
- `facility_id` / `learner_id` / `target_date` / `status` / `summary_text` / `template_snapshot` / `generated_at` / `generated_by(nullable)`

### test_attempts（受験履歴）
- `facility_id` / `user_id` / `video_test_id` / `attempt_seq` / `score` / `max_score` / `passed` / `started_at` / `submitted_at(nullable)` / `scored_at(nullable)` / `answers_json(nullable)`

## MariaDB/JSON方針（Sail想定）
- まずは `json('answers_json')` を採用
- もし環境差で詰まったら **longTextへ差し替え可能**にする  
  - DBは「文字列」として保存し、アプリ側でJSON encode/decode

## タイムスタンプ
- 基本は `timestamps()`（created_at/updated_at）
- “イベント”系（view_logs等）は `occurred_at` を別で持つ
