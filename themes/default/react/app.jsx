import { createInertiaApp, router } from '@inertiajs/react'
import { createRoot } from 'react-dom/client'
import { rememberRoutes } from '@mucrm/route'
import PublicLayout from './layouts/Public'
import './app.css'

router.on('navigate', (event) => {
    rememberRoutes(event.detail.page.props)
})

const pages = import.meta.glob('./pages/**/*.{jsx,tsx}')
const overrides = import.meta.glob('./modules/**/*.{jsx,tsx}')
const plugins = import.meta.glob('../../../app/modules/*/views/react/**/*.{jsx,tsx}')

function pick(map, keys) {
    return keys.map((key) => map[key]).find(Boolean) ?? null
}

createInertiaApp({
    title: (title) => (title ? `${title} · MUCRM` : 'MUCRM'),
    resolve: (name) => {
        const [plugin, ...rest] = name.split('/')
        const leaf = rest.join('/')
        const page = pick(pages, [`./pages/${name}.jsx`, `./pages/${name}.tsx`])
            ?? (leaf ? pick(overrides, [`./modules/${plugin}/${leaf}.jsx`, `./modules/${plugin}/${leaf}.tsx`]) : null)
            ?? (leaf ? pick(plugins, [
                `../../../app/modules/${plugin}/views/react/${leaf}.jsx`,
                `../../../app/modules/${plugin}/views/react/${leaf}.tsx`,
            ]) : null)

        if (!page) {
            throw new Error(`Página Inertia não encontrada neste tema: ${name}`)
        }

        return page().then((module) => {
            const component = module.default
            const assigned = component.layout

            if (assigned === undefined) {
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
        createRoot(el).render(<App {...props} />)
    },
    progress: {
        color: '#3b82f6',
    },
})
