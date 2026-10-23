import { Link, usePage } from '@inertiajs/react'
import { route } from '@mucrm/route'
import { FilterForm, Pager, Section } from '@theme/components/Section'
import { itemImage, money, rows } from '@theme/lib/list'

export default function Items({ category, subCategory, items, coin, filters }) {
    const { app, auth } = usePage().props
    const list = rows(items)
    const subs = rows(category?.sub_categories)

    return (
        <Section title={`Shopping ${category?.name || ''} / ${subCategory?.name || ''}`}>
            <div className="grid grid-cols-1 gap-3 p-4 lg:grid-cols-12">
                <aside className="flex flex-col gap-1 lg:col-span-3">
                    <h2 className="px-1 text-xs font-semibold uppercase tracking-wider text-zinc-400">Subcategorias</h2>
                    {subs.map((sub) => (
                        <Link key={sub.id || sub.slug} href={route('shoppings.category.subcategory', { category: category.slug, subcategory: sub.slug })} className={`flex items-center justify-between rounded border px-3 py-2 text-xs ${sub.slug === subCategory?.slug ? 'border-blue-900 bg-blue-950/30 text-white' : 'border-zinc-900 bg-zinc-950 text-zinc-300'}`}>
                            <span className="truncate">{sub.name}</span>
                        </Link>
                    ))}
                </aside>
                <div className="space-y-3 lg:col-span-9">
                    <FilterForm action={route('shoppings.category.subcategory', { category: category.slug, subcategory: subCategory.slug })}>
                        <div className="grid grid-cols-1 gap-2 sm:grid-cols-12">
                            <input name="search" defaultValue={filters?.search || ''} placeholder="Buscar por nome do item..." className="rounded border border-zinc-900 bg-zinc-900/90 px-3 py-2 text-xs text-white sm:col-span-6" />
                            <select name="order" defaultValue={filters?.order || ''} className="rounded border border-zinc-900 bg-zinc-900/90 px-3 py-2 text-xs text-zinc-300 sm:col-span-3">
                                <option value="">Ordenar por preço</option>
                                <option value="price_asc">Preço: Crescente</option>
                                <option value="price_desc">Preço: Decrescente</option>
                            </select>
                            <button type="submit" className="sm:col-span-3">Buscar</button>
                        </div>
                    </FilterForm>
                    <div className="grid grid-cols-1 gap-2 sm:grid-cols-2">
                        {list.length ? list.map((item) => (
                            <article key={item.id} className="flex flex-col justify-between rounded border border-zinc-900 bg-zinc-950 p-2.5">
                                <div className="mb-2 flex aspect-video items-center justify-center rounded border border-zinc-900 bg-zinc-900/50">
                                    <img src={itemImage(app.url, item.proto?.image)} alt={item.proto?.name || ''} className="h-16 w-16 object-contain" />
                                </div>
                                <h3 className="truncate text-xs font-semibold uppercase tracking-wider text-white">{item.proto?.name}</h3>
                                <p className="mt-2 flex items-center justify-between rounded bg-zinc-900/90 px-2 py-1.5 text-xs">
                                    <span className="text-zinc-400">Preço:</span>
                                    <span className="font-semibold text-white">{money(item.price)} <span className="uppercase text-blue-400">{coin?.name}</span></span>
                                </p>
                                {auth?.user ? (
                                    <Link href={route('shoppings.category.subcategory.show_item', { category: category.slug, subcategory: subCategory.slug, item: item.id })} className="mt-2 rounded border border-blue-500/40 bg-blue-900/30 py-2 text-center text-[10px] font-bold uppercase tracking-widest text-white">Comprar</Link>
                                ) : <p className="mt-2 rounded bg-zinc-800 py-2 text-center text-[10px] font-bold uppercase text-zinc-500">Bloqueado</p>}
                            </article>
                        )) : <p className="col-span-full py-16 text-center text-sm italic text-zinc-500">Nenhum item encontrado nesta subcategoria.</p>}
                    </div>
                    <Pager source={items} />
                </div>
            </div>
        </Section>
    )
}
