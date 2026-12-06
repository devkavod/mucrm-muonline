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
        $addGroups(plug('hall_fame::home@rankings'), 'Os melhores');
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

<div class="sk-home">

    <div class="sk-home__slider">
        <?= module('slider.home') ?>
    </div>

    <!-- Notícias: lista com as 5 últimas -->
    <section id="noticias" class="sk-box scroll-mt-24">

        <header class="sk-box__head">
            <div>
                <h2 class="sk-box__title">Notícias</h2>
                <p class="sk-box__sub">Novidades do servidor</p>
            </div>
            <a href="<?= e(to('posts.all')) ?>" class="sk-box__more">ver todas</a>
        </header>

        <?php if ($hasPosts): ?>
            <ul class="sk-newslist">
                <?php $shown = 0; ?>
                <?php foreach ($posts as $post): ?>
                    <?php if ($shown++ >= 5) break; ?>
                    <li>
                        <a href="<?= e(to('posts.show', ['post' => $post->slug])) ?>" class="sk-newslist__item">
                            <time class="sk-newslist__date" datetime="<?= e($post->created_at->format('Y-m-d')) ?>"><?= e($post->created_at->format('d.m.Y')) ?></time>
                            <span class="sk-newslist__title"><?= e($post->title) ?></span>
                            <span class="sk-newslist__more">+ ler</span>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <p class="sk-empty">Nenhuma notícia publicada até o momento.</p>
        <?php endif; ?>

    </section>

    <?php if (count($rankGroups) > 0): ?>

        <!-- Rankings: uma aba por ranking -->
        <section id="rankings" class="sk-box scroll-mt-24" x-data="{ r: 0 }">

            <header class="sk-box__head">
                <div>
                    <h2 class="sk-box__title">Rankings</h2>
                    <p class="sk-box__sub">Quem domina o servidor</p>
                </div>
                <a href="<?= e(to('rankings')) ?>" class="sk-box__more">ver todos</a>
            </header>

            <nav class="sk-tabs" aria-label="Rankings">
                <?php foreach ($rankGroups as $i => $group): ?>
                    <button type="button" @click="r = <?= $i ?>" :class="{ 'is-active': r === <?= $i ?> }"><?= e($group['title'] ?? 'Ranking') ?></button>
                <?php endforeach; ?>
            </nav>

            <?php foreach ($rankGroups as $i => $group): ?>
                <div x-show="r === <?= $i ?>" <?= $i > 0 ? 'x-cloak' : '' ?>>
                    <table class="sk-table">
                        <thead>
                            <tr><th>#</th><th>Nome</th><th>Guild</th><th class="text-right">Pontos</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach (array_slice((array) ($group['rankings'] ?? []), 0, 10) as $position => $rank): ?>
                                <?php
                                $isChar = ($rank['type'] ?? 'char') === 'char';
                                $name   = $isChar ? ($rank['name'] ?? '') : ($rank['guild'] ?? '');
                                $sub    = $isChar ? ($rank['guild'] ?? '') : ($rank['master'] ?? '');
                                ?>
                                <tr>
                                    <td class="sk-table__pos"><?= e((string) ($position + 1)) ?>.</td>
                                    <td><a href="<?= e(to('profile.show', ['type' => $isChar ? 'char' : 'guild', 'name' => $name])) ?>" class="sk-table__name"><?= e($name) ?></a></td>
                                    <td>
                                        <?php if ($sub !== ''): ?>
                                            <a href="<?= e(to('profile.show', ['type' => $isChar ? 'guild' : 'char', 'name' => $sub])) ?>" class="sk-table__link"><?= e($sub) ?></a>
                                        <?php else: ?>
                                            <span class="sk-table__none">—</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-right"><strong><?= e((string) ($rank['score'] ?? 0)) ?></strong> <sup><?= e((string) ($rank['tag'] ?? '')) ?></sup></td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if (count((array) ($group['rankings'] ?? [])) === 0): ?>
                                <tr><td colspan="4" class="sk-empty">Sem registros ainda.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            <?php endforeach; ?>

        </section>

    <?php endif; ?>

    <?php if (config('app.castle_siege.active')): ?>

        <!-- Castle Siege -->
        <section id="castle-siege" class="sk-box scroll-mt-24">

            <header class="sk-box__head">
                <div>
                    <h2 class="sk-box__title">Castle Siege</h2>
                    <p class="sk-box__sub">Próxima batalha: <?= e(config('app.castle_siege.next_battle')) ?></p>
                </div>
            </header>

            <div class="sk-siege">
                <?php if ($castle): ?>
                    <span class="sk-siege__mark"><?= mark($castle->G_Mark, 56) ?></span>
                    <div class="min-w-0">
                        <p class="sk-siege__label">Guild dominante</p>
                        <a href="<?= e(to('profile.show', ['type' => 'guild', 'name' => $castle->OWNER_GUILD])) ?>" class="sk-siege__guild"><?= e($castle->OWNER_GUILD) ?></a>
                        <p class="sk-siege__master">Guild Master: <a href="<?= e(to('profile.show', ['type' => 'char', 'name' => $castle->G_Master])) ?>"><?= e($castle->G_Master) ?></a></p>
                    </div>
                <?php else: ?>
                    <div class="min-w-0">
                        <p class="sk-siege__label">Trono vago</p>
                        <p class="sk-siege__guild">Nenhuma guild domina o castelo</p>
                        <p class="sk-siege__master">Reúna sua guild e conquiste o trono.</p>
                    </div>
                <?php endif; ?>
            </div>

        </section>

    <?php endif; ?>

    <?php if (config('app.top_class.active')): ?>

        <!-- Personagens: líder de cada classe -->
        <section class="sk-box" x-data="{ c: 0 }">

            <header class="sk-box__head">
                <div>
                    <h2 class="sk-box__title">Personagens</h2>
                    <p class="sk-box__sub">Os líderes de cada classe</p>
                </div>
            </header>

            <div class="sk-chars" style="--sk-class-bg: url('<?= e(src('images/top_class/background.jpg')) ?>');">

                <div class="sk-chars__info">
                    <?php foreach ($classOrder as $i => $classKey): ?>
                        <?php $class = $top_class[$classKey] ?? null; ?>
                        <div x-show="c === <?= $i ?>" <?= $i > 0 ? 'x-cloak' : '' ?>>
                            <h3 class="sk-chars__name"><?= e((string) config('character.classes.' . ($class ? $class->Class : $classBase[$classKey]) . '.name', strtoupper($classKey))) ?></h3>
                            <?php if ($class): ?>
                                <p class="sk-chars__text">
                                    Líder da classe:
                                    <a href="<?= e(to('profile.show', ['type' => 'char', 'name' => $class->Name])) ?>"><?= e($class->Name) ?></a>
                                    com <strong><?= e(number_format((float) ($class->resets ?? 0), 0, ',', '.')) ?></strong> resets.
                                </p>
                            <?php else: ?>
                                <p class="sk-chars__text">Sem registros para esta classe ainda. Seja o primeiro a liderar.</p>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>

                    <div class="sk-chars__picker">
                        <?php for ($i = 0; $i < 5; $i++): ?>
                            <button type="button" class="sk-chars__icon" @click="c = <?= $i ?>" :class="c === <?= $i ?> && 'is-active'" aria-label="Classe <?= $i + 1 ?>">
                                <img src="<?= e(src('images/top_class/' . $i . '-icon.png')) ?>" alt="" />
                            </button>
                        <?php endfor; ?>
                    </div>
                </div>

                <div class="sk-chars__art" aria-hidden="true">
                    <?php for ($i = 0; $i < 5; $i++): ?>
                        <img src="<?= e(src('images/top_class/' . $i . '.png')) ?>" alt="" x-show="c === <?= $i ?>" <?= $i > 0 ? 'x-cloak' : '' ?> />
                    <?php endfor; ?>
                </div>

            </div>

        </section>

    <?php endif; ?>

    <?= module('market.item.home') ?>

</div>
