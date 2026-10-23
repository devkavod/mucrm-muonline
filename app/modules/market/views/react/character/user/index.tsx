import { Link, useForm, usePage } from '@inertiajs/react'
import { route } from '@mucrm/route'
import { Field, Page } from '@theme/components/Page'
import { portrait, rows } from '@theme/lib/list'
import { characterSellSchema } from '@theme/lib/schemas'
import { rejectInvalid } from '@theme/lib/validate'

export default function SellCharacters({ characters, classes, columns }) {
    const { app } = usePage().props
    const list = rows(characters)

    return (
        <Page title="Vender Personagem" back={route('user.panel')}>
            <div className="flex justify-center">
                <Link href={route('plugins.market.character.ads')} className="rounded border border-zinc-800 px-4 py-2 text-xs font-bold uppercase tracking-widest text-zinc-400">Meus Anúncios</Link>
            </div>
            <div className="space-y-4">
                {list.length ? list.map((character) => <Card key={character.Name} character={character} classes={classes} columns={columns} base={app.url} />) : <p className="py-12 text-center text-sm text-zinc-500">Nenhum personagem disponível para venda.</p>}
            </div>
        </Page>
    )
}

function Card({ character, classes, columns, base }) {
    const form = useForm({ character: character.Name, price: '' })
    const classId = character.Class ?? character.class

    function submit(event) {
        event.preventDefault()
        if (rejectInvalid(form, characterSellSchema)) return
        form.post(route('plugins.market.character.store'))
    }

    return (
        <article className="grid grid-cols-1 gap-4 rounded border border-zinc-900 p-4 lg:grid-cols-12">
            <div className="text-center lg:col-span-4">
                <img src={portrait(base, character.Avatar)} alt="" className="mx-auto h-32 w-32 object-contain" />
                <h2 className="mt-2 text-lg font-bold text-zinc-100">{character.Name}</h2>
                <p className="text-xs text-zinc-400">{classes?.[classId]?.name}</p>
            </div>
            <form onSubmit={submit} className="space-y-3 lg:col-span-8">
                <div className="grid grid-cols-2 gap-2 text-center text-xs sm:grid-cols-4">
                    <Stat label="Força" value={character.Strength} />
                    <Stat label="Agilidade" value={character.Dexterity} />
                    <Stat label="Vitalidade" value={character.Vitality} />
                    <Stat label="Energia" value={character.Energy} />
                    {columns?.resets ? <Stat label="Resets" value={character[columns.resets]} /> : null}
                </div>
                <Field label="Preço" name="price" error={form.errors.price}>
                    <input type="number" min="1" value={form.data.price} onChange={(event) => form.setData('price', event.target.value)} />
                </Field>
                <button type="submit" disabled={form.processing}>Anunciar</button>
            </form>
        </article>
    )
}

function Stat({ label, value }) {
    return <div className="rounded border border-zinc-800 bg-zinc-900 p-2"><p className="text-[10px] uppercase text-zinc-500">{label}</p><p className="font-bold text-zinc-100">{value ?? 0}</p></div>
}
