/**
 * First we will load all of this project's JavaScript dependencies which
 * includes Vue and other libraries. It is a great starting point when
 * building robust, powerful web applications using Vue and Laravel.
 */
import {createApp} from 'vue';
import DefaultComponent from "./components/DefaultComponent";
import router from './router';
import store from './store';
import axios from 'axios';
import i18n from "./i18n";
import Toast from "vue-toastification";
import "vue-toastification/dist/index.css";
import VueSimpleAlert from "vue3-simple-alert";
import VueNextSelect from 'vue-next-select';
import 'vue-next-select/dist/index.css';
import ENV from './config/env';
import Aura from '@primeuix/themes/aura';
import VueHtmlToPaper from 'vue-html-to-paper';
import PrimeVue from 'primevue/config';
import {AutoComplete} from "primevue";
import '../css/custom.css';

const options = {
    timeout: 2000,
    closeOnClick: true,
    pauseOnFocusLoss: true,
    pauseOnHover: true,
    draggable: true,
    draggablePercent: 0.6,
    showCloseButtonOnHover: false,
    hideProgressBar: false,
    closeButton: "button",
    icon: true,
    rtl: false
};
/* End tooltip alert code */


/* Start axios code*/
const API_URL = ENV.API_URL;
const API_KEY = ENV.API_KEY;

axios.defaults.baseURL = API_URL + '/api';
axios.interceptors.request.use(
    config => {
        config.headers['x-api-key'] = API_KEY;
        if (localStorage.getItem('vuex')) {
            const vuex = JSON.parse(localStorage.getItem('vuex'));
            const token = vuex.auth.authToken;
            const language = vuex.globalState.lists.language_code;
            config.headers['Authorization'] = token ? `Bearer ${token}` : '';
            config.headers['x-localization'] = language;
        }
        return config;
    },
    error => Promise.reject(error),
);
axios.interceptors.response.use(
    response => {
        return response;
    },
    async error => {
        if (error.response) {
            if (error.response.status === 401) {
                store.commit('authLogout');
                localStorage.removeItem('vuex');
                await router.push('/login');
            } else if (error.response.status === 402) {
                await router.push('/admin/subscriptions/create');
            } else if (error.response.status === 500) {
                console.error("Server error! Please try again later.");
            }
        } else if (error.request) {
            console.error("No response received from server.");
        } else {
            console.error("Request error:", error.message);
        }
        return Promise.reject(error);
    }
);
// Navigation guard
router.beforeEach((to, from, next) => {
    const isAuthenticated = store.getters['auth/isAuthenticated']; // Adjust based on your store
    if (to.path === '/login' && isAuthenticated) {
        next('/dashboard'); // or wherever you redirect logged-in users
    } else {
        next();
    }
});
/* End axios code */

const app = createApp({});
app.component('default-component', DefaultComponent);
app.component('vue-select', VueNextSelect)
app.use(router)
app.use(store)
app.use(VueSimpleAlert)
app.use(Toast, options)
app.use(i18n)
// app.use(PrimeVue, {
//     theme: {
//         preset: Aura
//     }
// });
app.use(PrimeVue, {
    theme: {
        preset: Aura,
        options: {
            darkModeSelector: '.my-app-dark'
        }
    }
});
app.component('AutoComplete', AutoComplete)
app.use(VueHtmlToPaper);
app.mount('#app');
