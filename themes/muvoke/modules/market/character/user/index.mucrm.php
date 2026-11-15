<?php
/* modules/market/character/user/index.vue — vender personagem. Variável: $characters (personagens da conta). */
require_once base_path('themes/muvoke/_helpers.php');

$list    = muvoke_rows($characters ?? []);
$column  = config('user.character.columns_profile.resets');
$actions = '<a href="' . e(to('plugins.market.character.ads')) . '" class="btn-ghost btn-sm">Meus anúncios</a>';
$errorPrice = error('price');
?>
<?= view('_components.web.page-start', [
    'title'       => 'Vender personagem',
    'description' => 'Defina o preço e anuncie seu personagem no mercado.',
    'crumbs'      => [['label' => 'Painel', 'href' => (string) to('user.panel')]],
    'actions'     => $actions,
]) ?>
    <?php if ($list): ?>
        <div class="space-y-4">
            <?php foreach ($list as $char): ?>
                <?php
                $stats = [['Força', $char->Strength], ['Agilidade', $char->Dexterity], ['Vitalidade', $char->Vitality], ['Energia', $char->Energy]];
                if ($column) {
                    $stats[] = ['Resets', $char->{$column} ?? 0];
                }
                $isSelected = (string) old('character') === (string) $char->Name;
                ?>
                <article class="grid gap-5 rounded-2xl border border-zinc-800 bg-black/25 p-5 lg:grid-cols-[200px_1fr]">
                    <div class="flex items-center gap-4 lg:flex-col lg:text-center">
                        <img src="<?= e(avatar($char->Avatar)) ?>" alt="" class="h-20 w-20 rounded-2xl border border-zinc-800 object-cover lg:h-28 lg:w-28" />
                        <div class="min-w-0">
                            <p class="truncate font-display text-lg font-extrabold text-white"><?= e($char->Name) ?></p>
                            <p class="text-xs text-zinc-500"><?= e(muvoke_class_name($char->Class)) ?></p>
                        </div>
                    </div>

                    <form action="<?= e(to('plugins.market.character.store')) ?>" method="POST" class="space-y-4">
                        <?= csrf() ?>
                        <input type="hidden" name="character" value="<?= e($char->Name) ?>" />

                        <div class="grid grid-cols-2 gap-2 sm:grid-cols-5">
                            <?php foreach ($stats as [$label, $value]): ?>
                                <div class="rounded-xl border border-zinc-800 bg-black/30 px-3 py-2">
                                    <p class="text-[11px] text-zinc-500"><?= e($label) ?></p>
                                    <p class="font-display font-extrabold text-white"><?= e(muvoke_money($value)) ?></p>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <div class="flex flex-col gap-3 sm:flex-row sm:items-start">
                            <div class="flex-1">
                                <?= view('_components.web.field-start', ['label' => 'Preço', 'name' => 'price']) ?>
                                <input name="price" type="number" min="1" placeholder="0" required value="<?= $isSelected ? e(old('price')) : '' ?>" />
                                <?= view('_components.web.field-end', ['name' => 'price']) ?>
                            </div>
                            <button type="submit" class="btn-primary sm:mt-6">Anunciar</button>
                        </div>
                    </form>
                </article>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p class="empty">Nenhum personagem disponível para venda.</p>
    <?php endif; ?>
<?= view('_components.web.page-end') ?>
