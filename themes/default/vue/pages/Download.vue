<script setup>
import { computed } from "vue";
import { src } from "@mucrm/asset";
import Section from "../components/Section.vue";

const props = defineProps({
  downloads: {
    type: Array,
    default: () => [],
  },
});

const list = computed(() =>
  Array.isArray(props.downloads) ? props.downloads : [],
);

const requirements = [
  {
    item: "CPU",
    minimum: "Intel Celeron 1.4 GHz",
    recommended: "Intel i3 2.0 GHz+",
  },
  {
    item: "RAM",
    minimum: "2 GB",
    recommended: "4 GB+",
  },
  {
    item: "OS",
    minimum: "Windows 7",
    recommended: "Windows 10 / 11",
  },
  {
    item: "Vídeo",
    minimum: "1 GB VRAM",
    recommended: "4 GB+ VRAM",
  },
];

const drivers = [
  ["ati.gif", "AMD / ATI"],
  ["intel.gif", "Intel"],
  ["matrox.gif", "Matrox"],
  ["nvidia.gif", "NVIDIA"],
  ["sis.gif", "SiS"],
];
</script>

<template>
  <Section title="Downloads">
    <div class="p-3">
      <div class="grid grid-cols-1 gap-2 md:grid-cols-3">
        <article
          v-for="item in list"
          :key="item.url || item.name"
          class="flex flex-col justify-between rounded border border-zinc-900 bg-zinc-900/90 p-3"
        >
          <div>
            <h2 class="truncate text-xs font-semibold text-white">
              {{ item.name }}
            </h2>

            <p class="line-clamp-2 text-xs text-zinc-500">
              {{ item.description }}
            </p>
          </div>

          <div
            class="mt-3 flex items-center justify-between border-t border-zinc-800 pt-2.5"
          >
            <span
              class="rounded border border-zinc-800 bg-zinc-950 px-2 py-0.5 text-xs font-semibold text-zinc-400"
            >
              {{ item.size }} MB
            </span>

            <a
              :href="item.url"
              target="_blank"
              rel="noreferrer"
              class="rounded bg-blue-600 px-3 py-1 text-xs font-semibold uppercase tracking-wider text-white hover:bg-blue-500"
            >
              Baixar
            </a>
          </div>
        </article>

        <p
          v-if="!list.length"
          class="col-span-full rounded border border-dashed border-zinc-900 py-8 text-center text-xs font-semibold uppercase tracking-wider text-zinc-500"
        >
          Não há downloads disponíveis no momento
        </p>
      </div>
    </div>

    <div class="space-y-2 px-3 pb-3">
      <h2
        class="px-1 pt-2 text-xs font-semibold uppercase tracking-wider text-zinc-400"
      >
        Requisitos de Sistema
      </h2>

      <div class="overflow-hidden rounded border border-zinc-900">
        <table class="w-full text-left text-xs">
          <thead class="border-b border-zinc-900 bg-zinc-900/40">
            <tr>
              <th class="px-3.5 py-2 uppercase tracking-wider text-zinc-400">
                Item
              </th>

              <th class="px-3.5 py-2 uppercase tracking-wider text-zinc-400">
                Mínimo
              </th>

              <th class="px-3.5 py-2 uppercase tracking-wider text-zinc-400">
                Recomendado
              </th>
            </tr>
          </thead>

          <tbody class="divide-y divide-zinc-900">
            <tr v-for="requirement in requirements" :key="requirement.item">
              <td class="px-3.5 py-2.5 font-semibold uppercase text-zinc-400">
                {{ requirement.item }}
              </td>

              <td class="px-3.5 py-2.5 text-zinc-300">
                {{ requirement.minimum }}
              </td>

              <td class="px-3.5 py-2.5 font-semibold text-white">
                {{ requirement.recommended }}
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <div class="space-y-2 px-3 pb-3">
      <h2
        class="px-1 pt-2 text-xs font-semibold uppercase tracking-wider text-zinc-400"
      >
        Drivers de Vídeo
      </h2>

      <div class="grid grid-cols-2 gap-2 md:grid-cols-5">
        <a
          v-for="[file, label] in drivers"
          :key="file"
          href="#"
          class="flex flex-col items-center justify-center rounded border border-zinc-900 bg-zinc-900/90 p-3"
        >
          <img
            :src="src(`images/drivers/${file}`)"
            :alt="label"
            class="mb-2 h-6 object-contain opacity-80"
          />

          <span
            class="text-xs font-semibold uppercase tracking-wider text-zinc-400"
          >
            {{ label }}
          </span>
        </a>
      </div>
    </div>
  </Section>
</template>
