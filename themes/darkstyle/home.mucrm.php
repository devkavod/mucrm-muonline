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
        $addGroups(plug('hall_fame::home@rankings'), 'Top do Servidor');
    }

    if (config('rankings.home_stats_events.enable')) {
        $addGroups(plug('hall_fame::home@rankings_events'), 'Top Eventos');
    }

    $castle = config('app.castle_siege.active') ? plug('castle_siege::home@index') : null;

    // Top Class: o handler entrega as classes por chave, na ordem dos ícones 0..4.
    $classOrder = ['sm', 'bk', 'fe', 'mg', 'dl'];
    $classBase  = ['sm' => 0, 'bk' => 16, 'fe' => 32, 'mg' => 48, 'dl' => 64];
?>
<?= module('slider.modal') ?>

<!-- Notícias do Servidor -->
<div class="col2">
    <h4 style="background-image: url('<?= e(theme_src('images/h1.png')) ?>');">Notícias do Servidor</h4>
    <blockquote>
        <?php if ($hasPosts): ?>
            <?php $shown = 0; ?>
            <?php foreach ($posts as $post): ?>
                <?php if ($shown++ >= 5) break; ?>
                <p class="ds-news">
                    &raquo; <a href="<?= e(to('posts.show', ['post' => $post->slug])) ?>"><b><?= e($post->title) ?>:</b> <?= e($post->category->name) ?></a>
                    - [ <?= e($post->created_at->format('d/m/Y')) ?> as <?= e($post->created_at->format('H:i')) ?> ]
                </p>
            <?php endforeach; ?>
        <?php else: ?>
            <p>Nenhuma notícia cadastrada no momento.</p>
        <?php endif; ?>
        <p class="ds-right"><a href="<?= e(to('posts.all')) ?>">[ Todas as Notícias ]</a></p>
    </blockquote>
</div>

<?php if (config('app.castle_siege.active')): ?>
    <!-- Castle Siege -->
    <div class="col2">
        <div class="ds-siege" style="background-image: url('<?= e(theme_src('images/siege.jpg')) ?>');">
            <span class="ds-siege__owner">
                <?php if ($castle): ?>
                    <a href="<?= e(to('profile.show', ['type' => 'guild', 'name' => $castle->OWNER_GUILD])) ?>"><?= e($castle->OWNER_GUILD) ?></a>
                <?php else: ?>
                    Nenhuma
                <?php endif; ?>
            </span>
            <span class="ds-siege__next"><?= e(config('app.castle_siege.next_battle')) ?></span>
        </div>
    </div>
<?php endif; ?>

<?php foreach ($rankGroups as $group): ?>
    <!-- <?= e($group['title'] ?? 'Ranking') ?> -->
    <div class="col2">
        <h4 style="background-image: url('<?= e(theme_src('images/h1.png')) ?>');"><?= e($group['title'] ?? 'Ranking') ?></h4>
        <blockquote>
            <div class="ds-tops">
                <?php foreach (array_slice((array) ($group['rankings'] ?? []), 0, 5) as $position => $rank): ?>
                    <?php
                    $isChar = ($rank['type'] ?? 'char') === 'char';
                    $name   = $isChar ? ($rank['name'] ?? '') : ($rank['guild'] ?? '');
                    ?>
                    <a class="ds-top" href="<?= e(to('profile.show', ['type' => $isChar ? 'char' : 'guild', 'name' => $name])) ?>">
                        <span><?= e((string) ($position + 1)) ?>º - <?= e($name) ?></span>
                        <?php if ($isChar && !empty($rank['avatar'])): ?>
                            <img class="image" src="<?= e($rank['avatar']) ?>" width="120" height="120" alt="<?= e($name) ?>" />
                        <?php elseif (!$isChar && !empty($rank['gmark'])): ?>
                            <span class="ds-mark"><?= mark($rank['gmark'], 118) ?></span>
                        <?php else: ?>
                            <span class="ds-mark"></span>
                        <?php endif; ?>
                        <span>(<?= e((string) ($rank['score'] ?? 0)) ?> <?= e((string) ($rank['tag'] ?? '')) ?>)</span>
                    </a>
                <?php endforeach; ?>
                <?php if (count((array) ($group['rankings'] ?? [])) === 0): ?>
                    <p>Sem registros ainda.</p>
                <?php endif; ?>
            </div>
        </blockquote>
    </div>
<?php endforeach; ?>

<?php if (config('app.top_class.active')): ?>
    <!-- Top Classes -->
    <div class="col2">
        <h4 style="background-image: url('<?= e(theme_src('images/h1.png')) ?>');">Top Classes</h4>
        <blockquote>
            <div class="ds-tops">
                <?php foreach ($classOrder as $i => $classKey): ?>
                    <?php $class = $top_class[$classKey] ?? null; ?>
                    <a class="ds-top" href="<?= e($class ? to('profile.show', ['type' => 'char', 'name' => $class->Name]) : to('rankings')) ?>">
                        <span><?= e((string) config('character.classes.' . ($class ? $class->Class : $classBase[$classKey]) . '.name', strtoupper($classKey))) ?></span>
                        <img class="image" src="<?= e(src('images/top_class/' . $i . '-icon.png')) ?>" width="120" height="120" alt="" />
                        <span><?= $class ? e($class->Name) . ' (' . e(number_format((float) ($class->resets ?? 0), 0, ',', '.')) . ' Resets)' : '(Sem líder)' ?></span>
                    </a>
                <?php endforeach; ?>
            </div>
        </blockquote>
    </div>
<?php endif; ?>

<?php ob_start(); echo module('market.item.home'); $market = trim((string) ob_get_clean()); ?>
<?php if ($market !== ''): ?>
    <!-- Mercado -->
    <div class="col2">
        <h4 style="background-image: url('<?= e(theme_src('images/h1.png')) ?>');">Mercado de Itens</h4>
        <blockquote class="ds-market"><?= $market ?></blockquote>
    </div>
<?php endif; ?>
