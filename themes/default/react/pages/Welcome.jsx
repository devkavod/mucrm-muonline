import { useForm, usePage } from '@inertiajs/react'
import { route } from '@mucrm/route'
import { Field, Page } from '../components/Page'
import { pingSchema } from '../lib/schemas'
import { rejectInvalid } from '../lib/validate'

export default function Welcome({ server }) {
    const { app, auth, old } = usePage().props
    const form = useForm({
        name: typeof old?.name === 'string' ? old.name : '',
    })
    const account = auth?.user

    function submit(event) {
        event.preventDefault()
        if (rejectInvalid(form, pingSchema)) return
        form.post(route('inertia.ping'))
    }

    return (
        <Page title="Inertia">
            <p className="text-sm text-zinc-400">
                Esta página chega como props. Nas visitas seguintes o cliente pede JSON.
                As views <code className="text-zinc-200">.mucrm.php</code> continuam no caminho de sempre.
            </p>

            <div className="grid gap-2 sm:grid-cols-2">
                <article className="class-card">
                    <h2 className="mb-2 text-xs font-semibold uppercase tracking-wider text-white">Aplicação</h2>
                    <p className="label">Nome</p>
                    <p>{app?.name || server?.name}</p>
                    <p className="label mt-2">Season</p>
                    <p>{server?.version || '—'}</p>
                    <p className="label mt-2">URL</p>
                    <p className="break-all">{app?.url}</p>
                </article>
                <article className="class-card">
                    <h2 className="mb-2 text-xs font-semibold uppercase tracking-wider text-white">Sessão</h2>
                    <p className="label">Conta</p>
                    <p>{account ? account.name || account.id : 'visitante'}</p>
                    <p className="label mt-2">Admin</p>
                    <p>{auth?.admin ? auth.admin.name || auth.admin.id : 'não'}</p>
                </article>
            </div>

            <form onSubmit={submit} className="space-y-3">
                <Field label="Nome" name="name" error={form.errors.name}>
                    <input
                        id="name"
                        value={form.data.name}
                        onChange={(event) => form.setData('name', event.target.value)}
                        autoComplete="off"
                    />
                </Field>
                <button type="submit" disabled={form.processing}>
                    {form.processing ? 'Enviando' : 'Enviar'}
                </button>
            </form>
        </Page>
    )
}
