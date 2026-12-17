<x-layouts.app title="Вход" noindex>
    <x-page-hero eyebrow="Личный кабинет" title="Вход в аккаунт" subtitle="Билеты, избранные доклады и лист ожидания — в одном месте." />

    <section class="py-14 sm:py-16">
        <div class="container-page max-w-[520px]!">
            <livewire:auth.login />
        </div>
    </section>
</x-layouts.app>
