<x-layouts.app title="Архив докладов" description="Записи прошлых встреч ДевМитапа: от архитектуры и баз данных до интерфейсов и инфраструктуры.">
    <x-page-hero eyebrow="Видео и материалы" title="Архив докладов" subtitle="Записи прошлых встреч: от архитектуры и баз данных до интерфейсов и инфраструктуры." />

    <section class="py-14 sm:py-16">
        <div class="container-page">
            <livewire:archive-browser />
        </div>
    </section>

    @if ($pastEvents->isNotEmpty())
        <section class="pb-20">
            <div class="container-page">
                <h2 class="h-section">Прошлые митапы</h2>

                <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($pastEvents as $past)
                        <a href="{{ route('events.show', $past) }}" class="group relative overflow-hidden rounded-[16px] bg-night p-6 text-white transition hover:-translate-y-0.5 hover:shadow-[0_16px_40px_-16px_rgba(11,18,32,0.6)]">
                            <span class="pointer-events-none absolute -right-1 top-2 text-[72px] font-bold leading-none tracking-[-0.04em] text-white/[0.06] transition group-hover:text-white/[0.1]">#{{ $past->number }}</span>
                            <p class="relative text-[10px] font-semibold uppercase tracking-[0.14em] text-brand-sky">
                                {{ mb_strtoupper($past->starts_at->translatedFormat('j F')) }} · {{ mb_strtoupper($past->city) }}
                            </p>
                            <p class="relative mt-5 text-[18px] font-normal">{{ $past->subtitle ?: $past->title }}</p>
                            <span class="relative mt-4 inline-flex items-center gap-1.5 text-[12px] text-slate-300 transition group-hover:gap-2.5 group-hover:text-white">
                                Смотреть записи <x-dm-icon name="arrow-right" class="size-3.5" />
                            </span>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
</x-layouts.app>
