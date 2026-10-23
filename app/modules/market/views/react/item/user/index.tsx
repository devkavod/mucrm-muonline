import { useState } from 'react'
import { Link, useForm, usePage } from '@inertiajs/react'
import { route } from '@mucrm/route'
import { Page } from '@theme/components/Page'
import { ItemTip, bindTip } from '@theme/components/ItemTip'
import { slotFrame, slotStyle, vaultCells } from '@theme/components/Vault'
import { itemImage } from '@theme/lib/list'
import { priceSchema } from '@theme/lib/schemas'
import { rejectInvalid } from '@theme/lib/validate'

export default function SellItems({ vaultItems, vaultLines, coin }) {
    const { app } = usePage().props
    const lines = Number(vaultLines || 15)
    const [selected, setSelected] = useState(null)
    const [tip, setTip] = useState(null)
    const cells = vaultCells(vaultItems, lines)

    return (
        <Page title="Vender Item" back={route('user.panel')}>
            <div className="flex justify-center">
                <Link href={route('plugins.market.item.ads')} className="rounded border border-zinc-800 px-4 py-2 text-xs font-bold uppercase tracking-widest text-zinc-500 hover:bg-zinc-900 hover:text-zinc-100">Meus Anúncios</Link>
            </div>
            <div className="mx-auto grid max-w-md grid-cols-8 gap-1 rounded border border-zinc-800 bg-zinc-900/50 p-4 shadow-2xl">
                {cells.map((cell) => cell.item ? (
                    <VaultItem key={cell.key} item={cell.item} base={app.url} onPick={setSelected} onTip={setTip} />
                ) : (
                    <div key={cell.key} className="relative flex aspect-square items-center justify-center rounded border border-zinc-800/40 bg-zinc-950/30">
                        <span className="font-mono text-[10px] text-zinc-800/80">+</span>
                    </div>
                ))}
            </div>
            {selected ? <Price item={selected} coin={coin?.name || ''} base={app.url} onClose={() => setSelected(null)} /> : null}
            <ItemTip tip={tip} image={itemImage(app.url, tip?.item?.image)} />
        </Page>
    )
}

function VaultItem({ item, base, onPick, onTip }) {
    const canSell = Boolean(item.active_market)
    const name = item.display_name || item.name

    return (
        <div className={`relative rounded border transition-colors ${slotFrame(item)} ${canSell ? 'hover:bg-zinc-900' : ''}`} style={slotStyle(item)}>
            <button
                type="button"
                disabled={!canSell}
                className={`flex h-full w-full items-center justify-center p-1 ${canSell ? 'cursor-pointer' : 'cursor-not-allowed'}`}
                onClick={() => {
                    onTip(null)
                    onPick(item)
                }}
                {...bindTip(onTip, item, name)}
            >
                <img src={itemImage(base, item.image)} alt={name} className={`max-h-full max-w-full object-contain drop-shadow-[0_2px_8px_rgba(0,0,0,0.8)] ${canSell ? '' : 'opacity-50 grayscale'}`} />
                {item.is_stackable && Number(item.quantity) > 1 ? (
                    <span className="absolute -right-1 -bottom-1 z-10 rounded border border-zinc-900 bg-[#d4af37] px-1 py-0.5 text-[9px] leading-none font-black text-zinc-950">x{item.quantity}</span>
                ) : null}
            </button>
        </div>
    )
}

function Price({ item, coin, base, onClose }) {
    const form = useForm({ hex: item.hex, price: '' })

    function submit(event) {
        event.preventDefault()
        if (rejectInvalid(form, priceSchema)) return
        form.post(route('plugins.market.item.store'))
    }

    return (
        <div className="fixed inset-0 z-[100] flex items-center justify-center bg-black/60 p-4 backdrop-blur-sm" onClick={onClose}>
            <form onSubmit={submit} className="w-full max-w-xs space-y-4 rounded border border-zinc-700 bg-zinc-900 p-6 shadow-2xl" onClick={(event) => event.stopPropagation()}>
                <div className="flex items-start justify-between gap-3">
                    <div className="flex items-center gap-3">
                        <div className="relative flex size-12 items-center justify-center rounded border border-zinc-800 bg-zinc-950 p-1">
                            <img src={itemImage(base, item.image)} alt="" className="h-full w-full object-contain" />
                        </div>
                        <div>
                            <h3 className="text-xs leading-tight font-bold text-zinc-100">{item.display_name || item.name}</h3>
                            <p className="mt-0.5 text-[10px] text-zinc-500">Definir preço de venda{coin ? ` em ${coin}` : ''}</p>
                        </div>
                    </div>
                    <button type="button" onClick={onClose} className="text-sm text-zinc-500 hover:text-zinc-300">×</button>
                </div>
                <label className="block">
                    <span className="mb-1 block text-[10px] font-black uppercase text-zinc-500">Preço do Item</span>
                    <input value={form.data.price} onChange={(event) => form.setData('price', event.target.value)} placeholder="0" className="w-full rounded border border-zinc-800 bg-zinc-950 px-3 py-2 text-sm text-zinc-100" />
                </label>
                {form.errors.price ? <span className="block text-[11px] text-rose-400">{form.errors.price}</span> : null}
                <button type="submit" disabled={form.processing} className="w-full rounded bg-zinc-100 py-2.5 text-xs font-bold uppercase tracking-widest text-zinc-950 hover:bg-zinc-200">Colocar à Venda</button>
            </form>
        </div>
    )
}
