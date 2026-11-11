import { createApp, h } from 'vue'
import { createInertiaApp, router } from '@inertiajs/vue3'
import { rememberAssets, src, asset, resource, theme_src, theme_asset, plugin_src } from './asset.js'
import { rememberRoutes, route } from './route.js'
import { to } from './to.js'
import { overrides, pages, plugins, PublicLayout } from 'virtual:mucrm-theme-vue'

// to() é o helper padrão de URLs no Vue; route() segue disponível (mesmo resultado).
globalThis.to = to
globalThis.route = route
globalThis.src = src
globalThis.asset = asset
globalThis.resource = resource
globalThis.theme_src = theme_src
globalThis.theme_asset = theme_asset
globalThis.plugin_src = plugin_src

function applyTitle(page) {
    const title = page?.props?.document_title

    if (typeof title !== 'string') {
        return
    }

    document.title = title !== '' ? title : 'MUCRM'
}

router.on('navigate', (event) => {
    rememberRoutes(event.detail.page.props)
    rememberAssets()
    applyTitle(event.detail.page)
})

function pick(map, suffix) {
    const hit = Object.keys(map).find((key) => key.endsWith(`/${suffix}.vue`))

    return hit ? map[hit] : null
}

createInertiaApp({
    title: (title) => title || '',
    resolve: (name) => {
        const [plugin, ...rest] = name.split('/')
        const leaf = rest.join('/')
        const page = pick(pages, `pages/${name}`)
            ?? (leaf ? pick(overrides, `modules/${plugin}/${leaf}`) : null)
            ?? (leaf ? pick(plugins, `modules/${plugin}/views/vue/${leaf}`) : null)

        if (!page) {
            throw new Error(`Página Inertia não encontrada neste tema: ${name}`)
        }

        return page().then((module) => {
            const component = module.default

            if (component && component.layout === undefined && PublicLayout) {
                component.layout = PublicLayout
            }

            return component
        })
    },
    setup({ el, App, props, plugin }) {
        rememberRoutes(props.initialPage.props)
        rememberAssets()
        applyTitle(props.initialPage)

        const app = createApp({ render: () => h(App, props) })

        app.use(plugin)
        app.config.globalProperties.to = to
        app.config.globalProperties.route = route
        app.config.globalProperties.src = src
        app.config.globalProperties.asset = asset
        app.config.globalProperties.resource = resource
        app.config.globalProperties.theme_src = theme_src
        app.config.globalProperties.theme_asset = theme_asset
        app.config.globalProperties.plugin_src = plugin_src
        app.mount(el)
    },
    progress: {
        color: '#3b82f6',
    },
})
