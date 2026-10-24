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
  <div v-if="page" class="flex items-center justify-end gap-1 pt-2">
    <Link
      v-for="number in pages"
      :key="number"
      :href="href(number)"
      :class="
        number === page.current
          ? 'rounded border border-blue-500/30 bg-blue-950/40 px-2 py-1 text-xs text-blue-400'
          : 'rounded border border-zinc-800 px-2 py-1 text-xs text-zinc-400 hover:text-white'
      "
    >
      {{ number }}
    </Link>
  </div>
</template>
