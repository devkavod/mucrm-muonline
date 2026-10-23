import { useMemo, useState } from 'react'
import { useForm, usePage } from '@inertiajs/react'
import { route } from '@mucrm/route'
import { Page } from '@theme/components/Page'
import { ItemTip, bindTip } from '@theme/components/ItemTip'
import { slotStyle, vaultCells } from '@theme/components/Vault'
import { itemImage, money } from '@theme/lib/list'

export default function Recycle({ blocked, vaultItems, vaultLines }) {
    const { app } = usePage().props
    const [selected, setSelected] = useState([])
    const [tip, setTip] = useState(null)
    const form = useForm({ hexes: [] })
    const lines = Number(vaultLines || 15)
    const cells = vaultCells(vaultItems, lines, { empties: false })
    const summary = useMemo(() => {
        const totals = {}
        selected.forEach((hex) => {
            const item = find(vaultItems, hex)
            if (!item) return
            const name = item.recycle_coin_name || 'Moedas'
            totals[name] = (totals[name] || 0) + Number(item.recycle_reward || 0)
        })
        return Object.entries(totals).map(([name, value]) => `${money(value)} ${name}`).join(' + ')
    }, [selected, vaultItems])

    function toggle(item) {
        if (!item?.recycle_valid || !item.hex) return
        setSelected((current) => current.includes(item.hex) ? current.filter((hex) => hex !== item.hex) : [...current, item.hex])
    }

    function submit(event) {
        event.preventDefault()
        if (!selected.length) return
        form.transform(() => ({ hexes: selected }))
        form.post(route('plugins.recycle.process'))
    }

    return (
        <Page title="Reciclar Itens" back={route('user.panel')}>
            {blocked ? (
                <p className="mx-auto max-w-md rounded border border-yellow-800 bg-yellow-500/10 p-4 text-center text-sm font-semibold text-yellow-100">Você precisa deslogar sua conta no jogo para reciclar itens!</p>
            ) : (
                <div className="mx-auto max-w-md space-y-4">
                    <div className="flex items-center justify-between gap-4 rounded border border-zinc-800 bg-zinc-900/60 p-4">
                        <div>
                            <p className="text-[10px] font-black uppercase tracking-widest text-zinc-500">Selecionados</p>
                            <p className="text-lg font-bold text-zinc-100">{selected.length}</p>
                        </div>
                        <div className="text-right">
                            <p className="text-[10px] font-black uppercase tracking-widest text-zinc-500">Total a receber</p>
                            <p className="text-sm font-bold text-emerald-400">{summary || '—'}</p>
                        </div>
                    </div>
                    <form onSubmit={submit}>
                        <div className="grid grid-cols-8 gap-1 rounded border border-zinc-800 bg-zinc-900/50 p-2 shadow-2xl">
                            {cells.map(({ key, item }) => {
                                const active = selected.includes(item.hex)
                                const can = Boolean(item.recycle_valid)
                                const note = can
                                    ? `Reciclar: +${money(item.recycle_reward)} ${item.recycle_coin_name || ''}`
                                    : (item.recycle_reason || 'Item não elegível para reciclagem.')

                                return (
                                    <button
                                        key={key}
                                        type="button"
                                        onClick={() => toggle(item)}
                                        style={slotStyle(item)}
                                        className={`relative flex items-center justify-center rounded border bg-zinc-950/80 p-1 transition-all ${can ? 'cursor-pointer border-emerald-700/60 hover:border-emerald-500' : 'cursor-not-allowed border-zinc-800 opacity-60'} ${item.is_ancient ? 'bg-yellow-950/10' : item.is_excellent ? 'bg-blue-950/20' : ''} ${active ? 'ring-2 ring-emerald-400 ring-inset' : ''}`}
                                        {...bindTip(setTip, item, item.display_name || item.name, note)}
                                    >
                                        <img src={itemImage(app.url, item.image)} alt={item.name || ''} className={`max-h-full max-w-full object-contain drop-shadow-[0_2px_8px_rgba(0,0,0,0.8)] ${can ? '' : 'grayscale'}`} />
                                        {active ? <span className="absolute top-0.5 right-0.5 rounded-full bg-emerald-500 px-1 text-[9px] font-black text-zinc-950">✓</span> : null}
                                        {item.is_stackable && Number(item.quantity) > 1 ? <span className="absolute -right-1 -bottom-1 z-10 rounded border border-zinc-900 bg-[#d4af37] px-1 py-0.5 text-[9px] leading-none font-black text-zinc-950">x{item.quantity}</span> : null}
                                        {can ? null : <span className="absolute inset-x-0 bottom-1 text-center text-[8px] font-bold uppercase text-red-400/90">Bloqueado</span>}
                                    </button>
                                )
                            })}
                        </div>
                        <button type="submit" disabled={form.processing || !selected.length} className="mt-4 w-full rounded bg-emerald-600 py-3 text-xs font-bold uppercase tracking-widest text-white hover:bg-emerald-500 disabled:cursor-not-allowed disabled:opacity-40">Reciclar itens selecionados</button>
                    </form>
                    <p className="text-center text-[10px] leading-relaxed text-zinc-600">Apenas itens que correspondem a uma regra ativa e cumprem level e atributos permitidos podem ser selecionados.</p>
                </div>
            )}
            <ItemTip tip={tip} image={itemImage(app.url, tip?.item?.image)} />
        </Page>
    )
}

function find(vault, hex) {
    const lines = vault && typeof vault === 'object' ? Object.values(vault) : []
    for (const line of lines) {
        const columns = line && typeof line === 'object' ? Object.values(line) : []
        const match = columns.find((item) => item?.hex === hex)
        if (match) return match
    }
    return null
}
