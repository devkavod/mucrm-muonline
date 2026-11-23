<?= view('panels.admin._components.title', ['title' => 'Jogadores Online']) ?>

<section class="admin-list mt-5">

    <?php if (count($players_online ?? []) > 0): ?>

        <div class="admin-list-head hidden grid-cols-[1.2fr_1.2fr_0.9fr_0.5fr_1.2fr_0.8fr_0.8fr] gap-3 px-3 py-2 lg:grid">
            <div>Personagem</div>
            <div>IP / HWID</div>
            <div>Classe</div>
            <div>Level</div>
            <div>Mapa</div>
            <div>Guild</div>
            <div>Conta</div>
        </div>

        <?php foreach ($players_online as $player): ?>
            <div class="admin-list-row lg:grid lg:grid-cols-[1.2fr_1.2fr_0.9fr_0.5fr_1.2fr_0.8fr_0.8fr] lg:items-center lg:gap-3 lg:px-3 lg:py-2.5">
                <div class="admin-list-span min-w-0 lg:col-span-1">
                    <span class="admin-list-label">Personagem</span>
                    <a href="<?= e(to('profile.show', ['type' => 'char', 'name' => $player->name])) ?>"
                        class="truncate font-medium text-[#FAFAFA] hover:text-white">
                        <?= e($player->name) ?>
                        <span class="text-[#737373]">· <?= e($player->servername) ?></span>
                    </a>
                </div>

                <div class="min-w-0">
                    <span class="admin-list-label">IP / HWID</span>
                    <p class="truncate text-[#A1A1A1]"><?= e($player->ip) ?> · <?= e($player->hwid) ?></p>
                </div>

                <div class="min-w-0">
                    <span class="admin-list-label">Classe</span>
                    <p class="truncate text-[#A1A1A1]"><?= e(config("character.classes.{$player->class}.name")) ?></p>
                </div>

                <div>
                    <span class="admin-list-label">Level</span>
                    <p class="text-[#A1A1A1]"><?= e($player->level) ?></p>
                </div>

                <div class="min-w-0">
                    <span class="admin-list-label">Mapa</span>
                    <p class="truncate text-[#A1A1A1]">
                        <?= e(config("map.{$player->mapnumber}.name")) ?>
                        <span class="text-[#737373]"><?= e($player->mapx) ?>x<?= e($player->mapy) ?></span>
                    </p>
                </div>

                <div class="min-w-0">
                    <span class="admin-list-label">Guild</span>
                    <?php if ($player->guild && $player->mark): ?>
                        <a href="<?= e(to('profile.show', ['type' => 'guild', 'name' => $player->guild])) ?>"
                            class="inline-flex items-center gap-1.5 text-[#A1A1A1] hover:text-[#FAFAFA]">
                            <?= mark($player->mark, 16) ?>
                            <span class="truncate"><?= e($player->guild) ?></span>
                        </a>
                    <?php else: ?>
                        <p class="text-[#737373]">—</p>
                    <?php endif; ?>
                </div>

                <div>
                    <span class="admin-list-label">Conta</span>
                    <?php if ($player->vip == 0): ?>
                        <span class="text-xs text-red-400"><?= e(config("app.vip.types.{$player->vip}")) ?></span>
                    <?php else: ?>
                        <span class="text-xs text-emerald-400"><?= e(config("app.vip.types.{$player->vip}")) ?></span>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>

    <?php else: ?>

        <p class="rounded-lg border border-[#222222] px-3 py-10 text-center text-sm text-[#737373]">Nenhum jogador online</p>

    <?php endif; ?>

</section>
