import { useCallback, useEffect, useRef, useState } from 'react'
import { router, usePage } from '@inertiajs/react'

const DURATION = 4500

const kinds = {
    success: {
        label: 'Sucesso',
        color: 'text-emerald-400',
    },
    warning: {
        label: 'Atenção',
        color: 'text-amber-400',
    },
    error: {
        label: 'Erro',
        color: 'text-red-400',
    },
    info: {
        label: 'Informação',
        color: 'text-blue-400',
    },
}

function kindOf(type) {
    return Object.hasOwn(kinds, type) ? type : 'success'
}

export default function Flash() {
    const page = usePage()
    const [toasts, setToasts] = useState([])
    const timers = useRef(new Map())

    const dismiss = useCallback((id) => {
        const timer = timers.current.get(id)

        if (timer) {
            window.clearTimeout(timer)
            timers.current.delete(id)
        }

        setToasts((current) => current.filter((toast) => toast.id !== id))
    }, [])

    const push = useCallback((kind, message) => {
        const id = `${Date.now()}-${Math.random().toString(36).slice(2, 8)}`

        setToasts((current) => [...current, { id, kind, message }])
        timers.current.set(id, window.setTimeout(() => dismiss(id), DURATION))
    }, [dismiss])

    useEffect(() => {
        function show(flash) {
            const message = typeof flash?.message === 'string' ? flash.message.trim() : ''

            if (!message) {
                return
            }

            push(kindOf(flash?.type), message)
        }

        show(page.props.flash)

        const removeSuccess = router.on('success', (event) => {
            show(event.detail?.page?.props?.flash)
        })

        return () => {
            if (typeof removeSuccess === 'function') {
                removeSuccess()
            }

            timers.current.forEach((timer) => window.clearTimeout(timer))
            timers.current.clear()
        }
        // flash do primeiro HTML + cada visita Inertia via router.on('success')
        // eslint-disable-next-line react-hooks/exhaustive-deps
    }, [push])

    return (
        <div
            className="pointer-events-none fixed inset-x-4 top-4 z-[9999] flex flex-col items-end gap-2 sm:left-auto sm:right-5 sm:w-96"
            aria-live="polite"
            aria-relevant="additions"
        >
            {toasts.map((toast) => (
                <div
                    key={toast.id}
                    className="pointer-events-auto w-full overflow-hidden rounded-md border border-zinc-800 bg-zinc-950 shadow-xl shadow-black/30"
                >
                    <div className="flex items-start gap-4 px-4 py-3.5">
                        <div className="min-w-0 flex-1 space-y-1">
                            <p className={`text-xs font-semibold uppercase tracking-wide ${kinds[toast.kind].color}`}>
                                {kinds[toast.kind].label}
                            </p>
                            <p className="break-words text-sm leading-5 text-zinc-300">{toast.message}</p>
                        </div>
                        <button
                            type="button"
                            className="shrink-0 pt-0.5 text-xs font-medium text-zinc-500 transition-colors hover:text-white"
                            aria-label="Fechar notificação"
                            onClick={() => dismiss(toast.id)}
                        >
                            Fechar
                        </button>
                    </div>
                </div>
            ))}
        </div>
    )
}
