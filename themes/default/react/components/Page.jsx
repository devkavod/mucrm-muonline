import { cloneElement, isValidElement } from 'react'
import { Link, usePage } from '@inertiajs/react'

const control = 'w-full rounded border border-zinc-800 bg-zinc-900/90 px-3 py-2 text-xs text-white outline-none transition-colors placeholder:text-zinc-600 focus:border-blue-500/70'

function messageOf(value) {
    if (typeof value === 'string') {
        return value
    }

    if (Array.isArray(value)) {
        return messageOf(value[0])
    }

    return ''
}

export function Page({ title, back, children }) {
    return (
        <section className="overflow-hidden rounded border border-zinc-900 bg-zinc-950">
            <div className="flex items-center justify-between gap-3 border-b border-blue-950/80 bg-gradient-to-r from-blue-900/30 via-blue-900/20 to-transparent p-2">
                <h1 className="text-xs font-semibold uppercase tracking-wider text-white">{title}</h1>
                {back ? (
                    <Link href={back} className="text-[10px] font-semibold uppercase tracking-wider text-zinc-400 hover:text-blue-400">
                        Voltar
                    </Link>
                ) : null}
            </div>
            <div className="space-y-3 p-3 text-sm text-zinc-300">{children}</div>
        </section>
    )
}

export function Field({ label, name, error, children }) {
    const pageErrors = usePage().props.errors
    const server = name && pageErrors && typeof pageErrors === 'object' ? pageErrors[name] : ''
    const message = messageOf(error) || messageOf(server)
    const field = isValidElement(children)
        ? cloneElement(children, {
            className: [control, children.props.className].filter(Boolean).join(' '),
            'aria-invalid': message ? 'true' : undefined,
        })
        : children

    return (
        <label className="block space-y-1">
            <span className="text-xs font-semibold uppercase tracking-wider text-zinc-400">{label}</span>
            {field}
            {message ? <span className="block text-[11px] text-rose-400">{message}</span> : null}
        </label>
    )
}
