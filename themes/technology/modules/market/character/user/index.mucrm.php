<section class="min-w-0 tc-plain">

    <?= view('_components.web.title', ['title' => 'Vender Personagem']) ?>

    <p class="tc-page-desc">
        Escolha um personagem e defina o preço para anunciá-lo no mercado.
    </p>
    <p class="tc-back-row">
        <a href="<?= e(to('user.panel')) ?>" class="tc-back">&laquo; Voltar ao painel</a>
        <a href="<?= e(to('plugins.market.character.ads')) ?>" class="tc-back">Meus Anúncios &raquo;</a>
    </p>

    <?= view('_components.web.alert-message') ?>

    <?php if (count($characters ?? []) > 0): ?>

        <?php foreach ($characters as $character): ?>

            <div class="header tc-section-head"><?= e($character->Name) ?></div>

            <div class="tc-profile">

                <img src="<?= e(avatar($character?->Avatar)) ?>" alt="<?= e($character?->Name) ?>" class="tc-profile__img" width="110" height="103" />

                <ul class="list tc-profile__list tc-cols2">
                    <li>&raquo; Classe: <span><?= e(config('character.classes')[$character->Class]['name']) ?></span></li>
                    <li>&raquo; Resets: <span><?= e($character->{config('user.character.columns_profile.resets')}) ?></span></li>
                    <li>&raquo; Força: <span><?= e($character->Strength) ?></span></li>
                    <li>&raquo; Master Resets: <span><?= e($character->{config('user.character.columns_profile.mresets')}) ?></span></li>
                    <li>&raquo; Agilidade: <span><?= e($character->Dexterity) ?></span></li>
                    <li>&raquo; Pontos PK: <span><?= e($character->{config('user.character.columns_profile.pk')}) ?></span></li>
                    <li>&raquo; Vitalidade: <span><?= e($character->Vitality) ?></span></li>
                    <li>&raquo; Herói: <span><?= e($character->{config('user.character.columns_profile.hero')}) ?></span></li>
                    <li>&raquo; Energia: <span><?= e($character->Energy) ?></span></li>
                    <?php if ($character->class == 64 || $character->class == 65): ?>
                        <li>&raquo; Comando: <span><?= e($character->Leadership) ?></span></li>
                    <?php endif; ?>
                </ul>

            </div>

            <form action="#" method="POST" class="tc-sell">
                <?= csrf() ?>
                <input type="hidden" name="character" value="<?= e($character->Name) ?>">
                <label for="price-<?= e($character->Name) ?>">&raquo; Preço do personagem:</label>
                <input type="number" name="price" id="price-<?= e($character->Name) ?>" min="1" step="1" placeholder="0" value="" required>
                <button type="submit" class="tc-btn">Colocar à Venda</button>
            </form>

        <?php endforeach; ?>

    <?php else: ?>

        <ul class="list tc-box">
            <li>Nenhum personagem disponível no momento.</li>
        </ul>

    <?php endif; ?>

</section>
