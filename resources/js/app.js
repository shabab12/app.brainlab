
require('./bootstrap');

import {createApp, h} from 'vue';
import {createInertiaApp} from '@inertiajs/inertia-vue3';
import {InertiaProgress} from '@inertiajs/progress';
import { createStore } from 'vuex'
import 'tw-elements';

import {translations} from './Mixins/translations';

const appName = window.document.getElementsByTagName('title')[0]?.innerText || 'Laravel';

const store = createStore({
    state:{
        test: 'test'
    }
})

createInertiaApp({
    title: (title) => `${title} - ${appName}`,
    resolve: (name) => require(`./Pages/${name}.vue`),
    setup({el, app, props, plugin}) {
        return createApp({
            store: store,
            render: () => h(app, props)
        }).use(store)
            .use(plugin)
            .mixin({methods: {route}})
            .mixin(translations)
            .mount(el);
    },
});

InertiaProgress.init({color: '#4B5563'});
