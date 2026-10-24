<script setup>
import { computed, onMounted, onUnmounted, ref, watch } from "vue";
import { Link, useForm, usePage } from "@inertiajs/vue3";
import { src } from "@mucrm/asset";
import Section from "../components/Section.vue";
import Mark from "../components/Mark.vue";
import RankCard from "../components/RankCard.vue";
import ItemTip from "../components/ItemTip.vue";
import { bindTip, fenrirTone, itemFlags } from "../components/ItemTip.helpers";
import { itemImage, itemName, money, portrait, rows, when } from "../lib/list";

const props = defineProps([
  "posts",
  "sliders",
  "modals",
  "modal_size",
  "rankings",
  "rankings_style",
  "rankings_limit",
  "event_rankings",
  "event_style",
  "event_limit",
  "show_rankings",
  "show_events",
  "market_items",
  "market_coin",
  "item_sections",
  "fenrir_labels",
  "castle",
  "castle_next",
  "show_castle",
  "top_class",
  "classes",
  "top_class_images",
  "show_top_class",
]);

const inertiaPage = usePage();
const resets = new Intl.NumberFormat("pt-BR");

const posts = computed(() => rows(props.posts));
const slides = computed(() => rows(props.sliders));
const modals = computed(() => rows(props.modals));
const marketItems = computed(() => rows(props.market_items));

const activeSlide = ref(0);
const activeModal = ref(0);
const modalOpen = ref(modals.value.length > 0);

const rankingTabs = ref([0, 0]);

const selectedClass = ref(0);
const tip = ref(null);

const buyForm = useForm({});

let sliderTimer = null;

const currentSlide = computed(() => {
  return slides.value[activeSlide.value] || slides.value[0] || null;
});

const currentModal = computed(() => {
  return modals.value[activeModal.value] || null;
});

const modalStyle = computed(() => {
  const width = props.modal_size?.width || 800;
  const height = props.modal_size?.height || 800;

  return {
    maxWidth: typeof width === "number" ? `${width}px` : width,
    maxHeight: typeof height === "number" ? `${height}px` : height,
  };
});

const rankingSections = computed(() => [
  {
    title: "Rankings",
    visible: props.show_rankings,
    payload: props.rankings,
    style: props.rankings_style,
    limit: props.rankings_limit,
  },
  {
    title: "Rankings de Eventos",
    visible: props.show_events,
    payload: props.event_rankings,
    style: props.event_style,
    limit: props.event_limit,
  },
]);

const topCharacter = computed(() => {
  return props.top_class?.[selectedClass.value] || null;
});

const topArt = computed(() => {
  return props.top_class_images?.arts?.[selectedClass.value] || null;
});

function rankingGroups(section) {
  return Array.isArray(section.payload) ? section.payload : [];
}

function rankingBox(section) {
  return section.payload && !Array.isArray(section.payload)
    ? rows(section.payload.rankings)
    : [];
}

function nextSlide() {
  if (!slides.value.length) {
    return;
  }

  activeSlide.value = (activeSlide.value + 1) % slides.value.length;
}

function previousSlide() {
  if (!slides.value.length) {
    return;
  }

  activeSlide.value =
    (activeSlide.value - 1 + slides.value.length) % slides.value.length;
}

function buy(item) {
  if (!inertiaPage.props.auth?.user || buyForm.processing) {
    return;
  }

  buyForm.post(
    route("plugins.market.item.buy", {
      id: item.id,
    }),
  );
}

function marketBorder(item) {
  const flags = itemFlags(item);

  if (flags.fenrir) {
    return "border-orange-900/50";
  }

  if (flags.ancient) {
    return "border-yellow-900/50";
  }

  if (flags.excellent) {
    return "border-blue-900/50";
  }

  return "border-zinc-900";
}

function marketTone(item) {
  const flags = itemFlags(item);

  if (flags.fenrir) {
    return fenrirTone(flags.fenrirType);
  }

  if (flags.ancient) {
    return "text-yellow-500";
  }

  if (flags.excellent) {
    return "text-blue-400";
  }

  return "text-zinc-200";
}

function setTip(value) {
  tip.value = typeof value === "function" ? value(tip.value) : value;
}

function tipBindings(item) {
  const handlers = bindTip(setTip, item, itemName(item, props.fenrir_labels));

  return Object.fromEntries(
    Object.entries(handlers).map(([key, handler]) => [
      key.startsWith("on") ? key.slice(2).toLowerCase() : key,
      handler,
    ]),
  );
}

watch(
  () => slides.value.length,
  () => {
    activeSlide.value = 0;
  },
);

onMounted(() => {
  sliderTimer = window.setInterval(() => {
    if (slides.value.length > 1) {
      nextSlide();
    }
  }, 6000);
});

onUnmounted(() => {
  if (sliderTimer !== null) {
    window.clearInterval(sliderTimer);
  }
});
</script>

<template>
  <div class="select-none space-y-2 font-sans">
    <div
      v-if="currentSlide"
      class="group relative h-72 w-full overflow-hidden border border-zinc-800 bg-zinc-900"
    >
      <img
        :src="src(`platform/sliders/${currentSlide.image}`)"
        alt=""
        class="h-full w-full object-cover opacity-60"
      />

      <div
        class="absolute inset-0 flex flex-col justify-end bg-gradient-to-t from-zinc-950 via-transparent to-transparent p-8"
      >
        <div class="flex items-center justify-between gap-2">
          <p class="mt-2 max-w-md text-sm text-zinc-400">
            {{ currentSlide.description }}
          </p>

          <a
            v-if="currentSlide.url"
            :href="currentSlide.url"
            class="inline-flex rounded-full bg-white/90 px-3 py-1 text-xs font-semibold text-zinc-900"
          >
            Saiba Mais
          </a>
        </div>
      </div>

      <button
        type="button"
        @click="previousSlide"
        class="absolute left-4 top-1/2 z-10 -translate-y-1/2 rounded-full border border-zinc-800 bg-zinc-950/80 p-2 text-zinc-100 opacity-0 transition group-hover:opacity-100"
      >
        ‹
      </button>

      <button
        type="button"
        @click="nextSlide"
        class="absolute right-4 top-1/2 z-10 -translate-y-1/2 rounded-full border border-zinc-800 bg-zinc-950/80 p-2 text-zinc-100 opacity-0 transition group-hover:opacity-100"
      >
        ›
      </button>

      <div class="absolute bottom-4 left-1/2 z-10 flex -translate-x-1/2 gap-2">
        <button
          v-for="(slide, index) in slides"
          :key="slide.id || index"
          type="button"
          @click="activeSlide = index"
          :class="[
            'h-1.5 rounded-full',
            index === activeSlide ? 'w-6 bg-zinc-100' : 'w-2 bg-zinc-600',
          ]"
        />
      </div>
    </div>

    <div
      v-if="modalOpen && currentModal"
      class="fixed inset-0 z-[999] flex items-center justify-center bg-black/80 p-4 backdrop-blur-sm"
    >
      <div
        class="relative flex h-full w-full items-center justify-center overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900"
        :style="modalStyle"
      >
        <button
          type="button"
          @click="modalOpen = false"
          class="absolute right-4 top-4 z-10 rounded-full bg-zinc-950/50 p-2 text-white"
        >
          ✕
        </button>

        <img
          :src="src(`platform/sliders/${currentModal.image}`)"
          alt=""
          class="h-full w-full object-cover opacity-60"
        />

        <div
          class="absolute inset-0 flex flex-col justify-end bg-gradient-to-t from-zinc-950 via-transparent p-8"
        >
          <div class="flex items-end justify-between gap-4">
            <p class="max-w-md text-sm text-zinc-300">
              {{ currentModal.description }}
            </p>

            <a
              v-if="currentModal.url"
              :href="currentModal.url"
              class="rounded bg-white px-4 py-2 text-xs font-semibold text-zinc-900"
            >
              Saiba Mais
            </a>
          </div>
        </div>
      </div>
    </div>

    <Section title="Últimas Notícias">
      <template #action>
        <Link
          :href="route('posts.all')"
          class="text-xs font-semibold uppercase tracking-wider text-zinc-500 hover:text-blue-400"
        >
          Ver todas
        </Link>
      </template>

      <div class="space-y-1.5 p-2">
        <template v-if="posts.length">
          <Link
            v-for="post in posts"
            :key="post.id || post.slug"
            :href="route('posts.show', { post: post.slug })"
            class="group relative block bg-zinc-950 px-2 py-1 hover:bg-blue-900/10"
          >
            <div class="flex items-start justify-between gap-2">
              <div class="flex-1 space-y-1">
                <div class="flex items-center gap-2">
                  <span
                    class="text-xs font-medium uppercase"
                    :style="{
                      color: `#${post.category?.color_tag || 'a1a1aa'}`,
                    }"
                  >
                    [{{ post.category?.name }}]
                  </span>

                  <h3
                    class="text-xs font-medium text-white group-hover:text-blue-200"
                  >
                    {{ post.title }}
                  </h3>
                </div>

                <p class="line-clamp-2 text-xs leading-relaxed text-zinc-400">
                  {{ post.description }}
                </p>
              </div>

              <span class="shrink-0 pt-0.5 text-xs font-semibold text-zinc-600">
                {{ when(post.created_at) }}
              </span>
            </div>
          </Link>
        </template>

        <div v-else class="bg-zinc-900/30 p-6 text-center">
          <p
            class="text-xs font-semibold uppercase tracking-wider text-zinc-500"
          >
            Nenhuma notícia publicada ainda
          </p>
        </div>
      </div>
    </Section>

    <template
      v-for="(section, sectionIndex) in rankingSections"
      :key="sectionIndex"
    >
      <Section v-if="section.visible" :title="section.title">
        <div class="p-4">
          <div
            v-if="section.style === 'table'"
            class="grid grid-cols-1 gap-3 sm:grid-cols-2"
          >
            <article
              v-for="(group, groupIndex) in rankingGroups(section)"
              :key="`${group.title}-${groupIndex}`"
              class="overflow-hidden rounded border border-zinc-900 bg-zinc-950"
            >
              <div
                class="flex items-center justify-between border-b border-zinc-800 bg-zinc-900/40 px-3.5 py-2.5"
              >
                <h3
                  class="text-xs font-semibold uppercase tracking-wider text-white"
                >
                  {{ group.title }}
                </h3>

                <span
                  class="text-xs font-semibold uppercase tracking-wider text-blue-400"
                >
                  Top {{ section.limit }}
                </span>
              </div>

              <div class="space-y-1.5 p-2">
                <div
                  v-for="(rank, index) in rows(group.rankings)"
                  :key="`${rank.name || rank.guild}-${index}`"
                  class="flex items-center justify-between gap-3 rounded border border-zinc-900 bg-zinc-900/90 px-2.5 py-2"
                >
                  <div class="flex min-w-0 items-center gap-2.5">
                    <span
                      :class="[
                        'w-4 text-center text-xs font-semibold',
                        index === 0 ? 'text-blue-400' : 'text-zinc-500',
                      ]"
                    >
                      {{ index + 1 }}
                    </span>

                    <img
                      v-if="rank.type === 'char'"
                      :src="rank.avatar"
                      alt=""
                      class="h-7 w-7 object-contain"
                    />

                    <Mark v-else :svg="rank.mark" class-name="h-6 w-6" />

                    <Link
                      :href="
                        route('profile.show', {
                          type: rank.type === 'char' ? 'char' : 'guild',
                          name: rank.type === 'char' ? rank.name : rank.guild,
                        })
                      "
                      class="truncate text-xs font-semibold text-zinc-200"
                    >
                      {{ rank.type === "char" ? rank.name : rank.guild }}
                    </Link>
                  </div>

                  <div
                    class="flex items-center gap-1.5 rounded border border-zinc-800 bg-zinc-950 px-2 py-1"
                  >
                    <span class="text-xs font-semibold text-white">
                      {{ rank.score }}
                    </span>

                    <span class="text-xs font-semibold uppercase text-blue-400">
                      {{ rank.tag }}
                    </span>
                  </div>
                </div>
              </div>
            </article>
          </div>

          <div v-else-if="section.style === 'compact'">
            <div
              class="mb-4 flex flex-wrap gap-1.5 border-b border-zinc-900 pb-3"
            >
              <button
                v-for="(group, index) in rankingGroups(section)"
                :key="`${group.title}-${index}`"
                type="button"
                @click="rankingTabs[sectionIndex] = index"
                :class="[
                  'rounded border px-3 py-1.5 text-xs font-semibold uppercase',
                  rankingTabs[sectionIndex] === index
                    ? 'border-blue-500/10 bg-blue-950/30 text-white'
                    : 'border-zinc-900 bg-zinc-950 text-zinc-500',
                ]"
              >
                {{ group.title }}
              </button>
            </div>

            <div
              class="grid grid-cols-1 gap-2 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4"
            >
              <RankCard
                v-for="(rank, index) in rows(
                  rankingGroups(section)[rankingTabs[sectionIndex]]?.rankings,
                )"
                :key="`${rank.name || rank.guild}-${index}`"
                :rank="rank"
              />
            </div>
          </div>

          <div
            v-else
            class="grid grid-cols-1 gap-2 sm:grid-cols-2 lg:grid-cols-4"
          >
            <div
              v-for="(rank, index) in rankingBox(section)"
              :key="`${rank.title}-${index}`"
            >
              <p
                class="mb-4 text-center text-xs font-semibold uppercase tracking-wider text-zinc-500"
              >
                {{ rank.title }}
              </p>

              <RankCard :rank="rank" />
            </div>
          </div>
        </div>
      </Section>
    </template>

    <Section v-if="marketItems.length" title="Mercado de Itens">
      <template #action>
        <Link
          :href="route('plugins.market.item')"
          class="text-xs font-semibold uppercase tracking-wider text-zinc-500 hover:text-blue-400"
        >
          Ver todos
        </Link>
      </template>

      <div class="grid grid-cols-2 gap-2 p-3 sm:grid-cols-3 lg:grid-cols-4">
        <article
          v-for="item in marketItems"
          :key="item.id"
          :class="[
            'flex flex-col justify-between rounded border bg-zinc-900/90 p-2.5',
            marketBorder(item),
          ]"
        >
          <div class="flex flex-col items-center">
            <img
              :src="itemImage(item.proto?.image)"
              :alt="itemName(item, props.fenrir_labels)"
              class="my-2 h-14 w-14 cursor-help object-contain"
              v-on="tipBindings(item)"
            />

            <h3
              :class="[
                'line-clamp-1 w-full text-center text-xs font-semibold',
                marketTone(item),
              ]"
            >
              {{ itemName(item, props.fenrir_labels) }}
            </h3>

            <span
              class="mt-1.5 inline-block rounded border border-zinc-800 bg-zinc-950 px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wider text-zinc-400"
            >
              {{ props.item_sections?.[item.proto?.section] || "Outro" }}
            </span>
          </div>

          <div class="mt-2.5 border-t border-zinc-800 pt-2">
            <button
              type="button"
              :disabled="!inertiaPage.props.auth?.user || buyForm.processing"
              @click="buy(item)"
              class="flex w-full items-center justify-center gap-1.5 rounded border border-zinc-800 bg-zinc-950 px-2 py-1"
            >
              <span class="text-xs font-semibold text-white">
                {{ money(item.price) }}
              </span>

              <span class="text-xs font-semibold uppercase text-blue-400">
                {{ props.market_coin }}
              </span>
            </button>
          </div>
        </article>
      </div>

      <ItemTip :tip="tip" :image="itemImage(tip?.item?.proto?.image)" />
    </Section>

    <section
      v-if="props.show_castle"
      class="border border-zinc-900 bg-zinc-950"
    >
      <div
        class="border-b border-blue-950/80 bg-gradient-to-r from-blue-900/30 via-blue-900/20 to-transparent p-2"
      >
        <h2 class="text-xs font-semibold uppercase tracking-wider text-white">
          Castle Siege
        </h2>
      </div>

      <div class="p-4">
        <div
          v-if="props.castle"
          class="flex flex-col items-center justify-between gap-4 border border-zinc-900 bg-zinc-900/30 p-4 sm:flex-row"
        >
          <div class="flex w-full items-center gap-4 sm:w-auto">
            <div class="shrink-0 border border-zinc-800 bg-zinc-950 p-2">
              <Mark :svg="props.castle.mark" class-name="h-16 w-16" />
            </div>

            <div class="space-y-1">
              <span
                class="text-[10px] font-bold uppercase tracking-widest text-blue-400"
              >
                Dono do Castelo
              </span>

              <div class="flex items-center gap-2">
                <img
                  :src="portrait(props.castle.avatar)"
                  alt=""
                  class="h-5 w-5 border border-zinc-800 object-cover"
                />

                <Link
                  :href="
                    route('profile.show', {
                      type: 'guild',
                      name: props.castle.OWNER_GUILD,
                    })
                  "
                  class="text-base font-bold text-white hover:text-blue-300"
                >
                  {{ props.castle.OWNER_GUILD }}
                </Link>
              </div>

              <div class="text-xs">
                <span class="text-zinc-500"> Guild Master: </span>

                <Link
                  :href="
                    route('profile.show', {
                      type: 'char',
                      name: props.castle.G_Master,
                    })
                  "
                  class="font-semibold text-zinc-300 hover:text-white"
                >
                  {{ props.castle.G_Master }}
                </Link>
              </div>
            </div>
          </div>

          <div
            class="w-full border-t border-zinc-900 pt-3 text-left sm:w-auto sm:border-l sm:border-t-0 sm:pl-4 sm:pt-0 sm:text-right"
          >
            <span
              class="block text-[10px] font-bold uppercase tracking-widest text-zinc-500"
            >
              Próxima Batalha
            </span>

            <span class="text-xs font-bold text-white">
              {{ props.castle_next }}
            </span>
          </div>
        </div>

        <div
          v-else
          class="border border-zinc-900 bg-zinc-900/30 p-6 text-center"
        >
          <p
            class="text-xs font-semibold uppercase tracking-wider text-zinc-500"
          >
            O trono de Lorencia está vago
          </p>
        </div>
      </div>
    </section>

    <section
      v-if="props.show_top_class"
      class="border border-zinc-900 bg-zinc-950"
    >
      <div
        class="border-b border-blue-950/80 bg-gradient-to-r from-blue-900/30 via-blue-900/20 to-transparent p-2"
      >
        <h2 class="text-xs font-semibold uppercase tracking-wider text-white">
          Top Class
        </h2>
      </div>

      <div
        class="relative overflow-hidden bg-cover bg-center"
        :style="{
          backgroundImage: `url('${props.top_class_images?.background || ''}')`,
        }"
      >
        <div
          class="flex min-h-[260px] flex-col justify-between bg-gradient-to-t from-zinc-950 via-zinc-950/60 to-transparent p-4"
          :style="
            topArt
              ? {
                  backgroundImage: `url('${topArt}')`,
                  backgroundPosition: 'left bottom',
                  backgroundRepeat: 'no-repeat',
                }
              : undefined
          "
        >
          <div class="z-10 flex items-center justify-end gap-1.5">
            <button
              v-for="(icon, index) in props.top_class_images?.icons || []"
              :key="icon"
              type="button"
              @click="selectedClass = index"
              :class="[
                'h-11 w-11 border bg-zinc-950 p-0.5',
                selectedClass === index
                  ? 'border-blue-500 opacity-100 shadow-[0_0_8px_rgba(59,130,246,0.5)]'
                  : 'border-zinc-800 opacity-60',
              ]"
            >
              <img :src="icon" alt="" class="h-full w-full object-cover" />
            </button>
          </div>

          <div class="z-10 mt-6 flex justify-end">
            <div class="w-full max-w-xs">
              <div
                v-if="topCharacter"
                class="border border-zinc-800 bg-zinc-950/90 p-3 shadow-2xl backdrop-blur-sm"
              >
                <div
                  class="mb-2.5 flex items-center justify-between border-b border-zinc-900 pb-2"
                >
                  <span
                    class="text-[10px] font-bold uppercase tracking-wider text-blue-400"
                  >
                    {{ props.classes?.[topCharacter.Class]?.name }}
                  </span>

                  <span class="text-xs font-bold text-white">
                    {{ resets.format(Number(topCharacter.resets || 0)) }}

                    <span
                      class="text-[10px] font-medium uppercase text-zinc-500"
                    >
                      RR
                    </span>
                  </span>
                </div>

                <div class="flex items-center gap-3">
                  <img
                    :src="portrait(topCharacter.Avatar)"
                    alt=""
                    class="h-12 w-12 border border-zinc-800 object-cover"
                  />

                  <div class="min-w-0 flex-1">
                    <Link
                      :href="
                        route('profile.show', {
                          type: 'char',
                          name: topCharacter.Name,
                        })
                      "
                      class="block truncate text-sm font-bold text-white hover:text-blue-300"
                    >
                      {{ topCharacter.Name }}
                    </Link>

                    <span
                      class="block text-[10px] font-medium uppercase tracking-wider text-zinc-500"
                    >
                      Líder da Categoria
                    </span>
                  </div>
                </div>
              </div>

              <div
                v-else
                class="border border-zinc-900 bg-zinc-950/90 p-4 text-center"
              >
                <p
                  class="text-xs font-medium uppercase tracking-wider text-zinc-500"
                >
                  Sem registros para esta classe
                </p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  </div>
</template>
