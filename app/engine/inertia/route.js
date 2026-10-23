let routes = {}
let base = ''

export function rememberRoutes(props) {
    if (!props || typeof props !== 'object') {
        return
    }

    if (props.routes && typeof props.routes === 'object') {
        routes = props.routes
    }

    if (typeof props.app?.url === 'string') {
        base = props.app.url.replace(/\/$/, '')
    }
}

export function route(name, params = {}) {
    const template = routes[name]

    if (typeof template !== 'string' || template === '') {
        throw new Error(`Rota [${name}] não encontrada.`)
    }

    const query = { ...params }
    let uri = template

    for (const key of Object.keys(params)) {
        if (!/^[A-Za-z_][A-Za-z0-9_]*$/.test(key)) {
            continue
        }

        const pattern = new RegExp(`\\{${key}(?::[^}]+)?\\}`)

        if (!pattern.test(uri)) {
            continue
        }

        uri = uri.replace(pattern, encodeURIComponent(String(params[key])))
        delete query[key]
    }

    const url = `${base}/${uri.replace(/^\//, '')}`
    const search = new URLSearchParams()

    for (const [key, value] of Object.entries(query)) {
        if (value === undefined || value === null) {
            continue
        }

        search.append(key, String(value))
    }

    const qs = search.toString()

    return qs === '' ? url : `${url}?${qs}`
}
