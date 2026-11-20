<h1>Lista de usuários</h1>

<?php if ($users): ?>
    <div class="grid grid-cols-4 gap-4">
        <?php foreach ($users as $user): ?>
            <div class="p-4 rounded border space-y-4">
                <div>
                    <p> Login: <?= $user->memb___id ?></p>
                    <p> Nome da conta: <?= $user->memb_name ?></p>
                </div>
                <ul>
                    <a href="<?= e(to('subadmin.account.update', ['user' => $user->memb___id])) ?>"
                        class="bg-blue-500 text-white p-3 rounded">
                        Editar
                    </a>
                </ul>
                <form action="<?= e(to('subadmin.account.toggle_ban', ['user' => $user->memb___id])) ?>" method="post">
                    <?= method('PATCH') ?>
                    <?= csrf() ?>
                    <?php if ($user->bloc_code): ?>
                        <button>Desbanir Conta</button>
                    <?php else: ?>
                        <button>Banir Conta</button>
                    <?php endif; ?>

                </form>
            </div>
        <?php endforeach; ?>
    </div>

<?php else: ?>
<?php endif; ?>