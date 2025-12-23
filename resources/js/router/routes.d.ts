import 'vue-router';

declare module 'vue-router' {
    interface RouteMeta {
        isFrontend?: boolean;
        auth?: boolean;
        breadcrumb?: string;
        access?: boolean;
    }
}