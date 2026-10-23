import { useState } from 'react'
import { Link } from '@inertiajs/react'
import { route } from '@mucrm/route'
import Account from '../../layouts/Account'
import { Page } from '../../components/Page'
import { when } from '../../lib/list'

const departments = {
    financial: 'Financeiro & Compras',
    technical: 'Problemas Técnicos & Erros',
    bugs: 'Reportar Bugs',
    complaints: 'Denúncias & Revisão de Ban',
}

const tabs = [
    ['open', 'Aberto', 'border-zinc-500'],
    ['answered', 'Respondido', 'border-amber-500'],
    ['closed', 'Fechado', 'border-zinc-700'],
]

const badges = {
    open: 'border-emerald-500/20 bg-emerald-500/10 text-emerald-500',
    answered: 'border-amber-500/20 bg-amber-500/10 text-amber-500',
    closed: 'border-zinc-700 bg-zinc-800/50 text-zinc-500',
}

export default function Tickets({ tickets_open, tickets_answered, tickets_closed }) {
    const groups = {
        open: Array.isArray(tickets_open) ? tickets_open : [],
        answered: Array.isArray(tickets_answered) ? tickets_answered : [],
        closed: Array.isArray(tickets_closed) ? tickets_closed : [],
    }
    const [tab, setTab] = useState('open')
    const list = groups[tab] || []

    return (
        <Page title="Suporte">
            <div className="flex flex-col items-start justify-between gap-4 rounded border border-zinc-900 bg-zinc-900/40 p-4 sm:flex-row sm:items-center">
                <div>
                    <h2 className="text-lg font-bold text-zinc-200">Suporte</h2>
                    <p className="text-xs text-zinc-500">Gerencie seus chamados abertos com a nossa equipe de administração.</p>
                </div>
                <Link href={route('user.tickets.create')} className="rounded border border-zinc-700 bg-zinc-800 px-4 py-2.5 text-sm font-medium text-zinc-100 hover:bg-zinc-700">Abrir Ticket</Link>
            </div>
            <div className="flex items-center gap-2 border-b border-zinc-800 p-1">
                {tabs.map(([key, label, active]) => (
                    <button
                        key={key}
                        type="button"
                        onClick={() => setTab(key)}
                        className={`flex items-center gap-2 rounded-t border-b-2 px-4 py-2.5 text-sm font-medium ${tab === key ? `${active} bg-zinc-900/60 text-zinc-100` : 'border-transparent text-zinc-500 hover:text-zinc-300'}`}
                    >
                        {label}
                        <span className="rounded border border-zinc-700 bg-zinc-800 px-1.5 py-0.5 text-xs font-bold text-zinc-400">{groups[key].length}</span>
                    </button>
                ))}
            </div>
            {list.length === 0 ? (
                <p className="rounded border-2 border-dashed border-zinc-900 py-12 text-center text-sm text-zinc-600">Nenhum chamado {tab === 'open' ? 'aberto' : tab === 'answered' ? 'respondido' : 'fechado'} encontrado.</p>
            ) : (
                <div className="space-y-3">
                    {list.map((ticket) => (
                        <article key={ticket.id} className="flex items-center justify-between gap-4 rounded border border-zinc-900 bg-zinc-900/50 p-4">
                            <div className="min-w-0">
                                <span className={`rounded border px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wider ${badges[tab]}`}>{departments[ticket.department] || ticket.department}</span>
                                <h3 className="mt-1.5 truncate text-sm font-semibold text-zinc-200">{ticket.subject}</h3>
                                <p className="mt-1 text-[11px] text-zinc-400">Atualizado em: {when(ticket.updated_at)} · {ticket.messages_count} Mensagens</p>
                            </div>
                            <Link href={route('user.tickets.show', { ticket: ticket.id })} className="shrink-0 rounded border border-zinc-800 bg-zinc-950 px-3 py-2 text-xs font-semibold uppercase tracking-wider text-zinc-400 hover:text-zinc-100">Ver</Link>
                        </article>
                    ))}
                </div>
            )}
        </Page>
    )
}

Tickets.layout = (page) => <Account>{page}</Account>
