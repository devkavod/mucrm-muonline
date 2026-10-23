import { useForm } from '@inertiajs/react'
import { route } from '@mucrm/route'
import Account from '../../layouts/Account'
import { Field, Page } from '../../components/Page'
import { moveSchema } from '../../lib/schemas'
import { rejectInvalid } from '../../lib/validate'

export default function Move({ character, maps }) {
    const form = useForm({ move: String(character.MapNumber ?? '') })

    function submit(event) {
        event.preventDefault()
        if (rejectInvalid(form, moveSchema)) return
        form.post(route('user.character.profile.move.update', { name: character.Name }))
    }

    const options = Object.entries(maps || {}).filter(([, map]) => map?.active)

    return (
        <Page title="Mover personagem" back={route('user.character.profile', { name: character.Name })}>
            <form onSubmit={submit}>
                <Field label="Mapa" name="move" error={form.errors.move}>
                    <select value={form.data.move} onChange={(event) => form.setData('move', event.target.value)}>
                        {options.map(([id, map]) => <option key={id} value={id}>{map.name}</option>)}
                    </select>
                </Field>
                <button disabled={form.processing}>Confirmar</button>
            </form>
        </Page>
    )
}

Move.layout = (page) => <Account>{page}</Account>
