import { useForm } from '@inertiajs/react'
import { route } from '@mucrm/route'
import Account from '../../layouts/Account'
import { Field, Page } from '../../components/Page'
import { pidSchema } from '../../lib/schemas'
import { rejectInvalid } from '../../lib/validate'

export default function Pid() {
    const form = useForm({ pid: '' })

    function submit(event) {
        event.preventDefault()
        if (rejectInvalid(form, pidSchema)) return
        form.post(route('user.pid.update'))
    }

    return (
        <Page title="Alterar Personal ID" back={route('user.panel')}>
            <form onSubmit={submit}>
                <Field label="Novo PID" name="pid" error={form.errors.pid}><input value={form.data.pid} onChange={(event) => form.setData('pid', event.target.value)} /></Field>
                <button disabled={form.processing}>Confirmar</button>
            </form>
        </Page>
    )
}

Pid.layout = (page) => <Account>{page}</Account>
