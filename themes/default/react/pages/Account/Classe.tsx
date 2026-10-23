import { useForm } from '@inertiajs/react'
import { route } from '@mucrm/route'
import Account from '../../layouts/Account'
import { Field, Page } from '../../components/Page'
import { classeSchema } from '../../lib/schemas'
import { rejectInvalid } from '../../lib/validate'

export default function Classe({ character, classes }) {
    const form = useForm({ classe: String(character.Class ?? '') })

    function submit(event) {
        event.preventDefault()
        if (rejectInvalid(form, classeSchema)) return
        form.post(route('user.character.profile.classe.update', { name: character.Name }))
    }

    const options = Object.entries(classes || {}).filter(([, item]) => item?.active)

    return (
        <Page title="Alterar classe" back={route('user.character.profile', { name: character.Name })}>
            <form onSubmit={submit}>
                <Field label="Classe" name="classe" error={form.errors.classe}>
                    <select value={form.data.classe} onChange={(event) => form.setData('classe', event.target.value)}>
                        {options.map(([id, item]) => <option key={id} value={id}>{item.name}</option>)}
                    </select>
                </Field>
                <button disabled={form.processing}>Confirmar</button>
            </form>
        </Page>
    )
}

Classe.layout = (page) => <Account>{page}</Account>
