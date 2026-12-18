<form wire:submit="register" class="card p-6 sm:p-8" novalidate>
    <h2 class="text-[20px] font-medium tracking-[-0.01em]">Регистрация участника</h2>
    <p class="mt-1 text-[13px] text-muted">Уже есть аккаунт? <a href="{{ route('login') }}" class="font-semibold text-brand hover:underline">Войдите</a></p>

    <div class="mt-7 space-y-5">
        <div>
            <label for="name" class="field-label">Имя и фамилия</label>
            <input id="name" type="text" wire:model="name" class="field" placeholder="Алексей Смирнов" autocomplete="name" autofocus>
            @error('name') <p class="field-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="email" class="field-label">Email</label>
            <input id="email" type="email" wire:model="email" class="field" placeholder="alexey@example.ru" autocomplete="email">
            @error('email') <p class="field-error">{{ $message }}</p> @enderror
        </div>

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="password" class="field-label">Пароль</label>
                <input id="password" type="password" wire:model="password" class="field" autocomplete="new-password">
                @error('password') <p class="field-error">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="password_confirmation" class="field-label">Повторите пароль</label>
                <input id="password_confirmation" type="password" wire:model="password_confirmation" class="field" autocomplete="new-password">
            </div>
        </div>
        <p class="-mt-2 text-[11px] text-muted">Не короче 8 символов, буквы и цифры.</p>

        <div>
            <label for="invite_code" class="field-label">Код приглашения <span class="font-normal text-muted">(необязательно)</span></label>
            <input id="invite_code" type="password" wire:model="invite_code" class="field" autocomplete="off">
            <p class="mt-1 text-[11px] text-muted">Только для организаторов и спикеров: код выдаёт организатор.</p>
            @error('invite_code') <p class="field-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="flex cursor-pointer items-start gap-3 text-[12px] leading-[1.5] text-muted">
                <input type="checkbox" wire:model="consent" class="mt-0.5 size-4 shrink-0 rounded border-line accent-brand">
                <span>Я согласен на обработку персональных данных и принимаю <a href="{{ route('rules') }}" class="text-brand hover:underline" target="_blank">правила участия</a></span>
            </label>
            @error('consent') <p class="field-error">{{ $message }}</p> @enderror
        </div>
    </div>

    <button type="submit" class="btn-primary mt-7 w-full" wire:loading.attr="disabled">
        <span wire:loading.remove wire:target="register">Создать аккаунт</span>
        <span wire:loading wire:target="register">Создаём…</span>
    </button>
</form>
