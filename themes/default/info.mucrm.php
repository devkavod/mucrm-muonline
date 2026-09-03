<div class="rounded-md border border-zinc-900 bg-zinc-950 font-sans select-none overflow-hidden">
    <div class="p-2 border-b border-blue-950/80 bg-gradient-to-r from-blue-900/30 via-blue-900/20 to-transparent flex items-center justify-between">
        <?= view('_components.web.title', ['title' => 'Informações Gerais']) ?>
    </div>

    <div class="p-3 space-y-3">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-3">
            <div class="space-y-1.5">
                <?= view('_components.web.sub_title', ['title' => 'Servidor']) ?>
                <div class="rounded-md border border-zinc-900 bg-zinc-900/90 p-2 space-y-1.5">
                    <div class="flex px-2 py-1.5 rounded bg-zinc-950 border border-zinc-800 justify-between items-center text-xs">
                        <span class="text-zinc-400">Nome:</span>
                        <span class="text-white font-medium"><?= e(config('app.server.name')) ?></span>
                    </div>
                    <div class="flex px-2 py-1.5 rounded bg-zinc-950 border border-zinc-800 justify-between items-center text-xs">
                        <span class="text-zinc-400">Versão:</span>
                        <span class="text-white font-medium"><?= e(config('app.server.version')) ?></span>
                    </div>
                    <div class="flex px-2 py-1.5 rounded bg-zinc-950 border border-zinc-800 justify-between items-center text-xs">
                        <span class="text-zinc-400">Experiência:</span>
                        <span class="text-blue-400 font-semibold"><?= e(config('app.server.experience')) ?>x</span>
                    </div>
                    <div class="flex px-2 py-1.5 rounded bg-zinc-950 border border-zinc-800 justify-between items-center text-xs">
                        <span class="text-zinc-400">Bug Bless:</span>
                        <span class="text-white font-medium"><?= e(config('app.server.bug_bless')) ?></span>
                    </div>
                    <div class="flex px-2 py-1.5 rounded bg-zinc-950 border border-zinc-800 justify-between items-center text-xs">
                        <span class="text-zinc-400">Pontos Máximos:</span>
                        <span class="text-white font-medium"><?= e(number_format((float) config('app.server.max_points'), 0, ',', '.')) ?></span>
                    </div>
                </div>
            </div>

            <div class="space-y-1.5">
                <?= view('_components.web.sub_title', ['title' => 'Eventos Principais']) ?>
                <div class="rounded-md border border-zinc-900 bg-zinc-900/90 p-2 space-y-1.5">
                    <div class="flex px-2 py-1.5 rounded bg-zinc-950 border border-zinc-800 justify-between items-center text-xs">
                        <div class="truncate mr-2">
                            <span class="text-white font-medium block">Blood Castle</span>
                            <span class="text-zinc-500 text-xs">Invasão diária a cada 2 horas</span>
                        </div>
                        <span class="text-xs font-semibold text-emerald-400 uppercase tracking-wider shrink-0">Online</span>
                    </div>
                    <div class="flex px-2 py-1.5 rounded bg-zinc-950 border border-zinc-800 justify-between items-center text-xs">
                        <div class="truncate mr-2">
                            <span class="text-white font-medium block">Castle Siege</span>
                            <span class="text-zinc-500 text-xs">Disputa pelo trono de Loren</span>
                        </div>
                        <span class="text-xs font-semibold text-blue-400 uppercase tracking-wider shrink-0">Sábado 16h</span>
                    </div>
                    <div class="flex px-2 py-1.5 rounded bg-zinc-950 border border-zinc-800 justify-between items-center text-xs">
                        <div class="truncate mr-2">
                            <span class="text-white font-medium block">Chaos Castle</span>
                            <span class="text-zinc-500 text-xs">Batalha de sobrevivência solo</span>
                        </div>
                        <span class="text-xs font-semibold text-emerald-400 uppercase tracking-wider shrink-0">Online</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="space-y-1.5 pt-1">
            <?= view('_components.web.sub_title', ['title' => 'Tabela Comparativa VIP']) ?>
            <div class="rounded-md border border-zinc-900 bg-zinc-900/90 overflow-hidden">
                <table class="w-full text-left">
                    <thead class="bg-zinc-950 border-b border-zinc-900">
                        <tr>
                            <th class="px-3 py-2 text-xs font-semibold text-zinc-400 uppercase tracking-wider">Recurso</th>
                            <th class="px-3 py-2 text-xs font-semibold text-center text-zinc-400 uppercase tracking-wider w-24">Free</th>
                            <th class="px-3 py-2 text-xs font-semibold text-center text-zinc-300 uppercase tracking-wider w-24 border-x border-zinc-900">Silver</th>
                            <th class="px-3 py-2 text-xs font-semibold text-center text-blue-400 uppercase tracking-wider w-24">Gold</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-900 text-xs">
                        <tr class="hover:bg-zinc-900/50 transition-colors">
                            <td class="px-3 py-2 text-zinc-300 font-medium">Alterar Nickname</td>
                            <td class="px-3 py-2 text-center text-red-500 font-semibold text-xs">Não</td>
                            <td class="px-3 py-2 text-center text-emerald-400 font-semibold text-xs border-x border-zinc-900">Sim</td>
                            <td class="px-3 py-2 text-center text-emerald-400 font-semibold text-xs">Sim</td>
                        </tr>
                        <tr class="hover:bg-zinc-900/50 transition-colors">
                            <td class="px-3 py-2 text-zinc-300 font-medium">Resets Acumulativos</td>
                            <td class="px-3 py-2 text-center text-emerald-400 font-semibold text-xs">Sim</td>
                            <td class="px-3 py-2 text-center text-emerald-400 font-semibold text-xs border-x border-zinc-900">Sim</td>
                            <td class="px-3 py-2 text-center text-emerald-400 font-semibold text-xs">Sim</td>
                        </tr>
                        <tr class="hover:bg-zinc-900/50 transition-colors">
                            <td class="px-3 py-2 text-zinc-300 font-medium">Master Reset</td>
                            <td class="px-3 py-2 text-center text-red-500 font-semibold text-xs">Não</td>
                            <td class="px-3 py-2 text-center text-red-500 font-semibold text-xs border-x border-zinc-900">Não</td>
                            <td class="px-3 py-2 text-center text-emerald-400 font-semibold text-xs">Sim</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="space-y-1.5 pt-1">
            <?= view('_components.web.sub_title', ['title' => 'Comandos Principais']) ?>
            <div class="rounded-md border border-zinc-900 bg-zinc-900/90 overflow-hidden">
                <table class="w-full text-left">
                    <thead class="bg-zinc-950 border-b border-zinc-900">
                        <tr>
                            <th class="px-3 py-2 text-xs font-semibold text-zinc-400 uppercase tracking-wider">Comando</th>
                            <th class="px-3 py-2 text-xs font-semibold text-zinc-400 uppercase tracking-wider">Descrição</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-900 text-xs">
                        <tr class="hover:bg-zinc-900/50 transition-colors">
                            <td class="px-3 py-2 text-zinc-300 font-medium">/online</td>
                            <td class="px-3 py-2 text-zinc-500 font-semibold text-xs">Verifica se o servidor está online</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>