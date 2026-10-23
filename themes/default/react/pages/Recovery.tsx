import { useForm, usePage } from '@inertiajs/react'
import { route } from '@mucrm/route'
import { Field, Page } from '../components/Page'
import { recoverySchema } from '../lib/schemas'
import { rejectInvalid } from '../lib/validate'

export default function Recovery() {
    const { old } = usePage().props
    const previous = old && typeof old === 'object' ? old : {}
    const form = useForm({
        email: typeof previous.email === 'string' ? previous.email : '',
    })

    function submit(event) {
        event.preventDefault()
        if (rejectInvalid(form, recoverySchema)) return
        form.post(route('recover.password.send'))
    }

    return (
        <Page title="Recuperar senha">
            <form onSubmit={submit}>
                <Field label="Email" name="email" error={form.errors.email}><input type="email" value={form.data.email} onChange={(event) => form.setData('email', event.target.value)} /></Field>
                <button disabled={form.processing}>Enviar solicitação</button>
            </form>
        </Page>
    )
}
