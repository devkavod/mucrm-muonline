let routes = null
let base = ''

function sync() {
    const table = globalThis.__MUCRM_ROUTES

    if (table && typeof table === 'object') {
        routes = table
    }

    if (typeof globalThis.__MUCRM_BASE === 'string' && globalThis.__MUCRM_BASE !== '') {
        base = globalThis.__MUCRM_BASE.replace(/\/$/, '')
    }
}

export function rememberRoutes(props) {
    sync()

    if (typeof props?.app?.url === 'string' && props.app.url !== '') {
        base = props.app.url.replace(/\/$/, '')
    }
}

export function route(name, params = {}) {
    if (routes === null) {
        sync()
        routes = routes && typeof routes === 'object' ? routes : {}
    }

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

globalThis.route = route
