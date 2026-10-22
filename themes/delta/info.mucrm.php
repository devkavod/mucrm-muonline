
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
        'color' => 'text-emerald-400',
    ],
    [
        'name' => 'Castle Siege',
        'description' => 'Disputa pelo trono de Loren',
        'schedule' => 'Sábado 16h',
        'color' => 'text-[#D8B083]',
    ],
    [
        'name' => 'Chaos Castle',
        'description' => 'Batalha de sobrevivência solo',
        'schedule' => 'Online',
        'color' => 'text-emerald-400',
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

<div class="overflow-hidden rounded-xl border border-white/10 bg-[#151619] font-sans text-[#EDEAE6]">

    <div class="border-b border-white/10 bg-[#1C1D21] px-5 py-4">

        <?= view('_components.web.title', ['title' => 'Informações Gerais']) ?>

        <p class="mt-2 text-xs leading-5 text-[#969398]">
            Conheça as configurações, eventos e benefícios disponíveis no servidor.
        </p>

    </div>

    <div class="space-y-6 p-4 sm:p-5">

        <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">

            <section class="min-w-0 overflow-hidden rounded-lg border border-white/10 bg-[#1C1D21]">

                <div class="flex items-center justify-between gap-3 border-b border-white/10 bg-[#222327] px-4 py-3.5">

                    <h2 class="text-xs font-bold uppercase tracking-wider text-[#F0ECE7]">
                        Servidor
                    </h2>

                    <span class="text-xs font-semibold text-[#C7A47A]">
                        Informações
                    </span>

                </div>

                <div class="divide-y divide-white/10 px-4">

                    <?php foreach ($serverInfo as $info): ?>

                        <div class="flex min-h-12 items-center justify-between gap-4 py-3">

                            <span class="shrink-0 text-xs font-medium text-[#A39FA3]">
                                <?= e($info['label']) ?>
                            </span>

                            <span class="min-w-0 break-words text-right text-xs font-semibold <?= !empty($info['highlight']) ? 'text-[#DDB786]' : 'text-[#EAE5DE]' ?>">
                                <?= e($info['value']) ?>
                            </span>

                        </div>

                    <?php endforeach; ?>

                </div>

            </section>

            <section class="min-w-0 overflow-hidden rounded-lg border border-white/10 bg-[#1C1D21]">

                <div class="flex items-center justify-between gap-3 border-b border-white/10 bg-[#222327] px-4 py-3.5">

                    <h2 class="text-xs font-bold uppercase tracking-wider text-[#F0ECE7]">
                        Eventos Principais
                    </h2>

                    <span class="text-xs font-semibold text-[#C7A47A]">
                        Eventos
                    </span>

                </div>

                <div class="divide-y divide-white/10 px-4">

                    <?php foreach ($mainEvents as $event): ?>

                        <div class="flex min-h-16 items-center justify-between gap-3 py-3">

                            <div class="min-w-0 flex-1">

                                <h3 class="text-xs font-semibold text-[#EBE6DF]">
                                    <?= e($event['name']) ?>
                                </h3>

                                <p class="mt-1 text-xs leading-5 text-[#959095]">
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

        <section class="min-w-0 overflow-hidden rounded-lg border border-white/10 bg-[#1C1D21]">

            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-white/10 bg-[#222327] px-4 py-3.5">

                <div>

                    <h2 class="text-xs font-bold uppercase tracking-wider text-[#F0ECE7]">
                        Comparativo VIP
                    </h2>

                    <p class="mt-1 text-xs text-[#929096]">
                        Compare os benefícios disponíveis em cada plano.
                    </p>

                </div>

                <a href="<?= e(to('donation')) ?>"
                    class="rounded-md border border-[#8B6B46] bg-[#30281F] px-3 py-2 text-xs font-bold text-[#DDB786] transition-colors hover:border-[#C49B6B] hover:bg-[#3A2F23] hover:text-white">

                    Doações VIP

                </a>

            </div>

            <div class="overflow-x-auto">

                <table class="w-full min-w-[440px] border-collapse text-left">

                    <thead class="border-b border-white/10 bg-[#191A1E]">

                        <tr>

                            <th class="px-4 py-3 text-xs font-bold uppercase tracking-wide text-[#A7A2A4]">
                                Benefício
                            </th>

                            <th class="w-20 px-3 py-3 text-center text-xs font-bold uppercase tracking-wide text-[#AAA6A9] sm:w-28">
                                Free
                            </th>

                            <th class="w-20 px-3 py-3 text-center text-xs font-bold uppercase tracking-wide text-[#C6C9CE] sm:w-28">
                                Silver
                            </th>

                            <th class="w-20 border-l border-[#54432E] bg-[#2A251F] px-3 py-3 text-center text-xs font-bold uppercase tracking-wide text-[#E5BB83] sm:w-28">
                                Gold
                            </th>

                        </tr>

                    </thead>

                    <tbody class="divide-y divide-white/10">

                        <?php foreach ($vipFeatures as $feature): ?>

                            <tr class="transition-colors hover:bg-white/[0.03]">

                                <td class="px-4 py-3.5 text-xs font-medium text-[#DDD8D3]">
                                    <?= e($feature['name']) ?>
                                </td>

                                <?php foreach (['free', 'silver', 'gold'] as $plan): ?>

                                    <td class="px-3 py-3.5 text-center <?= $plan === 'gold' ? 'border-l border-[#54432E] bg-[#29241F]' : '' ?>">

                                        <span class="text-xs font-bold <?= $feature[$plan] ? 'text-emerald-400' : 'text-[#8F7777]' ?>">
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

        <section class="min-w-0 overflow-hidden rounded-lg border border-white/10 bg-[#1C1D21]">

            <div class="border-b border-white/10 bg-[#222327] px-4 py-3.5">

                <h2 class="text-xs font-bold uppercase tracking-wider text-[#F0ECE7]">
                    Comandos Principais
                </h2>

                <p class="mt-1 text-xs text-[#929096]">
                    Comandos disponíveis para utilização dentro do jogo.
                </p>

            </div>

            <div class="divide-y divide-white/10">

                <?php foreach ($commands as $command): ?>

                    <div class="flex flex-col gap-3 px-4 py-3.5 sm:flex-row sm:items-center sm:gap-5">

                        <div class="shrink-0 sm:w-28">

                            <span class="inline-flex rounded-md border border-[#655039] bg-[#30281F] px-3 py-2 font-mono text-xs font-bold text-[#E6BD8B]">
                                <?= e($command['command']) ?>
                            </span>

                        </div>

                        <p class="min-w-0 text-xs leading-5 text-[#B2ADB0]">
                            <?= e($command['description']) ?>
                        </p>

                    </div>

                <?php endforeach; ?>

            </div>

        </section>

    </div>

</div>
