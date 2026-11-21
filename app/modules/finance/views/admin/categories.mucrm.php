<?= view('panels.admin._components.title', ['title' => 'Categorias financeiras']) ?>

<div class="space-y-6 mt-4">
    <?= view('panels.admin._components.alert-message') ?>
    <?= view('finance.admin._partials.nav', ['active' => 'categories']) ?>

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-4">
        <div class="bg-white border border-zinc-200 rounded-2xl p-5 shadow-sm xl:col-span-1">
            <h3 class="text-sm font-semibold text-zinc-900 mb-4">Nova categoria</h3>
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

        <div class="bg-white border border-zinc-200 rounded-2xl p-5 shadow-sm xl:col-span-2">
            <h3 class="text-sm font-semibold text-zinc-900 mb-4">Categorias cadastradas</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="text-left text-[10px] uppercase tracking-widest text-zinc-400 border-b border-zinc-100">
                            <th class="pb-2 font-bold">Nome</th>
                            <th class="pb-2 font-bold">Slug</th>
                            <th class="pb-2 font-bold">Tipo</th>
                            <th class="pb-2 font-bold">Origem</th>
                            <th class="pb-2 font-bold text-right">Ações</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-50">
                        <?php foreach ($categories as $category): ?>
                        <tr>
                            <td class="py-3 font-medium text-zinc-900"><?= e($category->name) ?></td>
                            <td class="py-3 text-zinc-500 text-xs"><?= e($category->slug) ?></td>
                            <td class="py-3">
                                <span class="inline-flex px-2 py-0.5 rounded-full text-[10px] font-semibold <?= $category->type === 'income' ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' ?>">
                                    <?= $category->type === 'income' ? 'Receita' : 'Despesa' ?>
                                </span>
                            </td>
                            <td class="py-3 text-xs text-zinc-500"><?= $category->is_system ? 'Sistema' : 'Custom' ?></td>
                            <td class="py-3 text-right">
                                <?php if (!$category->is_system): ?>
                                <form action="<?= e(to('admin.finance.categories.delete', ['category' => $category->id])) ?>" method="POST" onsubmit="return confirm('Remover esta categoria?')">
                                    <?= csrf() ?> <?= method('DELETE') ?>
                                    <button type="submit" class="p-2 rounded-lg bg-red-50 text-red-500 hover:bg-red-500 hover:text-white">
                                        <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                    </button>
                                </form>
                                <?php else: ?>
                                    <span class="text-xs text-zinc-300">—</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
