import { createInertiaApp, router } from '@inertiajs/react'
import { createRoot } from 'react-dom/client'
import { rememberAssets } from './asset.js'
import { rememberRoutes, route } from './route.js'

globalThis.route = route
import { overrides, pages, plugins, PublicLayout } from 'virtual:mucrm-theme-react'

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
    const hit = Object.keys(map).find((key) => key.endsWith(`/${suffix}.jsx`) || key.endsWith(`/${suffix}.tsx`))

    return hit ? map[hit] : null
}

createInertiaApp({
    title: (title) => title || '',
    resolve: (name) => {
        const [plugin, ...rest] = name.split('/')
        const leaf = rest.join('/')
        const page = pick(pages, `pages/${name}`)
            ?? (leaf ? pick(overrides, `modules/${plugin}/${leaf}`) : null)
            ?? (leaf ? pick(plugins, `modules/${plugin}/views/react/${leaf}`) : null)

        if (!page) {
            throw new Error(`Página Inertia não encontrada neste tema: ${name}`)
        }

        return page().then((module) => {
            const component = module.default
            const assigned = component.layout

            if (assigned === undefined && PublicLayout) {
                component.layout = (rendered) => <PublicLayout>{rendered}</PublicLayout>
            } else if (typeof assigned === 'function' && /^function [A-Z]/.test(Function.prototype.toString.call(assigned))) {
                const Layout = assigned
                component.layout = (rendered) => <Layout>{rendered}</Layout>
            }

            return component
        })
    },
    setup({ el, App, props }) {
        rememberRoutes(props.initialPage.props)
        rememberAssets()
        applyTitle(props.initialPage)
        createRoot(el).render(<App {...props} />)
    },
    progress: {
        color: '#3b82f6',
    },
})
