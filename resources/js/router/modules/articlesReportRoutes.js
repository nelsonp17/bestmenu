// import ArticlesReportComponent from "../../components/admin/articlesReport/ArticlesReportComponent.vue";
// import ArticlesReportListComponent from "../../components/admin/articlesReport/ArticlesReportListComponent.vue";
export default [
    {
        path: "/admin/articles-report",
        component: () => import("../../components/admin/articlesReport/ArticlesReportComponent.vue"),
        name: "admin.articles-report",
        redirect: { name: "admin.articles-report.list" },
        meta: {
            isFrontend: false,
            auth: true,
            permissionUrl: "articles-report",
            breadcrumb: "articles_report",
        },
        children: [
            {
                path: "",
                component: () => import("../../components/admin/articlesReport/ArticlesReportListComponent.vue"),
                name: "admin.articles-report.list",
                meta: {
                    isFrontend: false,
                    auth: true,
                    permissionUrl: "articles-report",
                    breadcrumb: "",
                },
            },
        ],
    },
];
