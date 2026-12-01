// DEFAULT
import { createApp, h } from 'vue';
import { createInertiaApp, router } from '@inertiajs/vue3';
import { ZiggyVue, route } from 'ziggy-js';

// LIBS

// DERECTIVES | HELPERS | RESET
import * as directives from './directives';
import './helpers';
import './reset';

// STYLE
import '../css/app.css';
import '../sass/app.sass';

globalThis.router = router;
globalThis.route  = route;

createInertiaApp({
    resolve: name => {
        const pages = import.meta.glob('../views/pages/**/*.vue', {
            eager: true,
        });

        return pages[`../views/pages/${name}.vue`];
    },

    setup({ el, App, props, plugin }) {
        const app = createApp({
            render: () => h(App, props),
        })

        app.use(plugin)
        app.use(ZiggyVue)
        app.directive("outsideClick", directives.outsideClick)
        app.mount(el);
    },
});
