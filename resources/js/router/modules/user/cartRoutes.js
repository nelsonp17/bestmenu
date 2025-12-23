//import PageCart from "../../../components/user/pages/PageCart.vue";

export default [
    {
        path: "/carts",
        name: "cart",
        component: () => import("../../../components/user/pages/PageCart.vue"),
        meta: {
            isTableMobile: true,
            auth: false,
        },
    },
];
