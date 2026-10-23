export function rows(value) {
    if (!value) {
        return []
    }

    if (Array.isArray(value)) {
        return value
    }

    if (Array.isArray(value.items)) {
        return value.items
    }

    if (Array.isArray(value.data)) {
        return value.data
    }

    if (typeof value === 'object') {
        return Object.values(value)
    }

    return []
}

export function pageOf(value) {
    if (!value || Array.isArray(value)) {
        return null
    }

    const current = Number(value.currentPage ?? value.current_page ?? 0)
    const last = Number(value.lastPage ?? value.last_page ?? 0)

    if (!current || !last || last <= 1) {
        return null
    }

    return { current, last }
}

export function money(value) {
    return new Intl.NumberFormat('pt-BR').format(Number(value || 0))
}

export function when(value) {
    const text = String(value || '')
    const match = text.match(/^(\d{4})-(\d{2})-(\d{2})[ T](\d{2}):(\d{2})/)

    return match ? `${match[3]}/${match[2]}/${match[1]} ${match[4]}:${match[5]}` : text
}

export function media(base, path) {
    return `${String(base || '').replace(/\/$/, '')}/public/${String(path || '').replace(/^\//, '')}`
}

export function itemImage(base, file) {
    return file ? media(base, `platform/items/${file}`) : media(base, 'platform/items/no-photo.png')
}

export function portrait(base, file) {
    return media(base, file ? `platform/avatar/${file}` : 'platform/avatar/no-avatar.png')
}

export function itemName(item, labels = {}) {
    const details = item?.details && typeof item.details === 'object' ? item.details : {}

    if (details.is_fenrir) {
        const type = details.fenrir_type || 'red'

        return labels[type] || labels.red || item?.proto?.name || 'Horn of Fenrir'
    }

    return item?.proto?.name || item?.name || 'Item'
}
