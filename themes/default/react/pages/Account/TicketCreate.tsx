import { useForm } from '@inertiajs/react'
import { route } from '@mucrm/route'
import Account from '../../layouts/Account'
import { Field, Page } from '../../components/Page'
import { ticketSchema } from '../../lib/schemas'
import { rejectInvalid } from '../../lib/validate'

const departments = [
    ['financial', 'Financeiro & Compras'],
    ['technical', 'Problemas Técnicos & Erros'],
    ['bugs', 'Reportar Bugs'],
    ['complaints', 'Denúncias & Revisão de Ban'],
]

export default function TicketCreate() {
    const form = useForm({ subject: '', department: '', message: '', file: null })

    function submit(event) {
        event.preventDefault()

        if (rejectInvalid(form, ticketSchema)) {
            return
        }

        form.post(route('user.tickets.store'), { forceFormData: true })
    }

    return (
        <Page title="Criar Novo Chamado" back={route('user.tickets.index')}>
            <form onSubmit={submit} className="space-y-4">
                <Field label="Assunto do Chamado" name="subject" error={form.errors.subject}>
                    <input value={form.data.subject} placeholder="Ex: Não recebi meus Golds / Erro ao conectar" onChange={(event) => form.setData('subject', event.target.value)} />
                </Field>
                <Field label="Anexar Arquivo" name="file" error={form.errors.file}>
                    <input type="file" accept="image/png,image/jpeg,image/gif,image/webp" onChange={(event) => form.setData('file', event.target.files?.[0] ?? null)} />
                </Field>
                <Field label="Departamento" name="department" error={form.errors.department}>
                    <select value={form.data.department} onChange={(event) => form.setData('department', event.target.value)}>
                        <option value="">Selecione o departamento responsável...</option>
                        {departments.map(([value, label]) => <option key={value} value={value}>{label}</option>)}
                    </select>
                </Field>
                <Field label="Mensagem / Descrição do Problema" name="message" error={form.errors.message}>
                    <textarea rows={5} value={form.data.message} placeholder="Descreva detalhadamente o que aconteceu para que nossa equipe possa te ajudar..." onChange={(event) => form.setData('message', event.target.value)} />
                </Field>
                <button type="submit" disabled={form.processing}>Abrir Ticket</button>
            </form>
        </Page>
    )
}

TicketCreate.layout = (page) => <Account>{page}</Account>
