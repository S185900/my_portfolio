<!-- http://localhost/admin/works/{work}/edit -->
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>作品編集 | SMP</title>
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
        $maxFlowCount = 6;

        $currentGenre = old('genre', $work->genre ?? 'banners');
        $isWebApp = $currentGenre === 'web-apps';

        $thumbnailPath = $work->list_image_path ?? $work->detail_image_path ?? '';
        $thumbnailName = $thumbnailPath !== '' ? basename($thumbnailPath) : '';

        $durationValue = old('duration', $work->duration ?? '');

        $toolsValue = old('tools');
        if ($toolsValue === null) {
            $toolsValue = is_array($work->tools ?? null)
                ? implode(', ', $work->tools)
                : (string) ($work->tools ?? '');
        }

        $techStackValue = old('tech_stack');
        if ($techStackValue === null) {
            $techStackValue = is_array($work->tech_stack ?? null)
                ? implode(', ', $work->tech_stack)
                : (string) ($work->tech_stack ?? '');
        }

        $existingFlows = [];
        if (isset($work->flows)) {
            $flowIndex = 1;
            foreach ($work->flows as $flow) {
                $existingFlows[$flowIndex] = [
                    'image_name' => filled($flow->image_path ?? null) ? basename((string) $flow->image_path) : '',
                    'title' => (string) ($flow->page_title ?? $flow->title ?? ''),
                    'description' => (string) ($flow->description ?? ''),
                ];
                $flowIndex++;
            }
        }

        // 既存データまたは入力値がある Flow 数を初期表示数にする（最低3件）
        $populatedFlowCount = 3;
        for ($i = 1; $i <= $maxFlowCount; $i++) {
            $flow = $existingFlows[$i] ?? [];
            $hasValue = filled(old("flows.$i.title", $flow['title'] ?? ''))
                || filled(old("flows.$i.description", $flow['description'] ?? ''))
                || filled($flow['image_name'] ?? '');
            if ($hasValue && $i > $populatedFlowCount) {
                $populatedFlowCount = $i;
            }
        }
    @endphp

    <main class="mx-auto w-full max-w-4xl flex-1 px-7 pt-4 pb-10 sm:pt-5">
        {{-- ページタイトル行 --}}
        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-center gap-3 pt-1">
                <h1 class="text-xl font-normal leading-none tracking-tight text-neutral-800 sm:text-2xl">
                    Edit Work
                </h1>
                <span
                    class="-translate-y-[1px] whitespace-nowrap border px-2.5 py-1.5 text-[11px] font-medium leading-none {{ ($work->status ?? 'draft') === 'published' ? 'border-sky-700/30 bg-sky-400/15 text-sky-800' : 'border-neutral-300 bg-neutral-100 text-neutral-600' }}"
                >
                    {{ ($work->status ?? 'draft') === 'published' ? 'Published（公開・保存済み）' : 'Draft（下書き・一時保存中）' }}
                </span>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <a
                    href="{{ route('admin.works.index') }}"
                    class="inline-flex items-center gap-1.5 text-xs text-neutral-600 transition hover:text-neutral-900 sm:text-sm"
                >
                    <span aria-hidden="true">&larr;</span>
                    <span>Back to Works</span>
                </a>

                <button
                    type="submit"
                    form="work-delete-form"
                    onclick="return confirm('この作品を削除しますか？この操作は取り消せません。');"
                    class="inline-flex cursor-pointer items-center gap-1.5 border border-neutral-300 bg-white px-4 py-2 text-xs font-medium text-neutral-600 shadow-xs transition duration-200 hover:border-red-300 hover:bg-red-50/60 hover:text-red-600 sm:text-[13px]"
                >
                    <span>Delete</span>
                </button>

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
            <div class="mt-6 border border-sky-300 bg-sky-50/80 px-4 py-3 text-xs text-sky-900">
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

        <form
            id="work-edit-form"
            method="POST"
            action="{{ Route::has('admin.works.update') ? route('admin.works.update', $work) : '#' }}"
            enctype="multipart/form-data"
            class="mt-6 space-y-6"
        >
            @csrf
            @method('PUT')

            {{-- 基本情報・概要（白カード） --}}
            <section class="bg-white p-6 shadow-[0_2px_12px_rgba(0,0,0,0.08)] sm:p-7">
                <h2 class="mb-2 text-base font-medium" style="color: #0369a1;">Basic Information</h2>

                <div class="mt-5 grid grid-cols-1 gap-5 sm:grid-cols-12">
                    <div class="min-w-0 sm:col-span-8">
                        <label for="title" class="block text-xs font-medium text-neutral-700 sm:text-[13px]">
                            Title
                        </label>
                        <input
                            id="title"
                            name="title"
                            type="text"
                            value="{{ old('title', $work->title ?? '') }}"
                            placeholder="例：01 / 作品タイトル"
                            class="mt-2.5 block w-full min-w-0 border border-neutral-200 bg-white px-3.5 py-2 text-xs text-neutral-800 shadow-[0_2px_8px_rgba(0,0,0,0.04)] transition focus:border-neutral-800 focus:outline-none sm:text-[13px]"
                        >
                        @error('title')
                            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="min-w-0 sm:col-span-4">
                        <label for="genre" class="block text-xs font-medium text-neutral-700 sm:text-[13px]">
                            Genre
                        </label>
                        <select
                            id="genre"
                            name="genre"
                            class="mt-2.5 block w-full min-w-0 border border-neutral-200 bg-white px-3.5 py-2 text-xs text-neutral-800 shadow-[0_2px_8px_rgba(0,0,0,0.04)] transition focus:border-neutral-800 focus:outline-none sm:text-[13px]"
                        >
                            <option value="web-apps" @selected($currentGenre === 'web-apps')>Web Apps</option>
                            <option value="banners" @selected($currentGenre === 'banners')>Banners</option>
                            <option value="illustrations" @selected($currentGenre === 'illustrations')>Illustrations</option>
                            <option value="others" @selected($currentGenre === 'others')>Others</option>
                        </select>
                        @error('genre')
                            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="mt-6 space-y-6">
                    <div class="min-w-0">
                        <label for="about" class="block text-xs font-medium text-neutral-700 sm:text-[13px]">
                            About
                        </label>
                        <textarea
                            id="about"
                            name="about"
                            rows="2"
                            class="mt-2.5 block w-full min-w-0 border border-neutral-200 bg-white px-3.5 py-2 text-xs leading-relaxed text-neutral-800 shadow-[0_2px_8px_rgba(0,0,0,0.04)] transition focus:border-neutral-800 focus:outline-none sm:text-[13px]"
                        >{{ old('about', $work->about ?? '') }}</textarea>
                        @error('about')
                            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="min-w-0">
                        <label for="point" class="block text-xs font-medium text-neutral-700 sm:text-[13px]">
                            Point
                        </label>
                        <textarea
                            id="point"
                            name="point"
                            rows="3"
                            class="mt-2.5 block w-full min-w-0 border border-neutral-200 bg-white px-3.5 py-2 text-xs leading-relaxed text-neutral-800 shadow-[0_2px_8px_rgba(0,0,0,0.04)] transition focus:border-neutral-800 focus:outline-none sm:text-[13px]"
                        >{{ old('point', $work->point ?? '') }}</textarea>
                        @error('point')
                            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                        <div class="min-w-0">
                            <label for="target" class="block text-xs font-medium text-neutral-700 sm:text-[13px]">
                                Target
                            </label>
                            <textarea
                                id="target"
                                name="target"
                                rows="2"
                                class="mt-2.5 block w-full min-w-0 border border-neutral-200 bg-white px-3.5 py-2 text-xs leading-relaxed text-neutral-800 shadow-[0_2px_8px_rgba(0,0,0,0.04)] transition focus:border-neutral-800 focus:outline-none sm:text-[13px]"
                            >{{ old('target', $work->target ?? '') }}</textarea>
                            @error('target')
                                <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="min-w-0">
                            <label for="purpose" class="block text-xs font-medium text-neutral-700 sm:text-[13px]">
                                Purpose
                            </label>
                            <textarea
                                id="purpose"
                                name="purpose"
                                rows="2"
                                class="mt-2.5 block w-full min-w-0 border border-neutral-200 bg-white px-3.5 py-2 text-xs leading-relaxed text-neutral-800 shadow-[0_2px_8px_rgba(0,0,0,0.04)] transition focus:border-neutral-800 focus:outline-none sm:text-[13px]"
                            >{{ old('purpose', $work->purpose ?? '') }}</textarea>
                            @error('purpose')
                                <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>
            </section>

            {{-- メインビジュアル画像（白カード） --}}
            <section class="bg-white p-6 shadow-[0_2px_12px_rgba(0,0,0,0.08)] sm:p-7">
                <h2 class="mb-2 text-base font-medium" style="color: #0369a1;">Main Visual</h2>
                <p class="mt-1.5 text-xs text-neutral-500">
                    モックアップ加工済みの画像（4:3 比率推奨）を選択してください。変更しない場合はそのままで構いません。
                </p>

                @if (filled($thumbnailName))
                    <p class="mt-2.5 text-xs text-neutral-600">
                        現在の画像：<span class="font-medium text-neutral-800">{{ $thumbnailName }}</span>
                    </p>
                @endif

                <div class="mt-2.5 min-w-0">
                    <input
                        id="thumbnail"
                        name="thumbnail"
                        type="file"
                        accept="image/*"
                        class="block w-full min-w-0 cursor-pointer border border-neutral-200 bg-white px-3.5 py-2 text-xs text-neutral-700 shadow-[0_2px_8px_rgba(0,0,0,0.04)] file:mr-4 file:border-0 file:bg-[#363636] file:px-3 file:py-1.5 file:text-xs file:font-medium file:text-white hover:file:bg-sky-700 sm:text-[13px]"
                    >
                    @error('thumbnail')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </section>

            {{-- Information Architecture / Design（2カラム白カード） --}}
            <section class="grid grid-cols-1 gap-6 sm:grid-cols-2 sm:gap-7">
                <div class="min-w-0 bg-white p-6 shadow-[0_2px_12px_rgba(0,0,0,0.08)] sm:p-7">
                    <label for="information_architecture" class="block text-base font-medium" style="color: #0369a1;">
                        Information Architecture
                    </label>
                    <textarea
                        id="information_architecture"
                        name="information_architecture"
                        rows="6"
                        class="mt-2.5 block w-full min-w-0 border border-neutral-200 bg-white px-3.5 py-2 text-xs leading-relaxed text-neutral-800 shadow-[0_2px_8px_rgba(0,0,0,0.04)] transition focus:border-neutral-800 focus:outline-none sm:text-[13px]"
                    >{{ old('information_architecture', $work->information_architecture ?? '') }}</textarea>
                    @error('information_architecture')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="min-w-0 bg-white p-6 shadow-[0_2px_12px_rgba(0,0,0,0.08)] sm:p-7">
                    <label for="design" class="block text-base font-medium" style="color: #0369a1;">
                        Design
                    </label>
                    <textarea
                        id="design"
                        name="design"
                        rows="6"
                        class="mt-2.5 block w-full min-w-0 border border-neutral-200 bg-white px-3.5 py-2 text-xs leading-relaxed text-neutral-800 shadow-[0_2px_8px_rgba(0,0,0,0.04)] transition focus:border-neutral-800 focus:outline-none sm:text-[13px]"
                    >{{ old('design', $work->design ?? '') }}</textarea>
                    @error('design')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </section>

            {{-- Type / Duration / Tools（白カード） --}}
            <section class="grid grid-cols-1 gap-6 sm:grid-cols-12 sm:gap-7">
                <div class="min-w-0 space-y-6 bg-white p-6 shadow-[0_2px_12px_rgba(0,0,0,0.08)] sm:col-span-4 sm:p-7">
                    <div class="min-w-0">
                        <label for="type" class="block text-xs font-medium text-neutral-800 sm:text-[13px]">
                            Type
                        </label>
                        <input
                            id="type"
                            name="type"
                            type="text"
                            value="{{ old('type', $work->type ?? '') }}"
                            placeholder="例：自主制作（授業課題）"
                            class="mt-2.5 block w-full min-w-0 border border-neutral-200 bg-white px-3.5 py-2 text-xs text-neutral-800 shadow-[0_2px_8px_rgba(0,0,0,0.04)] transition focus:border-neutral-800 focus:outline-none sm:text-[13px]"
                        >
                        @error('type')
                            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="min-w-0">
                        <label for="duration" class="block text-xs font-medium text-neutral-800 sm:text-[13px]">
                            Duration
                        </label>
                        <input
                            id="duration"
                            name="duration"
                            type="text"
                            value="{{ $durationValue }}"
                            placeholder="例：2025/11/09-2025/12/20"
                            class="mt-2.5 block w-full min-w-0 border border-neutral-200 bg-white px-3.5 py-2 text-xs text-neutral-800 shadow-[0_2px_8px_rgba(0,0,0,0.04)] transition focus:border-neutral-800 focus:outline-none sm:text-[13px]"
                        >
                        @error('duration')
                            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="min-w-0 bg-white p-6 shadow-[0_2px_12px_rgba(0,0,0,0.08)] sm:col-span-8 sm:p-7">
                    <label for="tools" class="mb-2 block text-base font-medium" style="color: #0369a1;">
                        Tools
                    </label>
                    <p class="mt-1.5 text-xs text-neutral-500">
                        カンマ区切りまたは改行で入力（例：Figma, Procreate, Photoshop）
                    </p>
                    <textarea
                        id="tools"
                        name="tools"
                        rows="4"
                        class="mt-2.5 block w-full min-w-0 border border-neutral-200 bg-white px-3.5 py-2 text-xs leading-relaxed text-neutral-800 shadow-[0_2px_8px_rgba(0,0,0,0.04)] transition focus:border-neutral-800 focus:outline-none sm:text-[13px]"
                    >{{ $toolsValue }}</textarea>
                    @error('tools')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                    @error('tools.*')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </section>

            {{-- Web Apps 専用項目（URL / GitHub / Tech Stack / User Flow） --}}
            @if ($isWebApp)
                <section class="grid grid-cols-1 gap-6 sm:grid-cols-12 sm:gap-7">
                    <div class="min-w-0 space-y-6 bg-white p-6 shadow-[0_2px_12px_rgba(0,0,0,0.08)] sm:col-span-4 sm:p-7">
                        <div class="min-w-0">
                            <label for="url" class="block text-xs font-medium text-neutral-800 sm:text-[13px]">
                                URL
                            </label>
                            <input
                                id="url"
                                name="url"
                                type="text"
                                value="{{ old('url', $work->url ?? '') }}"
                                placeholder="https://..."
                                class="mt-2.5 block w-full min-w-0 border border-neutral-200 bg-white px-3.5 py-2 text-xs text-neutral-800 shadow-[0_2px_8px_rgba(0,0,0,0.04)] transition focus:border-neutral-800 focus:outline-none sm:text-[13px]"
                            >
                            @error('url')
                                <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="min-w-0">
                            <label for="github_url" class="block text-xs font-medium text-neutral-800 sm:text-[13px]">
                                GitHub
                            </label>
                            <input
                                id="github_url"
                                name="github_url"
                                type="text"
                                value="{{ old('github_url', $work->github_url ?? '') }}"
                                placeholder="https://github.com/..."
                                class="mt-2.5 block w-full min-w-0 border border-neutral-200 bg-white px-3.5 py-2 text-xs text-neutral-800 shadow-[0_2px_8px_rgba(0,0,0,0.04)] transition focus:border-neutral-800 focus:outline-none sm:text-[13px]"
                            >
                            @error('github_url')
                                <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="min-w-0 bg-white p-6 shadow-[0_2px_12px_rgba(0,0,0,0.08)] sm:col-span-8 sm:p-7">
                        <label for="tech_stack" class="mb-2 block text-base font-medium" style="color: #0369a1;">
                            Tech Stack
                        </label>
                        <p class="mt-1.5 text-xs text-neutral-500">
                            カンマ区切りまたは改行で入力（例：Laravel, PHP, Tailwind CSS）
                        </p>
                        <textarea
                            id="tech_stack"
                            name="tech_stack"
                            rows="4"
                            class="mt-2.5 block w-full min-w-0 border border-neutral-200 bg-white px-3.5 py-2 text-xs leading-relaxed text-neutral-800 shadow-[0_2px_8px_rgba(0,0,0,0.04)] transition focus:border-neutral-800 focus:outline-none sm:text-[13px]"
                        >{{ $techStackValue }}</textarea>
                        @error('tech_stack')
                            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                        @error('tech_stack.*')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </section>

                <section class="bg-white p-6 shadow-[0_2px_12px_rgba(0,0,0,0.08)] sm:p-7">
                    <h2 class="mb-2 text-base font-medium" style="color: #0369a1;">User Flow（Web Apps）</h2>
                    <p class="mt-1.5 text-xs text-neutral-500">
                        画面ごとのモックアップ画像と説明を入力します。
                    </p>

                    <div id="flow-list" class="mt-6 space-y-10">
                        @for ($i = 1; $i <= $maxFlowCount; $i++)
                            @php
                                $flow = $existingFlows[$i] ?? [];
                                $flowTitle = old("flows.$i.title", $flow['title'] ?? '');
                                $flowDescription = old("flows.$i.description", $flow['description'] ?? '');
                                $flowImageName = $flow['image_name'] ?? '';
                                $hasFlowData = filled($flowTitle) || filled($flowDescription) || filled($flowImageName);
                                $isInitiallyHidden = $i > $populatedFlowCount && ! $hasFlowData;
                            @endphp
                            <div
                                data-flow-item
                                class="{{ $isInitiallyHidden ? 'hidden ' : '' }}border-t pt-8 pb-2 first:border-t-0 first:pt-0 sm:pt-9 sm:first:pt-0"
                                @if ($i > 1) style="border-top-color: #0369a1;" @endif
                            >
                                <div class="mb-4 flex items-center justify-between">
                                    <p class="text-xs font-medium text-neutral-700">Flow {{ $i }}</p>

                                    @if ($i > 1)
                                        <button
                                            type="button"
                                            data-remove-flow-btn
                                            aria-label="Flow {{ $i }} を削除"
                                            title="削除"
                                            class="inline-flex cursor-pointer items-center justify-center border border-neutral-200 bg-white p-1.5 text-neutral-500 transition duration-200 hover:border-red-300 hover:bg-red-50/60 hover:text-red-600"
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
                                    @endif
                                </div>

                                <div class="grid grid-cols-1 gap-5 sm:grid-cols-12 sm:items-start sm:gap-7">
                                    {{-- 左側：モックアップ画像 --}}
                                    <div class="min-w-0 sm:col-span-7">
                                        <label for="flow_image_{{ $i }}" class="block text-xs text-neutral-600">
                                            モックアップ画像
                                        </label>
                                        @if (filled($flowImageName))
                                            <p data-flow-image-label class="mt-2 text-[11px] text-neutral-500">
                                                登録済み：<span class="font-medium text-neutral-700">{{ $flowImageName }}</span>
                                            </p>
                                        @endif
                                        <input
                                            id="flow_image_{{ $i }}"
                                            name="flows[{{ $i }}][image]"
                                            type="file"
                                            accept="image/*"
                                            class="mt-2.5 block w-full min-w-0 cursor-pointer border border-neutral-200 bg-white px-3 py-2 text-xs text-neutral-700 shadow-[0_2px_8px_rgba(0,0,0,0.04)] file:mr-3 file:border-0 file:bg-[#363636] file:px-3 file:py-1 file:text-xs file:font-medium file:text-white hover:file:bg-sky-700"
                                        >
                                        @error("flows.$i.image")
                                            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    {{-- 右側：画面名と説明 --}}
                                    <div class="min-w-0 space-y-6 sm:col-span-5">
                                        <div class="min-w-0">
                                            <label for="flow_title_{{ $i }}" class="block text-xs text-neutral-600">
                                                画面名
                                            </label>
                                            <input
                                                id="flow_title_{{ $i }}"
                                                name="flows[{{ $i }}][title]"
                                                type="text"
                                                value="{{ $flowTitle }}"
                                                placeholder="例：Top"
                                                class="mt-2.5 block w-full min-w-0 border border-neutral-200 bg-white px-3 py-2 text-xs text-neutral-800 shadow-[0_2px_8px_rgba(0,0,0,0.04)] transition focus:border-neutral-800 focus:outline-none sm:text-[13px]"
                                            >
                                            @error("flows.$i.title")
                                                <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                                            @enderror
                                        </div>

                                        <div class="min-w-0 pb-2">
                                            <label for="flow_description_{{ $i }}" class="block text-xs text-neutral-600">
                                                説明
                                            </label>
                                            <textarea
                                                id="flow_description_{{ $i }}"
                                                name="flows[{{ $i }}][description]"
                                                rows="4"
                                                class="mt-2.5 block w-full min-w-0 border border-neutral-200 bg-white px-3 py-2 text-xs leading-relaxed text-neutral-800 shadow-[0_2px_8px_rgba(0,0,0,0.04)] transition focus:border-neutral-800 focus:outline-none sm:text-[13px]"
                                            >{{ $flowDescription }}</textarea>
                                            @error("flows.$i.description")
                                                <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endfor
                    </div>

                    <div class="mt-6 flex justify-center pt-2">
                        <button
                            id="add-more-flow-btn"
                            type="button"
                            class="inline-flex cursor-pointer items-center gap-1.5 border border-neutral-300 bg-white px-4 py-2 text-xs font-medium text-neutral-700 transition duration-200 hover:border-neutral-800 hover:text-neutral-950 sm:text-[13px]"
                        >
                            <span>and More</span>
                            <span aria-hidden="true">+</span>
                        </button>
                    </div>
                </section>
            @endif
        </form>

        <form
            id="work-delete-form"
            method="POST"
            action="{{ Route::has('admin.works.destroy') ? route('admin.works.destroy', $work) : '#' }}"
            class="hidden"
        >
            @csrf
            @method('DELETE')
        </form>
    </main>

    {{-- 画面幅いっぱいのアクションバー（フッターの上） --}}
    <div class="w-full border-t border-neutral-200/80 bg-sky-400/20 shadow-[0_2px_12px_rgba(0,0,0,0.06)]">
        <div class="mx-auto flex w-full max-w-4xl items-center justify-center gap-3 px-7 py-3.5">
            <button
                type="submit"
                form="work-edit-form"
                name="action"
                value="draft"
                class="inline-flex cursor-pointer items-center justify-center gap-1.5 border border-neutral-300 bg-white px-5 py-2.5 text-xs font-medium text-neutral-700 transition duration-200 hover:border-neutral-800 hover:text-neutral-950 sm:text-sm"
            >
                <span>Draft</span>
                <span aria-hidden="true">&nearr;</span>
            </button>

            <button
                type="submit"
                form="work-edit-form"
                name="action"
                value="save"
                class="inline-flex cursor-pointer items-center justify-center gap-1.5 bg-[#363636] px-7 py-2.5 text-xs font-medium text-white shadow-xs transition duration-200 hover:bg-sky-700 hover:text-white sm:text-sm"
            >
                <span>Save</span>
                <span aria-hidden="true">&nearr;</span>
            </button>
        </div>
    </div>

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

            const addMoreFlowBtn = document.getElementById('add-more-flow-btn');
            const flowItems = Array.from(document.querySelectorAll('[data-flow-item]'));

            if (addMoreFlowBtn && flowItems.length > 0) {
                const syncButtonState = () => {
                    const hasHiddenFlow = flowItems.some((item) => item.classList.contains('hidden'));
                    addMoreFlowBtn.classList.toggle('hidden', !hasHiddenFlow);
                };

                syncButtonState();

                addMoreFlowBtn.addEventListener('click', () => {
                    const nextHiddenItem = flowItems.find((item) => item.classList.contains('hidden'));
                    if (nextHiddenItem) {
                        nextHiddenItem.classList.remove('hidden');
                    }
                    syncButtonState();
                });

                flowItems.forEach((item) => {
                    const removeBtn = item.querySelector('[data-remove-flow-btn]');
                    if (!removeBtn) {
                        return;
                    }

                    removeBtn.addEventListener('click', () => {
                        item.querySelectorAll('input[type="text"], textarea').forEach((field) => {
                            field.value = '';
                        });
                        item.querySelectorAll('input[type="file"]').forEach((fileInput) => {
                            fileInput.value = '';
                        });
                        const imageLabel = item.querySelector('[data-flow-image-label]');
                        if (imageLabel) {
                            imageLabel.remove();
                        }
                        item.classList.add('hidden');
                        syncButtonState();
                    });
                });
            }
        });
    </script>
</body>
</html>