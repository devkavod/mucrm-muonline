
<section class="min-w-0 border border-[#D7DEDF] bg-[#FFFFFF] p-3 text-[#313636] sm:p-4">

    <div class="flex flex-wrap items-center justify-between gap-3 border border-[#D7DEDF] bg-[#F4F8F8] px-4 py-3">

        <div class="min-w-0">

            <?= view('_components.web.title', ['title' => 'Criar Novo Chamado']) ?>

            <p class="mt-2 text-xs leading-5 text-[#6E7576]">
                Entre em contato com nossa equipe de suporte.
            </p>

        </div>

        <a
            href="<?= e(to('user.tickets.index')) ?>"
            class="inline-flex min-h-10 shrink-0 items-center justify-center border border-[#D7DEDF] bg-[#FFFFFF] px-4 py-2 text-xs font-semibold text-[#313636] transition-colors hover:border-[#34989D] hover:bg-[#EFF4F5] hover:text-[#202525]">

            Voltar aos Chamados

        </a>

    </div>

    <div class="mt-3">

        <div class="mx-auto max-w-2xl space-y-3">

            <?= view('_components.web.alert-message') ?>

            <div class="border border-[#D7DEDF] bg-[#FFFFFF]">

                <div class="border-b border-[#D7DEDF] bg-[#F4F8F8] px-4 py-3">

                    <h2 class="text-xs font-bold uppercase tracking-wide text-[#34989D]">
                        Informações do Chamado
                    </h2>

                    <p class="mt-2 text-xs leading-5 text-[#6E7576]">
                        Preencha os campos abaixo para enviar sua solicitação.
                    </p>

                </div>

                <form
                    action="<?= e(to('user.tickets.store')) ?>"
                    method="POST"
                    enctype="multipart/form-data"
                    class="space-y-4 p-4 sm:p-5 [&_label]:text-[#313636] [&_input]:rounded-none [&_input]:border-[#C8D0D1] [&_input]:bg-[#FFFFFF] [&_input]:text-[#202525] [&_input]:focus:border-[#34989D]">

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
                            class="block text-xs font-semibold text-[#313636]">

                            Departamento

                        </label>

                        <select
                            name="department"
                            id="department"
                            class="h-11 w-full min-w-0 cursor-pointer border border-[#C8D0D1] bg-[#FFFFFF] px-3 text-sm text-[#313636] outline-none transition-colors hover:border-[#B5C0C1] focus:border-[#34989D]">

                            <option value="" class="bg-[#FFFFFF] text-[#6E7576]">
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
                                    class="bg-[#FFFFFF] text-[#313636]">

                                    <?= e($value) ?>

                                </option>

                            <?php endforeach; ?>

                        </select>

                        <?php if (error('department')): ?>

                            <p class="text-xs text-[#D14B66]">
                                <?= e(error('department')) ?>
                            </p>

                        <?php endif; ?>

                    </div>

                    <div class="min-w-0 space-y-2">

                        <label
                            for="ticket-message"
                            class="block text-xs font-semibold text-[#313636]">

                            Mensagem / Descrição do Problema

                        </label>

                        <textarea
                            name="message"
                            id="ticket-message"
                            rows="6"
                            placeholder="Descreva o que aconteceu para que nossa equipe possa ajudar..."
                            class="block w-full min-w-0 resize-y border border-[#C8D0D1] bg-[#FFFFFF] px-3 py-3 text-sm leading-6 text-[#202525] outline-none transition-colors placeholder:text-[#8C9394] hover:border-[#B5C0C1] focus:border-[#34989D]"></textarea>

                        <?php if (error('message')): ?>

                            <p class="text-xs text-[#D14B66]">
                                <?= e(error('message')) ?>
                            </p>

                        <?php endif; ?>

                        <p class="text-xs leading-5 text-[#6E7576]">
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

                        <p class="text-xs leading-5 text-[#6E7576]">
                            Caso necessário, envie um arquivo que ajude a explicar o problema.
                        </p>

                    </div>

                    <div class="border-t border-[#D7DEDF] pt-4">

                        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">

                            <p class="text-xs leading-5 text-[#6E7576]">
                                Confira as informações antes de enviar.
                            </p>

                            <div class="[&>button]:min-h-11 [&>button]:w-full [&>button]:cursor-pointer [&>button]:rounded-none [&>button]:border-[#308D91] [&>button]:bg-[#CA3558] [&>button]:px-6 [&>button]:text-sm [&>button]:font-bold [&>button]:text-[#FFFFFF] [&>button]:transition-colors [&>button]:hover:border-[#C94362] [&>button]:hover:bg-[#C94362] sm:[&>button]:w-auto">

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
