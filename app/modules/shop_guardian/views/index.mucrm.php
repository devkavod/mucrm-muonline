<div class="bg-zinc-950 text-zinc-400">
    <?= view('components.web.title', ['title' => 'Novidades exclusivas para você!']) ?>

    <div class="p-4">
        <?php foreach (validation_errors() as $error): ?><div class="p-2 mb-1 flex items-center gap-2 bg-red-100 text-red-700 rounded text-sm">
            <i data-lucide="x" class="w-4 h-4 cursor-pointer text-red-500"></i> <?= e($error) ?>
        </div><?php endforeach; ?>
        <?= view('components.web.alert-message') ?>
    </div>

    <div class="max-w-7xl mx-auto p-4">
        <div class="w-full">
            <?= view('components.web.alert-message') ?>
            <main class="lg:col-span-9">
                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-6">
                    <?php $_i = $items;

    if (count($_i ?? []) > 0): foreach ($items as $item): ?>
                    <div x-data="{ qty: 1, basePrice: <?= e($item->price) ?> }"
                        class="group relative flex flex-col bg-zinc-900/40 border border-zinc-800 rounded transition-all duration-300 hover:border-zinc-500/50 hover:bg-zinc-900">

                        <div class="absolute top-3 right-3 z-20 group/info">
                            <i data-lucide="info" class="w-4 h-4 text-zinc-500 hover:text-zinc-300 cursor-pointer transition-colors"></i>

                            <div class="absolute right-0 top-full mt-2 bg-zinc-950 border border-zinc-800 p-3 rounded-xl shadow-2xl hidden group-hover/info:block min-w-[200px] z-50">
                                <div class="flex flex-col gap-1.5" x-data="{ infos: '<?= e($item->description) ?>'.split(',') }">
                                    <template x-for="(info, index) in infos" :key="index">
                                        <p class="text-[11px] text-zinc-300 flex items-center gap-2 leading-tight">
                                            <span class="w-1 h-1 rounded-full bg-blue-500 flex-shrink-0"></span>
                                            <span x-text="info.trim()"></span>
                                        </p>
                                    </template>
                                </div>
                            </div>
                        </div>

                        <div class="relative aspect-square flex items-center justify-center p-8 bg-zinc-950/50">
                            <div class="absolute inset-0 bg-gradient-to-t from-zinc-900 to-transparent opacity-50"></div>
                            <img src="<?= e(src("platform/guardian/packages/{$item->imagem}")) ?>" alt="<?= e($item->name) ?>"
                                class="relative z-10 max-h-full max-w-full transform transition-transform duration-500 group-hover:scale-110 object-contain drop-shadow-[0_0_15px_rgba(255,255,255,0.1)]" />
                        </div>

                        <div class="p-5 flex flex-col flex-grow border-t border-zinc-800/50">
                            <h3 class="text-sm font-semibold text-center text-zinc-100 mb-2 truncate uppercase tracking-tight">
                                <?= e($item->name) ?>
                            </h3>

                            <?php if ($item->limited): ?>
                            <div class="mb-4 bg-zinc-950/40 border border-zinc-800/60 p-2.5 rounded-xl">
                                <div class="flex flex-col items-center text-[10px] uppercase font-bold tracking-wider mb-1.5">
                                    <span class="text-amber-500 flex items-center gap-1">
                                        Limitado
                                    </span>
                                    <span class="text-zinc-400"><?= e($item->sold) ?> / <?= e($item->quantity) ?> vendidos</span>
                                </div>
                                <div class="w-full bg-zinc-800 h-1.5 rounded-full overflow-hidden">
                                    <div class="bg-gradient-to-r from-amber-600 to-amber-400 h-full rounded-full transition-all duration-500"
                                        style="width: <?= e($item->quantity > 0 ? min(100, ($item->sold / $item->quantity) * 100) : 0) ?>%">
                                    </div>
                                </div>
                            </div>
                            <?php endif; ?>

                            <div class="flex items-center flex-col gap-1 mb-4 text-center">
                                <span class="text-[10px] font-medium text-zinc-500 uppercase tracking-wider">Preço Total</span>
                                <span class="text-lg font-medium text-emerald-400 tracking-tight">
                                    <span x-text="basePrice * qty"></span>
                                    <span class="text-xs text-zinc-500 font-medium ml-0.5 uppercase"><?= e(config("user.coins.{$item->coin_discount}.name")) ?></span>
                                </span>
                            </div>

                            <div class="flex items-center justify-center gap-1 bg-zinc-950/60 p-1.5 rounded-xl border border-zinc-800/80 max-w-[130px] mx-auto mb-5">
                                <button type="button" x-on:click="if(qty > 1) qty--" class="p-1.5 text-zinc-400 hover:text-white hover:bg-zinc-800 rounded-lg transition-colors cursor-pointer">
                                    <i data-lucide="minus" class="w-3.5 h-3.5"></i>
                                </button>

                                <input type="number" min="1" x-model.number="qty" class="w-10 text-center font-bold bg-transparent text-zinc-100 text-sm focus:outline-none [appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none">

                                <button type="button" x-on:click="qty++" class="p-1.5 text-zinc-400 hover:text-white hover:bg-zinc-800 rounded-lg transition-colors cursor-pointer">
                                    <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                                </button>
                            </div>

                            <div class="mt-auto">
                                <?php if (auth_check()): ?>
                                <form action="<?= e(to('guardian.packages.buy', ['item' => $item->id])) ?>" method="POST" class="m-0">
                                    <?= csrf() ?>
                                    <input type="hidden" name="qty" :value="qty">

                                    <button type="submit"
                                        class="flex items-center justify-center w-full py-2.5 gap-2 text-xs font-bold uppercase tracking-widest text-zinc-900 bg-zinc-200 rounded-xl transition-all duration-300 hover:bg-white cursor-pointer">
                                        <i data-lucide="shopping-cart" class="w-4 h-4"></i>
                                        Comprar
                                    </button>
                                </form>
                                <?php else: ?>
                                <p class="group/tool relative flex items-center justify-center w-full py-2.5 gap-2 text-xs font-bold uppercase tracking-widest text-zinc-600 bg-zinc-800 rounded-xl cursor-not-allowed">
                                    <i data-lucide="lock" class="w-4 h-4"></i>
                                    <span class="absolute bottom-full mb-3 left-1/2 -translate-x-1/2 pointer-events-none hidden group-hover/tool:block bg-red-950 text-[10px] text-red-300 px-3 py-1.5 rounded-lg border border-red-800 shadow-2xl whitespace-nowrap z-50">
                                        Você precisa estar logado
                                    </span>
                                    <span class="absolute bottom-full left-1/2 -translate-x-1/2 mb-1 pointer-events-none hidden group-hover/tool:block border-8 border-transparent border-t-zinc-800 z-50"></span>
                                </p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <?php endforeach;
    else: ?>
                    <div class="col-span-full flex flex-col items-center justify-center py-20 border-2 border-dashed border-zinc-800 rounded-3xl">
                        <i data-lucide="package-open" class="w-12 h-12 text-zinc-700 mb-4"></i>
                        <p class="text-zinc-500 font-medium italic text-center">
                            Nenhum item encontrado nesta subcategoria.
                        </p>
                    </div>
                    <?php endif; ?>
                </div>
                <?= $items->links() ?>
            </main>
        </div>
    </div>
</div>