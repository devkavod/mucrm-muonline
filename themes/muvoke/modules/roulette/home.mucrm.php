<?php
/*
 * modules/roulette/home.vue — roleta. O comportamento vem do componente Alpine `rouletteCase`
 * (app/modules/roulette/views/assets/js/script.js). Variáveis: $prizes, $prizesPayload, $spinUrl, $cost, $balance, $coinName.
 */
require_once base_path('themes/muvoke/_helpers.php');

$logged   = logged();
$fallback = src('images/icon.png');
$labels   = ['gold' => 'text-amber-400', 'red' => 'text-red-400', 'pink' => 'text-pink-400', 'purple' => 'text-purple-400', 'blue' => 'text-sky-400'];

$aside = '<div class="flex flex-wrap gap-3">'
    . '<div class="rounded-2xl border border-white/10 bg-black/55 px-6 py-4 text-center backdrop-blur-sm">'
    . '<p class="text-[11px] uppercase text-zinc-400">Custo por giro</p>'
    . '<p class="mt-1 font-display text-lg font-extrabold text-white"><span x-text="cost"></span> <span class="text-xs text-zinc-400" x-text="coinName"></span></p></div>'
    . ($logged
        ? '<div class="rounded-2xl border border-blue-500/30 bg-black/55 px-6 py-4 text-center backdrop-blur-sm">'
        . '<p class="text-[11px] uppercase text-zinc-400">Seu saldo</p>'
        . '<p class="mt-1 font-display text-lg font-extrabold text-blue-400"><span x-text="balance"></span> <span class="text-xs text-zinc-400" x-text="coinName"></span></p></div>'
        : '')
    . '</div>';
?>
<div x-data="rouletteCase({
        prizes: <?= muvoke_json($prizesPayload ?? []) ?>,
        spinUrl: <?= muvoke_json((string) $spinUrl) ?>,
        csrf: <?= muvoke_json((string) session()->token()) ?>,
        cost: <?= (int) $cost ?>,
        balance: <?= (int) $balance ?>,
        coinName: <?= muvoke_json((string) $coinName) ?>,
        loggedIn: <?= $logged ? 'true' : 'false' ?>
    })" class="space-y-8">

    <?= view('_components.web.page-header', [
        'eyebrow'  => 'Sorte',
        'title'    => 'Roleta da',
        'gold'     => 'sorte',
        'subtitle' => 'Gire e ganhe um dos prêmios da lista abaixo.',
        'aside'    => $aside,
    ]) ?>

    <section class="card overflow-hidden p-5 sm:p-8">
        <div x-ref="viewport" class="relative mx-auto max-w-3xl overflow-hidden rounded-2xl border border-zinc-800 bg-black/50 py-6"
            style="-webkit-mask-image: linear-gradient(to right, transparent, black 12%, black 88%, transparent); mask-image: linear-gradient(to right, transparent, black 12%, black 88%, transparent)">
            <div class="pointer-events-none absolute bottom-0 left-1/2 top-0 z-20 w-0.5 -translate-x-1/2 bg-blue-300 shadow-[0_0_14px_rgba(255,166,43,0.9)]">
                <span class="absolute -top-1 left-1/2 h-0 w-0 -translate-x-1/2 border-x-[7px] border-t-[9px] border-x-transparent border-t-blue-300"></span>
                <span class="absolute -bottom-1 left-1/2 h-0 w-0 -translate-x-1/2 border-x-[7px] border-b-[9px] border-x-transparent border-b-blue-300"></span>
            </div>

            <div class="flex will-change-transform"
                :style="`transform: translateX(${offset}px); transition: ${spinning ? 'transform 6s cubic-bezier(0.12, 0.75, 0.08, 1)' : 'none'};`"
                @transitionend="onSpinEnd($event)">
                <template x-for="(item, idx) in reel" :key="idx + '-' + item.id">
                    <article class="relative mx-1.5 flex h-[140px] w-[110px] shrink-0 flex-col items-center justify-end overflow-hidden rounded-xl border border-black/40" :class="rarityClass(item.rarity)">
                        <div class="absolute inset-0 opacity-40" :class="rarityGlow(item.rarity)"></div>
                        <img :src="item.image || '<?= e($fallback) ?>'" :alt="item.name" class="relative z-10 mb-3 h-16 w-16 object-contain drop-shadow-lg" />
                        <div class="relative z-10 h-1.5 w-full" :class="rarityBar(item.rarity)"></div>
                    </article>
                </template>
            </div>
        </div>

        <div class="mt-6 flex flex-col items-center gap-3">
            <?php if ($logged): ?>
                <button type="button" class="btn-primary btn-lg min-w-56" @click="spin()" :disabled="busy || spinning || prizes.length === 0">
                    <span x-show="!busy && !spinning">Girar roleta</span>
                    <span x-show="busy && !spinning" x-cloak>Sorteando...</span>
                    <span x-show="spinning" x-cloak>Abrindo...</span>
                </button>
            <?php else: ?>
                <button type="button" class="btn-primary btn-lg min-w-56" @click="$store.login.show()">Entrar para girar</button>
            <?php endif; ?>
            <p class="text-center text-sm font-semibold" :class="messageError ? 'text-blood-300' : 'text-zinc-400'" x-text="message">Clique para abrir a caixa!</p>
        </div>
    </section>

    <section class="card overflow-hidden">
        <div class="card-head">
            <h2 class="card-title">Possíveis prêmios</h2>
            <span class="chip"><?= e($prizes->count()) ?></span>
        </div>
        <?php if ($prizes->is_not_empty()): ?>
            <div class="grid grid-cols-2 gap-3 p-5 sm:grid-cols-3 md:grid-cols-4 xl:grid-cols-6">
                <?php foreach ($prizes as $prize): ?>
                    <?php
                    if ($prize->type === 'item' && $prize->proto && $prize->proto->image) {
                        $image = item_image($prize->proto->image);
                        $dim   = false;
                    } elseif ($prize->image) {
                        $image = src('platform/roulette/' . $prize->image);
                        $dim   = false;
                    } else {
                        $image = $fallback;
                        $dim   = true;
                    }
                    ?>
                    <article class="flex flex-col items-center rounded-2xl border border-zinc-800 bg-black/25 p-4 text-center transition-colors hover:border-zinc-600">
                        <img src="<?= e($image) ?>" alt="<?= e($prize->name) ?>" class="h-14 w-14 object-contain <?= $dim ? 'opacity-40' : '' ?>" />
                        <span class="mt-2 text-sm font-semibold text-zinc-100"><?= e($prize->name) ?></span>
                        <span class="mt-0.5 text-[11px] font-bold uppercase <?= e($labels[$prize->rarity] ?? $labels['blue']) ?>"><?= e($prize->rarity) ?></span>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="p-5"><p class="empty">Nenhum prêmio configurado ainda.</p></div>
        <?php endif; ?>
    </section>
</div>

<?php plug_script('roulette', 'js/script.js'); ?>
