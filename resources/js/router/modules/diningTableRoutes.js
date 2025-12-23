

export default [
  {
    path: "/admin/dining-tables",
    component: () =>
      import("../../components/admin/diningTable/DiningTableComponent.vue"),
    name: "admin.diningTable",
    redirect: { name: "admin.diningTable.list" },
    meta: {
      isFrontend: false,
      auth: true,
      permissionUrl: "settings",
      breadcrumb: "dining_tables",
    },
    children: [
      {
        path: "list",
        component: () =>
          import(
            "../../components/admin/diningTable/DiningTableListComponent.vue"
          ),
        name: "admin.diningTable.list",
        meta: {
          isFrontend: false,
          auth: true,
          permissionUrl: "settings",
          breadcrumb: "",
        },
      },
      {
        path: "qr/:id",
        component: () =>
          import(
            "../../components/admin/diningTable/DiningTableQRComponent.vue"
          ),
        name: "admin.diningTable.qr",
        meta: {
          isFrontend: false,
          auth: true,
          permissionUrl: "settings",
          breadcrumb: "qr",
        },
      },
      {
        path: "view/:id",
        component: () =>
          import(
            "../../components/admin/diningTable/DiningTableViewComponent.vue"
          ),
        name: "admin.diningTable.view",
        meta: {
          isFrontend: false,
          auth: true,
          permissionUrl: "settings",
          breadcrumb: "view",
        },
      },
    ],
  },
];
