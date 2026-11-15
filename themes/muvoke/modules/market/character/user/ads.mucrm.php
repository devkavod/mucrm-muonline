<?php
/* modules/market/character/user/ads.vue — meus anúncios de personagens. Variável: $characters (anúncios com ->character). */
require_once base_path('themes/muvoke/_helpers.php');

$list   = muvoke_rows($characters ?? []);
$column = config('user.character.columns_profile.resets');

$pick = [];
foreach ($list as $ad) {
    $pick[$ad->id] = [
        'name' => (string) ($ad->character->Name ?? ''),
        'url'  => (string) to('plugins.market.character.delete', ['id' => $ad->id]),
    ];
}
?>
<?= view('_components.web.page-start', [
    'title'       => 'Meus anúncios',
    'description' => 'Personagens que você colocou à venda.',
    'crumbs'      => [
        ['label' => 'Painel', 'href' => (string) to('user.panel')],
        ['label' => 'Vender personagem', 'href' => (string) to('plugins.market.character.index')],
    ],
]) ?>
    <div x-data="{ items: <?= muvoke_json($pick) ?>, chosen: null }">
        <?php if ($list): ?>
            <ul class="space-y-3">
                <?php foreach ($list as $ad): ?>
                    <?php $char = $ad->character; ?>
                    <li class="flex flex-col gap-4 rounded-2xl border border-zinc-800 bg-black/25 p-4 sm:flex-row sm:items-center">
                        <img src="<?= e(avatar($char->Avatar)) ?>" alt="" class="h-16 w-16 shrink-0 rounded-xl border border-zinc-800 object-cover" />
                        <div class="min-w-0 flex-1">
                            <p class="truncate font-display text-base font-extrabold text-white"><?= e($char->Name) ?></p>
                            <p class="text-xs text-zinc-500">
                                <?= e(muvoke_class_name($char->Class)) ?>
                                <?php if ($column): ?> · <?= e(muvoke_money($char->{$column} ?? 0)) ?> resets<?php endif; ?>
                            </p>
                        </div>
                        <p class="font-display text-xl font-extrabold text-blue-400"><?= e(muvoke_money($ad->price)) ?></p>
                        <button type="button" class="btn-danger btn-sm" @click="chosen = items[<?= (int) $ad->id ?>]">Remover</button>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <p class="empty">Você não tem personagens anunciados.</p>
        <?php endif; ?>

        <?= view('_components.web.confirm-modal', [
            'open'    => 'chosen !== null',
            'close'   => 'chosen = null',
            'action'  => 'chosen ? chosen.url : \'\'',
            'method'  => 'DELETE',
            'title'   => 'Remover anúncio',
            'confirm' => 'Remover',
            'danger'  => true,
            'body'    => '<p class="text-sm text-zinc-300" x-show="chosen">Remover o anúncio de <strong class="text-white" x-text="chosen ? chosen.name : \'\'"></strong>?</p>',
        ]) ?>
    </div>
<?= view('_components.web.page-end') ?>
