<script setup>
import { onMounted, onUnmounted, ref } from 'vue'
import { Link } from '@inertiajs/vue3'

defineProps({
    logged: { type: Boolean, default: false },
})

/** Mesmo fuso usado pela agenda de eventos (layouts/events.js): Brasília, UTC−3. */
function brasilia() {
    const now = new Date()
    const time = new Date(now.getTime() + now.getTimezoneOffset() * 60000 - 3 * 3600000)

    return `${String(time.getHours()).padStart(2, '0')}:${String(time.getMinutes()).padStart(2, '0')}`
}

const clock = ref(brasilia())
let timer = null

onMounted(() => {
    timer = window.setInterval(() => {
        clock.value = brasilia()
    }, 10000)
})

onUnmounted(() => window.clearInterval(timer))
</script>

<template>
    <div class="border-b border-zinc-800/70 bg-black/60">
        <div class="mx-auto flex h-9 max-w-[1400px] items-center justify-between gap-4 px-4 text-xs text-zinc-500 sm:px-6">
            <nav class="hidden items-center gap-5 sm:flex">
                <Link :href="route('players.online')" class="hover:text-zinc-200">Jogadores online</Link>
                <Link :href="route('posts.all')" class="hover:text-zinc-200">Notícias</Link>
                <Link v-if="!logged" :href="route('recover.password')" class="hover:text-zinc-200">Recuperar senha</Link>
            </nav>

            <p class="ml-auto flex items-center gap-2">
                Hora do servidor
                <span class="font-display font-bold tabular-nums text-zinc-100">{{ clock }}</span>
            </p>
        </div>
    </div>
</template>
