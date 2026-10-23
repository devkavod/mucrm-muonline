import { usePage } from '@inertiajs/react'
import { Section } from '../components/Section'

const drivers = [
    ['ati.gif', 'AMD / ATI'],
    ['intel.gif', 'Intel'],
    ['matrox.gif', 'Matrox'],
    ['nvidia.gif', 'NVIDIA'],
    ['sis.gif', 'SiS'],
]

export default function Download({ downloads }) {
    const { app } = usePage().props
    const list = Array.isArray(downloads) ? downloads : []
    const image = (file) => `${String(app?.url || '').replace(/\/$/, '')}/public/images/drivers/${file}`

    return (
        <Section title="Downloads">
            <div className="p-3">
                <div className="grid grid-cols-1 gap-2 md:grid-cols-3">
                    {list.length ? list.map((item) => (
                        <article key={item.url || item.name} className="flex flex-col justify-between rounded border border-zinc-900 bg-zinc-900/90 p-3">
                            <div>
                                <h2 className="truncate text-xs font-semibold text-white">{item.name}</h2>
                                <p className="line-clamp-2 text-xs text-zinc-500">{item.description}</p>
                            </div>
                            <div className="mt-3 flex items-center justify-between border-t border-zinc-800 pt-2.5">
                                <span className="rounded border border-zinc-800 bg-zinc-950 px-2 py-0.5 text-xs font-semibold text-zinc-400">{item.size} MB</span>
                                <a href={item.url} target="_blank" rel="noreferrer" className="rounded bg-blue-600 px-3 py-1 text-xs font-semibold uppercase tracking-wider text-white hover:bg-blue-500">Baixar</a>
                            </div>
                        </article>
                    )) : <p className="col-span-full rounded border border-dashed border-zinc-900 py-8 text-center text-xs font-semibold uppercase tracking-wider text-zinc-500">Não há downloads disponíveis no momento</p>}
                </div>
            </div>
            <div className="space-y-2 px-3 pb-3">
                <h2 className="px-1 pt-2 text-xs font-semibold uppercase tracking-wider text-zinc-400">Requisitos de Sistema</h2>
                <div className="overflow-hidden rounded border border-zinc-900">
                    <table className="w-full text-left text-xs">
                        <thead className="border-b border-zinc-900 bg-zinc-900/40">
                            <tr>
                                <th className="px-3.5 py-2 uppercase tracking-wider text-zinc-400">Item</th>
                                <th className="px-3.5 py-2 uppercase tracking-wider text-zinc-400">Mínimo</th>
                                <th className="px-3.5 py-2 uppercase tracking-wider text-zinc-400">Recomendado</th>
                            </tr>
                        </thead>
                        <tbody className="divide-y divide-zinc-900">
                            <Row item="CPU" minimum="Intel Celeron 1.4 GHz" recommended="Intel i3 2.0 GHz+" />
                            <Row item="RAM" minimum="2 GB" recommended="4 GB+" />
                            <Row item="OS" minimum="Windows 7" recommended="Windows 10 / 11" />
                            <Row item="Vídeo" minimum="1 GB VRAM" recommended="4 GB+ VRAM" />
                        </tbody>
                    </table>
                </div>
            </div>
            <div className="space-y-2 px-3 pb-3">
                <h2 className="px-1 pt-2 text-xs font-semibold uppercase tracking-wider text-zinc-400">Drivers de Vídeo</h2>
                <div className="grid grid-cols-2 gap-2 md:grid-cols-5">
                    {drivers.map(([file, label]) => (
                        <a key={file} href="#" className="flex flex-col items-center justify-center rounded border border-zinc-900 bg-zinc-900/90 p-3">
                            <img src={image(file)} alt={label} className="mb-2 h-6 object-contain opacity-80" />
                            <span className="text-xs font-semibold uppercase tracking-wider text-zinc-400">{label}</span>
                        </a>
                    ))}
                </div>
            </div>
        </Section>
    )
}

function Row({ item, minimum, recommended }) {
    return (
        <tr>
            <td className="px-3.5 py-2.5 font-semibold uppercase text-zinc-400">{item}</td>
            <td className="px-3.5 py-2.5 text-zinc-300">{minimum}</td>
            <td className="px-3.5 py-2.5 font-semibold text-white">{recommended}</td>
        </tr>
    )
}
