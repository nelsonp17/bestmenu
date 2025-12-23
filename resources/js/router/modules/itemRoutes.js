// import ItemComponent from "../../components/admin/items/ItemComponent.vue";
// import ItemListComponent from "../../components/admin/items/ItemListComponent.vue";
// import ItemShowComponent from "../../components/admin/items/ItemShowComponent.vue";

export default [
    {
        path: '/admin/items',
        component: () => import("../../components/admin/items/ItemComponent.vue"),
        name: 'admin.items',
        redirect: {name: 'admin.items.index'},
        meta: {
            isFrontend: false,
            auth: true,
            permissionUrl: 'items',
            breadcrumb: 'items'
        },
        children: [
            {
                path: '',
                component: () => import("../../components/admin/items/ItemListComponent.vue"),
                name: 'admin.items.index',
                meta: {
                    isFrontend: false,
                    auth: true,
                    permissionUrl: 'items',
                    breadcrumb: ''
                },
            },
            {
                path: "show/:id",
                component: () => import("../../components/admin/items/ItemShowComponent.vue"),
                name: "admin.item.show",
                meta: {
                    isFrontend: false,
                    auth: true,
                    permissionUrl: "items",
                    breadcrumb: "view",
                },
            }
        ]
    }
]
