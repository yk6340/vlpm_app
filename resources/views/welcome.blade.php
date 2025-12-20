<!DOCTYPE html>
    <html lang="ja">

    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>VLPM</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>

    <body class="min-h-screen bg-white text-zinc-900">
        <div class="mx-auto max-w-5xl px-6 py-10">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="h-10 w-10 rounded-lg bg-brand-900"></div>
                    <div class="text-lg font-semibold text-brand-900">VLPM</div>
                </div>

                <div class="flex gap-2">
                    <a href="{{ route('login') }}" class="btn-ghost">ログイン</a>
                    <a href="{{ route('register') }}" class="btn-primary">新規登録</a>
                </div>
            </div>

            <div class="mt-10 space-y-3">
                <h1 class="text-3xl font-bold tracking-tight">
                    動画学習進捗管理アプリ
                </h1>
                <p class="text-zinc-600">
                    動画学習＆進捗管理＆出力
                </p>
            </div>

            <div class="mt-10 grid gap-4 md:grid-cols-3">
                <div class="card p-5">
                    <div class="font-semibold text-brand-900">利用者</div>
                    <div class="mt-2 text-sm text-zinc-600">動画 → ミニテスト → 合格で進捗が増える</div>
                </div>
                <div class="card p-5">
                    <div class="font-semibold text-brand-900">スタッフ</div>
                    <div class="mt-2 text-sm text-zinc-600">合格状況を一覧、1行でコピペ報告</div>
                </div>
                <div class="card p-5">
                    <div class="font-semibold text-brand-900">施設</div>
                    <div class="mt-2 text-sm text-zinc-600">コースと動画を紐づけて運用</div>
                </div>
            </div>
        </div>
    </body>

    </html>
