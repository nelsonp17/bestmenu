//import ReserveComponent from "../../components/admin/reserves/ReserveComponent.vue"
//import ReserveShowComponent from "../../components/admin/reserves/ReserveShowComponent.vue"
//import ReserveListComponent from "../../components/admin/reserves/ReserveListComponent.vue"

export default [
    {
        path: "/admin/reserve",
        component: () => import("../../components/admin/reserves/ReserveComponent.vue"),
        name: "admin.reserve",
        redirect: { name: "admin.reserve.index" },
        meta: {
            isFrontend: false,
            auth: true,
            permissionUrl: "menu-foods",
            breadcrumb: "reserves",
        },
        children: [
            {
                path: "",
                component: () => import("../../components/admin/reserves/ReserveListComponent.vue"),
                name: "admin.reserve.index",
                meta: {
                    isFrontend: false,
                    auth: true,
                    permissionUrl: "menu-foods",
                    breadcrumb: "",
                }
            },
            {
                path: "show/:id",
                component: () => import("../../components/admin/reserves/ReserveShowComponent.vue"),
                name: "admin.reserve.show",
                meta: {
                    isFrontend: false,
                    auth: true,
                    permissionUrl: "menu-foods",
                    breadcrumb: "view",
                },
            },
        ]
    },
];
