<script>
import AccountLayout from '../../layouts/Account.vue'

export default { layout: AccountLayout }
</script>

<script setup>
import { computed } from 'vue'
import { useForm } from '@inertiajs/vue3'
import Page from '../../components/Page.vue'
import { moveSchema } from '../../lib/schemas'
import { rejectInvalid } from '../../lib/validate'

const props = defineProps(['character', 'maps'])

const form = useForm({ move: String(props.character.MapNumber ?? '') })

function submit() {
    if (rejectInvalid(form, moveSchema)) return
    form.post(route('user.character.profile.move.update', { name: props.character.Name }))
}

const options = computed(() => Object.entries(props.maps || {}).filter(([, map]) => map?.active))
const currentName = computed(() => props.maps?.[props.character.MapNumber]?.name || '')
</script>

<template>
    <Page
        title="Mover personagem"
        :description="currentName ? `Mapa atual: ${currentName}` : 'Escolha o mapa de destino.'"
        :crumbs="[{ label: 'Painel', href: route('user.panel') }, { label: character.Name, href: route('user.character.profile', { name: character.Name }) }]"
    >
        <form class="space-y-5" @submit.prevent="submit">
            <div class="grid max-h-[420px] gap-2.5 overflow-y-auto pr-1 sm:grid-cols-2 lg:grid-cols-3">
                <label
                    v-for="[id, map] in options"
                    :key="id"
                    :class="[
                        'flex cursor-pointer items-center justify-between gap-3 rounded-xl border px-4 py-3 transition-colors',
                        form.move === id ? 'border-blue-400/70 bg-blue-950/60 text-blue-200' : 'border-zinc-800 bg-black/25 text-zinc-300 hover:border-zinc-600',
                    ]"
                >
                    <span class="truncate text-sm font-semibold">{{ map.name }}</span>
                    <span v-if="String(character.MapNumber) === id" class="chip shrink-0">Atual</span>
                    <input v-model="form.move" type="radio" name="move" :value="id" class="sr-only" />
                </label>
            </div>
            <p v-if="form.errors.move" class="text-xs text-blood-300">{{ form.errors.move }}</p>
            <button type="submit" :disabled="form.processing">{{ form.processing ? 'Movendo...' : 'Mover personagem' }}</button>
        </form>
    </Page>
</template>
