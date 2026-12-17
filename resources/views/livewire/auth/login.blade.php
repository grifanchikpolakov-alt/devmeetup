<form wire:submit="login" class="card p-6 sm:p-8" novalidate>
    <h2 class="text-[20px] font-medium tracking-[-0.01em]">Вход</h2>
    <p class="mt-1 text-[13px] text-muted">Нет аккаунта? <a href="{{ route('register') }}" class="font-semibold text-brand hover:underline">Зарегистрируйтесь</a></p>

    <div class="mt-7 space-y-5">
        <div>
            <label for="email" class="field-label">Email</label>
            <input id="email" type="email" wire:model="email" class="field" placeholder="alexey@example.ru" autocomplete="email" autofocus>
            @error('email') <p class="field-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="password" class="field-label">Пароль</label>
            <input id="password" type="password" wire:model="password" class="field" autocomplete="current-password">
            @error('password') <p class="field-error">{{ $message }}</p> @enderror
        </div>

        <label class="flex cursor-pointer items-center gap-3 text-[13px] text-muted">
            <input type="checkbox" wire:model="remember" class="size-4 rounded border-line accent-brand">
            Запомнить меня
        </label>
    </div>

    <button type="submit" class="btn-primary mt-7 w-full" wire:loading.attr="disabled">
        <span wire:loading.remove wire:target="login">Войти</span>
        <span wire:loading wire:target="login">Входим…</span>
    </button>

    <p class="mt-6 text-center text-[12px] text-muted">
        Организатор или спикер? <a href="{{ url('/admin/login') }}" class="font-semibold text-brand hover:underline">Вход в панель управления</a>
    </p>
</form>
