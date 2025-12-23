

export default [
  {
    path: "/admin/stools",
    component: () =>
      import("../../components/admin/stools/StoolsComponent.vue"),
    name: "admin.stools",
    redirect: { name: "admin.stools.list" },
    meta: {
      isFrontend: false,
      auth: true,
      permissionUrl: "settings",
      breadcrumb: "stools",
    },
    children: [
      {
        path: "list",
        component: () =>
          import("../../components/admin/stools/StoolsListComponent.vue"),
        name: "admin.stools.list",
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
          import("../../components/admin/stools/StoolsQRComponent.vue"),
        name: "admin.stools.qr",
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
          import("../../components/admin/stools/StoolsViewComponent.vue"),
        name: "admin.stools.view",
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
