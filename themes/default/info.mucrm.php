<div class="bg-zinc-950 text-zinc-400">
    <?= view('components.web.title', ['title' => 'Informações']) ?>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 p-4">
        <div class="space-y-4">
            <?= view('components.web.sub_title', ['title' => 'Servidor']) ?>
            <div class="bg-zinc-900/40 border border-zinc-900 rounded-lg overflow-hidden text-sm">
                <div class="flex justify-between p-3 border-b border-zinc-800 hover:bg-zinc-900/60 transition-colors">
                    <span class="text-zinc-500 font-medium uppercase tracking-tight text-xs">Nome:</span>
                    <span class="text-zinc-200 font-semibold"><?= e(config('app.server.name')) ?></span>
                </div>
                <div class="flex justify-between p-3 border-b border-zinc-800 hover:bg-zinc-900/60">
                    <span class="text-zinc-500 font-medium uppercase tracking-tight text-xs">Versão:</span>
                    <span class="text-zinc-200 font-semibold"><?= e(config('app.server.version')) ?></span>
                </div>
                <div class="flex justify-between p-3 border-b border-zinc-800 hover:bg-zinc-900/60">
                    <span class="text-zinc-500 font-medium uppercase tracking-tight text-xs">Experiência:</span>
                    <span class="text-zinc-200 font-semibold"><?= e(config('app.server.experience')) ?>x</span>
                </div>
                <div class="flex justify-between p-3 border-b border-zinc-800 hover:bg-zinc-900/60">
                    <span class="text-zinc-500 font-medium uppercase tracking-tight text-xs">Bug Bless:</span>
                    <span class="text-zinc-200 font-semibold uppercase"> <?= e(config('app.server.bug_bless')) ?></span>
                </div>
                <div class="flex justify-between p-3">
                    <span class="text-zinc-500 font-medium uppercase tracking-tight text-xs">Pontos Máximos:</span>
                    <span class="text-zinc-200 font-semibold"><?= e(config('app.server.max_points')) ?></span>
                </div>
            </div>
        </div>

        <div class="space-y-4">
            <?= view('components.web.sub_title', ['title' => 'Eventos']) ?>
            <div class="bg-zinc-900/40 border border-zinc-900 rounded-lg overflow-hidden text-sm">
                <div class="flex justify-between p-3 border-b border-zinc-800 hover:bg-zinc-900/60">
                    <span class="text-zinc-100">Blood Castle</span>
                    <span class="text-emerald-500 text-xs font-bold uppercase tracking-widest">Habilitado</span>
                </div>
                <div class="flex justify-between p-3 border-b border-zinc-800 hover:bg-zinc-900/60">
                    <span class="text-zinc-100">Castle Siege</span>
                    <span class="text-emerald-500 text-xs font-bold uppercase tracking-widest">Sábado</span>
                </div>
                <div class="flex justify-between p-3">
                    <span class="text-zinc-100">Chaos Castle</span>
                    <span class="text-emerald-500 text-xs font-bold uppercase tracking-widest">Habilitado</span>
                </div>
            </div>
        </div>

        <div class="col-span-full mt-4">
            <?= view('components.web.sub_title', ['title' => 'Vantagens & Serviços']) ?>
            <div class="overflow-hidden border border-zinc-900 rounded-lg bg-zinc-900/20 mt-4">
                <table class="w-full text-left text-sm">
                    <thead
                        class="bg-zinc-900 text-zinc-500 text-[10px] uppercase tracking-widest border-b border-zinc-800">
                        <tr>
                            <th class="p-4 font-semibold text-zinc-100">Funcionalidade</th>
                            <th class="p-4 text-center">Free</th>
                            <th class="p-4 text-center text-zinc-100">VIP Silver</th>
                            <th class="p-4 text-center text-amber-500">VIP Gold</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-800/50">
                        <tr class="hover:bg-zinc-900/40 transition-colors">
                            <td class="p-4 text-zinc-300">Alterar Nickname</td>
                            <td class="p-4 text-center text-rose-500">
                                <i data-lucide="x" class="w-4 h-4 mx-auto"></i>
                            </td>
                            <td class="p-4 text-center text-emerald-500">
                                <i data-lucide="check" class="w-4 h-4 mx-auto"></i>
                            </td>
                            <td class="p-4 text-center text-emerald-500">
                                <i data-lucide="check" class="w-4 h-4 mx-auto"></i>
                            </td>
                        </tr>
                        <tr class="hover:bg-zinc-900/40 transition-colors">
                            <td class="p-4 text-zinc-300">Resets Acumulativos</td>
                            <td class="p-4 text-center text-emerald-500">
                                <i data-lucide="check" class="w-4 h-4 mx-auto"></i>
                            </td>
                            <td class="p-4 text-center text-emerald-500">
                                <i data-lucide="check" class="w-4 h-4 mx-auto"></i>
                            </td>
                            <td class="p-4 text-center text-emerald-500">
                                <i data-lucide="check" class="w-4 h-4 mx-auto"></i>
                            </td>
                        </tr>
                        <tr class="hover:bg-zinc-900/40 transition-colors">
                            <td class="p-4 text-zinc-300">Master Reset</td>
                            <td class="p-4 text-center text-rose-500">
                                <i data-lucide="x" class="w-4 h-4 mx-auto"></i>
                            </td>
                            <td class="p-4 text-center text-rose-500">
                                <i data-lucide="x" class="w-4 h-4 mx-auto"></i>
                            </td>
                            <td class="p-4 text-center text-emerald-500">
                                <i data-lucide="check" class="w-4 h-4 mx-auto"></i>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>