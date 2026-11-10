<script>
import AccountLayout from '../../layouts/Account.vue'

export default { layout: AccountLayout }
</script>

<script setup>
import { computed } from 'vue'
import { useForm } from '@inertiajs/vue3'
import Page from '../../components/Page.vue'
import { classeSchema } from '../../lib/schemas'
import { rejectInvalid } from '../../lib/validate'

const props = defineProps(['character', 'classes'])

const form = useForm({ classe: String(props.character.Class ?? '') })

function submit() {
    if (rejectInvalid(form, classeSchema)) return
    form.post(route('user.character.profile.classe.update', { name: props.character.Name }))
}

const options = computed(() => Object.entries(props.classes || {}).filter(([, item]) => item?.active))
const currentName = computed(() => props.classes?.[props.character.Class]?.name || '')
</script>

<template>
    <Page
        title="Alterar classe"
        :description="currentName ? `Classe atual: ${currentName}` : ''"
        :crumbs="[{ label: 'Painel', href: route('user.panel') }, { label: character.Name, href: route('user.character.profile', { name: character.Name }) }]"
    >
        <form class="space-y-5" @submit.prevent="submit">
            <div class="grid gap-2.5 sm:grid-cols-2 lg:grid-cols-3">
                <label
                    v-for="[id, item] in options"
                    :key="id"
                    :class="[
                        'flex cursor-pointer items-center justify-between gap-3 rounded-xl border px-4 py-3 transition-colors',
                        form.classe === id ? 'border-blue-400/70 bg-blue-950/60 text-blue-200' : 'border-zinc-800 bg-black/25 text-zinc-300 hover:border-zinc-600',
                    ]"
                >
                    <span class="truncate text-sm font-semibold">{{ item.name }}</span>
                    <span v-if="String(character.Class) === id" class="chip shrink-0">Atual</span>
                    <input v-model="form.classe" type="radio" name="classe" :value="id" class="sr-only" />
                </label>
            </div>
            <p v-if="form.errors.classe" class="text-xs text-blood-300">{{ form.errors.classe }}</p>
            <button type="submit" :disabled="form.processing || form.classe === String(character.Class)">{{ form.processing ? 'Salvando...' : 'Alterar classe' }}</button>
        </form>
    </Page>
</template>
