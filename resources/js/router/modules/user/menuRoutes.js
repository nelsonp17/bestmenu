//import PageMenu from "../../../components/user/pages/PageMenu.vue";

export default [
    {
        path: "/menus",
        component: () => import("../../../components/user/pages/PageMenu.vue"),
        name: "table.menu.table",
        meta: {
            isTableMobile: true,
            auth: false,
        },
    },
];
