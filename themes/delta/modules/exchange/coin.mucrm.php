
<section class="overflow-hidden rounded-xl border border-white/10 bg-[#151619] font-sans text-[#EDEAE6]">

    <div class="flex flex-wrap items-center justify-between gap-4 border-b border-white/10 bg-[#1C1D21] px-5 py-4 sm:px-6">

        <div>
            <?= view('_components.web.title', ['title' => 'Troca de Moedas']) ?>

            <p class="mt-2 text-xs leading-5 text-[#969398]">
                Converta suas moedas de forma simples e rápida.
            </p>
        </div>

        <a href="<?= e(to('user.panel')) ?>"
            class="inline-flex min-h-9 items-center justify-center rounded-md border border-white/10 bg-[#25262A] px-4 py-2 text-xs font-semibold text-[#C6C1BE] transition-colors hover:border-[#A68055] hover:text-white">
            Voltar ao painel
        </a>

    </div>

    <div class="space-y-6 p-4 sm:p-6">

        <?= view('_components.web.alert-message') ?>

        <section class="overflow-hidden rounded-lg border border-[#71583C] bg-[#201D1A]">

            <div class="border-b border-[#71583C]/50 px-4 py-3.5 sm:px-5">

                <h2 class="text-sm font-bold text-[#E6C193]">
                    Taxa de conversão
                </h2>

                <p class="mt-1 text-xs leading-5 text-[#ABA096]">
                    Confira a quantidade de moedas necessária para cada troca.
                </p>

            </div>

            <div class="grid grid-cols-1 gap-3 p-4 sm:grid-cols-2 sm:p-5">

                <div class="rounded-lg border border-white/10 bg-[#171719] p-4">

                    <p class="text-xs font-semibold uppercase tracking-wide text-[#A69D99]">
                        Você entrega
                    </p>

                    <p class="mt-3 text-2xl font-bold tabular-nums tracking-tight text-[#F0ECE7]">
                        <?= e($info['quantity_remove']) ?>
                    </p>

                    <p class="mt-1 break-words text-xs font-semibold text-[#B8A99B]">
                        <?= e($config_coin_discount['name']) ?>
                    </p>

                </div>

                <div class="rounded-lg border border-[#71583C] bg-[#29241F] p-4">

                    <p class="text-xs font-semibold uppercase tracking-wide text-[#D2AB7C]">
                        Você recebe
                    </p>

                    <p class="mt-3 text-2xl font-bold tabular-nums tracking-tight text-[#E9C496]">
                        <?= e($info['quantity_receive']) ?>
                    </p>

                    <p class="mt-1 break-words text-xs font-semibold text-[#C8AB88]">
                        <?= e($config_coin_receive['name']) ?>
                    </p>

                </div>

            </div>

            <div class="border-t border-[#71583C]/50 px-4 py-3 sm:px-5">

                <p class="text-xs leading-5 text-[#AFA49A]">
                    A conversão é realizada conforme a taxa definida pelo servidor.
                </p>

            </div>

        </section>

        <section>

            <div class="mb-5">

                <h3 class="text-sm font-bold text-[#F0ECE7]">
                    Realizar troca
                </h3>

                <p class="mt-2 text-xs leading-5 text-[#969398]">
                    Informe a quantidade que deseja trocar.
                </p>

            </div>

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

                <div class="flex flex-col gap-4 border-t border-white/10 pt-5 sm:flex-row sm:items-center sm:justify-between">

                    <p class="max-w-sm text-xs leading-5 text-[#969398]">
                        Confira a quantidade informada antes de confirmar a operação.
                    </p>

                    <div class="w-full sm:w-auto [&_button]:w-full sm:[&_button]:min-w-44">

                        <?= view('_components.web.button-submit', [
                            'title' => 'Confirmar troca'
                        ]) ?>

                    </div>

                </div>

            </form>

        </section>

    </div>

</section>
