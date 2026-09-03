<?= view('panels.admin._components.title', ['title' => 'Gerenciar Pacotes de VIP & Moedas']) ?>

<div class="relative mt-6 space-y-8">
    <?= view('panels.admin._components.alert-message') ?>

    <div class="flex items-center justify-between">
        <form action="<?= e(to('admin.packages.toggle_active.plugin')) ?>" method="post">
            <?= csrf() ?>
            <?= method('PATCH') ?>
            <div class="flex flex-col gap-1">
                <span class="text-[10px] font-bold <?= e(config('app.plugins.packages') == 1 ? 'text-emerald-600' : 'text-red-500') ?> uppercase tracking-tighter">
                    <?= e(config('app.plugins.packages') == 1 ? 'Plugin ativo' : 'Plugin Desativado') ?>
                </span>

                <button type="submit" class="relative inline-flex h-5 w-10 items-center rounded-full transition-colors focus:outline-none <?= e(config('app.plugins.packages') == 1 ? 'bg-emerald-500' : 'bg-zinc-300') ?>">
                    <span class="inline-block h-3 w-3 transform rounded-full bg-white transition-transform <?= e(config('app.plugins.packages') == 1 ? 'translate-x-6' : 'translate-x-1') ?>"></span>
                </button>
            </div>
        </form>
        <?= view('panels.admin._components.button-action', ['route' => 'admin.packages.create', 'label' => 'Criar Novo Pacote', 'icon' => 'plus']) ?>
    </div>

    <div x-data="{ openDelete: false, formToSubmit: null }">
        <div class="mb-4">
            <h3 class="text-sm font-bold text-zinc-900">Pacotes Cadastrados</h3>
            <p class="text-xs text-zinc-500">Gerencie, edite ou altere o status dos pacotes ativos no momento.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <?php $_i = $packages;

if (count($_i ?? []) > 0): foreach ($packages as $package): ?>
            <div class="group relative border-zinc-200 bg-white hover:border-zinc-400 hover:shadow-xl hover:shadow-zinc-200/50 duration-300 border rounded-2xl p-5 flex flex-col justify-between">

                <div class="space-y-3">
                    <div class="flex justify-between items-start">
                        <span class="text-[9px] uppercase font-bold tracking-wider px-2 py-0.5  rounded 
                            <?= e($package->type === 'vip' ? 'bg-purple-50 text-purple-600 border border-purple-100' : ($package->type === 'combo' ? 'bg-indigo-50 text-indigo-600 border border-indigo-100' : 'bg-amber-50 text-amber-600 border border-amber-100')) ?>">
                            <?= e($package->type === 'vip' ? 'Plano VIP' : ($package->type === 'combo' ? 'Combo' : 'Moedas')) ?>
                        </span>

                        <span class="text-xs font-bold text-zinc-900">
                            R$ <?= e(number_format($package->price, 2, ',', '.')) ?>
                        </span>
                    </div>

                    <div class="space-y-1">
                        <p class="text-zinc-900 text-sm font-bold truncate"><?= e($package->title) ?></p>
                        <p class="text-zinc-500 text-xs truncate"><?= e($package->description ?? 'Sem descrição adicional.') ?></p>
                    </div>

                    <div class="bg-zinc-50 p-2.5  rounded border border-zinc-100 space-y-1 text-[11px] font-medium text-zinc-600">
                        <?php if ($package->type === 'gold' || $package->type === 'combo'): ?>
                        <p>Moeda: <span class="text-zinc-900 font-semibold"> <?= e($package->quantity_coin) ?> <?= e(config('user.coins.' . $package->type_coin . '.name')) ?></span></p>
                        <?php endif; ?>
                        <?php if ($package->type === 'vip' || $package->type === 'combo'): ?>
                        <p>Plano VIP: <span class="text-zinc-900 font-semibold"> <?= e($package->quantity_vip) ?> dias <?= e(config('app.vip.types.' . $package->type_vip)) ?></span></p>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="mt-6 flex items-center justify-between pt-4 border-t border-zinc-100">
                    <form action="<?= e(to('admin.packages.toggle_active', ['package' => $package->id])) ?>" method="POST" class="m-0">
                        <?= csrf() ?>
                        <?= method('PATCH') ?>

                        <div class="flex flex-col gap-1">
                            <span class="text-[10px] font-bold <?= e($package->active == 1 ? 'text-emerald-600' : 'text-red-500') ?> uppercase tracking-tighter">
                                <?= e($package->active == 1 ? 'Ativo' : 'Inativo') ?>
                            </span>

                            <button type="submit" class="relative inline-flex h-5 w-10 items-center rounded-full transition-colors focus:outline-none <?= e($package->active == 1 ? 'bg-emerald-500' : 'bg-zinc-300') ?>">
                                <span class="inline-block h-3 w-3 transform rounded-full bg-white transition-transform <?= e($package->active == 1 ? 'translate-x-6' : 'translate-x-1') ?>"></span>
                            </button>
                        </div>
                    </form>

                    <div class="flex items-center gap-2">
                        <form action="<?= e(to('admin.packages.delete', ['package' => $package->id])) ?>" method="POST" class="m-0" id="form-delete-<?= e($package->id) ?>">
                            <?= csrf() ?>
                            <?= method('DELETE') ?>
                            <button
                                type="button"
                                @click="formToSubmit = 'form-delete-<?= e($package->id) ?>'; openDelete = true"
                                class="p-2 group/btn relative bg-red-50 text-red-500 hover:bg-red-500 hover:text-white rounded transition-all border border-red-100 cursor-pointer">
                                <i data-lucide="trash-2" class="size-3.5"></i>
                                <?= view('panels.admin._components.btn-tooltip', ['label' => 'Deletar', 'variant' => 'danger']) ?>
                            </button>
                        </form>

                        <a href="<?= e(to('admin.packages.edit', ['package' => $package->id])) ?>"
                            class="p-2.5 group/btn relative bg-zinc-100 text-zinc-500 hover:text-white hover:bg-zinc-900  rounded transition-all border border-zinc-200 cursor-pointer">
                            <i data-lucide="pencil" class="size-4"></i>
                            <?= view('panels.admin._components.btn-tooltip', ['label' => 'Editar']) ?>
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach;
else: ?>
            <div class="col-span-full text-center py-20 border-2 border-dashed border-zinc-200  rounded bg-zinc-50/50">
                <i data-lucide="package-x" class="size-10 text-zinc-300 mx-auto mb-4"></i>
                <p class="text-zinc-400 font-medium">Nenhum pacote de VIP ou moedas foi criado ainda.</p>
            </div>
            <?php endif; ?>
        </div>

        <div x-show="openDelete" class="fixed inset-0 z-[9999] overflow-y-auto" style="display: none">
            <div x-show="openDelete" x-transition.opacity class="fixed inset-0 bg-zinc-900/40 backdrop-blur-sm"></div>

            <div class="flex items-center justify-center min-h-screen p-4">
                <div
                    x-show="openDelete"
                    x-transition.scale
                    @click.away="openDelete = false"
                    class="bg-white border border-zinc-200 w-full max-w-sm  rounded p-8 shadow-2xl relative text-center">
                    <div class="size-14 rounded-2xl bg-red-50 text-red-500 flex items-center justify-center mb-5 mx-auto border border-red-100 shadow-sm">
                        <i data-lucide="alert-triangle" class="size-7"></i>
                    </div>

                    <h3 class="text-zinc-900 text-xl font-bold uppercase tracking-tight">Remover Shopping</h3>
                    <p class="text-zinc-500 text-sm mt-3 leading-relaxed">
                        Deseja realmente apagar este shopping?<br />
                        <span class="text-red-500 font-bold text-[10px] uppercase">Aviso:</span> Categorias e itens serão perdidos.
                    </p>

                    <div class="grid grid-cols-2 gap-3 mt-8">
                        <button
                            type="button"
                            @click="openDelete = false"
                            class="px-4 py-3 rounded-2xl bg-zinc-100 text-zinc-600 text-sm font-bold hover:bg-zinc-200 transition-all">
                            Cancelar
                        </button>
                        <button
                            type="button"
                            @click="document.getElementById(formToSubmit).submit(); openDelete = false"
                            class="px-4 py-3 rounded-2xl bg-red-600 text-white text-sm font-bold hover:bg-red-700 shadow-lg shadow-red-200 transition-all">
                            Confirmar
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-8"><?= $packages->links() ?></div>
</div>