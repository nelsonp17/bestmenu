// import EmployeeComponent from "../../components/admin/employees/EmployeeComponent.vue";
// import EmployeeListComponent from "../../components/admin/employees/EmployeeListComponent.vue";
// import EmployeeShowComponent from "../../components/admin/employees/EmployeeShowComponent.vue";
// import EmployeeOrderDetailsComponent from "../../components/admin/employees/EmployeeOrderDetailsComponent.vue";

export default [
    // Ruta de redirección para mantener compatibilidad con la URL de la base de datos
    {
        path: "/admin/users",
        redirect: "/admin/employees"
    },
    {
        path: "/admin/employees",
        component: () => import("../../components/admin/employees/EmployeeComponent.vue"),
        name: "admin.employees",
        redirect: {name: "admin.employees.list"},
        meta: {
            isFrontend: false,
            auth: true,
            permissionUrl: "employees",
            breadcrumb: "employees",
        },
        children: [
            {
                path: "",
                component: () => import("../../components/admin/employees/EmployeeListComponent.vue"),
                name: "admin.employees.list",
                meta: {
                    isFrontend: false,
                    auth: true,
                    permissionUrl: "employees",
                    breadcrumb: "",
                },
            },
            {
                path: "show/:id",
                component: () => import("../../components/admin/employees/EmployeeShowComponent.vue"),
                name: "admin.employees.show",
                meta: {
                    isFrontend: false,
                    auth: true,
                    permissionUrl: "employees",
                    breadcrumb: "view",
                },
            },
            {
                path: "show/:id/:orderId",
                component: () => import("../../components/admin/employees/EmployeeOrderDetailsComponent.vue"),
                name: "admin.employees.order.details",
                meta: {
                    isFrontend: false,
                    auth: true,
                    permissionUrl: "employees",
                    breadcrumb: "order_details",
                },
            },
        ],
    },
];
