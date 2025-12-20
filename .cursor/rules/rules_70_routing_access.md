# ルール: ルーティング / アクセス制御（Livewire + Volt）

## ルート区分
- 公開ページ: 最小（LPが無いなら不要）
- 認証必須:
  - learner: 自分のダッシュボード、動画視聴、テスト回答
  - staff/admin: 利用者一覧、利用者詳細、日次要約生成/コピー
  - adminのみ: 施設設定

## ミドルウェアの考え方
- `auth` : ログイン必須
- `verified` は使うならメール運用が必要（MVPでは無しでもOK）
- `role:learner|staff|admin` : ロールで分岐
- `facility.scope` : 常に自施設のみ（Policy/QueryScopeでも二重に守る）

## URL設計（例）
- `/login`
- `/dashboard`（learner/staffで中身出し分け）
- `/learn/videos/{video}`（learner）
- `/staff/learners`（staff/admin）
- `/staff/learners/{learner}`（staff/admin）
- `/admin/settings`（admin）

## Voltコンポーネントの粒度
- 画面 = 1 Volt（まずは）
- 共通の一覧行/カードは Livewire component / Blade partial に切り出し
