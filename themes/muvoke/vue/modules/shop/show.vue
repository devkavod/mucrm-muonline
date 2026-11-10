<script setup>
import { computed, ref } from 'vue'
import { Link, useForm } from '@inertiajs/vue3'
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

/** Classe de uma opção marcável (luck, skill, excelente, ancient, 380). */
function optionClass(on, disabled = false) {
    return [
        'flex cursor-pointer items-center gap-3 rounded-xl border px-4 py-3 text-sm font-semibold transition-colors',
        on ? 'border-blue-400/70 bg-blue-950/60 text-blue-100' : 'border-zinc-800 bg-black/25 text-zinc-300 hover:border-zinc-600',
        disabled ? 'cursor-not-allowed opacity-40' : '',
    ]
}
</script>

<template>
    <nav class="flex flex-wrap items-center gap-1.5 text-xs text-zinc-500">
        <Link :href="route('shoppings')" class="hover:text-blue-300">Shoppings</Link>
        <span class="text-zinc-700">/</span>
        <Link :href="route('shoppings.category', { category: category.slug })" class="hover:text-blue-300">{{ category?.name }}</Link>
        <span class="text-zinc-700">/</span>
        <Link :href="route('shoppings.category.subcategory', { category: category.slug, subcategory: subCategory.slug })" class="hover:text-blue-300">{{ subCategory?.name }}</Link>
    </nav>

    <form class="grid items-start gap-5 lg:grid-cols-[320px_1fr]" @submit.prevent="submit">
        <aside class="card overflow-hidden lg:sticky lg:top-24">
            <div class="relative flex h-56 items-center justify-center bg-[radial-gradient(circle,rgba(255,138,28,0.16),transparent_65%)]">
                <img :src="itemImage(item?.proto?.image)" :alt="item?.proto?.name || ''" class="h-28 w-28 object-contain drop-shadow-[0_8px_20px_rgba(0,0,0,0.8)]" />
                <span v-if="Number(form.level) > 0" class="chip-gold absolute right-4 top-4">+{{ form.level }}</span>
            </div>
            <div class="border-t border-zinc-800 p-5">
                <h1 class="font-display text-xl font-extrabold text-white">{{ item?.proto?.name }}</h1>
                <div class="mt-3 flex flex-wrap gap-1.5">
                    <span v-if="form.luck" class="chip">Luck</span>
                    <span v-if="form.skill" class="chip">Skill</span>
                    <span v-if="selectedCount" class="chip" :class="'text-sky-400'">{{ selectedCount }} excellent</span>
                    <span v-if="form.ancient" class="chip-gold">Ancient</span>
                    <span v-if="form.item_380" class="chip">380</span>
                </div>
                <div class="mt-5 rounded-2xl border border-zinc-800 bg-black/35 px-4 py-3">
                    <p class="text-xs text-zinc-500">Total</p>
                    <p class="font-display text-3xl font-extrabold text-white">{{ money(total) }} <span class="text-sm font-bold text-blue-400">{{ coin?.name }}</span></p>
                </div>
                <button type="submit" class="btn-primary btn-lg mt-4 w-full" :disabled="form.processing">{{ form.processing ? 'Comprando...' : 'Comprar item' }}</button>
            </div>
        </aside>

        <div class="card min-w-0 overflow-hidden">
            <div class="card-head">
                <h2 class="card-title">Monte seu item</h2>
                <span v-if="maxExcellent" class="chip">{{ selectedCount }} / {{ maxExcellent }} excellent</span>
            </div>

            <div class="space-y-6 p-5 sm:p-6">
                <p v-if="notice" class="rounded-xl border border-blood-500/40 bg-blood-950/50 px-4 py-3 text-sm text-blood-200">{{ notice }}</p>

                <div v-if="Number(subCategory?.level) > 0">
                    <p class="label mb-2">Level do item</p>
                    <div class="flex flex-wrap gap-1.5">
                        <button
                            v-for="(_, level) in Number(subCategory.level) + 1"
                            :key="level"
                            type="button"
                            :class="['h-10 min-w-11 rounded-xl border px-3 font-display text-sm font-extrabold transition-colors', String(level) === form.level ? 'border-blue-400/70 bg-blue-950/70 text-blue-200' : 'border-zinc-800 bg-black/25 text-zinc-400 hover:border-zinc-600 hover:text-white']"
                            @click="form.level = String(level)"
                        >
                            +{{ level }}
                        </button>
                    </div>
                </div>

                <div v-if="subCategory?.luck || subCategory?.skill" class="grid gap-2.5 sm:grid-cols-2">
                    <label v-if="subCategory?.luck" :class="optionClass(form.luck)">
                        <input v-model="form.luck" type="checkbox" class="h-4 w-4" />
                        Luck <span class="font-normal text-zinc-500">(Soul +25% / Crítico +5%)</span>
                    </label>
                    <label v-if="subCategory?.skill" :class="optionClass(form.skill)">
                        <input v-model="form.skill" type="checkbox" class="h-4 w-4" />
                        Weapon skill
                    </label>
                </div>

                <div v-if="excellent.length">
                    <p class="label mb-2">Opções excellent</p>
                    <div class="grid gap-2.5 sm:grid-cols-2">
                        <label
                            v-for="[key, label] in excellent"
                            :key="excellentName(key)"
                            :class="optionClass(Boolean(form.excellents[excellentName(key)]), !form.excellents[excellentName(key)] && selectedCount >= maxExcellent)"
                        >
                            <input
                                type="checkbox"
                                class="h-4 w-4"
                                :checked="Boolean(form.excellents[excellentName(key)])"
                                @change="toggleExcellent(excellentName(key)); $event.target.checked = Boolean(form.excellents[excellentName(key)])"
                            />
                            {{ label }}
                        </label>
                    </div>
                </div>

                <div v-if="category?.ancient_active && options.can_ancient">
                    <p class="label mb-2">Ancient</p>
                    <div class="grid gap-2.5 sm:grid-cols-2">
                        <label v-if="Number(category.ancient_mode) === 1" :class="optionClass(form.ancient === 'ancient_1')">
                            <input type="checkbox" class="h-4 w-4" :checked="form.ancient === 'ancient_1'" @change="setAncient('ancient_1', $event.target.checked)" />
                            Ativar atributos ancestrais
                        </label>
                        <template v-else>
                            <label :class="optionClass(form.ancient === 'ancient_1')">
                                <input type="checkbox" class="h-4 w-4" :checked="form.ancient === 'ancient_1'" @change="setAncient('ancient_1', $event.target.checked)" />
                                Ancient tier 1 (pequeno)
                            </label>
                            <label :class="optionClass(form.ancient === 'ancient_2')">
                                <input type="checkbox" class="h-4 w-4" :checked="form.ancient === 'ancient_2'" @change="setAncient('ancient_2', $event.target.checked)" />
                                Ancient tier 2 (grande)
                            </label>
                        </template>
                    </div>
                </div>

                <label v-if="category?.use_380_active && options.can_380" :class="optionClass(form.item_380)">
                    <input v-model="form.item_380" type="checkbox" class="h-4 w-4" />
                    Ativar item 380
                </label>

                <div v-if="category?.harmony_active && options.can_harmony">
                    <p class="label mb-2">Harmony</p>
                    <select v-model="form.harmony" class="input">
                        <option value="0">Nenhum (item limpo)</option>
                        <option v-for="option in harmonyOptions" :key="option.value" :value="option.value">{{ option.label }}</option>
                    </select>
                </div>

                <div v-if="category?.socket_active && options.can_socket">
                    <p class="label mb-2">Sockets <span class="normal-case text-zinc-600">(máx. {{ options.max_sockets }})</span></p>
                    <div class="grid gap-2.5 sm:grid-cols-2">
                        <select
                            v-for="(value, index) in form.sockets"
                            :key="index"
                            :value="value"
                            class="input"
                            @change="setSocket(index, $event.target.value); $event.target.value = form.sockets[index]"
                        >
                            <option value="255">Slot {{ index + 1 }} vazio</option>
                            <optgroup v-for="[element, group] in seeds" :key="element" :label="element">
                                <option v-for="(description, id) in group || {}" :key="id" :value="id">{{ description }}</option>
                            </optgroup>
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </form>
</template>
