<?php
    $posts = plug('post::web@index');
    $hasPosts = $posts && $posts->is_not_empty();

    // Tabelas do "Top do servidor": grupos do hall da fama + rankings de eventos.
    // O estilo "box" devolve ['rankings' => [top 1 de cada ranking]]; "table"/"compact"
    // devolvem uma lista de grupos [['title' => ..., 'rankings' => [...]], ...].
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
        $addGroups(plug('hall_fame::home@rankings'), 'Os melhores do servidor');
    }

    if (config('rankings.home_stats_events.enable')) {
        $addGroups(plug('hall_fame::home@rankings_events'), 'Rankings de eventos');
    }

    // O módulo do mercado pode não renderizar nada (plugin desligado ou sem itens).
    ob_start();
    echo module('market.item.home');
    $market = trim((string) ob_get_clean());

    $castle = config('app.castle_siege.active') ? plug('castle_siege::home@index') : null;

    // Top Class: o handler entrega as classes por chave, na ordem dos ícones 0..4.
    $classOrder = ['sm', 'bk', 'fe', 'mg', 'dl'];
    $classBase  = ['sm' => 0, 'bk' => 16, 'fe' => 32, 'mg' => 48, 'dl' => 64];
?>
<?= module('slider.modal') ?>

<!-- Home no padrão das páginas internas: faixa clara, duas colunas
     [conteúdo][barra lateral]; cada bloco do conteúdo é um cartão escuro. -->
<section class="sr-band sr-band--light sr-pageband">
    <div class="sr-wrap sr-homegrid">

        <div class="sr-homegrid__main">

        <div class="sr-newsgrid__slider">
            <?= module('slider.home') ?>
        </div>

        <div id="noticias" class="sr-newsbox scroll-mt-24">

            <div class="sr-newsbox__head">
                <h2 class="sr-newsbox__title">Últimas notícias</h2>
            </div>

            <?php if ($hasPosts): ?>

                <ul class="sr-newsbox__list">
                    <?php foreach ($posts as $post): ?>
                        <li>
                            <a href="<?= e(to('posts.show', ['post' => $post->slug])) ?>" class="sr-newsbox__item">
                                <span class="sr-newsbox__line">
                                    <span class="sr-newsbox__cat" style="--chip: #<?= e($post->category->color_tag) ?>;">[<?= e($post->category->name) ?>]</span>
                                    <span class="sr-newsbox__name"><?= e($post->title) ?></span>
                                    <time class="sr-newsbox__date" datetime="<?= e($post->created_at->format('Y-m-d')) ?>"><?= e($post->created_at->format('d/m/Y')) ?></time>
                                </span>
                                <?php if ($post->description): ?>
                                    <span class="sr-newsbox__text"><?= e($post->description) ?></span>
                                <?php endif; ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>

            <?php else: ?>

                <p class="sr-empty">Nenhuma notícia publicada até o momento.</p>

            <?php endif; ?>

            <p class="sr-newsbox__foot">
                Quer ficar por dentro de tudo? <a href="<?= e(to('posts.all')) ?>">Veja todas as notícias</a>
            </p>

        </div>

        <?php if (count($rankGroups) > 0): ?>

            <!-- Top do servidor: na coluna principal, ao lado da barra lateral -->
            <div class="sr-hometop">

                <h2 class="sr-heading sr-heading--left"><span>Top do servidor</span></h2>

                <div class="sr-rankgrid">

                    <?php foreach ($rankGroups as $group): ?>

                        <article class="sr-rank">

                            <header class="sr-rank__head">
                                <span class="sr-rank__icon" aria-hidden="true"></span>
                                <h3><?= e($group['title'] ?? 'Ranking') ?></h3>
                            </header>

                            <div class="sr-rank__cols" aria-hidden="true">
                                <span>#</span><span>Nome</span><span>Guild</span><span class="text-right">Pontos</span>
                            </div>

                            <ol class="sr-rank__list">

                                <?php foreach (array_slice((array) ($group['rankings'] ?? []), 0, 10) as $position => $rank): ?>

                                    <?php
                                    $isChar = ($rank['type'] ?? 'char') === 'char';
                                    $name   = $isChar ? ($rank['name'] ?? '') : ($rank['guild'] ?? '');
                                    $sub    = $isChar ? ($rank['guild'] ?? '') : ($rank['master'] ?? '');
                                    ?>

                                    <li class="sr-rank__row">
                                        <span class="sr-rank__pos"><?= e((string) ($position + 1)) ?>.</span>
                                        <a class="sr-rank__name" href="<?= e(to('profile.show', ['type' => $isChar ? 'char' : 'guild', 'name' => $name])) ?>"><?= e($name) ?></a>
                                        <?php if ($sub !== ''): ?>
                                            <a class="sr-rank__guild" href="<?= e(to('profile.show', ['type' => $isChar ? 'guild' : 'char', 'name' => $sub])) ?>"><?= e($sub) ?></a>
                                        <?php else: ?>
                                            <span class="sr-rank__guild is-empty">—</span>
                                        <?php endif; ?>
                                        <span class="sr-rank__score"><?= e((string) ($rank['score'] ?? 0)) ?> <small><?= e((string) ($rank['tag'] ?? '')) ?></small></span>
                                    </li>

                                <?php endforeach; ?>

                                <?php if (count((array) ($group['rankings'] ?? [])) === 0): ?>
                                    <li class="sr-rank__empty">Sem registros ainda.</li>
                                <?php endif; ?>

                            </ol>

                            <a href="<?= e(to('rankings')) ?>" class="sr-rank__more">Ver ranking completo</a>

                        </article>

                    <?php endforeach; ?>

                </div>

            </div>

        <?php endif; ?>

        <?php if (config('app.top_class.active')): ?>

            <!-- Vitrine de classes (Top Class) -->
            <section class="sr-classband sr-homecard" x-data="{ c: 0 }" style="--sr-class-bg: url('<?= e(src('images/top_class/background.jpg')) ?>');">
                <div class="sr-classband__grid">

                    <div class="sr-classband__info">

                        <?php foreach ($classOrder as $i => $classKey): ?>
                            <?php $class = $top_class[$classKey] ?? null; ?>
                            <div x-show="c === <?= $i ?>" <?= $i > 0 ? 'x-cloak' : '' ?>>
                                <h2 class="sr-classband__name">
                                    <?= e((string) config('character.classes.' . ($class ? $class->Class : $classBase[$classKey]) . '.name', strtoupper($classKey))) ?>
                                </h2>
                                <?php if ($class): ?>
                                    <p class="sr-classband__text">
                                        Líder da categoria:
                                        <a href="<?= e(to('profile.show', ['type' => 'char', 'name' => $class->Name])) ?>"><?= e($class->Name) ?></a>
                                        com <strong><?= e(number_format((float) ($class->resets ?? 0), 0, ',', '.')) ?></strong> resets.
                                    </p>
                                <?php else: ?>
                                    <p class="sr-classband__text">Sem registros para esta classe ainda. Seja o primeiro a liderar.</p>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>

                        <div class="sr-classband__icons" role="tablist" aria-label="Classes">
                            <?php for ($i = 0; $i < 5; $i++): ?>
                                <button type="button" role="tab" @click="c = <?= $i ?>" :aria-selected="c === <?= $i ?>" :class="c === <?= $i ?> && 'is-active'" aria-label="Classe <?= $i + 1 ?>">
                                    <img src="<?= e(src('images/top_class/' . $i . '-icon.png')) ?>" alt="" />
                                </button>
                            <?php endfor; ?>
                        </div>

                        <a href="<?= e(to('rankings')) ?>" class="sr-btn sr-btn--sm">Ver rankings</a>

                    </div>

                    <div class="sr-classband__art" aria-hidden="true">
                        <?php for ($i = 0; $i < 5; $i++): ?>
                            <img src="<?= e(src('images/top_class/' . $i . '.png')) ?>" alt="" x-show="c === <?= $i ?>" <?= $i > 0 ? 'x-cloak' : '' ?> x-transition.opacity.duration.300ms />
                        <?php endfor; ?>
                    </div>

                </div>
            </section>

        <?php endif; ?>

        <?php if (config('app.castle_siege.active')): ?>

            <!-- Castle Siege -->
            <section class="sr-homeblock">
                <div>

                    <h2 class="sr-heading sr-heading--left"><span>Castle Siege</span></h2>

                    <div class="sr-siege" style="--sr-media: url('<?= e(theme_src('images/banner.png')) ?>');">

                        <div class="sr-siege__body">

                            <span class="sr-media__badge">Castle Siege</span>

                            <?php if ($castle): ?>
                                <p class="sr-siege__kicker">Guild dominante</p>
                                <a href="<?= e(to('profile.show', ['type' => 'guild', 'name' => $castle->OWNER_GUILD])) ?>" class="sr-siege__title"><?= e($castle->OWNER_GUILD) ?></a>
                                <p class="sr-siege__text">
                                    Guild Master:
                                    <a href="<?= e(to('profile.show', ['type' => 'char', 'name' => $castle->G_Master])) ?>"><?= e($castle->G_Master) ?></a>
                                </p>
                            <?php else: ?>
                                <p class="sr-siege__kicker">Lorencia aguarda</p>
                                <p class="sr-siege__title">O trono está vago</p>
                                <p class="sr-siege__text">Nenhuma guild domina o castelo neste momento.</p>
                            <?php endif; ?>

                            <div class="sr-siege__next">
                                <span>Próxima batalha</span>
                                <strong><?= e(config('app.castle_siege.next_battle')) ?></strong>
                            </div>

                        </div>

                        <div class="sr-siege__mark" aria-hidden="true">
                            <?php if ($castle): ?>
                                <?= mark($castle->G_Mark, 160) ?>
                            <?php else: ?>
                                <span class="sr-siege__crown"></span>
                            <?php endif; ?>
                        </div>

                    </div>

                </div>
            </section>

        <?php endif; ?>

        <?php if ($market !== ''): ?>

            <!-- Mercado -->
            <section class="sr-homeblock">
                <div>
                    <h2 class="sr-heading sr-heading--left"><span>Mercado</span></h2>
                    <?= $market ?>
                </div>
            </section>

        <?php endif; ?>

        </div>

        <aside class="web-sidebar sr-sidebar min-w-0">
            <?= view('_components.web.sidebar-right') ?>
        </aside>

    </div>
</section>
