<script setup>
import { router } from "@inertiajs/vue3";

const props = defineProps({
  action: {
    type: String,
    required: true,
  },
});

function submit(event) {
  const data = Object.fromEntries(new FormData(event.currentTarget));

  router.get(props.action, data, {
    preserveState: true,
    preserveScroll: true,
  });
}
</script>

<template>
  <form @submit.prevent="submit">
    <slot />
  </form>
</template>
