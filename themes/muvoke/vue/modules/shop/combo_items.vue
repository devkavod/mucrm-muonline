<script setup>
import { computed, ref } from 'vue'
import { useForm, usePage } from '@inertiajs/vue3'
import { src } from '@mucrm/asset'
import ShopNav from '@theme/components/ShopNav.vue'
import Pager from '@theme/components/Pager.vue'
import FilterForm from '@theme/components/FilterForm.vue'
import Modal from '@theme/components/Modal.vue'
import { itemImage, money, rows } from '@theme/lib/list'
import { openLogin } from '@theme/lib/login'

const props = defineProps(['category', 'subCategory', 'items', 'coin', 'filters'])

const page = usePage()
const list = computed(() => rows(props.items))
const subs = computed(() => rows(props.category?.sub_categories))
const logged = computed(() => Boolean(page.props.auth?.user))
const details = ref(null)
const confirm = ref(null)
const form = useForm({})

function ask(item) {
    if (!logged.value) {
        openLogin()

        return
    }

    confirm.value = item
}

function buy() {
    form.post(route('combo.buy.item', {
        category: props.category.slug,
        subcategory: props.subCategory.slug,
        item: confirm.value.id,
    }), {
        onFinish: () => {
            confirm.value = null
        },
    })
}
</script>

<template>
    <div class="grid items-start gap-5 lg:grid-cols-[260px_1fr]">
        <ShopNav :category="category" :subs="subs" :current="subCategory?.slug" to="shoppings.combo.category.subcategory" />

        <section class="card min-w-0 overflow-hidden">
            <div class="card-head">
                <h1 class="font-display text-lg font-extrabold uppercase text-white">{{ subCategory?.name }}</h1>
                <span class="chip">{{ category?.name }}</span>
            </div>

            <FilterForm :action="route('shoppings.combo.category.subcategory', { category: category.slug, subcategory: subCategory.slug })">
                <div class="grid gap-3 border-b border-zinc-800 p-4 sm:grid-cols-[1fr_200px_auto]">
                    <input name="search" :value="filters?.search || ''" placeholder="Buscar combo..." class="input" />
                    <select name="order" :value="filters?.order || ''" class="input">
                        <option value="">Ordenar</option>
                        <option value="price_asc">Menor preço</option>
                        <option value="price_desc">Maior preço</option>
                    </select>
                    <button type="submit">Buscar</button>
                </div>
            </FilterForm>

            <div v-if="list.length" class="grid gap-4 p-4 sm:grid-cols-2 xl:grid-cols-3">
                <article v-for="item in list" :key="item.id" class="flex flex-col overflow-hidden rounded-2xl border border-zinc-800 bg-black/25">
                    <div class="relative flex aspect-[4/3] items-center justify-center bg-[radial-gradient(circle,rgba(255,138,28,0.10),transparent_70%)]">
                        <img :src="src(`platform/combo/${item.image}`)" :alt="item.name" class="h-24 w-24 object-contain" />
                        <span v-if="Number(item.ancient_opt) > 0" class="chip-gold absolute left-3 top-3">Ancient</span>
                    </div>
                    <div class="flex flex-1 flex-col border-t border-zinc-800 p-4">
                        <p class="font-display text-base font-extrabold text-white">{{ item.name }}</p>
                        <p class="mt-1 font-display text-lg font-extrabold text-blue-400">{{ money(item.price) }} <span class="text-[11px] text-zinc-500">{{ coin?.name }}</span></p>
                        <div class="mt-auto grid grid-cols-2 gap-2 pt-4">
                            <button type="button" class="btn-soft btn-sm" @click="details = item">Conteúdo</button>
                            <button type="button" class="btn-primary btn-sm" @click="ask(item)">Comprar</button>
                        </div>
                    </div>
                </article>
            </div>
            <div v-else class="p-4"><p class="empty">Nenhum combo encontrado nesta subcategoria.</p></div>

            <div class="px-4 pb-5"><Pager :source="items" /></div>
        </section>
    </div>

    <Modal :open="Boolean(details)" :title="details?.name || 'Conteúdo do combo'" width="max-w-lg" @close="details = null">
        <div v-if="details" class="space-y-4 p-6">
            <div class="flex flex-wrap gap-1.5">
                <span class="chip">Level +{{ details.level || 0 }}</span>
                <span v-if="details.luck" class="chip">Luck</span>
                <span v-if="details.skill" class="chip">Skill</span>
                <span v-if="details.aditional" class="chip">{{ details.aditional }}</span>
            </div>
            <ul class="space-y-2">
                <li v-for="(piece, index) in rows(details.items)" :key="index" class="flex items-center gap-3 rounded-xl border border-zinc-800 bg-black/25 p-2.5">
                    <img :src="itemImage(piece.proto?.image)" alt="" class="h-10 w-10 shrink-0 object-contain" />
                    <div class="min-w-0">
                        <p :class="['truncate text-sm font-semibold', piece.excellent ? 'text-sky-400' : 'text-zinc-100']">{{ piece.proto?.name }}</p>
                        <p class="text-xs text-zinc-500">Quantidade {{ piece.quantity || 1 }}{{ piece.excellent ? ' · Excellent' : '' }}</p>
                    </div>
                </li>
            </ul>
        </div>
    </Modal>

    <Modal :open="Boolean(confirm)" title="Confirmar compra" width="max-w-sm" @close="confirm = null">
        <div v-if="confirm" class="space-y-5 p-6 text-center">
            <p class="text-sm text-zinc-300">
                Comprar <strong class="text-white">{{ confirm.name }}</strong> por
                <strong class="text-white">{{ money(confirm.price) }} {{ coin?.name }}</strong>?
            </p>
            <div class="grid grid-cols-2 gap-2">
                <button type="button" class="btn-soft" @click="confirm = null">Cancelar</button>
                <button type="button" class="btn-primary" :disabled="form.processing" @click="buy">{{ form.processing ? 'Comprando...' : 'Confirmar' }}</button>
            </div>
        </div>
    </Modal>
</template>
