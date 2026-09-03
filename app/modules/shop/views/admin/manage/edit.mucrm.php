<?= view('panels.admin._components.title', ['title' => 'Editar Item ' . $item->name]) ?>

<!-- Centralizado o controle do modal e formulários no escopo do Alpine -->
<div class="p-4 space-y-6" x-data="{ currentTab: 'geral', deleteModal: false, formToSubmit: null }">
    
    <!-- Cabeçalho de Ações Principais -->
    <div class="flex items-center justify-between flex-wrap gap-4">
        <div class="flex items-center gap-3">
            <?= view('panels.admin._components.button-action', ['route' => 'admin.shoppings.items', 'label' => 'Voltar', 'icon' => 'arrow-left']) ?>
            
            <button type="button" 
                @click="formToSubmit = $refs.deleteForm; deleteModal = true"
                class="flex items-center gap-2 px-4 py-2.5 bg-red-500 hover:bg-red-600 active:bg-red-700 text-white font-semibold text-sm rounded transition-all cursor-pointer shadow-sm shadow-red-500/10">
                <i data-lucide="trash-2" class="w-4 h-4"></i> 
                Excluir Item
            </button>
        </div>

        <!-- Preview da Imagem do Item -->
        <div class="relative w-16 h-16  rounded p-2 bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 object-contain shadow-sm flex items-center justify-center transition-transform duration-300 hover:scale-105">
            <img src="<?= e(item_image($item->image)) ?>" alt="<?= e($item->name) ?>" class="max-w-full max-h-full object-contain" />
        </div>
    </div>

    <!-- Banner Informativo / Alerta sobre Exclusão de Forma Elegante -->
    <div class="flex items-start gap-3 p-4 bg-amber-50 dark:bg-amber-950/20 border border-amber-200 dark:border-amber-900/50 rounded-2xl">
        <i data-lucide="info" class="w-5 h-5 text-amber-600 dark:text-amber-400 shrink-0 mt-0.5"></i>
        <p class="text-xs text-amber-800 dark:text-amber-300 leading-relaxed">
            <span class="font-bold uppercase tracking-wide block mb-0.5">Aviso Importante:</span>
            Ao excluir o item, você precisa estar ciente de que nenhum shopping poderá estar utilizando-o, caso contrário, o sistema falhará ao tentar entregar este item aos jogadores.
        </p>
    </div>

    <?= view('panels.admin._components.alert-message') ?>

    <div class="flex flex-wrap gap-1 border-b border-zinc-200 dark:border-zinc-800 pb-px">
        <button type="button" @click="currentTab = 'geral'"
            :class="currentTab === 'geral' ? 'border-zinc-900 text-zinc-900 dark:border-zinc-200 dark:text-zinc-100 font-bold bg-zinc-100/50 dark:bg-zinc-900/50' : 'border-transparent text-zinc-500 hover:text-zinc-800 dark:text-zinc-400 dark:hover:text-zinc-200'"
            class="px-4 py-2.5 text-xs uppercase tracking-wider border-b-2 transition-all rounded-t-xl cursor-pointer">
            Dados Gerais
        </button>
        <button type="button" @click="currentTab = 'atributos'"
            :class="currentTab === 'atributos' ? 'border-zinc-900 text-zinc-900 dark:border-zinc-200 dark:text-zinc-100 font-bold bg-zinc-100/50 dark:bg-zinc-900/50' : 'border-transparent text-zinc-500 hover:text-zinc-800 dark:text-zinc-400 dark:hover:text-zinc-200'"
            class="px-4 py-2.5 text-xs uppercase tracking-wider border-b-2 transition-all rounded-t-xl cursor-pointer">
            Atributos
        </button>
        <button type="button" @click="currentTab = 'requerimentos'"
            :class="currentTab === 'requerimentos' ? 'border-zinc-900 text-zinc-900 dark:border-zinc-200 dark:text-zinc-100 font-bold bg-zinc-100/50 dark:bg-zinc-900/50' : 'border-transparent text-zinc-500 hover:text-zinc-800 dark:text-zinc-400 dark:hover:text-zinc-200'"
            class="px-4 py-2.5 text-xs uppercase tracking-wider border-b-2 transition-all rounded-t-xl cursor-pointer">
            Requerimentos
        </button>
        <button type="button" @click="currentTab = 'classes'"
            :class="currentTab === 'classes' ? 'border-zinc-900 text-zinc-900 dark:border-zinc-200 dark:text-zinc-100 font-bold bg-zinc-100/50 dark:bg-zinc-900/50' : 'border-transparent text-zinc-500 hover:text-zinc-800 dark:text-zinc-400 dark:hover:text-zinc-200'"
            class="px-4 py-2.5 text-xs uppercase tracking-wider border-b-2 transition-all rounded-t-xl cursor-pointer">
            Classes (DW, DK...)
        </button>
    </div>

    <form action="<?= e(to('admin.shoppings.item.update', ['item' => $item->id])) ?>" method="POST" enctype="multipart/form-data" class="space-y-6">
        <?= method('PUT') ?>
        <?= csrf() ?>

       <div x-show="currentTab === 'geral'" class="space-y-4 p-5 bg-zinc-50/50 dark:bg-zinc-900/10 border border-zinc-200 dark:border-zinc-800 rounded-2xl">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <?= view('panels.admin._components.input', ['label' => 'Nome', 'model' => 'name', 'placeholder' => 'Nome', 'value' => $item->name]) ?>
                <?= view('panels.admin._components.input', ['type' => 'file', 'label' => 'Imagem', 'model' => 'image', 'placeholder' => 'Nome', 'value' => $item->name]) ?>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4">
                <?= view('panels.admin._components.input', ['label' => 'Seção', 'model' => 'section', 'placeholder' => 'Descrição', 'value' => $item->section]) ?>
                <?= view('panels.admin._components.input', ['label' => 'Index', 'model' => 'id_item', 'placeholder' => 'Descrição', 'value' => $item->id_item]) ?>
                <?= view('panels.admin._components.input', ['label' => 'Largura', 'model' => 'x', 'placeholder' => 'Descrição', 'value' => $item->x]) ?>
                <?= view('panels.admin._components.input', ['label' => 'Altura', 'model' => 'y', 'placeholder' => 'Descrição', 'value' => $item->y]) ?>
            </div>
        </div>

        <div x-show="currentTab === 'atributos'" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 p-5 bg-zinc-50/50 dark:bg-zinc-900/10 border border-zinc-200 dark:border-zinc-800 rounded-2xl" style="display: none;">
            <?= view('panels.admin._components.input', ['placeholder' => 'Defensa', 'label' => 'Defensa', 'model' => 'defense', 'value' => $item->defense]) ?>
            <?= view('panels.admin._components.input', ['placeholder' => 'Velocidade de Ataque', 'label' => 'Velocidade de Ataque', 'model' => 'attackspeed', 'value' => $item->attackspeed]) ?>
            <?= view('panels.admin._components.input', ['placeholder' => 'Dano Mínimo', 'label' => 'Dano Mínimo', 'model' => 'damage_min', 'value' => $item->damage_min]) ?>
            <?= view('panels.admin._components.input', ['placeholder' => 'Dano Máximo', 'label' => 'Dano Máximo', 'model' => 'damage_max', 'value' => $item->damage_max]) ?>
            <?= view('panels.admin._components.input', ['placeholder' => 'Durabilidade', 'label' => 'Durabilidade', 'model' => 'durability', 'value' => $item->durability]) ?>
            <?= view('panels.admin._components.input', ['placeholder' => 'Use Level', 'label' => 'Use Level', 'model' => 'use_level', 'value' => $item->use_level]) ?>
        </div>

        <div x-show="currentTab === 'requerimentos'" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 p-5 bg-zinc-50/50 dark:bg-zinc-900/10 border border-zinc-200 dark:border-zinc-800 rounded-2xl" style="display: none;">
            <?= view('panels.admin._components.input', ['placeholder' => 'Força Requerida', 'label' => 'Força Requerida', 'model' => 'req_strength', 'value' => $item->req_strength]) ?>
            <?= view('panels.admin._components.input', ['placeholder' => 'Agilidade Requerida', 'label' => 'Agilidade Requerida', 'model' => 'req_dexterity', 'value' => $item->req_dexterity]) ?>
            <?= view('panels.admin._components.input', ['placeholder' => 'Energia Requerida', 'label' => 'Energia Requerida', 'model' => 'req_energy', 'value' => $item->req_energy]) ?>
            <?= view('panels.admin._components.input', ['placeholder' => 'Vitalidade Requerida', 'label' => 'Vitalidade Requerida', 'model' => 'req_vitality', 'value' => $item->req_vitality]) ?>
            <?= view('panels.admin._components.input', ['placeholder' => 'Comando Requerido', 'label' => 'Comando Requerido', 'model' => 'req_leadership', 'value' => $item->req_leadership]) ?>
            <?= view('panels.admin._components.input', ['placeholder' => 'Nível Requerido', 'label' => 'Nível Requerido', 'model' => 'req_level', 'value' => $item->req_level]) ?>
        </div>

        <div x-show="currentTab === 'classes'" class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4 p-5 bg-zinc-50/50 dark:bg-zinc-900/10 border border-zinc-200 dark:border-zinc-800 rounded-2xl" style="display: none;">
            <?= view('panels.admin._components.select', ['options' => ['1' => 'Sim', '0' => 'Não'], 'placeholder' => 'Descrição', 'label' => 'DW', 'model' => 'dw', 'value' => $item->dw]) ?>
            <?= view('panels.admin._components.select', ['options' => ['1' => 'Sim', '0' => 'Não'], 'placeholder' => 'Descrição', 'label' => 'DK', 'model' => 'dk', 'value' => $item->dk]) ?>
            <?= view('panels.admin._components.select', ['options' => ['1' => 'Sim', '0' => 'Não'], 'placeholder' => 'Descrição', 'label' => 'FE', 'model' => 'fe', 'value' => $item->fe]) ?>
            <?= view('panels.admin._components.select', ['options' => ['1' => 'Sim', '0' => 'Não'], 'placeholder' => 'Descrição', 'label' => 'MG', 'model' => 'mg', 'value' => $item->mg]) ?>
            <?= view('panels.admin._components.select', ['options' => ['1' => 'Sim', '0' => 'Não'], 'placeholder' => 'Descrição', 'label' => 'DL', 'model' => 'dl', 'value' => $item->dl]) ?>
            <?= view('panels.admin._components.select', ['options' => ['1' => 'Sim', '0' => 'Não'], 'placeholder' => 'Descrição', 'label' => 'SU', 'model' => 'su', 'value' => $item->su]) ?>
            <?= view('panels.admin._components.select', ['options' => ['1' => 'Sim', '0' => 'Não'], 'placeholder' => 'Descrição', 'label' => 'RF', 'model' => 'rf', 'value' => $item->rf]) ?>
        </div>

        <div class="pt-4 border-t border-zinc-200 dark:border-zinc-800 flex justify-end">
            <?= view('panels.admin._components.button-submit', ['title' => 'Atualizar']) ?>
        </div>
    </form>

    <form x-ref="deleteForm" action="<?= e(to('admin.shoppings.item.delete', ['item' => $item->id])) ?>" method="POST" class="hidden">
        <?= csrf() ?>
        <?= method('DELETE') ?>
    </form>

    <div x-show="deleteModal" class="fixed inset-0 z-[999] overflow-y-auto" style="display: none">

        <div x-show="deleteModal".opacity class="fixed inset-0 bg-zinc-950/60 backdrop-blur-sm" @click="deleteModal = false"></div>

        <div class="flex items-center justify-center min-h-screen p-4">
            <div
                x-show="deleteModal"
               .scale
                @click.away="deleteModal = false"
                class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 w-full max-w-sm  rounded p-6 shadow-2xl relative text-center">

                <div class="size-14 rounded-2xl bg-red-50 dark:bg-red-950/30 text-red-500 dark:text-red-400 flex items-center justify-center mb-5 mx-auto border border-red-100 dark:border-red-900/30 shadow-sm">
                    <i data-lucide="alert-triangle" class="size-7"></i>
                </div>

                <h3 class="text-zinc-900 dark:text-zinc-100 text-xl font-bold uppercase tracking-tight">
                    Remover Item
                </h3>
                <p class="text-zinc-500 dark:text-zinc-400 text-sm mt-3 leading-relaxed">
                    Deseja realmente remover este item?<br />
                    <span class="text-red-500 dark:text-red-400 font-bold text-[10px] uppercase tracking-wider block mt-2">
                         Garanta que o shopping não esteja utilizando este item.
                    </span> 
                </p>

                <!-- Botões de Ação do Modal -->
                <div class="grid grid-cols-2 gap-3 mt-8">
                    <button type="button"
                        @click="deleteModal = false"
                        class="px-4 py-3  rounded bg-zinc-100 dark:bg-zinc-800 text-zinc-600 dark:text-zinc-300 text-xs font-bold uppercase tracking-wider hover:bg-zinc-200 dark:hover:bg-zinc-700 transition-all cursor-pointer">
                        Cancelar
                    </button>
                    <button type="button"
                        @click="if(formToSubmit) formToSubmit.submit()"
                        class="px-4 py-3  rounded bg-red-600 text-white text-xs font-bold uppercase tracking-wider hover:bg-red-700 shadow-md shadow-red-600/10 transition-all cursor-pointer">
                        Confirmar
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>