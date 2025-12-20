# ルール: マイグレーション設計（順序と書式）

## 基本順序（依存順）
1. facilities（根）
2. users（facilityに依存）
3. facility_settings（facility/usersに依存。1:1）
4. courses / videos / mini_tests（facilityに依存）
5. course_videos（courses/videosに依存）
6. video_tests（videos/mini_testsに依存）
7. test_questions / test_choices（mini_testsに依存）
8. progresses / view_logs（users/videosに依存）
9. test_attempts（users/video_testsに依存）
10. daily_summaries（users/facilityに依存）
11. learner_stats（users/facilityに依存。集計）

## Migrationの書式（統一）
- 参照は `foreignId()->constrained('...')->{policy}OnDelete()`
- booleanは `boolean()->default(true/false)` を明示
- 日付時刻のデフォルトは `->useCurrent()`（必要なところだけ）

## MariaDB差分の逃げ道
- jsonがキツいなら `longText` + アプリ側json化
- ただし、**設計書上は json を正**として残す（後で戻せるため）
