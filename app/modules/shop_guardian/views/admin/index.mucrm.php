<?= view('panels.admin._components.title', ['title' => 'Shop Guardian']) ?>

<div class="flex items-center justify-end gap-4 py-4">
    <?= view('panels.admin._components.button-action', [
        'route' => 'admin.guardian.package.create',
        'label' => 'Adicionar Pacote',
        'icon'  => 'plus',
    ]) ?>
</div>

<?= view('panels.admin._components.alert-message') ?>

<div x-data="deleteConfirm()" class="relative mt-6">
    <div class="grid lg:grid-cols-4 md:grid-cols-2 grid-cols-1 gap-3">
        <?php $_i = $shoppings;

if (count($_i ?? []) > 0): foreach ($shoppings as $shopping): ?>
        <div class="group relative border-[#222222] bg-[#0A0A0A] hover:border-[#333333] hover:shadow-none hover:shadow-zinc-200/40 duration-300 border rounded-lg p-4 flex flex-col justify-between">

            <div>
                <div class="relative w-full aspect-[16/10]  rounded overflow-hidden bg-[#111111] border border-[#222222] mb-4">
                    <img src="<?= e(src('platform/guardian/packages/' . $shopping->imagem)) ?>" alt="<?= e($shopping->name) ?>" class="w-full h-full object-cover group-hover:scale-105 duration-500">
                </div>
                <form
                    action="<?= e(to('admin.guardian.package.toggle_active', ['package' => $shopping->id])) ?>"
                    method="POST"
                    class="mt-3">
                    <?= csrf() ?> 
                    <?= method('PATCH') ?>
                    <button
                        type="submit"
                        class="relative inline-flex h-5 w-9 items-center rounded-full transition-colors focus:outline-none <?= e($shopping->active ? 'bg-emerald-500' : 'bg-[#333333]') ?>">
                        <span
                            class="inline-block h-3 w-3 transform rounded-full bg-[#0A0A0A] transition-transform <?= e($shopping->active ? 'translate-x-5' : 'translate-x-1') ?>"></span>
                    </button>
                </form>

                <div class="flex justify-between items-start gap-2 mb-3">
                    <h3 class="text-[#FAFAFA] font-bold text-base leading-tight tracking-tight"><?= e($shopping->name) ?></h3>

                    <div class="flex items-center space-x-1 flex-shrink-0">
                        <a href="<?= e(to('admin.guardian.package.items', ['package' => $shopping->id])) ?>" class="p-2 group/btn relative bg-[#111111] text-[#A1A1A1] hover:text-blue-600 hover:bg-blue-50 rounded transition-all border border-[#222222]/60">
                            <i data-lucide="swords" class="size-3.5"></i>
                            <span class="absolute bottom-full mb-2 left-1/2 -translate-x-1/2 pointer-events-none hidden group-hover/btn:block bg-zinc-900 text-[10px] text-white px-2 py-1 rounded shadow-none whitespace-nowrap z-50">Itens</span>
                        </a>

                        <a href="<?= e(to('admin.guardian.package.edit', ['package' => $shopping->id])) ?>" class="p-2 group/btn relative bg-[#111111] text-[#A1A1A1] hover:text-[#FAFAFA] hover:bg-[#171717] rounded transition-all border border-[#222222]/60">
                            <i data-lucide="pencil" class="size-3.5"></i>
                            <span class="absolute bottom-full mb-2 left-1/2 -translate-x-1/2 pointer-events-none hidden group-hover/btn:block bg-zinc-900 text-[10px] text-white px-2 py-1 rounded shadow-none whitespace-nowrap z-50">Editar</span>
                        </a>

                        <form action="<?= e(to('admin.guardian.package.delete', ['package' => $shopping->id])) ?>" method="POST" class="m-0">
                            <?= csrf() ?> <?= method('DELETE') ?>
                            <button type="submit" @click="confirm($event)" class="p-2 group/btn relative bg-red-950/50 text-red-500 hover:bg-red-500 hover:text-white rounded transition-all border border-red-900/50 cursor-pointer">
                                <i data-lucide="trash-2" class="size-3.5"></i>
                                <span class="absolute bottom-full mb-2 left-1/2 -translate-x-1/2 pointer-events-none hidden group-hover/btn:block bg-red-600 text-[10px] text-white px-2 py-1 rounded shadow-none whitespace-nowrap z-50">Deletar</span>
                            </button>
                        </form>
                    </div>
                </div>

                <?php if ($shopping->description): ?>
                <p class="text-[11px] text-[#737373] line-clamp-2 italic leading-relaxed mb-4">
                    "<?= e($shopping->description) ?>"
                </p>
                <?php endif; ?>
            </div>

            <div class="bg-[#111111]  rounded p-3 border border-[#222222]/80">
                <div class="grid grid-cols-2 gap-y-1.5 text-[11px]">
                    <span class="text-[#737373]">Total de Itens:</span>
                    <span class="font-semibold text-[#A1A1A1] text-right"><?= e($shopping->items_count ?? 0) ?></span>

                    <span class="text-[#737373]">Moeda de Desconto</span>
                    <span class="font-semibold text-[#A1A1A1] text-right truncate">
                        <?= e(config('user.coins')[$shopping->coin_discount]['name'] ?? 'Nenhum') ?>
                    </span>
                </div>
            </div>

        </div>
        <?php endforeach;
else: ?>
        <div class="col-span-4 text-center py-16 border-2 border-dashed border-[#222222] rounded-lg bg-[#111111]/50">
            <i data-lucide="package-open" class="size-8 text-zinc-300 mx-auto mb-2"></i>
            <p class="text-[#737373] font-medium text-sm">Nenhum shopping encontrado.</p>
        </div>
        <?php endif; ?>
    </div>

    <div x-show="open" class="fixed inset-0 z-[999] overflow-y-auto" style="display: none">
        <div x-show="open" x-transition.opacity class="fixed inset-0 bg-zinc-900/40 backdrop-blur-sm"></div>

        <div class="flex items-center justify-center min-h-screen p-4">
            <div x-show="open" x-transition.scale @click.away="open = false" class="bg-[#0A0A0A] border border-[#222222] w-full max-w-sm  rounded p-4 shadow-2xl relative text-center">
                <div class="size-12  rounded bg-red-950/40 text-red-500 flex items-center justify-center mb-4 mx-auto border border-red-900/40 shadow-sm">
                    <i data-lucide="alert-triangle" class="size-6"></i>
                </div>

                <h3 class="text-[#FAFAFA] text-xl font-bold uppercase tracking-tight">Remover Shopping</h3>
                <p class="text-[#A1A1A1] text-sm mt-3 leading-relaxed">
                    Deseja realmente apagar este shopping?<br />
                    <span class="text-red-500 font-semibold text-[10px] uppercase">Aviso:</span> Categorias e itens vinculados serão perdidos permanentemente.
                </p>

                <div class="grid grid-cols-2 gap-2.5 mt-6">
                    <button @click="open = false" class="px-4 py-3 rounded-lg bg-[#111111] text-[#A1A1A1] text-sm font-bold hover:bg-[#333333] transition-all">
                        Cancelar
                    </button>
                    <button @click="formToSubmit.submit()" class="px-4 py-3 rounded-lg bg-red-600 text-white text-sm font-bold hover:bg-red-700 shadow-lg shadow-red-200 transition-all">
                        Confirmar
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>