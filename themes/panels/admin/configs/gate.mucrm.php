<?= view('panels.admin.components.title', ['title' => 'Configurações do Gate']) ?>

<div class="p-6 space-y-6" x-data="{ open: false, targetIndex: null }">
    <?= view('panels.admin.components.alert-message') ?>

    <a href="<?= e(to('gates.index')) ?>" target="_blank" class="inline-flex items-center gap-2 px-3 py-2 rounded bg-zinc-950 hover:bg-zinc-700 text-white text-sm">
        <i data-lucide="eye" class="size-4"></i>
        Visualizar Links do Gate.</a>

    <form action="<?= e(to('admin.config.gate.store')) ?>" method="POST" class="space-y-6">
        <?= csrf() ?>

        <div class="bg-white rounded-xl border border-zinc-200 p-6 shadow-sm ">
            <div class="mb-6">
                <h3 class="text-sm font-bold text-zinc-900">Adicionar Novo Link no Gate</h3>
                <p class="text-xs text-zinc-500">Insira as informações do botão que aparecerá no domínio do cliente.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 bg-zinc-50/50 p-4 rounded-xl border border-zinc-200">
                <?= view('panels.admin.components.input', ['label' => 'Título do Botão', 'model' => 'title', 'value' => '', 'placeholder' => 'Ex: Baixar Client Sem Som']) ?>
                <?= view('panels.admin.components.input', ['label' => 'Subtítulo / Descrição', 'model' => 'description', 'value' => '', 'placeholder' => 'Ex: Download direto via Mediafire']) ?>
                <?= view('panels.admin.components.select', [
                    'label'   => 'Ícone do Botão',
                    'model'   => 'icon',
                    'value'   => '',
                    'options' => [
                        'discord'   => 'Discord',
                        'whatsapp'  => 'WhatsApp',
                        'instagram' => 'Instagram',
                        'youtube'   => 'YouTube',
                        'tiktok'    => 'TikTok',
                        'facebook'  => 'Facebook',
                        'telegram'  => 'Telegram',
                        'download'  => 'Download do Jogo',
                        'gamepad'   => 'Criar Conta / Cadastro',
                        'shopping'  => 'WebShop / Loja',
                        'link'      => 'Link Genérico (Site / Outros)',
                    ],
                    'placeholder' => 'Selecione um ícone...',
                ]) ?>
                <?= view('panels.admin.components.input', ['label' => 'URL de Destino', 'model' => 'link', 'value' => '', 'placeholder' => 'https://...']) ?>
            </div>
            
            <div class="pt-4 border-t border-zinc-100 flex justify-end mt-4">
                <button type="submit" class="px-4 py-2 bg-zinc-900 text-white text-xs font-bold rounded-lg hover:bg-zinc-800 transition-colors">
                    + Adicionar na Lista
                </button>
            </div>
        </div>
    </form>

    <form action="<?= e(to('admin.config.gate.update')) ?>" method="POST" class="space-y-6">
        <?= csrf() ?>

        <div class="bg-white rounded-xl border border-zinc-200 p-6 shadow-sm">
            <div class="mb-4">
                <h3 class="text-sm font-bold text-zinc-900">Gerenciar Links do Gate</h3>
                <p class="text-xs text-zinc-500">Arraste as linhas para ordenar e clique em salvar no final.</p>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-zinc-200">
                    <thead class="bg-zinc-50">
                        <tr>
                            <th class="w-10"></th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-zinc-500 uppercase">Ícone</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-zinc-500 uppercase">Título / Descrição</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-zinc-500 uppercase">Link</th>
                            <th class="px-6 py-3 text-right text-xs font-bold text-zinc-500 uppercase">Ações</th>
                        </tr>
                    </thead>
                    <tbody id="sortable-list" class="divide-y divide-zinc-200 bg-white">
                        <?php $_i = $gates;

if (count($_i ?? []) > 0): foreach ($gates as $index => $gate): ?>
                            <tr class="hover:bg-zinc-50/80 transition-colors cursor-move">
                                <td class="px-4 py-4 text-zinc-400 text-center handle select-none">
                                    <i data-lucide="menu" class="size-4"></i>
                                </td>
                                
                                <input type="hidden" name="gates[<?= e($index) ?>][icon]" value="<?= e($gate['icon']) ?>">
                                <input type="hidden" name="gates[<?= e($index) ?>][title]" value="<?= e($gate['title']) ?>">
                                <input type="hidden" name="gates[<?= e($index) ?>][description]" value="<?= e($gate['description']) ?>">
                                <input type="hidden" name="gates[<?= e($index) ?>][link]" value="<?= e($gate['link']) ?>">

                                <td class="px-6 py-4 whitespace-nowrap text-sm text-zinc-600 font-mono">
                                    <div class="flex items-center">
                                        <img src="<?= e(src('images/redes/' . $gate['icon'] . '.svg')) ?>" alt="<?= e($gate['icon']) ?>" class="size-4">
                                    <span class="ml-2 capitalize"><?= e($gate['icon']) ?></span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-semibold text-zinc-900"><?= e($gate['title']) ?></div>
                                    <div class="text-xs text-zinc-500"><?= e($gate['description']) ?></div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-zinc-500 max-w-xs truncate">
                                    <a href="<?= e($gate['link']) ?>" target="_blank" class="text-blue-600 hover:viewnderline"><?= e($gate['link']) ?></a>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <button
                                        type="button"
                                        @click="targetIndex = '<?= e($index) ?>'; open = true"
                                        class="p-2 group/btn relative bg-red-50 text-red-500 hover:bg-red-500 hover:text-white rounded-lg transition-all border border-red-100">
                                        <i data-lucide="trash-2" class="size-3.5"></i>
                                        <span class="absolute bottom-full mb-2 left-1/2 -translate-x-1/2 pointer-events-none hidden group-hover/btn:block bg-red-600 text-xs text-white px-2 py-1 rounded shadow-xl whitespace-nowrap z-50">
                                            Apagar
                                        </span>
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach;
else: ?>
                            <tr>
                                <td colspan="5" class="px-6 py-10 text-center text-sm text-zinc-400">
                                    Nenhum link cadastrado ainda no Gate.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="pt-6 border-t border-zinc-100 flex justify-end mt-6">
                <?= view('panels.admin.components.button-submit', ['title' => 'Salvar Ordem']) ?>
            </div>
        </div>
    </form>

    <div x-show="open" class="fixed inset-0 z-[9999] overflow-y-auto" style="display: none" x-transition.opacity>
        <div class="fixed inset-0 bg-zinc-900/40 backdrop-blur-sm"></div>

        <div class="flex items-center justify-center min-h-screen p-4">
            <form 
                method="POST"
                @submit="$el.action = '<?= e(to('admin.config.gate.delete', ['id' => ''])) ?>/' + targetIndex"
                class="bg-white border border-zinc-200 w-full max-w-sm rounded-3xl p-8 shadow-2xl relative z-50"
                x-show="open"
                x-transition.scale
                @click.away="open = false">
                <?= csrf() ?>
                <?= method('DELETE') ?>

                <div class="flex flex-col items-center text-center">
                    <div class="size-14 rounded-2xl bg-red-50 text-red-500 flex items-center justify-center mb-5 shadow-sm border border-red-100">
                        <i data-lucide="trash-2" class="size-7"></i>
                    </div>

                    <h3 class="text-zinc-900 text-xl font-bold uppercase tracking-tight">Remover Link?</h3>
                    <p class="text-zinc-500 text-sm mt-2">
                        Tem certeza que deseja remover este link do seu Gate? Esta ação não pode ser desfeita.
                    </p>
                </div>

                <div class="grid grid-cols-2 gap-3 mt-8">
                    <button
                        type="button"
                        @click="open = false; targetIndex = null"
                        class="px-4 py-3 rounded-2xl bg-zinc-100 text-zinc-600 text-sm font-bold hover:bg-zinc-200 transition-all">
                        Cancelar
                    </button>
                    
                    <button
                        type="submit"
                        class="px-4 py-3 rounded-2xl bg-red-600 text-white text-sm font-bold hover:bg-red-700 shadow-lg shadow-red-200 transition-all">
                        Confirmar Exclusão
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>