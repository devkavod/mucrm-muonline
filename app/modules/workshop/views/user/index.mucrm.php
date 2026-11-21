<?php
$attrsJson = json_encode($settings['attrs'] ?? [], JSON_UNESCAPED_UNICODE);
$csrf = csrf_token();
?>
<div
    class="bg-zinc-950 text-zinc-400 pb-16"
    x-data="workshopApp({
        inspectUrl: <?= e(json_encode($inspectUrl)) ?>,
        upgradeUrl: <?= e(json_encode($upgradeUrl)) ?>,
        coinName: <?= e(json_encode($coinName)) ?>,
        balance: <?= e((int) $balance) ?>,
        attrs: <?= e($attrsJson) ?>,
        csrf: <?= e(json_encode($csrf)) ?>
    })"
    @workshop-select.window="selectItem($event.detail)">

    <div class="p-2 border-b border-blue-950/80 bg-gradient-to-r from-blue-900/30 via-blue-900/20 to-transparent flex items-center justify-between">
        <?= view('_components.web.title', ['title' => 'Oficina']) ?>
    </div>

    <div class="flex items-center gap-2 justify-center my-6">
        <a href="<?= e(to('user.panel')) ?>"
            class="flex items-center gap-2 px-4 py-2 rounded border border-zinc-800 text-xs font-bold uppercase tracking-widest text-zinc-500 hover:text-zinc-100 hover:bg-zinc-900 transition-all">
            <i data-lucide="arrow-left" class="w-4 h-4"></i> Voltar
        </a>
    </div>

    <div class="px-4 mb-2"><?= view('_components.web.alert-message') ?></div>

    <?php if ($blocked): ?>
        <div class="p-4 max-w-lg mx-auto">
            <p class="bg-yellow-500/10 border border-yellow-800 rounded p-4 text-center text-yellow-100 text-sm font-semibold">
                Deslogue a conta no jogo para usar o Workshop.
            </p>
        </div>
    <?php else: ?>
        <div class="max-w-xl mx-auto px-4 space-y-6">
            <div class="bg-zinc-900/60 border border-zinc-800 rounded p-4 flex items-center justify-between gap-4">
                <div>
                    <p class="text-[10px] uppercase font-black text-zinc-500 tracking-widest">Melhorar item</p>
                    <p class="text-zinc-100 font-bold text-sm mt-1" x-text="item ? item.name : 'Nenhum item selecionado'">Nenhum item selecionado</p>
                </div>
                <div class="text-right">
                    <p class="text-[10px] uppercase font-black text-zinc-500 tracking-widest">Saldo</p>
                    <p class="text-emerald-400 font-bold text-sm"><?= e(number_format($balance, 0, ',', '.')) ?> <?= e($coinName) ?></p>
                </div>
            </div>

            <!-- Painel -->
            <div class="bg-zinc-900/50 border border-zinc-800 rounded overflow-hidden shadow-2xl">
                <template x-if="!item && !loading">
                    <div class="p-8 text-center text-zinc-500 text-sm">
                        Selecione um item do baú abaixo para melhorar.
                    </div>
                </template>

                <template x-if="item">
                    <div>
                        <div class="p-4 border-b border-zinc-800 flex gap-4 items-start">
                            <div class="w-16 h-16 shrink-0 rounded border border-zinc-800 bg-zinc-950/80 flex items-center justify-center p-2">
                                <img :src="item.image_url" class="max-w-full max-h-full object-contain" alt="" />
                            </div>
                            <div class="flex-1 min-w-0">
                                <h2 class="text-base font-bold text-zinc-100" x-text="item.name"></h2>
                                <p class="text-xs text-zinc-500 mt-1" x-text="item.summary"></p>
                                <div class="mt-3 flex flex-wrap items-center gap-2 text-[10px] font-bold uppercase tracking-wider">
                                    <span class="px-2 py-1 rounded bg-zinc-950 border border-zinc-800 text-zinc-500">Agora</span>
                                    <span class="text-zinc-400 normal-case tracking-normal font-semibold" x-text="item.summary"></span>
                                    <span class="text-zinc-700">→</span>
                                    <span class="px-2 py-1 rounded bg-sky-950/40 border border-sky-800/60 text-sky-400">Depois</span>
                                    <span class="text-sky-300/90 normal-case tracking-normal font-semibold" x-text="previewSummary"></span>
                                </div>
                            </div>
                        </div>

                        <form method="POST" :action="upgradeUrl" class="divide-y divide-zinc-800/80" @submit="submitting = true">
                            <input type="hidden" name="_token" :value="csrf">
                            <input type="hidden" name="hex" :value="selectedHex">

                            <div class="px-4 py-3.5 flex items-center gap-3" x-show="canShowLevel">
                                <input type="checkbox" class="rounded border-zinc-700 bg-zinc-950 text-sky-500 focus:ring-sky-600" x-model="form.useLevel">
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-semibold text-zinc-200">Nível</p>
                                    <p class="text-[11px] text-zinc-500" x-text="'+' + item.current.level + ' → +' + form.level"></p>
                                </div>
                                <div class="flex items-center gap-1.5" x-show="form.useLevel">
                                    <button type="button" class="w-8 h-8 rounded border border-zinc-700 bg-zinc-950 text-zinc-300 hover:border-zinc-500" @click="form.level = Math.max(item.current.level + 1, form.level - 1)">−</button>
                                    <span class="w-10 text-center font-bold text-zinc-100" x-text="'+' + form.level"></span>
                                    <button type="button" class="w-8 h-8 rounded border border-zinc-700 bg-zinc-950 text-zinc-300 hover:border-zinc-500" @click="form.level = Math.min(item.options.max_level, form.level + 1)">+</button>
                                </div>
                                <input type="hidden" name="level" :value="form.useLevel ? form.level : ''">
                                <span class="text-xs font-bold text-zinc-500 w-24 text-right shrink-0" x-text="levelCost + ' ' + coinName"></span>
                            </div>

                            <div class="px-4 py-3.5 flex items-center gap-3" x-show="canShowOption">
                                <input type="checkbox" class="rounded border-zinc-700 bg-zinc-950 text-sky-500 focus:ring-sky-600" x-model="form.useOption">
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-semibold text-zinc-200">Opção adicional</p>
                                    <p class="text-[11px] text-zinc-500" x-text="'+' + item.current.additional + ' → +' + form.additional"></p>
                                </div>
                                <div class="flex items-center gap-1.5" x-show="form.useOption">
                                    <button type="button" class="w-8 h-8 rounded border border-zinc-700 bg-zinc-950 text-zinc-300 hover:border-zinc-500" @click="form.additional = Math.max(item.current.additional + 4, form.additional - 4)">−</button>
                                    <span class="w-10 text-center font-bold text-zinc-100" x-text="'+' + form.additional"></span>
                                    <button type="button" class="w-8 h-8 rounded border border-zinc-700 bg-zinc-950 text-zinc-300 hover:border-zinc-500" @click="form.additional = Math.min(28, form.additional + 4)">+</button>
                                </div>
                                <input type="hidden" name="additional" :value="form.useOption ? form.additional : ''">
                                <span class="text-xs font-bold text-zinc-500 w-24 text-right shrink-0" x-text="optionCost + ' ' + coinName"></span>
                            </div>

                            <div class="px-4 py-3.5 space-y-3" x-show="canShowExcellent">
                                <div class="flex items-center justify-between gap-3">
                                    <div>
                                        <p class="text-sm font-semibold text-zinc-200">Opções excelentes</p>
                                        <p class="text-[10px] text-zinc-500 mt-0.5"
                                            x-text="'Limite: ' + currentExcellentCount + '/' + (item.options.max_excellent || 6)"></p>
                                    </div>
                                    <span class="text-xs font-bold text-zinc-500 shrink-0" x-text="excellentCost + ' ' + coinName"></span>
                                </div>
                                <div class="space-y-2">
                                    <template x-for="opt in availableExcellent" :key="opt.id">
                                        <label class="flex items-center gap-3 rounded border border-zinc-800 bg-zinc-950/50 px-3 py-2.5 transition-colors"
                                            :class="form.excellent[opt.id] || excellentSlotsLeft > 0 ? 'cursor-pointer hover:border-zinc-600' : 'opacity-40 cursor-not-allowed'">
                                            <input type="checkbox"
                                                class="rounded border-zinc-700 bg-zinc-950 text-sky-500 focus:ring-sky-600"
                                                :name="'excellent[' + opt.id + ']'"
                                                value="1"
                                                :disabled="!form.excellent[opt.id] && excellentSlotsLeft <= 0"
                                                @change="clampExcellent(opt.id)"
                                                x-model="form.excellent[opt.id]">
                                            <span class="flex-1 text-sm text-zinc-300" x-text="opt.label"></span>
                                            <span class="text-[11px] font-bold text-zinc-500" x-text="(attrs.excellent?.price || 0) + ' ' + coinName"></span>
                                        </label>
                                    </template>
                                </div>
                            </div>

                            <div class="px-4 py-3.5 flex items-center gap-3" x-show="canShowLuck">
                                <input type="checkbox" class="rounded border-zinc-700 bg-zinc-950 text-sky-500 focus:ring-sky-600" x-model="form.luck" name="luck" value="1">
                                <p class="flex-1 text-sm font-semibold text-zinc-200">Luck</p>
                                <span class="text-xs font-bold text-zinc-500 w-24 text-right shrink-0" x-text="(form.luck ? (attrs.luck.price||0) : 0) + ' ' + coinName"></span>
                            </div>

                            <div class="px-4 py-3.5 flex items-center gap-3" x-show="canShowSkill">
                                <input type="checkbox" class="rounded border-zinc-700 bg-zinc-950 text-sky-500 focus:ring-sky-600" x-model="form.skill" name="skill" value="1">
                                <p class="flex-1 text-sm font-semibold text-zinc-200">Skill</p>
                                <span class="text-xs font-bold text-zinc-500 w-24 text-right shrink-0" x-text="(form.skill ? (attrs.skill.price||0) : 0) + ' ' + coinName"></span>
                            </div>

                            <div class="px-4 py-3.5 flex items-center gap-3" x-show="canShowAncient">
                                <input type="checkbox" class="rounded border-zinc-700 bg-zinc-950 text-sky-500 focus:ring-sky-600" x-model="form.useAncient">
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-semibold text-zinc-200">Ancient</p>
                                    <p class="text-[11px] text-zinc-500" x-text="'Tier ' + item.current.ancient + ' → ' + form.ancient"></p>
                                </div>
                                <select class="bg-zinc-950 border border-zinc-700 rounded px-2 py-1.5 text-sm text-zinc-200" x-show="form.useAncient" x-model.number="form.ancient" name="ancient">
                                    <template x-for="tier in availableAncientTiers" :key="tier">
                                        <option :value="tier" x-text="'Tier ' + (tier === 1 ? 'I' : 'II')"></option>
                                    </template>
                                </select>
                                <span class="text-xs font-bold text-zinc-500 w-24 text-right shrink-0" x-text="ancientCost + ' ' + coinName"></span>
                            </div>

                            <div class="px-4 py-3.5 space-y-3" x-show="canShowHarmony">
                                <div class="flex items-center gap-3">
                                    <input type="checkbox" class="rounded border-zinc-700 bg-zinc-950 text-sky-500 focus:ring-sky-600" x-model="form.useHarmony">
                                    <p class="flex-1 text-sm font-semibold text-zinc-200">Harmony</p>
                                    <span class="text-xs font-bold text-zinc-500 w-24 text-right shrink-0" x-text="harmonyCost + ' ' + coinName"></span>
                                </div>
                                <div x-show="form.useHarmony">
                                    <select class="w-full bg-zinc-950 border border-zinc-700 rounded px-3 py-2.5 text-sm text-zinc-200" name="harmony" x-model.number="form.harmony">
                                        <option value="0">Selecione…</option>
                                        <template x-for="opt in item.options.harmony_options" :key="opt.value">
                                            <option :value="opt.value" x-text="opt.label"></option>
                                        </template>
                                    </select>
                                </div>
                            </div>

                            <div class="px-4 py-3.5 flex items-center gap-3" x-show="canShow380">
                                <input type="checkbox" class="rounded border-zinc-700 bg-zinc-950 text-sky-500 focus:ring-sky-600" x-model="form.item_380" name="item_380" value="1">
                                <p class="flex-1 text-sm font-semibold text-zinc-200">Opção 380</p>
                                <span class="text-xs font-bold text-zinc-500 w-24 text-right shrink-0" x-text="(form.item_380 ? (attrs.item_380.price||0) : 0) + ' ' + coinName"></span>
                            </div>

                            <div class="px-4 py-3.5 space-y-3" x-show="canShowSockets">
                                <div class="flex items-center gap-3">
                                    <input type="checkbox" class="rounded border-zinc-700 bg-zinc-950 text-sky-500 focus:ring-sky-600" x-model="form.useSockets">
                                    <p class="flex-1 text-sm font-semibold text-zinc-200">Sockets</p>
                                    <span class="text-xs font-bold text-zinc-500 w-24 text-right shrink-0" x-text="socketCost + ' ' + coinName"></span>
                                </div>
                                <div class="space-y-3" x-show="form.useSockets">
                                    <template x-for="slot in item.options.max_sockets" :key="slot">
                                        <div>
                                            <label class="text-[10px] uppercase font-black text-zinc-500 tracking-widest" x-text="'Socket ' + slot"></label>
                                            <select class="w-full mt-1 bg-zinc-950 border border-zinc-700 rounded px-3 py-2.5 text-sm text-zinc-200"
                                                :name="'sockets[' + (slot-1) + ']'"
                                                x-model.number="form.sockets[slot-1]">
                                                <option value="255">Vazio / sem socket</option>
                                                <template x-for="(seeds, group) in item.options.socket_seeds" :key="group">
                                                    <optgroup :label="group">
                                                        <template x-for="(label, byte) in seeds" :key="byte">
                                                            <option :value="byte" x-text="label"></option>
                                                        </template>
                                                    </optgroup>
                                                </template>
                                            </select>
                                        </div>
                                    </template>
                                </div>
                            </div>

                            <div class="px-4 py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-zinc-950/40" x-show="hasAnyUpgrade">
                                <div>
                                    <p class="text-[10px] uppercase font-black text-zinc-500 tracking-widest">Total</p>
                                    <p class="text-xl font-extrabold text-zinc-100" x-text="totalCost + ' ' + coinName"></p>
                                </div>
                                <div class="flex items-center gap-3">
                                    <span class="text-[10px] font-bold uppercase tracking-wider text-emerald-400 bg-emerald-950/40 border border-emerald-800/50 rounded-full px-3 py-1">
                                        Sucesso garantido
                                    </span>
                                    <button type="submit"
                                        class="px-5 py-2.5 rounded bg-gradient-to-r from-blue-700/50 via-blue-800/50 to-blue-900/50 hover:from-blue-600/50 border border-blue-500/50 text-white text-xs font-bold uppercase tracking-wider disabled:opacity-40"
                                        :disabled="totalCost <= 0 || submitting || loading">
                                        Melhorar item
                                    </button>
                                </div>
                            </div>

                            <div class="px-4 py-6 text-center text-sm text-zinc-500" x-show="!hasAnyUpgrade">
                                Este item já está no máximo das opções liberadas.
                            </div>
                        </form>
                    </div>
                </template>

                <div x-show="loading" class="p-8 text-center text-sm text-zinc-500">Carregando item…</div>
                <div x-show="error" class="px-4 py-3 text-sm text-red-300 bg-red-950/30 border-t border-red-900/50" x-text="error"></div>
            </div>

            <!-- Baú -->
            <div class="space-y-3">
                <p class="text-[10px] uppercase font-black text-zinc-500 tracking-widest">Seu baú</p>

                <div class="p-2 grid grid-cols-8 gap-1 bg-zinc-900/50 border border-zinc-800 rounded shadow-2xl">
                    <?php for ($i = 0; $i < $vaultLines; $i++): ?>
                        <?php for ($j = 0; $j < 8; $j++): ?>
                            <?php if (isset($vaultItems[$i][$j])): ?>
                                <?php
                                $item = $vaultItems[$i][$j];
                                $isAncient = !empty($item['is_ancient']);
                                $isExcellent = !empty($item['is_excellent']);
                                $canWorkshop = !empty($item['active_workshop']);
                                $borderClass = $isAncient
                                    ? 'border-yellow-900/50 bg-yellow-950/10'
                                    : ($isExcellent ? 'border-blue-900/50 bg-blue-950/20' : 'border-zinc-800');
                                $slotClass = $canWorkshop
                                    ? 'hover:border-sky-500 cursor-pointer'
                                    : 'opacity-40 cursor-not-allowed grayscale';
                                ?>
                                <div
                                    class="bg-zinc-950/80 border rounded flex items-center justify-center relative select-none transition-all aspect-square <?= e($borderClass) ?> <?= e($slotClass) ?>"
                                    style="grid-column: span <?= e($item['x']) ?>; grid-row: span <?= e($item['y']) ?>;"
                                    :class="selectedHex === '<?= e($item['hex']) ?>' ? 'ring-2 ring-sky-400 ring-inset border-sky-500' : ''"
                                    x-data="marketItemTooltip()"
                                    @mouseenter="showItemTooltip()"
                                    @mouseleave="showTooltip = false"
                                    @mousemove="updatePos($event)"
                                    <?php if ($canWorkshop): ?>
                                    @click="$dispatch('workshop-select', '<?= e($item['hex']) ?>')"
                                    <?php endif; ?>
                                    title="<?= e($canWorkshop ? ($item['name'] ?? '') : 'Item não liberado para o Workshop') ?>">
                                    <img src="<?= e(item_image($item['image'])) ?>"
                                        class="object-fit drop-shadow-[0_2px_8px_rgba(0,0,0,0.8)] p-1 pointer-events-none"
                                        alt="<?= e($item['name'] ?? '') ?>" />
                                    <?php if (!empty($item['level'])): ?>
                                        <span class="absolute bottom-0.5 right-0.5 text-[9px] font-black text-amber-300 bg-zinc-950/80 px-1 rounded pointer-events-none">+<?= e($item['level']) ?></span>
                                    <?php endif; ?>
                                    <?php if (!$canWorkshop): ?>
                                        <span class="absolute top-0.5 left-0.5 text-[8px] font-black uppercase text-red-400 bg-zinc-950/90 px-1 rounded pointer-events-none">Bloq.</span>
                                    <?php endif; ?>

                                    <template x-teleport="body">
                                        <div x-show="showTooltip"
                                            x-ref="tooltip"
                                            x-transition:enter="transition ease-out duration-100"
                                            x-transition:enter-start="opacity-0 scale-95"
                                            x-transition:enter-end="opacity-100 scale-100"
                                            x-transition:leave="transition ease-in duration-75"
                                            x-transition:leave-start="opacity-100 scale-100"
                                            x-transition:leave-end="opacity-0 scale-95"
                                            :style="`left: ${posX}px; top: ${posY}px;`"
                                            class="fixed z-50 pointer-events-none max-w-md bg-zinc-950/95 border <?= e($isAncient ? 'border-yellow-500/40 shadow-yellow-950/50' : ($isExcellent ? 'border-blue-500/40 shadow-blue-950/50' : 'border-zinc-800/80 shadow-2xl')) ?> rounded p-4 backdrop-blur-sm text-sm min-w-[240px]">
                                            <div class="flex flex-col items-center text-center gap-2 mb-2">
                                                <div class="size-16 rounded border flex items-center justify-center <?= e($isAncient ? 'border-yellow-500/30 bg-yellow-900/10' : ($isExcellent ? 'border-blue-500/30 bg-blue-900/10' : 'border-zinc-800 bg-zinc-900/40')) ?> p-2">
                                                    <img src="<?= e(item_image($item['image'])) ?>" class="w-full h-full object-contain" alt="" />
                                                </div>
                                                <h3 class="font-medium leading-tight <?= e($isAncient ? 'text-yellow-300 font-bold' : ($isExcellent ? 'text-blue-400 font-bold' : 'text-zinc-100')) ?>">
                                                    <?= e($item['name'] ?? 'Item') ?>
                                                </h3>
                                                <p class="text-[11px] text-zinc-400 font-semibold tracking-wider">
                                                    Level: +<?= e((int) ($item['level'] ?? 0)) ?>
                                                </p>
                                            </div>
                                            <?php if (empty($item['is_stackable']) && !empty($item['tooltip_html'])): ?>
                                                <div class="space-y-1 font-medium tracking-wide text-xs text-center">
                                                    <?= $item['tooltip_html'] ?>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </template>
                                </div>
                            <?php else: ?>
                                <div class="aspect-square bg-zinc-950/40 border border-zinc-900/80 rounded"></div>
                            <?php endif; ?>
                        <?php endfor; ?>
                    <?php endfor; ?>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<?= view('market.item.tooltip-loader') ?>

<script>
    function workshopApp(cfg) {
        return {
            ...cfg,
            selectedHex: null,
            item: null,
            loading: false,
            submitting: false,
            error: '',
            form: {
                useLevel: false,
                level: 0,
                useOption: false,
                additional: 0,
                excellent: {},
                luck: false,
                skill: false,
                useAncient: false,
                ancient: 1,
                useHarmony: false,
                harmony: 0,
                useSockets: false,
                sockets: [255, 255, 255, 255, 255],
                item_380: false,
            },
            get selectedExcellentCount() {
                if (!this.form.excellent) return 0;
                return Object.values(this.form.excellent).filter(Boolean).length;
            },
            get ownedExcellentCount() {
                if (!this.item?.current?.excellent) return 0;
                return Object.values(this.item.current.excellent).filter(Boolean).length;
            },
            get currentExcellentCount() {
                return this.ownedExcellentCount + this.selectedExcellentCount;
            },
            get excellentSlotsLeft() {
                if (!this.item) return 0;
                const max = this.item.options.max_excellent ?? 6;
                return Math.max(0, max - this.currentExcellentCount);
            },
            get availableExcellent() {
                if (!this.item) return [];
                const out = [];
                const map = this.item.options.excellent || {};
                for (const key of Object.keys(map)) {
                    const id = key.replace('option_', '');
                    if (!this.item.current.excellent[id]) {
                        out.push({
                            id,
                            label: map[key]
                        });
                    }
                }
                return out;
            },
            get availableAncientTiers() {
                if (!this.item) return [];
                const tiers = this.item.options.ancient_tiers || [0, 0];
                const current = this.item.current.ancient || 0;
                const out = [];
                if (current < 1 && (tiers[0] || 0) > 0) out.push(1);
                if (current < 2 && (tiers[1] || 0) > 0) out.push(2);
                return out;
            },
            get canShowLevel() {
                return !!(this.item && this.attrs.level?.enabled && this.item.current.level < this.item.options.max_level);
            },
            get canShowOption() {
                return !!(this.item && this.attrs.option?.enabled && this.item.current.additional < 28);
            },
            get canShowExcellent() {
                if (!this.item || !this.attrs.excellent?.enabled || !this.item.options.can_excellent) return false;
                const max = this.item.options.max_excellent ?? 6;
                return this.ownedExcellentCount < max && this.availableExcellent.length > 0;
            },
            get canShowLuck() {
                return !!(this.item && this.attrs.luck?.enabled && !this.item.current.luck);
            },
            get canShowSkill() {
                return !!(this.item && this.attrs.skill?.enabled && this.item.options.can_skill && !this.item.current.skill);
            },
            get canShowAncient() {
                return !!(this.item && this.attrs.ancient?.enabled && this.item.options.can_ancient && this.availableAncientTiers.length);
            },
            get canShowHarmony() {
                return !!(this.item && this.attrs.harmony?.enabled && this.item.options.can_harmony && !(this.item.current.harmony > 0));
            },
            get canShow380() {
                return !!(this.item && this.attrs.item_380?.enabled && this.item.options.can_380 && !this.item.current.item_380);
            },
            get canShowSockets() {
                return !!(this.item && this.attrs.socket?.enabled && this.item.options.sockets_global && this.item.options.can_socket);
            },
            get hasAnyUpgrade() {
                return this.canShowLevel || this.canShowOption || this.canShowExcellent ||
                    this.canShowLuck || this.canShowSkill || this.canShowAncient ||
                    this.canShowHarmony || this.canShow380 || this.canShowSockets;
            },
            get levelCost() {
                if (!this.form.useLevel || !this.item) return 0;
                const steps = Math.max(0, this.form.level - this.item.current.level);
                return steps * (this.attrs.level?.price || 0);
            },
            get optionCost() {
                if (!this.form.useOption || !this.item) return 0;
                const steps = Math.max(0, (this.form.additional - this.item.current.additional) / 4);
                return steps * (this.attrs.option?.price || 0);
            },
            get excellentCost() {
                return this.selectedExcellentCount * (this.attrs.excellent?.price || 0);
            },
            get ancientCost() {
                if (!this.form.useAncient || !this.item) return 0;
                if (this.form.ancient <= this.item.current.ancient) return 0;
                return this.attrs.ancient?.price || 0;
            },
            get harmonyCost() {
                if (!this.form.useHarmony || !this.item) return 0;
                if (!this.form.harmony || this.form.harmony === this.item.current.harmony) return 0;
                return this.attrs.harmony?.price || 0;
            },
            get socketCost() {
                if (!this.form.useSockets || !this.item) return 0;
                let n = 0;
                for (let i = 0; i < (this.item.options.max_sockets || 0); i++) {
                    if ((this.form.sockets[i] ?? 255) !== (this.item.current.sockets[i] ?? 255)) n++;
                }
                return n * (this.attrs.socket?.price || 0);
            },
            get totalCost() {
                let t = this.levelCost + this.optionCost + this.excellentCost + this.ancientCost + this.harmonyCost + this.socketCost;
                if (this.form.luck) t += (this.attrs.luck?.price || 0);
                if (this.form.skill) t += (this.attrs.skill?.price || 0);
                if (this.form.item_380) t += (this.attrs.item_380?.price || 0);
                return t;
            },
            get previewSummary() {
                if (!this.item) return '';
                const c = this.item.current;
                const level = this.form.useLevel ? this.form.level : c.level;
                const add = this.form.useOption ? this.form.additional : c.additional;
                let exe = Object.values(c.excellent).filter(Boolean).length + this.selectedExcellentCount;
                const parts = ['+' + level];
                if (add > 0) parts.push('opção +' + add);
                if (exe > 0) parts.push(exe + ' exc.');
                if (c.luck || this.form.luck) parts.push('Luck');
                if (c.skill || this.form.skill) parts.push('Skill');
                return parts.join(' • ');
            },
            clampExcellent(id) {
                if (!this.item || !this.form.excellent[id]) return;
                const max = this.item.options.max_excellent ?? 6;
                if (this.ownedExcellentCount + this.selectedExcellentCount > max) {
                    this.form.excellent[id] = false;
                }
            },
            async selectItem(hex) {
                this.selectedHex = hex;
                this.loading = true;
                this.error = '';
                this.item = null;
                try {
                    const body = new FormData();
                    body.append('hex', hex);
                    body.append('_token', this.csrf);
                    const res = await fetch(this.inspectUrl, {
                        method: 'POST',
                        body,
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json'
                        }
                    });
                    const json = await res.json();
                    if (!json.ok) throw new Error(json.message || 'Falha ao carregar item');
                    this.item = json.item;
                    this.resetForm();
                } catch (e) {
                    this.error = e.message || 'Erro';
                } finally {
                    this.loading = false;
                    this.$nextTick(() => window.lucide?.createIcons?.());
                }
            },
            resetForm() {
                const c = this.item.current;
                const excellent = {};
                const map = this.item.options.excellent || {};
                for (const k of Object.keys(map)) {
                    const idx = k.replace('option_', '');
                    if (!c.excellent[idx]) excellent[idx] = false;
                }
                const tiers = this.item.options.ancient_tiers || [0, 0];
                let nextAncient = 0;
                if (c.ancient < 1 && (tiers[0] || 0) > 0) nextAncient = 1;
                else if (c.ancient < 2 && (tiers[1] || 0) > 0) nextAncient = 2;

                this.form = {
                    useLevel: false,
                    level: Math.min(c.level + 1, this.item.options.max_level),
                    useOption: false,
                    additional: Math.min(c.additional + 4, 28),
                    excellent,
                    luck: false,
                    skill: false,
                    useAncient: false,
                    ancient: nextAncient || 1,
                    useHarmony: false,
                    harmony: 0,
                    useSockets: false,
                    sockets: [...(c.sockets || [255, 255, 255, 255, 255])],
                    item_380: false,
                };
            },
        };
    }
</script>