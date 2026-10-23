import { useForm } from '@inertiajs/react'
import { route } from '@mucrm/route'
import Account from '../../layouts/Account'
import { Field, Page } from '../../components/Page'
import { nicknameSchema } from '../../lib/schemas'
import { rejectInvalid } from '../../lib/validate'

export default function Nickname({ character }) {
    const form = useForm({ nickname: '' })

    function submit(event) {
        event.preventDefault()
        if (rejectInvalid(form, nicknameSchema)) return
        form.post(route('user.character.profile.nickname.update', { name: character.Name }))
    }

    return (
        <Page title="Alterar nickname" back={route('user.character.profile', { name: character.Name })}>
            <form onSubmit={submit}>
                <Field label="Novo nickname" name="nickname" error={form.errors.nickname}><input value={form.data.nickname} onChange={(event) => form.setData('nickname', event.target.value)} /></Field>
                <button disabled={form.processing}>Confirmar</button>
            </form>
        </Page>
    )
}

Nickname.layout = (page) => <Account>{page}</Account>
