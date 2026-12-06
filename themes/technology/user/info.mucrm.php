<?php
$coins = account()->get_coins();
$characters = account()->characters;

$options = [];

if (config('user.alter_email', true)) {
    $options[] = ['label' => 'Alterar Email', 'text' => 'Dados de contato', 'url' => to('user.email')];
}

if (config('user.alter_password', true)) {
    $options[] = ['label' => 'Alterar Senha', 'text' => 'Segurança da conta', 'url' => to('user.password')];
}

if (config('user.alter_personalid', true)) {
    $options[] = ['label' => 'Personal ID', 'text' => 'Gerenciar identificação', 'url' => to('user.pid')];
}

$options[] = ['label' => 'Suporte', 'text' => 'Meus atendimentos', 'url' => to('user.tickets.index')];
?>

<section class="min-w-0 tc-plain">

    <?= view('_components.web.title', ['title' => 'Minha Conta']) ?>

    <p class="tc-page-desc">Gerencie sua conta, consulte seus saldos e acesse seus personagens.</p>

    <!-- Configurações da conta -->
    <div class="header tc-section-head">Configurações da Conta</div>
    <ul class="list tc-box">
        <?php foreach ($options as $option): ?>
            <li>&raquo; <a href="<?= e((string) $option['url']) ?>"><b><?= e($option['label']) ?></b></a> - <?= e($option['text']) ?></li>
        <?php endforeach; ?>
    </ul>

    <!-- Moedas -->
    <div class="header tc-section-head">Minhas Moedas</div>
    <ul class="list tc-cols">
        <?php if (count($coins ?? []) > 0): ?>
            <?php foreach ($coins as $coin): ?>
                <li>&raquo; <?= e($coin['name']) ?>: <span><?= e($coin['value']) ?></span></li>
            <?php endforeach; ?>
        <?php else: ?>
            <li>Nenhuma moeda disponível.</li>
        <?php endif; ?>
    </ul>

    <!-- Personagens -->
    <div class="header tc-section-head">Meus Personagens (<?= e(count($characters ?? [])) ?>)</div>

    <?php if (count($characters ?? []) > 0): ?>
        <table class="tc-table">
            <thead>
                <tr>
                    <th>Personagem</th>
                    <th>Classe</th>
                    <th class="text-right">Opções</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($characters as $character): ?>
                    <tr>
                        <td>
                            <span class="tc-char">
                                <img src="<?= e(avatar($character->Avatar)) ?>" alt="<?= e($character->Name) ?>" width="24" height="24" />
                                <b><?= e($character->Name) ?></b>
                            </span>
                        </td>
                        <td><?= e(config('character.classes')[$character->Class]['name']) ?></td>
                        <td class="text-right"><a href="<?= e(to('user.character.profile', ['name' => $character->Name])) ?>">[ Gerenciar ]</a></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <ul class="list tc-box">
            <li>Você ainda não possui personagens vinculados a esta conta.</li>
        </ul>
    <?php endif; ?>

</section>
