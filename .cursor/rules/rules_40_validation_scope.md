# ルール: バリデーション（facilityスコープ込み）

## 原則
- `exists:table,id` だけだと **他施設のID差し込み**が成立する  
  → 必ず `facility_id一致` を追加する（重要）

## 例（概念）
```php
Rule::exists('users','id')
  ->where(fn($q)=>$q->where('facility_id', $facilityId));
```

## よくある検証パターン
### users
- role: `in:learner,staff,admin`
- login_id: `max:64` + `regex` + 施設内unique
- password: Create必須 / Update任意（最低8文字など）

### test_attempts
- `score <= max_score`（カスタム検証）
- `submitted_at >= started_at`, `scored_at >= submitted_at`（時系列整合）
- `passed` は「閾値計算でサーバー側算出」に寄せると事故が減る

### daily_summaries
- (learner_id, target_date) の一意性
- summary_text: “1文想定”なので暴走防止で長さ上限（UI側も）

## ルートモデルバインディング
- URLにIDを入れる場合、Controller/Volt側で必ず facilityスコープに絞って取得する
