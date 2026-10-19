<div  class="rounded-md border border-zinc-900 bg-zinc-950 font-sans select-none overflow-hidden">
    <div class="p-2 border-b border-blue-950/80 bg-gradient-to-r from-blue-900/30 via-blue-900/20 to-transparent flex items-center justify-between">
        
    <?= view('_components.web.title', ['title' => 'Jogadores Online']) ?>
    </div>
    <div class="p-2 border-b border-blue-950/80 text-slate-200 flex items-center justify-between">

        <div class="p-2">
            <table class="w-full overflow-x-auto">
                <thead>
                    <tr class="text-xs text-left">
                        <th class="p-2">Personagem</th>
                        <th class="p-2">Classe</th>
                        <th class="p-2">Level</th>
                        <th class="p-2">Mapa/Localização</th>
                        <th class="p-2">Guild</th>
                        <th class="p-2">Tipo de Conta</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($players_online ?? []) > 0):
                        foreach ($players_online as $player): ?>
                            <tr class="text-xs bg-zinc-900 border-b-2 border-zinc-800">
                                <td class="p-2">
                                    <a href="<?= e(to('profile.show', ['type' => 'char', 'name' => $player->name])) ?>"
                                        class="text-blue-400 hover:text-blue-600 flex items-center gap-2">
                                        <?= e($player->name) ?> <span class="text-zinc-600">-
                                            <?= e($player->servername) ?></span>
                                    </a>
                                </td>
                                <td class="p-2"><?= e(config("character.classes.{$player->class}.name")) ?></td>
                                <td class="p-2"><?= e($player->level) ?></td>
                                <td class="p-2"><?= e(config("map.{$player->mapnumber}.name")) ?> | <?= e($player->mapx) ?> x
                                    <?= e($player->mapy) ?>
                                </td>
                                <td class="p-2">
                                    <?php if ($player->guild && $player->mark): ?>
                                        <a href="<?= e(to('profile.show', ['type' => 'guild', 'name' => $player->guild])) ?>"
                                            class="text-blue-400 hover:text-blue-600 flex items-center gap-2">
                                            <?= mark($player->mark, 16) ?>             <?= e($player->guild) ?>
                                        </a>
                                    <?php else: ?>
                                        -
                                    <?php endif; ?>
                                </td>
                                <td class="p-2">
                                    <?php if ($player->vip == 0): ?>
                                        <span class="text-red-500"><?= e(config("app.vip.types.{$player->vip}")) ?></span>
                                    <?php else: ?>
                                        <span class="text-green-500"><?= e(config("app.vip.types.{$player->vip}")) ?></span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach;
                    else: ?>
                        <tr>
                            <td colspan="6" class="text-center">Nenhum jogador online</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>