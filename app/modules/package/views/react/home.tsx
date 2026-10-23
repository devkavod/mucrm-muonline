import { useState } from 'react'
import { useForm, usePage } from '@inertiajs/react'
import { route } from '@mucrm/route'
import { FilterForm, Pager, Section } from '@theme/components/Section'
import { media, money, rows } from '@theme/lib/list'

const types = { gold: 'Moedas', vip: 'Plano VIP', combo: 'Combo' }

export default function Packages({ packages, coins, filters }) {
    const { app, auth } = usePage().props
    const list = rows(packages)

    return (
        <Section title="Loja de Pacotes e VIPs">
            <FilterForm action={route('plugins.packages')}>
                <div className="flex flex-wrap items-center gap-4 px-4 pt-4">
                    <input name="search" defaultValue={filters?.search || ''} placeholder="Buscar por nome do pacote..." className="min-w-0 flex-1 rounded border border-zinc-800 bg-zinc-900/30 px-4 py-2 text-sm text-zinc-100" />
                    <select name="type" defaultValue={filters?.type || ''} className="rounded border border-zinc-800 bg-zinc-900/30 px-3 py-2 text-sm text-zinc-300">
                        <option value="">Todos os Pacotes</option>
                        <option value="gold">Apenas Moedas</option>
                        <option value="vip">Apenas Planos VIP</option>
                        <option value="combo">Combos Especiais</option>
                    </select>
                    <button type="submit">Filtrar</button>
                </div>
            </FilterForm>
            <div className="grid grid-cols-1 gap-6 p-4 md:grid-cols-2">
                {list.length ? list.map((item) => <Card key={item.id} item={item} coins={coins} base={app.url} logged={Boolean(auth?.user)} />) : <p className="col-span-full py-16 text-center text-sm text-zinc-500">Nenhum pacote promocional disponível no momento.</p>}
            </div>
            <div className="px-4 pb-4"><Pager source={packages} /></div>
        </Section>
    )
}

function Card({ item, coins, base, logged }) {
    const [open, setOpen] = useState(false)
    const form = useForm({})
    const tone = item.type === 'vip' ? 'text-purple-400' : item.type === 'combo' ? 'text-indigo-400' : 'text-amber-400'

    return (
        <article className="flex flex-col justify-between rounded-2xl border border-zinc-900 bg-zinc-900/40 p-5">
            <div className="flex items-center gap-4">
                <img src={media(base, `platform/packages/${item.image}`)} alt={item.title} className="h-24 w-24 object-contain" />
                <div className="min-w-0">
                    <div className="relative flex items-center gap-1.5">
                        <h2 className="truncate text-base font-semibold text-zinc-100">{item.title}</h2>
                        <button type="button" onMouseEnter={() => setOpen(true)} onMouseLeave={() => setOpen(false)} className="text-xs text-zinc-500">i</button>
                        {open ? <p className="absolute bottom-full left-0 z-10 mb-2 w-64 rounded border border-zinc-800 bg-zinc-950 p-3 text-xs text-zinc-400">{item.description || 'Nenhuma especificação detalhada fornecida para este pacote.'}</p> : null}
                    </div>
                    <span className={`mt-1 inline-block rounded-full border px-2.5 py-0.5 text-[9px] font-semibold uppercase tracking-widest ${tone}`}>{types[item.type] || item.type}</span>
                </div>
            </div>
            <div className="mt-4 space-y-2 rounded border border-zinc-900/60 bg-zinc-950/40 p-3 text-xs text-zinc-300">
                {item.type === 'gold' || item.type === 'combo' ? <p className="flex justify-between"><span>Moedas</span><span>+ {money(item.quantity_coin)} {coins?.[item.type_coin]?.name || 'Unidades'}</span></p> : null}
                {item.type === 'vip' || item.type === 'combo' ? <p className="flex justify-between"><span>Privilégio</span><span>+ {item.quantity_vip} Dias VIP</span></p> : null}
            </div>
            <div className="mt-4 flex items-center justify-between border-t border-zinc-900/60 pt-3">
                <p className="font-bold text-emerald-400">{item.price} <span className="text-[10px] text-zinc-500">{coins?.[item.coin_discount]?.name || 'R$'}</span></p>
                {logged ? <button type="button" disabled={form.processing} onClick={() => form.post(route('plugins.packages.buy', { package: item.id }))} className="rounded bg-zinc-100 px-4 py-2.5 text-[10px] font-bold uppercase tracking-widest text-zinc-950">Adquirir</button> : <span className="rounded bg-zinc-800 px-4 py-2.5 text-[10px] font-bold uppercase text-zinc-600">Bloqueado</span>}
            </div>
        </article>
    )
}
