<footer class="bg-night text-white">
    <div class="container-page pt-16 pb-8">
        <div class="grid gap-10 md:grid-cols-[1.35fr_0.75fr_0.75fr_1fr]">
            <div class="max-w-[300px]">
                <x-logo />
                <p class="mt-5 text-[12px] leading-[1.6] text-slate-400">{{ $site['footer_about'] ?? '' }}</p>
            </div>

            <div>
                <h3 class="text-[11px] font-semibold uppercase tracking-[0.12em] text-slate-300">Навигация</h3>
                <ul class="mt-5 space-y-3 text-[12px] text-slate-400">
                    <li><a href="{{ route('program') }}" class="transition hover:text-white">Программа</a></li>
                    <li><a href="{{ route('speakers.index') }}" class="transition hover:text-white">Спикеры</a></li>
                    <li><a href="{{ route('archive') }}" class="transition hover:text-white">Архив</a></li>
                </ul>
            </div>

            <div>
                <h3 class="text-[11px] font-semibold uppercase tracking-[0.12em] text-slate-300">Участникам</h3>
                <ul class="mt-5 space-y-3 text-[12px] text-slate-400">
                    <li><a href="{{ route('registration.next') }}" class="transition hover:text-white">Регистрация</a></li>
                    <li><a href="{{ route('account') }}" class="transition hover:text-white">Личный кабинет</a></li>
                    <li><a href="{{ route('rules') }}" class="transition hover:text-white">Правила участия</a></li>
                </ul>
            </div>

            <div>
                <h3 class="text-[11px] font-semibold uppercase tracking-[0.12em] text-slate-300">Контакты</h3>
                <ul class="mt-5 space-y-3 text-[12px] text-slate-400">
                    <li>
                        <a href="mailto:{{ $site['contact_email'] ?? '' }}" class="inline-flex items-center gap-2 transition hover:text-white">
                            <x-dm-icon name="mail" class="size-4" />
                            {{ $site['contact_email'] ?? '' }}
                        </a>
                    </li>
                    <li class="leading-[1.6]">{!! nl2br(e($site['cities'] ?? '')) !!}</li>
                </ul>
            </div>
        </div>

        <div class="mt-14 flex flex-col gap-3 border-t border-night-line pt-6 text-[11px] text-slate-500 sm:flex-row sm:items-center sm:justify-between">
            <span>© {{ now()->year }} {{ $site['site_name'] ?? 'ДевМитап' }}</span>
            <span>{{ $site['footer_note'] ?? '' }}</span>
        </div>
    </div>
</footer>
