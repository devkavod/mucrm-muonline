import { usePage } from '@inertiajs/react'

export default function Gates({ gates }) {
    const { app } = usePage().props
    const list = Array.isArray(gates) ? gates : []
    const image = (path) => `${String(app?.url || '').replace(/\/$/, '')}/public/${path}`

    return (
        <div className="flex min-h-screen items-start justify-center bg-zinc-50 text-zinc-900">
            <div className="flex min-h-screen w-full max-w-[440px] flex-col border-x border-zinc-200/80 bg-white pb-12 shadow-[0_0_50px_-15px_rgba(0,0,0,0.08)]">
                <div className="relative aspect-[16/9] overflow-hidden border-b border-zinc-200/60 bg-zinc-100">
                    <img src={image('images/gate-wallpaper.png')} alt="" className="h-full w-full object-cover" />
                    <div className="absolute inset-0 bg-gradient-to-t from-white via-transparent to-transparent" />
                </div>
                <div className="relative z-20 -mt-12 mb-8 flex flex-col items-center px-6 text-center">
                    <div className="size-24 overflow-hidden rounded-2xl border-2 border-white bg-white p-1 shadow-[0_15px_35px_-5px_rgba(0,0,0,0.12)]">
                        <img src={image('images/logo.png')} alt="" className="h-full w-full rounded object-cover" />
                    </div>
                    <h1 className="mt-4 text-2xl font-bold uppercase tracking-tighter text-zinc-950">{app?.name}</h1>
                    <div className="my-3 h-0.5 w-8 bg-zinc-200" />
                    <p className="max-w-[85%] text-xs font-medium tracking-wide text-zinc-500">Links Oficiais e Canais de Atendimento</p>
                </div>
                <div className="flex-1 px-6">
                    <div className="grid grid-cols-2 gap-3">
                        {list.map((item) => (
                            <a key={item.link || item.title} href={item.link} target="_blank" rel="noreferrer" className="flex min-h-[95px] flex-col justify-between rounded border border-zinc-200/70 bg-white p-4 shadow-sm">
                                <div className="mb-2 flex size-8 items-center justify-center rounded border border-zinc-100 bg-zinc-50">
                                    {item.icon ? <img src={image(`images/redes/${item.icon}.svg`)} alt="" className="size-4 object-contain" /> : null}
                                </div>
                                <div className="w-full truncate leading-tight">
                                    <span className="block truncate text-xs font-semibold uppercase tracking-wide text-zinc-800">{item.title}</span>
                                    {item.description ? <span className="mt-0.5 block truncate text-[10px] text-zinc-500">{item.description}</span> : null}
                                </div>
                            </a>
                        ))}
                    </div>
                </div>
                <footer className="mt-12 border-t border-zinc-100 pt-4 text-center">
                    <a href="https://mucrm.com.br" target="_blank" rel="noreferrer" className="text-[10px] uppercase tracking-[0.25em] text-zinc-700">Powered by <span className="font-bold text-zinc-500">MUCRM Game Framework</span></a>
                </footer>
            </div>
        </div>
    )
}

Gates.layout = (page) => page
