import { createApp, h } from 'vue'
import { createInertiaApp, Head, Link } from '@inertiajs/vue3'
import '../scss/app.scss'
import AppLayout from './Layouts/AppLayout.vue'

const vEllipsis = {
    mounted(el, binding) {
        el.innerText = el.innerText.substring(0, binding.value.length) + binding.value.symbol
    }
}

createInertiaApp({
    title: (title) => `${title} | Eduscope`,
    resolve: name => {
        const pages = import.meta.glob('./Pages/**/*.vue', { eager: true })
        let page = pages[`./Pages/${name}.vue`]
        page.default.layout = page.default.layout || AppLayout
        return page
    },
    setup({ el, App, props, plugin }) {
        createApp({ render: () => h(App, props) })
            .use(plugin)
            .component('Head', Head)
            .component('Link', Link)
            .directive('Ellipsis', vEllipsis)
            .mount(el)
    }
})
