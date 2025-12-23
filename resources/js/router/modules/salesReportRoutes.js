// import SalesReportComponent from "../../components/admin/salesReport/SalesReportComponent.vue";
// import SalesReportListComponent from "../../components/admin/salesReport/SalesReportListComponent.vue";
export default [
    {
        path: "/admin/sales-report",
        component: () => import("../../components/admin/salesReport/SalesReportComponent.vue"),
        name: "admin.sales-report",
        redirect: { name: "admin.sales-report.list" },
        meta: {
            isFrontend: false,
            auth: true,
            permissionUrl: "sales-report",
            breadcrumb: "sales_report",
        },
        children: [
            {
                path: "",
                component: () => import("../../components/admin/salesReport/SalesReportListComponent.vue"),
                name: "admin.sales-report.list",
                meta: {
                    isFrontend: false,
                    auth: true,
                    permissionUrl: "sales-report",
                    breadcrumb: "",
                },
            },
        ],
    },
];
