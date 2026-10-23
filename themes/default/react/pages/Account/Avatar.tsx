import { useForm } from '@inertiajs/react'
import { route } from '@mucrm/route'
import Account from '../../layouts/Account'
import { Field, Page } from '../../components/Page'
import { avatarSchema } from '../../lib/schemas'
import { rejectInvalid } from '../../lib/validate'

export default function Avatar({ character }) {
    const form = useForm({ avatar_image: null })

    function submit(event) {
        event.preventDefault()
        if (rejectInvalid(form, avatarSchema)) return
        form.post(route('user.character.profile.avatar.update', { name: character.Name }), { forceFormData: true })
    }

    return (
        <Page title="Atualizar avatar" back={route('user.character.profile', { name: character.Name })}>
            <form onSubmit={submit}>
                <Field label="Imagem" name="avatar_image" error={form.errors.avatar_image}>
                    <input type="file" accept="image/png,image/jpeg,image/gif" onChange={(event) => form.setData('avatar_image', event.target.files?.[0] ?? null)} />
                </Field>
                <button disabled={form.processing}>Enviar</button>
            </form>
        </Page>
    )
}

Avatar.layout = (page) => <Account>{page}</Account>
