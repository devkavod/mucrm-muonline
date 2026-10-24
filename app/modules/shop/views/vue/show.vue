<script setup>
import { computed, ref } from 'vue'
import { Link, useForm } from '@inertiajs/vue3'
import Section from '@theme/components/Section.vue'
import { itemImage, money } from '@theme/lib/list'

const props = defineProps(['category', 'subCategory', 'item', 'coin', 'itemOptions'])

const options = computed(() => props.itemOptions || {})
const excellent = computed(() => (options.value.excellent && typeof options.value.excellent === 'object' ? Object.entries(options.value.excellent) : []))
const maxExcellent = computed(() => Number(props.subCategory?.excellent_count || 0))
const taxes = computed(() => ({
    excellent: Number(props.subCategory?.tax_excellent || 0),
    luck: Number(props.subCategory?.tax_luck || 0),
    skill: Number(props.subCategory?.tax_skill || 0),
    level: Number(props.subCategory?.tax_level || 0),
}))

const form = useForm({
    level: '0',
    luck: false,
    skill: false,
    ancient: '',
    item_380: false,
    harmony: '0',
    sockets: Array.from({ length: Number(props.itemOptions?.max_sockets || 0) }, () => '255'),
    excellents: {},
})

const notice = ref('')

const selectedCount = computed(() => Object.values(form.excellents).filter(Boolean).length)

const total = computed(() => {
    let price = Number(props.item?.price || 0)

    price += Number(form.level || 0) * taxes.value.level
    price += selectedCount.value * taxes.value.excellent

    if (form.luck) price += taxes.value.luck
    if (form.skill) price += taxes.value.skill

    return price
})

const seeds = computed(() => (options.value.socket_seeds && typeof options.value.socket_seeds === 'object' ? Object.entries(options.value.socket_seeds) : []))
const harmonyOptions = computed(() => (Array.isArray(options.value.harmony_options) ? options.value.harmony_options : []))

function excellentName(key) {
    return `excellent_${String(key).replace('option_', '')}`
}

function toggleExcellent(key) {
    if (!form.excellents[key] && selectedCount.value >= maxExcellent.value) {
        return
    }

    form.excellents = { ...form.excellents, [key]: !form.excellents[key] }
}

function setSocket(index, value) {
    const next = [...form.sockets]
    const number = Number(value)

    if (!props.category?.repeat_socket && number < 250 && next.some((current, currentIndex) => Number(current) === number && currentIndex !== index)) {
        notice.value = 'Este atributo já foi selecionado em outro slot!'
        next[index] = '254'
    } else {
        notice.value = ''
        next[index] = value
    }

    form.sockets = next
}

function setAncient(value, checked) {
    form.ancient = checked ? value : ''
}

function submit() {
    const payload = { level: form.level, harmony: form.harmony, sockets: form.sockets }

    if (form.luck) payload.luck = '1'
    if (form.skill) payload.skill = '1'
    if (form.item_380) payload.item_380 = '1'
    if (form.ancient === 'ancient_1' || form.ancient === 'both') payload.ancient_1 = '1'
    if (form.ancient === 'ancient_2') payload.ancient_2 = '1'

    Object.entries(form.excellents).forEach(([key, on]) => {
        if (on) payload[key] = '1'
    })

    form.transform(() => payload)
    form.post(route('buy.item', { category: props.category.slug, subcategory: props.subCategory.slug, item: props.item.id }))
}
</script>

<template>
    <Section :title="`Shopping / ${subCategory?.name || ''} / ${item?.proto?.name || ''}`">
        <div class="p-4">
            <Link :href="route('shoppings.category.subcategory', { category: category.slug, subcategory: subCategory.slug })" class="inline-flex rounded border border-zinc-800 px-4 py-2 text-xs font-bold uppercase tracking-widest text-zinc-500">Voltar</Link>
            <p v-if="notice" class="mt-3 rounded border border-amber-800 bg-amber-500/10 p-2 text-xs text-amber-200">{{ notice }}</p>
            <form class="mt-4 grid grid-cols-1 items-start gap-8 lg:grid-cols-12" @submit.prevent="submit">
                <div class="space-y-4 lg:col-span-4">
                    <div class="flex justify-center rounded border border-zinc-800 bg-zinc-900/20 p-12">
                        <img :src="itemImage(item?.proto?.image)" :alt="item?.proto?.name || ''" class="h-24 w-24 object-contain" />
                    </div>
                    <div class="rounded border border-zinc-800 bg-zinc-900 p-3 text-center">
                        <p class="text-3xl font-medium text-white">{{ money(total) }}</p>
                        <p class="text-sm font-bold uppercase tracking-widest text-zinc-500">{{ coin?.name }}</p>
                        <button type="submit" :disabled="form.processing" class="mt-4">{{ form.processing ? 'Aguarde...' : 'Comprar' }}</button>
                    </div>
                </div>
                <div class="space-y-4 lg:col-span-8">
                    <div class="flex items-center justify-between rounded border border-zinc-800 bg-zinc-900/40 px-4 py-2 text-xs">
                        <span>Configuração de Excelentes</span>
                        <span class="font-bold text-zinc-400">{{ selectedCount }} / {{ maxExcellent }}</span>
                    </div>
                    <label v-if="Number(subCategory?.level) > 0" class="block space-y-2 text-xs font-bold uppercase tracking-widest text-zinc-500">
                        Level do Item
                        <select v-model="form.level" class="w-full rounded border border-zinc-800 bg-zinc-900/40 px-2 py-2 text-xs normal-case text-zinc-200">
                            <option v-for="(_, level) in Number(subCategory.level) + 1" :key="level" :value="String(level)">+ {{ level }}</option>
                        </select>
                    </label>
                    <label v-if="subCategory?.luck" class="flex items-center gap-3 rounded border border-zinc-800 bg-zinc-900/40 px-2 py-2 text-xs font-semibold text-zinc-300">
                        <input v-model="form.luck" type="checkbox" />
                        Luck (Jewel of Soul +25% / Critical +5%)
                    </label>
                    <label v-if="subCategory?.skill" class="flex items-center gap-3 rounded border border-zinc-800 bg-zinc-900/40 px-2 py-2 text-xs font-semibold text-zinc-300">
                        <input v-model="form.skill" type="checkbox" />
                        Weapon skill
                    </label>
                    <label v-for="[key, label] in excellent" :key="excellentName(key)" class="flex items-center gap-3 rounded border border-zinc-800 bg-zinc-900/40 px-2 py-2 text-xs font-semibold text-zinc-300">
                        <input type="checkbox" :checked="Boolean(form.excellents[excellentName(key)])" @change="toggleExcellent(excellentName(key)); $event.target.checked = Boolean(form.excellents[excellentName(key)])" />
                        {{ label }}
                    </label>
                    <div v-if="category?.ancient_active && options.can_ancient" class="space-y-2">
                        <p class="text-[10px] font-bold uppercase tracking-widest text-zinc-500">Ancient</p>
                        <label v-if="Number(category.ancient_mode) === 1" class="flex items-center gap-3 rounded border border-zinc-800 bg-zinc-900/40 px-2 py-2 text-xs font-semibold text-zinc-300">
                            <input type="checkbox" :checked="form.ancient === 'ancient_1'" @change="setAncient('ancient_1', $event.target.checked)" />
                            Ativar Atributos Ancestrais
                        </label>
                        <template v-else>
                            <label class="flex items-center gap-3 rounded border border-zinc-800 bg-zinc-900/40 px-2 py-2 text-xs font-semibold text-zinc-300">
                                <input type="checkbox" :checked="form.ancient === 'ancient_1'" @change="setAncient('ancient_1', $event.target.checked)" />
                                Ancient Tier 1 (Pequeno)
                            </label>
                            <label class="flex items-center gap-3 rounded border border-zinc-800 bg-zinc-900/40 px-2 py-2 text-xs font-semibold text-zinc-300">
                                <input type="checkbox" :checked="form.ancient === 'ancient_2'" @change="setAncient('ancient_2', $event.target.checked)" />
                                Ancient Tier 2 (Grande)
                            </label>
                        </template>
                    </div>
                    <label v-if="category?.use_380_active && options.can_380" class="flex items-center gap-3 rounded border border-zinc-800 bg-zinc-900/40 px-2 py-2 text-xs font-semibold text-zinc-300">
                        <input v-model="form.item_380" type="checkbox" />
                        Ativar Item 380
                    </label>
                    <label v-if="category?.harmony_active && options.can_harmony" class="block space-y-2 text-[10px] font-bold uppercase tracking-widest text-zinc-500">
                        Adicional de Harmony
                        <select v-model="form.harmony" class="w-full rounded border border-zinc-800 bg-zinc-900/40 px-2 py-2 text-xs normal-case text-zinc-200">
                            <option value="0">Nenhum (Item Limpo)</option>
                            <option v-for="option in harmonyOptions" :key="option.value" :value="option.value">{{ option.label }}</option>
                        </select>
                    </label>
                    <div v-if="category?.socket_active && options.can_socket" class="space-y-2 rounded border border-zinc-800 bg-zinc-900/20 p-4">
                        <p class="text-[10px] font-semibold uppercase tracking-widest text-zinc-500">Socket System (máx. {{ options.max_sockets }})</p>
                        <select
                            v-for="(value, index) in form.sockets"
                            :key="index"
                            :value="value"
                            class="w-full rounded border border-zinc-800 bg-zinc-950 px-3 py-2 text-[11px] text-zinc-300"
                            @change="setSocket(index, $event.target.value); $event.target.value = form.sockets[index]"
                        >
                            <option value="255">Slot Vazio</option>
                            <optgroup v-for="[element, group] in seeds" :key="element" :label="element">
                                <option v-for="(description, id) in group || {}" :key="id" :value="id">{{ description }}</option>
                            </optgroup>
                        </select>
                    </div>
                </div>
            </form>
        </div>
    </Section>
</template>
