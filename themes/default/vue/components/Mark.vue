<script setup>
defineProps({
  svg: {
    type: String,
    default: "",
  },
  className: {
    type: String,
    default: "h-6 w-6",
  },
});
</script>

<template>
  <span
    v-if="svg"
    :class="['inline-flex [&_svg]:h-full [&_svg]:w-full', className]"
    v-html="svg"
  />
</template>
