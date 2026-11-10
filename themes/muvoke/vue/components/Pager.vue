<script setup>
import { computed } from "vue";
import { Link, usePage } from "@inertiajs/vue3";
import { pageOf } from "../lib/list";

const props = defineProps({
  source: {
    type: [Object, Array],
    default: null,
  },
});

const inertiaPage = usePage();

const page = computed(() => pageOf(props.source));

const pages = computed(() => {
  if (!page.value) {
    return [];
  }

  return Array.from({ length: page.value.last }, (_, index) => index + 1).slice(
    Math.max(0, page.value.current - 3),
    page.value.current + 2,
  );
});

function href(number) {
  const next = new URL(inertiaPage.url, window.location.origin);

  next.searchParams.set("page", String(number));

  return `${next.pathname}${next.search}`;
}
</script>

<template>
  <nav v-if="page" class="flex flex-wrap items-center justify-center gap-1.5 pt-2" aria-label="Paginação">
    <Link
      v-for="number in pages"
      :key="number"
      :href="href(number)"
      preserve-scroll
      :class="[
        'flex h-9 min-w-9 items-center justify-center rounded-full px-3 font-display text-xs font-bold transition-colors',
        number === page.current
          ? 'bg-gradient-to-b from-[#ffc24a] to-[#ff7a1a] text-[#2a0c00]'
          : 'border border-zinc-800 text-zinc-400 hover:border-blue-500/50 hover:text-white',
      ]"
    >
      {{ number }}
    </Link>
  </nav>
</template>
