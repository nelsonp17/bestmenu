

export default [
    {
        path: "/admin/notifications",
        component: () => import("../../components/admin/tenantNotifications/TenantNotificationsComponent.vue"),
        name: "admin.notifications",
        meta: {
            isFrontend: false,
            auth: true,
            permissionUrl: 'notifications',
        },
    },
];
