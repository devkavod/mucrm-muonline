import { Section } from '../components/Section'
import { money } from '../lib/list'

const yes = 'text-center text-xs font-semibold text-emerald-400'
const no = 'text-center text-xs font-semibold text-red-500'

export default function Info({ server }) {
    const rows = [
        ['Nome', server?.name],
        ['Versão', server?.version],
        ['Experiência', server?.experience],
        ['Bug Bless', server?.bug_bless],
        ['Pontos Máximos', money(server?.max_points)],
    ]

    return (
        <Section title="Informações Gerais">
            <div className="space-y-3 p-3">
                <div className="grid grid-cols-1 gap-3 lg:grid-cols-2">
                    <div className="space-y-1.5">
                        <h2 className="text-xs font-semibold uppercase tracking-wider text-zinc-400">Servidor</h2>
                        <div className="space-y-1.5 rounded border border-zinc-900 bg-zinc-900/90 p-2">
                            {rows.map(([label, value]) => (
                                <div key={label} className="flex items-center justify-between rounded border border-zinc-800 bg-zinc-950 px-2 py-1.5 text-xs">
                                    <span className="text-zinc-400">{label}:</span>
                                    <span className={label === 'Experiência' ? 'font-semibold text-blue-400' : 'font-medium text-white'}>{value}</span>
                                </div>
                            ))}
                        </div>
                    </div>
                    <div className="space-y-1.5">
                        <h2 className="text-xs font-semibold uppercase tracking-wider text-zinc-400">Eventos Principais</h2>
                        <div className="space-y-1.5 rounded border border-zinc-900 bg-zinc-900/90 p-2">
                            <Event name="Blood Castle" detail="Invasão diária a cada 2 horas" status="Online" tone="text-emerald-400" />
                            <Event name="Castle Siege" detail="Disputa pelo trono de Loren" status="Sábado 16h" tone="text-blue-400" />
                            <Event name="Chaos Castle" detail="Batalha de sobrevivência solo" status="Online" tone="text-emerald-400" />
                        </div>
                    </div>
                </div>
                <div className="space-y-1.5 pt-1">
                    <h2 className="text-xs font-semibold uppercase tracking-wider text-zinc-400">Tabela Comparativa VIP</h2>
                    <div className="overflow-hidden rounded border border-zinc-900 bg-zinc-900/90">
                        <table className="w-full text-left text-xs">
                            <thead className="border-b border-zinc-900 bg-zinc-950">
                                <tr>
                                    <th className="px-3 py-2 uppercase tracking-wider text-zinc-400">Recurso</th>
                                    <th className="w-24 px-3 py-2 text-center uppercase tracking-wider text-zinc-400">Free</th>
                                    <th className="w-24 border-x border-zinc-900 px-3 py-2 text-center uppercase tracking-wider text-zinc-300">Silver</th>
                                    <th className="w-24 px-3 py-2 text-center uppercase tracking-wider text-blue-400">Gold</th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-zinc-900">
                                <Vip resource="Alterar Nickname" free="Não" silver="Sim" gold="Sim" />
                                <Vip resource="Resets Acumulativos" free="Sim" silver="Sim" gold="Sim" />
                                <Vip resource="Master Reset" free="Não" silver="Não" gold="Sim" />
                            </tbody>
                        </table>
                    </div>
                </div>
                <div className="space-y-1.5 pt-1">
                    <h2 className="text-xs font-semibold uppercase tracking-wider text-zinc-400">Comandos Principais</h2>
                    <div className="overflow-hidden rounded border border-zinc-900 bg-zinc-900/90">
                        <table className="w-full text-left text-xs">
                            <thead className="border-b border-zinc-900 bg-zinc-950">
                                <tr>
                                    <th className="px-3 py-2 uppercase tracking-wider text-zinc-400">Comando</th>
                                    <th className="px-3 py-2 uppercase tracking-wider text-zinc-400">Descrição</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td className="px-3 py-2 font-medium text-zinc-300">/online</td>
                                    <td className="px-3 py-2 font-semibold text-zinc-500">Verifica se o servidor está online</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </Section>
    )
}

function Event({ name, detail, status, tone }) {
    return (
        <div className="flex items-center justify-between rounded border border-zinc-800 bg-zinc-950 px-2 py-1.5 text-xs">
            <div className="mr-2 min-w-0">
                <span className="block font-medium text-white">{name}</span>
                <span className="text-zinc-500">{detail}</span>
            </div>
            <span className={`shrink-0 font-semibold uppercase tracking-wider ${tone}`}>{status}</span>
        </div>
    )
}

function Vip({ resource, free, silver, gold }) {
    const cell = (value) => (value === 'Sim' ? yes : no)

    return (
        <tr>
            <td className="px-3 py-2 font-medium text-zinc-300">{resource}</td>
            <td className={`px-3 py-2 ${cell(free)}`}>{free}</td>
            <td className={`border-x border-zinc-900 px-3 py-2 ${cell(silver)}`}>{silver}</td>
            <td className={`px-3 py-2 ${cell(gold)}`}>{gold}</td>
        </tr>
    )
}
