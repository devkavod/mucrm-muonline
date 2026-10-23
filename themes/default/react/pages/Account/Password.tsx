import { useForm } from '@inertiajs/react'
import { route } from '@mucrm/route'
import Account from '../../layouts/Account'
import { Field, Page } from '../../components/Page'
import { passwordSchema } from '../../lib/schemas'
import { rejectInvalid } from '../../lib/validate'

export default function Password() {
    const form = useForm({ old_password: '', password: '' })

    function submit(event) {
        event.preventDefault()
        if (rejectInvalid(form, passwordSchema)) return
        form.post(route('user.password.update'))
    }

    return (
        <Page title="Alterar senha" back={route('user.panel')}>
            <form onSubmit={submit}>
                <Field label="Senha antiga" name="old_password" error={form.errors.old_password}><input type="password" value={form.data.old_password} onChange={(event) => form.setData('old_password', event.target.value)} /></Field>
                <Field label="Nova senha" name="password" error={form.errors.password}><input type="password" value={form.data.password} onChange={(event) => form.setData('password', event.target.value)} /></Field>
                <button disabled={form.processing}>Confirmar</button>
            </form>
        </Page>
    )
}

Password.layout = (page) => <Account>{page}</Account>
