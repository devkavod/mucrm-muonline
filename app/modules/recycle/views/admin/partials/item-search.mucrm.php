
<div class="relative"
    x-data="{
        open: false,
        search: '',
        selected: '<?= e($selectedItemId ?? '') ?>',
        items: <?= e(json_encode($shopItems, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE)) ?>,
        get filtered() {
            const q = (this.search || '').toLowerCase().trim();
            const list = !q
                ? this.items
                : this.items.filter(i => (i.label || '').toLowerCase().includes(q));
            return list.slice(0, 80);
        },
        current() {
            return this.items.find(i => String(i.id) === String(this.selected)) || null;
        },
        pick(item) {
            this.selected = String(item.id);
            this.open = false;
            this.search = '';
        }
    }"
    @click.away="open = false">
    <label class="block text-xs font-semibold text-zinc-600 mb-1">Item do catálogo (shopping)</label>
    <input type="hidden" name="item_proto_id" :value="selected">

    <button type="button" @click="open = !open"
        class="w-full flex items-center gap-3 rounded-xl border border-zinc-200 bg-white px-3 py-2.5 text-left hover:border-zinc-400 transition-colors">
        <template x-if="current()">
            <img :src="current().image" alt="" class="w-8 h-8 object-contain rounded bg-zinc-50 border border-zinc-100 shrink-0" />
        </template>
        <template x-if="!current()">
            <span class="w-8 h-8 rounded bg-zinc-100 border border-zinc-200 shrink-0 flex items-center justify-center text-zinc-400 text-[10px]">?</span>
        </template>
        <span class="flex-1 min-w-0 text-sm font-semibold text-zinc-900 truncate"
            x-text="current() ? current().label : 'Clique e digite para buscar o item...'"></span>
        <i data-lucide="chevrons-up-down" class="size-4 text-zinc-400 shrink-0"></i>
    </button>

    <div x-show="open" x-cloak x-transition
        class="absolute z-50 mt-2 w-full rounded-xl border border-zinc-200 bg-white shadow-xl overflow-hidden">
        <div class="p-2 border-b border-zinc-100">
            <input type="text" x-model="search" x-ref="searchInput" @keydown.escape.window="open = false"
                placeholder="Digite o nome do item..."
                class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm outline-none focus:border-zinc-400"
                @click.stop />
        </div>
        <div class="max-h-64 overflow-y-auto">
            <template x-for="item in filtered" :key="item.id">
                <button type="button" @click="pick(item)"
                    class="w-full flex items-center gap-3 px-3 py-2 text-left hover:bg-zinc-50 border-b border-zinc-50 last:border-0"
                    :class="String(selected) === String(item.id) ? 'bg-emerald-50' : ''">
                    <img :src="item.image" alt="" class="w-8 h-8 object-contain rounded bg-zinc-50 border border-zinc-100 shrink-0" />
                    <span class="text-xs font-medium text-zinc-800 truncate" x-text="item.label"></span>
                </button>
            </template>
            <p x-show="filtered.length === 0" class="px-3 py-4 text-xs text-zinc-400 text-center">Nenhum item encontrado.</p>
        </div>
        <p class="px-3 py-1.5 text-[10px] text-zinc-400 bg-zinc-50 border-t border-zinc-100">Mostrando até 80 resultados — refine a busca.</p>
    </div>
</div>
