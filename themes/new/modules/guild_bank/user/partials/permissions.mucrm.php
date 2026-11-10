<?php
$keys = \MUCRM\modules\guild_bank\models\guild_bank_permission::permission_keys();
$labels = [
    'can_deposit_item'   => 'Depositar item no baú',
    'can_withdraw_item'  => 'Retirar item do baú',
    'can_deposit_jewel'  => 'Depositar joia',
    'can_withdraw_jewel' => 'Retirar joia',
];

$members = \MUCRM\modules\account\models\character::select('Character.Name')
    ->join('GuildMember', 'GuildMember.Name', '=', 'Character.Name')
    ->where('GuildMember.G_Name', $ctx->guildName)
    ->order_by('Character.Name', 'asc')
    ->get();

$byChar = [];
$permsMap = [];
foreach ($memberPerms as $row) {
    $byChar[$row->character_name] = $row;
    $flags = [];
    foreach ($keys as $k) {
        $flags[$k] = !empty($row->{$k});
    }
    $permsMap[$row->character_name] = $flags;
}
?>
<div class="space-y-4"
    x-data="{
        char: '',
        perms: <?= e(json_encode($permsMap, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE)) ?>,
        flags: { can_deposit_item: false, can_withdraw_item: false, can_deposit_jewel: false, can_withdraw_jewel: false },
        pick(name) {
            this.char = name;
            const cur = this.perms[name] || {};
            this.flags = {
                can_deposit_item: !!cur.can_deposit_item,
                can_withdraw_item: !!cur.can_withdraw_item,
                can_deposit_jewel: !!cur.can_deposit_jewel,
                can_withdraw_jewel: !!cur.can_withdraw_jewel,
            };
        }
    }">
    <p class="text-xs text-zinc-500">
        Guild Master tem tudo. <span class="text-zinc-300">Saldo:</span> qualquer membro deposita (moedas liberadas pelo admin).
        <span class="text-zinc-300">Itens/joias:</span> só quem você liberar abaixo.
    </p>

    <form method="POST" action="<?= e(to('plugins.guild_bank.permissions')) ?>" class="rounded border border-zinc-800 p-3 space-y-3">
        <?= csrf() ?>
        <div>
            <label class="text-[10px] uppercase text-zinc-500">Personagem membro</label>
            <select name="character_name" x-model="char" @change="pick(char)"
                class="w-full bg-zinc-900 border border-zinc-700 rounded px-2 py-1.5 text-sm text-zinc-100" required>
                <option value="">Selecione...</option>
                <?php foreach ($members as $m): ?>
                    <option value="<?= e($m->Name) ?>"><?= e($m->Name) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
            <?php foreach ($keys as $key): ?>
                <label class="flex items-center gap-2 text-xs text-zinc-300">
                    <input type="checkbox" name="flags[<?= e($key) ?>]" value="1"
                        class="rounded border-zinc-600"
                        x-model="flags.<?= e($key) ?>" />
                    <?= e($labels[$key] ?? $key) ?>
                </label>
            <?php endforeach; ?>
        </div>
        <p class="text-[10px] text-zinc-600">Desmarque tudo e salve para remover as liberações do personagem.</p>
        <button class="px-3 py-2 rounded bg-blue-800 text-white text-sm font-semibold">Salvar permissões</button>
    </form>

    <?php if (count($byChar) > 0): ?>
        <div class="space-y-2">
            <p class="text-[10px] uppercase text-zinc-500 font-bold tracking-wider">Já configurados</p>
            <?php foreach ($byChar as $name => $row): ?>
                <button type="button" @click="pick('<?= e($name) ?>')"
                    class="w-full text-left rounded border border-zinc-800 p-2 text-xs text-zinc-400 hover:border-zinc-600 hover:bg-zinc-900/50">
                    <span class="text-zinc-200 font-semibold"><?= e($name) ?></span>
                    —
                    <?php
                    $on = [];
                    foreach ($keys as $k) {
                        if ($row->{$k}) {
                            $on[] = $labels[$k] ?? $k;
                        }
                    }
                    echo e(implode(', ', $on) ?: 'sem liberação de item/joia');
                    ?>
                </button>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
