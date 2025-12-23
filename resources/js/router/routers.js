import { createRouter, createWebHashHistory } from "vue-router";
import ENV from "../config/env";

// Rutas base definidas explícitamente
const baseRoutes = [
    {
        path: "/",
        redirect: { name: "auth.login" },
        name: "root",
    },
    {
        path: "/:pathMatch(.*)*",
        name: "route.notFound",
        component: () => import("../components/frontend/otherPage/NotFoundComponent.vue"),
        meta: {
            isFrontend: true,
        },
    },
    {
        path: "/exception",
        name: "route.exception",
        component: () => import("../components/frontend/otherPage/ExceptionComponent.vue"),
    },
    {
        path: "/admin/dashboard",
        name: "admin.dashboard",
        component: () => import("../components/admin/dashboard/DashboardComponent.vue"),
        meta: {
            isFrontend: false,
            auth: true,
            permissionUrl: "dashboard",
            breadcrumb: "dashboard",
        },
    }
];

// Definir los módulos de rutas
const moduleImports = {
    subscription: () => import("./modules/subscriptionRoutes"),
    auth: () => import("./modules/authRoutes"),
    menu: () => import("./modules/menuFoodRoutes"),
    // settings: () => import("./modules/settingRoutes"),
    admin: () => import("./modules/administrationRoutes"),
    administrator: () => import("./modules/administratorRoutes"),
    // menuFoodsReport: () => import("./modules/menuFoodsReportRoutes"),
    profile: () => import("./modules/profileRoutes"),
    offer: () => import("./modules/offerRoutes"),
    item: () => import("./modules/itemRoutes"),
    customer: () => import("./modules/customerRoutes"),
    employee: () => import("./modules/employeeRoutes"),
    salesReport: () => import("./modules/salesReportRoutes"),
    articlesReport: () => import("./modules/articlesReportRoutes"),
    // pos: () => import("./modules/posRoutes"),
    // posOrder: () => import("./modules/posOrderRoutes"),
    creditBalanceReport: () => import("./modules/creditBalanceReportRoutes"),
    tableOrder: () => import("./modules/tableOrderRoutes"),
    adminTableOrder: () => import("./modules/adminTableOrderRoutes"),
    diningTable: () => import("./modules/diningTableRoutes"),
    stools: () => import("./modules/stoolsRoutes"),

    menuFood: () => import("./modules/menuFoodRoutes"),
    kitchen: () => import("./modules/kitchenRoutes"),
    reserves: () => import("./modules/reservesRoutes"),
    foorOrders: () => import("./modules/foorOrdersRoutes"),
    user: {
        profile: () => import("./modules/user/profile"),
        routes: () => import("./modules/user/userRoutes"),
        restaurant: () => import("./modules/user/restaurantRoutes"),
        main: () => import("./modules/user/mainRoutes"),
        cart: () => import("./modules/user/cartRoutes"),
        menu: () => import("./modules/user/menuRoutes"),
    }
};

// Función para cargar y validar las rutas
const loadRoutes = async () => {
    try {
        // Cargar módulos principales
        const mainModules = await Promise.all(
            Object.entries(moduleImports).map(async ([key, value]) => {
                if (typeof value === 'function') {
                    return value();
                } else if (typeof value === 'object') {
                    // Cargar submódulos
                    const subModules = await Promise.all(
                        Object.values(value).map(importFn => importFn())
                    );
                    return subModules;
                }
            })
        );

        // Aplanar y filtrar las rutas
        const moduleRoutes = mainModules
            .flat(2) // Aplanar array anidado
            .map(module => module?.default)
            .filter(Array.isArray)
            .flat();

        // Validar cada ruta
        const validRoutes = [...baseRoutes, ...moduleRoutes].filter(route => {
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
        // console.log('Rutas cargadas:', validRoutes);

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

        // No usar stores aquí - aplicar permisos después de que Pinia esté disponible
        // Por ahora, usar las rutas sin procesar por permisos
        const processedRoutes = routes;

        // Crear el router con las rutas validadas
        const router = createRouter({
            history: createWebHashHistory(ENV.API_URL),
            routes: processedRoutes,
            linkActiveClass: "active",
        });

        // Configurar navegación - los stores se usarán dentro del guard
        router.beforeEach(async (to, from, next) => {
            try {
                // Importar dinámicamente el store solo cuando sea necesario
                const { useAuthStore } = await import('../stores/auth');
                const authStore = useAuthStore();

                const isAuthenticated = authStore.authStatus;

                if (to.meta?.auth && !isAuthenticated) {
                    return next({ name: "auth.login" });
                }

                if (to.name === "auth.login" && isAuthenticated) {
                    return next({ name: "admin.dashboard" });
                }

                if (to.meta?.auth && !to.meta.isFrontend && to.meta.access === false) {
                    return next({ name: "route.exception" });
                }

                next();
            } catch (error) {
                console.error('Error en navigation guard:', error);
                next();
            }
        });

        return router;
    } catch (error) {
        console.error('Error al crear el router:', error);
        throw error;
    }
};

export default createAppRouter;
