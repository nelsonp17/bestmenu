// import AdministrationsComponent from "../../components/admin/administration/AdministrationsComponent.vue";
// import CompanyComponent from "../../components/admin/administration/Company/CompanyComponent.vue";
// import SiteComponent from "../../components/admin/administration/Site/SiteComponent.vue";
// import ScheduleComponent from "../../components/admin/administration/Schedule/ScheduleComponent.vue";
// import ReservationScheduleComponent from "../../components/admin/administration/ReservationSchedule/ReservationScheduleComponent.vue";

// // import ItemCategoryListComponent from "../../components/admin/administration/ItemCategory/ItemCategoryComponent.vue";
// // import ItemCategoryComponent from "../../components/admin/administration/ItemCategory/ItemCategoryComponent.vue";
// // import ItemCategoryShowComponent from "../../components/admin/administration/ItemCategory/ItemCategoryShowComponent.vue";
// import ItemAttributeComponent from "../../components/admin/administration/ItemAttribute/ItemAttributeComponent.vue";
// import ItemAttributeListComponent from "../../components/admin/administration/ItemAttribute/ItemAttributeListComponent.vue";
// // import TaxComponent from "../../components/admin/administration/Tax/TaxComponent.vue";
// // import TaxListComponent from "../../components/admin/administration/Tax/TaxListComponent.vue";
// // import PageComponent from "../../components/admin/administration/Page/PageComponent.vue";
// // import PageListComponent from "../../components/admin/administration/Page/PageListComponent.vue";
// // import PageShowComponent from "../../components/admin/administration/Page/PageShowComponent.vue";
// // import LicenseComponent from "../../components/admin/administration/License/LicenseComponent.vue";

// // import RoleComponent from "../../components/admin/administration/Role/RoleComponent.vue";
// // import RoleListComponent from "../../components/admin/administration/Role/RoleListComponent.vue";
// // import RoleShowComponent from "../../components/admin/administration/Role/RoleShowComponent.vue";
// // import ThemeComponent from "../../components/admin/administration/Theme/ThemeComponent.vue";
// import PaymentGatewayComponent from "../../components/admin/administration/PaymentGateway/PaymentGatewayComponent.vue";
// // import SmsGatewayComponent from "../../components/admin/administration/SmsGateway/SmsGatewayComponent.vue";
// import EmailTemplateComponent from "../../components/admin/administration/NotificationAlert/EmailTemplateComponent.vue";
// // import NotificationComponent from "../../components/admin/administration/Notification/NotificationComponent.vue";
// import DaysOffComponent from "../../components/admin/administration/daysOff/DaysOffComponent.vue";
// import ZoneComponent from "../../components/admin/administration/Zone/ZoneComponent.vue";
// import ZoneListComponent from "../../components/admin/administration/Zone/ZoneListComponent.vue";
// import ZoneShowComponent from "../../components/admin/administration/Zone/ZoneShowComponent.vue";

// import BranchCompanyComponent from "../../components/admin/administration/BranchCompany/BranchCompanyComponent.vue";
// import BranchCompanyListComponent from "../../components/admin/administration/BranchCompany/BranchCompanyListComponent.vue";
// import BranchCompanyShowComponent from "../../components/admin/administration/BranchCompany/BranchCompanyShowComponent.vue";

// import LetterSectionsListComponent from "../../components/admin/administration/letterSections/LetterSectionsListComponent.vue";
// import LetterSectionShowComponent from "../../components/admin/administration/letterSections/LetterSectionShowComponent.vue";

// import KitchenComponent from "../../components/admin/administration/Kitchen/KitchenComponent.vue";
// import KitchenShowComponent from "../../components/admin/administration/Kitchen/KitchenShowComponent.vue";

export default [
  {
    path: "/admin/edit-template",
    component: () =>
      import(
        "../../components/admin/administration/NotificationAlert/EmailTemplateComponent.vue"
      ),
    name: "editTemplate",
    meta: {
      isEditTemplate: true,
      auth: true,
      permissionUrl: "administrations",
      breadcrumb: "",
    },
  },
  {
    path: "/admin/administrations",
    component: () =>
      import(
        "../../components/admin/administration/AdministrationsComponent.vue"
      ),
    name: "admin.administrations",
    redirect: { name: "admin.administrations.company" },
    meta: {
      isFrontend: false,
      auth: true,
      permissionUrl: "administrations",
      breadcrumb: "administrations",
    },
    children: [
      {
        path: "role",
        component: () =>
          import(
            "../../components/admin/administration/Role/RoleComponent.vue"
          ),
        name: "admin.administration.role",
        redirect: { name: "admin.administration.role.list" },
        meta: {
          isFrontend: false,
          auth: true,
          permissionUrl: "administration",
          breadcrumb: "role_permissions",
        },
        children: [
          {
            path: "list",
            component: () =>
              import(
                "../../components/admin/administration/Role/RoleListComponent.vue"
              ),
            name: "admin.administration.role.list",
            meta: {
              isFrontend: false,
              auth: true,
              permissionUrl: "administration",
              breadcrumb: "",
            },
          },
          {
            path: "show/:id",
            component: () =>
              import(
                "../../components/admin/administration/Role/RoleShowComponent.vue"
              ),
            name: "admin.administration.role.show",
            meta: {
              isFrontend: false,
              auth: true,
              permissionUrl: "administration",
              breadcrumb: "view",
            },
          },
        ],
      },
      {
        path: "company",
        component: () =>
          import(
            "../../components/admin/administration/Company/CompanyComponent.vue"
          ),
        name: "admin.administrations.company",
        meta: {
          isFrontend: false,
          auth: true,
          permissionUrl: "administrations",
          breadcrumb: "company",
        },
      },
      {
        path: "branches",
        component: () =>
          import(
            "../../components/admin/administration/BranchCompany/BranchCompanyComponent.vue"
          ),
        name: "admin.administrations.branch",
        redirect: { name: "admin.administrations.branch.list" },
        meta: {
          isFrontend: false,
          auth: true,
          permissionUrl: "settings",
          breadcrumb: "branches",
        },
        children: [
          {
            path: "list",
            component: () =>
              import(
                "../../components/admin/administration/BranchCompany/BranchCompanyListComponent.vue"
              ),
            name: "admin.administrations.branch.list",
            meta: {
              isFrontend: false,
              auth: true,
              permissionUrl: "settings",
              breadcrumb: "",
            },
          },
          // {
          //   path: "show/:id",
          //   component: () =>
          //     import(
          //       "../../components/admin/administration/BranchCompany/BranchCompanyShowComponent.vue"
          //     ),
          //   name: "admin.administrations.branch.show",
          //   meta: {
          //     isFrontend: false,
          //     auth: true,
          //     permissionUrl: "settings",
          //     breadcrumb: "view",
          //   },
          // },
        ],
      },
      {
        path: "other-configurations",
        component: () =>
          import(
            "../../components/admin/administration/Site/SiteComponent.vue"
          ),
        name: "admin.administrations.other_configurations",
        meta: {
          isFrontend: false,
          auth: true,
          permissionUrl: "administrations",
          breadcrumb: "other_configurations",
        },
      },
      {
        path: "opening-hours",
        component: () =>
          import(
            "../../components/admin/administration/Schedule/ScheduleComponent.vue"
          ),
        name: "admin.administrations.opening-hours",
        meta: {
          isFrontend: false,
          auth: true,
          permissionUrl: "administrations",
          breadcrumb: "opening_hours",
        },
      },
      {
        path: "reservation-schedule",
        component: () =>
          import(
            "../../components/admin/administration/ReservationSchedule/ReservationScheduleComponent.vue"
          ),
        name: "admin.administrations.reservation-schedule",
        meta: {
          isFrontend: false,
          auth: true,
          permissionUrl: "administrations",
          breadcrumb: "reservation_schedule",
        },
      },
      {
        path: "days-off",
        component: () =>
          import(
            "../../components/admin/administration/daysOff/DaysOffComponent.vue"
          ),
        name: "admin.administrations.days-off",
        meta: {
          isFrontend: false,
          auth: true,
          permissionUrl: "administrations",
          breadcrumb: "days_off",
        },
      },
      // {
      //     path: "theme",
      //     component: ThemeComponent,
      //     name: "admin.administrations.theme",
      //     meta: {
      //         isFrontend: false,
      //         auth: true,
      //         permissionUrl: "administrations",
      //         breadcrumb: "theme",
      //     },
      // },
      // {
      //     path: "item-categories",
      //     component: ItemCategoryComponent,
      //     name: "admin.administrations.itemCategory",
      //     redirect: { name: "admin.administrations.itemCategory.list" },
      //     meta: {
      //         isFrontend: false,
      //         auth: true,
      //         permissionUrl: "administrations",
      //         breadcrumb: "item_categories",
      //     },
      //     children: [
      //         {
      //             path: "list",
      //             component: ItemCategoryListComponent,
      //             name: "admin.administrations.itemCategory.list",
      //             meta: {
      //                 isFrontend: false,
      //                 auth: true,
      //                 permissionUrl: "administrations",
      //                 breadcrumb: "",
      //             },
      //         },
      //         {
      //             path: "show/:id",
      //             component: ItemCategoryShowComponent,
      //             name: "admin.administrations.itemCategory.show",
      //             meta: {
      //                 isFrontend: false,
      //                 auth: true,
      //                 permissionUrl: "administrations",
      //                 breadcrumb: "view",
      //             },
      //         },
      //     ],
      // },
      {
        path: "item-attributes",
        component: () =>
          import(
            "../../components/admin/administration/ItemAttribute/ItemAttributeComponent.vue"
          ),
        name: "admin.administrations.itemAttribute",
        redirect: { name: "admin.administrations.itemAttribute.list" },
        meta: {
          isFrontend: false,
          auth: true,
          permissionUrl: "administrations",
          breadcrumb: "item_attributes",
        },
        children: [
          {
            path: "list",
            component: () =>
              import(
                "../../components/admin/administration/ItemAttribute/ItemAttributeListComponent.vue"
              ),
            name: "admin.administrations.itemAttribute.list",
            meta: {
              isFrontend: false,
              auth: true,
              permissionUrl: "administrations",
              breadcrumb: "",
            },
          },
        ],
      },
      {
        path: "payment-types",
        component: () =>
          import(
            "../../components/admin/administration/PaymentTypes/PaymentTypesComponent.vue"
          ),
        name: "admin.administrations.paymentTypes",
        redirect: { name: "admin.administrations.paymentTypes.list" },
        meta: {
          isFrontend: false,
          auth: true,
          permissionUrl: "administrations",
          breadcrumb: "payment_types",
        },
        children: [
          {
            path: "list",
            component: () =>
              import(
                "../../components/admin/administration/PaymentTypes/PaymentTypesListComponent.vue"
              ),
            name: "admin.administrations.paymentTypes.list",
            meta: {
              isFrontend: false,
              auth: true,
              permissionUrl: "administrations",
              breadcrumb: "",
            },
          },
        ],
      },
      {
        path: "zones-table",
        component: () =>
          import(
            "../../components/admin/administration/ZonesTable/ZonesTableComponent.vue"
          ),
        name: "admin.administrations.zones-table",
        redirect: { name: "admin.administrations.zones-table.list" },
        meta: {
          isFrontend: false,
          auth: true,
          permissionUrl: "administrations",
          breadcrumb: "table_areas",
        },
        children: [
          {
            path: "list",
            component: () =>
              import(
                "../../components/admin/administration/ZonesTable/ZonesTableListComponent.vue"
              ),
            name: "admin.administrations.zones-table.list",
            meta: {
              isFrontend: false,
              auth: true,
              permissionUrl: "administrations",
              breadcrumb: "",
            },
          },
          {
            path: "show/:id",
            component: () =>
              import(
                "../../components/admin/administration/ZonesTable/ZonesTableShowComponent.vue"
              ),
            name: "admin.administrations.zones-table.show",
            meta: {
              isFrontend: false,
              auth: true,
              permissionUrl: "administrations",
              breadcrumb: "view",
            },
          },
        ],
      },
      {
        path: "zones-bar",
        component: () =>
          import(
            "../../components/admin/administration/ZonesBar/ZonesBarComponent.vue"
          ),
        name: "admin.administrations.zones-bar",
        redirect: { name: "admin.administrations.zones-bar.list" },
        meta: {
          isFrontend: false,
          auth: true,
          permissionUrl: "administrations",
          breadcrumb: "bar_areas",
        },
        children: [
          {
            path: "list",
            component: () =>
              import(
                "../../components/admin/administration/ZonesBar/ZonesBarListComponent.vue"
              ),
            name: "admin.administrations.zones-bar.list",
            meta: {
              isFrontend: false,
              auth: true,
              permissionUrl: "administrations",
              breadcrumb: "",
            },
          },
          {
            path: "show/:id",
            component: () =>
              import(
                "../../components/admin/administration/ZonesBar/ZonesBarShowComponent.vue"
              ),
            name: "admin.administrations.zones-bar.show",
            meta: {
              isFrontend: false,
              auth: true,
              permissionUrl: "administrations",
              breadcrumb: "view",
            },
          },
        ],
      },
      {
        path: "letter-sections",
        name: "admin.administrations.letter-sections",
        redirect: {
          name: "admin.administrations.letter-sections.list",
        },
        meta: {
          isFrontend: false,
          auth: true,
          permissionUrl: "administrations",
          breadcrumb: "letter_sections",
        },
        children: [
          {
            path: "list",
            component: () =>
              import(
                "../../components/admin/administration/letterSections/LetterSectionsListComponent.vue"
              ),
            name: "admin.administrations.letter-sections.list",
            meta: {
              isFrontend: false,
              auth: true,
              permissionUrl: "administrations",
            },
          },
          {
            path: "show/:id",
            component: () =>
              import(
                "../../components/admin/administration/letterSections/LetterSectionShowComponent.vue"
              ),
            name: "admin.administrations.letter-section.show",
            meta: {
              isFrontend: false,
              auth: true,
              permissionUrl: "administrations",
              breadcrumb: "view",
            },
          },
        ],
      },
      {
        path: "kitchen",
        name: "admin.administrations.kitchen",
        redirect: {
          name: "admin.administrations.kitchen.current",
        },
        meta: {
          isFrontend: false,
          auth: true,
          permissionUrl: "administrations",
          breadcrumb: "kitchen",
        },
        children: [
          {
            path: "current",
            component: () =>
              import(
                "../../components/admin/administration/Kitchen/KitchenComponent.vue"
              ),
            name: "admin.administrations.kitchen.current",
            meta: {
              isFrontend: false,
              auth: true,
              permissionUrl: "administrations",
            },
          },
          {
            path: "show/:id",
            component: () =>
              import(
                "../../components/admin/administration/Kitchen/KitchenShowComponent.vue"
              ),
            name: "admin.administrations.kitchen.show",
            meta: {
              isFrontend: false,
              auth: true,
              permissionUrl: "administrations",
              breadcrumb: "view",
            },
          },
        ],
      },
    ],
  },
];
