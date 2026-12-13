<!-- http://localhost/admin/preview-login  仮でこれで確認 -->
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ログイン | SMP</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lexend+Giga:wght@400&family=Noto+Sans+JP:wght@400;500;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body
    class="flex min-h-screen flex-col bg-white text-neutral-800 antialiased selection:bg-[#F6FF00] selection:text-neutral-900"
>
    <x-header variant="login" />
    <x-drawer-menu />

    <main class="mx-auto flex w-full max-w-md flex-1 flex-col justify-center px-7 py-16">
        <div class="bg-white p-8 shadow-[0_2px_12px_rgba(0,0,0,0.08)] sm:p-10">
            <h1 class="text-center text-2xl font-normal tracking-wide text-neutral-800 sm:text-3xl">
                login.
            </h1>

            @if ($errors->any())
                <div class="mt-6 border border-red-200 bg-red-50/70 px-4 py-3 text-xs text-red-700">
                    <p>{{ $errors->first() }}</p>
                </div>
            @endif

            <form method="POST" action="{{ Route::has('admin.login.submit') ? route('admin.login.submit') : '#' }}" class="mt-8 space-y-6">
                @csrf

                <div class="min-w-0">
                    <label for="email" class="block text-xs font-medium text-neutral-700 sm:text-[13px]">
                        Email
                    </label>
                    <input
                        id="email"
                        name="email"
                        type="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        autocomplete="email"
                        class="mt-2 block w-full min-w-0 border border-neutral-200 bg-white px-3.5 py-2.5 text-sm text-neutral-800 shadow-[0_2px_8px_rgba(0,0,0,0.05)] transition focus:border-neutral-800 focus:outline-none"
                    >
                </div>

                <div class="min-w-0">
                    <label for="password" class="block text-xs font-medium text-neutral-700 sm:text-[13px]">
                        Password
                    </label>
                    <input
                        id="password"
                        name="password"
                        type="password"
                        required
                        autocomplete="current-password"
                        class="mt-2 block w-full min-w-0 border border-neutral-200 bg-white px-3.5 py-2.5 text-sm text-neutral-800 shadow-[0_2px_8px_rgba(0,0,0,0.05)] transition focus:border-neutral-800 focus:outline-none"
                    >
                </div>

                <div class="pt-2">
                    <button
                        type="submit"
                        class="inline-flex w-full cursor-pointer items-center justify-center gap-1.5 bg-[#363636] px-5 py-2.5 text-xs font-medium text-white shadow-xs transition duration-200 hover:bg-sky-700 hover:text-white sm:text-sm"
                    >
                        <span>Login</span>
                        <span aria-hidden="true">&nearr;</span>
                    </button>
                </div>
            </form>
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
        });
    </script>
</body>
</html>