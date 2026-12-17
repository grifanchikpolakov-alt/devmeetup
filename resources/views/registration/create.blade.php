<x-layouts.app :title="'Регистрация на '.$event->title" :description="'Регистрация на '.$event->full_title.' — '.$event->dateLabel().', '.$event->location" noindex>
    <x-page-hero eyebrow="Билет за минуту" :title="'Регистрация на '.$event->title" :subtitle="$event->dateLabel().' · '.$event->location" />

    <section class="py-14 sm:py-16">
        <div class="container-page">
            <livewire:registration-form :event="$event" />
        </div>
    </section>
</x-layouts.app>
