<script setup>
import { Link } from '@inertiajs/vue3'
import Mark from '../Mark.vue'
import { isGuild, medal, nameOf, profileOf, scoreOf } from './rank'

defineProps({
    rank: { type: Object, required: true },
    position: { type: Number, required: true },
})
</script>

<template>
    <li class="flex items-center gap-3 px-5 py-2.5 transition-colors hover:bg-zinc-900/50">
        <span :class="['w-5 shrink-0 text-center font-display text-sm font-extrabold', medal[position - 1] || 'text-zinc-600']">{{ position }}</span>

        <Mark v-if="isGuild(rank)" :svg="rank.mark" class-name="h-9 w-9 shrink-0" />
        <img v-else :src="rank.avatar" alt="" class="h-9 w-9 shrink-0 rounded-lg border border-zinc-800 object-cover" />

        <div class="min-w-0 flex-1">
            <Link :href="profileOf(rank)" class="block truncate text-sm font-semibold text-white hover:text-blue-300">{{ nameOf(rank) }}</Link>
            <div class="flex min-w-0 items-center gap-x-2.5 text-[11px] text-zinc-500">
                <span v-if="isGuild(rank) && rank.master" class="truncate">GM {{ rank.master }}</span>
                <template v-else-if="!isGuild(rank)">
                    <span v-if="rank.level" class="shrink-0">Lv. {{ rank.level }}</span>
                    <span v-if="rank.guild" class="flex min-w-0 items-center gap-1">
                        <Mark :svg="rank.mark" class-name="h-3 w-3 shrink-0" />
                        <span class="truncate">{{ rank.guild }}</span>
                    </span>
                </template>
            </div>
        </div>

        <span class="shrink-0 text-right">
            <span class="font-display text-sm font-extrabold tabular-nums text-white">{{ scoreOf(rank.score) }}</span>
            <span v-if="rank.tag" class="ml-1 font-display text-[10px] font-bold uppercase text-blue-400">{{ rank.tag }}</span>
        </span>
    </li>
</template>
