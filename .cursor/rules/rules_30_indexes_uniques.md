# ルール: インデックス / ユニーク制約（重複排除版）

## 目的（なぜ必要？）
- **二重登録防止**（業務事故防止）
- **一覧表示を速くする**（スタッフが毎日使う）
- **upsertの安定化**（日次集計・要約の再生成）

## MVP必須の複合UNIQUE
- `users(facility_id, login_id)` : 施設内ログインIDを一意に
- `course_videos(course_id, video_id)` : 同じ動画を同コースに重複登録させない
- `video_tests(video_id, test_id)` : 同一動画に同一テストを重複紐付けしない
- `progresses(user_id, video_id)` : 進捗は「利用者×動画」1行に固定
- `daily_summaries(learner_id, target_date)` : 1人1日1文（upsertしやすい）

## 推奨の複合UNIQUE（運用が固まったら）
- `test_attempts(user_id, video_test_id, attempt_seq)` : 何回目の受験かを一意に（attempt_seqを採用する場合）

## MVP必須インデックス（例）
- 一覧が重いところに張る
  - `users(facility_id, role, is_active)` : 利用者一覧
  - `daily_summaries(facility_id, target_date)` : 施設の日次一覧
  - `view_logs(user_id, occurred_at)` : 利用者の閲覧履歴
  - `test_attempts(user_id, scored_at)` : 利用者のテスト履歴
  - `learner_stats(facility_id, updated_at)` : スタッフダッシュボード

## 注意（やりがち事故）
- “とりあえず全部 index” はやらない  
  - 書き込みコストが上がる
  - 本当に引くクエリにだけ貼る
