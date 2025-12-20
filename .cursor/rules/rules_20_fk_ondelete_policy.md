# ルール: 外部キーと onDelete 方針

## 基本原則
- **履歴/成果物は消えにくく**（RESTRICT寄り）
- **純粋な紐付け（ピボット/中間）は消えて良い**（CASCADE寄り）
- **“誰がやったか”は消えても成立**（SET NULL）

## 方針テンプレ
### RESTRICT（履歴保護）
対象: users, facilities にぶら下がる “ログ/履歴/成果物”
- 例:
  - `users.facility_id -> facilities.id` : RESTRICT
  - `daily_summaries.learner_id -> users.id` : RESTRICT
  - `test_attempts.user_id -> users.id` : RESTRICT
  - `test_attempts.video_test_id -> video_tests.id` : RESTRICT

### CASCADE（中間/1:1の整合）
対象: 1:1（PK兼FK）、中間テーブル
- 例:
  - `facility_settings.facility_id -> facilities.id` : CASCADE（PK兼FK）
  - `course_videos.course_id -> courses.id` : CASCADE
  - `test_choices.question_id -> test_questions.id` : CASCADE
  - `test_questions.test_id -> mini_tests.id` : CASCADE

### SET NULL（監査用の参照）
対象: updated_by / generated_by 等
- 例:
  - `facility_settings.updated_by -> users.id` : SET NULL
  - `daily_summaries.generated_by -> users.id` : SET NULL

## “施設を削除するか問題”
- 原則: **facility自体は削除しない運用**を推奨（disableで十分）
- ただし `facility_settings` は 1:1 なので CASCADE でも矛盾は起きにくい（設計書でもCASCADE）

## 実装の書き方（Laravel Migration）
- RESTRICT: `->restrictOnDelete()`
- CASCADE : `->cascadeOnDelete()`
- SET NULL: `->nullOnDelete()`（FK列は `nullable()` 必須）
