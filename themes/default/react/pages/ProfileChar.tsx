import { Link, usePage } from '@inertiajs/react'
import { route } from '@mucrm/route'
import { Mark, Section } from '../components/Section'
import { money, portrait } from '../lib/list'

export default function ProfileChar({ profile, classes, maps, columns }) {
    const { app } = usePage().props
    const classId = profile?.Class
    const leadership = Number(classId) === 64 || Number(classId) === 65
    const stats = [
        ['Level', profile?.cLevel],
        ['Resets', columns?.resets ? profile?.[columns.resets] : null],
        ['Diário', columns?.resets_daily ? profile?.[columns.resets_daily] : null],
        ['Semanal', columns?.resets_weekly ? profile?.[columns.resets_weekly] : null],
        ['Mensal', columns?.resets_monthly ? profile?.[columns.resets_monthly] : null],
        ['Master Reset', columns?.mresets ? profile?.[columns.mresets] : null],
    ]
    const points = [
        ['Força', profile?.Strength],
        ['Agilidade', profile?.Dexterity],
        ['Vitalidade', profile?.Vitality],
        ['Energia', profile?.Energy],
    ]

    return (
        <Section title={profile?.Name || 'Personagem'}>
            <div className="border-b border-zinc-900 bg-zinc-900/40 p-6">
                <div className="flex flex-col items-center gap-6 md:flex-row">
                    <div className="relative shrink-0">
                        <img src={portrait(app.url, profile?.Avatar)} alt="" className="h-28 w-28 object-contain" />
                        {profile?.G_Name ? (
                            <Link href={route('profile.show', { type: 'guild', name: profile.G_Name })} className="absolute -bottom-2 left-1/2 flex -translate-x-1/2 items-center gap-1.5 whitespace-nowrap rounded border border-zinc-800 bg-zinc-900/90 px-2 py-1 text-[11px] text-zinc-200">
                                <Mark svg={profile.mark} className="h-4 w-4" />
                                <span>{profile.G_Name}</span>
                            </Link>
                        ) : null}
                    </div>
                    <div className="grid w-full flex-1 grid-cols-1 gap-3 sm:grid-cols-2">
                        <Fact label="Classe" value={classes?.[classId]?.name} />
                        <Fact label="Localização" value={`${maps?.[profile?.MapNumber]?.name || ''} [${profile?.MapPosX}x${profile?.MapPosY}]`} />
                    </div>
                </div>
            </div>
            <div className="space-y-6 p-6">
                <Block title="Estatísticas de Reset & Nível">
                    <div className="grid grid-cols-2 gap-3 sm:grid-cols-3">
                        {stats.map(([label, value]) => (
                            <div key={label} className="rounded border border-zinc-900 bg-zinc-900/30 p-3">
                                <p className="text-[10px] font-semibold uppercase text-zinc-500">{label}</p>
                                <p className="mt-1 text-lg font-bold text-zinc-100">{money(value)}</p>
                            </div>
                        ))}
                    </div>
                </Block>
                <Block title="Pontos de Atributos">
                    <div className="grid grid-cols-2 gap-3 sm:grid-cols-4">
                        {points.map(([label, value]) => (
                            <div key={label} className="rounded border border-zinc-900 bg-zinc-900/30 p-3.5">
                                <span className="text-[10px] font-semibold uppercase tracking-wide text-zinc-500">{label}</span>
                                <p className="mt-1 text-xl font-bold text-zinc-100">{money(value)}</p>
                            </div>
                        ))}
                        {leadership ? (
                            <div className="col-span-2 flex items-center justify-between rounded border border-zinc-800/80 bg-zinc-900/40 p-3.5 sm:col-span-4">
                                <div>
                                    <span className="block text-[10px] font-semibold uppercase tracking-widest text-zinc-400">Autoridade Real</span>
                                    <span className="text-xs text-zinc-500">Comando (Dark Lord)</span>
                                </div>
                                <p className="text-2xl font-bold text-zinc-100">{money(profile?.Leadership)}</p>
                            </div>
                        ) : null}
                    </div>
                </Block>
            </div>
        </Section>
    )
}

function Fact({ label, value }) {
    return (
        <div className="flex flex-col justify-center rounded border border-zinc-800/60 bg-zinc-900/50 p-3">
            <span className="text-[10px] font-semibold uppercase tracking-wider text-zinc-500">{label}</span>
            <span className="mt-0.5 text-sm font-semibold text-zinc-100">{value}</span>
        </div>
    )
}

function Block({ title, children }) {
    return (
        <div>
            <h3 className="mb-3 flex items-center gap-2 text-[10px] font-bold uppercase tracking-widest text-zinc-500">
                <span className="h-px w-4 bg-zinc-800" />
                {title}
            </h3>
            {children}
        </div>
    )
}
