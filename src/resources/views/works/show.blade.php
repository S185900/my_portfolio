<!-- http://localhost/works/preview-show  仮でこれで確認 -->
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>01 / 作品タイトル | SMP</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lexend+Giga:wght@400&family=Noto+Sans+JP:wght@400;500;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body
    class="bg-white text-neutral-800 antialiased selection:bg-yellow-300 selection:text-neutral-900"
>
    <x-header />
    <x-drawer-menu />

    @php
        // 画面確認用フラグ（true にすると Web Apps 表示 / false で通常ジャンル表示）
        $isWebApp = true;
        // ログイン状態の確認用フラグ（本番は @auth に置き換え）
        $isLoggedIn = true;
        // ジャンルラベル文言
        $genreText = $isWebApp ? 'Genre: Web Apps' : 'Genre: Banners';
    @endphp

    <main class="mx-auto max-w-4xl px-7 pt-4 pb-20 sm:pt-5">

        {{-- タイトル行 ＋ 管理ボタン（少し上に寄せた配置） --}}
        <div class="flex flex-col gap-2 sm:flex-row sm:items-start sm:justify-between">
            <h1 class="pt-1 text-xl font-normal tracking-tight text-neutral-800 sm:text-2xl">
                01 / 作品タイトル
            </h1>

            @if ($isLoggedIn)
                <div class="flex items-center gap-2.5 sm:-mt-1">
                    <a
                        href="#"
                        class="inline-flex items-center gap-1.5 bg-[#363636] px-4 py-1.5 text-xs font-medium text-white transition hover:opacity-85 sm:text-sm"
                    >
                        <span>Edit</span>
                        <span aria-hidden="true">&nearr;</span>
                    </a>

                    <form method="POST" action="#">
                        @csrf
                        <button
                            type="submit"
                            class="inline-flex cursor-pointer items-center gap-1.5 bg-[#363636] px-4 py-1.5 text-xs font-medium text-white transition hover:opacity-85 sm:text-sm"
                        >
                            <span>logout</span>
                            <span aria-hidden="true">&nearr;</span>
                        </button>
                    </form>
                </div>
            @endif
        </div>

        {{-- 上段：左に概要テキスト、右に Genre ＋ メインビジュアル --}}
        <section class="mt-6 grid grid-cols-1 gap-7 sm:grid-cols-12 sm:items-start sm:gap-8">
            <div class="space-y-4 text-xs leading-relaxed text-neutral-700 sm:col-span-4 sm:text-[13px]">
                {{-- スマホ表示時のみ About の上に配置 --}}
                <div class="flex justify-end sm:hidden">
                    <p class="text-sm tracking-wide text-neutral-700">
                        {{ $genreText }}
                    </p>
                </div>

                <div>
                    <h2 class="font-medium text-neutral-800">About</h2>
                    <p class="mt-0.5 break-words whitespace-pre-line text-neutral-600">
                        {{ $isWebApp ? '〜〜〜のWEBアプリ' : '〜〜〜のバナー' }}
                    </p>
                </div>

                <div>
                    <h2 class="font-medium text-neutral-800">Point</h2>
                    <p class="mt-0.5 break-words whitespace-pre-line text-neutral-600">
                        〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜。
                    </p>
                </div>

                <div>
                    <h2 class="font-medium text-neutral-800">Target</h2>
                    <p class="mt-0.5 break-words whitespace-pre-line text-neutral-600">
                        〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜。
                    </p>
                </div>

                <div>
                    <h2 class="font-medium text-neutral-800">Purpose</h2>
                    <p class="mt-0.5 break-words whitespace-pre-line text-neutral-600">
                        〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜。
                    </p>
                </div>

                <div id="webapp-userflow-cta" class="{{ $isWebApp ? 'flex justify-center pt-2' : 'hidden pt-2' }}">
                    <a
                        href="#user-flow"
                        class="inline-flex items-center gap-2 bg-[#363636] px-5 py-2.5 text-xs font-medium text-white shadow-xs transition duration-200 hover:bg-[#F6FF00] hover:text-neutral-900 sm:text-sm"
                    >
                        <span>User Flow</span>
                        <span aria-hidden="true">&searr;</span>
                    </a>
                </div>
            </div>

            <div class="sm:col-span-8">
                {{-- PC表示時のみメインビジュアルの上に配置 --}}
                <div class="mb-2 hidden justify-end sm:flex">
                    <p id="detail-genre-label" class="text-sm tracking-wide text-neutral-700 sm:text-base">
                        {{ $genreText }}
                    </p>
                </div>

                <div class="aspect-[4/3] w-full overflow-hidden bg-white shadow-[0_2px_12px_rgba(0,0,0,0.08)]">
                    {{-- ここにモックアップ加工済みの画像を配置 --}}
                </div>
            </div>
        </section>

        {{-- 中段：Information Architecture / Design（2カラム白カード） --}}
        <section class="mt-10 grid grid-cols-1 gap-6 sm:grid-cols-2 sm:gap-7">
            <div class="bg-white p-6 shadow-[0_2px_12px_rgba(0,0,0,0.08)] sm:p-7">
                <h2 class="text-sm font-medium text-neutral-800">Information Architecture</h2>
                <div class="mt-3 space-y-4 text-xs leading-relaxed text-neutral-600 sm:text-[13px]">
                    <p class="break-words whitespace-pre-line">
                        〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜。
                    </p>
                    <p class="break-words whitespace-pre-line">
                        〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜。
                    </p>
                </div>
            </div>

            <div class="bg-white p-6 shadow-[0_2px_12px_rgba(0,0,0,0.08)] sm:p-7">
                <h2 class="text-sm font-medium text-neutral-800">Design</h2>
                <div class="mt-3 space-y-4 text-xs leading-relaxed text-neutral-600 sm:text-[13px]">
                    <p class="break-words whitespace-pre-line">
                        〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜。
                    </p>
                    <p class="break-words whitespace-pre-line">
                        〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜。
                    </p>
                </div>
            </div>
        </section>

        {{-- 下段：左に Type / Duration、右に Tools（2カラム白カード） --}}
        <section class="mt-6 grid grid-cols-1 gap-6 sm:grid-cols-12 sm:gap-7">
            <div class="bg-white p-6 shadow-[0_2px_12px_rgba(0,0,0,0.08)] sm:col-span-4 sm:p-7">
                <dl class="space-y-4 text-xs leading-relaxed sm:text-[13px]">
                    <div>
                        <dt class="font-medium text-neutral-800">Type</dt>
                        <dd class="mt-0.5 text-neutral-600">自主制作（授業課題）</dd>
                    </div>

                    <div>
                        <dt class="font-medium text-neutral-800">Duration</dt>
                        <dd class="mt-0.5 text-neutral-600">2025/11/09-2025/12/20</dd>
                    </div>
                </dl>
            </div>

            <div class="bg-white p-6 shadow-[0_2px_12px_rgba(0,0,0,0.08)] sm:col-span-8 sm:p-7">
                <h2 class="text-sm font-medium text-neutral-800">Tools</h2>
                <div class="mt-3 flex flex-wrap gap-2">
                    <span class="rounded-xs bg-[#8c8c8c]/25 px-3 py-1 text-xs text-neutral-800">
                        Figma
                    </span>
                    <span class="rounded-xs bg-[#8c8c8c]/25 px-3 py-1 text-xs text-neutral-800">
                        Procreate
                    </span>
                    <span class="rounded-xs bg-[#8c8c8c]/25 px-3 py-1 text-xs text-neutral-800">
                        Figma
                    </span>
                    <span class="rounded-xs bg-[#8c8c8c]/25 px-3 py-1 text-xs text-neutral-800">
                        Procreate
                    </span>
                    <span class="rounded-xs bg-[#8c8c8c]/25 px-3 py-1 text-xs text-neutral-800">
                        Figma
                    </span>
                    <span class="rounded-xs bg-[#8c8c8c]/25 px-3 py-1 text-xs text-neutral-800">
                        Procreate
                    </span>
                    <span class="rounded-xs bg-[#8c8c8c]/25 px-3 py-1 text-xs text-neutral-800">
                        Figma
                    </span>
                    <span class="rounded-xs bg-[#8c8c8c]/25 px-3 py-1 text-xs text-neutral-800">
                        Procreate
                    </span>
                    <span class="rounded-xs bg-[#8c8c8c]/25 px-3 py-1 text-xs text-neutral-800">
                        Figma
                    </span>
                    <span class="rounded-xs bg-[#8c8c8c]/25 px-3 py-1 text-xs text-neutral-800">
                        Procreate
                    </span>
                    <span class="rounded-xs bg-[#8c8c8c]/25 px-3 py-1 text-xs text-neutral-800">
                        Figma
                    </span>
                    <span class="rounded-xs bg-[#8c8c8c]/25 px-3 py-1 text-xs text-neutral-800">
                        Procreate
                    </span>
                    <span class="rounded-xs bg-[#8c8c8c]/25 px-3 py-1 text-xs text-neutral-800">
                        Figma
                    </span>
                    <span class="rounded-xs bg-[#8c8c8c]/25 px-3 py-1 text-xs text-neutral-800">
                        Procreate
                    </span>
                    <span class="rounded-xs bg-[#8c8c8c]/25 px-3 py-1 text-xs text-neutral-800">
                        Figma
                    </span>
                    <span class="rounded-xs bg-[#8c8c8c]/25 px-3 py-1 text-xs text-neutral-800">
                        Procreate
                    </span>
                    <span class="rounded-xs bg-[#8c8c8c]/25 px-3 py-1 text-xs text-neutral-800">
                        Figma
                    </span>
                    <span class="rounded-xs bg-[#8c8c8c]/25 px-3 py-1 text-xs text-neutral-800">
                        Procreate
                    </span>
                </div>
            </div>
        </section>

        {{-- 下段2行目（Web Apps のみ）：左に URL / GitHub、右に Tech Stack --}}
        @if ($isWebApp)
            <section class="mt-6 grid grid-cols-1 gap-6 sm:grid-cols-12 sm:gap-7">
                <div class="min-w-0 bg-white p-6 shadow-[0_2px_12px_rgba(0,0,0,0.08)] sm:col-span-4 sm:p-7">
                    <dl class="space-y-4 text-xs leading-relaxed sm:text-[13px]">
                        <div class="min-w-0">
                            <dt class="font-medium text-neutral-800">URL</dt>
                            <dd class="mt-0.5 text-neutral-600">
                                <a href="#" target="_blank" rel="noopener noreferrer" class="block break-all [overflow-wrap:anywhere] underline decoration-neutral-400 underline-offset-2 transition hover:text-neutral-900">
                                    https:///////////////////////////////////////////////////////////////////////////////
                                </a>
                            </dd>
                        </div>

                        <div class="min-w-0">
                            <dt class="font-medium text-neutral-800">GitHub</dt>
                            <dd class="mt-0.5 text-neutral-600">
                                <a href="#" target="_blank" rel="noopener noreferrer" class="block break-all [overflow-wrap:anywhere] underline decoration-neutral-400 underline-offset-2 transition hover:text-neutral-900">
                                    https:///////
                                </a>
                            </dd>
                        </div>
                    </dl>
                </div>

                <div class="min-w-0 bg-white p-6 shadow-[0_2px_12px_rgba(0,0,0,0.08)] sm:col-span-8 sm:p-7">
                    <h2 class="text-sm font-medium text-neutral-800">Tech Stack</h2>
                    <div class="mt-3 flex flex-wrap gap-2">
                        <span class="rounded-xs bg-[#8c8c8c]/25 px-3 py-1 text-xs text-neutral-800">
                            Laravel
                        </span>
                        <span class="rounded-xs bg-[#8c8c8c]/25 px-3 py-1 text-xs text-neutral-800">
                            PHP
                        </span>
                        {{-- 省略：既存のタグはそのまま --}}
                    </div>
                </div>
            </section>
        @endif

        {{-- Web Apps 用：User Flow セクション --}}
        <section id="user-flow" class="{{ $isWebApp ? 'mt-16 scroll-mt-20 space-y-10' : 'hidden mt-16 scroll-mt-20 space-y-10' }}">
            <h2 class="text-xl font-medium tracking-tight text-neutral-800 sm:text-2xl">
                User Flow
            </h2>

            {{-- Flow 1: Top --}}
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-12 sm:items-start sm:gap-8">
                <div class="bg-white p-5 shadow-[0_2px_12px_rgba(0,0,0,0.08)] sm:col-span-8 sm:p-6">
                    <div class="aspect-[2/1] w-full bg-white">
                        {{-- PC＋スマホのモックアップ画像 --}}
                    </div>
                </div>
                <div class="text-xs leading-relaxed text-neutral-700 sm:col-span-4 sm:text-[13px]">
                    <h3 class="text-left font-medium text-neutral-800">Top</h3>
                    <p class="mt-1 break-words whitespace-pre-line text-neutral-600">〜〜〜</p>
                </div>
            </div>

            {{-- Flow 2: 遷移画面 1 --}}
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-12 sm:items-start sm:gap-8">
                <div class="bg-white p-5 shadow-[0_2px_12px_rgba(0,0,0,0.08)] sm:col-span-8 sm:p-6">
                    <div class="aspect-[2/1] w-full bg-white">
                        {{-- PC＋スマホのモックアップ画像 --}}
                    </div>
                </div>
                <div class="text-xs leading-relaxed text-neutral-700 sm:col-span-4 sm:text-[13px]">
                    <h3 class="text-left font-medium text-neutral-800">Top</h3>
                    <p class="mt-1 break-words whitespace-pre-line text-neutral-600">〜〜〜</p>
                </div>
            </div>

            {{-- Flow 3: 遷移画面 2 --}}
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-12 sm:items-start sm:gap-8">
                <div class="bg-white p-5 shadow-[0_2px_12px_rgba(0,0,0,0.08)] sm:col-span-8 sm:p-6">
                    <div class="aspect-[2/1] w-full bg-white">
                        {{-- PC＋スマホのモックアップ画像 --}}
                    </div>
                </div>
                <div class="text-xs leading-relaxed text-neutral-700 sm:col-span-4 sm:text-[13px]">
                    <h3 class="text-left font-medium text-neutral-800">Top</h3>
                    <p class="mt-1 break-words whitespace-pre-line text-neutral-600">〜〜〜</p>
                </div>
            </div>
        </section>
    </main>

    <x-footer />

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const drawer = document.getElementById('drawer-menu');
            const openBtn = document.getElementById('drawer-open');
            const closeBtn = document.getElementById('drawer-close');

            if (drawer && openBtn && closeBtn) {
                const openDrawer = () => {
                    drawer.classList.remove('hidden');
                    drawer.classList.add('flex');
                    drawer.setAttribute('aria-hidden', 'false');
                };

                const closeDrawer = () => {
                    drawer.classList.add('hidden');
                    drawer.classList.remove('flex');
                    drawer.setAttribute('aria-hidden', 'true');
                };

                openBtn.addEventListener('click', openDrawer);
                closeBtn.addEventListener('click', closeDrawer);
            }
        });
    </script>
</body>
</html>