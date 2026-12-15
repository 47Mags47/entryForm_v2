// DEFAULT
import { createApp, h } from 'vue'
import { createInertiaApp, router } from '@inertiajs/vue3'
import { ZiggyVue, route } from 'ziggy-js'
import { createPinia } from 'pinia'

// JS
import * as directives from './directives'
import './helpers';
import './reset';
import './other';

// VUE
import { MainLayout }     from '@layouts'
import { LoadingOverlay } from '@components'

// CSS
import '../css/app.css'
import '../sass/app.sass'

globalThis.router = router
globalThis.route  = route

const pinia = createPinia()

createInertiaApp({
    resolve: name => {
        const pages = import.meta.glob('../views/pages/**/*.vue', {
            eager: true,
        });

        const page = pages[`../views/pages/${name}.vue`];
        page.default.layout ??= MainLayout;

        return page;
    },

    setup({ el, App, props, plugin }) {
        const app = createApp({
            render: () => [
                h(App, props),
                h(LoadingOverlay)
            ]
        })

        app.use(plugin)
        app.use(ZiggyVue)
        app.use(pinia)
        app.directive('tooltip',      directives.tooltip)
        app.directive("outsideClick", directives.outsideClick)
        app.mount(el);
    },
});
