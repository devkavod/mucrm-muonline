<script setup>
import { Link } from "@inertiajs/vue3";
import Mark from "./Mark.vue";

defineProps({
  rank: {
    type: Object,
    required: true,
  },
});
</script>

<template>
  <article
    class="flex flex-col items-center justify-between rounded border border-zinc-900 bg-zinc-950 p-3.5 hover:border-zinc-800"
  >
    <div class="relative mb-5 flex w-full justify-center">
      <div v-if="rank?.type === 'char'" class="relative">
        <img :src="rank.avatar" alt="" class="h-16 w-16 object-contain" />

        <Link
          v-if="rank.guild"
          :href="route('profile.show', { type: 'guild', name: rank.guild })"
          class="absolute -bottom-2.5 left-1/2 flex -translate-x-1/2 items-center gap-1.5 whitespace-nowrap rounded border border-zinc-800 bg-zinc-900 px-2 py-0.5 text-xs text-zinc-300"
        >
          <Mark :svg="rank.mark" class-name="h-3.5 w-3.5" />
          <span>{{ rank.guild }}</span>
        </Link>
      </div>

      <div v-else class="flex flex-col items-center gap-1.5">
        <Mark :svg="rank.mark" class-name="h-16 w-16" />

        <Link
          :href="route('profile.show', { type: 'char', name: rank.master })"
          class="flex items-center gap-1.5 rounded border border-zinc-800 bg-zinc-900 px-2 py-0.5 text-xs text-zinc-300"
        >
          <img :src="rank.avatar" alt="" class="h-3.5 w-3.5 object-contain" />

          <span>{{ rank.master }}</span>
        </Link>
      </div>
    </div>

    <div class="w-full space-y-2 text-center">
      <h3 class="truncate text-xs font-semibold text-white">
        <Link
          :href="
            route('profile.show', {
              type: rank.type === 'char' ? 'char' : 'guild',
              name: rank.type === 'char' ? rank.name : rank.guild,
            })
          "
          class="hover:text-blue-400"
        >
          {{ rank.type === "char" ? rank.name : rank.guild }}
        </Link>
      </h3>

      <div
        class="flex items-center justify-center gap-1.5 rounded border border-zinc-800 bg-zinc-900/90 px-2.5 py-1"
      >
        <span class="text-xs font-semibold text-white">
          {{ rank.score }}
        </span>

        <span
          class="text-xs font-semibold uppercase tracking-wider text-blue-400"
        >
          {{ rank.tag }}
        </span>
      </div>
    </div>
  </article>
</template>
