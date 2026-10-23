import { useEffect } from 'react'
import { useForm, usePage } from '@inertiajs/react'
import { route } from '@mucrm/route'
import { Field, Page } from '@theme/components/Page'
import { donateSchema } from '@theme/lib/schemas'
import { rejectInvalid } from '@theme/lib/validate'

export default function Donate({ payments, checkout }) {
    const { auth } = usePage().props
    const form = useForm({ amount: '' })

    useEffect(() => {
        if (checkout) {
            window.location.href = checkout
        }
    }, [checkout])

    function submit(event) {
        event.preventDefault()
        if (rejectInvalid(form, donateSchema)) return
        form.post(route('plugin.donate.store'))
    }

    return (
        <Page title="Doações">
            {payments ? (
                auth?.user ? (
                    <form onSubmit={submit} className="max-w-lg space-y-4 rounded border border-zinc-800 bg-zinc-900/50 p-6">
                        <Field label="Valor da Doação" name="amount" error={form.errors.amount}>
                            <input type="number" min="5" step="0.01" placeholder="0,00" value={form.data.amount} onChange={(event) => form.setData('amount', event.target.value)} />
                        </Field>
                        <button type="submit" disabled={form.processing}>{form.processing ? 'Processando...' : 'Confirmar Doação'}</button>
                    </form>
                ) : (
                    <p className="rounded border border-yellow-800 bg-yellow-500/10 p-2 text-center text-sm font-semibold text-yellow-100">Você precisa estar logado para fazer uma doação</p>
                )
            ) : null}
            <div className="grid gap-4 sm:grid-cols-2">
                <article className="rounded border border-zinc-800 bg-zinc-900 p-5">
                    <h2 className="text-base font-semibold text-zinc-100">Destino da doação</h2>
                    <p className="mt-3 text-sm leading-relaxed text-zinc-500">Sua contribuição é utilizada exclusivamente para a manutenção do servidor, garantindo estabilidade, proteção DDoS e novos conteúdos mensais.</p>
                </article>
                <article className="rounded border border-zinc-800 bg-zinc-900 p-5">
                    <h2 className="text-base font-semibold text-zinc-100">Vantagens VIP</h2>
                    <p className="mt-3 text-sm leading-relaxed text-zinc-500">Ao contribuir, você recebe créditos automaticamente em sua conta, que podem ser trocados por itens cosméticos e pacotes de experiência.</p>
                </article>
            </div>
        </Page>
    )
}
