<script setup>
import { computed } from 'vue'
import { Link } from '@inertiajs/vue3'
import { src } from '@mucrm/asset'
import PageHeader from '@theme/components/PageHeader.vue'
import Pager from '@theme/components/Pager.vue'
import FilterForm from '@theme/components/FilterForm.vue'
import { rows, when } from '@theme/lib/list'

const props = defineProps(['posts', 'categories', 'filters'])

const list = computed(() => rows(props.posts))
const categoryList = computed(() => rows(props.categories))

function color(post) {
    return `#${post?.category?.color_tag || 'ff8a1c'}`
}
</script>

<template>
    <PageHeader eyebrow="Notícias" title="Últimas" gold="notícias" subtitle="Atualizações, eventos e anúncios oficiais do servidor." />

    <section class="card overflow-hidden">
        <FilterForm :action="route('posts.all')">
            <div class="grid gap-3 border-b border-zinc-800 p-4 sm:grid-cols-[1fr_240px_auto]">
                <input name="search" :value="filters?.search || ''" placeholder="Pesquisar por título..." class="input" />
                <select name="category" :value="filters?.category || ''" class="input">
                    <option value="">Todas as categorias</option>
                    <option v-for="category in categoryList" :key="category.id || category.slug" :value="category.slug">{{ category.name }}</option>
                </select>
                <button type="submit">Filtrar</button>
            </div>
        </FilterForm>

        <div v-if="list.length" class="grid gap-4 p-4 md:grid-cols-2 xl:grid-cols-3">
            <Link
                v-for="post in list"
                :key="post.id || post.slug"
                :href="route('posts.show', { post: post.slug })"
                class="group flex flex-col overflow-hidden rounded-2xl border border-zinc-800 bg-black/25 transition-all hover:-translate-y-0.5 hover:border-blue-500/50"
            >
                <div class="relative aspect-[16/9] overflow-hidden bg-zinc-900">
                    <img v-if="post.image" :src="src(`platform/posts/${post.image}`)" alt="" class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105" />
                    <div v-else class="h-full w-full bg-[radial-gradient(circle_at_30%_30%,rgba(255,120,28,0.18),transparent_60%)]" />
                    <span class="absolute left-3 top-3 rounded-full px-2.5 py-1 font-display text-[10px] font-extrabold uppercase text-white" :style="{ backgroundColor: color(post) }">{{ post.category?.name || 'Notícia' }}</span>
                </div>
                <div class="flex flex-1 flex-col p-5">
                    <h2 class="line-clamp-2 font-display text-lg font-extrabold leading-snug text-white group-hover:text-blue-300">{{ post.title }}</h2>
                    <p v-if="post.description" class="mt-2 line-clamp-2 break-words text-sm text-zinc-400">{{ post.description }}</p>
                    <p class="mt-auto pt-4 text-xs text-zinc-500">{{ when(post.created_at) }}</p>
                </div>
            </Link>
        </div>
        <div v-else class="p-4"><p class="empty">Nenhuma notícia encontrada.</p></div>

        <div class="px-4 pb-5"><Pager :source="posts" /></div>
    </section>
</template>
