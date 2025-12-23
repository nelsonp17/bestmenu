// import MenuFoodComponent from "../../components/admin/menuFoods/MenuFoodComponent.vue";
// import MenuFoodListComponent from "../../components/admin/menuFoods/MenuFoodListComponent.vue";
// import MenuFoodShowComponent from "../../components/admin/menuFoods/MenuFoodShowComponent.vue";

export default [
    {
        path: "/admin/menu-foods",
        component: () => import("../../components/admin/menuFoods/MenuFoodComponent.vue"),
        name: "admin.menu-foods",
        redirect: { name: "admin.menu-foods.index" },
        meta: {
            isFrontend: false,
            auth: true,
            permissionUrl: "menu-foods",
            breadcrumb: "menu_foods",
        },
        children: [
            {
                path: "",
                component: () => import("../../components/admin/menuFoods/MenuFoodListComponent.vue"),
                name: "admin.menu-foods.index",
                meta: {
                    isFrontend: false,
                    auth: true,
                    permissionUrl: "menu-foods",
                    breadcrumb: "",
                },
            },
            {
                path: "show/:id",
                component: () => import("../../components/admin/menuFoods/MenuFoodShowComponent.vue"),
                name: "admin.menu-food.show",
                meta: {
                    isFrontend: false,
                    auth: true,
                    permissionUrl: "menu-foods",
                    breadcrumb: "view",
                },
            },
        ],
    },
];
