import { Link } from '@inertiajs/react'
import { route } from '@mucrm/route'
import { Section } from '@theme/components/Section'
import { rows } from '@theme/lib/list'

export default function Category({ category, combo }) {
    const subs = rows(category?.sub_categories)
    const name = combo ? 'shoppings.combo.category.subcategory' : 'shoppings.category.subcategory'

    return (
        <Section title={`Shopping ${category?.name || ''}`}>
            <div className="grid grid-cols-1 gap-3 p-4 lg:grid-cols-12">
                <aside className="flex flex-col gap-1 lg:col-span-3">
                    <h2 className="px-1 py-1 text-xs font-semibold uppercase tracking-wider text-zinc-400">Subcategorias</h2>
                    {subs.map((sub) => (
                        <Link key={sub.id || sub.slug} href={route(name, { category: category.slug, subcategory: sub.slug })} className="flex items-center justify-between rounded border border-zinc-900 bg-zinc-950 px-3 py-2 text-xs text-zinc-300 hover:border-zinc-800 hover:text-white">
                            <span className="truncate">{sub.name}</span>
                            <span className="text-zinc-600">›</span>
                        </Link>
                    ))}
                </aside>
                <div className="flex min-h-80 flex-col items-center justify-center rounded border border-zinc-900 bg-zinc-950 p-8 text-center lg:col-span-9">
                    <h3 className="text-xs font-semibold uppercase tracking-wider text-white">Nenhum shopping selecionado</h3>
                    <p className="mt-2 max-w-sm text-xs text-zinc-500">Selecione uma das subcategorias no menu ao lado para listar os itens disponíveis para compra.</p>
                </div>
            </div>
        </Section>
    )
}
