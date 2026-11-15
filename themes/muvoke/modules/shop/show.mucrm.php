<?php
/*
 * modules/shop/show.vue — montar e comprar um item.
 * Variáveis: $category, $subCategory, $item, $coin, $itemOptions.
 * O envio é um POST comum (campos: level, luck, skill, excellent_N, ancient_1/2, item_380, harmony, sockets[]).
 */
require_once base_path('themes/muvoke/_helpers.php');

$options    = (array) ($itemOptions ?? []);
$excellents = is_array($options['excellent'] ?? null) ? $options['excellent'] : [];
$seeds      = is_array($options['socket_seeds'] ?? null) ? $options['socket_seeds'] : [];
$harmonies  = is_array($options['harmony_options'] ?? null) ? $options['harmony_options'] : [];
$maxSockets = (int) ($options['max_sockets'] ?? 0);
$maxExc     = (int) ($subCategory->excellent_count ?? 0);
$maxLevel   = (int) ($subCategory->level ?? 0);
$coinName   = $coin['name'] ?? '';
$name       = $item->proto->name ?? '';

$excNames = [];
foreach ($excellents as $key => $label) {
    $excNames[] = 'excellent_' . str_replace('option_', '', (string) $key);
}

$config = [
    'base'      => (float) $item->price,
    'maxExc'    => $maxExc,
    'repeat'    => (bool) ($category->repeat_socket ?? false),
    'taxes'     => [
        'excellent' => (float) ($subCategory->tax_excellent ?? 0),
        'luck'      => (float) ($subCategory->tax_luck ?? 0),
        'skill'     => (float) ($subCategory->tax_skill ?? 0),
        'level'     => (float) ($subCategory->tax_level ?? 0),
    ],
    'sockets'   => $maxSockets,
    'excellent' => $excNames,
];

$option = 'flex cursor-pointer items-center gap-3 rounded-xl border px-4 py-3 text-sm font-semibold transition-colors';
$on     = 'border-blue-400/70 bg-blue-950/60 text-blue-100';
$off    = 'border-zinc-800 bg-black/25 text-zinc-300 hover:border-zinc-600';
?>
<nav class="flex flex-wrap items-center gap-1.5 text-xs text-zinc-500">
    <a href="<?= e(to('shoppings')) ?>" class="hover:text-blue-300">Shoppings</a>
    <span class="text-zinc-700">/</span>
    <a href="<?= e(to('shoppings.category', ['category' => $category->slug])) ?>" class="hover:text-blue-300"><?= e($category->name) ?></a>
    <span class="text-zinc-700">/</span>
    <a href="<?= e(to('shoppings.category.subcategory', ['category' => $category->slug, 'subcategory' => $subCategory->slug])) ?>" class="hover:text-blue-300"><?= e($subCategory->name) ?></a>
</nav>

<form action="<?= e(to('buy.item', ['category' => $category->slug, 'subcategory' => $subCategory->slug, 'item' => $item->id])) ?>" method="POST"
    class="grid items-start gap-5 lg:grid-cols-[320px_1fr]"
    x-data="{
        cfg: <?= muvoke_json($config) ?>,
        level: '0', luck: false, skill: false, item380: false, ancient: '', harmony: '0', busy: false, notice: '',
        excellents: {},
        sockets: Array.from({ length: <?= $maxSockets ?> }, () => '255'),
        get count() { return Object.values(this.excellents).filter(Boolean).length; },
        get total() {
            let price = Number(this.cfg.base) || 0;
            price += Number(this.level || 0) * this.cfg.taxes.level;
            price += this.count * this.cfg.taxes.excellent;
            if (this.luck) price += this.cfg.taxes.luck;
            if (this.skill) price += this.cfg.taxes.skill;
            return price;
        },
        money(v) { return Number(v).toLocaleString('pt-BR'); },
        toggleExcellent(key) {
            if (!this.excellents[key] && this.count >= this.cfg.maxExc) return;
            this.excellents = { ...this.excellents, [key]: !this.excellents[key] };
        },
        setSocket(index, value) {
            const number = Number(value);
            if (!this.cfg.repeat && number < 250 && this.sockets.some((current, i) => Number(current) === number && i !== index)) {
                this.notice = 'Este atributo já foi selecionado em outro slot!';
                this.sockets[index] = '254';
            } else {
                this.notice = '';
                this.sockets[index] = value;
            }
        },
        setAncient(value, checked) { this.ancient = checked ? value : ''; }
    }"
    @submit="busy = true">
    <?= csrf() ?>

    <aside class="card overflow-hidden lg:sticky lg:top-24">
        <div class="relative flex h-56 items-center justify-center bg-[radial-gradient(circle,rgba(255,138,28,0.16),transparent_65%)]">
            <img src="<?= e(item_image($item->proto->image)) ?>" alt="<?= e($name) ?>" class="h-28 w-28 object-contain drop-shadow-[0_8px_20px_rgba(0,0,0,0.8)]" />
            <span x-show="Number(level) > 0" x-cloak class="chip-gold absolute right-4 top-4" x-text="'+' + level"></span>
        </div>
        <div class="border-t border-zinc-800 p-5">
            <h1 class="font-display text-xl font-extrabold text-white"><?= e($name) ?></h1>
            <div class="mt-3 flex flex-wrap gap-1.5">
                <span x-show="luck" x-cloak class="chip">Luck</span>
                <span x-show="skill" x-cloak class="chip">Skill</span>
                <span x-show="count" x-cloak class="chip text-sky-400" x-text="count + ' excellent'"></span>
                <span x-show="ancient" x-cloak class="chip-gold">Ancient</span>
                <span x-show="item380" x-cloak class="chip">380</span>
            </div>
            <div class="mt-5 rounded-2xl border border-zinc-800 bg-black/35 px-4 py-3">
                <p class="text-xs text-zinc-500">Total</p>
                <p class="font-display text-3xl font-extrabold text-white"><span x-text="money(total)"><?= e(muvoke_money($item->price)) ?></span> <span class="text-sm font-bold text-blue-400"><?= e($coinName) ?></span></p>
            </div>
            <button type="submit" class="btn-primary btn-lg mt-4 w-full" :disabled="busy" x-text="busy ? 'Comprando...' : 'Comprar item'">Comprar item</button>
        </div>
    </aside>

    <div class="card min-w-0 overflow-hidden">
        <div class="card-head">
            <h2 class="card-title">Monte seu item</h2>
            <?php if ($maxExc): ?><span class="chip" x-text="count + ' / ' + cfg.maxExc + ' excellent'">0 / <?= $maxExc ?> excellent</span><?php endif; ?>
        </div>

        <div class="space-y-6 p-5 sm:p-6">
            <p x-show="notice" x-cloak x-text="notice" class="rounded-xl border border-blood-500/40 bg-blood-950/50 px-4 py-3 text-sm text-blood-200"></p>
            <?php foreach (validation_errors() as $validationError): ?>
                <p class="rounded-xl border border-blood-500/40 bg-blood-950/50 px-4 py-3 text-sm text-blood-200"><?= e($validationError) ?></p>
            <?php endforeach; ?>

            <input type="hidden" name="level" :value="level" />

            <?php if ($maxLevel > 0): ?>
                <div>
                    <p class="label mb-2">Level do item</p>
                    <div class="flex flex-wrap gap-1.5">
                        <?php for ($level = 0; $level <= $maxLevel; $level++): ?>
                            <button type="button" @click="level = '<?= $level ?>'"
                                class="h-10 min-w-11 rounded-xl border px-3 font-display text-sm font-extrabold transition-colors"
                                :class="level === '<?= $level ?>' ? 'border-blue-400/70 bg-blue-950/70 text-blue-200' : 'border-zinc-800 bg-black/25 text-zinc-400 hover:border-zinc-600 hover:text-white'">+<?= $level ?></button>
                        <?php endfor; ?>
                    </div>
                </div>
            <?php endif; ?>

            <?php if (!empty($subCategory->luck) || !empty($subCategory->skill)): ?>
                <div class="grid gap-2.5 sm:grid-cols-2">
                    <?php if (!empty($subCategory->luck)): ?>
                        <label class="<?= $option ?>" :class="luck ? '<?= $on ?>' : '<?= $off ?>'">
                            <input type="checkbox" x-model="luck" class="h-4 w-4" />
                            <input type="hidden" name="luck" value="1" :disabled="!luck" />
                            <span>Luck <span class="font-normal text-zinc-500">(Soul +25% / Crítico +5%)</span></span>
                        </label>
                    <?php endif; ?>
                    <?php if (!empty($subCategory->skill)): ?>
                        <label class="<?= $option ?>" :class="skill ? '<?= $on ?>' : '<?= $off ?>'">
                            <input type="checkbox" x-model="skill" class="h-4 w-4" />
                            <input type="hidden" name="skill" value="1" :disabled="!skill" />
                            Weapon skill
                        </label>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <?php if ($excellents): ?>
                <div>
                    <p class="label mb-2">Opções excellent</p>
                    <div class="grid gap-2.5 sm:grid-cols-2">
                        <?php foreach ($excellents as $key => $label): ?>
                            <?php $field = 'excellent_' . str_replace('option_', '', (string) $key); ?>
                            <label class="<?= $option ?>"
                                :class="[excellents['<?= e($field) ?>'] ? '<?= $on ?>' : '<?= $off ?>', (!excellents['<?= e($field) ?>'] && count >= cfg.maxExc) ? 'cursor-not-allowed opacity-40' : '']">
                                <input type="checkbox" class="h-4 w-4" :checked="Boolean(excellents['<?= e($field) ?>'])"
                                    @change="toggleExcellent('<?= e($field) ?>'); $event.target.checked = Boolean(excellents['<?= e($field) ?>'])" />
                                <input type="hidden" name="<?= e($field) ?>" value="1" :disabled="!excellents['<?= e($field) ?>']" />
                                <?= e($label) ?>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <?php if (!empty($category->ancient_active) && !empty($options['can_ancient'])): ?>
                <div>
                    <p class="label mb-2">Ancient</p>
                    <div class="grid gap-2.5 sm:grid-cols-2">
                        <?php if ((int) $category->ancient_mode === 1): ?>
                            <label class="<?= $option ?>" :class="ancient === 'ancient_1' ? '<?= $on ?>' : '<?= $off ?>'">
                                <input type="checkbox" class="h-4 w-4" :checked="ancient === 'ancient_1'" @change="setAncient('ancient_1', $event.target.checked)" />
                                Ativar atributos ancestrais
                            </label>
                        <?php else: ?>
                            <label class="<?= $option ?>" :class="ancient === 'ancient_1' ? '<?= $on ?>' : '<?= $off ?>'">
                                <input type="checkbox" class="h-4 w-4" :checked="ancient === 'ancient_1'" @change="setAncient('ancient_1', $event.target.checked)" />
                                Ancient tier 1 (pequeno)
                            </label>
                            <label class="<?= $option ?>" :class="ancient === 'ancient_2' ? '<?= $on ?>' : '<?= $off ?>'">
                                <input type="checkbox" class="h-4 w-4" :checked="ancient === 'ancient_2'" @change="setAncient('ancient_2', $event.target.checked)" />
                                Ancient tier 2 (grande)
                            </label>
                        <?php endif; ?>
                        <input type="hidden" name="ancient_1" value="1" :disabled="ancient !== 'ancient_1'" />
                        <input type="hidden" name="ancient_2" value="1" :disabled="ancient !== 'ancient_2'" />
                    </div>
                </div>
            <?php endif; ?>

            <?php if (!empty($category->use_380_active) && !empty($options['can_380'])): ?>
                <label class="<?= $option ?>" :class="item380 ? '<?= $on ?>' : '<?= $off ?>'">
                    <input type="checkbox" x-model="item380" class="h-4 w-4" />
                    <input type="hidden" name="item_380" value="1" :disabled="!item380" />
                    Ativar item 380
                </label>
            <?php endif; ?>

            <?php if (!empty($category->harmony_active) && !empty($options['can_harmony'])): ?>
                <div>
                    <p class="label mb-2">Harmony</p>
                    <select name="harmony" x-model="harmony" class="input">
                        <option value="0">Nenhum (item limpo)</option>
                        <?php foreach ($harmonies as $harmony): ?>
                            <option value="<?= e($harmony['value']) ?>"><?= e($harmony['label']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            <?php endif; ?>

            <?php if (!empty($category->socket_active) && !empty($options['can_socket']) && $maxSockets > 0): ?>
                <div>
                    <p class="label mb-2">Sockets <span class="normal-case text-zinc-600">(máx. <?= $maxSockets ?>)</span></p>
                    <div class="grid gap-2.5 sm:grid-cols-2">
                        <?php for ($index = 0; $index < $maxSockets; $index++): ?>
                            <select name="sockets[]" class="input" x-model="sockets[<?= $index ?>]" @change="setSocket(<?= $index ?>, $event.target.value); $event.target.value = sockets[<?= $index ?>]">
                                <option value="255">Slot <?= $index + 1 ?> vazio</option>
                                <?php foreach ($seeds as $element => $group): ?>
                                    <optgroup label="<?= e($element) ?>">
                                        <?php foreach ((array) $group as $id => $description): ?>
                                            <option value="<?= e($id) ?>"><?= e($description) ?></option>
                                        <?php endforeach; ?>
                                    </optgroup>
                                <?php endforeach; ?>
                            </select>
                        <?php endfor; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</form>
