<script setup>
import { computed } from 'vue'

const props = defineProps({
    svg: {
        type: String,
        default: '',
    },
    className: {
        type: String,
        default: 'h-6 w-6',
    },
})

/**
 * O backend (guild_mark) gera <svg width="N" height="N"> sem viewBox,
 * então o desenho não acompanha o tamanho da caixa. Inclui o viewBox
 * a partir de width/height para a marca preencher qualquer tamanho.
 */
const markup = computed(() => {
    const svg = props.svg || ''

    if (!svg.startsWith('<svg') || /viewBox=/i.test(svg.slice(0, svg.indexOf('>')))) {
        return svg
    }

    const width = svg.match(/^<svg[^>]*\swidth="(\d+(?:\.\d+)?)"/i)?.[1]
    const height = svg.match(/^<svg[^>]*\sheight="(\d+(?:\.\d+)?)"/i)?.[1]

    if (!width || !height) {
        return svg
    }

    return svg.replace(/^<svg/i, `<svg viewBox="0 0 ${width} ${height}" preserveAspectRatio="xMidYMid meet"`)
})
</script>

<template>
    <span
        v-if="markup"
        :class="['inline-flex [&_svg]:h-full [&_svg]:w-full', className]"
        v-html="markup"
    />
</template>
