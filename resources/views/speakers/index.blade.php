<x-layouts.app title="Спикеры" description="Спикеры ДевМитапа — практики, которые разбирают реальные задачи и делятся рабочими решениями.">
    <x-page-hero eyebrow="Сообщество" title="Спикеры ДевМитапа" subtitle="Практики, которые разбирают реальные задачи и делятся рабочими решениями." />

    <section class="py-14 sm:py-16">
        <div class="container-page">
            @if ($speakers->isEmpty())
                <div class="card px-6 py-14 text-center">
                    <p class="text-[15px] font-medium">Спикеры скоро появятся</p>
                    <p class="mt-1 text-[13px] text-muted">Программа следующего митапа формируется.</p>
                </div>
            @else
                <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($speakers as $speaker)
                        <x-speaker-card :speaker="$speaker" />
                    @endforeach
                </div>
            @endif
        </div>
    </section>
</x-layouts.app>
