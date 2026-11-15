<?php
/*
 * Toasts (Flash.vue). O layout lê a flash message do servidor uma única vez (ela é consumida na leitura)
 * e entrega em $flash. Toasts via JS: window.toast('success' | 'warning' | 'error' | 'info', 'mensagem').
 */
$flash = $flash ?? null;
?>
<div x-data="muvokeToasts(<?= muvoke_json($flash) ?>)"
    class="pointer-events-none fixed inset-x-4 top-4 z-[9999] flex flex-col items-end gap-2 sm:left-auto sm:right-5 sm:w-96"
    aria-live="polite" aria-relevant="additions">
    <template x-for="toast in toasts" :key="toast.id">
        <div x-show="toast.visible"
            x-transition:enter="transition-all duration-200 ease-out" x-transition:enter-start="translate-y-2 opacity-0" x-transition:enter-end="translate-y-0 opacity-100"
            x-transition:leave="transition-all duration-150 ease-in" x-transition:leave-start="translate-y-0 opacity-100" x-transition:leave-end="-translate-y-2 opacity-0"
            class="pointer-events-auto w-full overflow-hidden rounded-2xl border border-zinc-800 bg-panel shadow-[0_20px_50px_-15px_rgba(0,0,0,0.9)]">
            <div class="flex items-start gap-4 px-4 py-3.5">
                <div class="min-w-0 flex-1 space-y-1">
                    <p class="font-display text-xs font-extrabold uppercase" :class="kind(toast.type).color" x-text="kind(toast.type).label"></p>
                    <p class="break-words text-sm leading-5 text-zinc-300" x-text="toast.message"></p>
                </div>

                <button type="button" @click="dismiss(toast.id)" aria-label="Fechar notificação"
                    class="shrink-0 rounded-full px-2 py-0.5 text-xs font-semibold text-zinc-500 transition-colors hover:bg-zinc-800 hover:text-white">
                    Fechar
                </button>
            </div>
        </div>
    </template>
</div>
