//import PageRestaurant from "../../../components/user/pages/PageRestaurant.vue";

export default [
    {
        path: "/restaurants",
        name: "restaurants",
        component: () => import("../../../components/user/pages/PageRestaurant.vue"),
        meta: {
            isTableMobile: true,
            auth: false,
        },
    },
];
