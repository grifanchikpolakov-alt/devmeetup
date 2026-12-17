<div class="contents">
    @if ($variant === 'icon')
        <button type="button" wire:click="toggle" wire:loading.attr="disabled"
                class="grid size-9 place-items-center rounded-lg text-brand transition hover:bg-brand-soft disabled:opacity-60"
                aria-pressed="{{ $favorited ? 'true' : 'false' }}"
                aria-label="{{ $favorited ? 'Убрать из избранного' : 'Добавить в избранное' }}">
            <x-dm-icon :name="$favorited ? 'heart-solid' : 'heart'" class="size-5" />
        </button>
    @else
        <button type="button" wire:click="toggle" wire:loading.attr="disabled"
                @class([
                    'inline-flex h-9 items-center gap-2 rounded-[8px] border px-3 text-[12px] font-medium transition disabled:opacity-60',
                    'focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand',
                    'border-[#93C5FD] bg-brand-soft text-brand hover:bg-[#DBEAFE]' => $favorited,
                    'border-line bg-white text-ink hover:border-slate-300 hover:bg-slate-50' => ! $favorited,
                ])
                aria-pressed="{{ $favorited ? 'true' : 'false' }}">
            <x-dm-icon :name="$favorited ? 'heart-solid' : 'heart'" class="size-4 {{ $favorited ? 'text-brand' : 'text-slate-500' }}" />
            {{ $favorited ? 'В избранном' : 'В избранное' }}
        </button>
    @endif
</div>
