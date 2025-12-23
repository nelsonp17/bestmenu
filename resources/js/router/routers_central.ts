import { createRouter, createWebHashHistory, RouteRecordRaw } from 'vue-router';
import ENV from '../config/env';
import { useAuthStore } from '@/stores/central/auth'; // Asegúrate de que la ruta sea correcta

// Rutas base definidas explícitamente
const baseRoutes: RouteRecordRaw[] = [
    {
        path: '/',
        redirect: { name: 'auth.login' },
        name: 'root',
    },
    {
        path: '/:pathMatch(.*)*',
        name: 'route.notFound',
        component: () => import('../components/frontend/otherPage/NotFoundComponent.vue'),
        meta: {
            isFrontend: true,
        },
    },
    {
        path: '/exception',
        name: 'route.exception',
        component: () => import('../components/frontend/otherPage/ExceptionComponent.vue'),
    },
    {
        path: '/pages/:pageName',
        name: 'route.page',
        component: () => import('../components/frontend/otherPage/PageComponent.vue'),
        meta: {
            isFrontend: true,
        },
    }
    
];

// Definir los módulos de rutas
const moduleImports: Record<string, () => Promise<any>> = {
    auth: () => import('./modules_central/authRoutes'),
    dashboard: () => import('./modules_central/dashboardRoutes'),
};

// Función para cargar y validar las rutas
const loadRoutes = async (): Promise<RouteRecordRaw[]> => {
    try {
        // Cargar módulos principales
        const mainModules = await Promise.all(
            Object.entries(moduleImports).map(async ([key, value]) => {
                if (typeof value === 'function') {
                    return value();
                } else if (typeof value === 'object') {
                    // Cargar submódulos
                    const subModules = await Promise.all(
                        (Object.values(value) as (() => Promise<any>)[]).map((importFn) => importFn())
                    );
                    return subModules;
                }
            })
        );

        // Aplanar y filtrar las rutas
        const moduleRoutes: RouteRecordRaw[] = mainModules
            .flat(2)
            .map((module: any) => module?.default)
            .filter((route): route is RouteRecordRaw[] => Array.isArray(route))
            .flat();

        // Validar cada ruta
        const validRoutes: RouteRecordRaw[] = [...baseRoutes, ...moduleRoutes].filter((route): route is RouteRecordRaw => {
            if (!route || typeof route !== 'object') {
                console.warn('Ruta inválida encontrada:', route);
                return false;
            }
            if (!route.path) {
                console.warn('Ruta sin path encontrada:', route);
                return false;
            }
            if (route.component && typeof route.component !== 'function' && typeof route.component !== 'object') {
                console.warn('Componente de ruta inválido:', route);
                return false;
            }
            return true;
        });

        // Logging para debug
        console.log('Rutas cargadas:', validRoutes);

        return validRoutes;
    } catch (error) {
        console.error('Error al cargar las rutas:', error);
        return baseRoutes;
    }
};

// Crear y configurar el router
const createAppRouter = async () => {
    try {
        // Cargar y validar rutas
        const routes = await loadRoutes();

        // Crear el router con las rutas validadas
        const router = createRouter({
            history: createWebHashHistory(ENV.API_URL),
            routes: routes,
            linkActiveClass: 'active',
        });

        // Configurar navegación
        router.beforeEach((to, from, next) => {
            const authStore = useAuthStore();
            const isAuthenticated = authStore.authStatus;

            if (to.meta?.auth && !isAuthenticated) {
                return next({ name: 'auth.login' });
            }

            if (to.name === 'auth.login' && isAuthenticated) {
                return next({ name: 'dashboard' });
            }

            if (to.meta?.auth && !to.meta.isFrontend && to.meta.access === false) {
                return next({ name: 'route.exception' });
            }

            next();
        });

        return router;
    } catch (error) {
        console.error('Error al crear el router:', error);
        throw error;
    }
};

export default createAppRouter;