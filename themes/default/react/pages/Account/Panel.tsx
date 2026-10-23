import { Link, usePage } from '@inertiajs/react'
import { route } from '@mucrm/route'
import Account from '../../layouts/Account'
import { Page } from '../../components/Page'
import { portrait } from '../../lib/list'

export default function Panel({ coins, characters, classes, alter_email, alter_password, alter_pid }) {
    const { app } = usePage().props
    const list = Array.isArray(characters) ? characters : []
    const wallet = Array.isArray(coins) ? coins : []
    const action = 'rounded border border-zinc-700 bg-zinc-800 px-2.5 py-2 text-center text-sm text-zinc-100 hover:bg-zinc-700'

    return (
        <Page title="Minha Conta">
            <div className="grid grid-cols-2 gap-4 py-4 md:grid-cols-4">
                {alter_email ? <Link href={route('user.email')} className={action}>Email</Link> : null}
                {alter_password ? <Link href={route('user.password')} className={action}>Senha</Link> : null}
                {alter_pid ? <Link href={route('user.pid')} className={action}>Personal ID</Link> : null}
                <Link href={route('user.tickets.index')} className={action}>Suporte</Link>
            </div>
            <div className="grid grid-cols-2 gap-4 md:grid-cols-4">
                {wallet.length ? wallet.map((coin) => (
                    <article key={coin.coin || coin.name} className="flex flex-col items-center justify-center rounded border border-zinc-800 bg-zinc-900/50 p-4">
                        <span className="text-xs uppercase tracking-widest text-zinc-500">{coin.name}</span>
                        <span className="text-xl font-bold text-zinc-100">{coin.value}</span>
                    </article>
                )) : <p className="text-sm italic">Nenhuma moeda configurada.</p>}
            </div>
            <h2 className="pt-6 text-xs font-semibold uppercase tracking-wider text-zinc-400">Meus Personagens</h2>
            <div className="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                {list.length ? list.map((character) => (
                    <article key={character.Name} className="rounded border border-zinc-800 bg-zinc-900">
                        <div className="flex flex-col items-center p-6 text-center">
                            <img src={portrait(app.url, character.Avatar)} alt="" className="mb-4 h-20 w-20 rounded border border-zinc-800 object-cover" />
                            <h3 className="truncate text-lg font-bold text-zinc-100">{character.Name}</h3>
                            <p className="mt-1 text-xs text-zinc-300">{classes?.[character.Class]?.name}</p>
                            <Link href={route('user.character.profile', { name: character.Name })} className="mt-5 rounded border border-zinc-700 bg-zinc-800 px-3 py-2 text-xs font-semibold uppercase tracking-wider text-zinc-300 hover:bg-zinc-700 hover:text-zinc-100">Gerenciar</Link>
                        </div>
                    </article>
                )) : <p className="col-span-full rounded border border-dashed border-zinc-800 py-10 text-center text-zinc-500">Você ainda não possui personagens nesta conta.</p>}
            </div>
        </Page>
    )
}

Panel.layout = (page) => <Account>{page}</Account>
