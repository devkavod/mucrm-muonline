import { useState } from 'react'
import { useForm, usePage } from '@inertiajs/react'
import { route } from '@mucrm/route'
import Account from '../../layouts/Account'
import { Field, Page } from '../../components/Page'
import { when } from '../../lib/list'
import { replySchema } from '../../lib/schemas'
import { rejectInvalid } from '../../lib/validate'

const departments = {
    financial: 'Financeiro & Compras',
    technical: 'Problemas Técnicos & Erros',
    bugs: 'Reportar Bugs',
    complaints: 'Denúncias & Revisão de Ban',
}

const status = {
    open: ['Aberto', 'border-emerald-500/20 bg-emerald-500/10 text-emerald-500'],
    answered: ['Respondido', 'border-amber-500/20 bg-amber-500/10 text-amber-500'],
    closed: ['Fechado', 'border-zinc-700 bg-zinc-800 text-zinc-500'],
}

export default function TicketShow({ ticket, messages }) {
    const { app } = usePage().props
    const form = useForm({ message: '' })
    const [image, setImage] = useState(false)
    const list = Array.isArray(messages) ? messages : []
    const badge = status[ticket?.status] || status.closed

    function submit(event) {
        event.preventDefault()

        if (rejectInvalid(form, replySchema)) {
            return
        }

        form.post(route('user.tickets.reply', { ticket: ticket.id }))
    }

    return (
        <Page title={ticket?.subject || 'Chamado'} back={route('user.tickets.index')}>
            <div className="flex flex-wrap items-center gap-2 rounded border border-zinc-900 bg-zinc-900/40 p-4">
                <span className="rounded border border-zinc-700 bg-zinc-800 px-2 py-0.5 text-xs font-semibold uppercase tracking-wider text-zinc-300">{departments[ticket?.department] || ticket?.department}</span>
                <span className={`rounded border px-2 py-0.5 text-xs font-semibold uppercase tracking-wider ${badge[1]}`}>{badge[0]}</span>
            </div>
            {ticket?.image ? (
                <div className="space-y-3">
                    <button type="button" onClick={() => setImage((open) => !open)} className="rounded border border-zinc-800 bg-zinc-900 px-4 py-2 text-sm font-medium text-zinc-300 hover:bg-zinc-800">{image ? 'Ocultar Anexo' : 'Visualizar Anexo'}</button>
                    {image ? <img src={`${String(app?.url || '').replace(/\/$/, '')}/public/platform/tickets/${ticket.image}`} alt="Anexo do Chamado" className="aspect-video w-full rounded" /> : null}
                </div>
            ) : null}
            <div className="max-h-[500px] space-y-4 overflow-y-auto pr-2">
                {list.map((message, index) => {
                    const player = message.sender_type === 'player'

                    return (
                        <article key={message.id || index} className={`max-w-[85%] space-y-1 ${player ? 'ml-auto' : 'mr-auto'}`}>
                            <p className={`w-full rounded-2xl border p-4 text-sm shadow ${player ? 'rounded-tr-sm border-zinc-800 bg-zinc-900 text-zinc-200' : 'rounded-tl-sm border-zinc-700 bg-zinc-800/80 text-zinc-100'}`} style={{ whiteSpace: 'pre-wrap' }}>{String(message.message || '').replace(/<br\s*\/?>/gi, '\n')}</p>
                            <p className={`px-1 text-[10px] ${player ? 'text-right text-zinc-600' : 'font-semibold text-amber-500'}`}>{player ? 'Você' : 'Staff'} · {when(message.created_at)}</p>
                        </article>
                    )
                })}
            </div>
            {ticket?.status !== 'closed' ? (
                <form onSubmit={submit} className="space-y-3 border-t border-zinc-900 pt-4">
                    <Field label="Sua Resposta" name="message" error={form.errors.message}>
                        <textarea rows={4} value={form.data.message} placeholder="Digite sua resposta ou informações adicionais aqui..." onChange={(event) => form.setData('message', event.target.value)} />
                    </Field>
                    <div className="flex justify-end">
                        <button type="submit" disabled={form.processing}>Enviar Resposta</button>
                    </div>
                </form>
            ) : (
                <p className="rounded border border-dashed border-zinc-800 bg-zinc-900/20 p-4 text-center text-sm text-zinc-600">Este ticket foi marcado como resolvido e encerrado. Não é possível enviar novas respostas.</p>
            )}
        </Page>
    )
}

TicketShow.layout = (page) => <Account>{page}</Account>
