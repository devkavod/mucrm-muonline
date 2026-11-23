<?php
$charsOut = [];
if (!empty($vaultData['characters'])) {
    foreach ($vaultData['characters'] as $c) {
        $charsOut[] = [
            'name'  => is_object($c) ? (string) $c->Name : (string) ($c['name'] ?? ''),
            'level' => is_object($c) ? (int) ($c->cLevel ?? $c->level ?? 0) : (int) ($c['level'] ?? 0),
        ];
    }
}
$vaultJson = !empty($vaultData) ? [
    'account'    => $vaultData['account'],
    'online'     => $vaultData['online'],
    'readonly'   => $vaultData['readonly'],
    'characters' => $charsOut,
    'vault'      => $vaultData['vault'],
] : null;

$logsJson = [];
foreach ($logs ?? [] as $log) {
    $logsJson[] = [
        'operation' => (string) $log->operation,
        'item'      => (string) ($log->item_label ?? '—'),
        'slot'      => $log->slot,
        'admin'     => (string) $log->admin,
        'at'        => $log->created_at ? date('d/m/Y H:i', strtotime((string) $log->created_at)) : '—',
    ];
}
?>

<?= view('panels.admin._components.title', ['title' => 'Editor de Itens']) ?>

<div class="mt-5 space-y-4"
    x-data="itemEditor({
        shopItems: <?= e(json_encode($shopItems ?? [], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)) ?>,
        categories: <?= e(json_encode($categories ?? new \stdClass(), JSON_UNESCAPED_UNICODE)) ?>,
        account: <?= e(json_encode($selectedAccount)) ?>,
        initial: <?= e(json_encode($vaultJson, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)) ?>,
        logs: <?= e(json_encode($logsJson, JSON_UNESCAPED_UNICODE)) ?>,
        routes: {
            page: <?= e(json_encode((string) to('admin.item_editor'))) ?>,
            options: <?= e(json_encode((string) to('admin.item_editor.options'))) ?>,
            add: <?= e(json_encode((string) to('admin.item_editor.add'))) ?>,
            delete: <?= e(json_encode((string) to('admin.item_editor.delete'))) ?>
        },
        csrf: <?= e(json_encode((string) csrf_token())) ?>
    })">

    <?= view('panels.admin._components.alert-message') ?>

    <div class="rounded-lg border border-amber-900/40 bg-amber-950/20 px-4 py-3 text-sm text-amber-200/90">
        Este editor altera apenas o <span class="font-medium text-amber-100">baú da conta</span> (warehouse). Inventário do personagem não é suportado. Contas online ficam em modo leitura.
    </div>

    <form method="GET" action="<?= e(to('admin.item_editor')) ?>" class="flex flex-col gap-2 sm:flex-row sm:items-end">
        <div class="flex-1">
            <?= view('panels.admin._components.input', [
                'label'       => 'Pesquisar conta ou personagem',
                'model'       => 'q',
                'value'       => $searchTerm ?? '',
                'placeholder' => 'Login ou nick',
            ]) ?>
        </div>
        <button type="submit" class="inline-flex h-10 items-center justify-center gap-1.5 rounded-md border border-[#222222] bg-[#171717] px-4 text-xs font-medium text-[#FAFAFA] hover:bg-[#1f1f1f]">
            <i data-lucide="search" class="size-3.5"></i> Buscar
        </button>
    </form>

    <?php if (!empty($searchResults)): ?>
        <section class="admin-list">
            <div class="border-b border-[#222222] px-3 py-2">
                <h3 class="text-sm font-medium text-[#FAFAFA]">Resultados</h3>
            </div>
            <?php foreach ($searchResults as $row): ?>
                <div class="admin-list-row lg:grid lg:grid-cols-[1fr_1.2fr_0.6fr_auto] lg:items-center lg:gap-3 lg:px-3 lg:py-2.5">
                    <div>
                        <span class="admin-list-label">Conta</span>
                        <p class="font-medium text-[#FAFAFA]"><?= e($row['account']) ?></p>
                    </div>
                    <div>
                        <span class="admin-list-label">Personagens</span>
                        <p class="truncate text-xs text-[#A1A1A1]">
                            <?php
                                $names = array_map(fn ($c) => $c['name'] . ' (Lv.' . $c['level'] . ')', $row['characters'] ?? []);
                                echo e($names ? implode(', ', $names) : '—');
                            ?>
                        </p>
                    </div>
                    <div>
                        <span class="admin-list-label">Status</span>
                        <span class="text-xs <?= !empty($row['online']) ? 'text-emerald-400' : 'text-[#737373]' ?>">
                            <?= !empty($row['online']) ? 'Online' : 'Offline' ?>
                        </span>
                    </div>
                    <div class="admin-list-actions">
                        <a href="<?= e(to('admin.item_editor') . '?account=' . urlencode($row['account'])) ?>"
                            class="inline-flex h-8 items-center rounded-md border border-[#222222] px-3 text-xs text-[#A1A1A1] hover:bg-[#171717] hover:text-[#FAFAFA]">
                            Abrir baú
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </section>
    <?php endif; ?>

    <template x-if="!account">
        <p class="rounded-lg border border-[#222222] px-4 py-10 text-center text-sm text-[#737373]">
            Pesquise uma conta ou personagem para abrir o baú.
        </p>
    </template>

    <template x-if="account && data">
        <div class="space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-3 rounded-lg border border-[#222222] bg-[#0A0A0A] px-4 py-3">
                <div class="space-y-1">
                    <p class="text-sm font-medium text-[#FAFAFA]">Conta: <span x-text="account"></span></p>
                    <p class="text-xs text-[#A1A1A1]">
                        Personagens:
                        <span x-text="(data.characters || []).map(c => c.name).join(', ') || '—'"></span>
                    </p>
                </div>
                <div class="flex items-center gap-2">
                    <span class="inline-flex items-center rounded-md border px-2 py-1 text-[11px] font-medium"
                        :class="data.readonly ? 'border-amber-800/60 bg-amber-950/40 text-amber-300' : 'border-emerald-800/60 bg-emerald-950/40 text-emerald-300'"
                        x-text="data.readonly ? 'Conta online — somente leitura' : 'Offline — edição liberada'"></span>
                    <a :href="routes.page + '?account=' + encodeURIComponent(account)"
                        class="inline-flex size-8 items-center justify-center rounded-md border border-[#222222] text-[#A1A1A1] hover:bg-[#171717]"
                        title="Recarregar">
                        <i data-lucide="refresh-cw" class="size-3.5"></i>
                    </a>
                </div>
            </div>

            <div class="flex flex-col gap-4 xl:flex-row xl:items-start">
                <!-- Coluna 1: Baú (largura = grade) -->
                <section class="w-full shrink-0 space-y-3 rounded-lg border border-[#222222] bg-[#0A0A0A] p-3 xl:w-max">
                    <div class="flex items-center justify-between gap-3">
                        <h3 class="text-sm font-medium text-[#FAFAFA]">Baú</h3>
                        <p class="text-[11px] text-[#737373]"
                            x-text="(data.vault?.items?.length || 0) + ' item(ns) · ' + (data.vault?.slots || 0) + ' slots'"></p>
                    </div>

                    <div class="inline-block max-h-[min(70vh,42rem)] overflow-auto rounded border border-[#1a1a1a] bg-[#050505] p-1.5">
                        <div class="grid grid-cols-8 gap-1"
                            style="grid-auto-rows: 2.5rem; width: calc(8 * 2.5rem + 7 * 0.25rem);">
                            <template x-for="entry in vaultCells" :key="entry.key">
                                <div class="relative flex items-center justify-center rounded border select-none"
                                    :style="entry.type === 'item'
                                        ? ('grid-column: span ' + entry.cell.x + '; grid-row: span ' + entry.cell.y + ';')
                                        : ''"
                                    :class="entry.type === 'item'
                                        ? (selected?.slot === entry.cell.slot
                                            ? 'border-sky-500 bg-sky-950/40 cursor-pointer'
                                            : 'border-[#2a2a2a] bg-[#111111] cursor-pointer hover:border-[#3b3b3b]')
                                        : 'border-[#1c1c1c] bg-[#0c0c0c]'"
                                    @click="entry.type === 'item' && selectItem(entry.cell)"
                                    @mouseenter="entry.type === 'item' && showItemTip(entry.cell, $event)"
                                    @mouseleave="entry.type === 'item' && hideItemTip()"
                                    @mousemove="entry.type === 'item' && moveItemTip($event)">
                                    <template x-if="entry.type === 'item'">
                                        <div class="pointer-events-none absolute inset-0 flex items-center justify-center p-0.5">
                                            <img :src="entry.cell.image_url" :alt="entry.cell.display_name"
                                                class="max-h-full max-w-full object-contain drop-shadow-[0_2px_6px_rgba(0,0,0,0.8)]"
                                                @error="$el.style.display='none'">
                                            <span class="absolute bottom-0.5 right-0.5 rounded bg-black/80 px-1 text-[9px] font-medium text-amber-300"
                                                x-show="entry.cell.level > 0" x-text="'+' + entry.cell.level"></span>
                                        </div>
                                    </template>
                                </div>
                            </template>
                        </div>
                    </div>

                    <template x-teleport="body">
                        <div x-show="tip.show && tip.cell" x-cloak x-ref="itemTooltip"
                            x-transition:enter="transition ease-out duration-100"
                            x-transition:enter-start="opacity-0 scale-95"
                            x-transition:enter-end="opacity-100 scale-100"
                            x-transition:leave="transition ease-in duration-75"
                            x-transition:leave-start="opacity-100 scale-100"
                            x-transition:leave-end="opacity-0 scale-95"
                            :style="'left:' + tip.x + 'px; top:' + tip.y + 'px;'"
                            class="pointer-events-none fixed z-[9999] max-w-md min-w-[240px] rounded border p-4 text-sm shadow-2xl backdrop-blur-sm"
                            :class="tip.cell?.is_ancient
                                ? 'border-yellow-500/40 bg-zinc-950/95 shadow-yellow-950/50'
                                : (tip.cell?.is_excellent
                                    ? 'border-blue-500/40 bg-zinc-950/95 shadow-blue-950/50'
                                    : 'border-zinc-800/80 bg-zinc-950/95')">
                            <div class="mb-2 flex flex-col items-center gap-1 border-b border-zinc-800 pb-2 text-center">
                                <h3 class="text-sm font-medium leading-tight"
                                    :class="tip.cell?.is_ancient
                                        ? 'font-bold text-yellow-300'
                                        : (tip.cell?.is_excellent ? 'font-bold text-blue-400' : 'text-zinc-100')"
                                    x-text="tip.cell?.display_name || tip.cell?.name || 'Item'"></h3>
                                <p class="text-[11px] font-semibold tracking-wider text-zinc-400"
                                    x-text="'Level: +' + (tip.cell?.level || 0)"></p>
                                <p class="font-mono text-[10px] text-zinc-600" x-text="tip.cell?.hex"></p>
                            </div>
                            <div class="space-y-1 text-center text-xs font-medium tracking-wide text-zinc-300"
                                x-show="tip.cell?.tooltip_html"
                                x-html="tip.cell?.tooltip_html || ''"></div>
                            <p class="text-center text-[11px] text-zinc-500"
                                x-show="tip.cell && !tip.cell.tooltip_html"
                                x-text="tip.cell?.known ? 'Sem atributos extras.' : 'Item fora do catálogo — hex bruto.'"></p>
                        </div>
                    </template>

                    <template x-if="selected">
                        <div class="max-w-[calc(8*2.5rem+7*0.25rem+0.75rem)] space-y-3 rounded-lg border border-[#222222] bg-[#111111] p-3">
                            <div class="flex items-start gap-3">
                                <div class="flex size-12 shrink-0 items-center justify-center rounded border border-[#222222] bg-[#0A0A0A] p-1">
                                    <img :src="selected.image_url" alt="" class="max-h-full max-w-full object-contain">
                                </div>
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-sm font-medium text-[#FAFAFA]" x-text="selected.display_name"></p>
                                    <p class="text-[11px] text-[#737373]" x-text="'Slot ' + selected.slot + ' · ' + selected.x + '×' + selected.y"></p>
                                    <p class="mt-1 break-all font-mono text-[10px] text-[#525252]" x-text="selected.hex"></p>
                                </div>
                            </div>
                            <div class="flex flex-wrap gap-2" x-show="!data.readonly">
                                <button type="button" @click="confirmDelete = true"
                                    :disabled="busy"
                                    class="inline-flex h-8 items-center gap-1.5 rounded-md border border-red-800/60 bg-red-950/40 px-3 text-xs text-red-300 hover:bg-red-900/40 disabled:opacity-40">
                                    <i data-lucide="trash-2" class="size-3.5"></i> Excluir
                                </button>
                            </div>
                        </div>
                    </template>
                </section>

                <!-- Coluna 2: Catálogo / formulário (expande quando logs ocultos) -->
                <section class="min-w-0 flex-1 space-y-4 rounded-lg border border-[#222222] bg-[#0A0A0A] p-4">
                    <div class="flex items-center justify-between gap-2">
                        <h3 class="text-sm font-medium text-[#FAFAFA]">Adicionar item</h3>
                    </div>

                    <template x-if="data.readonly">
                        <p class="rounded border border-amber-900/40 bg-amber-950/20 px-3 py-2 text-xs text-amber-200">
                            Conta online: adição bloqueada.
                        </p>
                    </template>

                    <div class="space-y-2" x-show="!data.readonly">
                        <label class="block text-xs font-medium text-[#A1A1A1]">Pesquisar no catálogo</label>
                        <input type="text" x-model="catalogQuery" placeholder="Nome, seção..."
                            class="w-full rounded border border-[#222222] bg-[#0A0A0A] px-3 py-2 text-sm text-[#FAFAFA] outline-none focus:border-[#3B82F6]">

                        <div class="max-h-[min(50vh,22rem)] overflow-y-auto rounded border border-[#222222] divide-y divide-[#1a1a1a]"
                            :class="logsOpen ? '' : 'max-h-[min(60vh,28rem)]'">
                            <template x-for="item in filteredCatalog" :key="item.id">
                                <button type="button" @click="pickCatalog(item)"
                                    class="flex w-full items-center gap-2 px-2 py-1.5 text-left hover:bg-[#171717]"
                                    :class="form.protoId === item.id ? 'bg-[#171717]' : ''">
                                    <img :src="item.image" alt="" class="size-8 object-contain rounded bg-[#111] border border-[#222]"
                                        @error="$el.src='<?= e(item_image(null)) ?>'">
                                    <span class="min-w-0 flex-1 truncate text-xs text-[#A1A1A1]" x-text="item.label"></span>
                                    <span class="shrink-0 text-[10px] text-[#525252]" x-text="item.x + '×' + item.y"></span>
                                </button>
                            </template>
                            <p class="px-3 py-4 text-center text-xs text-[#525252]" x-show="filteredCatalog.length === 0">Nenhum item.</p>
                        </div>
                    </div>

                    <template x-if="form.protoId && protoMeta && !data.readonly">
                        <div class="space-y-3 border-t border-[#222222] pt-3">
                            <div class="flex items-center gap-2">
                                <img :src="protoMeta.image" class="size-10 object-contain" alt=""
                                    @error="$el.src='<?= e(item_image(null)) ?>'">
                                <div class="min-w-0">
                                    <p class="truncate text-sm text-[#FAFAFA]" x-text="protoMeta.name"></p>
                                    <p class="text-[11px] text-[#737373]" x-text="protoMeta.x + '×' + protoMeta.y"></p>
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-2 sm:grid-cols-3" :class="logsOpen ? '' : 'lg:grid-cols-4'">
                                <div>
                                    <label class="mb-1 block text-[10px] uppercase text-[#737373]">Level</label>
                                    <select x-model="form.item_level" class="ie-field">
                                        <template x-for="n in 16" :key="'lv'+n">
                                            <option :value="String(n-1)" x-text="n-1"></option>
                                        </template>
                                    </select>
                                </div>
                                <div>
                                    <label class="mb-1 block text-[10px] uppercase text-[#737373]">Luck</label>
                                    <select x-model="form.item_luck" class="ie-field">
                                        <option value="0">Não</option>
                                        <option value="1">Sim</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="mb-1 block text-[10px] uppercase text-[#737373]">Skill</label>
                                    <select x-model="form.item_skill" class="ie-field" :disabled="!protoOptions?.can_skill">
                                        <option value="0">Não</option>
                                        <option value="1">Sim</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="mb-1 block text-[10px] uppercase text-[#737373]">Aditional</label>
                                    <select x-model="form.item_aditional" class="ie-field">
                                        <option value="0">0</option>
                                        <option value="16">16</option>
                                        <option value="28">28</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="mb-1 block text-[10px] uppercase text-[#737373]">Durabilidade</label>
                                    <input type="number" min="0" max="255" x-model="form.durability" class="ie-field">
                                </div>
                                <div>
                                    <label class="mb-1 block text-[10px] uppercase text-[#737373]">Excelente</label>
                                    <select x-model="form.item_excellent" class="ie-field" :disabled="!protoOptions?.can_excellent">
                                        <option value="0">Não excelente</option>
                                        <option value="3">Semi-Full (3)</option>
                                        <option value="5">Full - Asa c/ recuperação (5)</option>
                                        <option value="6">Full (6)</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="mb-1 block text-[10px] uppercase text-[#737373]">Item 380</label>
                                    <select x-model="form.item_380_active" class="ie-field" :disabled="!protoOptions?.can_380">
                                        <option value="0">Não</option>
                                        <option value="1">Sim</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="mb-1 block text-[10px] uppercase text-[#737373]">Ancient</label>
                                    <select x-model="form.item_ancient_opt" class="ie-field" :disabled="!protoOptions?.can_ancient">
                                        <template x-for="opt in (ancientOptions || [{value:'0',label:'Nenhum'}])" :key="'anc'+opt.value">
                                            <option :value="String(opt.value)" x-text="opt.label"></option>
                                        </template>
                                    </select>
                                </div>
                                <div>
                                    <label class="mb-1 block text-[10px] uppercase text-[#737373]">Harmony</label>
                                    <select x-model="form.item_harmony_opt" class="ie-field" :disabled="!protoOptions?.can_harmony">
                                        <option value="0">Nenhum (Item Limpo)</option>
                                        <template x-for="opt in (harmonyOptions || [])" :key="'har'+opt.value">
                                            <option :value="String(opt.value)" x-text="opt.label"></option>
                                        </template>
                                    </select>
                                </div>
                            </div>

                            <template x-if="socketsEnabled && protoOptions?.can_socket && (protoOptions?.max_sockets || 0) > 0">
                                <div class="space-y-2">
                                    <p class="text-[10px] uppercase tracking-wider text-[#737373]">
                                        Sockets
                                        <span class="normal-case text-[#525252]" x-text="'(' + protoOptions.max_sockets + ' slot' + (protoOptions.max_sockets > 1 ? 's' : '') + ')'"></span>
                                    </p>
                                    <div class="grid grid-cols-1 gap-2 sm:grid-cols-2" :class="logsOpen ? '' : 'lg:grid-cols-3'">
                                        <template x-for="i in socketSlotIndexes" :key="'sock'+i">
                                            <div>
                                                <label class="mb-1 block text-[10px] uppercase text-[#737373]" x-text="'Socket ' + i"></label>
                                                <select class="ie-field" x-model="form['socket_' + i]">
                                                    <option value="255">Sem socket</option>
                                                    <option value="254">Socket vazio</option>
                                                    <template x-for="group in (socketGroups || [])" :key="'g'+i+group.label">
                                                        <optgroup :label="'— ' + group.label + ' —'">
                                                            <template x-for="opt in group.options" :key="'s'+i+opt.value">
                                                                <option :value="String(opt.value)" x-text="opt.label"></option>
                                                            </template>
                                                        </optgroup>
                                                    </template>
                                                </select>
                                            </div>
                                        </template>
                                    </div>
                                </div>
                            </template>

                            <p class="text-[11px] text-[#525252]" x-show="!socketsEnabled">
                                Sockets desativados em webshop.sockets_enabled.
                            </p>

                            <p class="text-xs text-red-400" x-show="error" x-text="error"></p>
                            <p class="text-xs text-emerald-400" x-show="message" x-text="message"></p>

                            <button type="button" @click="submitForm()" :disabled="busy || !form.protoId"
                                class="inline-flex h-9 w-full items-center justify-center gap-1.5 rounded-md border border-emerald-800/60 bg-emerald-950/50 text-xs font-medium text-emerald-300 hover:bg-emerald-900/50 disabled:opacity-40">
                                <i data-lucide="plus" class="size-3.5"></i>
                                <span x-text="busy ? 'Salvando...' : 'Adicionar ao baú'"></span>
                            </button>
                        </div>
                    </template>
                </section>

                <!-- Coluna 3: Logs (rail fechado / painel aberto) -->
                <section class="hidden shrink-0 xl:block"
                    :class="logsOpen ? 'w-72' : 'w-10'">
                    <!-- Fechado: trilho vertical -->
                    <button type="button" x-show="!logsOpen" x-cloak
                        @click="logsOpen = true; $nextTick(() => lucide && lucide.createIcons())"
                        class="flex h-[min(70vh,42rem)] w-10 flex-col items-center justify-between gap-3 rounded-lg border border-[#222222] bg-[#0A0A0A] py-3 text-[#A1A1A1] hover:border-[#333] hover:text-[#FAFAFA]"
                        title="Mostrar histórico">
                        <i data-lucide="history" class="size-3.5"></i>
                        <span class="[writing-mode:vertical-rl] rotate-180 text-[11px] tracking-wider">Histórico</span>
                        <span class="rounded border border-[#222222] px-1 text-[10px]" x-text="logs.length || 0"></span>
                    </button>

                    <!-- Aberto: painel -->
                    <div x-show="logsOpen" x-cloak
                        class="flex h-[min(70vh,42rem)] w-72 flex-col overflow-hidden rounded-lg border border-[#222222] bg-[#0A0A0A]">
                        <div class="flex items-center justify-between gap-2 border-b border-[#222222] px-3 py-2.5">
                            <div class="flex min-w-0 items-center gap-2">
                                <h3 class="truncate text-sm font-medium text-[#FAFAFA]">Histórico</h3>
                                <span class="shrink-0 rounded border border-[#222222] px-1.5 py-0.5 text-[10px] text-[#737373]"
                                    x-text="(logs.length || 0) + ' reg.'"></span>
                            </div>
                            <button type="button" @click="logsOpen = false; $nextTick(() => lucide && lucide.createIcons())"
                                class="inline-flex size-7 items-center justify-center rounded-md border border-[#222222] text-[#A1A1A1] hover:bg-[#171717] hover:text-[#FAFAFA]"
                                title="Ocultar histórico">
                                <i data-lucide="panel-right-close" class="size-3.5"></i>
                            </button>
                        </div>
                        <div class="min-h-0 flex-1 overflow-y-auto">
                            <template x-if="!logs.length">
                                <p class="px-3 py-8 text-center text-xs text-[#525252]">Nenhuma alteração registrada.</p>
                            </template>
                            <template x-for="(log, idx) in logs" :key="idx">
                                <div class="space-y-1 border-b border-[#1a1a1a] px-3 py-2.5 last:border-0">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="text-[10px] font-semibold uppercase tracking-wider text-[#A1A1A1]" x-text="log.operation"></span>
                                        <span class="text-[10px] text-[#525252]" x-text="log.at"></span>
                                    </div>
                                    <p class="truncate text-xs text-[#FAFAFA]" x-text="log.item"></p>
                                    <p class="text-[10px] text-[#737373]">
                                        <span x-text="'Slot ' + (log.slot ?? '—')"></span>
                                        · <span x-text="log.admin"></span>
                                    </p>
                                </div>
                            </template>
                        </div>
                    </div>
                </section>

                <!-- Logs mobile (abaixo, só < xl) -->
                <section class="overflow-hidden rounded-lg border border-[#222222] bg-[#0A0A0A] xl:hidden">
                    <button type="button"
                        class="flex w-full items-center justify-between gap-3 px-3 py-2.5 text-left hover:bg-[#111111]"
                        @click="logsOpen = !logsOpen">
                        <div class="flex items-center gap-2">
                            <h3 class="text-sm font-medium text-[#FAFAFA]">Histórico</h3>
                            <span class="rounded border border-[#222222] px-1.5 py-0.5 text-[10px] text-[#737373]"
                                x-text="(logs.length || 0) + ' reg.'"></span>
                        </div>
                        <span class="inline-flex items-center gap-1.5 text-[11px] text-[#A1A1A1]">
                            <span x-text="logsOpen ? 'Ocultar' : 'Mostrar'"></span>
                            <i data-lucide="chevron-down" class="size-3.5 transition-transform"
                                :class="logsOpen ? 'rotate-180' : ''"></i>
                        </span>
                    </button>
                    <div x-show="logsOpen" x-cloak>
                        <template x-if="!logs.length">
                            <p class="px-3 py-6 text-center text-xs text-[#525252]">Nenhuma alteração registrada.</p>
                        </template>
                        <template x-for="(log, idx) in logs" :key="'m'+idx">
                            <div class="space-y-1 border-t border-[#1a1a1a] px-3 py-2.5">
                                <div class="flex justify-between gap-2">
                                    <span class="text-[10px] uppercase text-[#A1A1A1]" x-text="log.operation"></span>
                                    <span class="text-[10px] text-[#525252]" x-text="log.at"></span>
                                </div>
                                <p class="truncate text-xs text-[#FAFAFA]" x-text="log.item"></p>
                            </div>
                        </template>
                    </div>
                </section>
            </div>
        </div>
    </template>

    <!-- Confirm delete -->
    <div x-show="confirmDelete" x-cloak class="fixed inset-0 z-[999] overflow-y-auto" style="display:none">
        <div class="fixed inset-0 bg-zinc-900/50 backdrop-blur-sm" @click="confirmDelete = false"></div>
        <div class="flex min-h-screen items-center justify-center p-4">
            <div class="relative w-full max-w-md space-y-4 rounded-lg border border-[#222222] bg-[#0A0A0A] p-6 shadow-2xl">
                <h3 class="text-lg font-semibold text-[#FAFAFA]">Excluir item?</h3>
                <p class="text-sm text-[#A1A1A1]">
                    Remover <span class="text-[#FAFAFA]" x-text="selected?.display_name"></span> do baú. Esta ação não pode ser desfeita.
                </p>
                <div class="flex gap-2">
                    <button type="button" @click="confirmDelete = false"
                        class="flex-1 rounded-md border border-[#222222] px-3 py-2 text-sm text-[#A1A1A1] hover:bg-[#171717]">Cancelar</button>
                    <button type="button" @click="doDelete()" :disabled="busy"
                        class="flex-1 rounded-md border border-red-800/60 bg-red-950/50 px-3 py-2 text-sm font-medium text-red-300 hover:bg-red-900/50">Excluir</button>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.ie-field {
    width: 100%;
    border-radius: 0.25rem;
    border: 1px solid #222222;
    background: #0A0A0A;
    padding: 0.375rem 0.5rem;
    font-size: 0.75rem;
    line-height: 1rem;
    color: #FAFAFA;
    outline: none;
}
.ie-field:focus {
    border-color: #3B82F6;
}
.ie-field:disabled {
    opacity: 0.4;
    cursor: not-allowed;
}
</style>

<script>
function itemEditor(cfg) {
    const emptyForm = () => ({
        protoId: null,
        old_hex: null,
        item_level: '0',
        item_luck: '0',
        item_skill: '0',
        item_aditional: '0',
        item_excellent: '0',
        item_ancient_opt: '0',
        item_380_active: '0',
        item_harmony_opt: '0',
        durability: '255',
        socket_1: '255',
        socket_2: '255',
        socket_3: '255',
        socket_4: '255',
        socket_5: '255',
    });

    return {
        shopItems: cfg.shopItems || [],
        categories: cfg.categories || {},
        account: cfg.account,
        data: cfg.initial,
        logs: cfg.logs || [],
        logsOpen: true,
        routes: cfg.routes,
        csrf: cfg.csrf,
        catalogQuery: '',
        selected: null,
        mode: 'add',
        busy: false,
        error: '',
        message: '',
        confirmDelete: false,
        tip: { show: false, cell: null, x: 0, y: 0, lastEvent: null },
        protoMeta: null,
        protoOptions: null,
        harmonyOptions: [],
        socketGroups: [],
        ancientOptions: [{ value: '0', label: 'Nenhum' }],
        socketsEnabled: false,
        form: emptyForm(),
        showItemTip(cell, event) {
            this.tip.cell = cell;
            this.tip.show = true;
            this.tip.lastEvent = event;
            this.$nextTick(() => this.positionTip(event));
        },
        moveItemTip(event) {
            this.tip.lastEvent = event;
            this.positionTip(event);
        },
        hideItemTip() {
            this.tip.show = false;
            this.tip.cell = null;
        },
        positionTip(event) {
            if (!event) return;
            const margin = 12;
            const offset = 15;
            const el = this.$refs.itemTooltip;
            const tooltipW = el && el.offsetWidth ? el.offsetWidth : 280;
            const tooltipH = el && el.offsetHeight ? el.offsetHeight : 220;
            let x = event.clientX + offset;
            let y = event.clientY + offset;
            if (y + tooltipH + margin > window.innerHeight) {
                y = Math.max(margin, event.clientY - tooltipH - offset);
            }
            if (x + tooltipW + margin > window.innerWidth) {
                x = Math.max(margin, event.clientX - tooltipW - offset);
            }
            this.tip.x = x;
            this.tip.y = y;
        },
        get filteredCatalog() {
            const q = (this.catalogQuery || '').toLowerCase().trim();
            let list = this.shopItems;
            if (q) list = list.filter(i => (i.label || '').toLowerCase().includes(q));
            return list.slice(0, 80);
        },
        get socketSlotIndexes() {
            const max = Math.max(0, Math.min(5, Number(this.protoOptions?.max_sockets || 0)));
            return Array.from({ length: max }, (_, i) => i + 1);
        },
        /**
         * Achata a grade 8×N: origem do item (objeto) ou vazio.
         * Células true (ocupadas pelo span) NÃO entram no DOM — o CSS grid span cobre o espaço.
         */
        get vaultCells() {
            const grid = this.data?.vault?.grid || [];
            const cells = [];
            for (let li = 0; li < grid.length; li++) {
                const row = grid[li] || [];
                for (let ci = 0; ci < row.length; ci++) {
                    const cell = row[ci];
                    if (cell === true) {
                        continue;
                    }
                    if (cell && typeof cell === 'object') {
                        cells.push({
                            type: 'item',
                            cell,
                            key: 'i-' + cell.slot,
                        });
                    } else {
                        cells.push({
                            type: 'empty',
                            key: 'e-' + li + '-' + ci,
                        });
                    }
                }
            }
            return cells;
        },
        selectItem(cell) {
            this.selected = cell;
            this.message = '';
            this.error = '';
        },
        resetForm() {
            this.mode = 'add';
            this.form = emptyForm();
            this.protoMeta = null;
            this.protoOptions = null;
            this.harmonyOptions = [];
            this.socketGroups = [];
            this.ancientOptions = [{ value: '0', label: 'Nenhum' }];
            this.message = '';
            this.error = '';
        },
        resetOptionDefaults() {
            this.form.item_level = '0';
            this.form.item_luck = '0';
            this.form.item_skill = '0';
            this.form.item_aditional = '0';
            this.form.item_excellent = '0';
            this.form.item_ancient_opt = '0';
            this.form.item_380_active = '0';
            this.form.item_harmony_opt = '0';
            this.form.durability = '255';
            this.form.socket_1 = '255';
            this.form.socket_2 = '255';
            this.form.socket_3 = '255';
            this.form.socket_4 = '255';
            this.form.socket_5 = '255';
        },
        async pickCatalog(item) {
            this.mode = 'add';
            this.form.protoId = item.id;
            this.form.old_hex = null;
            this.resetOptionDefaults();
            await this.loadOptions(item.id);
            if (window.lucide) lucide.createIcons();
        },
        async loadOptions(protoId) {
            this.error = '';
            try {
                const url = this.routes.options + '?proto_id=' + encodeURIComponent(protoId);
                const res = await fetch(url, { headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' } });
                const json = await res.json();
                if (!res.ok || json.error) throw new Error(json.error || 'Falha ao carregar opções');
                this.protoMeta = json.proto;
                this.protoOptions = json.options;
                this.harmonyOptions = json.harmony_options || [];
                this.socketGroups = json.socket_groups || [];
                this.ancientOptions = json.ancient_options || [{ value: '0', label: 'Nenhum' }];
                this.socketsEnabled = !!json.sockets_enabled;

                // Zera flags incompatíveis com o proto atual.
                if (!this.protoOptions?.can_skill) this.form.item_skill = '0';
                if (!this.protoOptions?.can_excellent) this.form.item_excellent = '0';
                if (!this.protoOptions?.can_ancient) this.form.item_ancient_opt = '0';
                if (!this.protoOptions?.can_380) this.form.item_380_active = '0';
                if (!this.protoOptions?.can_harmony) this.form.item_harmony_opt = '0';
                if (!this.socketsEnabled || !this.protoOptions?.can_socket) {
                    this.form.socket_1 = this.form.socket_2 = this.form.socket_3 = this.form.socket_4 = this.form.socket_5 = '255';
                } else {
                    const max = Number(this.protoOptions.max_sockets || 0);
                    for (let i = max + 1; i <= 5; i++) this.form['socket_' + i] = '255';
                }
            } catch (e) {
                this.error = e.message || 'Erro ao carregar opções';
            }
        },
        payload() {
            const canSkill = !!this.protoOptions?.can_skill;
            const canExe = !!this.protoOptions?.can_excellent;
            const canAncient = !!this.protoOptions?.can_ancient;
            const can380 = !!this.protoOptions?.can_380;
            const canHarmony = !!this.protoOptions?.can_harmony;
            const canSocket = this.socketsEnabled && !!this.protoOptions?.can_socket;
            const maxSock = canSocket ? Number(this.protoOptions.max_sockets || 0) : 0;

            const sock = (i) => (i <= maxSock ? String(this.form['socket_' + i] ?? 255) : '255');

            return {
                account: this.account,
                item_proto_id: this.form.protoId,
                old_hex: this.form.old_hex,
                hex: this.selected?.hex,
                item_level: this.form.item_level,
                item_luck: this.form.item_luck,
                item_skill: canSkill ? this.form.item_skill : '0',
                item_aditional: this.form.item_aditional,
                item_excellent: canExe ? this.form.item_excellent : '0',
                item_ancient_opt: canAncient ? this.form.item_ancient_opt : '0',
                item_380_active: can380 ? this.form.item_380_active : '0',
                item_harmony_opt: canHarmony ? this.form.item_harmony_opt : '0',
                durability: this.form.durability,
                socket_1: sock(1),
                socket_2: sock(2),
                socket_3: sock(3),
                socket_4: sock(4),
                socket_5: sock(5),
                _token: this.csrf,
            };
        },
        async submitForm() {
            if (this.busy || !this.form.protoId) return;
            this.busy = true;
            this.error = '';
            this.message = '';
            try {
                const res = await fetch(this.routes.add, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': this.csrf,
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    body: JSON.stringify(this.payload()),
                });
                const json = await res.json();
                if (!res.ok || !json.ok) throw new Error(json.error || 'Falha ao salvar');
                this.data.vault = json.vault;
                this.message = json.message || 'Salvo.';
                this.selected = null;
                this.logs.unshift({
                    operation: 'add',
                    item: this.protoMeta?.name || 'Item',
                    slot: json.slot ?? null,
                    admin: 'admin',
                    at: 'agora',
                });
            } catch (e) {
                this.error = e.message || 'Erro';
            } finally {
                this.busy = false;
                if (window.lucide) lucide.createIcons();
            }
        },
        async doDelete() {
            if (!this.selected || this.busy) return;
            this.busy = true;
            this.error = '';
            try {
                const res = await fetch(this.routes.delete, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': this.csrf,
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    body: JSON.stringify({
                        account: this.account,
                        hex: this.selected.hex,
                        _token: this.csrf,
                    }),
                });
                const json = await res.json();
                if (!res.ok || !json.ok) throw new Error(json.error || 'Falha ao excluir');
                this.data.vault = json.vault;
                this.message = json.message || 'Removido.';
                this.logs.unshift({
                    operation: 'delete',
                    item: this.selected.display_name,
                    slot: this.selected.slot,
                    admin: 'admin',
                    at: 'agora',
                });
                this.selected = null;
                this.confirmDelete = false;
            } catch (e) {
                this.error = e.message || 'Erro';
                this.confirmDelete = false;
            } finally {
                this.busy = false;
                if (window.lucide) lucide.createIcons();
            }
        },
    };
}
</script>
