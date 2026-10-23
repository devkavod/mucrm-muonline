import { useState } from 'react'
import { Link, useForm, usePage } from '@inertiajs/react'
import { route } from '@mucrm/route'
import { FilterForm, Pager, Section } from '@theme/components/Section'
import { money, portrait, rows } from '@theme/lib/list'

export default function Characters({ characters, coin, classes, columns, filters }) {
    const { app, auth } = usePage().props
    const list = rows(characters)

    return (
        <Section title="Mercado de Personagens">
            <FilterForm action={route('plugins.market.character')}>
                <div className="flex flex-col gap-2 p-4 sm:flex-row">
                    <input name="search" defaultValue={filters?.search || ''} placeholder="Buscar personagem..." className="flex-1 rounded border border-zinc-800 bg-zinc-900/30 px-3 py-2 text-sm" />
                    <select name="order" defaultValue={filters?.order || ''} className="rounded border border-zinc-800 bg-zinc-900/30 px-3 py-2 text-sm">
                        <option value="">Ordenar</option>
                        <option value="price_asc">Preço: Crescente</option>
                        <option value="price_desc">Preço: Decrescente</option>
                    </select>
                    <button type="submit">Buscar</button>
                </div>
            </FilterForm>
            <div className="grid grid-cols-1 gap-6 p-4">
                {list.length ? list.map((ad) => <Card key={ad.id} ad={ad} coin={coin} classes={classes} columns={columns} base={app.url} logged={Boolean(auth?.user)} />) : <p className="rounded border border-zinc-800 bg-zinc-900 py-12 text-center text-sm text-zinc-500">Nenhum personagem encontrado no mercado no momento.</p>}
            </div>
            <div className="px-4 pb-4"><Pager source={characters} /></div>
        </Section>
    )
}

function Card({ ad, coin, classes, columns, base, logged }) {
    const form = useForm({})
    const [open, setOpen] = useState(false)
    const character = ad.character || {}
    const classId = character.Class ?? character.class
    const lord = Number(classId) === 64 || Number(classId) === 65

    return (
        <article className="grid grid-cols-1 gap-6 border-b border-zinc-900 pb-6 lg:grid-cols-12">
            <div className="lg:col-span-4">
                <div className="flex flex-col items-center rounded border border-zinc-800 bg-zinc-900 p-6">
                    <img src={portrait(base, character.Avatar)} alt="" className="h-40 w-40 object-contain drop-shadow-[0_10px_20px_rgba(0,0,0,0.8)]" />
                    <h2 className="mt-4 text-xl font-bold tracking-tight text-zinc-100">
                        <Link href={route('profile.show', { type: 'char', name: character.Name })} className="hover:text-white">{character.Name}</Link>
                    </h2>
                    <span className="mt-2 inline-block rounded-full border border-zinc-800 bg-zinc-950 px-3 py-1 text-xs font-black uppercase tracking-widest text-zinc-500">{classes?.[classId]?.name}</span>
                    <button type="button" onClick={() => setOpen((value) => !value)} className="mt-4 w-full rounded border border-zinc-800 bg-zinc-950/50 py-2 text-[10px] font-black uppercase tracking-wider text-zinc-500 hover:text-zinc-300">{open ? 'Ocultar Estatísticas' : 'Ampliar Estatísticas'}</button>
                </div>
            </div>
            <div className="space-y-6 lg:col-span-8">
                <div>
                    <h3 className="mb-3 text-xs font-semibold uppercase tracking-wider text-zinc-400">Atributos Base</h3>
                    <div className="grid grid-cols-2 gap-4 sm:grid-cols-4">
                        <Stat label="Força" value={character.Strength} />
                        <Stat label="Agilidade" value={character.Dexterity} />
                        <Stat label="Vitalidade" value={character.Vitality} />
                        <Stat label="Energia" value={character.Energy} />
                        {lord ? <Stat label="Comando" value={character.Leadership} /> : null}
                    </div>
                </div>
                {open ? (
                    <div className="divide-y divide-zinc-800 overflow-hidden rounded border border-zinc-900 bg-zinc-900/30">
                        <Line label="Resets Totais" value={columns?.resets ? character[columns.resets] : 0} />
                        <Line label="Master Resets" value={columns?.mresets ? character[columns.mresets] : 0} tone="text-amber-500" />
                        <Line label="Pontos PK" value={columns?.pk ? `${character[columns.pk]} kills` : 0} tone="text-rose-500" />
                        <Line label="Status de Herói" value={columns?.hero ? character[columns.hero] : 0} tone="text-sky-500" />
                    </div>
                ) : null}
                <div className="rounded border border-zinc-800 bg-zinc-900 p-5">
                    <p className="mb-2 text-xs font-black uppercase text-zinc-500">Preço do Personagem</p>
                    <div className="flex flex-col items-end gap-4 sm:flex-row">
                        <p className="w-full rounded border border-zinc-800 bg-zinc-950 px-4 py-2.5 text-sm text-zinc-100">{money(ad.price)} {coin?.name || coin}</p>
                        {logged ? (
                            <button type="button" disabled={form.processing} onClick={() => form.post(route('plugins.market.character.buy', { id: ad.id }))} className="w-full rounded bg-zinc-100 px-6 py-3 text-xs font-bold uppercase tracking-widest text-zinc-950 hover:bg-zinc-200 sm:w-auto">Comprar</button>
                        ) : <p className="w-full rounded bg-zinc-800 px-4 py-2.5 text-center text-xs font-bold uppercase tracking-widest text-zinc-600 sm:w-32">Você precisa estar logado</p>}
                    </div>
                </div>
            </div>
        </article>
    )
}

function Stat({ label, value }) {
    return <div className="rounded border border-zinc-800 bg-zinc-900 p-3 text-center"><p className="text-[10px] font-black uppercase text-zinc-500">{label}</p><p className="text-lg font-bold text-zinc-100">{value ?? 0}</p></div>
}

function Line({ label, value, tone = 'text-zinc-100' }) {
    return <div className="flex items-center justify-between p-3"><span className="text-sm font-medium">{label}</span><span className={`rounded bg-zinc-800 px-3 py-1 text-xs font-bold ${tone}`}>{value ?? 0}</span></div>
}
