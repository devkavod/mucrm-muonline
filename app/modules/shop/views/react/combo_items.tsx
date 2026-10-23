import { useState } from 'react'
import { Link, useForm, usePage } from '@inertiajs/react'
import { route } from '@mucrm/route'
import { FilterForm, Pager, Section } from '@theme/components/Section'
import { itemImage, media, money, rows } from '@theme/lib/list'

export default function ComboItems({ category, subCategory, items, coin, filters }) {
    const { app, auth } = usePage().props
    const list = rows(items)
    const [details, setDetails] = useState(null)
    const [confirm, setConfirm] = useState(null)

    return (
        <Section title={`Shopping ${category?.name || ''} / ${subCategory?.name || ''}`}>
            <div className="grid grid-cols-1 gap-6 p-4 lg:grid-cols-12">
                <aside className="flex flex-col gap-2 lg:col-span-3">
                    <h2 className="px-2 text-xs font-bold uppercase tracking-widest text-zinc-500">Subcategorias</h2>
                    {rows(category?.sub_categories).map((sub) => (
                        <Link key={sub.id || sub.slug} href={route('shoppings.combo.category.subcategory', { category: category.slug, subcategory: sub.slug })} className="rounded border border-zinc-800 bg-zinc-900/30 px-3 py-2.5 text-sm font-semibold text-zinc-200">{sub.name}</Link>
                    ))}
                </aside>
                <div className="lg:col-span-9">
                    <FilterForm action={route('shoppings.combo.category.subcategory', { category: category.slug, subcategory: subCategory.slug })}>
                        <div className="mb-4 flex flex-col gap-3 sm:flex-row">
                            <input name="search" defaultValue={filters?.search || ''} placeholder="Buscar por nome do item..." className="flex-1 rounded border border-zinc-800 bg-zinc-900/30 px-4 py-2.5 text-sm" />
                            <select name="order" defaultValue={filters?.order || ''} className="rounded border border-zinc-800 bg-zinc-900/30 px-3 py-2.5 text-sm">
                                <option value="">Ordenar por preço</option>
                                <option value="price_asc">Preço: Crescente</option>
                                <option value="price_desc">Preço: Decrescente</option>
                            </select>
                            <button type="submit">Buscar</button>
                        </div>
                    </FilterForm>
                    <div className="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        {list.length ? list.map((item) => (
                            <article key={item.id} className="overflow-hidden rounded border border-zinc-800 bg-zinc-900/40">
                                <div className="relative flex aspect-square items-center justify-center bg-zinc-950/50">
                                    <img src={media(app.url, `platform/combo/${item.image}`)} alt={item.name} className="h-24 w-24 object-contain" />
                                    {Number(item.ancient_opt) > 0 ? <span className="absolute left-2 top-2 rounded border border-blue-700/50 bg-blue-950/80 px-1.5 py-0.5 text-[9px] font-bold uppercase text-blue-400">Ancient</span> : null}
                                </div>
                                <div className="space-y-3 border-t border-zinc-800/50 p-5">
                                    <h3 className="truncate text-sm font-bold uppercase text-zinc-100">{item.name}</h3>
                                    <p className="flex justify-between text-xs text-zinc-500">Preço: <span className="font-bold text-zinc-200">{money(item.price)} {coin?.name}</span></p>
                                    <button type="button" onClick={() => setDetails(item)} className="w-full rounded border border-zinc-800 bg-zinc-800/50 py-2 text-xs font-semibold text-zinc-300">Ver Conteúdo</button>
                                    {auth?.user ? <button type="button" onClick={() => setConfirm(item)} className="w-full rounded bg-zinc-200 py-2.5 text-xs font-bold uppercase tracking-widest text-zinc-900">Comprar</button> : <p className="rounded bg-zinc-800 py-2.5 text-center text-xs font-bold uppercase text-zinc-600">Bloqueado</p>}
                                </div>
                            </article>
                        )) : <p className="col-span-full py-16 text-center text-sm italic text-zinc-500">Nenhum item encontrado nesta subcategoria.</p>}
                    </div>
                    <Pager source={items} />
                </div>
            </div>
            {details ? <Details item={details} base={app.url} onClose={() => setDetails(null)} /> : null}
            {confirm ? <Confirm item={confirm} category={category} subCategory={subCategory} onClose={() => setConfirm(null)} /> : null}
        </Section>
    )
}

function Details({ item, base, onClose }) {
    return (
        <div className="fixed inset-0 z-50 flex items-center justify-center bg-zinc-950/80 p-4" onClick={onClose}>
            <div className="max-h-[80vh] w-full max-w-lg overflow-auto rounded border border-zinc-800 bg-zinc-950 p-5" onClick={(event) => event.stopPropagation()}>
                <h3 className="text-sm font-bold uppercase text-white">{item.name}</h3>
                <ul className="mt-3 space-y-1 text-xs text-zinc-400">
                    <li>Level +{item.level || 0}</li>
                    {item.luck ? <li>Luck</li> : null}
                    {item.skill ? <li>Skill</li> : null}
                    {item.aditional ? <li>{item.aditional}</li> : null}
                </ul>
                <div className="mt-4 space-y-2">
                    {rows(item.items).map((piece, index) => (
                        <div key={index} className="flex items-center gap-3 rounded border border-zinc-900 p-2">
                            <img src={itemImage(base, piece.proto?.image)} alt="" className="h-10 w-10 object-contain" />
                            <div>
                                <p className="text-xs font-semibold text-zinc-200">{piece.proto?.name}</p>
                                <p className="text-[11px] text-zinc-500">Qtd {piece.quantity || 1}{piece.excellent ? ' · Excellent' : ''}</p>
                            </div>
                        </div>
                    ))}
                </div>
            </div>
        </div>
    )
}

function Confirm({ item, category, subCategory, onClose }) {
    const form = useForm({})

    return (
        <div className="fixed inset-0 z-50 flex items-center justify-center bg-zinc-950/80 p-4">
            <div className="w-full max-w-sm rounded border border-zinc-800 bg-zinc-950 p-5 text-center">
                <p className="text-sm text-zinc-300">Confirmar a compra de {item.name}?</p>
                <div className="mt-4 flex justify-center gap-2">
                    <button type="button" onClick={onClose} className="rounded border border-zinc-800 px-4 py-2 text-xs">Cancelar</button>
                    <button type="button" disabled={form.processing} onClick={() => form.post(route('combo.buy.item', { category: category.slug, subcategory: subCategory.slug, item: item.id }))} className="rounded bg-zinc-100 px-4 py-2 text-xs font-bold text-zinc-950">Confirmar</button>
                </div>
            </div>
        </div>
    )
}
