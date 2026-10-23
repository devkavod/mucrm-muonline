import fs from 'node:fs'
import path from 'node:path'
import { defineConfig } from 'vite'
import tailwindcss from '@tailwindcss/vite'
import react from '@vitejs/plugin-react'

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
 * O site público entra por app/engine/inertia/app.jsx.
 * O painel só entra se ele tiver o próprio react/app.jsx.
 * Um tema só em PHP não entra no bundle.
 */
function mucrmTheme(theme) {
    if (!/^[A-Za-z][A-Za-z0-9_-]*$/.test(theme)) {
        throw new Error('Tema inválido para a entrada React.')
    }

    const root = `/themes/${theme}/react`
    const layoutJsx = path.join(themesDir, theme, 'react', 'layouts', 'Public.jsx')
    const layoutTsx = path.join(themesDir, theme, 'react', 'layouts', 'Public.tsx')
    const css = path.join(themesDir, theme, 'react', 'app.css')
    let layout = 'export const PublicLayout = null'

    if (fs.existsSync(layoutJsx)) {
        layout = `export { default as PublicLayout } from '${root}/layouts/Public.jsx'`
    } else if (fs.existsSync(layoutTsx)) {
        layout = `export { default as PublicLayout } from '${root}/layouts/Public.tsx'`
    }

    const style = fs.existsSync(css) ? `import '${root}/app.css'` : ''
    const source = `
        export const pages = import.meta.glob('${root}/pages/**/*.{jsx,tsx}')
        export const overrides = import.meta.glob('${root}/modules/**/*.{jsx,tsx}')
        export const plugins = import.meta.glob('/app/modules/*/views/react/**/*.{jsx,tsx}')
        ${layout}
        ${style}
    `

    return {
        name: 'mucrm-theme',
        resolveId(id) {
            if (id === 'virtual:mucrm-theme') {
                return '\0virtual:mucrm-theme'
            }
        },
        load(id) {
            if (id === '\0virtual:mucrm-theme') {
                return source
            }
        },
    }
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

const activeTheme = configuredTheme()
const publicReact = path.join(themesDir, activeTheme, 'react')
const panelEntries = fs.existsSync(path.join(themesDir, 'panels'))
    ? discoverThemeEntries(path.join(themesDir, 'panels'))
    : []

if (!fs.existsSync(publicReact) && panelEntries.length === 0) {
    throw new Error(
        `O tema "${activeTheme}" não tem themes/${activeTheme}/react. `
        + 'Crie as páginas nessa pasta. A entrada do site é da Engine.'
    )
}

export default defineConfig(({ command }) => ({
    publicDir: false,
    base: command === 'build' ? './' : '/',
    resolve: {
        alias: {
            '@mucrm/route': path.resolve('app/engine/inertia/route.js'),
            '@mucrm/asset': path.resolve('app/engine/inertia/asset.js'),
            '@theme': path.join(themesDir, activeTheme, 'react'),
        },
    },
    plugins: [mucrmTheme(activeTheme), tailwindcss(), react(), mucrmHotFile(command)],
    build: {
        outDir: 'public/build',
        emptyOutDir: true,
        manifest: 'manifest.json',
        rollupOptions: {
            input: {
                ...(fs.existsSync(publicReact)
                    ? { ['theme-' + activeTheme]: path.resolve('app/engine/inertia/app.jsx') }
                    : {}),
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
