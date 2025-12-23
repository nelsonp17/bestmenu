export default [
  {
    path: "/dashboard",
    component: () =>
      import("@/components_central/dashboard/DashboardComponent.vue"),
    meta: {
      isFrontend: false,
      auth: true,
      breadcrumb: "dashboard",
    },
    children: [
      {
        path: "",
        name: "dashboard",
        component: () =>
          import(
            "@/components_central/components/pages/dashboard/DashboardContentComponent.vue"
          ),
      },
      {
        path: "tenants",
        name: "dashboard.tenants",
        component: () =>
          import(
            "@/components_central/components/pages/multitenant/MultitenantComponent.vue"
          ),
      },
      {
        path: "tenants/:tenantId",
        name: "dashboard.tenants.tenant",
        component: () =>
          import(
            "@/components_central/components/pages/multitenant/MultitenantEditComponent.vue"
          ),
      },
      {
        path: "profile/",
        name: "dashboard.profile",
        component: () =>
          import(
            "@/components_central/components/pages/dashboard/user/UserProfileComponent.vue"
          ),
      },

      {
        path: "change_access/",
        name: "dashboard.change_access",
        component: () =>
          import(
            "@/components_central/components/pages/dashboard/user/UserSecurityComponent.vue"
          ),
      },
      {
        path: "e-mails/",
        name: "dashboard.emails",
        component: () =>
          import(
            "@/components_central/components/pages/emails/EmailComponent.vue"
          ),
      },

      // Usuarios
      {
        path: "users/",
        name: "dashboard.users",
        component: () =>
          import(
            "@/components_central/components/pages/all_users/UsersComponent.vue"
          ),
      },

      // Notificaciones
      {
        path: "notifications/",
        name: "dashboard.notifications",
        component: () =>
          import(
            "@/components_central/components/pages/notifications/NotificationsComponent.vue"
          ),
      },

      // Servicios
      {
        path: "services",
        component: () =>
          import(
            "@/components_central/components/pages/services/ServicesLayoutComponent.vue"
          ),
        children: [
          {
            path: "",
            name: "dashboard.services",
            component: () =>
              import(
                "@/components_central/components/pages/services/ServicesComponent.vue"
              ),
          },
          {
            path: ":serviceId",
            name: "dashboard.services.show",
            component: () =>
              import(
                "@/components_central/components/pages/services/ShowServiceComponent.vue"
              ),
          },
        ],
      },

      // suscripciones
      {
        path: "subscriptions",
        name: "dashboard.subscriptions",
        component: () =>
          import(
            "@/components_central/components/pages/subscriptions/SubscriptionsComponent.vue"
          ),
      },
      // {
      //   path: "subscriptions/:id",
      //   name: "dashboard.subscriptions.show",
      //   component: () =>
      //     import(
      //       "@/components_central/components/pages/subscriptions/SubscriptionShow.vue"
      //     ),
      // },

      // métodos de pagos
      {
        path: "method_payment",
        name: "dashboard.method_payment",
        component: () =>
          import(
            "@/components_central/components/pages/method_payment/PaymentMethodComponent.vue"
          ),
      },

      // clientes
      {
        path: "customers",
        name: "dashboard.customers",
        component: () =>
          import(
            "@/components_central/components/pages/customers/CustomersComponent.vue"
          ),
      },

      // Mobile Versions
      {
        path: "mobile-versions",
        name: "dashboard.mobile-versions",
        component: () =>
          import(
            "@/components_central/components/pages/app_versions/AppVersionsComponent.vue"
          ),
      },
    ],
  },
];
