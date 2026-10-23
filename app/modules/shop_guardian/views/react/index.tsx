import { useState } from 'react'
import { useForm, usePage } from '@inertiajs/react'
import { src } from '@mucrm/asset'
import { route } from '@mucrm/route'
import { Pager, Section } from '@theme/components/Section'
import { rows } from '@theme/lib/list'
import { guardianSchema } from '@theme/lib/schemas'

export default function Guardian({ items, coins }) {
    const list = rows(items)

    return (
        <Section title="Novidades exclusivas para você!">
            <div className="grid grid-cols-1 gap-4 p-4 sm:grid-cols-2 xl:grid-cols-3">
                {list.length ? list.map((item) => <Card key={item.id} item={item} coins={coins} />) : <p className="col-span-full py-16 text-center text-sm italic text-zinc-500">Nenhum item encontrado nesta subcategoria.</p>}
            </div>
            <div className="px-4 pb-4"><Pager source={items} /></div>
        </Section>
    )
}

function Card({ item, coins }) {
    const { auth } = usePage().props
    const [qty, setQty] = useState(1)
    const form = useForm({ qty: 1 })
    const notes = String(item.description || '').split(',').map((note) => note.trim()).filter(Boolean)
    const sold = Number(item.sold || 0)
    const stock = Number(item.quantity || 0)

    function submit(event) {
        event.preventDefault()
        const parsed = guardianSchema.safeParse({ qty })
        if (!parsed.success) return
        form.transform(() => ({ qty }))
        form.post(route('guardian.packages.buy', { item: item.id }))
    }

    return (
        <article className="relative flex flex-col overflow-hidden rounded border border-zinc-800 bg-zinc-900/40">
            <div className="group absolute right-3 top-3 z-20">
                <span className="text-xs text-zinc-500">i</span>
                <div className="absolute right-0 top-full z-50 mt-2 hidden min-w-52 rounded border border-zinc-800 bg-zinc-950 p-3 group-hover:block">
                    {notes.map((note) => <p key={note} className="text-[11px] text-zinc-300">• {note}</p>)}
                </div>
            </div>
            <div className="flex aspect-square items-center justify-center bg-zinc-950/50 p-8">
                <img src={src(`platform/guardian/packages/${item.imagem}`)} alt={item.name} className="max-h-full max-w-full object-contain" />
            </div>
            <div className="flex flex-1 flex-col border-t border-zinc-800/50 p-5 text-center">
                <h3 className="truncate text-sm font-semibold uppercase text-zinc-100">{item.name}</h3>
                {item.limited ? (
                    <div className="mt-3 rounded border border-zinc-800 bg-zinc-950/40 p-2.5">
                        <p className="text-[10px] font-bold uppercase text-amber-500">Limitado</p>
                        <p className="text-[10px] uppercase text-zinc-400">{sold} / {stock} vendidos</p>
                        <div className="mt-1 h-1.5 overflow-hidden rounded-full bg-zinc-800">
                            <div className="h-full bg-amber-500" style={{ width: `${stock > 0 ? Math.min(100, (sold / stock) * 100) : 0}%` }} />
                        </div>
                    </div>
                ) : null}
                <p className="mt-3 text-[10px] uppercase tracking-wider text-zinc-500">Preço Total</p>
                <p className="text-lg font-medium text-emerald-400">{Number(item.price || 0) * qty} <span className="text-xs uppercase text-zinc-500">{coins?.[item.coin_discount]?.name}</span></p>
                <div className="mx-auto my-4 flex items-center gap-2 rounded border border-zinc-800 bg-zinc-950/60 p-1.5">
                    <button type="button" onClick={() => setQty((current) => Math.max(1, current - 1))} className="px-2">-</button>
                    <span className="w-8 text-center text-sm font-bold text-zinc-100">{qty}</span>
                    <button type="button" onClick={() => setQty((current) => current + 1)} className="px-2">+</button>
                </div>
                {auth?.user ? (
                    <form onSubmit={submit}><button type="submit" disabled={form.processing} className="w-full rounded bg-zinc-200 py-2.5 text-xs font-bold uppercase tracking-widest text-zinc-900">Comprar</button></form>
                ) : <p className="rounded bg-zinc-800 py-2.5 text-xs font-bold uppercase text-zinc-600">Faça login para comprar</p>}
            </div>
        </article>
    )
}
