
<section class="overflow-hidden rounded-xl border border-white/10 bg-[#151619] font-sans text-[#EDEAE6]">

    <div class="border-b border-white/10 bg-[#1C1D21] px-5 py-4 sm:px-6">

        <?= view('_components.web.title', ['title' => 'Doações']) ?>

        <p class="mt-2 text-xs leading-5 text-[#969398]">
            Contribua com o crescimento de <?= e(config('app.server.name')) ?> e aproveite os benefícios disponíveis.
        </p>

    </div>

    <div class="space-y-5 p-4 sm:p-6">

        <?php if (config('user.donation.mp_token')): ?>

            <?php if (logged()): ?>

                <?php
                $mpUrl = flash('mp_url', '');
                $mpUrl = is_string($mpUrl) ? $mpUrl : '';
                ?>

                <div class="overflow-hidden rounded-lg border border-white/10 bg-[#1C1D21]">

                    <div class="border-b border-white/10 bg-[#222327] px-4 py-3.5">

                        <h2 class="text-sm font-bold text-[#F0ECE7]">
                            Realizar doação
                        </h2>

                        <p class="mt-1 text-xs leading-5 text-[#969398]">
                            Escolha o valor que deseja contribuir.
                        </p>

                    </div>

                    <div class="p-4 sm:p-5">

                        <?= view('_components.web.alert-message') ?>

                        <form
                            action="<?= e(to('plugin.donate.store')) ?>"
                            method="POST"
                            x-data="{ isLoading: false }"
                            <?php if ($mpUrl !== ''): ?>
                                x-init='window.location.href = <?= json_encode($mpUrl, JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP) ?>'
                            <?php endif; ?>
                            @submit="isLoading = true"
                            class="space-y-5">

                            <?= csrf() ?>

                            <div class="max-w-md [&>div]:!mb-0">

                                <?= view('_components.web.input', [
                                    'type' => 'number',
                                    'label' => 'Valor da Doação',
                                    'model' => 'amount',
                                    'placeholder' => 'Digite o valor'
                                ]) ?>

                            </div>

                            <div class="flex flex-wrap items-center justify-between gap-3 border-t border-white/10 pt-5">

                                <p class="max-w-sm text-xs leading-5 text-[#969398]">
                                    Você será direcionado ao ambiente de pagamento para continuar.
                                </p>

                                <button
                                    type="submit"
                                    :disabled="isLoading"
                                    class="inline-flex min-h-11 w-full cursor-pointer items-center justify-center rounded-md border border-[#C39B6B] bg-[#BD9564] px-6 py-2.5 text-sm font-bold text-[#171411] transition-colors duration-200 hover:border-[#E0B986] hover:bg-[#D4AE7D] disabled:cursor-not-allowed disabled:opacity-60 sm:w-auto sm:min-w-48">

                                    <span x-show="!isLoading">
                                        Confirmar doação
                                    </span>

                                    <span x-show="isLoading" x-cloak>
                                        Processando...
                                    </span>

                                </button>

                            </div>

                        </form>

                    </div>

                </div>

            <?php else: ?>

                <div class="rounded-lg border border-[#71583C] bg-[#29241F] p-5 sm:p-6">

                    <p class="text-sm font-bold text-[#E8C294]">
                        Acesse sua conta
                    </p>

                    <p class="mt-2 text-sm leading-6 text-[#B9AFA3]">
                        Para realizar uma doação, você precisa estar conectado à sua conta.
                        Utilize a área de acesso para entrar e continuar.
                    </p>

                </div>

            <?php endif; ?>

        <?php endif; ?>

        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">

            <div class="rounded-lg border border-white/10 bg-[#1C1D21] p-5 transition-colors hover:border-[#786044]">

                <div class="mb-4 h-0.5 w-10 rounded-full bg-[#C49B6B]"></div>

                <h3 class="text-sm font-bold text-[#F0ECE7]">
                    Destino da doação
                </h3>

                <p class="mt-3 text-sm leading-6 text-[#A6A1A3]">
                    Sua contribuição é utilizada exclusivamente para a manutenção do servidor, garantindo estabilidade, proteção DDoS e novos conteúdos mensais.
                </p>

            </div>

            <div class="rounded-lg border border-white/10 bg-[#1C1D21] p-5 transition-colors hover:border-[#786044]">

                <div class="mb-4 h-0.5 w-10 rounded-full bg-[#C49B6B]"></div>

                <h3 class="text-sm font-bold text-[#F0ECE7]">
                    Vantagens VIP
                </h3>

                <p class="mt-3 text-sm leading-6 text-[#A6A1A3]">
                    Ao contribuir, você recebe créditos automaticamente em sua conta, que podem ser trocados por itens cosméticos e pacotes de experiência.
                </p>

            </div>

        </div>

    </div>

</section>
