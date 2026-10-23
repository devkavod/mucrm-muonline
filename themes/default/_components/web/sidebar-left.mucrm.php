<aside class="w-[260px] flex flex-col gap-2 font-sans select-none">
    <div class=" rounded border border-zinc-900 bg-zinc-950 overflow-hidden">
        <div class="p-2 border-b border-blue-950/80 bg-gradient-to-r from-blue-900/30 via-blue-900/20 to-transparent flex items-center justify-between">
            <h3 class="text-white font-semibold text-xs uppercase tracking-wider">Servidor</h3>
        </div>

        <div class="p-2 space-y-1.5">
            <div class="flex p-2 rounded bg-zinc-900/60 justify-between items-center text-xs transition-colors">
                <span class="text-zinc-400">Nome:</span>
                <span class="text-white font-medium"><?= e(config('app.server.name')) ?></span>
            </div>
            <div class="flex p-2 rounded bg-zinc-900/60 justify-between items-center text-xs transition-colors">
                <span class="text-zinc-400">Versão:</span>
                <span class="text-white font-medium"><?= e(config('app.server.version')) ?></span>
            </div>
            <div class="flex p-2 rounded bg-zinc-900/60 justify-between items-center text-xs transition-colors">
                <span class="text-zinc-400">Experiência:</span>
                <span class="text-white font-medium"><?= e(config('app.server.experience')) ?></span>
            </div>
            <div class="flex p-2 rounded bg-zinc-900/60 justify-between items-center text-xs transition-colors">
                <span class="text-zinc-400">Drop:</span>
                <span class="text-white font-medium"><?= e(config('app.server.bug_bless')) ?></span>
            </div>
            <div class="flex p-2 rounded bg-zinc-900/60 justify-between items-center text-xs transition-colors">
                <span class="text-zinc-400">Máx. Level:</span>
                <span class="text-white font-medium"><?= e(config('app.server.max_level')) ?></span>
            </div>
            <div class="flex p-2 rounded bg-zinc-900/60 justify-between items-center text-xs transition-colors">
                <span class="text-zinc-400">Máx. Pontos:</span>
                <span class="text-white font-medium"><?= e(number_format((float) config('app.server.max_points'), 0, ',', '.')) ?></span>
            </div>
            <div class="flex p-2 rounded bg-zinc-900/60 justify-between items-center text-xs transition-colors">
                <span class="text-zinc-400">Tipo de Reset:</span>
                <span class="text-white font-medium"><?= e(config('app.server.type_reset')) ?></span>
            </div>

            <div class="pt-4 px-1 space-y-1.5">
                <span class="text-xs font-semibold text-zinc-400 uppercase tracking-wider block px-1">Status Online</span>

                <?php foreach (get_accounts_online() as $server => $total): ?>
                    <div class="space-y-1 px-1">
                        <div class="flex justify-between items-center text-xs">
                            <span class="text-zinc-300"><?= e($server) ?></span>
                            <span class="text-white font-semibold"><?= e($total) ?></span>
                        </div>
                        <div class="w-full bg-zinc-900 h-1.5 rounded-full overflow-hidden">
                            <div class="bg-blue-600 h-full rounded-full transition-all duration-500"
                                style="width: min(100%, calc((<?= e($total) ?> / 100) * 100%))"></div>
                        </div>
                    </div>
                <?php endforeach; ?>
                <div class="flex justify-end">
                    <a href="<?= e(to("players.online")) ?>" class="text-blue-400 text-xs">Ver todos</a>
                </div>
            </div>
        </div>
    </div>

    <div class=" rounded border border-zinc-900 bg-zinc-950 overflow-hidden">
        <div class="p-2 border-b border-blue-950/80 bg-gradient-to-r from-blue-900/30 via-blue-900/20 to-transparent flex items-center justify-between">
            <h3 class="text-white font-semibold text-xs uppercase tracking-wider">Equipe</h3>
        </div>

        <div class="p-2">
            <?php
            $staffs = get_staffs();
            if (!empty($staffs)):
            ?>
                <div class="space-y-1.5">
                    <?php foreach ($staffs as $staff): ?>
                        <div class="flex p-2 rounded bg-zinc-900/60 justify-between items-center text-xs transition-colors">
                            <span class="text-zinc-300 font-medium"><?= e($staff['name']) ?>:</span>
                            <span class="font-medium text-xs <?= strtolower($staff['status']) === 'offline' ? 'text-red-500' : 'text-emerald-400' ?>">
                                <?= e(ucfirst($staff['status'])) ?>
                            </span>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="bg-zinc-900/50 border border-zinc-850  rounded p-2 text-center">
                    <p class="text-zinc-400 text-xs font-medium">Nenhum membro ativo</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</aside>