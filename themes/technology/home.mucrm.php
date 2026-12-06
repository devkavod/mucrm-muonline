<?php
    $posts = plug('post::web@index');
    $hasPosts = $posts && $posts->is_not_empty();

    // Grupos do hall da fama + rankings de eventos. O estilo "box" devolve
    // ['rankings' => [...]]; "table"/"compact" devolvem [['title', 'rankings'], ...].
    $rankGroups = [];
    $addGroups = static function ($data, string $fallbackTitle) use (&$rankGroups): void {
        $data = (array) $data;

        if (isset($data['rankings'])) {
            $rankGroups[] = ['title' => $fallbackTitle, 'rankings' => (array) $data['rankings']];
            return;
        }

        foreach ($data as $group) {
            if (is_array($group) && isset($group['rankings'])) {
                $rankGroups[] = $group;
            }
        }
    };

    if (config('rankings.home_stats.enable')) {
        $addGroups(plug('hall_fame::home@rankings'), 'Os Melhores');
    }

    if (config('rankings.home_stats_events.enable')) {
        $addGroups(plug('hall_fame::home@rankings_events'), 'Eventos');
    }

    $castle = config('app.castle_siege.active') ? plug('castle_siege::home@index') : null;

    // Top Class: o handler entrega as classes por chave, na ordem dos ícones 0..4.
    $classOrder = ['sm', 'bk', 'fe', 'mg', 'dl'];
    $classBase  = ['sm' => 0, 'bk' => 16, 'fe' => 32, 'mg' => 48, 'dl' => 64];
?>
<?= module('slider.modal') ?>

<!-- Atalhos: cadastro, download e VIP -->
<ul id="shortcuts">
    <li id="s-register" style="background-image: url('<?= e(theme_src('images/design/register.png')) ?>');"><a href="<?= e(to(logged() ? 'user.panel' : 'register')) ?>" aria-label="Cadastre-se"></a></li>
    <li id="s-download" style="background-image: url('<?= e(theme_src('images/design/download.png')) ?>');"><a href="<?= e(to('download')) ?>" aria-label="Download"></a></li>
    <li id="s-vip" style="background-image: url('<?= e(theme_src('images/design/vip.png')) ?>');"><a href="<?= e(to('donation')) ?>" aria-label="Tornar-se VIP"></a></li>
</ul>

<!-- Slider -->
<div class="box">
    <div id="slide">
        <?= module('slider.home') ?>
    </div>
</div>

<!-- Notícias do Servidor -->
<div class="box">
    <div class="header">Notícias do Servidor</div>
    <blockquote>
        <?php if ($hasPosts): ?>
            <ul>
                <?php $shown = 0; ?>
                <?php foreach ($posts as $post): ?>
                    <?php if ($shown++ >= 5) break; ?>
                    <li>
                        <a href="<?= e(to('posts.show', ['post' => $post->slug])) ?>">
                            &raquo; <span class="tc-news-date"><?= e($post->created_at->format('d/m/Y')) ?></span>
                            - <b>[<?= e($post->category->name) ?>]</b> <?= e($post->title) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
            <p class="tc-news-all"><a href="<?= e(to('posts.all')) ?>">Ver todas as notícias &raquo;</a></p>
        <?php else: ?>
            <div class="info-box">Não há Notícias cadastradas no Momento.</div>
        <?php endif; ?>
    </blockquote>
</div>

<?php if (config('app.castle_siege.active')): ?>
    <!-- Castle Siege -->
    <div class="box">
        <div id="castle-siege" style="background-image: url('<?= e(theme_src('images/design/castle-siege.jpg')) ?>');">
            <?php if ($castle): ?>
                <p>Dona do castelo: <a href="<?= e(to('profile.show', ['type' => 'guild', 'name' => $castle->OWNER_GUILD])) ?>"><?= e($castle->OWNER_GUILD) ?></a></p>
            <?php else: ?>
                <p>Dona do castelo: <span class="green">Nenhuma</span></p>
            <?php endif; ?>
            <p>Próximo confronto: <span class="green"><?= e(config('app.castle_siege.next_battle')) ?></span></p>
        </div>
    </div>
<?php endif; ?>

<?php if (count($rankGroups) > 0): ?>
    <!-- Top's do Servidor (abas) -->
    <div class="box" x-data="{ aba: 0 }">
        <div class="header">Top's do Servidor</div>
        <div id="outer-div">
            <div class="jAbaHeader">
                <?php foreach ($rankGroups as $i => $group): ?>
                    <span @click="aba = <?= $i ?>" :class="{ 'jTabHeaderInline': aba === <?= $i ?>, 'jTabHeaderHidden': aba !== <?= $i ?> }"><?= e($group['title'] ?? 'Ranking') ?></span>
                <?php endforeach; ?>
            </div>
            <div class="jAbaBody">
                <?php foreach ($rankGroups as $i => $group): ?>
                    <div x-show="aba === <?= $i ?>" <?= $i > 0 ? 'x-cloak' : '' ?> class="tc-tops">
                        <?php foreach (array_slice((array) ($group['rankings'] ?? []), 0, 5) as $position => $rank): ?>
                            <?php
                            $isChar = ($rank['type'] ?? 'char') === 'char';
                            $name   = $isChar ? ($rank['name'] ?? '') : ($rank['guild'] ?? '');
                            ?>
                            <ul class="tops">
                                <li class="box-top">
                                    <a href="<?= e(to('profile.show', ['type' => $isChar ? 'char' : 'guild', 'name' => $name])) ?>">
                                        <span><?= e((string) ($position + 1)) ?>º - <?= e($name) ?></span>
                                        <?php if ($isChar && !empty($rank['avatar'])): ?>
                                            <img src="<?= e($rank['avatar']) ?>" width="110" height="103" alt="<?= e($name) ?>" />
                                        <?php elseif (!$isChar && !empty($rank['gmark'])): ?>
                                            <span class="tc-mark"><?= mark($rank['gmark'], 96) ?></span>
                                        <?php else: ?>
                                            <span class="tc-mark"></span>
                                        <?php endif; ?>
                                        <span>( <?= e((string) ($rank['score'] ?? 0)) ?> <?= e((string) ($rank['tag'] ?? '')) ?> )</span>
                                    </a>
                                </li>
                            </ul>
                        <?php endforeach; ?>
                        <?php if (count((array) ($group['rankings'] ?? [])) === 0): ?>
                            <p class="tc-empty">Sem registros ainda.</p>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
<?php endif; ?>

<?php if (config('app.top_class.active')): ?>
    <!-- Top Classes -->
    <div class="box">
        <div class="header">Top Classes</div>
        <div class="tc-tops tc-tops--classes">
            <?php foreach ($classOrder as $i => $classKey): ?>
                <?php $class = $top_class[$classKey] ?? null; ?>
                <ul class="tops">
                    <li class="box-top">
                        <a href="<?= e($class ? to('profile.show', ['type' => 'char', 'name' => $class->Name]) : to('rankings')) ?>">
                            <span><?= e((string) config('character.classes.' . ($class ? $class->Class : $classBase[$classKey]) . '.name', strtoupper($classKey))) ?></span>
                            <img src="<?= e(src('images/top_class/' . $i . '-icon.png')) ?>" width="110" height="103" alt="" />
                            <span><?= $class ? e($class->Name) . ' (' . e(number_format((float) ($class->resets ?? 0), 0, ',', '.')) . ' Resets)' : 'Sem líder ainda' ?></span>
                        </a>
                    </li>
                </ul>
            <?php endforeach; ?>
        </div>
    </div>
<?php endif; ?>

<?= module('market.item.home') ?>
