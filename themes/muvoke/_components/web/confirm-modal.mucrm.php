<?php
/*
 * Modal de confirmação (Modal.vue) que envia um POST.
 * Deve ficar dentro de um escopo Alpine que tenha as variáveis usadas nas expressões.
 *
 * Params (expressões Alpine, exceto onde indicado):
 *   open     expressão booleana que mostra o modal           (ex.: "chosen !== null")
 *   close    expressão que fecha o modal                      (ex.: "chosen = null")
 *   action   expressão JS com a URL do formulário             (ex.: "chosen.url")
 *   title    (texto)  título do modal
 *   body     (HTML)   corpo; pode usar x-text / :class do escopo
 *   confirm  (texto)  rótulo do botão de confirmar
 *   method   (texto)  método spoof opcional (PATCH, DELETE…)
 *   fields   (HTML)   campos extras dentro do formulário
 *   width    classe de largura (padrão max-w-sm)
 *   danger   bool — botão de confirmação em vermelho
 */
$open    = $open ?? 'false';
$close   = $close ?? 'false';
$action  = $action ?? "''";
$title   = $title ?? 'Confirmar';
$body    = $body ?? '';
$confirm = $confirm ?? 'Confirmar';
$method  = $method ?? '';
$fields  = $fields ?? '';
$width   = $width ?? 'max-w-sm';
$danger  = !empty($danger);
?>
<template x-teleport="body">
    <div x-cloak x-show="<?= $open ?>" x-transition.opacity.duration.200ms
        @keydown.escape.window="if (<?= $open ?>) { <?= $close ?> }"
        @click.self="<?= $close ?>"
        class="fixed inset-0 z-[1000] flex items-center justify-center bg-black/75 p-4 backdrop-blur-sm">
        <div class="relative max-h-[90vh] w-full overflow-y-auto rounded-2xl border border-zinc-800 bg-panel shadow-[0_40px_80px_-20px_rgba(0,0,0,0.95)] <?= e($width) ?>" role="dialog" aria-modal="true">
            <div class="flex items-center justify-between gap-4 border-b border-zinc-800 bg-gradient-to-r from-blue-950/60 to-transparent px-6 py-4">
                <h2 class="font-display text-base font-extrabold uppercase text-white"><?= e($title) ?></h2>
                <button type="button" aria-label="Fechar" @click="<?= $close ?>"
                    class="flex h-8 w-8 items-center justify-center rounded-full text-zinc-400 transition-colors hover:bg-zinc-800 hover:text-white">
                    <svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18M6 6l12 12"/></svg>
                </button>
            </div>

            <form method="POST" :action="<?= $action ?>" x-data="{ busy: false }" @submit="busy = true" class="space-y-5 p-6 text-center">
                <?= csrf() ?>
                <?= $method !== '' ? method($method) : '' ?>
                <?= $fields ?>

                <?= $body ?>

                <div class="grid grid-cols-2 gap-2">
                    <button type="button" class="btn-soft" @click="<?= $close ?>">Cancelar</button>
                    <button type="submit" class="<?= $danger ? 'btn-danger' : 'btn-primary' ?>" :disabled="busy"><?= e($confirm) ?></button>
                </div>
            </form>
        </div>
    </div>
</template>
