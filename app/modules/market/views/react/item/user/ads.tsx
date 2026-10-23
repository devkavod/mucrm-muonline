import { useState } from 'react'
import { useForm, usePage } from '@inertiajs/react'
import { route } from '@mucrm/route'
import { Page } from '@theme/components/Page'
import { ItemTip, bindTip, fenrirTone, itemFlags } from '@theme/components/ItemTip'
import { itemImage, itemName, money, rows } from '@theme/lib/list'

export default function ItemAds({ items, coin }) {
    const { app } = usePage().props
    const list = rows(items)
    const [tip, setTip] = useState(null)

    return (
        <Page title="Meus Anúncios" back={route('plugins.market.item.index')}>
            <div className="grid grid-cols-1 gap-3 sm:grid-cols-2">
                {list.length ? list.map((item) => <Ad key={item.id} item={item} coin={coin} base={app.url} onTip={setTip} />) : <p className="col-span-full py-12 text-center text-sm text-zinc-500">Você não tem itens anunciados.</p>}
            </div>
            <ItemTip tip={tip} image={itemImage(app.url, tip?.item?.proto?.image)} />
        </Page>
    )
}

function Ad({ item, coin, base, onTip }) {
    const form = useForm({})
    const flags = itemFlags(item)
    const name = item.display_name || itemName(item)
    const tone = flags.fenrir ? fenrirTone(flags.fenrirType) : flags.ancient ? 'text-yellow-500' : flags.excellent ? 'text-blue-400' : 'text-zinc-100'
    const glow = flags.fenrir ? 'bg-orange-500/10' : flags.ancient ? 'bg-yellow-500/10' : flags.excellent ? 'bg-blue-500/10' : 'bg-zinc-100/5'

    return (
        <article className={`flex flex-col rounded border bg-zinc-900 p-6 ${flags.fenrir ? 'border-orange-900/50' : 'border-zinc-800'}`}>
            <div className="mb-4 flex flex-col items-center">
                <div className="relative mb-3 cursor-help" {...bindTip(onTip, item, name)}>
                    <div className={`absolute inset-0 rounded-full blur-xl ${glow}`} />
                    <img src={itemImage(base, item.proto?.image)} alt={name} className="relative h-16 w-16 object-contain drop-shadow-lg" />
                    {flags.stackable && flags.quantity > 1 ? <span className="absolute -top-1 -right-1 z-10 rounded border border-zinc-900 bg-[#d4af37] px-1 py-0.5 text-[9px] font-black text-zinc-950">x{flags.quantity}</span> : null}
                </div>
                <h2 className={`text-center font-semibold tracking-tight ${tone}`}>{name}</h2>
            </div>
            <p className="text-center text-sm text-zinc-300">{money(item.price)} <span className="text-xs uppercase text-zinc-500">{coin}</span></p>
            <button type="button" disabled={form.processing} onClick={() => form.delete(route('plugins.market.item.delete', { id: item.id }))} className="mt-4 w-full rounded border border-zinc-700 bg-zinc-800 py-2 text-xs font-bold uppercase tracking-widest text-zinc-100 hover:bg-zinc-700">Remover</button>
        </article>
    )
}
