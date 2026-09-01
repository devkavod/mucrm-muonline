<?= view('panels.admin.components.title', ['title' => 'Meus Pacotes']) ?>

<div class="flex items-center justify-between gap-4 py-4">
    <?= view('panels.admin.components.button-action', ['route' => 'admin.shoppings.combo.categories', 'params' => ['shopping' => $shopping->category->id], 'label' => 'Voltar', 'icon' => 'arrow-left']) ?>
    <?= view('panels.admin.components.button-action', ['route' => 'admin.shoppings.combo.packages.create',
        'label'                                                => 'Novo Pacote', 'icon' => 'plus', 'params' => ['category' => $shopping->id]]) ?>
</div>
<?= view('panels.admin.components.alert-message') ?>

<div x-data="deleteConfirm()" class="relative mt-6">

<form action="<?= e(to('admin.shoppings.combo.packages', ['category' => $shopping->id])) ?>" method="GET"
        class="mb-4">
        <div class="flex items-center gap-3">
            <div class="relative">
                <i data-lucide="search" class="absolute left-3 top-1/2 -translate-y-1/2 size-4 text-zinc-400"></i>
                <input type="text" name="search" value="<?= e(request()->search) ?>"
                    class="border border-zinc-300 rounded-xl py-2 pl-10 pr-4 outline-none focus:ring-2 focus:ring-zinc-200 focus:border-zinc-400 transition-all text-sm w-80"
                    placeholder="Filtrar itens..." />
            </div>
             <div>
                <select name="order" id="order"
                    class="border border-zinc-300 rounded-xl py-2 px-4 outline-none focus:ring-2 focus:ring-zinc-200 focus:border-zinc-400 transition-all text-sm">
                    <option value="desc" <?= e(request()->order == 'asc' ? 'selected' : '') ?>>Maior Preço</option>
                    <option value="asc" <?= e(request()->order == 'desc' ? 'selected' : '') ?>>Menor Preço</option>
                </select>
            </div>
            <button type="submit"
                class="bg-white border border-zinc-300 hover:bg-zinc-50 text-zinc-700 font-bold py-2 px-6 rounded-xl transition-all text-sm flex items-center gap-2">
                Buscar
            </button>
        </div>
    </form>


    <div class="grid lg:grid-cols-4 md:grid-cols-2 grid-cols-1 gap-6">
        <?php $_i = $packages;

if (count($_i ?? []) > 0): foreach ($packages as $package): ?>
        <div
            class="group relative border-zinc-200 bg-white hover:border-zinc-400 hover:shadow-xl hover:shadow-zinc-200/50 duration-300 border rounded-2xl p-5 flex flex-col justify-between">
            <div class="mb-4">
                <div class="flex justify-between items-start">
                    <div class="flex flex-col">
                        <h3 class="text-zinc-900 font-bold text-base leading-tight mb-1"><?= e($package->name) ?></h3>

                        <?php if ($package->active): ?>
                        <span
                            class="inline-flex items-center text-[10px] font-bold uppercase tracking-wider text-emerald-600">
                            <span class="size-1.5 rounded-full bg-emerald-500 animate-pulse mr-1.5"></span> ativo
                        </span>
                        <?php else: ?>
                        <span
                            class="inline-flex items-center text-[10px] font-bold uppercase tracking-wider text-zinc-400">
                            <span class="size-1.5 rounded-full bg-zinc-300 mr-1.5"></span> inativo
                        </span>
                        <?php endif; ?>


                        <form
                            action="<?= e(to('admin.shoppings.combo.packages.toggle_active', ['package' => $package->id])) ?>"
                            method="POST"
                            class="mt-3 m-0">
                            <?= csrf() ?> <?= method('PUT') ?>
                            <button
                                type="submit"
                                class="relative inline-flex h-5 w-9 items-center rounded-full transition-colors focus:outline-none <?= e($package->active ? 'bg-emerald-500' : 'bg-zinc-300') ?>">
                                <span
                                    class="inline-block h-3 w-3 transform rounded-full bg-white transition-transform <?= e($package->active ? 'translate-x-5' : 'translate-x-1') ?>"></span>
                            </button>
                        </form>
                    </div>

                    <div class="flex items-center space-x-1.5">
                        <a
                            href="<?= e(to('admin.shoppings.combo.packages.edit', ['category' => $shopping->id, 'package' => $package->id])) ?>"
                            class="p-2 group/btn relative bg-zinc-100 text-zinc-500 hover:text-white hover:bg-zinc-900 rounded-lg transition-all border border-zinc-200">
                            <i data-lucide="pencil" class="size-3.5"></i>
                            <span
                                class="absolute bottom-full mb-2 left-1/2 -translate-x-1/2 pointer-events-none hidden group-hover/btn:block bg-zinc-900 text-[10px] text-white px-2 py-1 rounded shadow-xl whitespace-nowrap z-50">Editar</span>
                        </a>

                        <a
                            href="<?= e(to('admin.shoppings.combo.packages.items', ['package' => $package->id])) ?>"
                            class="p-2 group/btn relative bg-zinc-100 text-zinc-500 hover:text-white hover:bg-zinc-900 rounded-lg transition-all border border-zinc-200">
                            <i data-lucide="swords" class="size-3.5"></i>
                            <span
                                class="absolute bottom-full mb-2 left-1/2 -translate-x-1/2 pointer-events-none hidden group-hover/btn:block bg-zinc-900 text-[10px] text-white px-2 py-1 rounded shadow-xl whitespace-nowrap z-50">Itens</span>
                        </a>

                        <form
                            action="<?= e(to('admin.shoppings.combo.packages.delete', ['package' => $package->id])) ?>"
                            method="POST"
                            class="m-0">
                            <?= csrf() ?> <?= method('DELETE') ?>
                            <button
                                type="submit"
                                @click="confirm($event)"
                                class="p-2 group/btn relative bg-red-50 text-red-500 hover:bg-red-500 hover:text-white rounded-lg transition-all border border-red-100 cursor-pointer">
                                <i data-lucide="trash-2" class="size-3.5"></i>
                                <span
                                    class="absolute bottom-full mb-2 left-1/2 -translate-x-1/2 pointer-events-none hidden group-hover/btn:block bg-red-600 text-[10px] text-white px-2 py-1 rounded shadow-xl whitespace-nowrap z-50">Deletar</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="space-y-3 pt-4 border-t border-zinc-100">
                <div class="bg-zinc-50 rounded-xl p-3 border border-zinc-100">
                    <p class="text-zinc-600 font-bold text-[10px] uppercase mb-2">Resumo do Shop</p>
                    <div class="grid grid-cols-2 gap-y-1">
                        <span class="text-[10px] text-zinc-500">Itens do Pacote</span>
                        <span class="text-[10px] font-bold text-zinc-900 text-right"><?= e($package->items_count) ?></span>

                        <span class="text-[10px] text-zinc-500">Desconto:</span>
                        <span class="text-[10px] font-bold text-zinc-900 text-right"><?= e($package->price) ?> <?= e(config('user.coins')[$package->subCategory->category->coin_discount]['name']) ?></span>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach;
else: ?>
        <div class="col-span-4 text-center py-12 border border-dashed border-zinc-300 rounded-xl">
            <p class="text-zinc-400 font-medium text-sm italic">Nenhum shopping encontrado.</p>
        </div>
        <?php endif; ?>
    </div>

    <?= $packages->links() ?>

    <div x-show="open" class="fixed inset-0 z-[999] overflow-y-auto" style="display: none">
        <div x-show="open" x-transition.opacity class="fixed inset-0 bg-zinc-900/40 backdrop-blur-sm"></div>

        <div class="flex items-center justify-center min-h-screen p-4">
            <div
                x-show="open"
                x-transition.scale
                @click.away="open = false"
                class="bg-white border border-zinc-200 w-full max-w-sm rounded-3xl p-8 shadow-2xl relative text-center">
                <div
                    class="size-14 rounded-2xl bg-red-50 text-red-500 flex items-center justify-center mb-5 mx-auto border border-red-100 shadow-sm">
                    <i data-lucide="alert-triangle" class="size-7"></i>
                </div>

                <h3 class="text-zinc-900 text-xl font-bold uppercase tracking-tight">Remover Shopping</h3>
                <p class="text-zinc-500 text-sm mt-3 leading-relaxed">
                    Deseja realmente apagar este shopping?<br />
                    <span class="text-red-500 font-bold text-[10px] uppercase">Aviso:</span> Categorias e itens serão perdidos.
                </p>

                <div class="grid grid-cols-2 gap-3 mt-8">
                    <button
                        @click="open = false"
                        class="px-4 py-3 rounded-2xl bg-zinc-100 text-zinc-600 text-sm font-bold hover:bg-zinc-200 transition-all">
                        Cancelar
                    </button>
                    <button
                        @click="formToSubmit.submit()"
                        class="px-4 py-3 rounded-2xl bg-red-600 text-white text-sm font-bold hover:bg-red-700 shadow-lg shadow-red-200 transition-all">
                        Confirmar
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>