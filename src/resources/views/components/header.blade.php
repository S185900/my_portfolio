@props(['variant' => 'default'])

@php
    $isLogin = $variant === 'login';

    $headerBgClass = match ($variant) {
        'home'  => 'bg-[#dcdad5]/20',
        'admin', 'login' => 'bg-sky-400/20', // 青系で透過
        default => 'bg-[#F6FF00]/20',
    };
@endphp

{{-- resources/views/components/header.blade.php --}}
<header class="sticky top-0 z-30 border-b border-neutral-400/30 {{ $headerBgClass }} backdrop-blur-sm">
    <div class="mx-auto flex max-w-4xl items-center {{ $isLogin ? 'justify-center' : 'justify-between' }} px-7 py-3.5">
        @unless ($isLogin)
            <button
                type="button"
                id="drawer-open"
                aria-label="メニューを開く"
                class="flex h-10 w-10 items-center justify-center text-2xl text-neutral-800 hover:opacity-70"
            >
                &#9776;
            </button>
        @endunless

        <a href="{{ route('home') }}" class="text-xl font-bold tracking-[0.22em] text-neutral-800 uppercase">
            SMP
        </a>

        @unless ($isLogin)
            <nav class="flex items-center gap-5 text-sm font-medium text-neutral-700 sm:gap-7 sm:text-base">
                <a href="{{ route('home') }}#works-tabs" class="hover:text-neutral-950">Works</a>
                <a href="{{ route('home') }}#about" class="hover:text-neutral-950">About</a>
                <a href="{{ route('home') }}#contact" class="hover:text-neutral-950">Contact</a>
            </nav>
        @endunless
    </div>
</header>