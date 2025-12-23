export default [
    {
        path: "/admin/contracted-plan",
        component: () => import("../../components/admin/subscription/ContractedPlan/ContractedPlanComponent.vue"),
        name: "admin.contracted-plan",
        meta: {
            isFrontend: false,
            auth: true,
            permissionUrl: "contracted-plan",
            breadcrumb: "contracted-plan",
        },
    },
    {
        path: "/admin/payment-method",
        component: () => import("../../components/admin/subscription/PaymentMethodComponent.vue"),
        name: "admin.payment-method",
        meta: {
            isFrontend: false,
            auth: true,
            permissionUrl: "payment-method",
            breadcrumb: "payment-method",
        },
    },
];
