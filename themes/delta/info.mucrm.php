
<?php
$serverInfo = [
    ['label' => 'Nome', 'value' => config('app.server.name')],
    ['label' => 'Versão', 'value' => config('app.server.version')],
    ['label' => 'Experiência', 'value' => config('app.server.experience') . 'x', 'highlight' => true],
    ['label' => 'Bug Bless', 'value' => config('app.server.bug_bless')],
    ['label' => 'Pontos Máximos', 'value' => number_format((float) config('app.server.max_points'), 0, ',', '.')],
];

$mainEvents = [
    [
        'name' => 'Blood Castle',
        'description' => 'Invasão diária a cada 2 horas',
        'schedule' => 'Online',
        'color' => 'text-[#40B759]',
    ],
    [
        'name' => 'Castle Siege',
        'description' => 'Disputa pelo trono de Loren',
        'schedule' => 'Sábado 16h',
        'color' => 'text-[#BAD8ED]',
    ],
    [
        'name' => 'Chaos Castle',
        'description' => 'Batalha de sobrevivência solo',
        'schedule' => 'Online',
        'color' => 'text-[#40B759]',
    ],
];

$vipFeatures = [
    [
        'name' => 'Alterar Nickname',
        'free' => false,
        'silver' => true,
        'gold' => true,
    ],
    [
        'name' => 'Resets Acumulativos',
        'free' => true,
        'silver' => true,
        'gold' => true,
    ],
    [
        'name' => 'Master Reset',
        'free' => false,
        'silver' => false,
        'gold' => true,
    ],
];

$commands = [
    [
        'command' => '/online',
        'description' => 'Verifica se o servidor está online',
    ],
];
?>

<div class="min-w-0 border border-[#3C3C39] bg-[#252424] p-4 text-[#C5C6BE]">

    <div>

        <?= view('_components.web.title', ['title' => 'Informações Gerais']) ?>

        <p class="mt-3 text-xs leading-5 text-[#9D9D9D]">
            Conheça as configurações, eventos e benefícios disponíveis no servidor.
        </p>

    </div>

    <div class="mt-5 space-y-5">

        <div class="grid grid-cols-1 gap-4 xl:grid-cols-2">

            <section class="min-w-0 border border-[#3C3C39] bg-[#171717]">

                <div class="flex items-center justify-between gap-3 border-b border-[#3C3C39] bg-[#101010] px-4 py-3">

                    <h2 class="text-sm font-semibold uppercase tracking-wide text-[#9D9D9D]">
                        Servidor
                    </h2>

                    <span class="text-xs font-semibold text-[#0D96F1]">
                        Informações
                    </span>

                </div>

                <div class="space-y-1 p-3">

                    <?php foreach ($serverInfo as $info): ?>

                        <div class="flex min-h-10 items-center justify-between gap-3 bg-[#201F1F] px-3 py-2">

                            <span class="min-w-0 text-xs text-[#C5C6BE]">
                                <?= e($info['label']) ?>
                            </span>

                            <span class="min-w-0 break-words text-right text-xs font-semibold <?= !empty($info['highlight']) ? 'text-[#BAD8ED]' : 'text-white' ?>">
                                <?= e($info['value']) ?>
                            </span>

                        </div>

                    <?php endforeach; ?>

                </div>

            </section>

            <section class="min-w-0 border border-[#3C3C39] bg-[#171717]">

                <div class="flex items-center justify-between gap-3 border-b border-[#3C3C39] bg-[#101010] px-4 py-3">

                    <h2 class="text-sm font-semibold uppercase tracking-wide text-[#9D9D9D]">
                        Eventos Principais
                    </h2>

                    <span class="text-xs font-semibold text-[#0D96F1]">
                        Eventos
                    </span>

                </div>

                <div class="space-y-1 p-3">

                    <?php foreach ($mainEvents as $event): ?>

                        <div class="flex min-h-14 items-center justify-between gap-3 bg-[#201F1F] px-3 py-2">

                            <div class="min-w-0 flex-1">

                                <h3 class="text-xs font-semibold text-white">
                                    <?= e($event['name']) ?>
                                </h3>

                                <p class="mt-1 text-xs leading-5 text-[#898989]">
                                    <?= e($event['description']) ?>
                                </p>

                            </div>

                            <span class="shrink-0 text-right text-xs font-bold <?= $event['color'] ?>">
                                <?= e($event['schedule']) ?>
                            </span>

                        </div>

                    <?php endforeach; ?>

                </div>

            </section>

        </div>

        <section class="min-w-0 border border-[#3C3C39] bg-[#171717]">

            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#3C3C39] bg-[#101010] px-4 py-3">

                <div>

                    <h2 class="text-sm font-semibold uppercase tracking-wide text-[#9D9D9D]">
                        Comparativo VIP
                    </h2>

                    <p class="mt-1 text-xs leading-5 text-[#858585]">
                        Compare os benefícios disponíveis em cada plano.
                    </p>

                </div>

                <a href="<?= e(to('donation')) ?>"
                    class="inline-flex min-h-9 items-center justify-center bg-[#044573] px-4 py-2 text-xs font-bold uppercase text-white transition-colors duration-200 hover:bg-[#1167A4]">

                    Doações VIP

                </a>

            </div>

            <div class="min-w-0 overflow-x-auto p-3">

                <table class="w-full min-w-[440px] border-collapse text-left">

                    <thead class="bg-[#101010]">

                        <tr>

                            <th class="border border-[#353535] px-3 py-3 text-xs font-semibold uppercase tracking-wide text-[#9D9D9D]">
                                Benefício
                            </th>

                            <th class="w-20 border border-[#353535] px-3 py-3 text-center text-xs font-semibold uppercase text-[#9D9D9D] sm:w-24">
                                Free
                            </th>

                            <th class="w-20 border border-[#353535] px-3 py-3 text-center text-xs font-semibold uppercase text-[#C5C6BE] sm:w-24">
                                Silver
                            </th>

                            <th class="w-20 border border-[#244B65] bg-[#092F4A] px-3 py-3 text-center text-xs font-semibold uppercase text-[#BAD8ED] sm:w-24">
                                Gold
                            </th>

                        </tr>

                    </thead>

                    <tbody>

                        <?php foreach ($vipFeatures as $feature): ?>

                            <tr class="transition-colors hover:bg-[#252424]">

                                <td class="border border-[#303030] bg-[#201F1F] px-3 py-3 text-xs font-medium text-[#D5D5D5]">
                                    <?= e($feature['name']) ?>
                                </td>

                                <?php foreach (['free', 'silver', 'gold'] as $plan): ?>

                                    <td class="border px-3 py-3 text-center <?= $plan === 'gold' ? 'border-[#244B65] bg-[#132634]' : 'border-[#303030] bg-[#201F1F]' ?>">

                                        <span class="text-xs font-bold <?= $feature[$plan] ? 'text-[#40B759]' : 'text-[#CE583A]' ?>">
                                            <?= $feature[$plan] ? 'Sim' : 'Não' ?>
                                        </span>

                                    </td>

                                <?php endforeach; ?>

                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        </section>

        <section class="min-w-0 border border-[#3C3C39] bg-[#171717]">

            <div class="border-b border-[#3C3C39] bg-[#101010] px-4 py-3">

                <h2 class="text-sm font-semibold uppercase tracking-wide text-[#9D9D9D]">
                    Comandos Principais
                </h2>

                <p class="mt-1 text-xs leading-5 text-[#858585]">
                    Comandos disponíveis para utilização dentro do jogo.
                </p>

            </div>

            <div class="space-y-1 p-3">

                <?php foreach ($commands as $command): ?>

                    <div class="flex flex-col gap-3 bg-[#201F1F] p-3 sm:flex-row sm:items-center sm:gap-4">

                        <div class="shrink-0 sm:w-28">

                            <span class="inline-flex min-h-9 items-center justify-center border border-[#244B65] bg-[#092F4A] px-3 py-2 font-mono text-xs font-semibold text-[#BAD8ED]">
                                <?= e($command['command']) ?>
                            </span>

                        </div>

                        <p class="min-w-0 text-xs leading-5 text-[#C5C6BE]">
                            <?= e($command['description']) ?>
                        </p>

                    </div>

                <?php endforeach; ?>

            </div>

        </section>

    </div>

</div>
