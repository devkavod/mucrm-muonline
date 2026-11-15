<?php
/* Account/Password.vue */
$reveal = '<button type="button" :aria-label="reveal ? \'Ocultar senhas\' : \'Mostrar senhas\'" @click.prevent="reveal = !reveal"'
    . ' class="flex h-8 w-8 items-center justify-center rounded-lg text-zinc-500 transition-colors hover:bg-zinc-800 hover:text-zinc-200">'
    . '<span x-show="reveal" x-cloak><i data-lucide="eye-off" class="h-[17px] w-[17px]"></i></span>'
    . '<span x-show="!reveal"><i data-lucide="eye" class="h-[17px] w-[17px]"></i></span></button>';
?>
<?= view('_components.web.page-start', [
    'title'       => 'Alterar senha',
    'description' => 'A nova senha vale para o site e para o jogo.',
    'crumbs'      => [['label' => 'Painel', 'href' => (string) to('user.panel')]],
]) ?>
    <form action="<?= e(to('user.password.update')) ?>" method="POST" class="max-w-xl space-y-4" x-data="{ reveal: false }">
        <?= csrf() ?>

        <?= view('_components.web.field-start', ['label' => 'Senha atual', 'name' => 'old_password']) ?>
        <input name="old_password" :type="reveal ? 'text' : 'password'" autocomplete="current-password" placeholder="••••••••" />
        <?= view('_components.web.field-end', ['name' => 'old_password']) ?>

        <?= view('_components.web.field-start', ['label' => 'Nova senha', 'name' => 'password', 'suffix' => true]) ?>
        <input name="password" :type="reveal ? 'text' : 'password'" maxlength="10" autocomplete="new-password" placeholder="••••••••" />
        <?= view('_components.web.field-end', ['name' => 'password', 'hint' => 'Até 10 caracteres, apenas letras e números.', 'suffix' => $reveal]) ?>

        <div class="pt-2">
            <button type="submit" class="btn-primary">Salvar senha</button>
        </div>
    </form>
<?= view('_components.web.page-end') ?>
