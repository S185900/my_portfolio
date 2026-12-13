<!-- ハンバーガーメニューのドロワーコンポーネント -->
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
                class="ml-2 flex h-9 w-9 items-center justify-center text-2xl font-light text-white/90 hover:text-white"
            >
                &times;
            </button>
            <span class="text-xl font-semibold tracking-[0.2em] uppercase">SMP</span>
            <span class="w-9"></span>
        </div>

        <nav class="mx-auto max-w-4xl px-8 pt-12 md:px-16">
            <ul class="space-y-3 text-3xl font-bold tracking-tight sm:text-4xl">
                <li>
                    <button type="button" data-menu-genre="banner" class="drawer-genre-btn block text-left transition hover:text-[#F6FF00]">
                        Banners.
                    </button>
                </li>
                <li>
                    <button type="button" data-menu-genre="banner" class="drawer-genre-btn block text-left transition hover:text-[#F6FF00]">
                        Illustrations.
                    </button>
                </li>
                <li>
                    <button type="button" data-menu-genre="webapp" class="drawer-genre-btn block text-left transition hover:text-[#F6FF00]">
                        Web Apps.
                    </button>
                </li>
                <li>
                    <button type="button" data-menu-genre="others" class="drawer-genre-btn block text-left transition hover:text-[#F6FF00]">
                        Others.
                    </button>
                </li>
            </ul>
        </nav>
    </div>

    <div class="bg-white py-3 text-center text-xs text-neutral-500">
        &copy; {{ date('Y') }} SMP All rights reserved.
    </div>
</div>