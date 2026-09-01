<?= view('panels.admin.components.title', ['title' => 'Configurações de Usuário']) ?>

<div class="p-6 space-y-6" x-data="{
        tab: 'coins',
        coins: <?= e(json_encode(array_values(config('user.coins') ?? []))) ?>,

        addCoin() {
            this.coins.push({
                name: '',
                table: '',
                column: ''
            });

            this.$nextTick(() => {
                lucide.createIcons();
            });
        },

        removeCoin(index) {
            this.coins.splice(index, 1);
        }
     }">
    <?= view('panels.admin.components.alert-message') ?>

    <div class="border-b border-zinc-200">
        <nav class="flex gap-2 -mb-px">
            <button @click="tab = 'coins'"
                :class="tab === 'coins' ? 'border-zinc-950 text-zinc-950 bg-zinc-100/80 font-semibold' : 'border-transparent text-zinc-500 hover:text-zinc-800 hover:bg-zinc-50'"
                class="pb-3 pt-2 px-4 rounded-t-lg border-b-2 text-sm transition-all">
                Mapeamento de Moedas
            </button>
            <button @click="tab = 'privileges'"
                :class="tab === 'privileges' ? 'border-zinc-950 text-zinc-950 bg-zinc-100/80 font-semibold' : 'border-transparent text-zinc-500 hover:text-zinc-800 hover:bg-zinc-50'"
                class="pb-3 pt-2 px-4 rounded-t-lg border-b-2 text-sm transition-all">
                Privilégios & Perfis
            </button>
            <button @click="tab = 'exchange'"
                :class="tab === 'exchange' ? 'border-zinc-950 text-zinc-950 bg-zinc-100/80 font-semibold' : 'border-transparent text-zinc-500 hover:text-zinc-800 hover:bg-zinc-50'"
                class="pb-3 pt-2 px-4 rounded-t-lg border-b-2 text-sm transition-all">
                Sistema de Trocas (Exchange)
            </button>
        </nav>
    </div>

    <div x-show="tab === 'coins'" class="bg-white rounded-xl border border-zinc-200 p-6 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h3 class="text-sm font-bold text-zinc-900">Configurações das Moedas Virtuais</h3>
                <p class="text-xs text-zinc-500">Mapeie as tabelas e colunas das moedas do banco de dados (SQL Server).
                </p>
            </div>

            <button type="button" @click="addCoin()"
                class="bg-zinc-900 hover:bg-zinc-800 text-white text-xs font-medium px-3 py-1.5 rounded-md transition-all flex items-center gap-1 shadow-sm">
                + Nova Moeda
            </button>
        </div>

        <form action="<?= e(to('admin.config.user.update', ['scope' => 'coins'])) ?>" method="POST" class="space-y-4">
            <?= csrf() ?>

            <div class="border border-zinc-200 rounded-lg bg-white overflow-hidden divide-y divide-zinc-200 shadow-sm">
                <template x-for="(coin, index) in coins" :key="index">
                    <div
                        class="p-3 grid grid-cols-1 md:grid-cols-4 gap-3 items-end transition-colors hover:bg-zinc-50/40">
                        <div>
                            <label class="block text-[10px] font-bold text-zinc-400 uppercase mb-1">Nome Exibido</label>
                            <input type="text" :name="'coins[' + index + '][name]'" x-model="coin.name"
                                class="w-full bg-white border border-zinc-200 text-zinc-900 text-xs rounded-md px-2.5 py-1.5 outline-none focus:border-zinc-900 focus:ring-1 focus:ring-zinc-900 transition-all" />
                        </div>

                        <div>
                            <label class="block text-[10px] font-bold text-zinc-400 uppercase mb-1">Tabela SQL</label>
                            <input type="text" :name="'coins[' + index + '][table]'" x-model="coin.table"
                                class="w-full bg-white border border-zinc-200 text-zinc-600 text-xs rounded-md px-2.5 py-1.5 outline-none focus:border-zinc-900 focus:ring-1 focus:ring-zinc-900 transition-all" />
                        </div>

                        <div>
                            <label class="block text-[10px] font-bold text-zinc-400 uppercase mb-1">Coluna SQL</label>
                            <input type="text" :name="'coins[' + index + '][column]'" x-model="coin.column"
                                class="w-full bg-white border border-zinc-200 text-zinc-600 text-xs rounded-md px-2.5 py-1.5 outline-none focus:border-zinc-900 focus:ring-1 focus:ring-zinc-900 transition-all" />
                        </div>

                        <div class="flex items-center gap-2">

                            <button type="button" @click="removeCoin(index)"
                                class="text-zinc-400 hover:text-red-600 p-1.5 rounded-md hover:bg-red-50 transition-colors h-[32px] w-[32px] flex items-center justify-center"
                                :class="coins.length <= 1 ? 'opacity-20 cursor-not-allowed' : ''"
                                :disabled="coins.length <= 1">
                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                            </button>
                        </div>
                    </div>
                </template>
            </div>

            <div class="pt-4 border-t border-zinc-100 flex justify-end">
                <?= view('panels.admin.components.button-submit', ['title' => 'Salvar Moedas']) ?>
            </div>
        </form>
    </div>

    <div x-show="tab === 'privileges'" class="bg-white rounded-xl border border-zinc-200 p-6 shadow-sm" x-cloak>
        <form action="<?= e(to('admin.config.user.update', ['scope' => 'privileges'])) ?>" method="POST"
            class="space-y-6">
            <?= csrf() ?>

            <div>
                <h3 class="text-sm font-bold text-zinc-900 mb-4">Privilégios e Comandos de Personagem</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <?php foreach (config('user.character.previlegy') ?? [] as $key => $prev): ?>
                    <div class="p-4 bg-zinc-50/50 border border-zinc-200 rounded-xl space-y-4">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold text-zinc-900 capitalize"><?= e($key) ?></span>
                            <label class="relative inline-flex items-center cursor-pointer select-none">
                                <input type="hidden" name="privileges[<?= e($key) ?>][active]" value="false">
                                <input type="checkbox" name="privileges[<?= e($key) ?>][active]" value="true" <?= e($prev['active'] ? 'checked' : '') ?> class="sr-only peer">
                                <div
                                    class="w-9 h-5 bg-zinc-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after<?= $content ?? '' ?>-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-zinc-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-zinc-950">
                                </div>
                            </label>
                        </div>
                        <?= view('panels.admin.components.select', [
                            'label'       => 'VIP Requerido',
                            'model'       => "privileges[{$key}][vip]",
                            'value'       => $prev['vip'],
                            'options'     => config('app.vip.types') ?? ['Free'],
                            'placeholder' => 'Selecione o VIP',
                        ]) ?>

                        <?php if ($key === 'nickname' && isset($prev['collect'])): ?>
                        <div class="bg-white border border-zinc-200 p-3 rounded-lg space-y-3 mt-2">
                            <div class="flex items-center justify-between border-b border-zinc-100 pb-2">
                                <span class="text-[10px] font-bold text-zinc-400 uppercase">Cobrar Alteração</span>
                                <label class="relative inline-flex items-center cursor-pointer select-none">
                                    <input type="hidden" name="privileges[nickname][collect][active]" value="false">
                                    <input type="checkbox" name="privileges[nickname][collect][active]" value="true" <?= e($prev['collect']['active'] ? 'checked' : '') ?> class="sr-only peer">
                                    <div
                                        class="w-9 h-5 bg-zinc-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after<?= $content ?? '' ?>-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-zinc-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-zinc-950">
                                    </div>
                                </label>
                            </div>
                            <div class="grid grid-cols-2 gap-2">
                                <?= view('panels.admin.components.select', [
                                    'label'       => 'Moeda Débito',
                                    'model'       => 'privileges[nickname][collect][coin]',
                                    'value'       => $prev['collect']['coin'],
                                    'options'     => array_column(config('user.coins') ?? [], 'name'),
                                    'placeholder' => 'Moeda',
                                ]) ?>
                                <?= view('panels.admin.components.input', ['label' => 'Preço', 'model' => 'privileges[nickname][collect][price]', 'value' => $prev['collect']['price'],
                                    'placeholder'                                  => '50']) ?>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <hr class="border-zinc-100">

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

                <div
                    class="p-4 border border-zinc-200 rounded-xl bg-white transition-all hover:border-zinc-300 hover:shadow-sm">
                    <div class="flex items-center justify-between">
                        <h3 class="text-sm font-bold text-zinc-900">Alterar Email</h3>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="alter_email" value="true" <?= e(config('user.alter_email', true)
                                ? 'checked' : '') ?> class="sr-only peer">
                            <div
                                class="w-9 h-5 bg-zinc-200 rounded-full peer peer-checked:after:translate-x-full after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-zinc-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-zinc-950">
                            </div>
                        </label>
                    </div>
                </div>

                <div
                    class="p-4 border border-zinc-200 rounded-xl bg-white transition-all hover:border-zinc-300 hover:shadow-sm">
                    <div class="flex items-center justify-between">
                        <h3 class="text-sm font-bold text-zinc-900">Alterar Senha</h3>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="alter_password" value="true" <?= e(config('user.alter_password',
                                true) ? 'checked' : '') ?> class="sr-only peer">
                            <div
                                class="w-9 h-5 bg-zinc-200 rounded-full peer peer-checked:after:translate-x-full after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-zinc-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-zinc-950">
                            </div>
                        </label>
                    </div>
                </div>

                <div
                    class="p-4 border border-zinc-200 rounded-xl bg-white transition-all hover:border-zinc-300 hover:shadow-sm">
                    <div class="flex items-center justify-between">
                        <h3 class="text-sm font-bold text-zinc-900">Alterar PersonalID</h3>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="alter_personalid" value="true" <?= e(config('user.alter_personalid', true) ? 'checked' : '') ?> class="sr-only peer">
                            <div
                                class="w-9 h-5 bg-zinc-200 rounded-full peer peer-checked:after:translate-x-full after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-zinc-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-zinc-950">
                            </div>
                        </label>
                    </div>
                </div>

            </div>

            <div>
                <h3 class="text-sm font-bold text-zinc-900 mb-1">Mapeamento de Colunas do Perfil</h3>
                <p class="text-xs text-zinc-500 mb-4">Indique os nomes exatos das colunas da tabela Character.</p>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <?php foreach (config('user.character.columns_profile') ?? [] as $key => $columnValue): ?>
                    <?= view('panels.admin.components.input', ['label' => 'Coluna: ' . strtoupper($key), 'model' => "columns[{$key}]", 'value' => $columnValue, 'placeholder' => $columnValue]) ?>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="pt-4 border-t border-zinc-100 flex justify-end">
                <?= view('panels.admin.components.button-submit', ['title' => 'Salvar Privilégios']) ?>
            </div>
        </form>
    </div>

    <div x-show="tab === 'exchange'" class="bg-white rounded-xl border border-zinc-200 p-6 shadow-sm" x-cloak>
        <div class="mb-4">
            <h3 class="text-sm font-bold text-zinc-900">Mecanismo do Exchange</h3>
            <p class="text-xs text-zinc-500">Permita que os jogadores troquem quantidades específicas de moedas entre si
                direto no site.</p>
        </div>
        <form action="<?= e(to('admin.config.user.update', ['scope' => 'exchange'])) ?>" method="POST" class="space-y-4">
            <?= csrf() ?>

            <div class="">
                <?= view('panels.admin.components.select', [
                    'label'       => 'Status do Módulo Exchange',
                    'model'       => 'active',
                    'value'       => config('user.exchange.active') ? '1' : '0',
                    'options'     => ['1' => 'Sim', '0' => 'Não'],
                    'placeholder' => 'Selecione uma opção',
                ]) ?>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-2">
                <?= view('panels.admin.components.select', [
                    'label'       => 'Moeda Cobrada (Descontar)',
                    'model'       => 'coin_discount',
                    'value'       => config('user.exchange.coin_discount'),
                    'options'     => array_column(config('user.coins') ?? [], 'name'),
                    'placeholder' => 'Selecione a moeda',
                ]) ?>
                <?= view('panels.admin.components.select', [
                    'label'       => 'Moeda Entregue (Receber)',
                    'model'       => 'coin_receive',
                    'value'       => config('user.exchange.coin_receive'),
                    'options'     => array_column(config('user.coins') ?? [], 'name'),
                    'placeholder' => 'Selecione a moeda',
                ]) ?>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-2">
                <?= view('panels.admin.components.input', ['label' => 'Quantidade Removida na Troca', 'model' => 'quantity_remove', 'value' => config('user.exchange.quantity_remove'), 'placeholder' => '1']) ?>
                <?= view('panels.admin.components.input', ['label' => 'Quantidade Entregue na Troca', 'model' => 'quantity_receive', 'value' => config('user.exchange.quantity_receive'), 'placeholder' => '1']) ?>
            </div>

            <div class="pt-4 border-t border-zinc-100 flex justify-end">
                <?= view('panels.admin.components.button-submit', ['title' => 'Salvar Trocas']) ?>
            </div>
        </form>
    </div>
</div>