<script setup>
import { computed, reactive, watch } from 'vue'
import { Link, useForm } from '@inertiajs/vue3'
import Page from '@theme/components/Page.vue'
import Field from '@theme/components/Field.vue'
import { portrait, rows } from '@theme/lib/list'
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

function submit(character) {
    const form = forms[character.Name]

    if (rejectInvalid(form, characterSellSchema)) return
    form.post(route('plugins.market.character.store'))
}
</script>

<template>
    <Page title="Vender Personagem" :back="route('user.panel')">
        <div class="flex justify-center">
            <Link :href="route('plugins.market.character.ads')" class="rounded border border-zinc-800 px-4 py-2 text-xs font-bold uppercase tracking-widest text-zinc-400">Meus Anúncios</Link>
        </div>
        <div class="space-y-4">
            <template v-if="list.length">
                <article v-for="character in list" :key="character.Name" class="grid grid-cols-1 gap-4 rounded border border-zinc-900 p-4 lg:grid-cols-12">
                    <div class="text-center lg:col-span-4">
                        <img :src="portrait(character.Avatar)" alt="" class="mx-auto h-32 w-32 object-contain" />
                        <h2 class="mt-2 text-lg font-bold text-zinc-100">{{ character.Name }}</h2>
                        <p class="text-xs text-zinc-400">{{ classes?.[classOf(character)]?.name }}</p>
                    </div>
                    <form class="space-y-3 lg:col-span-8" @submit.prevent="submit(character)">
                        <div class="grid grid-cols-2 gap-2 text-center text-xs sm:grid-cols-4">
                            <div class="rounded border border-zinc-800 bg-zinc-900 p-2"><p class="text-[10px] uppercase text-zinc-500">Força</p><p class="font-bold text-zinc-100">{{ character.Strength ?? 0 }}</p></div>
                            <div class="rounded border border-zinc-800 bg-zinc-900 p-2"><p class="text-[10px] uppercase text-zinc-500">Agilidade</p><p class="font-bold text-zinc-100">{{ character.Dexterity ?? 0 }}</p></div>
                            <div class="rounded border border-zinc-800 bg-zinc-900 p-2"><p class="text-[10px] uppercase text-zinc-500">Vitalidade</p><p class="font-bold text-zinc-100">{{ character.Vitality ?? 0 }}</p></div>
                            <div class="rounded border border-zinc-800 bg-zinc-900 p-2"><p class="text-[10px] uppercase text-zinc-500">Energia</p><p class="font-bold text-zinc-100">{{ character.Energy ?? 0 }}</p></div>
                            <div v-if="columns?.resets" class="rounded border border-zinc-800 bg-zinc-900 p-2"><p class="text-[10px] uppercase text-zinc-500">Resets</p><p class="font-bold text-zinc-100">{{ character[columns.resets] ?? 0 }}</p></div>
                        </div>
                        <Field label="Preço" name="price" :error="forms[character.Name].errors.price">
                            <input v-model="forms[character.Name].price" type="number" min="1" />
                        </Field>
                        <button type="submit" :disabled="forms[character.Name].processing">Anunciar</button>
                    </form>
                </article>
            </template>
            <p v-else class="py-12 text-center text-sm text-zinc-500">Nenhum personagem disponível para venda.</p>
        </div>
    </Page>
</template>
