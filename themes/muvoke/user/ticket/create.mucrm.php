<?php
/* Account/TicketCreate.vue */
$departments = [
    'financial'  => 'Financeiro & Compras',
    'technical'  => 'Problemas Técnicos & Erros',
    'bugs'       => 'Reportar Bugs',
    'complaints' => 'Denúncias & Revisão de Ban',
];
$selected = (string) old('department');
?>
<?= view('_components.web.page-start', [
    'title'       => 'Abrir chamado',
    'description' => 'Descreva o problema com detalhes para a equipe resolver mais rápido.',
    'crumbs'      => [
        ['label' => 'Painel', 'href' => (string) to('user.panel')],
        ['label' => 'Suporte', 'href' => (string) to('user.tickets.index')],
    ],
]) ?>
    <form action="<?= e(to('user.tickets.store')) ?>" method="POST" enctype="multipart/form-data" class="max-w-3xl space-y-5"
        x-data="{ department: '<?= e($selected) ?>', file: '' }">
        <?= csrf() ?>

        <div>
            <p class="label mb-2">Departamento</p>
            <div class="grid gap-2.5 sm:grid-cols-2">
                <?php foreach ($departments as $value => $label): ?>
                    <label class="cursor-pointer rounded-xl border px-4 py-3 text-sm font-semibold transition-colors"
                        :class="department === '<?= e($value) ?>' ? 'border-blue-400/70 bg-blue-950/60 text-blue-200' : 'border-zinc-800 bg-black/25 text-zinc-300 hover:border-zinc-600'">
                        <?= e($label) ?>
                        <input type="radio" name="department" value="<?= e($value) ?>" x-model="department" class="sr-only" />
                    </label>
                <?php endforeach; ?>
            </div>
            <?php if (($departmentError = error('department')) !== ''): ?>
                <p class="mt-1.5 text-xs text-blood-300"><?= e($departmentError) ?></p>
            <?php endif; ?>
        </div>

        <?= view('_components.web.input', ['label' => 'Assunto', 'model' => 'subject', 'placeholder' => 'Ex.: Não recebi meus Golds']) ?>

        <?= view('_components.web.field-start', ['label' => 'Mensagem', 'name' => 'message']) ?>
        <textarea name="message" rows="6" placeholder="Conte o que aconteceu, quando e com qual personagem."><?= e(old('message')) ?></textarea>
        <?= view('_components.web.field-end', ['name' => 'message']) ?>

        <div>
            <p class="label mb-2">Anexo <span class="normal-case text-zinc-600">(opcional)</span></p>
            <label class="flex cursor-pointer items-center justify-between gap-3 rounded-xl border border-dashed border-zinc-700 px-4 py-3 transition-colors hover:border-blue-500/60">
                <span class="truncate text-sm text-zinc-300" x-text="file || 'Escolher imagem (PNG, JPG, GIF ou WEBP)'">Escolher imagem (PNG, JPG, GIF ou WEBP)</span>
                <span class="btn-soft btn-sm shrink-0">Procurar</span>
                <input type="file" name="file" class="sr-only" accept="image/png,image/jpeg,image/gif,image/webp"
                    @change="file = $event.target.files[0] ? $event.target.files[0].name : ''" />
            </label>
            <?php if (($fileError = error('file')) !== ''): ?>
                <p class="mt-1.5 text-xs text-blood-300"><?= e($fileError) ?></p>
            <?php endif; ?>
        </div>

        <div class="pt-1">
            <button type="submit" class="btn-primary">Enviar chamado</button>
        </div>
    </form>
<?= view('_components.web.page-end') ?>
