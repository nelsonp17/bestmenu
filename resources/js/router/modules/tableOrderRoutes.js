//import SearchItemComponent from "../../components/table/search/SearchItemComponent.vue";
//import PageComponent from "../../components/table/page/PageComponent.vue";
//import CheckoutComponent from "../../components/table/checkout/CheckoutComponent.vue";
//import OrderDetailsComponent from "../../components/table/order/OrderDetailsComponent.vue";

// import PageAboutUs from "../../components/user/pages/info/PageAboutUs.vue";
// import PageContactUs from "../../components/user/pages/info/PageContactUs.vue";
// import PageCookiesPolicy from "../../components/user/pages/info/PageCookiesPolicy.vue";

export default [
    {
        path: "/search",
        component: () => import("../../components/table/search/SearchItemComponent.vue"),
        name: "table.search",
        meta: {
            isTable: true,
            auth: false,
        },
    },
    {
        path: "/page",
        component: () => import("../../components/table/page/PageComponent.vue"),
        name: "table.page",
        meta: {
            isTable: true,
            auth: false,
        },
    },
    {
        path: "/checkout",
        component: () => import("../../components/table/checkout/CheckoutComponent.vue"),
        name: "table.checkout",
        meta: {
            isTable: true,
            auth: false,
        },
    },
    {
        path: "/table-order",
        component: () => import("../../components/table/order/OrderDetailsComponent.vue"),
        name: "table.tableOrder.details",
        meta: {
            isTable: true,
            auth: false,
        },
    },
    {
        path: "/contact-us",
        component: () => import("../../components/user/pages/info/PageContactUs.vue"),
        name: "contact-us",
        meta: {
            isTable: true,
            auth: false,
        },
    },
    {
        path: "/about-us",
        component: () => import("../../components/user/pages/info/PageAboutUs.vue"),
        name: "about-us",
        meta: {
            isTable: true,
            auth: false,
        },
    },
    {
        path: "/cookies-policy",
        component: () => import("../../components/user/pages/info/PageCookiesPolicy.vue"),
        name: "cookies-policy",
        meta: {
            isTable: true,
            auth: false,
        },
    },
];
