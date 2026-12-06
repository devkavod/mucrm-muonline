<section class="min-w-0 tc-plain">

    <?= view('_components.web.title', ['title' => 'Meus Anúncios']) ?>

    <p class="tc-page-desc">
        Personagens que você colocou à venda no mercado.
    </p>
    <p class="tc-back-row">
        <a href="<?= e(to('plugins.market.character.index')) ?>" class="tc-back">&laquo; Vender outro personagem</a>
    </p>

    <?= view('_components.web.alert-message') ?>

    <?php if (count($characters ?? []) > 0): ?>

        <?php foreach ($characters as $character): ?>

            <?php $char = $character->character; ?>

            <div class="header tc-section-head"><?= e($char->Name) ?></div>

            <div class="tc-profile">

                <img src="<?= e(avatar($char->Avatar)) ?>" alt="<?= e($char->Name) ?>" class="tc-profile__img" width="110" height="103" />

                <ul class="list tc-profile__list tc-cols2">
                    <li>&raquo; Classe: <span><?= e(config('character.classes')[$char->Class]['name']) ?></span></li>
                    <li>&raquo; Resets: <span><?= e(number_format((float) $char->{config('user.character.columns_profile.resets')}, 0, ',', '.')) ?></span></li>
                    <li>&raquo; Força: <span><?= e(number_format((float) $char->Strength, 0, ',', '.')) ?></span></li>
                    <li>&raquo; Master Resets: <span><?= e(number_format((float) $char->{config('user.character.columns_profile.mresets')}, 0, ',', '.')) ?></span></li>
                    <li>&raquo; Agilidade: <span><?= e(number_format((float) $char->Dexterity, 0, ',', '.')) ?></span></li>
                    <li>&raquo; Pontos PK: <span><?= e(number_format((float) $char->{config('user.character.columns_profile.pk')}, 0, ',', '.')) ?></span></li>
                    <li>&raquo; Vitalidade: <span><?= e(number_format((float) $char->Vitality, 0, ',', '.')) ?></span></li>
                    <li>&raquo; Herói: <span><?= e($char->{config('user.character.columns_profile.hero')}) ?></span></li>
                    <li>&raquo; Energia: <span><?= e(number_format((float) $char->Energy, 0, ',', '.')) ?></span></li>
                    <?php if (in_array((int) $char->Class, [64, 65], true)): ?>
                        <li>&raquo; Comando: <span><?= e(number_format((float) $char->Leadership, 0, ',', '.')) ?></span></li>
                    <?php endif; ?>
                </ul>

            </div>

            <form action="<?= e(to('plugins.market.character.delete', ['id' => $character->id])) ?>" method="POST" class="tc-sell">
                <?= csrf() ?>
                <?= method('DELETE') ?>
                <span>&raquo; Valor anunciado: <b class="colr"><?= e(number_format((float) $character->price, 0, ',', '.')) ?></b></span>
                <button type="submit" class="tc-btn">Remover da venda</button>
            </form>

        <?php endforeach; ?>

    <?php else: ?>

        <ul class="list tc-box">
            <li>Você ainda não possui personagens anunciados. <a href="<?= e(to('plugins.market.character.index')) ?>">Anunciar um personagem &raquo;</a></li>
        </ul>

    <?php endif; ?>

</section>
