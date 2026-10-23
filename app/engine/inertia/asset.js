let bases = {
    public: '',
    resource: '',
    theme: '',
    plugin: '',
}

function readMedia() {
    const next = globalThis.__MUCRM_MEDIA

    if (!next || typeof next !== 'object') {
        return
    }

    bases = {
        public: trim(next.public),
        resource: trim(next.resource),
        theme: trim(next.theme),
        plugin: String(next.plugin || ''),
    }
}

readMedia()

export function rememberAssets() {
    readMedia()
}

export function src(file) {
    return file ? join(bases.public, file) : bases.public
}

export function asset(file) {
    return src(file)
}

export function resource(file) {
    return file ? join(bases.resource, file) : bases.resource
}

export function theme_src(file) {
    return file ? join(bases.theme, file) : bases.theme
}

export function theme_asset(file) {
    return theme_src(file)
}

export function plugin_src(plugin, file = '') {
    return bases.plugin
        .replace('__PLUGIN__', String(plugin || ''))
        .replace('__FILE__', String(file || '').replace(/^\//, ''))
}

function trim(value) {
    return String(value || '').replace(/\/$/, '')
}

function join(dir, file) {
    return `${dir}/${String(file).replace(/^\//, '')}`
}
