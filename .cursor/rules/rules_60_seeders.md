# ルール: シーダー（開発/テスト用データ）

## 方針
- まずは **マスタ → 関連 → ログ/履歴** の順で投入
- 施設スコープを必ず守る（異なるfacility同士を混ぜない）

## 推奨順序（例）
1. FacilitiesSeeder（1〜3件）
2. UsersSeeder（施設ごとに learner/staff/admin）
3. FacilitySettingsSeeder（施設ごとに0..1）
4. CoursesSeeder / VideosSeeder / MiniTestsSeeder
5. CourseVideosSeeder / VideoTestsSeeder
6. TestQuestionsSeeder / TestChoicesSeeder（採用する場合）
7. ProgressesSeeder / ViewLogsSeeder（軽め）
8. TestAttemptsSeeder（合否が出る程度に）
9. DailySummariesSeeder（当日〜数日分）
10. LearnerStatsSeeder（最後に“整合が取れる値”で。理想は再計算コマンドで生成）

## データソース
- Faker + 固定テンプレ（summary_template等は固定でOK）
- テストは「境界値」も入れる（最大文字数、無効ユーザー、未受験など）
