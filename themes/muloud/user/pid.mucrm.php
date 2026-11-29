
<section class="min-w-0 border border-[var(--ml-line)] bg-[var(--ml-surface)] p-3 text-[#d7d2c8] sm:p-4">

    <div class="flex flex-wrap items-center justify-between gap-3 border border-[var(--ml-line)] bg-[var(--ml-panel)] px-4 py-3">

        <div class="min-w-0">

            <?= view('_components.web.title', ['title' => 'Alterar Personal ID']) ?>

            <p class="mt-2 text-xs leading-5 text-[var(--ml-mute)]">
                Atualize o Personal ID vinculado à sua conta.
            </p>

        </div>

        <a
            href="<?= e(to('user.panel')) ?>"
            class="inline-flex min-h-10 shrink-0 items-center justify-center border border-[var(--ml-line)] bg-[var(--ml-surface)] px-4 py-2 text-xs font-semibold text-[#d7d2c8] transition-colors hover:border-[var(--ml-accent)] hover:bg-[var(--ml-wood)] hover:text-[var(--ml-text)]">

            Voltar à Minha Conta

        </a>

    </div>

    <div class="mt-3">

        <div class="mx-auto max-w-xl space-y-3">

            <?= view('_components.web.alert-message') ?>

            <div class="border border-[var(--ml-line)] bg-[var(--ml-panel-2)]">

                <div class="border-b border-[var(--ml-line)] bg-[var(--ml-panel)] px-4 py-3">

                    <h2 class="text-xs font-bold uppercase tracking-wide text-[var(--ml-gold)]">
                        Atualização de Personal ID
                    </h2>

                    <p class="mt-2 text-xs leading-5 text-[var(--ml-mute)]">
                        Informe o novo Personal ID que deseja utilizar em sua conta.
                    </p>

                </div>

                <form
                    action="<?= e(to('user.pid.update')) ?>"
                    method="POST"
                    class="space-y-4 p-4 sm:p-5 [&_label]:text-[#d7d2c8] [&_input]:rounded-none [&_input]:border-[var(--ml-line)] [&_input]:bg-[var(--ml-surface)] [&_input]:text-[var(--ml-text)] [&_input]:focus:border-[var(--ml-accent)]">

                    <?= csrf() ?>

                    <div class="min-w-0">

                        <?= view('_components.web.input', [
                            'type' => 'number',
                            'label' => 'Novo Personal ID',
                            'model' => 'pid',
                            'placeholder' => 'Digite seu novo Personal ID'
                        ]) ?>

                    </div>

                    <div class="border-t border-[var(--ml-line)] pt-4">

                        <div class="[&>button]:min-h-11 [&>button]:w-full [&>button]:cursor-pointer [&>button]:rounded-none [&>button]:border-[var(--ml-accent)] [&>button]:bg-[var(--ml-accent)] [&>button]:px-5 [&>button]:text-sm [&>button]:font-bold [&>button]:text-[var(--ml-on-accent)] [&>button]:transition-colors [&>button]:hover:border-[var(--ml-accent-deep)] [&>button]:hover:bg-[var(--ml-accent-deep)] sm:[&>button]:w-auto">

                            <?= view('_components.web.button-submit', [
                                'title' => 'Confirmar Alteração'
                            ]) ?>

                        </div>

                    </div>

                </form>

            </div>

            <p class="px-2 text-center text-xs leading-5 text-[var(--ml-mute)]">
                Confira o Personal ID informado antes de confirmar a alteração.
            </p>

        </div>

    </div>

</section>
