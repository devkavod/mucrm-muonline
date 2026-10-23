import { useState } from 'react'
import { useForm, usePage } from '@inertiajs/react'
import { route } from '@mucrm/route'
import { FilterForm, Pager, Section } from '@theme/components/Section'
import { ItemTip, bindTip, fenrirTone, itemFlags } from '@theme/components/ItemTip'
import { itemImage, itemName, money, rows } from '@theme/lib/list'

export default function Items({ items, coin, categories, fenrir_labels, filters }) {
    const { app, auth } = usePage().props
    const list = rows(items)
    const [tip, setTip] = useState(null)
    const sections = categories && typeof categories === 'object' ? Object.entries(categories) : []

    return (
        <Section title="Mercado de Itens">
            <FilterForm action={route('plugins.market.item')}>
                <div className="grid grid-cols-1 gap-2 px-4 py-4 sm:grid-cols-2 lg:grid-cols-4">
                    <input name="search" defaultValue={filters?.search || ''} placeholder="Buscar..." className="rounded border border-zinc-900 bg-zinc-900/90 px-3 py-2 text-xs text-white placeholder:text-zinc-500" />
                    <select name="section" defaultValue={filters?.section || ''} className="rounded border border-zinc-900 bg-zinc-900/90 px-3 py-2 text-xs text-zinc-300">
                        <option value="">Todas as Categorias</option>
                        {sections.map(([id, name]) => <option key={id} value={id}>{name}</option>)}
                    </select>
                    <select name="order" defaultValue={filters?.order || 'price_asc'} className="rounded border border-zinc-900 bg-zinc-900/90 px-3 py-2 text-xs text-zinc-300">
                        <option value="price_asc">Preço: Crescente</option>
                        <option value="price_desc">Preço: Decrescente</option>
                    </select>
                    <button type="submit">Buscar</button>
                </div>
            </FilterForm>
            <div className="grid grid-cols-2 gap-3 p-4 sm:grid-cols-3 lg:grid-cols-4">
                {list.length ? list.map((item) => (
                    <Card key={item.id} item={item} categories={categories} labels={fenrir_labels} coin={coin} base={app.url} logged={Boolean(auth?.user)} onTip={setTip} />
                )) : <p className="col-span-full rounded border border-zinc-800 bg-zinc-900 py-12 text-center text-sm text-zinc-500">Nenhum item encontrado no mercado no momento.</p>}
            </div>
            <div className="px-4 pb-4"><Pager source={items} /></div>
            <ItemTip tip={tip} image={itemImage(app.url, tip?.item?.proto?.image)} />
        </Section>
    )
}

function Card({ item, categories, labels, coin, base, logged, onTip }) {
    const [open, setOpen] = useState(false)
    const flags = itemFlags(item)
    const name = item.display_name || itemName(item, labels)
    const tone = flags.fenrir ? fenrirTone(flags.fenrirType) : flags.ancient ? 'text-yellow-500' : flags.excellent ? 'text-blue-400' : 'text-zinc-200'
    const border = flags.fenrir ? 'border-orange-900/50' : flags.ancient ? 'border-yellow-900/50' : flags.excellent ? 'border-blue-900/50' : 'border-zinc-800'
    const glow = flags.fenrir ? 'bg-orange-500/10' : flags.ancient ? 'bg-yellow-500/10' : flags.excellent ? 'bg-blue-500/10' : 'bg-green-500/5'

    return (
        <article className={`relative flex flex-col justify-between rounded border bg-zinc-900 p-3 ${border}`}>
            <div className="flex flex-col items-center">
                <div className="relative my-2 cursor-help" {...bindTip(onTip, item, name)}>
                    <div className={`absolute inset-0 rounded-full blur-lg ${glow}`} />
                    <img src={itemImage(base, item.proto?.image)} alt={name} className="relative h-16 w-16 object-contain drop-shadow-[0_4px_8px_rgba(0,0,0,0.7)]" />
                    {flags.stackable && flags.quantity > 1 ? <span className="absolute -top-1 -right-1 rounded border border-zinc-900 bg-[#d4af37] px-1.5 py-0.5 text-[9px] font-bold text-zinc-950">x{flags.quantity}</span> : null}
                </div>
                <h2 className={`line-clamp-2 w-full text-center text-xs font-bold tracking-tight ${tone}`}>{name}</h2>
                <span className="mt-1.5 inline-block rounded-full border border-zinc-800/80 bg-zinc-950 px-2 py-0.5 text-[9px] font-bold uppercase tracking-wider text-zinc-500">{categories?.[item.proto?.section] || 'Outro'}</span>
            </div>
            <div className="mt-3 border-t border-zinc-800/60 pt-2 text-center">
                <p className="text-xs font-bold tracking-tight text-zinc-100">{money(item.price)} <span className="text-[10px] font-normal uppercase text-zinc-500">{coin?.name || coin}</span></p>
                {logged ? (
                    <button type="button" onClick={() => { onTip(null); setOpen(true) }} className="mt-2 w-full rounded bg-zinc-100 py-1.5 text-[11px] font-bold uppercase tracking-wider text-zinc-950 shadow hover:bg-zinc-200">Comprar</button>
                ) : <p className="mt-2 w-full rounded bg-zinc-800/60 py-1.5 text-center text-[10px] font-bold uppercase text-zinc-500">Deslogado</p>}
            </div>
            {open ? <Confirm item={item} name={name} coin={coin?.name || coin} base={base} onClose={() => setOpen(false)} /> : null}
        </article>
    )
}

function Confirm({ item, name, coin, base, onClose }) {
    const form = useForm({})

    return (
        <div className="fixed inset-0 z-[100] flex items-center justify-center bg-black/75 p-4 backdrop-blur-sm" onClick={onClose}>
            <div className="w-full max-w-sm rounded border border-zinc-800 bg-zinc-900 p-6 text-center shadow-2xl" onClick={(event) => event.stopPropagation()}>
                <div className="mx-auto mb-3 flex size-16 items-center justify-center rounded border border-zinc-800 bg-zinc-950 p-2">
                    <img src={itemImage(base, item.proto?.image)} alt="" className="h-full w-full object-contain" />
                </div>
                <h3 className="mb-1 text-base font-bold text-zinc-100">Confirmar Compra</h3>
                <p className="mb-4 text-xs text-zinc-400">Deseja realmente comprar o item <strong className="text-zinc-200">{name}</strong> por <strong className="text-zinc-100">{money(item.price)} {coin}</strong>?</p>
                <div className="grid grid-cols-2 gap-2">
                    <button type="button" onClick={onClose} className="rounded bg-zinc-800 py-2.5 text-xs font-bold uppercase tracking-wider text-zinc-300 hover:bg-zinc-700">Cancelar</button>
                    <button type="button" disabled={form.processing} onClick={() => form.post(route('plugins.market.item.buy', { id: item.id }))} className="rounded bg-emerald-600 py-2.5 text-xs font-bold uppercase tracking-wider text-white hover:bg-emerald-500">Confirmar</button>
                </div>
            </div>
        </div>
    )
}
