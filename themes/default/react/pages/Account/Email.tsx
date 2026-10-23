import { useForm } from '@inertiajs/react'
import { route } from '@mucrm/route'
import Account from '../../layouts/Account'
import { Field, Page } from '../../components/Page'
import { emailSchema } from '../../lib/schemas'
import { rejectInvalid } from '../../lib/validate'

export default function Email() {
    const form = useForm({ old_email: '', email: '' })

    function submit(event) {
        event.preventDefault()
        if (rejectInvalid(form, emailSchema)) return
        form.post(route('user.email.update'))
    }

    return (
        <Page title="Alterar email" back={route('user.panel')}>
            <form onSubmit={submit}>
                <Field label="Email antigo" name="old_email" error={form.errors.old_email}><input type="email" value={form.data.old_email} onChange={(event) => form.setData('old_email', event.target.value)} /></Field>
                <Field label="Novo email" name="email" error={form.errors.email}><input type="email" value={form.data.email} onChange={(event) => form.setData('email', event.target.value)} /></Field>
                <button disabled={form.processing}>Confirmar</button>
            </form>
        </Page>
    )
}

Email.layout = (page) => <Account>{page}</Account>
