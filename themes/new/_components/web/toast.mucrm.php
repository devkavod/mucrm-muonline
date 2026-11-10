<?php
/*
 * Notificações do site (topo, centralizado). Fica fixo no layout: lê a flash message do servidor
 * e também aceita toasts disparados por JS via window.toast(tipo, mensagem).
 */
$weosFlash = flash_message();
$weosFlash = $weosFlash && !empty($weosFlash['message']) ? ['type' => (string) ($weosFlash['type'] ?? 'info'), 'message' => (string) $weosFlash['message']] : null;
$weosJson  = JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP;

/* Visual por tipo: cor de destaque, fundo do ícone e título. */
$weosKinds = [
    'success' => ['accent' => 'text-brand-400', 'badge' => 'bg-brand-500/15 ring-brand-400/30', 'bar' => 'bg-brand-400', 'title' => 'Sucesso', 'icon' => 'check'],
    'error'   => ['accent' => 'text-red-400', 'badge' => 'bg-red-500/15 ring-red-400/30', 'bar' => 'bg-red-400', 'title' => 'Erro', 'icon' => 'x'],
    'warning' => ['accent' => 'text-amber-300', 'badge' => 'bg-amber-400/15 ring-amber-300/30', 'bar' => 'bg-amber-300', 'title' => 'Atenção', 'icon' => 'alert-triangle'],
    'info'    => ['accent' => 'text-bronze-200', 'badge' => 'bg-bronze-400/15 ring-bronze-300/30', 'bar' => 'bg-bronze-300', 'title' => 'Aviso', 'icon' => 'info'],
];
?>
<div x-data="{ kinds: <?= e(json_encode($weosKinds, $weosJson)) ?>, kind(type) { return this.kinds[type] || this.kinds.info } }"
    x-init="<?= $weosFlash ? e('$store.toast.push(' . json_encode($weosFlash['type'], $weosJson) . ', ' . json_encode($weosFlash['message'], $weosJson) . ')') : '' ?>"
    class="pointer-events-none fixed inset-x-4 top-[88px] z-[60] mx-auto flex max-w-md flex-col items-stretch gap-2" aria-live="polite">
    <template x-for="toast in $store.toast.items" :key="toast.id">
        <div x-show="toast.visible" role="status"
            x-transition:enter="transition duration-300 ease-out" x-transition:enter-start="-translate-y-3 scale-95 opacity-0" x-transition:enter-end="translate-y-0 scale-100 opacity-100"
            x-transition:leave="transition duration-200 ease-in" x-transition:leave-start="opacity-100" x-transition:leave-end="-translate-y-2 opacity-0"
            class="pointer-events-auto relative flex items-center gap-3.5 overflow-hidden rounded-lg border border-zinc-800 bg-zinc-950/95 py-3.5 pl-3.5 pr-11 shadow-nav backdrop-blur">
            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full ring-1" :class="[kind(toast.type).badge, kind(toast.type).accent]">
                <span x-show="toast.type === 'success'"><i data-lucide="check" class="h-5 w-5"></i></span>
                <span x-show="toast.type === 'error'"><i data-lucide="x" class="h-5 w-5"></i></span>
                <span x-show="toast.type === 'warning'"><i data-lucide="alert-triangle" class="h-5 w-5"></i></span>
                <span x-show="!['success', 'error', 'warning'].includes(toast.type)"><i data-lucide="info" class="h-5 w-5"></i></span>
            </span>

            <span class="min-w-0 flex-1">
                <span class="block font-serif text-sm font-bold uppercase tracking-wide" :class="kind(toast.type).accent" x-text="kind(toast.type).title"></span>
                <span class="mt-0.5 block text-sm leading-snug text-zinc-200" x-text="toast.message"></span>
            </span>

            <button type="button" @click="$store.toast.dismiss(toast.id)" class="absolute right-3 top-1/2 flex h-7 w-7 -translate-y-1/2 items-center justify-center rounded text-zinc-500 transition-colors hover:bg-zinc-800 hover:text-white" aria-label="Fechar notificação">
                <i data-lucide="x" class="h-4 w-4"></i>
            </button>

            <span x-show="!toast.sticky" class="absolute inset-x-0 bottom-0 h-0.5 bg-zinc-800/80">
                <span class="block h-full w-full transition-[width] duration-[6000ms] ease-linear" :class="kind(toast.type).bar"
                    x-init="requestAnimationFrame(() => requestAnimationFrame(() => $el.classList.replace('w-full', 'w-0')))"></span>
            </span>
        </div>
    </template>
</div>
