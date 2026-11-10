<script setup>
import { onMounted, onUnmounted, ref } from "vue";
import { router, usePage } from "@inertiajs/vue3";

const DURATION = 4500;

const page = usePage();
const toasts = ref([]);
const timers = new Map();

let removeSuccess = null;

const kinds = {
  success: {
    label: "Sucesso",
    color: "text-emerald-400",
  },
  warning: {
    label: "Atenção",
    color: "text-amber-400",
  },
  error: {
    label: "Erro",
    color: "text-red-400",
  },
  info: {
    label: "Informação",
    color: "text-blue-400",
  },
};

function dismiss(id) {
  const timer = timers.get(id);

  if (timer) {
    window.clearTimeout(timer);
    timers.delete(id);
  }

  toasts.value = toasts.value.filter((toast) => toast.id !== id);
}

function push(kind, message) {
  const id = `${Date.now()}-${Math.random().toString(36).slice(2, 8)}`;

  toasts.value = [
    ...toasts.value,
    {
      id,
      kind,
      message,
    },
  ];

  timers.set(
    id,
    window.setTimeout(() => dismiss(id), DURATION),
  );
}

function kindOf(type) {
  return Object.hasOwn(kinds, type) ? type : "success";
}

function showFlash(flash) {
  const message =
    typeof flash?.message === "string" ? flash.message.trim() : "";

  if (!message) {
    return;
  }

  push(kindOf(flash?.type), message);
}

function onSuccess(event) {
  showFlash(event.detail?.page?.props?.flash);
}

onMounted(() => {
  showFlash(page.props.flash);

  removeSuccess = router.on("success", onSuccess);
});

onUnmounted(() => {
  if (typeof removeSuccess === "function") {
    removeSuccess();
  }

  timers.forEach((timer) => window.clearTimeout(timer));
  timers.clear();
});
</script>

<template>
  <div
    class="pointer-events-none fixed inset-x-4 top-4 z-[9999] flex flex-col items-end gap-2 sm:left-auto sm:right-5 sm:w-96"
    aria-live="polite"
    aria-relevant="additions"
  >
    <TransitionGroup
      enter-active-class="transition-all duration-200 ease-out"
      enter-from-class="translate-y-2 opacity-0"
      enter-to-class="translate-y-0 opacity-100"
      leave-active-class="transition-all duration-150 ease-in"
      leave-from-class="translate-y-0 opacity-100"
      leave-to-class="-translate-y-2 opacity-0"
      move-class="transition-transform duration-200"
    >
      <div
        v-for="toast in toasts"
        :key="toast.id"
        class="pointer-events-auto w-full overflow-hidden rounded-2xl border border-zinc-800 bg-panel shadow-[0_20px_50px_-15px_rgba(0,0,0,0.9)]"
      >
        <div class="flex items-start gap-4 px-4 py-3.5">
          <div class="min-w-0 flex-1 space-y-1">
            <p
              :class="[
                'font-display text-xs font-extrabold uppercase',
                kinds[toast.kind].color,
              ]"
            >
              {{ kinds[toast.kind].label }}
            </p>

            <p class="break-words text-sm leading-5 text-zinc-300">
              {{ toast.message }}
            </p>
          </div>

          <button
            type="button"
            class="shrink-0 rounded-full px-2 py-0.5 text-xs font-semibold text-zinc-500 transition-colors hover:bg-zinc-800 hover:text-white"
            aria-label="Fechar notificação"
            @click="dismiss(toast.id)"
          >
            Fechar
          </button>
        </div>
      </div>
    </TransitionGroup>
  </div>
</template>
