import fs from 'node:fs'
import path from 'node:path'
import { defineConfig } from 'vite'
import tailwindcss from '@tailwindcss/vite'
import react from '@vitejs/plugin-react'
import vue from '@vitejs/plugin-vue'

const hotFile = path.resolve('public/hot')
const themesDir = path.resolve('themes')

/**
 * Lê system.theme de config/system.php.
 * O build público segue essa pasta, não um tema fixo.
 */
function configuredTheme() {
    const source = fs.readFileSync(path.resolve('config/system.php'), 'utf8')
    const match = source.match(/['"]theme['"]\s*=>\s*['"]([A-Za-z][A-Za-z0-9_-]*)['"]/)

    if (!match) {
        throw new Error('Não achei system.theme em config/system.php.')
    }

    return match[1]
}

/**
 * O site público entra pela Engine: app.jsx no React, app.js no Vue.
 * O painel só entra se ele tiver o próprio react/app.jsx.
 * Um tema só em PHP não entra no bundle.
 */
function configuredStack() {
    const source = fs.readFileSync(path.resolve('config/inertia.php'), 'utf8')
    const match = source.match(/['"]stack['"]\s*=>\s*['"](react|vue)['"]/)

    return match ? match[1] : 'react'
}

function themeStack(theme) {
    const vueDir = fs.existsSync(path.join(themesDir, theme, 'vue'))
    const reactDir = fs.existsSync(path.join(themesDir, theme, 'react'))

    if (vueDir && !reactDir) {
        return 'vue'
    }

    if (reactDir && !vueDir) {
        return 'react'
    }

    return configuredStack()
}

function themeModule(theme, stack) {
    const root = `/themes/${theme}/${stack}`
    const css = path.join(themesDir, theme, stack, 'app.css')
    const style = fs.existsSync(css) ? `import '${root}/app.css'` : ''
    let layout = 'export const PublicLayout = null'
    let pages = `export const pages = import.meta.glob('${root}/pages/**/*.{jsx,tsx}')
        export const overrides = import.meta.glob('${root}/modules/**/*.{jsx,tsx}')
        export const plugins = import.meta.glob('/app/modules/*/views/react/**/*.{jsx,tsx}')`

    if (stack === 'vue') {
        pages = `export const pages = import.meta.glob('${root}/pages/**/*.vue')
        export const overrides = import.meta.glob('${root}/modules/**/*.vue')
        export const plugins = import.meta.glob('/app/modules/*/views/vue/**/*.vue')`
        const layoutVue = path.join(themesDir, theme, 'vue', 'layouts', 'Public.vue')

        if (fs.existsSync(layoutVue)) {
            layout = `export { default as PublicLayout } from '${root}/layouts/Public.vue'`
        }
    } else if (fs.existsSync(path.join(themesDir, theme, 'react', 'layouts', 'Public.jsx'))) {
        layout = `export { default as PublicLayout } from '${root}/layouts/Public.jsx'`
    } else if (fs.existsSync(path.join(themesDir, theme, 'react', 'layouts', 'Public.tsx'))) {
        layout = `export { default as PublicLayout } from '${root}/layouts/Public.tsx'`
    }

    return `
        ${pages}
        ${layout}
        ${style}
    `
}

function presentStacks(theme) {
    return ['react', 'vue'].filter((stack) => fs.existsSync(path.join(themesDir, theme, stack)))
}

function stackFromImporter(importer) {
    if (!importer) {
        return null
    }

    const file = importer.replace(/\\/g, '/')

    if (file.includes('virtual:mucrm-theme-vue') || /\/themes\/[^/]+\/vue\//.test(file) || /\/views\/vue\//.test(file)) {
        return 'vue'
    }

    if (file.includes('virtual:mucrm-theme-react') || /\/themes\/[^/]+\/react\//.test(file) || /\/views\/react\//.test(file)) {
        return 'react'
    }

    return null
}

/**
 * As duas pastas entram no mesmo build. inertia.stack só escolhe qual script o HTML carrega.
 * @theme segue a pasta do arquivo que importou, para React e Vue não dividirem o mesmo alias.
 */
function mucrmTheme(theme) {
    if (!/^[A-Za-z][A-Za-z0-9_-]*$/.test(theme)) {
        throw new Error('Tema inválido para a entrada do frontend.')
    }

    const sources = {}

    for (const stack of presentStacks(theme)) {
        sources[stack] = themeModule(theme, stack)
    }

    return [
        {
            name: 'mucrm-theme-alias',
            enforce: 'pre',
            async resolveId(source, importer, options) {
                if (source !== '@theme' && !source.startsWith('@theme/')) {
                    return null
                }

                const stack = stackFromImporter(importer) || themeStack(theme)
                const rest = source === '@theme' ? '' : source.slice('@theme/'.length)
                const target = path.join(themesDir, theme, stack, rest).replace(/\\/g, '/')

                return this.resolve(target, importer, { skipSelf: true, ...options })
            },
        },
        {
            name: 'mucrm-theme',
            resolveId(id) {
                const match = /^virtual:mucrm-theme-(react|vue)$/.exec(id)

                if (match && sources[match[1]]) {
                    return '\0' + id
                }
            },
            load(id) {
                const match = /^\0virtual:mucrm-theme-(react|vue)$/.exec(id)

                if (match) {
                    return sources[match[1]]
                }
            },
        },
    ]
}

function discoverThemeEntries(dir, depth = 0) {
    if (depth > 3 || !fs.existsSync(dir)) {
        return []
    }

    const found = []
    const entry = path.join(dir, 'react', 'app.jsx')

    if (fs.existsSync(entry)) {
        found.push(entry)
    }

    if (depth === 3) {
        return found
    }

    const skip = new Set(['react', 'assets', 'modules', '_components', '_layouts'])

    for (const name of fs.readdirSync(dir, { withFileTypes: true })) {
        if (!name.isDirectory() || name.name.startsWith('.') || skip.has(name.name)) {
            continue
        }

        found.push(...discoverThemeEntries(path.join(dir, name.name), depth + 1))
    }

    return found
}

function themeInput(entries) {
    const input = {}

    for (const file of entries) {
        const themeDir = path.dirname(path.dirname(file))
        const relative = path.relative(themesDir, themeDir).replace(/\\/g, '/')
        input['theme-' + relative.replace(/[\\/]/g, '-')] = file
    }

    return input
}

function mucrmHotFile(command) {
    const remove = () => {
        if (fs.existsSync(hotFile)) {
            fs.rmSync(hotFile)
        }
    }

    return {
        name: 'mucrm-hot-file',
        configureServer(server) {
            server.httpServer?.once('listening', () => {
                const address = server.httpServer?.address()

                if (!address || typeof address === 'string') {
                    return
                }

                const host = typeof server.config.server.host === 'string'
                    && server.config.server.host !== '0.0.0.0'
                    && server.config.server.host !== '::'
                    ? server.config.server.host
                    : 'localhost'

                fs.mkdirSync(path.dirname(hotFile), { recursive: true })
                fs.writeFileSync(hotFile, `http://${host}:${address.port}`)
            })

            process.on('exit', remove)
            process.once('SIGINT', () => {
                remove()
                process.exit()
            })
            process.once('SIGTERM', () => {
                remove()
                process.exit()
            })
        },
        buildStart() {
            if (command === 'build') {
                remove()
            }
        },
    }
}

const activeTheme = /^[A-Za-z][A-Za-z0-9_-]*$/.test(process.env.MUCRM_THEME || '')
    ? process.env.MUCRM_THEME
    : configuredTheme()
const stacks = presentStacks(activeTheme)
const panelEntries = fs.existsSync(path.join(themesDir, 'panels'))
    ? discoverThemeEntries(path.join(themesDir, 'panels'))
    : []

if (stacks.length === 0 && panelEntries.length === 0) {
    throw new Error(
        `O tema "${activeTheme}" não tem themes/${activeTheme}/react nem themes/${activeTheme}/vue. `
        + 'Crie as páginas numa dessas pastas. A entrada do site é da Engine.'
    )
}

function publicInput(theme, names) {
    const input = {}

    if (names.includes('react')) {
        input['theme-' + theme + '-react'] = path.resolve('app/engine/inertia/app.jsx')
    }

    if (names.includes('vue')) {
        input['theme-' + theme + '-vue'] = path.resolve('app/engine/inertia/app.js')
    }

    return input
}

export default defineConfig(({ command }) => ({
    publicDir: false,
    base: command === 'build' ? './' : '/',
    resolve: {
        alias: {
            '@mucrm/route': path.resolve('app/engine/inertia/route.js'),
            '@mucrm/asset': path.resolve('app/engine/inertia/asset.js'),
        },
    },
    plugins: [...mucrmTheme(activeTheme), tailwindcss(), vue(), react(), mucrmHotFile(command)],
    build: {
        outDir: process.env.MUCRM_BUILD_OUT || 'public/build',
        emptyOutDir: true,
        manifest: 'manifest.json',
        rollupOptions: {
            input: {
                ...publicInput(activeTheme, stacks),
                ...themeInput(panelEntries),
            },
        },
    },
    server: {
        host: 'localhost',
        port: 5173,
        strictPort: true,
        cors: true,
    },
}))
