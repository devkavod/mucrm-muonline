<?php
/* modules/shop_guardian/index.vue — pacotes promocionais. Variável: $items (paginator). */
require_once base_path('themes/muvoke/_helpers.php');

$list   = muvoke_rows($items ?? []);
$coins  = (array) config('user.coins', []);
$logged = logged();
?>
<?= view('_components.web.page-header', [
    'eyebrow'  => 'Ofertas',
    'title'    => 'Pacotes',
    'gold'     => 'promocionais',
    'subtitle' => 'Ofertas exclusivas, algumas com estoque limitado.',
]) ?>

<?php foreach (validation_errors() as $validationError): ?>
    <p class="rounded-xl border border-blood-500/40 bg-blood-950/50 px-4 py-3 text-sm text-blood-200"><?= e($validationError) ?></p>
<?php endforeach; ?>

<?php if ($list): ?>
    <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
        <?php foreach ($list as $item): ?>
            <?php
            $notes    = array_values(array_filter(array_map('trim', explode(',', (string) $item->description)), 'strlen'));
            $stock    = (int) ($item->quantity ?? 0);
            $sold     = (int) ($item->sold ?? 0);
            $progress = $stock > 0 ? min(100, ($sold / $stock) * 100) : 0;
            $price    = (float) ($item->price ?? 0);
            ?>
            <article class="card flex flex-col overflow-hidden transition-colors hover:border-blue-500/40" x-data="{ qty: 1, price: <?= $price ?> }">
                <div class="relative flex aspect-[4/3] items-center justify-center bg-[radial-gradient(circle,rgba(255,138,28,0.14),transparent_65%)] p-8">
                    <img src="<?= e(src('platform/guardian/packages/' . $item->imagem)) ?>" alt="<?= e($item->name) ?>" class="max-h-full max-w-full object-contain drop-shadow-[0_8px_20px_rgba(0,0,0,0.7)]" />
                    <?php if (!empty($item->limited)): ?><span class="chip-bad absolute left-4 top-4">Limitado</span><?php endif; ?>
                </div>

                <div class="flex flex-1 flex-col border-t border-zinc-800 p-5">
                    <h2 class="font-display text-lg font-extrabold uppercase text-white"><?= e($item->name) ?></h2>

                    <?php if ($notes): ?>
                        <ul class="mt-3 space-y-1 text-sm text-zinc-400">
                            <?php foreach ($notes as $note): ?>
                                <li class="flex gap-2"><span class="text-blue-400">•</span><?= e($note) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>

                    <?php if (!empty($item->limited)): ?>
                        <div class="mt-4">
                            <div class="flex justify-between text-xs text-zinc-500">
                                <span>Vendidos</span>
                                <span class="font-semibold text-zinc-300"><?= $sold ?> / <?= $stock ?></span>
                            </div>
                            <div class="mt-1.5 h-1.5 overflow-hidden rounded-full bg-zinc-800">
                                <div class="h-full rounded-full bg-gradient-to-r from-blood-500 to-blue-400" style="width: <?= e(round($progress, 2)) ?>%"></div>
                            </div>
                        </div>
                    <?php endif; ?>

                    <form action="<?= e(to('guardian.packages.buy', ['item' => $item->id])) ?>" method="POST" class="mt-auto">
                        <?= csrf() ?>
                        <input type="hidden" name="qty" :value="qty" />

                        <div class="flex items-end justify-between gap-3 pt-5">
                            <div>
                                <p class="text-xs text-zinc-500">Total</p>
                                <p class="font-display text-2xl font-extrabold text-blue-400"><span x-text="Number(price * qty).toLocaleString('pt-BR')"><?= e(muvoke_money($price)) ?></span> <span class="text-xs font-bold text-zinc-500"><?= e($coins[$item->coin_discount]['name'] ?? '') ?></span></p>
                            </div>
                            <div class="flex items-center rounded-full border border-zinc-800 bg-black/40 p-1">
                                <button type="button" aria-label="Diminuir" class="flex h-8 w-8 items-center justify-center rounded-full font-bold text-zinc-300 hover:bg-zinc-800" @click="qty = Math.max(1, qty - 1)">−</button>
                                <span class="w-8 text-center font-display text-sm font-extrabold text-white" x-text="qty">1</span>
                                <button type="button" aria-label="Aumentar" class="flex h-8 w-8 items-center justify-center rounded-full font-bold text-zinc-300 hover:bg-zinc-800" @click="qty++">+</button>
                            </div>
                        </div>

                        <?php if ($logged): ?>
                            <button type="submit" class="btn-primary mt-4 w-full">Comprar</button>
                        <?php else: ?>
                            <button type="button" class="btn-primary mt-4 w-full" @click="$store.login.show()">Entrar para comprar</button>
                        <?php endif; ?>
                    </form>
                </div>
            </article>
        <?php endforeach; ?>
    </section>
<?php else: ?>
    <p class="empty">Nenhum pacote promocional disponível no momento.</p>
<?php endif; ?>

<?= $items->links() ?>
