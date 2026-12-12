<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SMP — Creative Portfolio</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lexend+Giga:wght@400&family=Noto+Sans+JP:wght@400&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>
<body 
    style="--bg-stone-img: url('{{ asset('images/background.jpg') }}');"
    class="bg-stone-texture text-neutral-800 antialiased selection:bg-yellow-300 selection:text-neutral-900"
>

    {{-- ハンバーガーメニュー（フルスクリーンオーバーレイ） --}}
    <div
        id="drawer-menu"
        class="fixed inset-0 z-50 hidden flex-col justify-between bg-[#383838] text-white"
        aria-hidden="true"
    >
        <div>
            <div class="mx-auto flex max-w-4xl items-center justify-between border-b border-white/15 px-6 py-4">
                <button
                    type="button"
                    id="drawer-close"
                    aria-label="メニューを閉じる"
                    class="flex h-9 w-9 items-center justify-center text-2xl font-light text-white/90 hover:text-white"
                >
                    &times;
                </button>
                <span class="text-sm font-semibold tracking-[0.2em] uppercase">SMP</span>
                <span class="w-9"></span>
            </div>

            <nav class="mx-auto max-w-4xl px-8 pt-12 md:px-16">
                <ul class="space-y-3 text-3xl font-bold tracking-tight sm:text-4xl">
                    <li>
                        <button type="button" data-menu-genre="banner" class="drawer-genre-btn block text-left transition hover:text-yellow-300">
                            Banners.
                        </button>
                    </li>
                    <li>
                        <button type="button" data-menu-genre="illustration" class="drawer-genre-btn block text-left transition hover:text-yellow-300">
                            Illustrations.
                        </button>
                    </li>
                    <li>
                        <button type="button" data-menu-genre="webapp" class="drawer-genre-btn block text-left transition hover:text-yellow-300">
                            Web Apps.
                        </button>
                    </li>
                    <li>
                        <button type="button" data-menu-genre="others" class="drawer-genre-btn block text-left transition hover:text-yellow-300">
                            Others.
                        </button>
                    </li>
                </ul>
            </nav>
        </div>

        <div class="bg-white py-5 text-center text-xs text-neutral-500">
            &copy; {{ date('Y') }} SMP Portfolio. All rights reserved.
        </div>
    </div>

    {{-- ヘッダー --}}
    <header class="sticky top-0 z-30 border-b border-neutral-400/30 bg-[#dcdad5]/20 backdrop-blur-sm">
        <div class="mx-auto flex max-w-4xl items-center justify-between px-7 py-3.5">
            <button
                type="button"
                id="drawer-open"
                aria-label="メニューを開く"
                class="flex h-10 w-10 items-center justify-center text-2xl text-neutral-800 hover:opacity-70"
            >
                &#9776;
            </button>

            <a href="{{ route('home') }}" class="text-xl font-bold tracking-[0.22em] text-neutral-800 uppercase">
                SMP
            </a>

            <nav class="flex items-center gap-5 text-sm font-medium text-neutral-700 sm:gap-7 sm:text-base">
                <a href="#works-tabs" class="hover:text-neutral-950">Works</a>
                <a href="#about" class="hover:text-neutral-950">About</a>
                <a href="#contact" class="hover:text-neutral-950">Contact</a>
            </nav>
        </div>
    </header>

    <main class="relative">
        {{-- 花束イラストレイヤー --}}
        <div class="pointer-events-none absolute -top-12 right-0 left-0 z-0 overflow-x-clip sm:-top-16" aria-hidden="true">
            <img
                src="{{ asset('images/bouquet.png') }}"
                alt=""
                class="ml-auto w-[125%] max-w-none -translate-x-[6%] opacity-55 sm:w-[92%] sm:-translate-x-[14%] sm:opacity-60 md:w-[78%] md:-translate-x-[18%]"
            >
        </div>
        {{-- ヒーローセクション --}}
        <section class="relative overflow-hidden pt-10 pb-19 sm:pt-19 sm:pb-20">

            <div class="relative mx-auto max-w-4xl px-7">
                {{-- 左上（上レイヤー z-20）：幅広ダークボックス＋右辺イエローライン --}}
                <div class="relative z-20 w-[78%] border-r-[10px] border-[#F6FF00] bg-[#363636] px-7 py-10 text-white shadow-md sm:w-[66%] sm:px-19 sm:py-14">
                    <h1 class="text-center text-4xl font-bold leading-[1.2] tracking-wide sm:text-6xl">
                        Creative<br>
                        Portfolio
                    </h1>
                </div>

                {{-- 右下（下レイヤー z-10）：幅広白カードが黒カードの下に潜り込む --}}
                <div class="relative z-10 -mt-5 ml-auto flex min-h-[190px] w-[76%] flex-col justify-between bg-white px-6 py-7 shadow-sm sm:-mt-8 sm:min-h-[250px] sm:w-[62%] sm:px-10 sm:py-9">
                    {{-- 上部：少し右寄りに「作品を見る」を配置 --}}
                    <div class="pt-6 pl-4 sm:pt-10 sm:pl-10">
                        <a href="#works-tabs" class="inline-flex items-center gap-1.5 border-b border-neutral-400 pb-1 text-sm text-neutral-700 transition hover:opacity-70 sm:text-base">
                            <span>作品を見る</span>
                            <span aria-hidden="true">&searr;</span>
                        </a>
                    </div>

                    {{-- 下部：右下に名前＆ライン --}}
                    <div class="text-right">
                        <p class="text-lg tracking-wide text-neutral-700 sm:text-xl">
                            Satomi Miyake
                        </p>
                        <div class="mt-1 ml-auto h-px w-48 bg-neutral-400 sm:w-50"></div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Selected Works セクション --}}
        <section id="works" class="relative z-10 mx-auto max-w-4xl px-7 py-3 sm:py-3">
            <div id="works-tabs" class="flex scroll-mt-20 flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <h2 class="shrink-0 text-2xl font-medium leading-tight tracking-tight text-neutral-800 sm:text-3xl">
                    Selected<br>
                    Works.
                </h2>

                {{-- ジャンル切替ボタン --}}
                <div id="genre-tabs" class="flex flex-wrap items-center gap-3 text-xs sm:flex-nowrap sm:justify-end sm:text-[16px]">
                    <button
                        type="button"
                        data-genre="banner"
                        class="genre-tab shrink-0 cursor-pointer rounded-xs bg-[#363636] px-6 py-2.5 font-medium text-white transition"
                    >
                        Banners
                    </button>
                    <button
                        type="button"
                        data-genre="illustration"
                        class="genre-tab shrink-0 cursor-pointer rounded-xs bg-[#8c8c8c]/85 px-6 py-2.5 font-medium text-white transition hover:bg-[#363636]"
                    >
                        Illustrations
                    </button>
                    <button
                        type="button"
                        data-genre="webapp"
                        class="genre-tab shrink-0 cursor-pointer rounded-xs bg-[#8c8c8c]/85 px-6 py-2.5 font-medium text-white transition hover:bg-[#363636]"
                    >
                        Web Apps
                    </button>
                    <button
                        type="button"
                        data-genre="others"
                        class="genre-tab shrink-0 cursor-pointer rounded-xs bg-[#8c8c8c]/85 px-6 py-2.5 font-medium text-white transition hover:bg-[#363636]"
                    >
                        Others
                    </button>
                </div>
            </div>

            {{-- カード4枚グリッド（表示チェック用の仮カード） --}}
            <div id="works-grid" class="mt-8 grid grid-cols-1 gap-8 sm:grid-cols-2 sm:gap-x-10 sm:gap-y-9">
                <a href="#" class="group block bg-white shadow-xs transition hover:-translate-y-0.5 hover:shadow-md">
                    <div class="aspect-[16/10] w-full overflow-hidden bg-[#d9d9d9]"></div>
                    <div class="flex items-center justify-between px-6 py-4 text-sm text-neutral-700 sm:px-7 sm:py-5 sm:text-base">
                        <span class="truncate font-normal">01 / 仮タイトル1</span>
                        <span class="ml-3 shrink-0 text-base text-neutral-600 transition group-hover:translate-x-0.5 sm:text-lg">&nearr;</span>
                    </div>
                </a>

                <a href="#" class="group block bg-white shadow-xs transition hover:-translate-y-0.5 hover:shadow-md">
                    <div class="aspect-[16/10] w-full overflow-hidden bg-[#d9d9d9]"></div>
                    <div class="flex items-center justify-between px-6 py-4 text-sm text-neutral-700 sm:px-7 sm:py-5 sm:text-base">
                        <span class="truncate font-normal">02 / 仮タイトル2</span>
                        <span class="ml-3 shrink-0 text-base text-neutral-600 transition group-hover:translate-x-0.5 sm:text-lg">&nearr;</span>
                    </div>
                </a>

                <a href="#" class="group block bg-white shadow-xs transition hover:-translate-y-0.5 hover:shadow-md">
                    <div class="aspect-[16/10] w-full overflow-hidden bg-[#d9d9d9]"></div>
                    <div class="flex items-center justify-between px-6 py-4 text-sm text-neutral-700 sm:px-7 sm:py-5 sm:text-base">
                        <span class="truncate font-normal">03 / 仮タイトル3</span>
                        <span class="ml-3 shrink-0 text-base text-neutral-600 transition group-hover:translate-x-0.5 sm:text-lg">&nearr;</span>
                    </div>
                </a>

                <a href="#" class="group block bg-white shadow-xs transition hover:-translate-y-0.5 hover:shadow-md">
                    <div class="aspect-[16/10] w-full overflow-hidden bg-[#d9d9d9]"></div>
                    <div class="flex items-center justify-between px-6 py-4 text-sm font-normal text-neutral-700 sm:px-7 sm:py-5 sm:text-base">
                        <span>View All Works</span>
                        <span class="ml-3 shrink-0 text-base text-neutral-600 transition group-hover:translate-x-0.5 sm:text-lg">&nearr;</span>
                    </div>
                </a>
            </div>

            {{-- カード4枚グリッド（JSでジャンルごとの作品＋View All Works枠を描画） --}}
            <div id="works-grid" class="mt-7 grid grid-cols-1 gap-6 sm:grid-cols-2"></div>
        </section>

        {{-- About セクション --}}
        <section id="about" class="relative z-10 bg-white py-14 sm:py-16">
            <div class="mx-auto max-w-4xl px-7">
                <h2 class="text-2xl font-medium tracking-tight text-neutral-800 sm:text-3xl">
                    About.
                </h2>

                <div class="mx-auto mt-6 max-w-2xl text-center">
                    <p class="text-xl text-neutral-700">
                        Satomi Miyake
                    </p>

                    <div class="mt-6 space-y-7 text-left text-xs leading-8 text-neutral-600 sm:text-[15px]">
                        <p>
                            印刷業界で広告の営業・ディレクションに6年携わったのち、「自分でつくる側になりたい」という想いから、求人広告の世界へ。12年間、Web媒体の求人原稿やバナー制作に取り組んできました。応募から採用・定着までを見据える求人広告の現場では、「誰に・何を・どう届けるか」という情報の整理や、ターゲット層の心にすっと届く見せ方を大切にしてきました。
                        </p>
                        <p>
                            また、趣味が高じてマイホームをリノベーションした際には、インテリアコーディネーターの資格を取得して自ら内装をデザイン。画面上のレイアウトだけでなく、空間全体の心地よさやバランスを考えることも好きです。
                        </p>
                        <p>
                            働きながら独学やスクールでデザイン・Webアプリ開発を学び、模擬案件や実案件にも少しずつ挑戦中。Laravel・PHPによる設計・実装の力も掛け合わせながら、使う人の気持ちに寄り添った、わかりやすく心地よいものづくりを目指しています。
                        </p>
                    </div>
                </div>
            </div>
        </section>

        {{-- Contact セクション --}}
        <section id="contact" class="bg-stone-texture py-14 sm:py-16">
            <div class="mx-auto max-w-4xl px-7">
                <h2 class="text-2xl font-medium tracking-tight text-neutral-800 sm:text-3xl">
                    Contact.
                </h2>
                <div class="mt-6 space-y-7 text-xs leading-8 text-neutral-600 sm:text-[15px] text-center">
                    <p>
                        ポートフォリオとしての公開・閲覧を優先するため、<br>
                        お問い合わせフォームは現在停止しております。
                    </p>
                </div>
            </div>
        </section>
    </main>

    {{-- フッター --}}
    <footer class="bg-[#363636] py-3 text-center text-xs text-neutral-500">
        &copy; {{ date('Y') }} SMP All rights reserved.
    </footer>

    @php
        $worksPayload = collect($works ?? [])->map(function ($work) {
            return [
                'id' => $work->id,
                'title' => $work->title,
                'genre' => strtolower((string) $work->genre),
                'image_url' => !empty($work->list_image_path)
                    ? asset('storage/' . $work->list_image_path)
                    : null,
                'show_url' => route('works.show', $work),
            ];
        })->values();
    @endphp

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const allWorks = @json($worksPayload);
            const worksIndexUrl = @json(route('works.index'));

            const gridEl = document.getElementById('works-grid');
            const tabButtons = document.querySelectorAll('.genre-tab');
            const drawerEl = document.getElementById('drawer-menu');
            const openBtn = document.getElementById('drawer-open');
            const closeBtn = document.getElementById('drawer-close');
            const menuGenreButtons = document.querySelectorAll('.drawer-genre-btn');

            // ジャンルごとのエイリアス（DB側の表記ゆれを吸収）
            const genreAliases = {
                banner: ['banner', 'banners', 'バナー'],
                illustration: ['illustration', 'illustrations', 'イラスト'],
                webapp: ['webapp', 'webapps', 'web app', 'web apps', 'web', 'Webアプリ'],
                others: ['others', 'other', 'その他'],
            };

            function matchesGenre(workGenre, activeGenre) {
                const g = (workGenre || '').toLowerCase().trim();
                const allowed = genreAliases[activeGenre] || [activeGenre];
                return allowed.some((item) => item.toLowerCase() === g);
            }

            function escapeHtml(str) {
                return String(str ?? '')
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;');
            }

            function renderCards(activeGenre) {
                // 該当ジャンルを最大3件抽出し、4枠目は「View All Works ↗」カードにする
                const matched = allWorks.filter((w) => matchesGenre(w.genre, activeGenre)).slice(0, 3);

                // DBにまだ該当ジャンルがない場合でもレイアウトが確認できるようプレースホルダー枠を用意
                const slots = [];
                for (let i = 0; i < 3; i++) {
                    const item = matched[i];
                    const num = String(i + 1).padStart(2, '0');
                    if (item) {
                        const imgHtml = item.image_url
                            ? `<img src="${escapeHtml(item.image_url)}" alt="${escapeHtml(item.title)}" class="h-full w-full object-cover transition duration-300 group-hover:scale-105">`
                            : `<div class="flex h-full w-full items-center justify-center bg-[#d9d9d9] text-xs tracking-widest text-neutral-500">NO IMAGE</div>`;

                        slots.push(`
                            <a href="${escapeHtml(item.show_url)}" class="group block bg-white shadow-xs transition hover:-translate-y-0.5 hover:shadow-md">
                                <div class="aspect-[16/10] w-full overflow-hidden bg-[#d9d9d9]">
                                    ${imgHtml}
                                </div>
                                <div class="flex items-center justify-between px-6 py-4 text-sm text-neutral-700 sm:px-7 sm:py-5 sm:text-base">
                                    <span class="truncate font-normal">${num} / ${escapeHtml(item.title)}</span>
                                    <span class="ml-3 shrink-0 text-base text-neutral-600 transition group-hover:translate-x-0.5 sm:text-lg">&nearr;</span>
                                </div>
                            </a>
                        `);
                    } else {
                        slots.push(`
                            <div class="block bg-white/90 shadow-xs">
                                <div class="aspect-[16/10] w-full bg-[#d9d9d9]"></div>
                                <div class="flex items-center justify-between px-6 py-4 text-sm text-neutral-500 sm:px-7 sm:py-5 sm:text-base">
                                    <span>${num} / 作品${i + 1}</span>
                                    <span class="ml-3 shrink-0 text-base text-neutral-500 sm:text-lg">&nearr;</span>
                                </div>
                            </div>
                        `);
                    }
                }

                // 4枚目：View All Works カード
                slots.push(`
                    <a href="${escapeHtml(worksIndexUrl)}?genre=${encodeURIComponent(activeGenre)}" class="group block bg-white shadow-xs transition hover:-translate-y-0.5 hover:shadow-md">
                        <div class="aspect-[16/10] w-full bg-[#d9d9d9]"></div>
                        <div class="flex items-center justify-between px-6 py-4 text-sm font-normal text-neutral-700 sm:px-7 sm:py-5 sm:text-base">
                            <span>View All Works</span>
                            <span class="ml-3 shrink-0 text-base text-neutral-600 transition group-hover:translate-x-0.5 sm:text-lg">&nearr;</span>
                        </div>
                    </a>
                `);

                gridEl.innerHTML = slots.join('');
            }

            function setActiveGenre(genre) {
                tabButtons.forEach((btn) => {
                    const isActive = btn.dataset.genre === genre;
                    btn.classList.toggle('bg-[#363636]', isActive);
                    btn.classList.toggle('text-white', isActive);
                    btn.classList.toggle('bg-[#8c8c8c]/85', !isActive);
                });
                renderCards(genre);
            }

            tabButtons.forEach((btn) => {
                btn.addEventListener('click', () => {
                    setActiveGenre(btn.dataset.genre);
                });
            });

            function openDrawer() {
                drawerEl.classList.remove('hidden');
                drawerEl.classList.add('flex');
                drawerEl.setAttribute('aria-hidden', 'false');
            }

            function closeDrawer() {
                drawerEl.classList.add('hidden');
                drawerEl.classList.remove('flex');
                drawerEl.setAttribute('aria-hidden', 'true');
            }

            openBtn?.addEventListener('click', openDrawer);
            closeBtn?.addEventListener('click', closeDrawer);

            menuGenreButtons.forEach((btn) => {
                btn.addEventListener('click', () => {
                    const genre = btn.dataset.menuGenre;
                    setActiveGenre(genre);
                    closeDrawer();
                    document.getElementById('works-tabs')?.scrollIntoView({ behavior: 'smooth' });
                });
            });

            setActiveGenre('banner');
        });
    </script>
</body>
</html>