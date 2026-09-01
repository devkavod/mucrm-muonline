<?= view('panels.admin.components.title', ['title' => 'Shop']) ?>

<div class="bg-white rounded-xl border border-zinc-200 p-5 shadow-sm mb-4">
    <form action="<?= e(to('admin.shoppings.sockets')) ?>" method="POST" class="space-y-3">
        <?= csrf() ?>
        <?= method('PUT') ?>
        <div>
            <h3 class="text-sm font-bold text-zinc-900">Sistema de Socket (Seed Sphere)</h3>
            <p class="text-xs text-zinc-500">Ligue somente se o GameServer do seu MU realmente tiver socket.</p>
        </div>
        <div class="max-w-sm">
            <?= view('panels.admin.components.select', [
                'label'       => 'Socket no servidor',
                'model'       => 'sockets_enabled',
                'value'       => config('webshop.sockets_enabled') ? '1' : '0',
                'options'     => ['0' => 'Desligado', '1' => 'Ligado'],
                'placeholder' => 'Selecione uma opção',
            ]) ?>
        </div>
        <p class="text-[11px] leading-relaxed text-zinc-500">
            Seasons <strong>1, 2, 2.5 e 4 clássico</strong> <strong>não</strong> suportam socket — deixe Desligado.
            Ative somente a partir de Season 4 com Socket / Season 6+ (quando existir <span class="font-mono text-zinc-700">SocketItemType.txt</span> no GameServer).
            Com isso desligado, o shopping, o combo e o tooltip não mostram nem gravam seed no item.
        </p>
        <div class="flex justify-end">
            <?= view('panels.admin.components.button-submit', ['title' => 'Salvar Socket']) ?>
        </div>
    </form>
</div>

<?= view('panels.admin.components.alert-message') ?>

<div class="flex items-center justify-end gap-4 py-4">
    <div
        x-data="{ loading: false }"
        @click="if(!loading) $refs.fileInput.click()"
        :class="loading ? 'opacity-50 cursor-wait bg-zinc-50 dark:bg-zinc-900/50' : 'hover:border-emerald-500/50 hover:bg-emerald-50/50 dark:hover:bg-emerald-500/5'"
        class="group relative flex items-center gap-4 border-2 border-dashed border-zinc-200 dark:border-zinc-800 transition-all px-6 py-3 rounded-xl cursor-pointer">
        <form
            action="<?= e(to('admin.shoppings.add.items')) ?>"
            method="POST"
            enctype="multipart/form-data"
            class="hidden">
            <?= csrf() ?>
            <input
                type="file"
                x-ref="fileInput"
                name="item_txt"
                accept=".txt"
                @change="loading = true; $el.form.submit()"
            />
        </form>

        <div
            class="flex size-10 items-center justify-center rounded-lg bg-zinc-100 dark:bg-zinc-900 group-hover:bg-emerald-500 group-hover:text-white transition-colors">
            <template x-if="!loading">
                <i data-lucide="upload-cloud" class="size-5 text-zinc-500 group-hover:text-white transition-colors"></i>
            </template>

            <template x-if="loading">
                <svg
                    class="animate-spin size-5 text-emerald-500"
                    xmlns="http://www.w3.org/2000/svg"
                    fill="none"
                    viewbox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path
                        class="opacity-75"
                        fill="currentColor"
                        d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
            </template>
        </div>

        <div class="text-left">
            <p
                class="text-sm font-semibold text-zinc-700 dark:text-zinc-200"
                x-text="loading ? 'Processando itens...' : 'Importar item.txt'"></p>
            <p
                class="text-xs text-zinc-400"
                x-text="loading ? 'Por favor, aguarde a sincronização' : 'Sincronização automática de prototipos'"></p>
        </div>
    </div>

    <?= view('panels.admin.components.button-action', ['route' => 'admin.shoppings.items', 'label' => 'Todos os Itens', 'icon' => 'swords']) ?>
    <?= view('panels.admin.components.button-action', ['route' => 'admin.shoppings.create', 'label' => 'Novo Shopping', 'icon' => 'plus']) ?>
</div>

<div x-data="deleteConfirm()" class="relative mt-6">
    <div class="grid lg:grid-cols-4 md:grid-cols-2 grid-cols-1 gap-6">
        <?php $_i = $shoppings;

if (count($_i ?? []) > 0): foreach ($shoppings as $shopping): ?>
        <div
            class="group relative border-zinc-200 bg-white hover:border-zinc-400 hover:shadow-xl hover:shadow-zinc-200/50 duration-300 border rounded-2xl p-5 flex flex-col justify-between">
            <div class="mb-4">
                <div class="flex justify-between items-start">
                    <div class="flex flex-col">
                        <h3 class="text-zinc-900 font-bold text-base leading-tight mb-1"><?= e($shopping->name) ?></h3>

                        <?php if ($shopping->active): ?>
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
                            action="<?= e(to('admin.shoppings.toggle_active', ['shopping' => $shopping->id])) ?>"
                            method="POST"
                            class="mt-3 m-0">
                            <?= csrf() ?> <?= method('PUT') ?>
                            <button
                                type="submit"
                                class="relative inline-flex h-5 w-9 items-center rounded-full transition-colors focus:outline-none <?= e($shopping->active ? 'bg-emerald-500' : 'bg-zinc-300') ?>">
                                <span
                                    class="inline-block h-3 w-3 transform rounded-full bg-white transition-transform <?= e($shopping->active ? 'translate-x-5' : 'translate-x-1') ?>"></span>
                            </button>
                        </form>
                    </div>

                    <div class="flex items-center space-x-1.5">
                        <a
                            href="<?= e(to('admin.shoppings.edit', ['shopping' => $shopping->id])) ?>"
                            class="p-2 group/btn relative bg-zinc-100 text-zinc-500 hover:text-white hover:bg-zinc-900 rounded-lg transition-all border border-zinc-200">
                            <i data-lucide="pencil" class="size-3.5"></i>
                            <span
                                class="absolute bottom-full mb-2 left-1/2 -translate-x-1/2 pointer-events-none hidden group-hover/btn:block bg-zinc-900 text-[10px] text-white px-2 py-1 rounded shadow-xl whitespace-nowrap z-50">Editar</span>
                        </a>

                        <a
                            href="<?= e(to('admin.shoppings.categories', ['shopping' => $shopping->id])) ?>"
                            class="p-2 group/btn relative bg-zinc-100 text-zinc-500 hover:text-white hover:bg-zinc-900 rounded-lg transition-all border border-zinc-200">
                            <i data-lucide="tags" class="size-3.5"></i>
                            <span
                                class="absolute bottom-full mb-2 left-1/2 -translate-x-1/2 pointer-events-none hidden group-hover/btn:block bg-zinc-900 text-[10px] text-white px-2 py-1 rounded shadow-xl whitespace-nowrap z-50">Categorias</span>
                        </a>

                        <form
                            action="<?= e(to('admin.shoppings.delete', ['shopping' => $shopping->id])) ?>"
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
                <p class="text-[11px] text-zinc-500 line-clamp-2 italic leading-relaxed">
                    "<?= e($shopping->description) ?>"
                </p>

                <div class="bg-zinc-50 rounded-xl p-3 border border-zinc-100">
                    <p class="text-zinc-600 font-bold text-[10px] uppercase mb-2">Resumo do Shop</p>
                    <div class="grid grid-cols-2 gap-y-1">
                        <span class="text-[10px] text-zinc-500">Categorias:</span>
                        <span class="text-[10px] font-bold text-zinc-900 text-right"><?= e($shopping->sub_categories_count) ?></span>

                        <span class="text-[10px] text-zinc-500">Desconto:</span>
                        <span class="text-[10px] font-bold text-zinc-900 text-right"><?= e(config('user.coins')[$shopping->coin_discount]['name']) ?></span>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-1.5">
                    <?php if (config('webshop.sockets_enabled')): ?>
                    <div class="flex items-center gap-1.5 px-2 py-1 bg-zinc-100 rounded border border-zinc-200">
                        <span
                            class="size-1 rounded-full <?= e($shopping->socket_active ? 'bg-emerald-500' : 'bg-zinc-300') ?>"></span>
                        <span class="text-[9px] font-bold text-zinc-600">Socket</span>
                    </div>
                    <?php endif; ?>
                    <div class="flex items-center gap-1.5 px-2 py-1 bg-zinc-100 rounded border border-zinc-200">
                        <span
                            class="size-1 rounded-full <?= e($shopping->use_380_active ? 'bg-emerald-500' : 'bg-zinc-300') ?>"></span>
                        <span class="text-[9px] font-bold text-zinc-600">380</span>
                    </div>
                    <div class="flex items-center gap-1.5 px-2 py-1 bg-zinc-100 rounded border border-zinc-200">
                        <span
                            class="size-1 rounded-full <?= e($shopping->ancient_active ? 'bg-emerald-500' : 'bg-zinc-300') ?>"></span>
                        <span class="text-[9px] font-bold text-zinc-600">Ancient</span>
                    </div>
                    <div class="flex items-center gap-1.5 px-2 py-1 bg-zinc-100 rounded border border-zinc-200">
                        <span
                            class="size-1 rounded-full <?= e($shopping->harmony_active ? 'bg-emerald-500' : 'bg-zinc-300') ?>"></span>
                        <span class="text-[9px] font-bold text-zinc-600">Harmony</span>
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
