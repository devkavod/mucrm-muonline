import { useForm, usePage } from '@inertiajs/react'
import { route } from '@mucrm/route'
import { Page } from '@theme/components/Page'
import { money, portrait, rows } from '@theme/lib/list'

export default function CharacterAds({ characters, classes, columns }) {
    const { app } = usePage().props
    const list = rows(characters)

    return (
        <Page title="Meus Anúncios" back={route('plugins.market.character.index')}>
            <div className="space-y-3">
                {list.length ? list.map((ad) => <Ad key={ad.id} ad={ad} classes={classes} columns={columns} base={app.url} />) : <p className="py-12 text-center text-sm text-zinc-500">Você não tem personagens anunciados.</p>}
            </div>
        </Page>
    )
}

function Ad({ ad, classes, columns, base }) {
    const form = useForm({})
    const character = ad.character || {}
    const classId = character.Class ?? character.class

    return (
        <article className="flex flex-col items-center justify-between gap-4 rounded border border-zinc-800 bg-zinc-950 p-4 sm:flex-row">
            <div className="flex items-center gap-3">
                <img src={portrait(base, character.Avatar)} alt="" className="h-16 w-16 object-contain" />
                <div>
                    <h2 className="font-bold text-zinc-100">{character.Name}</h2>
                    <p className="text-xs text-zinc-400">{classes?.[classId]?.name}</p>
                    <p className="text-sm text-white">{money(ad.price)}{columns?.resets ? ` · ${character[columns.resets] ?? 0} resets` : ''}</p>
                </div>
            </div>
            <button type="button" disabled={form.processing} onClick={() => form.delete(route('plugins.market.character.delete', { id: ad.id }))}>Remover</button>
        </article>
    )
}
