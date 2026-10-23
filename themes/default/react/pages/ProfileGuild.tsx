import { Link } from '@inertiajs/react'
import { route } from '@mucrm/route'
import { Mark, Section } from '../components/Section'
import { money } from '../lib/list'

export default function ProfileGuild({ profile, classes }) {
    const members = Array.isArray(profile?.members) ? profile.members : []

    return (
        <Section title={profile?.G_Name || 'Guild'}>
            <div className="border-b border-zinc-900 bg-zinc-900/50 p-6">
                <div className="flex flex-col items-center gap-8 md:flex-row">
                    <Mark svg={profile?.mark} className="h-32 w-32" />
                    <div className="grid w-full flex-1 grid-cols-1 gap-4 sm:grid-cols-2">
                        <Fact label="Guild Master">
                            <Link href={route('profile.show', { type: 'char', name: profile?.G_Master })} className="font-semibold text-zinc-200 hover:text-white">{profile?.G_Master}</Link>
                        </Fact>
                        <Fact label="Score da Guild"><span className="font-semibold text-zinc-200">{profile?.G_Score}</span></Fact>
                        <Fact label="Membros"><span className="font-semibold text-zinc-200">{profile?.TotalMembers}</span></Fact>
                        <Fact label="Total de Resets"><span className="font-semibold text-zinc-200">{profile?.TotalResets}</span></Fact>
                    </div>
                </div>
            </div>
            <div className="p-6">
                <div className="mb-4 flex items-center justify-between">
                    <h3 className="flex items-center gap-2 text-[11px] font-semibold uppercase tracking-widest text-zinc-500">
                        <span className="h-px w-8 bg-zinc-800" />
                        Membros da Aliança
                    </h3>
                    <span className="text-[10px] font-semibold uppercase text-zinc-600">Total Resets: {profile?.TotalResets}</span>
                </div>
                <table className="w-full border-collapse text-left">
                    <thead>
                        <tr className="border-b border-zinc-900 text-[10px] font-semibold uppercase text-zinc-500">
                            <th className="px-4 py-3">Personagem</th>
                            <th className="px-4 py-3 text-center">Cargo</th>
                            <th className="px-4 py-3 text-center">Level</th>
                            <th className="px-4 py-3 text-right">Resets</th>
                        </tr>
                    </thead>
                    <tbody className="divide-y divide-zinc-900/50">
                        {members.map((member) => (
                            <tr key={member.Name}>
                                <td className="px-4 py-3">
                                    <Link href={route('profile.show', { type: 'char', name: member.Name })} className="font-semibold text-zinc-300 hover:text-white">{member.Name}</Link>
                                    <span className="block text-[9px] leading-none text-zinc-600">{classes?.[member.Class]?.short_name}</span>
                                </td>
                                <td className="px-4 py-3 text-center">{role(member.G_Status)}</td>
                                <td className="px-4 py-3 text-center text-sm font-semibold text-zinc-400">{member.cLevel}</td>
                                <td className="px-4 py-3 text-right font-semibold text-zinc-100">{money(member.Resets)}</td>
                            </tr>
                        ))}
                    </tbody>
                </table>
            </div>
        </Section>
    )
}

function Fact({ label, children }) {
    return (
        <div className="rounded border border-zinc-800/50 bg-zinc-900/30 p-3">
            <span className="block text-[10px] font-semibold uppercase tracking-wider text-zinc-500">{label}</span>
            {children}
        </div>
    )
}

function role(status) {
    const value = Number(status || 0)

    if (value >= 128) {
        return <span className="inline-block rounded-full border border-red-900/30 bg-red-950/30 px-2 py-0.5 text-[9px] font-semibold uppercase text-red-500">Guild Master</span>
    }

    if (value >= 64) {
        return <span className="inline-block rounded-full border border-zinc-700 bg-zinc-800 px-2 py-0.5 text-[9px] font-semibold uppercase text-zinc-400">Assistente</span>
    }

    return <span className="text-[9px] font-semibold uppercase text-zinc-600">Membro</span>
}
