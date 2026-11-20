Editar a conta <?= $user->memb_name ?>

<form action="<?= e(to('subadmin.account.update.coin')) ?>" method="post">

    <?=  view("panels.subadm._components.alert-message") ?>

    <?= method('PUT') ?>
    <?= csrf() ?>
    
    <input type="hidden" name="account" value="<?= $user->memb___id ?>" />

    <div>
        <p class="font-bold text-sm mb-2"> Selecione a moeda desejada</p>
        <select name="coin" class="p-2 rounded border border-zinc-500">
            <?php foreach ($coins as $key => $coin): ?>
                <option value="<?= $key ?>"><?= $coin['name'] ?></option>
            <?php endforeach; ?>
        </select>
        <span><?= error('coin') ?></span>
    </div>
    <div>
        <p class="font-bold text-sm mb-2"> Quantidade:</p>
        <input type="number" name="value" placeholder="Digite a quantidade" />
        <span><?= error('value') ?></span>
    </div>

    <button class="p-2 rounded bg-blue-500 text-white px-4 mt-4">Atualizar</button>
</form>