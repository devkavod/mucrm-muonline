import { useEffect, useState } from 'react'
import { Link } from '@inertiajs/react'
import { route } from '@mucrm/route'
import { Mark, Section } from '../components/Section'

export default function Rankings({ boards, style, active }) {
    const list = Array.isArray(boards) ? boards : []
    const start = list.findIndex((board) => board.slug === active)
    const [selected, setSelected] = useState(start)

    useEffect(() => {
        setSelected(list.findIndex((board) => board.slug === active))
    }, [active])

    useEffect(() => {
        function onPop() {
            const match = window.location.pathname.match(/\/ranking\/([^/]+)\/?$/)
            const slug = match ? decodeURIComponent(match[1]) : ''
            setSelected(list.findIndex((board) => board.slug === slug))
        }

        window.addEventListener('popstate', onPop)

        return () => window.removeEventListener('popstate', onPop)
    }, [list])

    function choose(index) {
        const board = list[index]

        setSelected(index)

        if (board?.slug) {
            window.history.pushState({}, '', route('rankings.show', { slug: board.slug }))
        }
    }

    const board = selected >= 0 ? list[selected] : null
    const rows = board?.rankings || []

    return (
        <Section title={board?.title || 'Rankings'}>
            <div className="space-y-4 p-4">
                <div className="grid grid-cols-2 gap-2 sm:grid-cols-3 lg:grid-cols-4">
                    {list.map((item, index) => (
                        <button
                            key={`${item.slug}-${index}`}
                            type="button"
                            onClick={() => choose(index)}
                            className={`rounded border p-2 text-center text-xs font-medium ${selected === index ? 'border-blue-500/30 bg-blue-950/40 text-blue-400' : 'border-zinc-700 text-zinc-400 hover:border-blue-500/10 hover:bg-blue-950/30 hover:text-white'}`}
                        >
                            {item.title}
                        </button>
                    ))}
                </div>
                {!board ? (
                    <p className="flex items-center gap-3 bg-amber-600/5 p-6 text-sm text-amber-400">Selecione o ranking que deseja visualizar</p>
                ) : rows.length === 0 ? (
                    <p className="rounded border border-dashed border-zinc-800 py-16 text-center text-sm text-zinc-600">Nenhum ranking foi encontrado no momento.</p>
                ) : style === 'table' ? (
                    <Table rows={rows} tag={board.tag} />
                ) : (
                    <Box rows={rows} tag={board.tag} />
                )}
            </div>
        </Section>
    )
}

function Box({ rows, tag }) {
    return (
        <div className="grid grid-cols-1 gap-2 font-sans sm:grid-cols-2 lg:grid-cols-4">
            {rows.map((rank) => (
                <article key={`${rank.type}-${rank.count}-${rank.name || rank.guild}`} className="flex flex-col items-center justify-between rounded border border-zinc-900 bg-zinc-950 p-3">
                    <span className="mb-3 rounded border border-zinc-800 bg-zinc-900/90 px-2 py-0.5 text-xs font-semibold text-zinc-400">#{rank.count}</span>
                    {rank.type === 'char' ? (
                        <div className="relative mb-4">
                            <img src={rank.avatar} alt="" className="h-16 w-16 object-contain" />
                            {rank.guild ? (
                                <Link href={route('profile.show', { type: 'guild', name: rank.guild })} className="absolute -bottom-2.5 left-1/2 flex -translate-x-1/2 items-center gap-1.5 whitespace-nowrap rounded border border-zinc-800 bg-zinc-900 px-2 py-0.5 text-xs text-zinc-300">
                                    <Mark svg={rank.mark} className="h-3.5 w-3.5" />
                                    <span>{rank.guild}</span>
                                </Link>
                            ) : null}
                        </div>
                    ) : (
                        <div className="mb-4 flex flex-col items-center gap-1.5">
                            <Mark svg={rank.mark} className="h-16 w-16" />
                            <Link href={route('profile.show', { type: 'char', name: rank.master })} className="flex items-center gap-1.5 rounded border border-zinc-800 bg-zinc-900 px-2 py-0.5 text-xs text-zinc-300">
                                <img src={rank.avatar} alt="" className="h-3.5 w-3.5 object-contain" />
                                <span>{rank.master}</span>
                            </Link>
                        </div>
                    )}
                    <div className="w-full space-y-2 text-center">
                        <h3 className="truncate text-xs font-semibold text-white">
                            <Link href={route('profile.show', { type: rank.type === 'char' ? 'char' : 'guild', name: rank.type === 'char' ? rank.name : rank.guild })} className="hover:text-blue-400">
                                {rank.type === 'char' ? rank.name : rank.guild}
                            </Link>
                        </h3>
                        <div className="flex items-center justify-center gap-1.5 rounded border border-zinc-800 bg-zinc-900/90 px-2.5 py-1">
                            <span className="text-xs font-semibold text-white">{rank.score}</span>
                            <span className="text-xs font-semibold uppercase tracking-wider text-blue-400">{tag}</span>
                        </div>
                    </div>
                </article>
            ))}
        </div>
    )
}

function Table({ rows, tag }) {
    return (
        <div className="space-y-2">
            {rows.map((rank) => (
                <article key={`${rank.type}-${rank.count}-${rank.name || rank.guild}`} className="flex items-center justify-between gap-4 border border-zinc-800 bg-zinc-900 p-3">
                    <div className="flex min-w-0 items-center gap-3">
                        <span className="rounded border border-zinc-800 bg-zinc-900/90 px-2 py-0.5 text-xs font-semibold text-zinc-400">#{rank.count}</span>
                        {rank.type === 'char' ? <img src={rank.avatar} alt="" className="h-8 w-8 object-contain" /> : <Mark svg={rank.mark} className="h-8 w-8" />}
                        <Link href={route('profile.show', { type: rank.type === 'char' ? 'char' : 'guild', name: rank.type === 'char' ? rank.name : rank.guild })} className="truncate text-sm font-semibold text-zinc-100">
                            {rank.type === 'char' ? rank.name : rank.guild}
                        </Link>
                        {rank.type === 'char' && rank.guild ? (
                            <Link href={route('profile.show', { type: 'guild', name: rank.guild })} className="flex items-center gap-1 border-l border-zinc-700 pl-2 text-xs text-zinc-300">
                                <Mark svg={rank.mark} className="h-4 w-4" />
                                {rank.guild}
                            </Link>
                        ) : null}
                        {rank.type === 'guild' ? (
                            <Link href={route('profile.show', { type: 'char', name: rank.master })} className="flex items-center gap-1 border-l border-zinc-700 pl-2 text-xs text-zinc-300">
                                <img src={rank.avatar} alt="" className="h-5 w-5 object-contain" />
                                {rank.master}
                            </Link>
                        ) : null}
                    </div>
                    <div className="flex items-center gap-2 rounded border border-zinc-800 bg-zinc-950 px-3 py-1">
                        <span className="text-xs font-bold text-zinc-100">{rank.score}</span>
                        <span className="text-[9px] font-black uppercase tracking-tighter text-zinc-500">{tag}</span>
                    </div>
                </article>
            ))}
        </div>
    )
}
