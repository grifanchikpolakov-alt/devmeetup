{{-- Модальный плеер. Открывается событием window "play-video" из карточек записей. --}}
<div x-data="{ open: false, video: {} }"
     x-on:play-video.window="video = $event.detail; open = true"
     x-on:keydown.escape.window="open = false"
     x-show="open"
     x-cloak
     x-transition.opacity
     class="fixed inset-0 z-50 flex items-center justify-center bg-night/80 p-4 backdrop-blur-sm"
     role="dialog" aria-modal="true" :aria-label="video.title">
    <div class="w-full max-w-[960px]" @click.outside="open = false">
        <div class="mb-3 flex items-center justify-between gap-4 text-white">
            <p class="truncate text-[15px] font-medium" x-text="video.title"></p>
            <button type="button" class="grid size-9 place-items-center rounded-lg bg-white/10 transition hover:bg-white/20" @click="open = false" aria-label="Закрыть">
                <x-dm-icon name="x" class="size-5" />
            </button>
        </div>

        <div class="aspect-video overflow-hidden rounded-[16px] bg-black">
            <template x-if="open && video.embed">
                <iframe class="size-full" :src="video.embed" allow="autoplay; encrypted-media; fullscreen; picture-in-picture" allowfullscreen></iframe>
            </template>
            <template x-if="open && !video.embed && video.file">
                <video class="size-full" :src="video.file" controls autoplay></video>
            </template>
            <template x-if="open && !video.embed && !video.file">
                <div class="grid size-full place-items-center p-8 text-center text-slate-300">
                    <div>
                        <p class="text-[15px]">Запись скоро появится.</p>
                        <template x-if="video.link">
                            <a :href="video.link" target="_blank" rel="noopener" class="link-arrow mt-3 text-brand-sky">Открыть на сайте видеохостинга</a>
                        </template>
                    </div>
                </div>
            </template>
        </div>
    </div>
</div>
