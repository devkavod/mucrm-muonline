import { Link } from '@inertiajs/react'
import { route } from '@mucrm/route'
import { Section } from '@theme/components/Section'
import { rows } from '@theme/lib/list'

export default function Shoppings({ shoppings, shoppings_combo }) {
    const unique = rows(shoppings)
    const combo = rows(shoppings_combo)

    return (
        <Section title="Nossos Shoppings">
            <div className="space-y-8 p-4">
                {unique.length ? (
                    <div>
                        <h2 className="mb-4 text-xs font-semibold uppercase tracking-wider text-zinc-400">Shoppings Únicos</h2>
                        <div className="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">
                            {unique.map((shop) => <Card key={shop.id || shop.slug} shop={shop} href={route('shoppings.category', { category: shop.slug })} />)}
                        </div>
                    </div>
                ) : null}
                {combo.length ? (
                    <div>
                        <h2 className="mb-4 text-xs font-semibold uppercase tracking-wider text-zinc-400">Shoppings Combo</h2>
                        <div className="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">
                            {combo.map((shop) => <Card key={shop.id || shop.slug} shop={shop} href={route('shoppings.combo.category', { category: shop.slug })} />)}
                        </div>
                    </div>
                ) : null}
                {!unique.length && !combo.length ? <p className="py-16 text-center text-sm italic text-zinc-500">Nenhum shopping disponível</p> : null}
            </div>
        </Section>
    )
}

function Card({ shop, href }) {
    return (
        <article className="flex h-full flex-col rounded border border-zinc-800 bg-zinc-900/50 p-6">
            <h3 className="text-xl font-semibold text-zinc-100">{shop.name}</h3>
            <p className="mt-2 flex-1 text-sm leading-relaxed text-zinc-400">{shop.description}</p>
            <Link href={href} className="mt-6 rounded border border-blue-500/50 bg-blue-900/40 px-4 py-2 text-center text-xs font-bold uppercase tracking-wider text-white">Acessar</Link>
        </article>
    )
}
