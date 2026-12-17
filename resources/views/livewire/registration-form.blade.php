@php
    $event = $this->event;
    $left = $event->seatsLeft();
    $registration = $this->registration;
    $waiting = $this->waitlistEntry;
    $closed = ! $event->acceptsRegistrations();
@endphp

<div class="grid grid-cols-1 items-start gap-8 lg:grid-cols-[minmax(0,1fr)_400px]">
    {{-- Данные участника --}}
    <form id="registration-form" wire:submit="submit" class="card p-6 sm:p-8" novalidate>
        <h2 class="text-[20px] font-medium tracking-[-0.01em]">Данные участника</h2>

        @if ($flash)
            <div @class([
                    'mt-6 flex items-start gap-3 rounded-[12px] border px-4 py-3 text-[13px]',
                    'border-green-200 bg-success-soft text-green-800' => $flashType === 'success',
                    'border-[#BFDBFE] bg-brand-soft text-[#1E40AF]' => $flashType === 'info',
                    'border-red-200 bg-red-50 text-red-700' => $flashType === 'error',
                 ]) role="status">
                <x-dm-icon :name="$flashType === 'success' ? 'check' : 'info'" class="mt-0.5 size-4 shrink-0" />
                <span>{{ $flash }} @if ($flashType !== 'error')<a href="{{ route('account') }}" class="font-semibold underline underline-offset-2">Личный кабинет</a>@endif</span>
            </div>
        @endif

        <div class="mt-7 space-y-5">
            <div>
                <label for="name" class="field-label">Имя и фамилия</label>
                <input id="name" type="text" wire:model="name" class="field" placeholder="Алексей Смирнов" autocomplete="name" @disabled($registration)>
                @error('name') <p class="field-error">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="email" class="field-label">Email</label>
                <input id="email" type="email" value="{{ $email }}" class="field" disabled>
            </div>

            <div>
                <label for="company" class="field-label flex items-center justify-between">
                    <span>Компания</span>
                    <span class="text-[11px] font-normal text-muted">необязательно</span>
                </label>
                <input id="company" type="text" wire:model="company" class="field" placeholder="Название компании" autocomplete="organization" @disabled($registration)>
                @error('company') <p class="field-error">{{ $message }}</p> @enderror
            </div>

            <fieldset>
                <legend class="field-label">Интересующий трек</legend>
                <div class="grid grid-cols-3 gap-2">
                    @foreach ($this->tracks as $track)
                        <button type="button" wire:click="selectTrack({{ $track->id }})" @disabled($registration)
                                @class([
                                    'h-11 rounded-[10px] border text-[13px] font-medium transition disabled:cursor-not-allowed',
                                    'border-brand bg-brand-soft text-brand ring-2 ring-brand/15' => $track_id === $track->id,
                                    'border-line bg-white text-ink hover:border-slate-300' => $track_id !== $track->id,
                                ])
                                aria-pressed="{{ $track_id === $track->id ? 'true' : 'false' }}">{{ $track->name }}</button>
                    @endforeach
                </div>
                @error('track_id') <p class="field-error">{{ $message }}</p> @enderror
            </fieldset>

            <div>
                <label class="flex cursor-pointer items-start gap-3 text-[12px] leading-[1.5] text-muted">
                    <input type="checkbox" wire:model="consent" class="mt-0.5 size-4 shrink-0 rounded border-line accent-brand" @disabled($registration)>
                    <span>Я согласен на обработку персональных данных и принимаю <a href="{{ route('rules') }}" class="text-brand underline-offset-2 hover:underline" target="_blank">правила участия</a></span>
                </label>
                @error('consent') <p class="field-error">{{ $message }}</p> @enderror
            </div>
        </div>
    </form>

    {{-- Карточка мероприятия с кнопкой отправки --}}
    <aside class="space-y-4 lg:sticky lg:top-6">
        <div class="overflow-hidden rounded-[16px] border border-line bg-white shadow-[var(--shadow-card)]">
            <x-event-poster :event="$event" size="sm" class="rounded-none! border-0" />

            <div class="p-6">
                <p class="eyebrow">{{ mb_strtoupper($event->starts_at->translatedFormat('j F')) }} · {{ $event->starts_at->format('H:i') }}</p>
                <h3 class="mt-2 text-[18px] font-medium">{{ $event->full_title }}</h3>
                <p class="mt-2 flex items-center gap-2 text-[12px] text-muted">
                    <x-dm-icon name="map-pin" class="size-4" /> {{ $event->location }}
                </p>

                <div class="mt-6 flex items-end justify-between">
                    <p><span class="text-[24px] font-semibold">{{ $left }}</span> <span class="text-[12px] text-muted">{{ \App\Support\Plural::ru('место свободно|места свободно|мест свободно', $left) }}</span></p>
                    <p class="text-[11px] text-muted">из {{ $event->capacity }}</p>
                </div>
                <div class="mt-2 h-1.5 overflow-hidden rounded-full bg-slate-100" role="progressbar" aria-valuemin="0" aria-valuemax="{{ $event->capacity }}" aria-valuenow="{{ $event->seatsTaken() }}">
                    <div class="h-full rounded-full bg-[#10B981] transition-all" style="width: {{ round($event->fillRatio() * 100, 1) }}%"></div>
                </div>

                <div class="mt-6">
                    @if ($registration)
                        <a href="{{ route('account') }}" class="btn w-full bg-success-soft text-green-700 hover:bg-green-100">
                            <x-dm-icon name="check" /> Вы зарегистрированы · {{ $registration->ticket_code }}
                        </a>
                    @elseif ($waiting)
                        <a href="{{ route('account') }}" class="btn w-full bg-amber-50 text-amber-700 hover:bg-amber-100">
                            Вы в листе ожидания · №{{ $waiting->position() }}
                        </a>
                    @elseif ($closed)
                        <button type="button" class="btn-primary w-full" disabled>Регистрация закрыта</button>
                    @else
                        <button type="submit" form="registration-form" class="btn-primary w-full" wire:loading.attr="disabled" wire:target="submit">
                            <span wire:loading.remove wire:target="submit">{{ $left > 0 ? 'Зарегистрироваться' : 'Встать в лист ожидания' }}</span>
                            <span wire:loading wire:target="submit">Отправляем…</span>
                        </button>
                    @endif
                </div>
            </div>
        </div>

        <div class="flex items-start gap-3 rounded-[14px] border border-[#BFDBFE] bg-brand-soft px-5 py-4">
            <x-dm-icon name="users" class="mt-0.5 size-4 shrink-0 text-brand" />
            <p class="text-[12px] leading-[1.55] text-muted">
                <span class="font-semibold text-ink">Если места закончатся</span> — вы попадёте в лист ожидания.
                При освобождении места первый участник из очереди будет зарегистрирован автоматически.
            </p>
        </div>
    </aside>
</div>
