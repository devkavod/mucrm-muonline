<?php
/* modules/market/character/index.vue — mercado de personagens. Variáveis: $characters (paginator de anúncios), $coin. */
require_once base_path('themes/muvoke/_helpers.php');

$list     = muvoke_rows($characters ?? []);
$coinName = is_array($coin ?? null) ? (string) ($coin['name'] ?? 'Moedas') : (string) ($coin ?? 'Moedas');
$logged   = logged();
$search   = (string) request('search');
$order    = (string) request('order');

$pick = [];
foreach ($list as $ad) {
    $pick[$ad->id] = [
        'name'   => (string) ($ad->character->Name ?? ''),
        'avatar' => avatar($ad->character->Avatar ?? ''),
        'price'  => muvoke_money($ad->price),
        'url'    => (string) to('plugins.market.character.buy', ['id' => $ad->id]),
    ];
}
?>
<?= view('_components.web.page-header', [
    'eyebrow'  => 'Mercado',
    'title'    => 'Mercado de',
    'gold'     => 'personagens',
    'subtitle' => 'Personagens à venda pelos próprios jogadores, com atributos e resets.',
]) ?>

<section class="card overflow-hidden" x-data="{ items: <?= muvoke_json($pick) ?>, chosen: null, open: {} }">
    <form method="GET" action="<?= e(to('plugins.market.character')) ?>" class="grid gap-3 border-b border-zinc-800 p-4 sm:grid-cols-[1fr_220px_auto]">
        <input name="search" value="<?= e($search) ?>" placeholder="Buscar personagem..." class="input" />
        <select name="order" class="input">
            <option value="">Mais recentes</option>
            <option value="price_asc" <?= $order === 'price_asc' ? 'selected' : '' ?>>Menor preço</option>
            <option value="price_desc" <?= $order === 'price_desc' ? 'selected' : '' ?>>Maior preço</option>
        </select>
        <button type="submit" class="btn-primary">Buscar</button>
    </form>

    <?php if ($list): ?>
        <div class="grid gap-4 p-4 lg:grid-cols-2">
            <?php foreach ($list as $ad): ?>
                <?php
                $char       = $ad->character;
                $leadership = in_array((int) ($char->Class ?? $char->class ?? 0), [64, 65], true);
                $stats      = [['Força', $char->Strength], ['Agilidade', $char->Dexterity], ['Vitalidade', $char->Vitality], ['Energia', $char->Energy]];
                if ($leadership) {
                    $stats[] = ['Comando', $char->Leadership];
                }
                $extra = [];
                foreach (['Resets' => 'resets', 'Master resets' => 'mresets', 'PK' => 'pk', 'Herói' => 'hero'] as $label => $key) {
                    $column = config('user.character.columns_profile.' . $key);
                    if ($column && isset($char->{$column})) {
                        $extra[] = [$label, $char->{$column}];
                    }
                }
                ?>
                <article class="flex flex-col rounded-2xl border border-zinc-800 bg-black/25 p-5">
                    <div class="flex items-center gap-4">
                        <img src="<?= e(avatar($char->Avatar)) ?>" alt="" class="h-20 w-20 shrink-0 rounded-2xl border border-zinc-800 object-cover" />
                        <div class="min-w-0 flex-1">
                            <a href="<?= e(to('profile.show', ['type' => 'char', 'name' => $char->Name])) ?>" class="block truncate font-display text-xl font-extrabold text-white hover:text-blue-300"><?= e($char->Name) ?></a>
                            <span class="chip mt-1"><?= e(muvoke_class_name($char->Class)) ?></span>
                        </div>
                        <div class="shrink-0 text-right">
                            <p class="text-xs text-zinc-500">Preço</p>
                            <p class="font-display text-xl font-extrabold text-blue-400"><?= e(muvoke_money($ad->price)) ?></p>
                            <p class="text-[11px] text-zinc-500"><?= e($coinName) ?></p>
                        </div>
                    </div>

                    <div class="mt-4 grid grid-cols-2 gap-2 sm:grid-cols-5">
                        <?php foreach ($stats as [$label, $value]): ?>
                            <div class="rounded-xl border border-zinc-800 bg-black/30 px-3 py-2">
                                <p class="text-[11px] text-zinc-500"><?= e($label) ?></p>
                                <p class="font-display text-sm font-extrabold text-white"><?= e(muvoke_money($value)) ?></p>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <?php if ($extra): ?>
                        <div x-show="open[<?= (int) $ad->id ?>]" x-cloak class="mt-2 grid grid-cols-2 gap-2 sm:grid-cols-4">
                            <?php foreach ($extra as [$label, $value]): ?>
                                <div class="rounded-xl border border-blue-500/25 bg-blue-950/40 px-3 py-2">
                                    <p class="text-[11px] text-zinc-400"><?= e($label) ?></p>
                                    <p class="font-display text-sm font-extrabold text-blue-300"><?= e(muvoke_money($value)) ?></p>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <div class="mt-auto flex gap-2 pt-4">
                        <?php if ($extra): ?>
                            <button type="button" class="btn-soft btn-sm" @click="open[<?= (int) $ad->id ?>] = !open[<?= (int) $ad->id ?>]"
                                x-text="open[<?= (int) $ad->id ?>] ? 'Menos detalhes' : 'Mais detalhes'">Mais detalhes</button>
                        <?php endif; ?>
                        <button type="button" class="btn-primary btn-sm flex-1" @click="<?= $logged ? "chosen = items[{$ad->id}]" : '$store.login.show()' ?>">Comprar</button>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="p-4"><p class="empty">Nenhum personagem à venda no momento.</p></div>
    <?php endif; ?>

    <div class="px-4 pb-5"><?= $characters->links() ?></div>

    <?php if ($logged): ?>
        <?= view('_components.web.confirm-modal', [
            'open'    => 'chosen !== null',
            'close'   => 'chosen = null',
            'action'  => 'chosen ? chosen.url : \'\'',
            'title'   => 'Confirmar compra',
            'confirm' => 'Confirmar',
            'body'    => '<template x-if="chosen"><div class="space-y-5">'
                . '<img :src="chosen.avatar" alt="" class="mx-auto h-20 w-20 rounded-2xl border border-zinc-800 object-cover" />'
                . '<p class="text-sm text-zinc-300">Comprar <strong class="text-white" x-text="chosen.name"></strong> por '
                . '<strong class="text-white" x-text="chosen.price + \' ' . e($coinName) . '\'"></strong>?</p></div></template>',
        ]) ?>
    <?php endif; ?>
</section>
