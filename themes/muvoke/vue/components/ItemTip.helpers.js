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

/**
 * Mesma assinatura do React. `setTip` recebe um valor ou uma função (current) => next.
 * Os handlers vêm com nome onMouseEnter/onMouseMove/onMouseLeave.
 */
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
