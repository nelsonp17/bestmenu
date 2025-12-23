//import PageMain from "../../../components/user/pages/PageMain.vue";

export default [
    {
        path: "/main",
        name: "main",
        component: () => import("../../../components/user/pages/PageMain.vue"),
        meta: {
            isMain: true,
            isTable: false,
            isTableMobile: false,
            auth: false,
        },
    },
];
