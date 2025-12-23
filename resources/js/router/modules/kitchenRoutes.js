//import KitchenComponent from "../../components/admin/kitchen/KitchenComponent.vue";

export default [
    {
        path: "/admin/kitchen",
        component: () => import("../../components/admin/kitchen/KitchenComponent.vue"),
        name: "admin.kitchen",
        meta: {
            isFrontend: false,
            auth: true,
            permissionUrl: "pos",
        },
    },
];
