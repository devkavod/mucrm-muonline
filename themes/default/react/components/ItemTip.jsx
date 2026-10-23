import { useLayoutEffect, useRef, useState } from 'react'

export function itemFlags(item) {
    const details = item?.details && typeof item.details === 'object' ? item.details : {}

    return {
        excellent: Boolean(item?.is_excellent ?? details.is_excellent),
        ancient: Boolean(item?.is_ancient ?? details.is_ancient),
        fenrir: Boolean(item?.is_fenrir ?? details.is_fenrir),
        fenrirType: item?.fenrir_type || details.fenrir_type || 'red',
        stackable: Boolean(item?.is_stackable ?? details.is_stackable),
        quantity: Number(item?.quantity ?? details.quantity ?? 1),
        level: Number(item?.level ?? details.level ?? 0),
        html: item?.tooltip_html || '',
    }
}

export function fenrirTone(type) {
    if (type === 'golden') return 'text-yellow-400'
    if (type === 'black') return 'text-zinc-300'
    if (type === 'blue') return 'text-blue-400'
    return 'text-red-400'
}

export function ItemTip({ tip, image }) {
    const node = useRef(null)
    const [box, setBox] = useState(null)

    useLayoutEffect(() => {
        const element = node.current

        if (!tip || !element) {
            return
        }

        const margin = 12
        const offset = 15
        const width = element.offsetWidth || 320
        const height = element.offsetHeight || 220
        let x = tip.clientX + offset
        let y = tip.clientY + offset

        if (y + height + margin > window.innerHeight) {
            y = Math.max(margin, tip.clientY - height - offset)
        }

        if (x + width + margin > window.innerWidth) {
            x = Math.max(margin, tip.clientX - width - offset)
        }

        setBox({ x, y })
    }, [tip])

    if (!tip) {
        return null
    }

    const flags = itemFlags(tip.item)
    const border = flags.fenrir
        ? 'border-orange-500/40 shadow-orange-950/50'
        : flags.ancient
            ? 'border-yellow-500/40 shadow-yellow-950/50'
            : flags.excellent
                ? 'border-blue-500/40 shadow-blue-950/50'
                : 'border-zinc-800/80 shadow-2xl'
    const frame = flags.fenrir
        ? 'border-orange-500/30 bg-orange-900/10'
        : flags.ancient
            ? 'border-yellow-500/30 bg-yellow-900/10'
            : flags.excellent
                ? 'border-blue-500/30 bg-blue-900/10'
                : 'border-zinc-800 bg-zinc-900/40'
    const name = flags.ancient
        ? 'rounded bg-blue-800 px-2 font-bold text-green-300'
        : flags.fenrir
            ? `${fenrirTone(flags.fenrirType)} font-bold`
            : flags.excellent
                ? 'font-bold text-blue-400'
                : 'font-medium text-zinc-100'

    return (
        <div
            ref={node}
            className={`pointer-events-none fixed z-50 min-w-[240px] max-w-md rounded border bg-zinc-950/95 p-4 text-sm backdrop-blur-sm ${border}`}
            style={{ left: box?.x ?? tip.clientX + 15, top: box?.y ?? tip.clientY + 15 }}
        >
            <div className="mb-2 flex flex-col items-center border-b border-zinc-800 pb-2 text-center">
                <div className={`flex size-20 items-center justify-center rounded border p-2 ${frame}`}>
                    <img src={image} alt="" className="h-full w-full object-contain" />
                </div>
                <h3 className={`mt-2 leading-tight ${name}`}>{tip.name}</h3>
                <p className="mt-0.5 text-[11px] font-semibold tracking-wider text-zinc-400">
                    {flags.stackable ? `Quantidade: ${flags.quantity}` : `Level: +${flags.level}`}
                </p>
            </div>
            {flags.html && !flags.stackable ? (
                <div className="space-y-1 text-center text-xs font-medium tracking-wide" dangerouslySetInnerHTML={{ __html: flags.html }} />
            ) : null}
            {tip.note ? <p className="mt-2 text-center text-[11px] text-zinc-400">{tip.note}</p> : null}
        </div>
    )
}

export function bindTip(setTip, item, name, note) {
    return {
        onMouseEnter(event) {
            setTip({ item, name, note, clientX: event.clientX, clientY: event.clientY, node: null })
        },
        onMouseMove(event) {
            setTip((current) => current ? { ...current, clientX: event.clientX, clientY: event.clientY } : current)
        },
        onMouseLeave() {
            setTip(null)
        },
    }
}
