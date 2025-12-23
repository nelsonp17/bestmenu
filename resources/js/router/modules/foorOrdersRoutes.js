//import FoorOrdersComponent from "../../components/admin/foodOrders/FoorOrdersComponent.vue";

export default [
    {
        path: "/admin/food-orders",
        component: () => import("../../components/admin/foodOrders/FoorOrdersComponent.vue"),
        name: "admin.foodOrders",
        meta: {
            isFrontend: false,
            auth: true,
            permissionUrl: "kitchen",
        },
    },
];
