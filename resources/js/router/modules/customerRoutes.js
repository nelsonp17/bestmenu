export default [
  {
    path: "/admin/customers",
    component: () =>
      import("../../components/admin/customers/CustomerComponent.vue"),
    name: "admin.customers",
    redirect: { name: "admin.customers.list" },
    meta: {
      isFrontend: false,
      auth: true,
      permissionUrl: "customers",
      breadcrumb: "customers",
    },
    children: [
      {
        path: "",
        component: () =>
          import("../../components/admin/customers/CustomerListComponent.vue"),
        name: "admin.customers.list",
        meta: {
          isFrontend: false,
          auth: true,
          permissionUrl: "customers",
          breadcrumb: "",
        },
      },
      {
        path: "show/:id/:orderId",
        component: () =>
          import(
            "../../components/admin/customers/CustomerOrderDetailsComponent.vue"
          ),
        name: "admin.customers.order.details",
        meta: {
          isFrontend: false,
          auth: true,
          permissionUrl: "customers",
          breadcrumb: "order_details",
        },
      },
    ],
  },
];
