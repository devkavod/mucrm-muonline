<?php /* Account/Nickname.vue */ ?>
<?= view('_components.web.page-start', [
    'title'       => 'Alterar nickname',
    'description' => 'Nome atual: ' . $character->Name,
    'crumbs'      => [
        ['label' => 'Painel', 'href' => (string) to('user.panel')],
        ['label' => $character->Name, 'href' => (string) to('user.character.profile', ['name' => $character->Name])],
    ],
]) ?>
    <form action="<?= e(to('user.character.profile.nickname.update', ['name' => $character->Name])) ?>" method="POST" class="max-w-xl space-y-4">
        <?= csrf() ?>

        <?= view('_components.web.input', [
            'label'        => 'Novo nickname',
            'model'        => 'nickname',
            'placeholder'  => 'Novo nome',
            'hint'         => '4 a 10 letras e números.',
            'autocomplete' => 'off',
            'attrs'        => 'maxlength="10" spellcheck="false"',
        ]) ?>

        <div class="pt-2">
            <button type="submit" class="btn-primary">Alterar nickname</button>
        </div>
    </form>
<?= view('_components.web.page-end') ?>
