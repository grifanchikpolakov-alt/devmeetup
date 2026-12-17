@php
    $registrations = $this->registrations;
    $current = $registrations->first();
    $favorites = $this->favorites;
    $waitlist = $this->waitlist;
@endphp

<div class="container-page py-12 sm:py-14">
    <div class="flex items-end justify-between gap-4">
        <div>
            <p class="eyebrow">Личный кабинет</p>
            <h1 class="mt-3 h-section sm:text-[40px]!">
                {{ now()->hour < 12 ? 'Доброе утро' : (now()->hour < 18 ? 'Добрый день' : 'Добрый вечер') }}, {{ $user->first_name }}
            </h1>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn-outline h-10 px-4 text-[13px]">
                Выйти <x-dm-icon name="logout" />
            </button>
        </form>
    </div>

    @if ($flash)
        <div class="mt-6 rounded-[12px] border border-[#BFDBFE] bg-brand-soft px-4 py-3 text-[13px] text-[#1E40AF]" role="status">{{ $flash }}</div>
    @endif

    <div class="mt-8 grid grid-cols-1 items-start gap-6 lg:grid-cols-[270px_minmax(0,1fr)]">
        {{-- Боковое меню --}}
        <aside class="card overflow-hidden lg:sticky lg:top-6">
            <div class="flex items-center gap-3 border-b border-line p-5">
                <x-avatar :src="$user->avatar_url" :initials="$user->initials" :alt="$user->name" size="size-11" class="text-[14px]! rounded-full!" />
                <div class="min-w-0">
                    <p class="truncate text-[14px] font-semibold">{{ $user->name }}</p>
                    <p class="truncate text-[12px] text-muted">{{ $user->position ?: $user->role->label() }}</p>
                </div>
            </div>
            <nav class="p-2 text-[13px]" aria-label="Разделы кабинета">
                <a href="#meetups" class="flex items-center justify-between rounded-[10px] bg-brand-soft px-3 py-2.5 font-semibold text-brand">
                    <span class="flex items-center gap-3"><x-dm-icon name="list" /> Мои митапы</span>
                    <span class="grid min-w-6 place-items-center rounded-full bg-white px-1.5 text-[11px]">{{ $registrations->count() }}</span>
                </a>
                <a href="#favorites" class="flex items-center justify-between rounded-[10px] px-3 py-2.5 text-ink transition hover:bg-canvas">
                    <span class="flex items-center gap-3"><x-dm-icon name="heart" /> Избранные доклады</span>
                    <span class="grid min-w-6 place-items-center rounded-full bg-mist px-1.5 text-[11px] text-muted">{{ $favorites->count() }}</span>
                </a>
                <a href="#waitlist" class="flex items-center justify-between rounded-[10px] px-3 py-2.5 text-ink transition hover:bg-canvas">
                    <span class="flex items-center gap-3"><x-dm-icon name="users" /> Лист ожидания</span>
                    @if ($waitlist->isNotEmpty())
                        <span class="grid min-w-6 place-items-center rounded-full bg-amber-100 px-1.5 text-[11px] text-amber-700">{{ $waitlist->count() }}</span>
                    @endif
                </a>
                @if ($user->canAccessPanel(filament()->getPanel('admin')))
                    <a href="{{ url('/admin') }}" class="mt-1 flex items-center gap-3 rounded-[10px] px-3 py-2.5 text-ink transition hover:bg-canvas">
                        <x-dm-icon name="settings" /> Панель управления
                    </a>
                @endif
            </nav>
        </aside>

        <div class="space-y-6">
            {{-- Статус и билет --}}
            <section id="meetups" class="scroll-mt-6 space-y-4">
                @if ($current)
                    @php($event = $current->event)
                    <div class="flex flex-col gap-4 rounded-[16px] border border-green-200 bg-success-soft p-5 sm:flex-row sm:items-center sm:justify-between">
                        <div class="flex items-center gap-4">
                            <span class="grid size-10 shrink-0 place-items-center rounded-full bg-white text-success shadow-sm"><x-dm-icon name="check" class="size-5" /></span>
                            <div>
                                <p class="text-[10px] font-bold uppercase tracking-[0.12em] text-success">Статус</p>
                                <p class="text-[15px] font-medium">Вы зарегистрированы</p>
                                <p class="text-[12px] text-muted">{{ $event->full_title }}</p>
                            </div>
                        </div>
                        <p class="text-[12px] text-muted">{{ $event->seatsLeft() }} {{ \App\Support\Plural::ru('место осталось|места осталось|мест осталось', $event->seatsLeft()) }}</p>
                    </div>

                    {{-- Билет --}}
                    <div class="relative overflow-hidden rounded-[16px] bg-night p-6 text-white sm:p-8">
                        <div class="absolute -right-10 top-0 hidden h-full w-56 bg-brand sm:block" style="clip-path: polygon(35% 0, 100% 0, 100% 100%, 0 100%)"></div>
                        <div class="relative flex flex-col gap-8 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <p class="text-[10px] font-bold uppercase tracking-[0.14em] text-brand-sky">Ваш билет · {{ $current->ticket_code }}</p>
                                <p class="mt-4 text-[28px] font-normal leading-[1.1] tracking-[-0.01em]">
                                    {{ $event->title }}@if ($event->subtitle)<br>{{ $event->subtitle }}@endif
                                </p>
                                <div class="mt-6 flex flex-wrap gap-x-6 gap-y-2 text-[12px] text-slate-300">
                                    <span class="flex items-center gap-2"><x-dm-icon name="calendar" /> {{ $event->dateLabel(false) }}</span>
                                    <span class="flex items-center gap-2"><x-dm-icon name="map-pin" /> {{ $event->location }}</span>
                                </div>
                                <button type="button"
                                        wire:click="cancelRegistration({{ $current->id }})"
                                        wire:confirm="Отменить регистрацию? Место получит следующий участник из листа ожидания."
                                        class="mt-6 text-[12px] text-slate-400 underline-offset-4 transition hover:text-white hover:underline">
                                    Отменить регистрацию
                                </button>
                            </div>

                            {{-- Код билета (визуальный, для отметки на входе) --}}
                            @php($bits = str_split(substr(md5($current->ticket_code), 0, 9)))
                            <div class="grid size-[124px] shrink-0 grid-cols-3 gap-1.5 rounded-[12px] bg-white p-2.5" aria-label="Код билета {{ $current->ticket_code }}" role="img">
                                @foreach ($bits as $i => $bit)
                                    <span @class(['rounded-[3px]', 'bg-night' => hexdec($bit) % 2 === 0 || $i === 0, 'border-2 border-night bg-white' => ! (hexdec($bit) % 2 === 0 || $i === 0)])></span>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    @foreach ($registrations->slice(1) as $other)
                        <div class="card flex flex-col gap-3 p-5 sm:flex-row sm:items-center sm:justify-between" wire:key="reg-{{ $other->id }}">
                            <div>
                                <p class="text-[15px] font-medium">{{ $other->event->full_title }}</p>
                                <p class="text-[12px] text-muted">{{ $other->event->dateLabel() }} · билет {{ $other->ticket_code }}</p>
                            </div>
                            <button type="button" wire:click="cancelRegistration({{ $other->id }})" wire:confirm="Отменить регистрацию?" class="btn-outline h-9 px-4 text-[12px]">Отменить</button>
                        </div>
                    @endforeach
                @else
                    <div class="card flex flex-col items-start gap-4 p-6 sm:flex-row sm:items-center sm:justify-between">
                        <div class="flex items-center gap-4">
                            <span class="grid size-10 shrink-0 place-items-center rounded-full bg-mist text-muted"><x-dm-icon name="ticket" class="size-5" /></span>
                            <div>
                                <p class="text-[15px] font-medium">Вы пока не зарегистрированы на ближайший митап</p>
                                <p class="text-[12px] text-muted">Займите место — это займёт меньше минуты.</p>
                            </div>
                        </div>
                        <a href="{{ route('registration.next') }}" class="btn-primary h-10 text-[13px]">Зарегистрироваться <x-dm-icon name="arrow-right" /></a>
                    </div>
                @endif
            </section>

            {{-- Избранные доклады --}}
            <section id="favorites" class="scroll-mt-6">
                <div class="mb-4 flex flex-wrap items-center justify-between gap-x-4 gap-y-1">
                    <h2 class="text-[20px] font-normal">Избранные доклады</h2>
                    <a href="{{ route('program') }}" class="link-arrow whitespace-nowrap text-[12px]">Изменить программу <x-dm-icon name="arrow-right" /></a>
                </div>

                <div class="card overflow-hidden">
                    @forelse ($favorites as $talk)
                        <div class="flex items-center gap-4 border-b border-line px-5 py-4 last:border-b-0" wire:key="fav-row-{{ $talk->id }}">
                            <time class="w-14 shrink-0 text-[15px] font-semibold">{{ $talk->timeLabel() }}</time>
                            <x-track-badge :track="$talk->track" class="hidden sm:inline-flex" />
                            <div class="min-w-0 flex-1">
                                <x-track-badge :track="$talk->track" class="mb-1 sm:hidden" />
                                <p class="text-[14px] font-medium sm:truncate">{{ $talk->title }}</p>
                                <p class="truncate text-[11px] text-muted">{{ $talk->speakerNames() }} · {{ $talk->event->title }}</p>
                            </div>
                            <livewire:favorite-button :talk="$talk" :favorited="true" variant="icon" :key="'fav-acc-'.$talk->id" />
                        </div>
                    @empty
                        <div class="px-6 py-10 text-center">
                            <p class="text-[14px] font-medium">В избранном пока пусто</p>
                            <p class="mt-1 text-[12px] text-muted">Отмечайте доклады в программе — они появятся здесь.</p>
                        </div>
                    @endforelse
                </div>
            </section>

            {{-- Лист ожидания --}}
            <section id="waitlist" class="scroll-mt-6">
                @forelse ($waitlist as $entry)
                    <div class="flex flex-col gap-3 rounded-[16px] border border-amber-200 bg-amber-50 p-5 sm:flex-row sm:items-center sm:justify-between" wire:key="wait-{{ $entry->id }}">
                        <div class="flex items-start gap-4">
                            <x-dm-icon name="clock" class="mt-0.5 size-5 shrink-0 text-amber-600" />
                            <div>
                                <p class="text-[14px] font-semibold">Вы в листе ожидания · позиция {{ $entry->position() }}</p>
                                <p class="mt-1 text-[12px] text-muted">{{ $entry->event->full_title }}. Как только место освободится, мы зарегистрируем вас автоматически и пришлём письмо.</p>
                            </div>
                        </div>
                        <button type="button" wire:click="leaveWaitlist({{ $entry->id }})" wire:confirm="Покинуть лист ожидания?" class="btn-outline h-9 shrink-0 px-4 text-[12px]">Покинуть очередь</button>
                    </div>
                @empty
                    <div class="flex items-start gap-4 rounded-[16px] border border-dashed border-slate-300 bg-white/60 p-5">
                        <x-dm-icon name="users" class="mt-0.5 size-5 shrink-0 text-muted" />
                        <div>
                            <p class="text-[14px] font-semibold">Вы не в листе ожидания</p>
                            <p class="mt-1 text-[12px] text-muted">Если места на митап закончатся, вы сможете встать в очередь — при освобождении места регистрация пройдёт автоматически.</p>
                        </div>
                    </div>
                @endforelse
            </section>

            @if ($this->pastRegistrations->isNotEmpty())
                <section>
                    <h2 class="mb-4 text-[20px] font-normal">Прошедшие митапы</h2>
                    <div class="card divide-y divide-line">
                        @foreach ($this->pastRegistrations as $past)
                            <div class="flex items-center justify-between px-5 py-4 text-[13px]">
                                <span>{{ $past->event->full_title }}</span>
                                <span class="text-muted">{{ $past->hasAttended() ? 'Посетил' : $past->event->starts_at->translatedFormat('j F Y') }}</span>
                            </div>
                        @endforeach
                    </div>
                </section>
            @endif
        </div>
    </div>
</div>
