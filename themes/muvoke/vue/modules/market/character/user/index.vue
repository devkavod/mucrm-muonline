<script>
import AccountLayout from '@theme/layouts/Account.vue'

export default { layout: AccountLayout }
</script>

<script setup>
import { computed, reactive, watch } from 'vue'
import { Link, useForm } from '@inertiajs/vue3'
import Page from '@theme/components/Page.vue'
import Field from '@theme/components/Field.vue'
import { money, portrait, rows } from '@theme/lib/list'
import { characterSellSchema } from '@theme/lib/schemas'
import { rejectInvalid } from '@theme/lib/validate'

const props = defineProps(['characters', 'classes', 'columns'])

const list = computed(() => rows(props.characters))
const forms = reactive({})

watch(list, (characters) => {
    characters.forEach((character) => {
        if (!forms[character.Name]) {
            forms[character.Name] = useForm({ character: character.Name, price: '' })
        }
    })
}, { immediate: true })

function classOf(character) {
    return character.Class ?? character.class
}

function stats(character) {
    return [
        ['Força', character.Strength],
        ['Agilidade', character.Dexterity],
        ['Vitalidade', character.Vitality],
        ['Energia', character.Energy],
        props.columns?.resets ? ['Resets', character[props.columns.resets]] : null,
    ].filter(Boolean)
}

function submit(character) {
    const form = forms[character.Name]

    if (rejectInvalid(form, characterSellSchema)) return
    form.post(route('plugins.market.character.store'))
}
</script>

<template>
    <Page title="Vender personagem" description="Defina o preço e anuncie seu personagem no mercado." :crumbs="[{ label: 'Painel', href: route('user.panel') }]">
        <template #actions>
            <Link :href="route('plugins.market.character.ads')" class="btn-ghost btn-sm">Meus anúncios</Link>
        </template>

        <div v-if="list.length" class="space-y-4">
            <article v-for="character in list" :key="character.Name" class="grid gap-5 rounded-2xl border border-zinc-800 bg-black/25 p-5 lg:grid-cols-[200px_1fr]">
                <div class="flex items-center gap-4 lg:flex-col lg:text-center">
                    <img :src="portrait(character.Avatar)" alt="" class="h-20 w-20 rounded-2xl border border-zinc-800 object-cover lg:h-28 lg:w-28" />
                    <div class="min-w-0">
                        <p class="truncate font-display text-lg font-extrabold text-white">{{ character.Name }}</p>
                        <p class="text-xs text-zinc-500">{{ classes?.[classOf(character)]?.name }}</p>
                    </div>
                </div>

                <form class="space-y-4" novalidate @submit.prevent="submit(character)">
                    <div class="grid grid-cols-2 gap-2 sm:grid-cols-5">
                        <div v-for="[label, value] in stats(character)" :key="label" class="rounded-xl border border-zinc-800 bg-black/30 px-3 py-2">
                            <p class="text-[11px] text-zinc-500">{{ label }}</p>
                            <p class="font-display font-extrabold text-white">{{ money(value) }}</p>
                        </div>
                    </div>
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-start">
                        <div class="flex-1">
                            <Field label="Preço" name="price" :error="forms[character.Name].errors.price">
                                <input v-model="forms[character.Name].price" type="number" min="1" placeholder="0" />
                            </Field>
                        </div>
                        <button type="submit" class="sm:mt-6" :disabled="forms[character.Name].processing">Anunciar</button>
                    </div>
                </form>
            </article>
        </div>
        <p v-else class="empty">Nenhum personagem disponível para venda.</p>
    </Page>
</template>
