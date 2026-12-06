
<section class="min-w-0 border border-[#263244] bg-[#121821] p-3 text-[#C9D3E0] sm:p-4">

    <div class="flex flex-wrap items-center justify-between gap-3 border border-[#263244] bg-[#161D28] px-4 py-3">

        <div class="min-w-0">

            <?= view('_components.web.title', ['title' => 'Criar Novo Chamado']) ?>

            <p class="mt-2 text-xs leading-5 text-[#8A97AA]">
                Entre em contato com nossa equipe de suporte.
            </p>

        </div>

        <a
            href="<?= e(to('user.tickets.index')) ?>"
            class="inline-flex min-h-10 shrink-0 items-center justify-center border border-[#263244] bg-[#121821] px-4 py-2 text-xs font-semibold text-[#C9D3E0] transition-colors hover:border-[#38D3F2] hover:bg-[#0E2A36] hover:text-[#E8EEF6]">

            Voltar aos Chamados

        </a>

    </div>

    <div class="mt-3">

        <div class="mx-auto max-w-2xl space-y-3">

            <?= view('_components.web.alert-message') ?>

            <div class="border border-[#263244] bg-[#121821]">

                <div class="border-b border-[#263244] bg-[#161D28] px-4 py-3">

                    <h2 class="text-xs font-bold uppercase tracking-wide text-[#38D3F2]">
                        Informações do Chamado
                    </h2>

                    <p class="mt-2 text-xs leading-5 text-[#8A97AA]">
                        Preencha os campos abaixo para enviar sua solicitação.
                    </p>

                </div>

                <form
                    action="<?= e(to('user.tickets.store')) ?>"
                    method="POST"
                    enctype="multipart/form-data"
                    class="space-y-4 p-4 sm:p-5 [&_label]:text-[#C9D3E0] [&_input]:rounded-none [&_input]:border-[#2E3B50] [&_input]:bg-[#121821] [&_input]:text-[#E8EEF6] [&_input]:focus:border-[#38D3F2]">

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
                            class="block text-xs font-semibold text-[#C9D3E0]">

                            Departamento

                        </label>

                        <select
                            name="department"
                            id="department"
                            class="h-11 w-full min-w-0 cursor-pointer border border-[#2E3B50] bg-[#121821] px-3 text-sm text-[#C9D3E0] outline-none transition-colors hover:border-[#335069] focus:border-[#38D3F2]">

                            <option value="" class="bg-[#121821] text-[#8A97AA]">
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
                                    class="bg-[#121821] text-[#C9D3E0]">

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
                            class="block text-xs font-semibold text-[#C9D3E0]">

                            Mensagem / Descrição do Problema

                        </label>

                        <textarea
                            name="message"
                            id="ticket-message"
                            rows="6"
                            placeholder="Descreva o que aconteceu para que nossa equipe possa ajudar..."
                            class="block w-full min-w-0 resize-y border border-[#2E3B50] bg-[#121821] px-3 py-3 text-sm leading-6 text-[#E8EEF6] outline-none transition-colors placeholder:text-[#5F6C7F] hover:border-[#335069] focus:border-[#38D3F2]"></textarea>

                        <?php if (error('message')): ?>

                            <p class="text-xs text-[#FF6B6B]">
                                <?= e(error('message')) ?>
                            </p>

                        <?php endif; ?>

                        <p class="text-xs leading-5 text-[#8A97AA]">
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

                        <p class="text-xs leading-5 text-[#8A97AA]">
                            Caso necessário, envie um arquivo que ajude a explicar o problema.
                        </p>

                    </div>

                    <div class="border-t border-[#263244] pt-4">

                        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">

                            <p class="text-xs leading-5 text-[#8A97AA]">
                                Confira as informações antes de enviar.
                            </p>

                            <div class="[&>button]:min-h-11 [&>button]:w-full [&>button]:cursor-pointer [&>button]:rounded-none [&>button]:border-[#0E3A4A] [&>button]:bg-[#16B4D8] [&>button]:px-6 [&>button]:text-sm [&>button]:font-bold [&>button]:text-[#06222C] [&>button]:transition-colors [&>button]:hover:border-[#3CCBEA] [&>button]:hover:bg-[#3CCBEA] sm:[&>button]:w-auto">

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
