<script setup>
defineProps({
  title: {
    type: String,
    default: "",
  },
  plain: {
    type: Boolean,
    default: false,
  },
});
</script>

<template>
  <section
    :class="[
      'overflow-hidden border border-zinc-900 bg-zinc-950',
      plain ? '' : 'rounded',
    ]"
  >
    <div
      class="flex items-center justify-between gap-3 border-b border-blue-950/80 bg-gradient-to-r from-blue-900/30 via-blue-900/20 to-transparent p-2"
    >
      <h2 class="text-xs font-semibold uppercase tracking-wider text-white">
        {{ title }}
      </h2>

      <slot name="action" />
    </div>

    <slot />
  </section>
</template>
