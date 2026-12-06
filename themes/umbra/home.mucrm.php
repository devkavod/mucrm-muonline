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

<div class="um-stack">

    <!-- Atalhos -->
    <nav class="um-tiles" aria-label="Atalhos">
        <a href="<?= e(to('download')) ?>" class="um-tile">
            <span class="um-tile__icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M12 3v12m0 0-4-4m4 4 4-4M5 21h14" /></svg></span>
            <span class="um-tile__text"><strong>Downloads</strong><small>Baixe o cliente do jogo</small></span>
        </a>
        <a href="<?= e(to('donation')) ?>" class="um-tile">
            <span class="um-tile__icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M12 21s-7-4.4-9.3-9A5.3 5.3 0 0 1 12 6a5.3 5.3 0 0 1 9.3 6c-2.3 4.6-9.3 9-9.3 9Z" /></svg></span>
            <span class="um-tile__text"><strong>Doação</strong><small>Apoie o servidor</small></span>
        </a>
        <a href="<?= e(to(logged() ? 'user.panel' : 'register')) ?>" class="um-tile">
            <span class="um-tile__icon" aria-hidden="true"><svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="4" /><path d="M4 21a8 8 0 0 1 16 0" /></svg></span>
            <span class="um-tile__text"><strong><?= logged() ? 'Minha conta' : 'Cadastro' ?></strong><small><?= logged() ? 'Gerencie sua conta' : 'Crie sua conta grátis' ?></small></span>
        </a>
    </nav>

    <!-- Slider (no lugar da imagem de apresentação) + últimas 5 notícias -->
    <div class="um-newsrow">

        <div class="um-newsrow__slider">
            <?= module('slider.home') ?>
        </div>

        <section id="noticias" class="um-news scroll-mt-24">

            <header class="um-news__head">
                <span class="um-news__label">Notícias</span>
            </header>

            <?php if ($hasPosts): ?>
                <ul class="um-news__list">
                    <?php $shown = 0; ?>
                    <?php foreach ($posts as $post): ?>
                        <?php if ($shown++ >= 5) break; ?>
                        <li>
                            <a href="<?= e(to('posts.show', ['post' => $post->slug])) ?>" class="um-news__item">
                                <span class="um-news__cat" style="--chip: #<?= e($post->category->color_tag) ?>;"><?= e($post->category->name) ?></span>
                                <span class="um-news__title"><?= e($post->title) ?></span>
                                <time class="um-news__date" datetime="<?= e($post->created_at->format('Y-m-d')) ?>"><?= e($post->created_at->format('d/m/Y')) ?></time>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <p class="um-empty">Nenhuma notícia publicada até o momento.</p>
            <?php endif; ?>

            <p class="um-news__foot">Quer ficar por dentro? <a href="<?= e(to('posts.all')) ?>">Veja todas as notícias</a></p>

        </section>

    </div>


    <?php if (count($rankGroups) > 0): ?>

        <!-- Rankings do servidor -->
        <h2 class="um-ornament"><span>Rankings do servidor</span></h2>

        <div class="um-ranks">

            <?php foreach ($rankGroups as $group): ?>

                <article class="um-rank">

                    <header class="um-rank__head">
                        <h3><?= e($group['title'] ?? 'Ranking') ?></h3>
                        <a href="<?= e(to('rankings')) ?>">Ver todos</a>
                    </header>

                    <div class="um-rank__cols" aria-hidden="true">
                        <span>#</span><span>Nome</span><span>Guild</span><span class="text-right">Pontos</span>
                    </div>

                    <ol class="um-rank__list">
                        <?php foreach (array_slice((array) ($group['rankings'] ?? []), 0, 10) as $position => $rank): ?>
                            <?php
                            $isChar = ($rank['type'] ?? 'char') === 'char';
                            $name   = $isChar ? ($rank['name'] ?? '') : ($rank['guild'] ?? '');
                            $sub    = $isChar ? ($rank['guild'] ?? '') : ($rank['master'] ?? '');
                            ?>
                            <li class="um-rank__row">
                                <span class="um-rank__pos"><?= e((string) ($position + 1)) ?></span>
                                <a class="um-rank__name" href="<?= e(to('profile.show', ['type' => $isChar ? 'char' : 'guild', 'name' => $name])) ?>"><?= e($name) ?></a>
                                <?php if ($sub !== ''): ?>
                                    <a class="um-rank__guild" href="<?= e(to('profile.show', ['type' => $isChar ? 'guild' : 'char', 'name' => $sub])) ?>"><?= e($sub) ?></a>
                                <?php else: ?>
                                    <span class="um-rank__guild is-empty">—</span>
                                <?php endif; ?>
                                <span class="um-rank__score"><?= e((string) ($rank['score'] ?? 0)) ?> <small><?= e((string) ($rank['tag'] ?? '')) ?></small></span>
                            </li>
                        <?php endforeach; ?>
                        <?php if (count((array) ($group['rankings'] ?? [])) === 0): ?>
                            <li class="um-empty">Sem registros ainda.</li>
                        <?php endif; ?>
                    </ol>

                    <a href="<?= e(to('rankings')) ?>" class="um-details">Detalhes</a>

                </article>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>

    <?php if (config('app.castle_siege.active')): ?>

        <!-- Castle Siege: faixa larga abaixo dos rankings -->
        <h2 class="um-ornament"><span>Castle Siege</span></h2>

        <section class="um-siege">
            <?php if ($castle): ?>
                <span class="um-siege__mark"><?= mark($castle->G_Mark, 64) ?></span>
            <?php endif; ?>
            <div class="um-siege__body">
                <p class="um-siege__label"><?= $castle ? 'Guild dominante' : 'Trono vago' ?></p>
                <?php if ($castle): ?>
                    <a href="<?= e(to('profile.show', ['type' => 'guild', 'name' => $castle->OWNER_GUILD])) ?>" class="um-siege__guild"><?= e($castle->OWNER_GUILD) ?></a>
                    <p class="um-siege__text">Guild Master: <a href="<?= e(to('profile.show', ['type' => 'char', 'name' => $castle->G_Master])) ?>"><?= e($castle->G_Master) ?></a></p>
                <?php else: ?>
                    <p class="um-siege__guild">Nenhuma guild domina o castelo</p>
                    <p class="um-siege__text">Reúna sua guild e conquiste o trono.</p>
                <?php endif; ?>
            </div>
            <div class="um-siege__next">
                <span>Próxima batalha</span>
                <strong><?= e(config('app.castle_siege.next_battle')) ?></strong>
            </div>
        </section>

    <?php endif; ?>

    <?php if (config('app.top_class.active')): ?>

        <!-- Personagens -->
        <h2 class="um-ornament"><span>Personagens</span></h2>

        <section class="um-chars" x-data="{ c: 0, n: <?= count($classOrder) ?> }" style="--um-class-bg: url('<?= e(src('images/top_class/background.jpg')) ?>');">

            <div class="um-chars__info">
                <?php foreach ($classOrder as $i => $classKey): ?>
                    <?php $class = $top_class[$classKey] ?? null; ?>
                    <div x-show="c === <?= $i ?>" <?= $i > 0 ? 'x-cloak' : '' ?>>
                        <h3 class="um-chars__name"><?= e((string) config('character.classes.' . ($class ? $class->Class : $classBase[$classKey]) . '.name', strtoupper($classKey))) ?></h3>
                        <?php if ($class): ?>
                            <p class="um-chars__text">
                                Líder da classe:
                                <a href="<?= e(to('profile.show', ['type' => 'char', 'name' => $class->Name])) ?>"><?= e($class->Name) ?></a>
                                com <strong><?= e(number_format((float) ($class->resets ?? 0), 0, ',', '.')) ?></strong> resets.
                            </p>
                        <?php else: ?>
                            <p class="um-chars__text">Sem registros para esta classe ainda. Seja o primeiro a liderar.</p>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="um-chars__art" aria-hidden="true">
                <?php for ($i = 0; $i < 5; $i++): ?>
                    <img src="<?= e(src('images/top_class/' . $i . '.png')) ?>" alt="" x-show="c === <?= $i ?>" <?= $i > 0 ? 'x-cloak' : '' ?> x-transition.opacity.duration.300ms />
                <?php endfor; ?>
            </div>

            <div class="um-chars__picker">
                <button type="button" class="um-chars__arrow" @click="c = (c + n - 1) % n" aria-label="Classe anterior">‹</button>
                <?php for ($i = 0; $i < 5; $i++): ?>
                    <button type="button" class="um-chars__icon" @click="c = <?= $i ?>" :class="c === <?= $i ?> && 'is-active'" aria-label="Classe <?= $i + 1 ?>">
                        <img src="<?= e(src('images/top_class/' . $i . '-icon.png')) ?>" alt="" />
                    </button>
                <?php endfor; ?>
                <button type="button" class="um-chars__arrow" @click="c = (c + 1) % n" aria-label="Próxima classe">›</button>
            </div>

        </section>

    <?php endif; ?>

    <?php if ($market !== ''): ?>
        <h2 class="um-ornament"><span>Mercado</span></h2>
        <?= $market ?>
    <?php endif; ?>

</div>
