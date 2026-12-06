
<section class="min-w-0 border border-[#1a1a1a] bg-[#0d0d0d] p-3 text-[#D4D4D4] sm:p-4">

    <div class="flex flex-wrap items-center justify-between gap-3 border border-[#1a1a1a] bg-[#101010] px-4 py-3">

        <div class="min-w-0">

            <?= view('_components.web.title', ['title' => 'Criar Novo Chamado']) ?>

            <p class="mt-2 text-xs leading-5 text-[#9A9A9A]">
                Entre em contato com nossa equipe de suporte.
            </p>

        </div>

        <a href="<?= e(to('user.tickets.index')) ?>" class="ds-back">&laquo; Voltar aos Chamados</a>

    </div>

    <div class="mt-3">

        <div class="mx-auto max-w-2xl space-y-3">

            <?= view('_components.web.alert-message') ?>

            <div class="border border-[#1a1a1a] bg-[#0d0d0d]">

                <div class="border-b border-[#1a1a1a] bg-[#101010] px-4 py-3">

                    <h2 class="text-xs font-bold uppercase tracking-wide text-[#FFFFFF]">
                        Informações do Chamado
                    </h2>

                    <p class="mt-2 text-xs leading-5 text-[#9A9A9A]">
                        Preencha os campos abaixo para enviar sua solicitação.
                    </p>

                </div>

                <form
                    action="<?= e(to('user.tickets.store')) ?>"
                    method="POST"
                    enctype="multipart/form-data"
                    class="space-y-4 p-4 sm:p-5 [&_label]:text-[#D4D4D4] [&_input]:rounded-none [&_input]:border-[#202020] [&_input]:bg-[#0d0d0d] [&_input]:text-[#EFEFEF] [&_input]:focus:border-[#444444]">

                    <?= csrf() ?>

                    <div class="min-w-0">

                        <?= view('_components.web.input', [
                            'type' => 'text',
                            'label' => 'Assunto do Chamado',
                            'model' => 'subject',
                            'placeholder' => 'Ex: Problema com compra ou erro ao conectar'
                        ]) ?>

                    </div>

                    <div class="min-w-0 space-y-2">

                        <label
                            for="department"
                            class="block text-xs font-semibold text-[#D4D4D4]">

                            Departamento

                        </label>

                        <select
                            name="department"
                            id="department"
                            class="h-11 w-full min-w-0 cursor-pointer border border-[#202020] bg-[#0d0d0d] px-3 text-sm text-[#D4D4D4] outline-none transition-colors hover:border-[#444444] focus:border-[#444444]">

                            <option value="" class="bg-[#0d0d0d] text-[#9A9A9A]">
                                Selecione o departamento responsável
                            </option>

                            <?php foreach ([
                                'financial' => 'Financeiro & Compras',
                                'technical' => 'Problemas Técnicos & Erros',
                                'bugs' => 'Reportar Bugs',
                                'complaints' => 'Denúncias & Revisão de Ban'
                            ] as $key => $value): ?>

                                <option
                                    value="<?= e($key) ?>"
                                    class="bg-[#0d0d0d] text-[#D4D4D4]">

                                    <?= e($value) ?>

                                </option>

                            <?php endforeach; ?>

                        </select>

                        <?php if (error('department')): ?>

                            <p class="text-xs text-[#FF6B6B]">
                                <?= e(error('department')) ?>
                            </p>

                        <?php endif; ?>

                    </div>

                    <div class="min-w-0 space-y-2">

                        <label
                            for="ticket-message"
                            class="block text-xs font-semibold text-[#D4D4D4]">

                            Mensagem / Descrição do Problema

                        </label>

                        <textarea
                            name="message"
                            id="ticket-message"
                            rows="6"
                            placeholder="Descreva o que aconteceu para que nossa equipe possa ajudar..."
                            class="block w-full min-w-0 resize-y border border-[#202020] bg-[#0d0d0d] px-3 py-3 text-sm leading-6 text-[#EFEFEF] outline-none transition-colors placeholder:text-[#8c8c8c] hover:border-[#444444] focus:border-[#444444]"></textarea>

                        <?php if (error('message')): ?>

                            <p class="text-xs text-[#FF6B6B]">
                                <?= e(error('message')) ?>
                            </p>

                        <?php endif; ?>

                        <p class="text-xs leading-5 text-[#9A9A9A]">
                            Quanto mais detalhes você informar, mais fácil será analisar sua solicitação.
                        </p>

                    </div>

                    <div class="min-w-0 space-y-2">

                        <?= view('_components.web.input', [
                            'type' => 'file',
                            'label' => 'Anexar Arquivo',
                            'model' => 'file',
                            'placeholder' => 'Selecione o arquivo'
                        ]) ?>

                        <p class="text-xs leading-5 text-[#9A9A9A]">
                            Caso necessário, envie um arquivo que ajude a explicar o problema.
                        </p>

                    </div>

                    <div class="border-t border-[#1a1a1a] pt-4">

                        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">

                            <p class="text-xs leading-5 text-[#9A9A9A]">
                                Confira as informações antes de enviar.
                            </p>

                            <div class="[&>button]:min-h-11 [&>button]:w-full [&>button]:cursor-pointer [&>button]:rounded-none [&>button]:border-[#161616] [&>button]:bg-[#FF6600] [&>button]:px-6 [&>button]:text-sm [&>button]:font-bold [&>button]:text-[#0D0D0D] [&>button]:transition-colors [&>button]:hover:border-[#444444] [&>button]:hover:bg-[#FF6600] sm:[&>button]:w-auto">

                                <?= view('_components.web.button-submit', [
                                    'title' => 'Abrir Chamado'
                                ]) ?>

                            </div>

                        </div>

                    </div>

                </form>

            </div>

        </div>

    </div>

</section>
