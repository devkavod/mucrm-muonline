<script>
import Shell from '../layouts/Shell.vue'

export default { layout: Shell }
</script>

<script setup>
import { computed } from 'vue'
import { usePage } from '@inertiajs/vue3'
import { theme_src } from '@mucrm/asset'
import HomeHero from '../components/home/HomeHero.vue'
import HomeModal from '../components/home/HomeModal.vue'
import HomeNews from '../components/home/HomeNews.vue'
import HomeInfo from '../components/home/HomeInfo.vue'
import HomeEvents from '../components/home/HomeEvents.vue'
import HomeCastle from '../components/home/HomeCastle.vue'
import HomeRankings from '../components/home/HomeRankings.vue'
import HomeClasses from '../components/home/HomeClasses.vue'
import HomeMarket from '../components/home/HomeMarket.vue'
import { rows } from '../lib/list'

const props = defineProps([
    'posts',
    'sliders',
    'modals',
    'modal_size',
    'rankings',
    'rankings_style',
    'rankings_limit',
    'event_rankings',
    'event_style',
    'event_limit',
    'show_rankings',
    'show_events',
    'market_items',
    'market_coin',
    'item_sections',
    'fenrir_labels',
    'castle',
    'castle_next',
    'show_castle',
    'top_class',
    'classes',
    'top_class_images',
    'show_top_class',
])

const page = usePage()
const shell = computed(() => page.props.shell || {})
const name = computed(() => shell.value.server?.name || page.props.app?.name || 'MUCRM')
const logged = computed(() => Boolean(shell.value.account))

const banner = theme_src('images/banner.jpg')
const wallpaper = theme_src('images/gate-wallpaper.png')

const marketItems = computed(() => rows(props.market_items))
const topClass = computed(() => rows(props.top_class))
</script>

<template>
    <HomeModal :modals="rows(modals)" :size="modal_size" />

    <HomeHero :server="shell.server" :online="shell.online || []" :name="name" :banner="banner" :logged="logged" />

    <HomeEvents :events="shell.events" />

    <HomeNews :slides="rows(sliders)" :posts="rows(posts)" :banner="banner" />

    <HomeInfo :server="shell.server" :online="shell.online || []" :staff="shell.staff || []" />

    <HomeRankings
        :rankings="rankings"
        :event-rankings="event_rankings"
        :show-rankings="Boolean(show_rankings)"
        :show-events="Boolean(show_events)"
    />

    <HomeCastle v-if="show_castle" :castle="castle" :next="castle_next" :background="wallpaper" />

    <HomeClasses v-if="show_top_class && topClass.length" :top="topClass" :classes="classes" :images="top_class_images" />

    <HomeMarket
        v-if="marketItems.length"
        :items="marketItems"
        :coin="market_coin"
        :sections="item_sections"
        :fenrir-labels="fenrir_labels"
    />
</template>
