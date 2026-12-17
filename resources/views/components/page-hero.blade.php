@props(['eyebrow' => null, 'title', 'subtitle' => null])

{{-- Светлая «шапка» внутренних страниц (Спикеры, Архив, Регистрация) --}}
<section class="border-b border-line/60 bg-mist">
    <div class="container-page py-14 sm:py-16">
        <x-section-heading as="h1" :eyebrow="$eyebrow" :title="$title" :subtitle="$subtitle">{{ $slot }}</x-section-heading>
    </div>
</section>
