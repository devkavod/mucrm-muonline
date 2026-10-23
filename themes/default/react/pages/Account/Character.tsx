import { Link, usePage } from '@inertiajs/react'
import { route } from '@mucrm/route'
import Account from '../../layouts/Account'
import { Page } from '../../components/Page'
import { portrait } from '../../lib/list'

export default function Character({ character, classes, maps, columns, actions }) {
    const { app } = usePage().props
    const name = character?.Name
    const leadership = Number(character?.Class) === 64 || Number(character?.class) === 64 || Number(character?.Class) === 65 || Number(character?.class) === 65
    const links = [
        [actions?.avatar, 'user.character.profile.avatar', 'Avatar'],
        [actions?.nickname, 'user.character.profile.nickname', 'Nickname'],
        [actions?.classe, 'user.character.profile.classe', 'Classe'],
        [actions?.move, 'user.character.profile.move', 'Mover'],
    ]
    const button = 'flex items-center justify-center rounded border border-zinc-700 bg-zinc-800 px-2.5 py-2 text-center text-sm text-zinc-100 hover:bg-zinc-700'

    return (
        <Page title="Gerenciar Personagem" back={route('user.panel')}>
            <div className="grid grid-cols-1 gap-6 lg:grid-cols-12">
                <div className="space-y-4 lg:col-span-4">
                    <div className="flex flex-col items-center rounded border border-zinc-800 bg-zinc-900 p-6">
                        <img src={portrait(app.url, character?.Avatar)} alt="" className="h-40 w-40 object-contain" />
                        <h2 className="mt-4 text-xl font-bold tracking-tight text-zinc-100">{name}</h2>
                        <span className="mt-2 inline-block rounded-full border border-zinc-800 bg-zinc-950 px-3 py-1 text-xs text-zinc-300">{classes?.[character?.Class]?.name}</span>
                    </div>
                    <div className="rounded border border-zinc-800 bg-zinc-900/50 p-4">
                        <p className="text-[10px] font-bold uppercase text-zinc-600">Localização Atual</p>
                        <p className="mt-1 text-sm font-medium text-zinc-300">{maps?.[character?.MapNumber]?.name} <span className="text-xs text-zinc-500">[{character?.MapPosX}x{character?.MapPosY}]</span></p>
                    </div>
                </div>
                <div className="space-y-6 lg:col-span-8">
                    <h2 className="text-xs font-semibold uppercase tracking-wider text-zinc-400">Atributos Base</h2>
                    <div className="grid grid-cols-2 gap-2 sm:grid-cols-4">
                        <Stat label="Força" value={character?.Strength} />
                        <Stat label="Agilidade" value={character?.Dexterity} />
                        <Stat label="Vitalidade" value={character?.Vitality} />
                        <Stat label="Energia" value={character?.Energy} />
                        {leadership ? <Stat label="Comando" value={character?.Leadership} /> : null}
                    </div>
                    <h2 className="text-xs font-semibold uppercase tracking-wider text-zinc-400">Estatísticas Gerais</h2>
                    <div className="divide-y divide-zinc-800 overflow-hidden rounded border border-zinc-900 bg-zinc-900/30">
                        <Line label="Resets Totais" value={columns?.resets ? character?.[columns.resets] : null} />
                        <Line label="Master Resets" value={columns?.mresets ? character?.[columns.mresets] : null} tone="text-amber-500" />
                        <Line label="Pontos de Assassinato (PK)" value={columns?.pk ? `${character?.[columns.pk]} kills` : null} tone="text-rose-500" />
                        <Line label="Status de Herói" value={columns?.hero ? character?.[columns.hero] : null} tone="text-sky-500" />
                    </div>
                </div>
            </div>
            <div className="grid grid-cols-2 gap-4 md:grid-cols-4">
                {links.filter(([enabled]) => enabled).map(([, nameRoute, label]) => (
                    <Link key={label} href={route(nameRoute, { name })} className={button}>{label}</Link>
                ))}
            </div>
        </Page>
    )
}

function Stat({ label, value }) {
    return <div className="rounded border border-zinc-800 bg-zinc-900 p-3 text-center"><p className="text-[10px] font-black uppercase text-zinc-500">{label}</p><p className="text-lg font-bold text-zinc-100">{value ?? 0}</p></div>
}

function Line({ label, value, tone = 'text-zinc-100' }) {
    return <div className="flex items-center justify-between p-3"><span className="text-sm font-medium">{label}</span><span className={`rounded bg-zinc-800 px-3 py-1 text-xs font-bold ${tone}`}>{value ?? 0}</span></div>
}

Character.layout = (page) => <Account>{page}</Account>
