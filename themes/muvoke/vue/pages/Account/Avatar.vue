<script>
import AccountLayout from '../../layouts/Account.vue'

export default { layout: AccountLayout }
</script>

<script setup>
import { computed, onUnmounted, ref } from 'vue'
import { useForm } from '@inertiajs/vue3'
import Page from '../../components/Page.vue'
import { avatarSchema } from '../../lib/schemas'
import { rejectInvalid } from '../../lib/validate'
import { portrait } from '../../lib/list'

const props = defineProps(['character'])

const form = useForm({ avatar_image: null })
const preview = ref('')
const dragging = ref(false)

const current = computed(() => preview.value || portrait(props.character?.Avatar))

function pick(file) {
    if (preview.value) {
        URL.revokeObjectURL(preview.value)
    }

    form.avatar_image = file || null
    preview.value = file ? URL.createObjectURL(file) : ''
}

function onDrop(event) {
    dragging.value = false
    pick(event.dataTransfer?.files?.[0])
}

onUnmounted(() => {
    if (preview.value) {
        URL.revokeObjectURL(preview.value)
    }
})

function submit() {
    if (rejectInvalid(form, avatarSchema)) return
    form.post(route('user.character.profile.avatar.update', { name: props.character.Name }), { forceFormData: true })
}
</script>

<template>
    <Page
        title="Trocar avatar"
        description="PNG, JPG ou GIF de até 1 MB."
        :crumbs="[{ label: 'Painel', href: route('user.panel') }, { label: character.Name, href: route('user.character.profile', { name: character.Name }) }]"
    >
        <form class="grid max-w-2xl items-center gap-6 sm:grid-cols-[160px_1fr]" @submit.prevent="submit">
            <img :src="current" alt="" class="h-40 w-40 rounded-2xl border-2 border-blue-500/40 object-cover" />

            <div class="space-y-4">
                <label
                    :class="[
                        'flex cursor-pointer flex-col items-center justify-center rounded-2xl border-2 border-dashed px-6 py-8 text-center transition-colors',
                        dragging ? 'border-blue-400 bg-blue-950/40' : 'border-zinc-700 hover:border-blue-500/60 hover:bg-zinc-900/50',
                    ]"
                    @dragover.prevent="dragging = true"
                    @dragleave.prevent="dragging = false"
                    @drop.prevent="onDrop"
                >
                    <span class="font-semibold text-zinc-100">{{ form.avatar_image ? form.avatar_image.name : 'Escolher imagem' }}</span>
                    <span class="mt-1 text-xs text-zinc-500">Clique ou arraste o arquivo aqui</span>
                    <input type="file" class="sr-only" accept="image/png,image/jpeg,image/gif" @change="pick($event.target.files?.[0])" />
                </label>
                <p v-if="form.errors.avatar_image" class="text-xs text-blood-300">{{ form.errors.avatar_image }}</p>

                <button type="submit" :disabled="form.processing || !form.avatar_image">{{ form.processing ? 'Enviando...' : 'Salvar avatar' }}</button>
            </div>
        </form>
    </Page>
</template>
