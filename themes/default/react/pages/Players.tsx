import { Link } from '@inertiajs/react'
import { route } from '@mucrm/route'
import { Mark, Section } from '../components/Section'

export default function Players({ players_online, classes, maps, vip }) {
    const players = Array.isArray(players_online) ? players_online : []

    return (
        <Section title="Jogadores Online">
            <div className="overflow-x-auto p-2">
                <table className="w-full text-left text-xs">
                    <thead>
                        <tr>
                            <th className="p-2">Personagem</th>
                            <th className="p-2">Classe</th>
                            <th className="p-2">Level</th>
                            <th className="p-2">Mapa/Localização</th>
                            <th className="p-2">Guild</th>
                            <th className="p-2">Tipo de Conta</th>
                        </tr>
                    </thead>
                    <tbody>
                        {players.length ? players.map((player) => (
                            <tr key={`${player.name}-${player.servername}`} className="border-b-2 border-zinc-800 bg-zinc-900">
                                <td className="p-2">
                                    <Link href={route('profile.show', { type: 'char', name: player.name })} className="flex items-center gap-2 text-blue-400 hover:text-blue-600">
                                        {player.name} <span className="text-zinc-600">- {player.servername}</span>
                                    </Link>
                                </td>
                                <td className="p-2">{classes?.[player.class]?.name}</td>
                                <td className="p-2">{player.level}</td>
                                <td className="p-2">{maps?.[player.mapnumber]?.name} | {player.mapx} x {player.mapy}</td>
                                <td className="p-2">
                                    {player.guild && player.mark ? (
                                        <Link href={route('profile.show', { type: 'guild', name: player.guild })} className="flex items-center gap-2 text-blue-400 hover:text-blue-600">
                                            <Mark svg={player.mark} className="h-4 w-4" />
                                            {player.guild}
                                        </Link>
                                    ) : '—'}
                                </td>
                                <td className={`p-2 ${Number(player.vip) === 0 ? 'text-red-500' : 'text-green-500'}`}>{vip?.[player.vip]}</td>
                            </tr>
                        )) : (
                            <tr><td colSpan={6} className="p-4 text-center">Nenhum jogador online</td></tr>
                        )}
                    </tbody>
                </table>
            </div>
        </Section>
    )
}
