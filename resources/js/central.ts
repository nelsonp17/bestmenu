/**
 * First we will load all of this project's JavaScript dependencies which
 * includes Vue and other libraries. It is a great starting point when
 * building robust, powerful web applications using Vue and Laravel.
 */
import { createApp } from 'vue/dist/vue.esm-bundler';
// import { createApp } from 'vue';
import DefaultComponent from "./components_central/DefaultComponent.vue";
import createAppRouter from "./router/routers_central"; // Asumo que este router no depende de Vuex directamente para su creación
import axios from "axios";
import i18n from "./i18n";
import Toast from "vue-toastification";
import "vue-toastification/dist/index.css";
import VueSimpleAlert from "vue3-simple-alert";
import ENV from "./config/env";
import "sweetalert2/dist/sweetalert2.min.css";
import VueValidatePlugin from "./includes/validation";
import { createPinia } from "pinia";

import PrimeVue from "primevue/config";
import Aura from "@primevue/themes/aura";
import "primeicons/primeicons.css";
import "../css/primeVue.css";
import piniaPluginPersistedstate from 'pinia-plugin-persistedstate'
import ToastService from 'primevue/toastservice';
import { useAuthStore } from '@/stores/central/auth';
import { useGlobalStore } from '@/stores/central/global';
import ConfirmationService from 'primevue/confirmationservice';
import Tooltip from 'primevue/tooltip';



// Función asíncrona para inicializar la aplicación
async function initializeApp(){
    /* Start tooltip alert code */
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
        rtl: false,
    };
    /* End tooltip alert code */

    /* Start axios code*/
    // const API_URL = ENV.API_URL;
    const API_URL = location.origin;
    const API_KEY = ENV.API_KEY;

    axios.defaults.baseURL = API_URL + "/api";
    axios.interceptors.request.use(
        (config) => {
            config.headers["x-api-key"] = API_KEY;

            const authStore = useAuthStore();
            const globalStore = useGlobalStore();

            const token = authStore.authToken;
            const language = globalStore.lists.language_code;

            config.headers["Authorization"] = token ? `Bearer ${token}` : "";
            config.headers["x-localization"] = language;

            return config;
        },
        (error) => Promise.reject(error),
    );

    axios.interceptors.response.use((response) => response, (error) => {
        if (error.response && error.response.status === 401) {
            const authStore = useAuthStore();
            // Manejar error 401
            console.error('Error de autenticación');
            // Redirigir al usuario SOLO si NO está en la ruta de login
            if (router.currentRoute.value.name !== 'auth.login') {
                // Anteriormente: store.commit("auth/authLogout");
                authStore.authLogout(); // Asumiendo que tienes una acción authLogout en tu authStore
                router.push({ name: "auth.login" });
            }
        }
        return Promise.reject(error);
    });
    axios.interceptors.response.use((response) => response, (error) => {
        if (error.response.data.message == "Unauthorized action.") {
            const authStore = useAuthStore();
            authStore.refreshToken({ token: authStore.authToken }).then((res) => {
                console.log(res)
            });
            //console.log(error);
            //console.error('Refresh token');

        }
        return Promise.reject(error);
    });

    /* End axios code */

    /* Start focus directive */
    const vFocus = {
        mounted: function (el: { focus: () => void; }) {
            el.focus();
        },
    };
    /* End focus directive */

    const app = createApp({});
    const pinia = createPinia();
    const router = await createAppRouter();
    pinia.use(piniaPluginPersistedstate)

    app.directive("focus", vFocus);
    app.component("default-component", DefaultComponent);
    app.use(router);

    app.use(VueSimpleAlert, {});
    app.use(Toast, options);
    app.use(i18n);
    app.use(ToastService);
    app.use(ConfirmationService)
    // register as global component
    app.use(PrimeVue, {
        // Default theme configuration
        theme: {
            preset: Aura,
            options: {
                prefix: "p",
                darkModeSelector: false,
                cssLayer: false,
            },
        },
    });
    app.use(VueValidatePlugin);
    app.directive('tooltip', Tooltip);

    // app.component("v-icon", OhVueIcon);

    app.use(pinia);

    // Cierre de sesión automático
    window.addEventListener("storage", (event) => {
        // pinia-plugin-persistedstate por defecto usa el ID del store como clave.
        // Asumiendo que el ID de tu authStore es 'auth'.
        const authStoreId = useAuthStore().$id; // Obtiene dinámicamente el ID del store

        if (event.key === authStoreId && event.newValue) {
            const authStore = useAuthStore();
            const newAuthState = JSON.parse(event.newValue);
            // Asume que 'authStatus' es una propiedad en el estado de tu authStore
            const newAuthStatus = newAuthState.authStatus;

            if (!newAuthStatus && authStore.authStatus && router.currentRoute.value.name !== 'auth.login') {
                authStore.authLogout(); // Asumiendo que tienes una acción authLogout
                router.push({ name: "auth.login" });
            }
        }
    });


    app.mount("#app");
}

// Iniciar la aplicación
initializeApp().catch(error => {
    console.error('Error al inicializar la aplicación:', error);
});
