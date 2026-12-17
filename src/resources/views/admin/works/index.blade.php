<!-- http://localhost/admin/works -->
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>作品管理一覧 | SMP</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lexend+Giga:wght@400&family=Noto+Sans+JP:wght@400;500;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body
    class="flex min-h-screen flex-col bg-white text-neutral-800 antialiased selection:bg-[#F6FF00] selection:text-neutral-900"
>
    <x-header variant="admin" />
    <x-drawer-menu />

    @php
        $worksCollection = collect($works ?? []);

        $genreLabels = [
            'web-apps' => 'Web Apps',
            'banners' => 'Banners',
            'illustrations' => 'Illustrations',
            'others' => 'Others',
        ];
    @endphp

    <main class="mx-auto w-full max-w-4xl flex-1 px-7 pt-4 pb-12 sm:pt-5">
        {{-- ページタイトル行 --}}
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-baseline gap-3 pt-1">
                <h1 class="text-xl font-normal leading-none tracking-tight text-neutral-800 sm:text-2xl">
                    Works Admin
                </h1>
                <span class="text-xs text-neutral-500">
                    全 {{ $worksCollection->count() }} 件
                </span>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <a
                    href="{{ Route::has('home') ? route('home') : '/' }}"
                    class="inline-flex items-center gap-1.5 text-xs text-neutral-600 transition hover:text-neutral-900 sm:text-sm"
                >
                    <span aria-hidden="true">&larr;</span>
                    <span>Public Site</span>
                </a>

                <a
                    href="{{ Route::has('admin.works.create') ? route('admin.works.create') : '#' }}"
                    class="inline-flex items-center gap-1.5 bg-[#363636] px-4 py-2 text-xs font-medium text-white shadow-xs transition duration-200 hover:bg-sky-700 sm:text-[13px]"
                >
                    <span>New Work</span>
                    <span aria-hidden="true">+</span>
                </a>

                <form method="POST" action="{{ Route::has('admin.logout') ? route('admin.logout') : '#' }}">
                    @csrf
                    <button
                        type="submit"
                        class="inline-flex cursor-pointer items-center gap-1.5 border border-neutral-300 bg-white px-4 py-2 text-xs font-medium text-neutral-700 shadow-xs transition duration-200 hover:border-neutral-800 hover:text-neutral-950 sm:text-[13px]"
                    >
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </div>

        @if (session('status'))
            <div class="mt-6 border border-sky-700/30 bg-sky-400/15 px-4 py-3 text-xs text-sky-900">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mt-6 border border-red-300 bg-red-50 px-4 py-3 text-xs text-red-800">
                <p class="font-medium">入力内容を確認してください（{{ $errors->count() }}件のエラー）：</p>
                <ul class="mt-1.5 list-disc space-y-1 pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- ステータス絞り込みバー --}}
        <section class="mt-6 bg-white px-6 py-4 shadow-[0_2px_12px_rgba(0,0,0,0.08)] sm:px-7">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div class="flex items-center gap-2" role="tablist" aria-label="ステータス絞り込み">
                    <button
                        type="button"
                        data-status-filter="all"
                        class="cursor-pointer border px-3 py-1.5 text-xs font-medium transition"
                        style="border-color: #0369a1; background-color: #0369a1; color: #ffffff;"
                    >
                        All（{{ $worksCollection->count() }}）
                    </button>
                    <button
                        type="button"
                        data-status-filter="draft"
                        class="cursor-pointer border border-neutral-300 bg-white px-3 py-1.5 text-xs font-medium text-neutral-700 transition hover:border-neutral-800 hover:text-neutral-950"
                    >
                        Draft（{{ $worksCollection->where('status', 'draft')->count() }}）
                    </button>
                    <button
                        type="button"
                        data-status-filter="published"
                        class="cursor-pointer border border-neutral-300 bg-white px-3 py-1.5 text-xs font-medium text-neutral-700 transition hover:border-neutral-800 hover:text-neutral-950"
                    >
                        Published（{{ $worksCollection->where('status', 'published')->count() }}）
                    </button>
                </div>

                <p class="text-[11px] text-neutral-500">
                    Draft（下書き・一時保存中）もここから編集画面へ開けます
                </p>
            </div>
        </section>

        {{-- 作品リスト --}}
        <div id="admin-works-list" class="mt-6 space-y-5">
            @forelse ($worksCollection as $work)
                @php
                    $isPublished = ($work->status ?? 'draft') === 'published';
                    $editUrl = Route::has('admin.works.edit')
                        ? route('admin.works.edit', $work)
                        : '#';
                    $destroyUrl = Route::has('admin.works.destroy')
                        ? route('admin.works.destroy', $work)
                        : '#';

                    $genreKey = (string) ($work->genre ?? '');
                    $genreLabel = $work->genre_label ?? ($genreLabels[$genreKey] ?? strtoupper($genreKey));

                    $imagePath = $work->list_image_path ?? $work->detail_image_path ?? '';
                    $imageUrl = filled($imagePath)
                        ? (\Illuminate\Support\Str::startsWith((string) $imagePath, ['http://', 'https://', '/'])
                            ? (string) $imagePath
                            : \Illuminate\Support\Facades\Storage::url((string) $imagePath))
                        : null;
                    $thumbnailName = filled($work->thumbnail_name ?? '')
                        ? (string) $work->thumbnail_name
                        : (filled($imagePath) ? basename((string) $imagePath) : '');

                    $durationText = filled($work->duration ?? '')
                        ? (string) $work->duration
                        : '-';

                    $updatedAtText = '-';
                    if (! empty($work->updated_at)) {
                        $updatedAtText = is_object($work->updated_at) && method_exists($work->updated_at, 'format')
                            ? $work->updated_at->format('Y/m/d')
                            : (string) $work->updated_at;
                    }
                @endphp

                <article
                    data-work-card
                    data-status="{{ $work->status ?? 'draft' }}"
                    class="bg-white p-6 shadow-[0_2px_12px_rgba(0,0,0,0.08)] transition duration-200 hover:shadow-[0_6px_20px_rgba(0,0,0,0.1)] sm:p-7"
                >
                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-12 sm:items-center sm:gap-7">
                        {{-- サムネイル（4:3） --}}
                        <a
                            href="{{ $editUrl }}"
                            class="relative flex aspect-[4/3] w-full items-center justify-center overflow-hidden border border-neutral-200 bg-neutral-50 sm:col-span-4"
                        >
                            @if ($imageUrl)
                                <img
                                    src="{{ $imageUrl }}"
                                    alt="{{ $work->title ?? '' }}"
                                    class="h-full w-full object-cover"
                                >
                            @elseif (filled($thumbnailName))
                                <span class="px-3 text-center text-[11px] text-neutral-500">
                                    {{ $thumbnailName }}
                                </span>
                            @else
                                <span class="text-[11px] text-neutral-400">No Image</span>
                            @endif
                        </a>

                        {{-- 作品情報とアクション --}}
                        <div class="min-w-0 sm:col-span-8">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <div class="flex flex-wrap items-center gap-2.5">
                                    <span
                                        class="whitespace-nowrap border px-2.5 py-1 text-[11px] font-medium leading-none {{ $isPublished ? 'border-sky-700/30 bg-sky-400/15 text-sky-800' : 'border-neutral-300 bg-neutral-100 text-neutral-600' }}"
                                    >
                                        {{ $isPublished ? 'Published（公開・保存済み）' : 'Draft（下書き・一時保存中）' }}
                                    </span>

                                    <span class="text-xs font-medium" style="color: #0369a1;">
                                        {{ $genreLabel }}
                                    </span>
                                </div>

                                <span class="text-[11px] text-neutral-400">
                                    更新：{{ $updatedAtText }}
                                </span>
                            </div>

                            <h2 class="mt-3 text-base font-medium text-neutral-800 sm:text-lg">
                                <a
                                    href="{{ $editUrl }}"
                                    class="transition duration-200 hover:underline hover:underline-offset-4"
                                    onmouseover="this.style.color='#0369a1'"
                                    onmouseout="this.style.color=''"
                                >
                                    {{ $work->title ?? '' }}
                                </a>
                            </h2>

                            <dl class="mt-3 flex flex-wrap gap-x-6 gap-y-1.5 text-xs text-neutral-600">
                                <div>
                                    <dt class="inline text-neutral-400">Type:</dt>
                                    <dd class="inline text-neutral-700">{{ filled($work->type ?? '') ? $work->type : '-' }}</dd>
                                </div>
                                <div>
                                    <dt class="inline text-neutral-400">Duration:</dt>
                                    <dd class="inline text-neutral-700">{{ $durationText }}</dd>
                                </div>
                            </dl>

                            <div class="mt-5 flex flex-wrap items-center justify-end gap-2.5 border-t border-neutral-100 pt-4">
                                <a
                                    href="{{ $editUrl }}"
                                    class="inline-flex items-center gap-1.5 border px-4 py-1.5 text-xs font-medium text-white shadow-xs transition duration-200"
                                    style="border-color: #0369a1; background-color: #0369a1;"
                                    onmouseover="this.style.backgroundColor='#075985'; this.style.borderColor='#075985'"
                                    onmouseout="this.style.backgroundColor='#0369a1'; this.style.borderColor='#0369a1'"
                                >
                                    <span>Edit</span>
                                    <span aria-hidden="true">&nearr;</span>
                                </a>

                                <form
                                    method="POST"
                                    action="{{ $destroyUrl }}"
                                    data-delete-form
                                    data-work-title="{{ $work->title ?? 'この作品' }}"
                                >
                                    @csrf
                                    @method('DELETE')
                                    <button
                                        type="submit"
                                        class="inline-flex cursor-pointer items-center justify-center border border-neutral-200 bg-white p-2 text-neutral-500 transition duration-200 hover:border-red-300 hover:bg-red-50/60 hover:text-red-600"
                                        aria-label="{{ $work->title ?? '作品' }} を削除"
                                        title="削除"
                                    >
                                        <svg
                                            xmlns="http://www.w3.org/2000/svg"
                                            viewBox="0 0 24 24"
                                            fill="none"
                                            stroke="currentColor"
                                            stroke-width="1.75"
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            class="h-3.5 w-3.5"
                                            aria-hidden="true"
                                        >
                                            <path d="M3 6h18" />
                                            <path d="M8 6V4h8v2" />
                                            <path d="M19 6l-1 14H6L5 6" />
                                            <path d="M10 11v6" />
                                            <path d="M14 11v6" />
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </article>
            @empty
                <div class="bg-white p-10 text-center shadow-[0_2px_12px_rgba(0,0,0,0.08)]">
                    <p class="text-xs text-neutral-500 sm:text-sm">登録されている作品はまだありません。</p>
                </div>
            @endforelse
        </div>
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

            const filterButtons = Array.from(document.querySelectorAll('[data-status-filter]'));
            const workCards = Array.from(document.querySelectorAll('[data-work-card]'));

            const setActiveButton = (activeBtn) => {
                filterButtons.forEach((btn) => {
                    const isActive = btn === activeBtn;
                    btn.style.borderColor = isActive ? '#0369a1' : '';
                    btn.style.backgroundColor = isActive ? '#0369a1' : '';
                    btn.style.color = isActive ? '#ffffff' : '';
                    btn.classList.toggle('border-neutral-300', !isActive);
                    btn.classList.toggle('bg-white', !isActive);
                    btn.classList.toggle('text-neutral-700', !isActive);
                });
            };

            filterButtons.forEach((btn) => {
                btn.addEventListener('click', () => {
                    const selected = btn.getAttribute('data-status-filter');
                    setActiveButton(btn);

                    workCards.forEach((card) => {
                        const cardStatus = card.getAttribute('data-status');
                        const shouldShow = selected === 'all' || cardStatus === selected;
                        card.classList.toggle('hidden', !shouldShow);
                    });
                });
            });

            document.querySelectorAll('[data-delete-form]').forEach((form) => {
                form.addEventListener('submit', (event) => {
                    const title = form.getAttribute('data-work-title') || 'この作品';
                    if (!window.confirm(`「${title}」を削除しますか？この操作は取り消せません。`)) {
                        event.preventDefault();
                    }
                });
            });
        });
    </script>
</body>
</html>