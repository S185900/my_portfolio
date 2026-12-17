<!-- http://localhost/works/{work} -->
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $work->title ?? '作品詳細' }} | SMP</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lexend+Giga:wght@400&family=Noto+Sans+JP:wght@400;500;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body
    class="bg-white text-neutral-800 antialiased selection:bg-[#F6FF00] selection:text-neutral-900"
>
    <x-header />
    <x-drawer-menu />

    @php
        $genreKey = strtolower(trim((string) ($work->genre ?? 'others')));
        $genreLabels = [
            'web-apps' => 'Web Apps',
            'banners' => 'Banners',
            'illustrations' => 'Illustrations',
            'others' => 'Others',
        ];
        $genreDisplay = $genreLabels[$genreKey] ?? strtoupper($genreKey !== '' ? $genreKey : 'OTHERS');
        $genreText = 'Genre: ' . $genreDisplay;
        $isWebApp = $genreKey === 'web-apps';

        $resolveMediaUrl = static function ($path): ?string {
            if (! is_string($path) || trim($path) === '') {
                return null;
            }

            $trimmed = trim($path);
            if (\Illuminate\Support\Str::startsWith($trimmed, ['http://', 'https://', '/'])) {
                return $trimmed;
            }

            return \Illuminate\Support\Facades\Storage::url(ltrim($trimmed, '/'));
        };

        $mainImageUrl = $resolveMediaUrl(
            $work->detail_image_path ?? $work->list_image_path ?? $work->thumbnail_path ?? null
        );

        $durationText = '-';
        if (filled($work->duration ?? null)) {
            $durationText = (string) $work->duration;
        } else {
            $start = trim((string) ($work->duration_start ?? ''));
            $end = trim((string) ($work->duration_end ?? ''));
            if ($start !== '' && $end !== '') {
                $durationText = $start === $end ? $start : "{$start}-{$end}";
            } elseif ($start !== '') {
                $durationText = $start;
            } elseif ($end !== '') {
                $durationText = $end;
            }
        }

        $parseListItems = static function ($value): array {
            if (is_array($value)) {
                return array_values(array_filter(
                    array_map(static fn ($v) => trim((string) $v), $value),
                    static fn ($v) => $v !== ''
                ));
            }

            if (! is_string($value) || trim($value) === '') {
                return [];
            }

            $decoded = json_decode($value, true);
            if (is_array($decoded)) {
                return array_values(array_filter(
                    array_map(static fn ($v) => trim((string) $v), $decoded),
                    static fn ($v) => $v !== ''
                ));
            }

            $parts = preg_split('/[\r\n,、]+/u', $value) ?: [];

            return array_values(array_filter(
                array_map(static fn ($v) => trim($v), $parts),
                static fn ($v) => $v !== ''
            ));
        };

        $toolsList = $parseListItems($work->tools ?? null);
        $techStackList = $parseListItems($work->tech_stack ?? null);

        $flowsCollection = collect($work->flows ?? []);
        if ($flowsCollection->isNotEmpty() && isset($flowsCollection->first()->sort_order)) {
            $flowsCollection = $flowsCollection->sortBy('sort_order')->values();
        }
    @endphp

    <main class="mx-auto max-w-4xl px-7 pt-4 pb-20 sm:pt-5">

        {{-- タイトル行 ＋ 管理ボタン --}}
        <div class="flex flex-col gap-2 sm:flex-row sm:items-start sm:justify-between">
            <h1 class="pt-1 text-xl font-normal tracking-tight text-neutral-800 sm:text-2xl">
                {{ $work->title ?? '' }}
            </h1>

            @auth
                <div class="flex items-center gap-2.5 sm:-mt-1">
                    <a
                        href="{{ Route::has('admin.works.edit') ? route('admin.works.edit', $work) : url('/admin/works/' . $work->id . '/edit') }}"
                        class="inline-flex items-center gap-1.5 border px-4 py-1.5 text-xs font-medium text-white transition"
                        style="border-color: #0369a1; background-color: #0369a1;"
                        onmouseover="this.style.backgroundColor='#075985'; this.style.borderColor='#075985'"
                        onmouseout="this.style.backgroundColor='#0369a1'; this.style.borderColor='#0369a1'"
                    >
                        <span>Edit</span>
                        <span aria-hidden="true">&nearr;</span>
                    </a>

                    <form method="POST" action="{{ Route::has('admin.logout') ? route('admin.logout') : '#' }}">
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
            @endauth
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

                @if (filled($work->about ?? null))
                    <div>
                        <h2 class="font-medium text-neutral-800">About</h2>
                        <p class="mt-0.5 break-words whitespace-pre-line text-neutral-600">
                            {{ $work->about }}
                        </p>
                    </div>
                @endif

                @if (filled($work->point ?? null))
                    <div>
                        <h2 class="font-medium text-neutral-800">Point</h2>
                        <p class="mt-0.5 break-words whitespace-pre-line text-neutral-600">
                            {{ $work->point }}
                        </p>
                    </div>
                @endif

                @if (filled($work->target ?? null))
                    <div>
                        <h2 class="font-medium text-neutral-800">Target</h2>
                        <p class="mt-0.5 break-words whitespace-pre-line text-neutral-600">
                            {{ $work->target }}
                        </p>
                    </div>
                @endif

                @if (filled($work->purpose ?? null))
                    <div>
                        <h2 class="font-medium text-neutral-800">Purpose</h2>
                        <p class="mt-0.5 break-words whitespace-pre-line text-neutral-600">
                            {{ $work->purpose }}
                        </p>
                    </div>
                @endif

                @if ($isWebApp && $flowsCollection->isNotEmpty())
                    <div id="webapp-userflow-cta" class="flex justify-center pt-2">
                        <a
                            href="#user-flow"
                            class="inline-flex items-center gap-2 bg-[#363636] px-5 py-2.5 text-xs font-medium text-white shadow-xs transition duration-200 hover:bg-[#F6FF00] hover:text-neutral-900 sm:text-sm"
                        >
                            <span>User Flow</span>
                            <span aria-hidden="true">&searr;</span>
                        </a>
                    </div>
                @endif
            </div>

            <div class="sm:col-span-8">
                {{-- PC表示時のみメインビジュアルの上に配置 --}}
                <div class="mb-2 hidden justify-end sm:flex">
                    <p id="detail-genre-label" class="text-sm tracking-wide text-neutral-700 sm:text-base">
                        {{ $genreText }}
                    </p>
                </div>

                <div class="aspect-[4/3] w-full overflow-hidden bg-white shadow-[0_2px_12px_rgba(0,0,0,0.08)]">
                    @if ($mainImageUrl)
                        <img
                            src="{{ $mainImageUrl }}"
                            alt="{{ $work->title ?? '' }}"
                            class="h-full w-full object-cover"
                        >
                    @else
                        <div class="flex h-full w-full items-center justify-center bg-neutral-100 text-xs tracking-widest text-neutral-400">
                            NO IMAGE
                        </div>
                    @endif
                </div>
            </div>
        </section>

        {{-- 中段：Information Architecture / Design（2カラム白カード） --}}
        @if (filled($work->information_architecture ?? null) || filled($work->design ?? null))
            <section class="mt-10 grid grid-cols-1 gap-6 sm:grid-cols-2 sm:gap-7">
                <div class="bg-white p-6 shadow-[0_2px_12px_rgba(0,0,0,0.08)] sm:p-7">
                    <h2 class="text-sm font-medium text-neutral-800">Information Architecture</h2>
                    <div class="mt-3 text-xs leading-relaxed text-neutral-600 sm:text-[13px]">
                        @if (filled($work->information_architecture ?? null))
                            <p class="break-words whitespace-pre-line">{{ $work->information_architecture }}</p>
                        @else
                            <p class="text-neutral-400">-</p>
                        @endif
                    </div>
                </div>

                <div class="bg-white p-6 shadow-[0_2px_12px_rgba(0,0,0,0.08)] sm:p-7">
                    <h2 class="text-sm font-medium text-neutral-800">Design</h2>
                    <div class="mt-3 text-xs leading-relaxed text-neutral-600 sm:text-[13px]">
                        @if (filled($work->design ?? null))
                            <p class="break-words whitespace-pre-line">{{ $work->design }}</p>
                        @else
                            <p class="text-neutral-400">-</p>
                        @endif
                    </div>
                </div>
            </section>
        @endif

        {{-- 下段：左に Type / Duration、右に Tools（2カラム白カード） --}}
        <section class="mt-6 grid grid-cols-1 gap-6 sm:grid-cols-12 sm:gap-7">
            <div class="bg-white p-6 shadow-[0_2px_12px_rgba(0,0,0,0.08)] sm:col-span-4 sm:p-7">
                <dl class="space-y-4 text-xs leading-relaxed sm:text-[13px]">
                    <div>
                        <dt class="font-medium text-neutral-800">Type</dt>
                        <dd class="mt-0.5 text-neutral-600">{{ filled($work->type ?? null) ? $work->type : '-' }}</dd>
                    </div>

                    <div>
                        <dt class="font-medium text-neutral-800">Duration</dt>
                        <dd class="mt-0.5 text-neutral-600">{{ $durationText }}</dd>
                    </div>
                </dl>
            </div>

            <div class="bg-white p-6 shadow-[0_2px_12px_rgba(0,0,0,0.08)] sm:col-span-8 sm:p-7">
                <h2 class="text-sm font-medium text-neutral-800">Tools</h2>
                @if (count($toolsList) > 0)
                    <div class="mt-3 flex flex-wrap gap-2">
                        @foreach ($toolsList as $tool)
                            <span class="rounded-xs bg-[#8c8c8c]/25 px-3 py-1 text-xs text-neutral-800">
                                {{ $tool }}
                            </span>
                        @endforeach
                    </div>
                @else
                    <p class="mt-3 text-xs text-neutral-400 sm:text-[13px]">-</p>
                @endif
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
                                @if (filled($work->url ?? null))
                                    <a
                                        href="{{ $work->url }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="block break-all [overflow-wrap:anywhere] underline decoration-neutral-400 underline-offset-2 transition hover:text-neutral-900"
                                    >
                                        {{ $work->url }}
                                    </a>
                                @else
                                    <span class="text-neutral-400">-</span>
                                @endif
                            </dd>
                        </div>

                        <div class="min-w-0">
                            <dt class="font-medium text-neutral-800">GitHub</dt>
                            <dd class="mt-0.5 text-neutral-600">
                                @if (filled($work->github_url ?? null))
                                    <a
                                        href="{{ $work->github_url }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="block break-all [overflow-wrap:anywhere] underline decoration-neutral-400 underline-offset-2 transition hover:text-neutral-900"
                                    >
                                        {{ $work->github_url }}
                                    </a>
                                @else
                                    <span class="text-neutral-400">-</span>
                                @endif
                            </dd>
                        </div>
                    </dl>
                </div>

                <div class="min-w-0 bg-white p-6 shadow-[0_2px_12px_rgba(0,0,0,0.08)] sm:col-span-8 sm:p-7">
                    <h2 class="text-sm font-medium text-neutral-800">Tech Stack</h2>
                    @if (count($techStackList) > 0)
                        <div class="mt-3 flex flex-wrap gap-2">
                            @foreach ($techStackList as $tech)
                                <span class="rounded-xs bg-[#8c8c8c]/25 px-3 py-1 text-xs text-neutral-800">
                                    {{ $tech }}
                                </span>
                            @endforeach
                        </div>
                    @else
                        <p class="mt-3 text-xs text-neutral-400 sm:text-[13px]">-</p>
                    @endif
                </div>
            </section>
        @endif

        {{-- Web Apps 用：User Flow セクション --}}
        @if ($isWebApp && $flowsCollection->isNotEmpty())
            <section id="user-flow" class="mt-16 scroll-mt-20 space-y-10">
                <h2 class="text-xl font-medium tracking-tight text-neutral-800 sm:text-2xl">
                    User Flow
                </h2>

                @foreach ($flowsCollection as $flow)
                    @php
                        $flowImageUrl = $resolveMediaUrl($flow->image_path ?? null);
                        $flowTitle = $flow->page_title ?? $flow->title ?? '';
                    @endphp
                    <div class="grid grid-cols-1 gap-6 sm:grid-cols-12 sm:items-start sm:gap-8">
                        <div class="bg-white p-5 shadow-[0_2px_12px_rgba(0,0,0,0.08)] sm:col-span-8 sm:p-6">
                            <div class="aspect-[2/1] w-full overflow-hidden bg-neutral-50">
                                @if ($flowImageUrl)
                                    <img
                                        src="{{ $flowImageUrl }}"
                                        alt="{{ $flowTitle }}"
                                        class="h-full w-full object-contain"
                                    >
                                @else
                                    <div class="flex h-full w-full items-center justify-center text-xs text-neutral-400">
                                        NO IMAGE
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="text-xs leading-relaxed text-neutral-700 sm:col-span-4 sm:text-[13px]">
                            @if (filled($flowTitle))
                                <h3 class="text-left font-medium text-neutral-800">{{ $flowTitle }}</h3>
                            @endif
                            @if (filled($flow->description ?? null))
                                <p class="mt-1 break-words whitespace-pre-line text-neutral-600">{{ $flow->description }}</p>
                            @endif
                        </div>
                    </div>
                @endforeach
            </section>
        @endif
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