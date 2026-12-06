
<section class="min-w-0 border border-[#263244] bg-[#121821] p-3 text-[#C9D3E0] sm:p-4">

    <div class="flex flex-wrap items-center justify-between gap-4 border border-[#263244] bg-[#161D28] px-4 py-3">

        <div class="min-w-0 flex-1">

            <h1 class="text-sm font-semibold uppercase tracking-wide text-[#8A97AA]">
                Troca de Moedas
            </h1>

            <p class="mt-2 text-xs leading-5 text-[#8A97AA]">
                Converta suas moedas de forma simples e rápida.
            </p>

        </div>

        <a href="<?= e(to('user.panel')) ?>"
            class="inline-flex min-h-10 shrink-0 items-center justify-center border border-[#263244] bg-[#19212D] px-4 py-2 text-xs font-semibold text-[#C9D3E0] transition-colors hover:border-[#38D3F2] hover:bg-[#1C2533] hover:text-[#E8EEF6]">
            Voltar ao painel
        </a>

    </div>

    <div class="mt-4 space-y-4">

        <?= view('_components.web.alert-message') ?>

        <section class="min-w-0 border border-[#263244] bg-[#121821]">

            <div class="border-b border-[#263244] bg-[#161D28] px-4 py-3">

                <h2 class="text-sm font-semibold uppercase tracking-wide text-[#8A97AA]">
                    Taxa de Conversão
                </h2>

                <p class="mt-2 text-xs leading-5 text-[#7F8C9F]">
                    Confira a quantidade de moedas necessária para cada troca.
                </p>

            </div>

            <div class="grid grid-cols-1 gap-3 p-3 sm:grid-cols-2 sm:p-4">

                <div class="flex min-w-0 flex-col justify-between border border-[#263244] bg-[#19212D] p-4">

                    <div>

                        <h3 class="text-xs font-bold uppercase tracking-wide text-[#8A97AA]">
                            Você entrega
                        </h3>

                        <p class="mt-4 break-all text-2xl font-bold tabular-nums tracking-tight text-[#E8EEF6]">
                            <?= e($info['quantity_remove']) ?>
                        </p>

                    </div>

                    <div class="mt-4 border-t border-[#202B3A] pt-3">

                        <p class="break-words text-xs font-semibold text-[#C9D3E0]">
                            <?= e($config_coin_discount['name']) ?>
                        </p>

                    </div>

                </div>

                <div class="flex min-w-0 flex-col justify-between border border-[#335069] bg-[#0E2A36] p-4">

                    <div>

                        <h3 class="text-xs font-bold uppercase tracking-wide text-[#38D3F2]">
                            Você recebe
                        </h3>

                        <p class="mt-4 break-all text-2xl font-bold tabular-nums tracking-tight text-[#38D3F2]">
                            <?= e($info['quantity_receive']) ?>
                        </p>

                    </div>

                    <div class="mt-4 border-t border-[#335069] pt-3">

                        <p class="break-words text-xs font-semibold text-[#38D3F2]">
                            <?= e($config_coin_receive['name']) ?>
                        </p>

                    </div>

                </div>

            </div>

            <div class="border-t border-[#202B3A] bg-[#0B1017] px-4 py-3">

                <p class="text-xs leading-5 text-[#8A97AA]">
                    A conversão é realizada conforme a taxa definida pelo servidor.
                </p>

            </div>

        </section>

        <section class="min-w-0 border border-[#263244] bg-[#121821]">

            <div class="border-b border-[#263244] bg-[#161D28] px-4 py-3">

                <h2 class="text-sm font-semibold uppercase tracking-wide text-[#8A97AA]">
                    Realizar Troca
                </h2>

                <p class="mt-2 text-xs leading-5 text-[#7F8C9F]">
                    Informe a quantidade que deseja trocar.
                </p>

            </div>

            <div class="p-4 sm:p-5">

                <form action="<?= e(to('plugins.coin.trade')) ?>"
                    method="POST"
                    class="space-y-5">

                    <?= csrf() ?>

                    <div class="max-w-md [&>div]:!mb-0">

                        <?= view('_components.web.input', [
                            'type' => 'text',
                            'label' => 'Digite a quantidade',
                            'model' => 'quantity',
                            'placeholder' => '0'
                        ]) ?>

                    </div>

                    <div class="border-t border-[#202B3A] pt-5">

                        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

                            <p class="min-w-0 max-w-sm text-xs leading-5 text-[#8A97AA]">
                                Confira a quantidade informada antes de confirmar a operação.
                            </p>

                            <div class="w-full shrink-0 sm:w-auto [&_button]:!w-full sm:[&_button]:!min-w-44">

                                <?= view('_components.web.button-submit', [
                                    'title' => 'Confirmar troca'
                                ]) ?>

                            </div>

                        </div>

                    </div>

                </form>

            </div>

        </section>

    </div>

</section>
