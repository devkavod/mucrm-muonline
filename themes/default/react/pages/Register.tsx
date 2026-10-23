import { useForm, usePage } from '@inertiajs/react'
import { route } from '@mucrm/route'
import { Field, Page } from '../components/Page'
import { registerSchema } from '../lib/schemas'
import { rejectInvalid } from '../lib/validate'

export default function Register() {
    const { old } = usePage().props
    const previous = old && typeof old === 'object' ? old : {}
    const form = useForm({
        name: typeof previous.name === 'string' ? previous.name : '',
        account: typeof previous.account === 'string' ? previous.account : '',
        email: typeof previous.email === 'string' ? previous.email : '',
        password: '',
        password_confirmation: '',
        personal_id: typeof previous.personal_id === 'string' ? previous.personal_id : '',
    })

    function submit(event) {
        event.preventDefault()
        if (rejectInvalid(form, registerSchema)) return
        form.post(route('register.store'))
    }

    return (
        <Page title="Cadastrar">
            <form onSubmit={submit}>
                <Field label="Nome" name="name" error={form.errors.name}><input value={form.data.name} onChange={(event) => form.setData('name', event.target.value)} /></Field>
                <Field label="Conta" name="account" error={form.errors.account}><input value={form.data.account} onChange={(event) => form.setData('account', event.target.value)} /></Field>
                <Field label="Email" name="email" error={form.errors.email}><input type="email" value={form.data.email} onChange={(event) => form.setData('email', event.target.value)} /></Field>
                <Field label="Senha" name="password" error={form.errors.password}><input type="password" value={form.data.password} onChange={(event) => form.setData('password', event.target.value)} /></Field>
                <Field label="Confirme a senha" name="password_confirmation" error={form.errors.password_confirmation}><input type="password" value={form.data.password_confirmation} onChange={(event) => form.setData('password_confirmation', event.target.value)} /></Field>
                <Field label="Personal ID" name="personal_id" error={form.errors.personal_id}><input value={form.data.personal_id} onChange={(event) => form.setData('personal_id', event.target.value)} /></Field>
                <button disabled={form.processing}>Registrar</button>
            </form>
        </Page>
    )
}
