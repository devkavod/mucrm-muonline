<?= view('panels.admin.components.title', ['title' => 'Personagens']) ?> <?= view('panels.admin.components.alert-message') ?>

<div class="relative mt-6">
    <form action="<?= e(to('admin.characters')) ?>" method="GET" class="mb-6">
        <div class="flex items-center gap-3">
            <div class="relative flex-1 max-w-sm">
                <i data-lucide="search" class="absolute left-3 top-1/2 -translate-y-1/2 size-4 text-zinc-400"></i>
                <input
                    type="text"
                    name="search"
                    value="<?= e(request()->search) ?>"
                    class="w-full border border-zinc-300 bg-white rounded-xl py-2.5 pl-10 pr-4 focus:ring-2 focus:ring-zinc-200 focus:border-zinc-400 outline-none text-sm transition-all shadow-sm"
                    placeholder="Buscar por Nome do Personagem ou Conta" />
            </div>
            <button
                type="submit"
                class="bg-zinc-900 hover:bg-black text-white flex items-center gap-2 rounded-xl py-2.5 px-6 text-sm font-medium transition-all shadow-md active:scale-95">
                Filtrar
            </button>
        </div>
    </form>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <?php if (count($characters ?? []) > 0): foreach ($characters as $character): ?>
                <div
                    class="group relative border-zinc-200 bg-white hover:border-zinc-400 hover:shadow-xl hover:shadow-zinc-200/50 duration-300 border rounded-2xl p-5 flex flex-col justify-between">
                    <div class="space-y-1">
                        <p class="text-zinc-500 text-[10px] uppercase font-bold tracking-wider">Informações</p>
                        <p class="text-zinc-900 text-sm font-semibold">
                            Nome: <span class="text-zinc-600 font-normal"><?= e($character->Name) ?></span>
                        </p>
                        <p class="text-zinc-900 text-sm font-semibold">
                            Conta:
                            <a
                                href="<?= e(to('admin.accounts.edit', ['account' => $character->AccountID])) ?>"
                                class="text-zinc-600 font-normal"><?= e($character->AccountID) ?></a>
                        </p>
                    </div>

                    <div class="mt-6 flex items-center justify-between pt-4 border-t border-zinc-100">
                        <form
                            action="<?= e(to('admin.characters.toggle_block', ['character' => $character->Name])) ?>"
                            method="POST"
                            class="m-0">
                            <?= csrf() ?> <?= method('PATCH') ?>

                            <div class="flex flex-col gap-1">
                                <span
                                    class="text-[10px] font-bold <?= e($character->CtlCode == 1 ? 'text-red-500' : 'text-emerald-600') ?> uppercase tracking-tighter">
                                    <?= e($character->CtlCode == 1 ? 'Bloqueada' : 'Ativa') ?>
                                </span>

                                <?php if ($character->CtlCode == 0): ?>
                                    <button
                                        type="submit"
                                        class="relative inline-flex h-5 w-10 items-center rounded-full bg-emerald-500 transition-colors focus:outline-none">
                                        <span
                                            class="inline-block h-3 w-3 translate-x-6 transform rounded-full bg-white transition-transform"></span>
                                    </button>
                                <?php else: ?>
                                    <button
                                        type="submit"
                                        class="relative inline-flex h-5 w-10 items-center rounded-full bg-zinc-300 transition-colors focus:outline-none">
                                        <span
                                            class="inline-block h-3 w-3 translate-x-1 transform rounded-full bg-white transition-transform"></span>
                                    </button>
                                <?php endif; ?>
                            </div>
                        </form>

                        <a
                            href="<?= e(to('admin.characters.edit', ['character' => $character->Name])) ?>"
                            class="p-2.5 group/btn relative bg-zinc-100 text-zinc-500 hover:text-white hover:bg-zinc-900 rounded-xl transition-all border border-zinc-200">
                            <i data-lucide="pencil" class="size-4"></i>
                            <span
                                class="absolute bottom-full mb-2 left-1/2 -translate-x-1/2 pointer-events-none hidden group-hover/btn:block bg-zinc-900 text-[10px] text-white px-2 py-1 rounded shadow-xl whitespace-nowrap z-50">Editar</span>
                        </a>
                    </div>
                </div>
            <?php endforeach;
        else: ?>
            <div class="col-span-full text-center py-20 border-2 border-dashed border-zinc-200 rounded-3xl bg-zinc-50/50">
                <i data-lucide="user-x" class="size-10 text-zinc-300 mx-auto mb-4"></i>
                <p class="text-zinc-400 font-medium">Nenhum personagem encontrado no sistema.</p>
            </div>
        <?php endif; ?>
    </div>

    <div class="mt-8"><?= $characters->links() ?></div>
</div>