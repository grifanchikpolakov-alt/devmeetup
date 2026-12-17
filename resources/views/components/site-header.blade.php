@php
    $nav = [
        ['label' => 'Программа', 'route' => 'program', 'active' => request()->routeIs('program', 'events.show')],
        ['label' => 'Спикеры', 'route' => 'speakers.index', 'active' => request()->routeIs('speakers.*')],
        ['label' => 'Архив', 'route' => 'archive', 'active' => request()->routeIs('archive')],
    ];
    $user = auth()->user();
@endphp

<header x-data="{ open: false }" class="relative z-40 bg-night text-white">
    <div class="container-page flex h-[72px] items-center justify-between gap-6">
        <x-logo />

        <nav class="hidden items-center gap-10 md:flex" aria-label="Основная навигация">
            @foreach ($nav as $item)
                <a href="{{ route($item['route']) }}"
                   @class([
                       'relative py-2 text-[13px] transition hover:text-white',
                       'text-white after:absolute after:inset-x-0 after:-bottom-[2px] after:h-[2px] after:rounded-full after:bg-brand' => $item['active'],
                       'text-slate-300' => ! $item['active'],
                   ])
                   @if ($item['active']) aria-current="page" @endif>
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>

        <div class="hidden items-center gap-4 md:flex">
            @guest
                <a href="{{ route('login') }}" class="text-[13px] text-slate-300 transition hover:text-white">Войти</a>
            @else
                <a href="{{ route('account') }}" title="Личный кабинет"
                   class="grid size-8 place-items-center rounded-full border border-night-line bg-night-2 text-[11px] font-semibold text-slate-200 transition hover:border-slate-500">
                    {{ $user->initials }}
                </a>
            @endguest
            <a href="{{ route('registration.next') }}" class="btn-primary h-10 px-5 text-[13px]">Регистрация</a>
        </div>

        <button type="button" class="grid size-10 place-items-center rounded-lg text-slate-200 md:hidden" @click="open = !open" :aria-expanded="open" aria-label="Меню">
            <x-dm-icon name="menu" class="size-6" x-show="!open" />
            <x-dm-icon name="x" class="size-6" x-show="open" x-cloak />
        </button>
    </div>

    {{-- Мобильное меню --}}
    <div x-show="open" x-cloak x-transition.opacity class="border-t border-night-line md:hidden">
        <nav class="container-page flex flex-col gap-1 py-4">
            @foreach ($nav as $item)
                <a href="{{ route($item['route']) }}" @class(['rounded-lg px-3 py-3 text-[15px]', 'bg-night-2 text-white' => $item['active'], 'text-slate-300' => ! $item['active']])>{{ $item['label'] }}</a>
            @endforeach
            @guest
                <a href="{{ route('login') }}" class="rounded-lg px-3 py-3 text-[15px] text-slate-300">Войти</a>
            @else
                <a href="{{ route('account') }}" class="rounded-lg px-3 py-3 text-[15px] text-slate-300">Личный кабинет</a>
            @endguest
            <a href="{{ route('registration.next') }}" class="btn-primary mt-2">Регистрация</a>
        </nav>
    </div>
</header>
