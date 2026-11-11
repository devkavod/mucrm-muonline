<script setup>
import { computed } from 'vue'
import { Link } from '@inertiajs/vue3'
import ShopNav from '@theme/components/ShopNav.vue'
import { rows } from '@theme/lib/list'

const props = defineProps(['category', 'combo'])

const subs = computed(() => rows(props.category?.sub_categories))
// Nome da rota (não "to", que esconderia o helper to() no template).
const target = computed(() => (props.combo ? 'shoppings.combo.category.subcategory' : 'shoppings.category.subcategory'))
</script>

<template>
    <div class="grid items-start gap-5 lg:grid-cols-[260px_1fr]">
        <ShopNav :category="category" :subs="subs" :target="target" />

        <section class="card overflow-hidden">
            <div class="card-head">
                <h1 class="font-display text-lg font-extrabold uppercase text-white">{{ category?.name }}</h1>
            </div>
            <div v-if="subs.length" class="grid gap-3 p-5 sm:grid-cols-2 xl:grid-cols-3">
                <Link
                    v-for="sub in subs"
                    :key="sub.id || sub.slug"
                    :href="to(target, { category: category.slug, subcategory: sub.slug })"
                    class="group rounded-2xl border border-zinc-800 bg-black/25 px-5 py-4 transition-all hover:-translate-y-0.5 hover:border-blue-500/50"
                >
                    <span class="block font-display text-base font-extrabold text-white group-hover:text-blue-300">{{ sub.name }}</span>
                    <span class="link-more mt-2">Ver itens ›</span>
                </Link>
            </div>
            <div v-else class="p-5"><p class="empty">Este shopping ainda não tem subcategorias.</p></div>
        </section>
    </div>
</template>
