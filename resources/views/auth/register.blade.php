<x-layouts.app title="Регистрация" noindex>
    <x-page-hero eyebrow="Билет за минуту" title="Создайте аккаунт" subtitle="Аккаунт нужен, чтобы получить билет и собрать свою программу." />

    <section class="py-14 sm:py-16">
        <div class="container-page max-w-[560px]!">
            <livewire:auth.register />
        </div>
    </section>
</x-layouts.app>
