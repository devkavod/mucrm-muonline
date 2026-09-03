<div class="bg-zinc-950 text-zinc-400">
    <div class="p-2 border-b border-blue-950/80 bg-gradient-to-r from-blue-900/30 via-blue-900/20 to-transparent flex items-center justify-between">
        <?= view('_components.web.title', ['title' => 'Criar Novo Chamado']) ?>
    </div>
    <div class="p-6 space-y-6">
        <div class="flex justify-center">
            <a
                href="<?= e(to('user.tickets.index')) ?>"
                class="flex items-center gap-2 px-4 py-2  rounded border border-zinc-800 text-xs font-bold uppercase tracking-widest text-zinc-500 hover:text-zinc-100 hover:bg-zinc-900 transition-all">
                <i data-lucide="arrow-left" class="w-4 h-4"></i> Voltar
            </a>
        </div>
        
        <?= view('_components.web.alert-message') ?>

        <form action="<?= e(to('user.tickets.store')) ?>" method="POST" class="space-y-6" enctype="multipart/form-data">
            <?= csrf() ?>

            <?= view('_components.web.input', [
                'type'        => 'text',
                'label'       => 'Assunto do Chamado',
                'model'       => 'subject',
                'placeholder' => 'Ex: Não recebi meus Golds / Erro ao conectar',
            ]) ?>

            <?= view('_components.web.input', [
                'type'        => 'file',
                'label'       => 'Anexar Arquivo',
                'model'       => 'file',
                'placeholder' => 'Selecione o arquivo',
            ]) ?>

            <div class="space-y-2">
                <label class="block text-zinc-400 text-xs font-medium tracking-wider mb-2">
                    Departamento
                </label>
                <select name="department" class="w-full bg-zinc-900/50 border border-zinc-800  rounded py-2.5 px-4 text-zinc-100 text-sm transition-all duration-200 placeholder:text-zinc-600 outline-none focus:outline-none text-sm focus:border-zinc-500 focus:bg-zinc-900 focus:ring-1 focus:ring-zinc-500">
                    <option value="">Selecione o departamento responsável...</option>
                    <?php foreach (
                        [
                            'financial'  => 'Financeiro & Compras',
                            'technical'  => 'Problemas Técnicos & Erros',
                            'bugs'       => 'Reportar Bugs',
                            'complaints' => 'Denúncias & Revisão de Ban',
                        ] as $key => $value
                    ): ?>
                        <option value="<?php echo $key; ?>"><?php echo $value; ?></option>
                    <?php endforeach; ?>
                </select>

                <span class="text-xs text-red-500 flex items-center gap-1 mt-1"> <?= e(error('department')) ?> </span>
            </div>

            <div class="space-y-2">
                <label class="block text-zinc-400 text-xs font-medium tracking-wider mb-2">
                    Mensagem / Descrição do Problema
                </label>
                <textarea name="message" rows="5" placeholder="Descreva detalhadamente o que aconteceu para que nossa equipe possa te ajudar..." class="w-full bg-zinc-900/50 border border-zinc-800  rounded py-2.5 px-4 text-zinc-100 text-sm transition-all duration-200 placeholder:text-zinc-600 outline-none focus:outline-none text-sm focus:border-zinc-500 focus:bg-zinc-900 focus:ring-1 focus:ring-zinc-500 resize-none"></textarea>

                <span class="text-xs text-red-500 flex items-center gap-1 mt-1"> <?= e(error('message')) ?> </span>

            </div>

            <div class="pt-2">
                <?= view('_components.web.button-submit', ['title' => 'Abrir Ticket']) ?>
            </div>
        </form>
    </div>
</div>