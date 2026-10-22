
<section class="min-w-0 border border-[#3C3C39] bg-[#252424] p-3 text-[#C5C6BE] sm:p-4">

    <div class="flex flex-wrap items-center justify-between gap-3 border border-[#3A3A3A] bg-[#101010] px-4 py-3">

        <div class="min-w-0">

            <?= view('_components.web.title', ['title' => 'Criar Novo Chamado']) ?>

            <p class="mt-2 text-xs leading-5 text-[#9D9D9D]">
                Entre em contato com nossa equipe de suporte.
            </p>

        </div>

        <a
            href="<?= e(to('user.tickets.index')) ?>"
            class="inline-flex min-h-10 shrink-0 items-center justify-center border border-[#3C3C39] bg-[#252424] px-4 py-2 text-xs font-semibold text-[#C5C6BE] transition-colors hover:border-[#0D74BC] hover:bg-[#092F4A] hover:text-white">

            Voltar aos Chamados

        </a>

    </div>

    <div class="mt-3">

        <div class="mx-auto max-w-2xl space-y-3">

            <?= view('_components.web.alert-message') ?>

            <div class="border border-[#3C3C39] bg-[#171717]">

                <div class="border-b border-[#3C3C39] bg-[#101010] px-4 py-3">

                    <h2 class="text-xs font-bold uppercase tracking-wide text-[#BAD8ED]">
                        Informações do Chamado
                    </h2>

                    <p class="mt-2 text-xs leading-5 text-[#9D9D9D]">
                        Preencha os campos abaixo para enviar sua solicitação.
                    </p>

                </div>

                <form
                    action="<?= e(to('user.tickets.store')) ?>"
                    method="POST"
                    enctype="multipart/form-data"
                    class="space-y-4 p-4 sm:p-5 [&_label]:text-[#C5C6BE] [&_input]:rounded-none [&_input]:border-[#3E3E3E] [&_input]:bg-[#252424] [&_input]:text-white [&_input]:focus:border-[#0D74BC]">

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
                            class="block text-xs font-semibold text-[#C5C6BE]">

                            Departamento

                        </label>

                        <select
                            name="department"
                            id="department"
                            class="h-11 w-full min-w-0 cursor-pointer border border-[#3E3E3E] bg-[#252424] px-3 text-sm text-[#C5C6BE] outline-none transition-colors hover:border-[#555555] focus:border-[#0D74BC]">

                            <option value="" class="bg-[#252424] text-[#9D9D9D]">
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
                                    class="bg-[#252424] text-[#C5C6BE]">

                                    <?= e($value) ?>

                                </option>

                            <?php endforeach; ?>

                        </select>

                        <?php if (error('department')): ?>

                            <p class="text-xs text-[#F65151]">
                                <?= e(error('department')) ?>
                            </p>

                        <?php endif; ?>

                    </div>

                    <div class="min-w-0 space-y-2">

                        <label
                            for="ticket-message"
                            class="block text-xs font-semibold text-[#C5C6BE]">

                            Mensagem / Descrição do Problema

                        </label>

                        <textarea
                            name="message"
                            id="ticket-message"
                            rows="6"
                            placeholder="Descreva o que aconteceu para que nossa equipe possa ajudar..."
                            class="block w-full min-w-0 resize-y border border-[#3E3E3E] bg-[#252424] px-3 py-3 text-sm leading-6 text-white outline-none transition-colors placeholder:text-[#737376] hover:border-[#555555] focus:border-[#0D74BC]"></textarea>

                        <?php if (error('message')): ?>

                            <p class="text-xs text-[#F65151]">
                                <?= e(error('message')) ?>
                            </p>

                        <?php endif; ?>

                        <p class="text-xs leading-5 text-[#9D9D9D]">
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

                        <p class="text-xs leading-5 text-[#9D9D9D]">
                            Caso necessário, envie um arquivo que ajude a explicar o problema.
                        </p>

                    </div>

                    <div class="border-t border-[#3C3C39] pt-4">

                        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">

                            <p class="text-xs leading-5 text-[#9D9D9D]">
                                Confira as informações antes de enviar.
                            </p>

                            <div class="[&>button]:min-h-11 [&>button]:w-full [&>button]:cursor-pointer [&>button]:rounded-none [&>button]:border-[#044573] [&>button]:bg-[#044573] [&>button]:px-6 [&>button]:text-sm [&>button]:font-bold [&>button]:text-white [&>button]:transition-colors [&>button]:hover:border-[#1167A4] [&>button]:hover:bg-[#1167A4] sm:[&>button]:w-auto">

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
