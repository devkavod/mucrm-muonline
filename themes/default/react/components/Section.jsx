import { Link, router, usePage } from '@inertiajs/react'
import { pageOf } from '../lib/list'

export function Section({ title, action, children, plain = false }) {
    return (
        <section className={`overflow-hidden border border-zinc-900 bg-zinc-950 ${plain ? '' : 'rounded'}`}>
            <div className="flex items-center justify-between gap-3 border-b border-blue-950/80 bg-gradient-to-r from-blue-900/30 via-blue-900/20 to-transparent p-2">
                <h2 className="text-xs font-semibold uppercase tracking-wider text-white">{title}</h2>
                {action}
            </div>
            {children}
        </section>
    )
}

export function Mark({ svg, className = 'h-6 w-6' }) {
    if (!svg) {
        return null
    }

    return <span className={`inline-flex [&_svg]:h-full [&_svg]:w-full ${className}`} dangerouslySetInnerHTML={{ __html: svg }} />
}

export function Pager({ source }) {
    const page = pageOf(source)
    const { url } = usePage()

    if (!page) {
        return null
    }

    const href = (number) => {
        const next = new URL(url, window.location.origin)
        next.searchParams.set('page', String(number))

        return `${next.pathname}${next.search}`
    }

    return (
        <div className="flex items-center justify-end gap-1 pt-2">
            {Array.from({ length: page.last }, (_, index) => index + 1).slice(Math.max(0, page.current - 3), page.current + 2).map((number) => (
                <Link
                    key={number}
                    href={href(number)}
                    className={number === page.current
                        ? 'rounded border border-blue-500/30 bg-blue-950/40 px-2 py-1 text-xs text-blue-400'
                        : 'rounded border border-zinc-800 px-2 py-1 text-xs text-zinc-400 hover:text-white'}
                >
                    {number}
                </Link>
            ))}
        </div>
    )
}

export function FilterForm({ action, children }) {
    function submit(event) {
        event.preventDefault()
        const data = Object.fromEntries(new FormData(event.currentTarget))
        router.get(action, data, { preserveState: true, preserveScroll: true })
    }

    return <form onSubmit={submit}>{children}</form>
}
