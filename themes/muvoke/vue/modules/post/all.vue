<script setup>
import { computed } from 'vue'
import { Link } from '@inertiajs/vue3'
import Section from '@theme/components/Section.vue'
import Pager from '@theme/components/Pager.vue'
import FilterForm from '@theme/components/FilterForm.vue'
import { rows } from '@theme/lib/list'

const props = defineProps(['posts', 'categories', 'filters'])

const list = computed(() => rows(props.posts))
const categoryList = computed(() => rows(props.categories))
</script>

<template>
    <Section title="Todos os posts">
        <FilterForm :action="route('posts.all')">
            <div class="flex flex-col gap-3 p-4 md:flex-row">
                <input name="search" :value="filters?.search || ''" placeholder="Pesquisar por título..." class="w-full rounded border border-zinc-800 bg-zinc-950 p-2.5 text-sm text-zinc-300 md:flex-1" />
                <select name="category" :value="filters?.category || ''" class="rounded border border-zinc-800 bg-zinc-950 p-2.5 text-sm text-zinc-300">
                    <option value="">Todas as categorias</option>
                    <option v-for="category in categoryList" :key="category.id || category.slug" :value="category.slug">{{ category.name }}</option>
                </select>
                <button type="submit">Filtrar</button>
            </div>
        </FilterForm>
        <div class="flex flex-col gap-4 px-6 pb-6">
            <template v-if="list.length">
                <article v-for="post in list" :key="post.id || post.slug" class="flex flex-col justify-between gap-4 rounded border border-zinc-900 bg-zinc-900/30 p-5 sm:flex-row sm:items-center">
                    <div>
                        <p class="mb-2 text-[11px]"><span class="text-zinc-600">Categoria </span><span class="font-semibold" :style="{ color: `#${post.category?.color_tag || 'a1a1aa'}` }">{{ post.category?.name }}</span></p>
                        <h2 class="text-base font-semibold text-zinc-200">{{ post.title }}</h2>
                    </div>
                    <Link :href="route('posts.show', { post: post.slug })" class="rounded border border-zinc-800 px-4 py-2 text-xs font-semibold text-zinc-400 hover:bg-zinc-800 hover:text-zinc-200">Ler publicação</Link>
                </article>
            </template>
            <p v-else class="py-12 text-center text-sm text-zinc-600">Nenhum post encontrado na sua pesquisa.</p>
        </div>
        <div class="px-6 pb-6"><Pager :source="posts" /></div>
    </Section>
</template>
