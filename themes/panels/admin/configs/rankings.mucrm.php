<?= view('panels.admin.components.title', ['title' => 'Configurações de Ranking']) ?>

<div class="p-6 space-y-6" x-data="{ currentTab: 'home' }">
    <?= view('panels.admin.components.alert-message') ?>

    <div class="border-b border-zinc-200">
        <nav class="flex gap-2 -mb-px">
            <button @click="currentTab = 'home'" :class="currentTab === 'home' ? 'border-zinc-950 text-zinc-950 bg-zinc-100/80 font-semibold' : 'border-transparent text-zinc-500 hover:text-zinc-800 hover:bg-zinc-50'" class="pb-3 pt-2 px-4 rounded-t-lg border-b-2 text-sm transition-all">
                Melhores (Home)
            </button>
            <button @click="currentTab = 'home_events'" :class="currentTab === 'home_events' ? 'border-zinc-950 text-zinc-950 bg-zinc-100/80 font-semibold' : 'border-transparent text-zinc-500 hover:text-zinc-800 hover:bg-zinc-50'" class="pb-3 pt-2 px-4 rounded-t-lg border-b-2 text-sm transition-all">
                Melhores Eventos (Home)
            </button>
            <button @click="currentTab = 'geral'" :class="currentTab === 'geral' ? 'border-zinc-950 text-zinc-950 bg-zinc-100/80 font-semibold' : 'border-transparent text-zinc-500 hover:text-zinc-800 hover:bg-zinc-50'" class="pb-3 pt-2 px-4 rounded-t-lg border-b-2 text-sm transition-all">
                Geral (Página Interna)
            </button>
        </nav>
    </div>


    <div x-show="currentTab === 'home'" class="bg-white rounded-xl border border-zinc-200 p-6 shadow-sm">
        <div class="mb-6">
            <h3 class="text-sm font-bold text-zinc-900">Rankings em Destaque (Home)</h3>
            <p class="text-xs text-zinc-500">Configure os mini-rankings rápidos exibidos na página inicial do site.</p>
        </div>

        <form action="<?= e(to('admin.config.rankings.update', ['scope' => 'home'])) ?>" method="POST" class="space-y-6"
            x-data="{ 
                  items: <?= e(json_encode(config('rankings.home_stats.rankings') ?? [])) ?>,
                  add_item() {
                      this.items.push({ title: '', table: '', column: '', tag: '' });
                      this.$nextTick(() => {
                        lucide.createIcons();
                      });
                  }
              }">
            <?= csrf() ?>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 bg-zinc-50/50 p-4 rounded-xl border border-zinc-200">
                <?= view('panels.admin.components.select', [
                    'label'       => 'Ativar Rankings na Home',
                    'model'       => 'enable',
                    'value'       => config('rankings.home_stats.enable') ? '1' : '0',
                    'options'     => ['1' => 'Sim', '0' => 'Não'],
                    'placeholder' => 'Selecione uma opção',
                ]) ?>
                <?= view('panels.admin.components.input', ['label' => 'Limite de Linhas (Top X)', 'model' => 'limit', 'value' => config('rankings.home_stats.limit'), 'placeholder' => '5']) ?>
                <?= view('panels.admin.components.select', [
                    'label'       => 'Estilo Visual',
                    'model'       => 'style',
                    'value'       => config('rankings.home_stats.style'),
                    'options'     => ['compact' => 'Compacto (Lista)', 'box' => 'Caixas Individuais', 'table' => 'Tabela Inteira'],
                    'placeholder' => 'Selecione um estilo',
                ]) ?>
            </div>

            <div class="space-y-3">
                <div class="flex justify-between items-center">
                    <span class="text-xs font-semibold uppercase tracking-wider text-zinc-400 block">Tabelas de Exibição</span>
                    <button type="button" @click="add_item()" class="bg-zinc-900 hover:bg-zinc-800 text-white text-xs font-medium px-3 py-1.5 rounded-md transition-all flex items-center gap-1">
                        <i data-lucide="plus" class="w-3.5 h-3.5"></i> Nova Tabela
                    </button>
                </div>

                <div class="border border-zinc-200 rounded-lg bg-white overflow-hidden divide-y divide-zinc-200 shadow-sm">
                    <template x-for="(item, index) in items" :key="index">
                        <div class="p-3 grid grid-cols-1 md:grid-cols-4 gap-3 items-end transition-colors hover:bg-zinc-50/40">
                            <div>
                                <label class="block text-[10px] font-bold text-zinc-400 uppercase mb-1">Título Exibido</label>
                                <input type="text" :name="'rankings['+index+'][title]'" x-model="item.title" class="w-full bg-white border border-zinc-200 text-zinc-900 text-xs rounded-md px-2.5 py-1.5 outline-none focus:border-zinc-900 focus:ring-1 focus:ring-zinc-900 transition-all" />
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-zinc-400 uppercase mb-1">Tabela DB</label>
                                <input type="text" :name="'rankings['+index+'][table]'" x-model="item.table" class="w-full bg-white border border-zinc-200 text-zinc-600 text-xs rounded-md px-2.5 py-1.5 outline-none focus:border-zinc-900 focus:ring-1 focus:ring-zinc-900 transition-all" />
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-zinc-400 uppercase mb-1">Coluna DB</label>
                                <input type="text" :name="'rankings['+index+'][column]'" x-model="item.column" class="w-full bg-white border border-zinc-200 text-zinc-600 text-xs rounded-md px-2.5 py-1.5 outline-none focus:border-zinc-900 focus:ring-1 focus:ring-zinc-900 transition-all" />
                            </div>
                            <div class="flex items-center gap-2">
                                <div class="flex-1">
                                    <label class="block text-[10px] font-bold text-zinc-400 uppercase mb-1">Tag (Abrev.)</label>
                                    <input type="text" :name="'rankings['+index+'][tag]'" x-model="item.tag" class="w-full bg-white border border-zinc-200 text-zinc-600 text-xs rounded-md px-2.5 py-1.5 text-center outline-none focus:border-zinc-900 focus:ring-1 focus:ring-zinc-900 transition-all" />
                                </div>
                                <button type="button" @click="items.splice(index, 1)" class="text-zinc-400 hover:text-red-600 p-1.5 rounded-md hover:bg-red-50 transition-colors h-[32px] w-[32px] flex items-center justify-center">
                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                </button>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            <div class="pt-4 border-t border-zinc-100 flex justify-end">
                <?= view('panels.admin.components.button-submit', ['title' => 'Salvar Ranking Home']) ?>
            </div>
        </form>
    </div>

    <div x-show="currentTab === 'home_events'" class="bg-white rounded-xl border border-zinc-200 p-6 shadow-sm">
        <div class="mb-6">
            <h3 class="text-sm font-bold text-zinc-900">Rankings Home (Eventos)</h3>
            <p class="text-xs text-zinc-500">Configure os mini-rankings rápidos exibidos na página inicial do site.</p>
        </div>

        <form action="<?= e(to('admin.config.rankings.update', ['scope' => 'home_events'])) ?>" method="POST" class="space-y-6"
            x-data="{ 
                  items: <?= e(json_encode(config('rankings.home_stats_events.rankings') ?? [])) ?>,
                  add_item() {
                      this.items.push({ title: '', table: '', column: '', tag: '' });
                      this.$nextTick(() => {
                        lucide.createIcons();
                      });
                  }
              }">
            <?= csrf() ?>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 bg-zinc-50/50 p-4 rounded-xl border border-zinc-200">
                <?= view('panels.admin.components.select', [
                    'label'       => 'Ativar Rankings na Home',
                    'model'       => 'enable',
                    'value'       => config('rankings.home_stats.enable') ? '1' : '0',
                    'options'     => ['1' => 'Sim', '0' => 'Não'],
                    'placeholder' => 'Selecione uma opção',
                ]) ?>
                <?= view('panels.admin.components.input', ['label' => 'Limite de Linhas (Top X)', 'model' => 'limit', 'value' => config('rankings.home_stats.limit'), 'placeholder' => '5']) ?>
                <?= view('panels.admin.components.select', [
                    'label'       => 'Estilo Visual',
                    'model'       => 'style',
                    'value'       => config('rankings.home_stats.style'),
                    'options'     => ['compact' => 'Compacto (Lista)', 'box' => 'Caixas Individuais', 'table' => 'Tabela Inteira'],
                    'placeholder' => 'Selecione um estilo',
                ]) ?>
            </div>

            <div class="space-y-3">
                <div class="flex justify-between items-center">
                    <span class="text-xs font-semibold uppercase tracking-wider text-zinc-400 block">Tabelas de Exibição</span>
                    <button type="button" @click="add_item()" class="bg-zinc-900 hover:bg-zinc-800 text-white text-xs font-medium px-3 py-1.5 rounded-md transition-all flex items-center gap-1">
                        <i data-lucide="plus" class="w-3.5 h-3.5"></i> Nova Tabela
                    </button>
                </div>

                <div class="border border-zinc-200 rounded-lg bg-white overflow-hidden divide-y divide-zinc-200 shadow-sm">
                    <template x-for="(item, index) in items" :key="index">
                        <div class="p-3 grid grid-cols-1 md:grid-cols-4 gap-3 items-end transition-colors hover:bg-zinc-50/40">
                            <div>
                                <label class="block text-[10px] font-bold text-zinc-400 uppercase mb-1">Título Exibido</label>
                                <input type="text" :name="'rankings['+index+'][title]'" x-model="item.title" class="w-full bg-white border border-zinc-200 text-zinc-900 text-xs rounded-md px-2.5 py-1.5 outline-none focus:border-zinc-900 focus:ring-1 focus:ring-zinc-900 transition-all" />
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-zinc-400 uppercase mb-1">Tabela DB</label>
                                <input type="text" :name="'rankings['+index+'][table]'" x-model="item.table" class="w-full bg-white border border-zinc-200 text-zinc-600 text-xs rounded-md px-2.5 py-1.5 outline-none focus:border-zinc-900 focus:ring-1 focus:ring-zinc-900 transition-all" />
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-zinc-400 uppercase mb-1">Coluna DB</label>
                                <input type="text" :name="'rankings['+index+'][column]'" x-model="item.column" class="w-full bg-white border border-zinc-200 text-zinc-600 text-xs rounded-md px-2.5 py-1.5 outline-none focus:border-zinc-900 focus:ring-1 focus:ring-zinc-900 transition-all" />
                            </div>
                            <div class="flex items-center gap-2">
                                <div class="flex-1">
                                    <label class="block text-[10px] font-bold text-zinc-400 uppercase mb-1">Tag (Abrev.)</label>
                                    <input type="text" :name="'rankings['+index+'][tag]'" x-model="item.tag" class="w-full bg-white border border-zinc-200 text-zinc-600 text-xs rounded-md px-2.5 py-1.5 text-center outline-none focus:border-zinc-900 focus:ring-1 focus:ring-zinc-900 transition-all" />
                                </div>
                                <button type="button" @click="items.splice(index, 1)" class="text-zinc-400 hover:text-red-600 p-1.5 rounded-md hover:bg-red-50 transition-colors h-[32px] w-[32px] flex items-center justify-center">
                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                </button>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            <div class="pt-4 border-t border-zinc-100 flex justify-end">
                <?= view('panels.admin.components.button-submit', ['title' => 'Salvar Ranking Home']) ?>
            </div>
        </form>
    </div>

    <div x-show="currentTab === 'geral'" class="bg-white rounded-xl border border-zinc-200 p-6 shadow-sm" x-cloak>
        <div class="mb-6">
            <h3 class="text-sm font-bold text-zinc-900">Rankings Gerais (Página Interna)</h3>
            <p class="text-xs text-zinc-500">Controle a estrutura completa de abas de rankings que os jogadores visitam na página interna.</p>
        </div>

        <form action="<?= e(to('admin.config.rankings.update', ['scope' => 'geral'])) ?>" method="POST" class="space-y-6"
            x-data="{ 
                  items: <?= e(json_encode(config('rankings.geral_stats.rankings') ?? [])) ?>,
                  add_item() {
                      this.items.push({ title: '', table: '', column: '', tag: '' });
                       this.$nextTick(() => {
                        lucide.createIcons();
                      });
                  }
              }">
            <?= csrf() ?>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 bg-zinc-50/50 p-4 rounded-xl border border-zinc-200">
                <?= view('panels.admin.components.select', [
                    'label'       => 'Ativar Página de Rankings',
                    'model'       => 'enable',
                    'value'       => config('rankings.geral_stats.enable') ? '1' : '0',
                    'options'     => ['1' => 'Sim', '0' => 'Não'],
                    'placeholder' => 'Selecione uma opção',
                ]) ?>
                <?= view('panels.admin.components.input', ['label' => 'Resultados por Página', 'model' => 'limit', 'value' => config('rankings.geral_stats.limit'), 'placeholder' => '25']) ?>
                <?= view('panels.admin.components.select', [
                    'label'       => 'Estilo Visual Geral',
                    'model'       => 'style',
                    'value'       => config('rankings.geral_stats.style'),
                    'options'     => ['box' => 'Caixas Individuais', 'table' => 'Tabela Inteira'],
                    'placeholder' => 'Selecione um estilo',
                ]) ?>
            </div>


            <div class="space-y-3">
                <div class="flex justify-between items-center">
                    <span class="text-xs font-semibold uppercase tracking-wider text-zinc-400 block">Abas e Mapeamentos Disponíveis</span>
                    <button type="button" @click="add_item()" class="bg-zinc-900 hover:bg-zinc-800 text-white text-xs font-medium px-3 py-1.5 rounded-md transition-all flex items-center gap-1">
                        <i data-lucide="plus" class="w-3.5 h-3.5"></i> Nova Categoria
                    </button>
                </div>

                <div class="border border-zinc-200 rounded-lg bg-white overflow-hidden divide-y divide-zinc-200 shadow-sm">
                    <template x-for="(item, index) in items" :key="index">
                        <div class="p-3 grid grid-cols-1 md:grid-cols-5 gap-3 items-end transition-colors hover:bg-zinc-50/40">
                            <div>
                                <label class="block text-[10px] font-bold text-zinc-400 uppercase mb-1">Título do Ranking</label>
                                <input type="text" :name="'rankings['+index+'][title]'" x-model="item.title" class="w-full bg-white border border-zinc-200 text-zinc-900 text-xs rounded-md px-2.5 py-1.5 outline-none focus:border-zinc-900 focus:ring-1 focus:ring-zinc-900 transition-all" />
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-zinc-400 uppercase mb-1">Tabela DB</label>
                                <input type="text" :name="'rankings['+index+'][table]'" x-model="item.table" class="w-full bg-white border border-zinc-200 text-zinc-600 text-xs rounded-md px-2.5 py-1.5 outline-none focus:border-zinc-900 focus:ring-1 focus:ring-zinc-900 transition-all" />
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-zinc-400 uppercase mb-1">Coluna DB</label>
                                <input type="text" :name="'rankings['+index+'][column]'" x-model="item.column" class="w-full bg-white border border-zinc-200 text-zinc-600 text-xs rounded-md px-2.5 py-1.5 outline-none focus:border-zinc-900 focus:ring-1 focus:ring-zinc-900 transition-all" />
                            </div>
                            <div class="flex items-center gap-2">
                                <div class="flex-1">
                                    <label class="block text-[10px] font-bold text-zinc-400 uppercase mb-1">Sufixo/Tag</label>
                                    <input type="text" :name="'rankings['+index+'][tag]'" x-model="item.tag" class="w-full bg-white border border-zinc-200 text-zinc-600 text-xs rounded-md px-2.5 py-1.5 text-center outline-none focus:border-zinc-900 focus:ring-1 focus:ring-zinc-900 transition-all" />
                                </div>
                                <button type="button" @click="items.splice(index, 1)" class="text-zinc-400 hover:text-red-600 p-1.5 rounded-md hover:bg-red-50 transition-colors h-[32px] w-[32px] flex items-center justify-center">
                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                </button>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            <div class="pt-4 border-t border-zinc-100 flex justify-end">
                <?= view('panels.admin.components.button-submit', ['title' => 'Salvar Ranking Geral']) ?>
            </div>
        </form>
    </div>
</div>