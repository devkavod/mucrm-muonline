import { useEffect, useRef } from 'react'
import { usePage } from '@inertiajs/react'
import { Toaster, toast } from 'sonner'

const toastClass = 'pointer-events-auto relative flex w-[320px] items-start gap-3 overflow-hidden rounded border bg-zinc-950/95 px-3.5 py-3 text-sm font-medium shadow-[0_16px_40px_-20px_rgba(0,0,0,0.85)] backdrop-blur-md'

export default function Flash() {
    const { flash } = usePage().props
    const shown = useRef('')

    useEffect(() => {
        const message = typeof flash?.message === 'string' ? flash.message.trim() : ''

        if (message === '') {
            shown.current = ''
            return
        }

        const id = `${flash?.type || 'success'}:${message}`

        if (shown.current === id) {
            return
        }

        shown.current = id
        const kind = flash?.type === 'error' ? 'error' : flash?.type === 'warning' ? 'warning' : 'success'
        toast[kind](message, { id })
    }, [flash])

    return (
        <Toaster
            theme="dark"
            position="top-right"
            offset={16}
            gap={10}
            duration={4200}
            closeButton
            icons={{
                success: <Mark tone="text-emerald-400"><path d="M5 12.5 8.2 16 15 8" /></Mark>,
                warning: <Mark tone="text-amber-400"><path d="M12 8v5" /><path d="M12 16.5h.01" /></Mark>,
                error: <Mark tone="text-rose-400"><path d="M8 8l8 8" /><path d="M16 8l-8 8" /></Mark>,
            }}
            toastOptions={{
                unstyled: true,
                classNames: {
                    toast: toastClass,
                    content: 'min-w-0 flex-1 pr-4',
                    title: 'text-[13px] leading-5 font-semibold tracking-wide text-zinc-100',
                    icon: 'mt-0.5 shrink-0',
                    closeButton: 'absolute top-2.5 right-2.5 text-zinc-500 transition-colors hover:text-zinc-100',
                    success: 'border-emerald-500/30 before:absolute before:inset-y-0 before:left-0 before:w-0.5 before:bg-emerald-400',
                    warning: 'border-amber-500/30 before:absolute before:inset-y-0 before:left-0 before:w-0.5 before:bg-amber-400',
                    error: 'border-rose-500/30 before:absolute before:inset-y-0 before:left-0 before:w-0.5 before:bg-rose-400',
                },
            }}
        />
    )
}

function Mark({ tone, children }) {
    return (
        <svg viewBox="0 0 24 24" className={`h-4 w-4 ${tone}`} fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
            {children}
        </svg>
    )
}
