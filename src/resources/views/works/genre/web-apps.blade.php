<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Web Apps | SMP</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lexend+Giga:wght@400&family=Noto+Sans+JP:wght@400&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body
    class="bg-white text-neutral-800 antialiased selection:bg-[#F6FF00] selection:text-neutral-900"
>
    <x-header />
    <x-drawer-menu />

    <main class="mx-auto max-w-4xl px-7 py-10">
        <h1 class="text-2xl font-medium tracking-tight text-neutral-800 sm:text-3xl">
            Web Apps.
        </h1>

        <div class="mt-9 space-y-10 sm:mt-11 sm:space-y-12">
            @forelse ($works ?? [] as $index => $work)
                @php
                    $number = str_pad($index + 1, 2, '0', STR_PAD_LEFT);
                    $detailUrl = Route::has('works.show')
                        ? route('works.show', $work)
                        : url('/works/' . $work->id);

                    // 画像パスの取得（プロジェクトのカラム名に合わせて調整してください）
                    $rawImage = $work->thumbnail_path
                        ?? $work->list_image_path
                        ?? $work->image_path
                        ?? $work->main_image_path
                        ?? null;

                    $imageUrl = null;
                    if (!empty($rawImage)) {
                        if (\Illuminate\Support\Str::startsWith($rawImage, ['http://', 'https://', '/'])) {
                            $imageUrl = $rawImage;
                        } else {
                            $imageUrl = \Illuminate\Support\Facades\Storage::disk('public')->url(ltrim($rawImage, '/'));
                        }
                    }
                @endphp

                <article class="group grid grid-cols-1 gap-5 sm:grid-cols-12 sm:items-start sm:gap-8">
                    <a
                        href="{{ $detailUrl }}"
                        class="relative block aspect-[4/3] w-full overflow-hidden bg-white shadow-[0_2px_12px_rgba(0,0,0,0.08)] transition duration-200 hover:shadow-[0_6px_20px_rgba(0,0,0,0.12)] sm:col-span-7"
                    >
                        @if ($imageUrl)
                            <img
                                src="{{ $imageUrl }}"
                                alt="{{ $work->title ?? '' }}"
                                class="h-full w-full object-cover transition duration-300 group-hover:scale-105"
                            >
                        @endif

                        <span
                            class="pointer-events-none absolute right-3 bottom-3 inline-flex items-center gap-1.5 bg-[#363636] px-4 py-2 text-xs font-medium tracking-wide text-white opacity-0 shadow-xs transition duration-200 group-hover:opacity-100 sm:text-sm"
                        >
                            <span>Detail</span>
                            <span aria-hidden="true">&nearr;</span>
                        </span>
                    </a>

                    <div class="pt-0.5 sm:col-span-5 sm:pt-1">
                        <h2 class="text-base font-normal text-neutral-800 sm:text-lg">
                            <a
                                href="{{ $detailUrl }}"
                                class="border-b border-neutral-500 pb-0.5 transition hover:opacity-70"
                            >
                                {{ $number }} / {{ $work->title }}
                            </a>
                        </h2>

                        <dl class="mt-4 space-y-3 text-xs leading-relaxed text-neutral-700 sm:text-[13px]">
                            <div>
                                <dt class="text-neutral-500">Type</dt>
                                <dd class="mt-0.5 text-neutral-800">{{ $work->type ?? '-' }}</dd>
                            </div>

                            <div>
                                <dt class="text-neutral-500">Duration</dt>
                                <dd class="mt-0.5 text-neutral-800">{{ $work->duration ?? '-' }}</dd>
                            </div>

                            <div>
                                <dt class="text-neutral-500">Tool</dt>
                                <dd class="mt-0.5 text-neutral-800">{{ $work->tool ?? '-' }}</dd>
                            </div>
                        </dl>
                    </div>
                </article>
            @empty
                <p class="text-sm text-neutral-500">
                    まだ作品が登録されていません。
                </p>
            @endforelse
        </div>
    </main>

    <x-footer />

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const drawer = document.getElementById('drawer-menu');
            const openBtn = document.getElementById('drawer-open');
            const closeBtn = document.getElementById('drawer-close');

            if (!drawer || !openBtn || !closeBtn) return;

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
        });
    </script>
</body>
</html>