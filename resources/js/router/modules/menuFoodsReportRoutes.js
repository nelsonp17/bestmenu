// import MenuFoodsReportComponent from "../../components/admin/menuFoodsReport/MenuFoodsReportComponent.vue";
// import MenuFoodsReportListComponent from "../../components/admin/menuFoodsReport/MenuFoodsReportListComponent.vue";
export default [
    {
        path: "/admin/menu-foods-report",
        component: () => import("../../components/admin/menuFoodsReport/MenuFoodsReportComponent.vue"),
        name: "admin.menu-foods-report",
        redirect: { name: "admin.menu-foods-report.list" },
        meta: {
            isFrontend: false,
            auth: true,
            permissionUrl: "menu-foods-report",
            breadcrumb: "menu_foods_report",
        },
        children: [
            {
                path: "",
                component: () => import("../../components/admin/menuFoodsReport/MenuFoodsReportListComponent.vue"),
                name: "admin.menu-foods-report.list",
                meta: {
                    isFrontend: false,
                    auth: true,
                    permissionUrl: "menu-foods-report",
                    breadcrumb: "",
                },
            },
        ],
    },
];
