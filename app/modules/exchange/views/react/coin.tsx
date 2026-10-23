import { useForm } from '@inertiajs/react'
import { route } from '@mucrm/route'
import { Field, Page } from '@theme/components/Page'
import { exchangeSchema } from '@theme/lib/schemas'
import { rejectInvalid } from '@theme/lib/validate'

export default function Exchange({ info, discount, receive }) {
    const form = useForm({ quantity: '' })

    function submit(event) {
        event.preventDefault()
        if (rejectInvalid(form, exchangeSchema)) return
        form.post(route('plugins.coin.trade'))
    }

    return (
        <Page title="Troca de Moedas" back={route('user.panel')}>
            <p className="rounded bg-amber-400/10 p-3 text-sm text-amber-600">
                A cada {info?.quantity_remove} {discount?.name}, você receberá {info?.quantity_receive} {receive?.name}.
            </p>
            <form onSubmit={submit} className="mx-auto max-w-md space-y-4">
                <Field label="Digite a quantidade" name="quantity" error={form.errors.quantity}>
                    <input value={form.data.quantity} onChange={(event) => form.setData('quantity', event.target.value)} placeholder="0" />
                </Field>
                <div className="flex justify-center"><button type="submit" disabled={form.processing}>Confirmar Troca</button></div>
            </form>
        </Page>
    )
}
