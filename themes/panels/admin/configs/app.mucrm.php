<?= view('panels.admin._components.title', ['title' => 'Configurações do Site']) ?>

<div class="p-6 space-y-6" x-data="{ tab: 'system' }">
    <?= view('panels.admin._components.alert-message') ?>

    <div class="border-b border-zinc-200">
        <nav class="flex flex-wrap gap-2 -mb-px">
            <button @click="tab = 'system'" :class="tab === 'system' ? 'border-zinc-950 text-zinc-950 bg-zinc-100/80 font-semibold' : 'border-transparent text-zinc-500 hover:text-zinc-800 hover:bg-zinc-50'" class="whitespace-nowrap pb-3 pt-2 px-3 rounded-t-lg border-b-2 text-sm transition-all">
                Configurações do Sistema
            </button>

            <button @click="tab = 'server'" :class="tab === 'server' ? 'border-zinc-950 text-zinc-950 bg-zinc-100/80 font-semibold' : 'border-transparent text-zinc-500 hover:text-zinc-800 hover:bg-zinc-50'" class="whitespace-nowrap pb-3 pt-2 px-3 rounded-t-lg border-b-2 text-sm transition-all">
                Configurações do Servidor
            </button>

            <button @click="tab = 'register'" :class="tab === 'register' ? 'border-zinc-950 text-zinc-950 bg-zinc-100/80 font-semibold' : 'border-transparent text-zinc-500 hover:text-zinc-800 hover:bg-zinc-50'" class="whitespace-nowrap pb-3 pt-2 px-3 rounded-t-lg border-b-2 text-sm transition-all">
                Configurações de Cadastro
            </button>

            <button @click="tab = 'vips'" :class="tab === 'vips' ? 'border-zinc-950 text-zinc-950 bg-zinc-100/80 font-semibold' : 'border-transparent text-zinc-500 hover:text-zinc-800 hover:bg-zinc-50'" class="whitespace-nowrap pb-3 pt-2 px-3 rounded-t-lg border-b-2 text-sm transition-all">
                Configurações de VIPs
            </button>

            <button @click="tab = 'castle'" :class="tab === 'castle' ? 'border-zinc-950 text-zinc-950 bg-zinc-100/80 font-semibold' : 'border-transparent text-zinc-500 hover:text-zinc-800 hover:bg-zinc-50'" class="whitespace-nowrap pb-3 pt-2 px-3 rounded-t-lg border-b-2 text-sm transition-all">
                Configurações Castle Siege
            </button>

            <button @click="tab = 'donate'" :class="tab === 'donate' ? 'border-zinc-950 text-zinc-950 bg-zinc-100/80 font-semibold' : 'border-transparent text-zinc-500 hover:text-zinc-800 hover:bg-zinc-50'" class="whitespace-nowrap pb-3 pt-2 px-3 rounded-t-lg border-b-2 text-sm transition-all">
                Configurações de Doação
            </button>
        </nav>
    </div>

    <div x-show="tab === 'system'" class="bg-white  rounded border border-zinc-200 p-6 shadow-sm space-y-8">

        <form action="<?= e(to('admin.config.website.update', ['scope' => 'system'])) ?>" method="POST" class="space-y-6">
            <?= csrf() ?>

            <div>
                <div class="mb-4">
                    <h3 class="font-medium text-zinc-900 text-sm">Segurança do Painel</h3>
                    <p class="text-xs text-zinc-500">Gerencie as credenciais mestre de acesso administrativo.</p>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <?= view('panels.admin._components.input', ['label' => 'Usuário do Admin', 'model' => 'admin_username', 'value' => config('app.admin.username'), 'placeholder' => 'admin']) ?>
                    <?= view('panels.admin._components.input', ['label' => 'Senha do Admin', 'model' => 'admin_password', 'value' => config('app.admin.password'), 'placeholder' => '****']) ?>
                </div>
            </div>

            <hr class="border-zinc-100">

            <div>
                <div class="mb-4">
                    <h3 class="font-medium text-zinc-900 text-sm">Status do Servidor</h3>
                    <p class="text-xs text-zinc-500">Gerencie o status do servidor e o modo debug.</p>
                </div>
                <div class="grid grid-cols-1 gap-4">
                    <?= view('panels.admin._components.select', [
                        'label' => 'Status do Servidor',
                        'model' => 'server_status',
                        'value' => config('app.server.status'),
                        'placeholder' => 'Selecione uma opção',
                        'options' => ['1' => 'Online', '0' => 'Offline']
                    ]) ?>
                </div>
            </div>

            <hr class="border-zinc-100">

            <div>
                <div class="mb-4">
                    <h3 class="font-medium text-zinc-900 text-sm">Configurações do Sistema</h3>
                    <p class="text-xs text-zinc-500">Gerencie chaves, temas ativos e ambiente do framework.</p>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <?= view('panels.admin._components.input', ['label' => 'Tema Ativo', 'model' => 'theme', 'value' => config('system.theme'), 'placeholder' => 'default']) ?>
                    <?= view('panels.admin._components.select', ['label' => 'Ambiente (Environment)', 'model' => 'environment', 'value' => config('system.environment'), 'placeholder' => 'Selecione aqui', 'options' => ['local' => 'Local', 'production' => 'Produção']]) ?>
                    <?= view('panels.admin._components.input', ['label' => 'Fuso Horário (Timezone)', 'model' => 'timestamp', 'value' => config('system.timestamp'), 'placeholder' => 'America/Sao_Paulo']) ?>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                    <?= view('panels.admin._components.input', ['label' => 'Chave de Licença Master', 'model' => 'master_key', 'value' => config('system.license.master_key'), 'placeholder' => 'mucrm-key-...']) ?>

                    <div class="flex items-center justify-between p-3 bg-zinc-50 border border-zinc-200 rounded">
                        <div class="flex flex-col">
                            <span class="text-xs font-bold text-zinc-900">Modo Debug</span>
                            <span class="text-[10px] text-zinc-500">Exibir erros detalhados do sistema (Apenas para desenvolvimento).</span>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer select-none">
                            <input type="hidden" name="debug" value="false">
                            <input type="checkbox" name="debug" value="true" <?= e(config('system.debug') ? 'checked' : '') ?> class="sr-only peer">
                            <div class="w-9 h-5 bg-zinc-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-zinc-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-zinc-950"></div>
                        </label>
                    </div>
                </div>
            </div>

            <hr class="border-zinc-100">

            <div>
                <div class="mb-4">
                    <h3 class="font-medium text-zinc-900 text-sm">Configuração de E-mail (SMTP)</h3>
                    <p class="text-xs text-zinc-500">Credenciais para envios automáticos de recuperação de senha e cadastros.</p>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div class="md:col-span-2">
                        <?= view('panels.admin._components.input', ['label' => 'Host SMTP', 'model' => 'mail_host', 'value' => config('system.mail.host'), 'placeholder' => 'smtp.mailtrap.io']) ?>
                    </div>
                    <div>
                        <?= view('panels.admin._components.input', ['label' => 'Mailer', 'model' => 'mail_mailer', 'value' => config('system.mail.mailer'), 'placeholder' => 'smtp']) ?>
                    </div>
                    <div>
                        <?= view('panels.admin._components.input', ['label' => 'Porta', 'model' => 'mail_port', 'value' => config('system.mail.port'), 'placeholder' => '2525']) ?>
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                    <?= view('panels.admin._components.input', ['label' => 'Usuário SMTP', 'model' => 'mail_username', 'value' => config('system.mail.username'), 'placeholder' => 'user_key']) ?>
                    <?= view('panels.admin._components.input', ['label' => 'Senha SMTP', 'model' => 'mail_password', 'value' => config('system.mail.password'), 'placeholder' => 'password_key']) ?>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                    <?= view('panels.admin._components.input', ['label' => 'E-mail Remetente (From)', 'model' => 'mail_from_address', 'value' => config('system.mail.from.address'), 'placeholder' => 'noreply@seusite.com']) ?>
                    <?= view('panels.admin._components.input', ['label' => 'Nome do Remetente', 'model' => 'mail_from_name', 'value' => config('system.mail.from.name'), 'placeholder' => 'MUCRM Admin']) ?>
                </div>
            </div>

            <div class="pt-4 border-t border-zinc-100 flex justify-end">
                <?= view('panels.admin._components.button-submit', ['title' => 'Salvar Configurações Mestre']) ?>
            </div>
        </form>

    </div>

    <div x-show="tab === 'server'" class="bg-white  rounded border border-zinc-200 p-6 shadow-sm" x-cloak>
        <div class="mb-4">
            <h3 class="font-medium text-zinc-900">Dados Técnicos do Servidor</h3>
            <p class="text-xs text-zinc-500">Informações estruturais que serão exibidas em tempo real no site.</p>
        </div>
        <form action="<?= e(to('admin.config.website.update', ['scope' => 'server'])) ?>" method="POST" class="space-y-4">
            <?= csrf() ?>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <?= view('panels.admin._components.input', ['label' => 'Nome do Servidor', 'model' => 'server_name', 'value' => config('app.server.name'), 'placeholder' => 'MUCRM']) ?>
                <?= view('panels.admin._components.input', ['label' => 'Versão', 'model' => 'server_version', 'value' => config('app.server.version'), 'placeholder' => 'S6 Ep3']) ?>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-2">
                <?= view('panels.admin._components.input', ['label' => 'Experiência', 'model' => 'server_experience', 'value' => config('app.server.experience'), 'placeholder' => '1000x']) ?>
                <?= view('panels.admin._components.input', ['label' => 'Bug Bless Command', 'model' => 'server_bug_bless', 'value' => config('app.server.bug_bless'), 'placeholder' => '/zen']) ?>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-2">
                <?= view('panels.admin._components.input', ['label' => 'Pontos Máximos (Max Points)', 'model' => 'server_max_points', 'value' => config('app.server.max_points'), 'placeholder' => '32767']) ?>
                <?= view('panels.admin._components.input', ['label' => 'Level Máximo', 'model' => 'server_max_level', 'value' => config('app.server.max_level'), 'placeholder' => '400']) ?>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-2">
                <?= view('panels.admin._components.input', ['label' => 'Tipo de Reset', 'model' => 'server_type_reset', 'value' => config('app.server.type_reset'), 'placeholder' => 'Tipo de Reset']) ?>
                <?= view('panels.admin._components.select', ['label' => 'Definir versão do DBVersion', 'model' => 'db_version', 'value' => config('webshop.db_version'), 'options' => ['1' => '1', '2' => '2 ou 3'], 'placeholder' => 'DBVersion']) ?>
            </div>

            <div class="pt-4 border-t border-zinc-100 flex justify-end">
                <?= view('panels.admin._components.button-submit', ['title' => 'Salvar Servidor']) ?>
            </div>
        </form>
    </div>

    <div x-show="tab === 'register'" class="bg-white  rounded border border-zinc-200 p-6 shadow-sm" x-cloak>
        <div class="mb-4">
            <h3 class="font-medium text-zinc-900">Regras de Novos Usuários</h3>
            <p class="text-xs text-zinc-500">Gerencie validações e premiações de boas-vindas para novos jogadores.</p>
        </div>
        <form action="<?= e(to('admin.config.website.update', ['scope' => 'register'])) ?>" method="POST" class="space-y-4">
            <?= csrf() ?>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <?= view('panels.admin._components.select', [
                    'label'       => 'Curr_info (Ativar se for servidor 97d+99I)',
                    'model'       => 'curr_info_active',
                    'value'       => config('app.curr_info') ? '1' : '0',
                    'options'     => ['1' => 'Sim', '0' => 'Não'],
                    'placeholder' => 'Selecione uma opção',
                ]) ?>
                <?= view('panels.admin._components.select', [
                    'label'       => 'Ativar Bônus de Cadastro',
                    'model'       => 'bonus_active',
                    'value'       => config('app.sign_up_bonus.active') ? '1' : '0',
                    'options'     => ['1' => 'Sim', '0' => 'Não'],
                    'placeholder' => 'Selecione uma opção',
                ]) ?>
            </div>

            <div class="bg-zinc-50/50 rounded p-4 border border-zinc-150 space-y-4">
                <span class="text-xs font-semibold uppercase tracking-wider text-zinc-400 block">Premiação do Bônus</span>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <?= view('panels.admin._components.input', ['label' => 'Dias de Bônus VIP', 'model' => 'bonus_time', 'value' => config('app.sign_up_bonus.time'), 'placeholder' => '3']) ?>
                    <?= view('panels.admin._components.select', [
                        'label'       => 'Nível/Tipo de VIP do Bônus',
                        'model'       => 'bonus_vip_type',
                        'value'       => config('app.sign_up_bonus.vip_type'),
                        'options'     => config('app.vip.types'),
                        'placeholder' => 'Selecione o VIP',
                    ]) ?>
                </div>
            </div>

            <div class="pt-4 border-t border-zinc-100 flex justify-end">
                <?= view('panels.admin._components.button-submit', ['title' => 'Salvar Cadastro']) ?>
            </div>
        </form>
    </div>

    <div x-show="tab === 'vips'" class="bg-white  rounded border border-zinc-200 p-6 shadow-sm" x-cloak>
        <div class="mb-4">
            <h3 class="font-medium text-zinc-900">Infraestrutura VIP</h3>
            <p class="text-xs text-zinc-500">Sincronize as tabelas do banco de dados e os nomes dos planos de assinatura.</p>
        </div>
        <form action="<?= e(to('admin.config.website.update', ['scope' => 'vips'])) ?>" method="POST" class="space-y-6"
            x-data="{ 
            vips: <?= e(json_encode(is_array(config('app.vip.types')) ? array_values(config('app.vip.types')) : ['Free'])) ?>,
            newVip: '',
            addVip() {
                if (this.newVip.trim() !== '') {
                    this.vips.push(this.newVip.trim());
                    this.newVip = '';
                }
            },
            removeVip(index) {
                if (this.vips.length > 1) {
                    this.vips.splice(index, 1);
                }
            }
        }">
            <?= csrf() ?>

            <div class="max-w-md">
                <?= view('panels.admin._components.input', ['label' => 'Coluna VIP na Database (SQL)', 'model' => 'vip_column', 'value' => config('app.vip.column'), 'placeholder' => 'vip']) ?>
            </div>

            <hr class="border-zinc-100">

            <div class="space-y-3">
                <div>
                    <label class="block text-xs font-semibold text-zinc-700 uppercase tracking-wider">Níveis de VIP do Servidor</label>
                    <p class="text-zinc-500 text-xs mt-0.5">Os IDs são vinculados automaticamente seguindo a ordem de índice (0 = Primeiro plano padrão). Você pode editar os nomes diretamente nos campos abaixo.</p>
                </div>

                <!-- Lista Organizada com Inputs Editáveis -->
                <div class="border border-zinc-200 rounded divide-y divide-zinc-100 max-w-xl bg-white shadow-sm overflow-hidden">
                    <template x-for="(vip, index) in vips" :key="index">
                        <div class="flex items-center justify-between p-2.5 transition-colors hover:bg-zinc-50/50">
                            <div class="flex items-center gap-4 flex-1 mr-4">
                                <!-- Badge do ID -->
                                <span class="w-7 h-7  rounded bg-zinc-100 flex items-center justify-center text-zinc-600 text-xs font-bold border border-zinc-200 shrink-0" x-text='index'></span>

                                <!-- Input Editável em tempo real conectado com o array e enviado ao PHP -->
                                <input type="text"
                                    name="vip_types[]"
                                    x-model="vips[index]"
                                    class="w-full bg-transparent text-zinc-900 text-sm font-medium border-0 border-b border-transparent hover:border-zinc-200 focus:border-zinc-900 focus:ring-0 py-1 px-0 outline-none transition-all" />
                            </div>

                            <!-- Botão de Remover Linha -->
                            <button type="button" @click="removeVip(index)"
                                class="group/btn relative text-zinc-400 p-1.5  rounded transition-colors shrink-0"
                                :class="index === 0 ? 'opacity-20 cursor-not-allowed' : 'hover:text-red-600 hover:bg-red-50'"
                                :disabled="index === 0">
                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                                <?= view('panels.admin._components.btn-tooltip', ['label' => 'Deletar', 'variant' => 'danger']) ?>
                            </button>
                        </div>
                    </template>
                </div>

                <!-- Adicionar Novo VIP -->
                <div class="flex items-center gap-2 max-w-xl pt-2">
                    <div class="flex-1">
                        <input type="text" x-model="newVip" @keydown.enter.prevent="addVip()" placeholder="Ex: VIP Gold, VIP Platinum..."
                            class="w-full bg-white border border-zinc-200 text-zinc-900 text-xs  rounded px-3 py-2 outline-none focus:border-zinc-900 focus:ring-1 focus:ring-zinc-900 transition-all placeholder:text-zinc-400 h-[34px]" />
                    </div>
                    <button type="button" @click="addVip()" class="bg-zinc-900 hover:bg-zinc-800 text-white text-xs font-medium px-4 py-2  rounded transition-colors flex items-center gap-1.5 h-[34px]">
                        <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                        Adicionar
                    </button>
                </div>
            </div>

            <div class="pt-4 border-t border-zinc-100 flex justify-end">
                <?= view('panels.admin._components.button-submit', ['title' => 'Salvar VIPs']) ?>
            </div>
        </form>
    </div>

    <div x-show="tab === 'castle'" class="bg-white  rounded border border-zinc-200 p-6 shadow-sm" x-cloak>
        <div class="mb-4">
            <h3 class="font-medium text-zinc-900">Agendamento de Castle Siege</h3>
            <p class="text-xs text-zinc-500">Defina o status e o cronômetro do principal evento de PvP do jogo.</p>
        </div>
        <form action="<?= e(to('admin.config.website.update', ['scope' => 'castle'])) ?>" method="POST" class="space-y-4">
            <?= csrf() ?>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <?= view('panels.admin._components.select', [
                    'label'       => 'Status do Evento',
                    'model'       => 'castle_siege_active',
                    'value'       => config('app.castle_siege.active') ? '1' : '0',
                    'options'     => ['1' => 'Sim', '0' => 'Não'],
                    'placeholder' => 'Selecione uma opção',
                ]) ?>
                <?= view('panels.admin._components.input', ['label' => 'Cronograma da Próxima Batalha', 'model' => 'castle_siege_next_battle', 'value' => config('app.castle_siege.next_battle'), 'placeholder' => 'Domingo às 21:00']) ?>
            </div>

            <div class="pt-4 border-t border-zinc-100 flex justify-end">
                <?= view('panels.admin._components.button-submit', ['title' => 'Salvar Castle Siege']) ?>
            </div>
        </form>
    </div>

    <div x-show="tab === 'donate'" class="bg-white  rounded border border-zinc-200 p-6 shadow-sm" x-cloak>
        <div class="mb-4">
            <h3 class="font-medium text-zinc-900">Configuração de Gateway & Doações</h3>
            <p class="text-xs text-zinc-500">Defina o token de autenticação de pagamentos automáticos e a moeda padrão que os jogadores receberão.</p>
        </div>

        <form action="<?= e(to('admin.config.website.update', ['scope' => 'donate'])) ?>" method="POST" class="space-y-4">
            <?= csrf() ?>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <?= view('panels.admin._components.select', [
                    'label'       => 'Moeda Principal de Doação',
                    'model'       => 'coin',
                    'value'       => config('user.donation.coin'),
                    'options'     => array_column(config('user.coins') ?? [], 'name'),
                    'placeholder' => 'Selecione a moeda',
                ]) ?>

                <?= view('panels.admin._components.input', [
                    'label'       => 'Production Access Token (Mercado Pago)',
                    'model'       => 'mp_token',
                    'value'       => config('user.donation.mp_token'),
                    'placeholder' => 'APP_USR-...',
                ]) ?>
            </div>

            <div class="pt-4 border-t border-zinc-100 flex justify-end">
                <?= view('panels.admin._components.button-submit', ['title' => 'Salvar Configurações']) ?>
            </div>
        </form>
    </div>
</div>