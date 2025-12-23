/**
 * First we will load all of this project's JavaScript dependencies which
 * includes Vue and other libraries. It is a great starting point when
 * building robust, powerful web applications using Vue and Laravel.
 */
import { createApp } from "vue";
import DefaultComponent from "./components/DefaultComponent.vue";
import createAppRouter from "./router/routers"; // This will be assigned to a global router variable
import axios from "axios";
import i18n from "./i18n";
import Toast from "vue-toastification";
import "vue-toastification/dist/index.css";
import VueSimpleAlert from "vue3-simple-alert";
// import VueNextSelect from "vue-next-select";
// import "vue-next-select/dist/index.css";
import ENV from "./config/env";
import { AxiosError } from "axios"; // Import AxiosError
import "sweetalert2/dist/sweetalert2.min.css";
import VueValidatePlugin from "./includes/validation";
import print from "vue3-print-nb";
import { createPinia } from "pinia";
import piniaPluginPersistedstate from "pinia-plugin-persistedstate";
import LoaderComponent from './components/loader/loaderComponent.vue';

// Importar definiciones de stores aquí
import { useAuthStore } from './stores/auth';
import { useGlobalStateStore } from './stores/frontend/globalState';

import PrimeVue from "primevue/config";
import Aura from "@primevue/themes/aura";
import Tooltip from 'primevue/tooltip';
import "primeicons/primeicons.css";
import "../css/primeVue.css";

// import { OhVueIcon, addIcons } from "oh-vue-icons";

// import {
//     MdClouddownloadOutlined,
//     HiEye,
//     HiEyeOff,
//     OiHeart,
//     OiHeartFill,
//     BiQrCodeScan,
//     MdQrcodescannerOutlined,
//     BiQrCode,
//     IoLocationSharp,
//     OiSearch,
//     GiKnifeFork,
// } from "oh-vue-icons/icons";

// addIcons(
//     MdClouddownloadOutlined,
//     HiEye,
//     HiEyeOff,
//     OiHeart,
//     OiHeartFill,
//     BiQrCodeScan,
//     BiQrCode,
//     MdQrcodescannerOutlined,
//     IoLocationSharp,
//     OiSearch,
//     GiKnifeFork,
// );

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

    /* Start focus directive */
    const vFocus = {
        inserted: function (el) {
            el.focus();
        },
    };
    /* End focus directive */

    // Crear la aplicación Vue y Pinia PRIMERO
    // Variable para almacenar la referencia del router, accesible globalmente en este módulo
    let router;

    const app = createApp({});
    const pinia = createPinia();
    app.component('LoaderComponent', LoaderComponent); // Registro global

    // Deshabilitar mensajes de desarrollo de Pinia
    if (import.meta.env.MODE === 'development') {
        // Silenciar logs de Pinia en desarrollo
        const originalConsoleLog = console.log;
        console.log = (...args) => {
            // Filtrar mensajes específicos de Pinia
            const message = args[0];
            if (message && typeof message === 'string') {
                // Filtrar todos los mensajes relacionados con stores de Pinia
                if (message.includes('store installed') ||
                    message.includes('🍍') ||
                    message.includes('Pinia')) {
                    return;
                }
            }
            originalConsoleLog.apply(console, args);
        };
    }

    // Configurar el plugin de persistencia
    pinia.use(piniaPluginPersistedstate);

    // Montar Pinia ANTES de cualquier otra cosa que use stores
    app.use(pinia);

    // Ahora que Pinia está disponible, podemos configurar axios y crear el router
    /* Start axios code*/
    const API_URL = location.origin;
    const API_KEY = ENV.API_KEY;

    axios.defaults.baseURL = API_URL + "/api";

    // Configurar interceptores de axios después de que Pinia esté disponible
    axios.interceptors.request.use(
        (config) => {
            try {
                const authStore = useAuthStore(pinia); // Usar la instancia de pinia
                const globalStateStore = useGlobalStateStore(pinia); // Usar la instancia de pinia

                config.headers["x-api-key"] = API_KEY;

                const token = authStore.authToken;
                const language = globalStateStore.lists?.language_code;

                if (token) {
                    config.headers["Authorization"] = `Bearer ${token}`;
                }

                // --- NUEVA LÓGICA: Proteger rutas si no hay token ---
                const protectedRoutesPrefixes = ['/admin/', '/dashboard/']; // Rutas que requieren autenticación
                const isProtectedRoute = protectedRoutesPrefixes.some(prefix => config.url.startsWith(prefix));

                if (isProtectedRoute && !token) {
                    // Si es una ruta protegida y no hay token, rechazar la solicitud y redirigir
                    if (router) { // Asegurarse de que el router ya esté inicializado
                        authStore.authLogout(); // Limpiar el estado de autenticación
                        router.push({ name: "auth.login" }); // Redirigir a la página de login
                    }
                    return Promise.reject(new AxiosError('Acceso no autorizado: Token de autenticación faltante.', 'ERR_UNAUTHORIZED_ACCESS', config));
                }

                config.headers["x-localization"] = language;
            } catch (error) {
                console.warn('Error al acceder a stores en axios interceptor:', error);
                config.headers["x-api-key"] = API_KEY;
            }

            return config;
        },
        (error) => Promise.reject(error),
    );

    axios.interceptors.response.use((response) => response, (error) => {
        if (error.response && error.response.status === 401) {
            try {
                const authStore = useAuthStore(pinia); // Usar la instancia de pinia

                // Redirigir al usuario SOLO si NO está en la ruta de login
                if (router && router.currentRoute.value.name !== 'auth.login') {
                    authStore.authLogout();
                    router.push({ name: "auth.login" });
                }
            } catch (err) {
                console.warn('Error al manejar respuesta 401:', err);
            }
        }
        return Promise.reject(error);
    });

    axios.interceptors.response.use((response) => response, (error) => {
        if (error.response && error.response.status === 419 && error.response.data?.message === "CSRF token mismatch.") {
            location.reload();
        }
        return Promise.reject(error);
    });

    /* End axios code */

    // Crear el router DESPUÉS de que Pinia esté montado
    router = await createAppRouter();

    // Configurar la aplicación
    app.directive("focus", vFocus);
    app.component("default-component", DefaultComponent);
    // app.component("vue-select", VueNextSelect);

    app.use(router);
    app.use(VueSimpleAlert);
    app.use(Toast, options);
    app.use(i18n);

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
    app.use(print);
    app.directive('tooltip', Tooltip);

    // app.component("v-icon", OhVueIcon);

    // Cierre de sesión automático
    window.addEventListener("storage", (event) => {
        try {
            const authStore = useAuthStore(pinia); // Usar la instancia de pinia

            // pinia-plugin-persistedstate por defecto usa el ID del store como clave.
            const authStoreId = authStore.$id;

            if (event.key === authStoreId && event.newValue) {
                const newAuthState = JSON.parse(event.newValue);
                const newAuthStatus = newAuthState.authStatus;

                if (!newAuthStatus && authStore.authStatus && router.currentRoute.value.name !== 'auth.login') {
                    authStore.authLogout();
                    router.push({ name: "auth.login" });
                }
            }
        } catch (error) {
            console.warn('Error en storage event listener:', error);
        }
    });

    app.mount("#app");
}

// Iniciar la aplicación
initializeApp().catch(error => {
    console.error('Error al inicializar la aplicación:', error);
});
