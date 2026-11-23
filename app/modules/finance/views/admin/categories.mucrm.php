<?= view('panels.admin._components.title', ['title' => 'Categorias financeiras']) ?>

<div class="space-y-4 mt-4">
    <?= view('panels.admin._components.alert-message') ?>
    <?= view('finance.admin._partials.nav', ['active' => 'categories']) ?>

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-4">
        <div class="bg-[#0A0A0A] border border-[#222222] rounded-lg p-4 shadow-sm xl:col-span-1">
            <h3 class="text-sm font-semibold text-[#FAFAFA] mb-4">Nova categoria</h3>
            <form action="<?= e(to('admin.finance.categories.store')) ?>" method="POST" class="space-y-3">
                <?= csrf() ?>
                <?= view('panels.admin._components.select', [
                    'label'       => 'Tipo',
                    'model'       => 'type',
                    'options'     => ['expense' => 'Despesa', 'income' => 'Receita'],
                    'placeholder' => 'Selecione',
                    'value'       => 'expense',
                ]) ?>
                <?= view('panels.admin._components.input', [
                    'label'       => 'Nome',
                    'model'       => 'name',
                    'placeholder' => 'Ex: Impostos',
                    'value'       => '',
                ]) ?>
                <?= view('panels.admin._components.input', [
                    'label'       => 'Slug (opcional)',
                    'model'       => 'slug',
                    'placeholder' => 'impostos',
                    'value'       => '',
                ]) ?>
                <?= view('panels.admin._components.button-submit', ['title' => 'Adicionar categoria']) ?>
            </form>
        </div>

        <div class="bg-[#0A0A0A] border border-[#222222] rounded-lg p-4 shadow-sm xl:col-span-2">
            <h3 class="text-sm font-semibold text-[#FAFAFA] mb-4">Categorias cadastradas</h3>
            <section class="admin-list overflow-hidden rounded-lg border border-[#222222]">
                <?php if (count($categories) === 0): ?>
                    <p class="px-3 py-8 text-center text-xs text-[#737373]">Nenhuma categoria cadastrada.</p>
                <?php else: ?>
                    <div class="admin-list-head hidden grid-cols-[1.3fr_1fr_0.8fr_0.7fr_auto] gap-3 px-3 py-2 lg:grid">
                        <div>Nome</div>
                        <div>Slug</div>
                        <div>Tipo</div>
                        <div>Origem</div>
                        <div class="text-right">Ações</div>
                    </div>
                    <?php foreach ($categories as $category): ?>
                        <div class="admin-list-row grid gap-3 px-3 py-2.5 lg:grid-cols-[1.3fr_1fr_0.8fr_0.7fr_auto] lg:items-center">
                            <div class="min-w-0">
                                <span class="admin-list-label">Nome</span>
                                <p class="truncate font-medium text-[#FAFAFA]"><?= e($category->name) ?></p>
                            </div>
                            <div class="min-w-0">
                                <span class="admin-list-label">Slug</span>
                                <p class="truncate text-xs text-[#A1A1A1]"><?= e($category->slug) ?></p>
                            </div>
                            <div>
                                <span class="admin-list-label">Tipo</span>
                                <span class="inline-flex px-2 py-0.5 rounded-full text-[10px] font-semibold <?= $category->type === 'income' ? 'bg-emerald-950/30 text-emerald-300' : 'bg-rose-950/40 text-rose-300' ?>">
                                    <?= $category->type === 'income' ? 'Receita' : 'Despesa' ?>
                                </span>
                            </div>
                            <div>
                                <span class="admin-list-label">Origem</span>
                                <p class="text-xs text-[#A1A1A1]"><?= $category->is_system ? 'Sistema' : 'Custom' ?></p>
                            </div>
                            <div class="lg:text-right">
                                <span class="admin-list-label">Ações</span>
                                <?php if (!$category->is_system): ?>
                                <form action="<?= e(to('admin.finance.categories.delete', ['category' => $category->id])) ?>" method="POST" onsubmit="return confirm('Remover esta categoria?')" class="m-0 inline-flex">
                                    <?= csrf() ?> <?= method('DELETE') ?>
                                    <button type="submit" class="inline-flex size-7 items-center justify-center rounded-md border border-[#222222] text-[#A1A1A1] transition-colors hover:border-red-900/50 hover:text-red-400">
                                        <i data-lucide="trash-2" class="size-3.5"></i>
                                    </button>
                                </form>
                                <?php else: ?>
                                    <span class="text-xs text-zinc-300">—</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </section>
        </div>
    </div>
</div>
