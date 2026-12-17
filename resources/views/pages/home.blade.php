<x-layouts.app :image="$event?->poster_url">
    @if ($event)
        <x-slot:head>
            @include('partials.event-jsonld', ['event' => $event])
        </x-slot:head>
    @endif

    {{-- ============ HERO ============ --}}
    <section class="relative overflow-hidden bg-night text-white">
        <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(60%_80%_at_85%_20%,rgba(37,99,235,0.18),transparent_70%)]"></div>
        <div class="container-page relative grid items-center gap-12 py-16 lg:grid-cols-[1fr_490px] lg:py-[88px]">
            @if ($event)
                @php($left = $event->seatsLeft())
                <div>
                    <p class="inline-flex items-center gap-2 rounded-[8px] border border-brand/40 bg-brand/10 px-3 py-2 text-[12px] text-blue-200">
                        <x-dm-icon name="calendar" class="size-4 text-brand-sky" />
                        {{ $event->dateLabel() }}
                    </p>

                    <h1 class="h-display mt-7">
                        {{ $event->title }}
                        @if ($event->subtitle)
                            <span class="block text-brand-sky">{{ $event->subtitle }}</span>
                        @endif
                    </h1>

                    <p class="mt-6 max-w-[540px] text-[17px] leading-[1.6] text-slate-300">{{ $event->excerpt ?: ($site['hero_lead'] ?? '') }}</p>

                    <div class="mt-7 flex flex-wrap gap-x-8 gap-y-3 text-[13px] text-slate-300">
                        <span class="flex items-center gap-2"><x-dm-icon name="map-pin" class="size-4 text-slate-400" /> {{ $event->location }}</span>
                        <span class="flex items-center gap-2"><x-dm-icon name="users" class="size-4 text-slate-400" /> {{ $event->capacity }} {{ \App\Support\Plural::ru('место|места|мест', $event->capacity) }}</span>
                    </div>

                    <p class="mt-4 flex items-center gap-2 text-[12px]">
                        <span @class(['size-2 rounded-full', 'bg-[#22C55E] shadow-[0_0_0_4px_rgba(34,197,94,0.15)]' => $left > 0, 'bg-amber-400' => $left === 0])></span>
                        @if ($left > 0)
                            <span class="font-semibold text-[#4ADE80]">Осталось {{ $left }} {{ \App\Support\Plural::ru('место|места|мест', $left) }}</span>
                            <span class="text-slate-400">из {{ $event->capacity }}</span>
                        @else
                            <span class="font-semibold text-amber-300">Мест нет — открыт лист ожидания</span>
                        @endif
                    </p>

                    <div class="mt-9 flex flex-wrap gap-3">
                        <a href="{{ route('registration.create', $event) }}" class="btn-primary">
                            {{ $left > 0 ? 'Зарегистрироваться' : 'Встать в лист ожидания' }}
                            <x-dm-icon name="arrow-right" />
                        </a>
                        <a href="#program" class="btn-light">Смотреть программу</a>
                    </div>
                </div>

                <x-event-poster :event="$event" class="min-h-[420px]" />
            @else
                <div class="py-10">
                    <h1 class="h-display">{{ $site['site_name'] }}</h1>
                    <p class="mt-6 max-w-[540px] text-[17px] leading-[1.6] text-slate-300">Следующий митап скоро анонсируем. А пока — записи прошлых встреч в архиве.</p>
                    <a href="{{ route('archive') }}" class="btn-primary mt-9">Смотреть архив <x-dm-icon name="arrow-right" /></a>
                </div>
            @endif
        </div>
    </section>

    {{-- ============ ПРОГРАММА ============ --}}
    @if ($event)
        <section id="program" class="scroll-mt-6 bg-canvas py-20 sm:py-24">
            <div class="container-page">
                <livewire:program-schedule
                    :event="$event"
                    :eyebrow="mb_strtoupper($event->starts_at->translatedFormat('j F')).' · '.$event->starts_at->format('H:i')"
                    heading="Программа ближайшего митапа"
                    subtitle="Четыре доклада, которые можно применить уже завтра."
                    :show-all-link="true" />
            </div>
        </section>
    @endif

    {{-- ============ СПИКЕРЫ ============ --}}
    @if ($speakers->isNotEmpty())
        <section class="bg-mist py-20 sm:py-24">
            <div class="container-page">
                <x-section-heading eyebrow="Люди и практика" title="Спикеры митапа" subtitle="Инженеры из продуктовых команд — без рекламных докладов.">
                    <a href="{{ route('speakers.index') }}" class="link-arrow">Все спикеры <x-dm-icon name="arrow-right" /></a>
                </x-section-heading>

                <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($speakers as $speaker)
                        <x-speaker-card :speaker="$speaker" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ============ КАК ПРОХОДИТ ============ --}}
    <section class="bg-canvas py-20 sm:py-24">
        <div class="container-page">
            <x-section-heading eyebrow="Просто и по делу" title="Как проходит ДевМитап" subtitle="От регистрации до записи — всё в одном месте." />

            <div class="mt-10 grid gap-5 md:grid-cols-3">
                @foreach ([
                    ['01', 'Регистрация', 'Займите место за минуту. Билет появится в личном кабинете.'],
                    ['02', 'Доклады по трекам', 'Выбирайте Backend, Frontend или DevOps и собирайте программу.'],
                    ['03', 'Запись в архиве', 'Через неделю видео и материалы появятся на портале.'],
                ] as [$num, $title, $text])
                    <article class="card border-t-[3px] border-t-brand p-7">
                        <p class="text-[11px] font-semibold text-brand">{{ $num }}</p>
                        <h3 class="mt-6 text-[17px] font-medium">{{ $title }}</h3>
                        <p class="mt-3 text-[12px] leading-[1.65] text-muted">{{ $text }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ============ СВЕЖИЕ ЗАПИСИ ============ --}}
    @if ($videos->isNotEmpty())
        <section class="bg-night py-20 text-white sm:py-24">
            <div class="container-page">
                <x-section-heading dark eyebrow="Смотреть в любое время" title="Свежие записи" subtitle="Доклады с прошлых встреч сообщества.">
                    <a href="{{ route('archive') }}" class="link-arrow text-brand-sky!">Весь архив <x-dm-icon name="arrow-right" /></a>
                </x-section-heading>

                <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($videos as $video)
                        <x-video-card :video="$video" dark />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ============ FAQ + CTA ============ --}}
    <section class="bg-canvas py-20 sm:py-24">
        <div class="container-page">
            <x-section-heading eyebrow="Есть вопросы?" title="Коротко о главном" />

            <div class="mt-10 grid items-start gap-10 lg:grid-cols-[1fr_400px]">
                <div x-data="{ active: 0 }" class="divide-y divide-line border-b border-line">
                    @foreach ($faqs as $i => $faq)
                        <div>
                            <h3>
                                <button type="button" class="flex w-full items-center justify-between gap-6 py-5 text-left text-[14px] font-semibold"
                                        @click="active = active === {{ $i }} ? null : {{ $i }}"
                                        :aria-expanded="active === {{ $i }}">
                                    {{ $faq->question }}
                                    <span class="text-brand">
                                        <x-dm-icon name="plus" class="size-4" x-show="active !== {{ $i }}" />
                                        <x-dm-icon name="x" class="size-4" x-show="active === {{ $i }}" x-cloak />
                                    </span>
                                </button>
                            </h3>
                            <div x-show="active === {{ $i }}" x-collapse @if ($i !== 0) x-cloak @endif>
                                <p class="pb-5 pr-10 text-[13px] leading-[1.65] text-muted">{{ $faq->answer }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>

                @if ($event)
                    @php($left = $event->seatsLeft())
                    <aside class="rounded-[16px] bg-night p-8 text-white">
                        <span class="grid size-12 place-items-center rounded-[12px] bg-brand/20 text-brand-sky">
                            <x-dm-icon name="ticket" class="size-6" />
                        </span>
                        <h3 class="mt-7 text-[24px] font-normal">Встретимся {{ $event->starts_at->translatedFormat('j F') }}</h3>
                        <p class="mt-3 text-[13px] leading-[1.6] text-slate-400">
                            @if ($left > 0)
                                {{ $left }} {{ \App\Support\Plural::ru('место ещё свободно|места ещё свободны|мест ещё свободны', $left) }}. Забронируйте своё — это займёт меньше минуты.
                            @else
                                Места закончились, но вы можете встать в лист ожидания — освободившееся место достанется вам автоматически.
                            @endif
                        </p>
                        <a href="{{ route('registration.create', $event) }}" class="btn-primary mt-7 w-full">
                            {{ $left > 0 ? 'Зарегистрироваться' : 'Встать в лист ожидания' }}
                            <x-dm-icon name="arrow-right" />
                        </a>
                    </aside>
                @endif
            </div>
        </div>
    </section>
</x-layouts.app>
