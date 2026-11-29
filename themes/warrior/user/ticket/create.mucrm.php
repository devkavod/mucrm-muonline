
<section class="min-w-0 border border-[#E4DDD2] bg-[#FFFFFF] p-3 text-[#3B332C] sm:p-4">

    <div class="flex flex-wrap items-center justify-between gap-3 border border-[#E4DDD2] bg-[#FAF7F2] px-4 py-3">

        <div class="min-w-0">

            <?= view('_components.web.title', ['title' => 'Criar Novo Chamado']) ?>

            <p class="mt-2 text-xs leading-5 text-[#7C7268]">
                Entre em contato com nossa equipe de suporte.
            </p>

        </div>

        <a
            href="<?= e(to('user.tickets.index')) ?>"
            class="inline-flex min-h-10 shrink-0 items-center justify-center border border-[#E4DDD2] bg-[#FFFFFF] px-4 py-2 text-xs font-semibold text-[#3B332C] transition-colors hover:border-[#B3261E] hover:bg-[#FBEFE9] hover:text-[#2A211B]">

            Voltar aos Chamados

        </a>

    </div>

    <div class="mt-3">

        <div class="mx-auto max-w-2xl space-y-3">

            <?= view('_components.web.alert-message') ?>

            <div class="border border-[#E4DDD2] bg-[#FFFFFF]">

                <div class="border-b border-[#E4DDD2] bg-[#FAF7F2] px-4 py-3">

                    <h2 class="text-xs font-bold uppercase tracking-wide text-[#B3261E]">
                        Informações do Chamado
                    </h2>

                    <p class="mt-2 text-xs leading-5 text-[#7C7268]">
                        Preencha os campos abaixo para enviar sua solicitação.
                    </p>

                </div>

                <form
                    action="<?= e(to('user.tickets.store')) ?>"
                    method="POST"
                    enctype="multipart/form-data"
                    class="space-y-4 p-4 sm:p-5 [&_label]:text-[#3B332C] [&_input]:rounded-none [&_input]:border-[#D8CFC1] [&_input]:bg-[#FFFFFF] [&_input]:text-[#2A211B] [&_input]:focus:border-[#B3261E]">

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
                            class="block text-xs font-semibold text-[#3B332C]">

                            Departamento

                        </label>

                        <select
                            name="department"
                            id="department"
                            class="h-11 w-full min-w-0 cursor-pointer border border-[#D8CFC1] bg-[#FFFFFF] px-3 text-sm text-[#3B332C] outline-none transition-colors hover:border-[#C9BEAD] focus:border-[#B3261E]">

                            <option value="" class="bg-[#FFFFFF] text-[#7C7268]">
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
                                    class="bg-[#FFFFFF] text-[#3B332C]">

                                    <?= e($value) ?>

                                </option>

                            <?php endforeach; ?>

                        </select>

                        <?php if (error('department')): ?>

                            <p class="text-xs text-[#C0392B]">
                                <?= e(error('department')) ?>
                            </p>

                        <?php endif; ?>

                    </div>

                    <div class="min-w-0 space-y-2">

                        <label
                            for="ticket-message"
                            class="block text-xs font-semibold text-[#3B332C]">

                            Mensagem / Descrição do Problema

                        </label>

                        <textarea
                            name="message"
                            id="ticket-message"
                            rows="6"
                            placeholder="Descreva o que aconteceu para que nossa equipe possa ajudar..."
                            class="block w-full min-w-0 resize-y border border-[#D8CFC1] bg-[#FFFFFF] px-3 py-3 text-sm leading-6 text-[#2A211B] outline-none transition-colors placeholder:text-[#9A9086] hover:border-[#C9BEAD] focus:border-[#B3261E]"></textarea>

                        <?php if (error('message')): ?>

                            <p class="text-xs text-[#C0392B]">
                                <?= e(error('message')) ?>
                            </p>

                        <?php endif; ?>

                        <p class="text-xs leading-5 text-[#7C7268]">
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

                        <p class="text-xs leading-5 text-[#7C7268]">
                            Caso necessário, envie um arquivo que ajude a explicar o problema.
                        </p>

                    </div>

                    <div class="border-t border-[#E4DDD2] pt-4">

                        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">

                            <p class="text-xs leading-5 text-[#7C7268]">
                                Confira as informações antes de enviar.
                            </p>

                            <div class="[&>button]:min-h-11 [&>button]:w-full [&>button]:cursor-pointer [&>button]:rounded-none [&>button]:border-[#9B2A1F] [&>button]:bg-[#B3832F] [&>button]:px-6 [&>button]:text-sm [&>button]:font-bold [&>button]:text-[#2A1A08] [&>button]:transition-colors [&>button]:hover:border-[#C99A43] [&>button]:hover:bg-[#C99A43] sm:[&>button]:w-auto">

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
