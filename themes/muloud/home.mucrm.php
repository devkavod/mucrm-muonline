<?php
/**
 * Normaliza o retorno do hall_fame (table/compact = lista de grupos,
 * box = ['rankings' => [top1...]]) para uma lista de grupos.
 */
$toGroups = static function ($data, string $fallbackTitle): array {
    if (!is_array($data) || !$data) {
        return [];
    }

    if (isset($data['rankings']) && !isset($data[0])) {
        return [['title' => $fallbackTitle, 'rankings' => (array) $data['rankings']]];
    }

    return array_values(array_filter($data, static fn ($g) => is_array($g) && isset($g['rankings'])));
};

$rankingGroups = config('rankings.home_stats.enable')
    ? $toGroups(plug('hall_fame::home@rankings'), 'Top 1')
    : [];

$eventGroups = config('rankings.home_stats_events.enable')
    ? $toGroups(plug('hall_fame::home@rankings_events'), 'Eventos')
    : [];

$posts = plug('post::web@index');
$postList = [];
if ($posts && $posts->is_not_empty()) {
    foreach ($posts as $post) {
        $postList[] = $post;
    }
}
$months = [1 => 'Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun', 'Jul', 'Ago', 'Set', 'Out', 'Nov', 'Dez'];

// Top Class: líder em resets de cada classe (vem do home_handler).
// Ordem do home_handler: sm, bk, fe, mg, dl (ícones 0..4).
$classLabels = ['Dark Wizard', 'Dark Knight', 'Fairy Elf', 'Magic Gladiator', 'Dark Lord'];
$topClass = [];
if (config('app.top_class.active') && !empty($top_class)) {
    $i = 0;
    foreach ($top_class as $leader) {
        $topClass[] = [
            'label'  => $classLabels[$i] ?? 'Classe',
            'leader' => $leader,
        ];
        $i++;
    }
}
?>

<?= module('slider.modal') ?>

<div class="ml-col">

    <?= module('slider.home') ?>

    <!-- Notícias -->
    <section id="noticias" class="ml-panel scroll-mt-24">
        <div class="ml-panel__head">
            <h2>Últimas Notícias</h2>
            <a href="<?= e(to('posts.all')) ?>">Ver todas</a>
        </div>

        <div class="ml-panel__body">
            <?php if ($postList): ?>
                <ul class="ml-news">
                    <?php foreach ($postList as $post): ?>
                        <li>
                            <a href="<?= e(to('posts.show', ['post' => $post->slug])) ?>" class="ml-news__item" style="--tag: #<?= e($post->category->color_tag) ?>;">
                                <time class="ml-news__date" datetime="<?= e($post->created_at->format('c')) ?>">
                                    <strong><?= e($post->created_at->format('d')) ?></strong>
                                    <span><?= e($months[(int) $post->created_at->format('n')] ?? '') ?></span>
                                </time>

                                <div class="ml-news__body">
                                    <div class="ml-news__meta">
                                        <span class="ml-tag"><?= e($post->category->name) ?></span>
                                        <span class="ml-news__time"><?= e($post->created_at->format('H:i')) ?></span>
                                    </div>
                                    <h3><?= e($post->title) ?></h3>
                                    <?php if (!empty($post->description)): ?>
                                        <p><?= e($post->description) ?></p>
                                    <?php endif; ?>
                                </div>

                                <svg class="ml-news__arrow" viewBox="0 0 16 16" aria-hidden="true"><path d="m6 3 5 5-5 5" /></svg>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <p class="ml-empty">Nenhuma notícia publicada até o momento.</p>
            <?php endif; ?>
        </div>
    </section>

    <!-- Hall da Fama -->
    <?php if ($rankingGroups): ?>
        <section class="ml-section">
            <header class="ml-section__head">
                <div>
                    <span class="ml-section__eyebrow">Os melhores do servidor</span>
                    <h2>Hall da Fama</h2>
                </div>
                <a href="<?= e(to('rankings')) ?>" class="ml-btn ml-btn--ghost ml-btn--sm">Ver rankings</a>
            </header>

            <div class="ml-rankgrid">
                <?php foreach ($rankingGroups as $group): ?>
                    <?= view('_components.web.ranking-panel', ['group' => $group]) ?>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>

    <?php if ($eventGroups): ?>
        <section class="ml-section">
            <header class="ml-section__head">
                <div>
                    <span class="ml-section__eyebrow">Campeões</span>
                    <h2>Rankings de Eventos</h2>
                </div>
            </header>

            <div class="ml-rankgrid">
                <?php foreach ($eventGroups as $group): ?>
                    <?= view('_components.web.ranking-panel', ['group' => $group]) ?>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>

    <?php if ($topClass): ?>
        <section class="ml-panel ml-topclass" x-data="{ active: 0 }" x-cloak>
            <div class="ml-panel__head">
                <h2>Top Class</h2>
                <span class="ml-topclass__hint">Líderes em resets por classe</span>
            </div>

            <div class="ml-topclass__stage" style="--ml-topclass-bg: url('<?= e(src('images/top_class/background.jpg')) ?>');">
                <?php foreach ($topClass as $i => $row): ?>
                    <img
                        class="ml-topclass__art"
                        src="<?= e(src('images/top_class/' . $i . '.png')) ?>"
                        alt=""
                        loading="lazy"
                        x-show="active === <?= (int) $i ?>"
                        x-transition:enter="ml-fade-enter"
                        x-transition:enter-start="ml-fade-from"
                        x-transition:enter-end="ml-fade-to" />
                <?php endforeach; ?>

                <div class="ml-topclass__side">
                    <div class="ml-topclass__tabs" role="tablist" aria-label="Classes">
                        <?php foreach ($topClass as $i => $row): ?>
                            <button type="button" role="tab"
                                title="<?= e($row['label']) ?>"
                                aria-label="<?= e($row['label']) ?>"
                                @click="active = <?= (int) $i ?>"
                                :class="active === <?= (int) $i ?> && 'is-active'"
                                :aria-selected="active === <?= (int) $i ?>">
                                <img src="<?= e(src('images/top_class/' . $i . '-icon.png')) ?>" alt="" />
                            </button>
                        <?php endforeach; ?>
                    </div>

                    <?php foreach ($topClass as $i => $row): ?>
                        <?php $leader = $row['leader']; ?>
                        <div class="ml-topclass__card" x-show="active === <?= (int) $i ?>">
                            <span class="ml-topclass__class">
                                <?= e($leader ? (config('character.classes.' . $leader->Class . '.name') ?: $row['label']) : $row['label']) ?>
                            </span>

                            <?php if ($leader): ?>
                                <a href="<?= e(to('profile.show', ['type' => 'char', 'name' => $leader->Name])) ?>" class="ml-topclass__leader">
                                    <img src="<?= e(avatar($leader->Avatar)) ?>" alt="" loading="lazy" />
                                    <span>
                                        <strong><?= e($leader->Name) ?></strong>
                                        <small>Líder da classe</small>
                                    </span>
                                </a>

                                <div class="ml-topclass__score">
                                    <strong><?= e(number_format((float) ($leader->resets ?? 0), 0, ',', '.')) ?></strong>
                                    <small>Resets</small>
                                </div>
                            <?php else: ?>
                                <p class="ml-topclass__empty">Nenhum personagem desta classe ainda. O trono está livre.</p>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <?= module('market.item.home') ?>

    <?php if (config('app.castle_siege.active')): ?>
        <section id="castle-siege" class="ml-siege scroll-mt-24" style="--ml-siege: url('<?= e(theme_src('images/bg-king.jpg')) ?>');">
            <div class="ml-siege__content">
                <span class="ml-section__eyebrow">Castle Siege</span>

                <?php if ($castle = plug('castle_siege::home@index')): ?>
                    <div class="ml-siege__owner">
                        <div class="ml-siege__mark"><?= mark($castle->G_Mark, 56) ?></div>
                        <div class="min-w-0">
                            <small>Dono do castelo</small>
                            <a href="<?= e(to('profile.show', ['type' => 'guild', 'name' => $castle->OWNER_GUILD])) ?>" class="ml-siege__guild">
                                <?= e($castle->OWNER_GUILD) ?>
                            </a>
                            <p>
                                Guild Master:
                                <a href="<?= e(to('profile.show', ['type' => 'char', 'name' => $castle->G_Master])) ?>"><?= e($castle->G_Master) ?></a>
                            </p>
                        </div>
                    </div>
                <?php else: ?>
                    <h2 class="ml-siege__guild">O trono de Lorencia está vago</h2>
                    <p class="ml-siege__text">Nenhuma guild domina o castelo neste momento. Reúna sua guild e conquiste o trono.</p>
                <?php endif; ?>

                <div class="ml-siege__next">
                    <small>Próxima batalha</small>
                    <strong><?= e(config('app.castle_siege.next_battle')) ?></strong>
                </div>
            </div>
        </section>
    <?php endif; ?>

</div>
