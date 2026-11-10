<script setup>
import { computed } from 'vue'
import { Link, usePage } from '@inertiajs/vue3'
import { theme_src } from '@mucrm/asset'
import { CloudDownload, Cpu, Download, ExternalLink, Gamepad2, Gpu, HardDrive, MemoryStick, Monitor, PackageOpen, UserPlus } from 'lucide-vue-next'
import SectionTitle from '../components/SectionTitle.vue'

const props = defineProps({
    downloads: {
        type: Array,
        default: () => [],
    },
})

const page = usePage()
const server = computed(() => page.props.shell?.server || {})
const name = computed(() => server.value.name || page.props.app?.name || 'MUCRM')
const logged = computed(() => Boolean(page.props.shell?.account))
const banner = theme_src('images/banner.jpg')

/** O backend devolve todos os registros; só os ativos aparecem no site. */
const list = computed(() => (Array.isArray(props.downloads) ? props.downloads : [])
    .filter((item) => item && item.url && item.active !== false && item.active !== 0 && item.active !== '0'))

const main = computed(() => list.value[0] || null)

function size(value) {
    const mb = Number(value)

    if (!mb) {
        return ''
    }

    return mb >= 1024 ? `${(mb / 1024).toLocaleString('pt-BR', { maximumFractionDigits: 1 })} GB` : `${mb.toLocaleString('pt-BR')} MB`
}

const requirements = [
    { icon: Cpu, item: 'Processador', minimum: 'Intel Celeron 1.4 GHz', recommended: 'Intel i3 2.0 GHz+' },
    { icon: MemoryStick, item: 'Memória', minimum: '2 GB', recommended: '4 GB+' },
    { icon: Monitor, item: 'Sistema', minimum: 'Windows 7', recommended: 'Windows 10 / 11' },
    { icon: Gpu, item: 'Vídeo', minimum: '1 GB VRAM', recommended: '4 GB+ VRAM' },
]

const drivers = [
    { label: 'NVIDIA', note: 'GeForce', url: 'https://www.nvidia.com/pt-br/drivers/' },
    { label: 'AMD', note: 'Radeon', url: 'https://www.amd.com/pt/support/download/drivers.html' },
    { label: 'Intel', note: 'Gráficos integrados', url: 'https://www.intel.com.br/content/www/br/pt/download-center/home.html' },
]

const steps = computed(() => [
    logged.value
        ? { icon: UserPlus, title: 'Conta pronta', text: 'Você já está conectado ao site.' }
        : { icon: UserPlus, title: 'Crie sua conta', text: 'É grátis e leva menos de um minuto.', href: route('register'), action: 'Criar conta' },
    { icon: CloudDownload, title: 'Baixe o cliente', text: 'Escolha um dos links de download acima.' },
    { icon: PackageOpen, title: 'Instale ou extraia', text: 'Rode o instalador ou extraia o arquivo numa pasta.' },
    { icon: Gamepad2, title: 'Entre no jogo', text: 'Abra o launcher e use sua conta e senha.' },
])
</script>

<template>
    <section class="relative overflow-hidden rounded-2xl border border-zinc-800 bg-panel">
        <div class="absolute inset-0 bg-cover bg-center opacity-40" :style="{ backgroundImage: `url('${banner}')` }" />
        <div class="absolute inset-0 bg-[linear-gradient(90deg,rgba(11,9,7,0.96)_0%,rgba(11,9,7,0.8)_55%,rgba(11,9,7,0.4)_100%)]" />

        <div class="relative flex flex-col gap-8 p-8 sm:p-12 lg:flex-row lg:items-center lg:justify-between">
            <div class="max-w-xl">
                <p class="eyebrow">Download</p>
                <h1 class="display mt-3 text-4xl sm:text-5xl">Baixe e comece a <span class="text-gold">jogar</span></h1>
                <p class="mt-4 text-sm leading-relaxed text-zinc-300">
                    Instale o cliente oficial de {{ name }}<template v-if="server.version">&nbsp;{{ server.version }}</template>
                    e entre no servidor em poucos minutos.
                </p>
            </div>

            <div v-if="main" class="w-full rounded-2xl border border-white/10 bg-black/55 p-6 backdrop-blur-sm lg:w-[360px]">
                <p class="font-display text-[11px] font-extrabold uppercase tracking-[0.12em] text-zinc-400">Download principal</p>
                <p class="mt-1 truncate font-display text-xl font-extrabold text-white">{{ main.name }}</p>
                <p class="mt-1 text-xs text-zinc-400">
                    <template v-if="main.version">Versão {{ main.version }}</template>
                    <template v-if="main.version && size(main.size)"> · </template>
                    {{ size(main.size) }}
                </p>
                <a :href="main.url" target="_blank" rel="noreferrer" class="btn-primary mt-5 w-full py-4 text-sm">
                    <Download :size="18" />
                    Baixar agora
                </a>
            </div>
        </div>
    </section>

    <section>
        <SectionTitle title="Links de" gold="download" subtitle="Escolha o link de sua preferência. Se um estiver lento, tente outro." />

        <div v-if="list.length" class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
            <article v-for="item in list" :key="item.id || item.url" class="card flex flex-col p-5 transition-colors hover:border-blue-500/40">
                <div class="flex items-start gap-4">
                    <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl border border-blue-500/30 bg-blue-950/50 text-blue-400">
                        <HardDrive :size="22" />
                    </span>
                    <div class="min-w-0 flex-1">
                        <h3 class="truncate font-display text-base font-extrabold text-white">{{ item.name }}</h3>
                        <div class="mt-1.5 flex flex-wrap gap-1.5">
                            <span v-if="item.version" class="rounded-full bg-zinc-900 px-2.5 py-0.5 text-[11px] text-zinc-300">v{{ String(item.version).replace(/^v/i, '') }}</span>
                            <span v-if="size(item.size)" class="rounded-full bg-zinc-900 px-2.5 py-0.5 text-[11px] text-zinc-300">{{ size(item.size) }}</span>
                        </div>
                    </div>
                </div>

                <p v-if="item.description" class="mt-4 line-clamp-3 text-sm leading-relaxed text-zinc-400">{{ item.description }}</p>

                <div class="mt-auto pt-5">
                    <a :href="item.url" target="_blank" rel="noreferrer" class="btn-ghost btn-sm w-full">
                        <Download :size="16" />
                        Baixar
                    </a>
                </div>
            </article>
        </div>

        <div v-else class="card flex flex-col items-center px-6 py-14 text-center">
            <span class="flex h-14 w-14 items-center justify-center rounded-2xl border border-zinc-800 bg-black/40 text-zinc-500">
                <CloudDownload :size="26" />
            </span>
            <p class="mt-4 font-display text-lg font-extrabold uppercase text-white">Nenhum download disponível</p>
            <p class="mt-1 text-sm text-zinc-500">Os links do cliente aparecem aqui assim que forem publicados.</p>
        </div>
    </section>

    <section>
        <SectionTitle title="Como" gold="começar" />

        <ol class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <li v-for="(step, index) in steps" :key="step.title" class="card relative flex flex-col p-5">
                <span class="absolute right-5 top-4 font-display text-3xl font-black text-zinc-800">{{ String(index + 1).padStart(2, '0') }}</span>
                <span class="flex h-11 w-11 items-center justify-center rounded-xl border border-blue-500/30 bg-blue-950/50 text-blue-400">
                    <component :is="step.icon" :size="20" />
                </span>
                <p class="mt-4 font-display text-sm font-extrabold uppercase text-white">{{ step.title }}</p>
                <p class="mt-1 text-sm text-zinc-400">{{ step.text }}</p>
                <Link v-if="step.href" :href="step.href" class="link-more mt-3">{{ step.action }} ›</Link>
            </li>
        </ol>
    </section>

    <section class="grid gap-5 lg:grid-cols-[1.6fr_1fr]">
        <div class="card overflow-hidden">
            <h2 class="border-b border-zinc-800 bg-gradient-to-r from-blue-950/50 to-transparent px-5 py-4 font-display text-sm font-extrabold uppercase text-white">Requisitos de sistema</h2>
            <div class="overflow-x-auto">
                <table class="w-full min-w-[480px] text-left text-sm">
                    <thead>
                        <tr class="border-b border-zinc-800 font-display text-[11px] font-bold uppercase tracking-[0.08em] text-zinc-500">
                            <th class="px-5 py-3">Item</th>
                            <th class="px-5 py-3">Mínimo</th>
                            <th class="px-5 py-3 text-blue-400">Recomendado</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-800/70">
                        <tr v-for="row in requirements" :key="row.item">
                            <td class="px-5 py-3.5">
                                <span class="flex items-center gap-3 font-semibold text-zinc-200">
                                    <component :is="row.icon" :size="18" class="text-blue-400" />
                                    {{ row.item }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-zinc-400">{{ row.minimum }}</td>
                            <td class="px-5 py-3.5 font-semibold text-white">{{ row.recommended }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card overflow-hidden">
            <h2 class="border-b border-zinc-800 bg-gradient-to-r from-blue-950/50 to-transparent px-5 py-4 font-display text-sm font-extrabold uppercase text-white">Drivers de vídeo</h2>
            <p class="px-5 pt-4 text-sm text-zinc-400">Driver de vídeo atualizado evita travamentos e telas pretas.</p>
            <ul class="space-y-2.5 p-5">
                <li v-for="driver in drivers" :key="driver.label">
                    <a
                        :href="driver.url"
                        target="_blank"
                        rel="noreferrer"
                        class="group flex items-center justify-between gap-4 rounded-xl border border-zinc-800 bg-black/30 px-4 py-3 transition-colors hover:border-blue-500/40"
                    >
                        <span>
                            <span class="block font-display text-sm font-extrabold uppercase text-white">{{ driver.label }}</span>
                            <span class="block text-xs text-zinc-500">{{ driver.note }}</span>
                        </span>
                        <span class="flex items-center gap-1.5 text-xs font-semibold text-zinc-400 group-hover:text-blue-400">
                            Site oficial
                            <ExternalLink :size="14" />
                        </span>
                    </a>
                </li>
            </ul>
        </div>
    </section>
</template>
