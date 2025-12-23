//import PageFavorite from "../../../components/user/pages/PageFavorite.vue";
//import PageReserves from "../../../components/user/pages/PageReserves.vue";
//import ProfileComponent from "../../../components/table/page/profile/ProfileComponent.vue";
//import EditProfileComponent from "../../../components/table/page/profile/EditProfileComponent.vue";

const userRoutes = [
    {
        path: "/user",
        meta: {
            isTable: true,
            auth: false,
        },
        children: [
            {
                path: "favorites",
                component: () => import("../../../components/user/pages/PageFavorite.vue"),
                name: "favorites",
            },
            {
                path: "reserves",
                component: () => import("../../../components/user/pages/PageReserves.vue"),
                name: "reserves",
            },
            // {
            //     path: "profile",
            //     name: "profile",
            //     component: () => import("../../../components/table/page/profile/ProfileComponent.vue"),
            // },
            // {
            //     path: "edit-profile",
            //     name: "edit-profile",
            //     component: () => import("../../../components/table/page/profile/EditProfileComponent.vue"),
            // },
        ],
    },
];

export { userRoutes };
