// import OfferComponent from "../../components/admin/offers/OfferComponent.vue";
// import OfferListComponent from "../../components/admin/offers/OfferListComponent.vue";
// import OfferShowComponent from "../../components/admin/offers/OfferShowComponent.vue";

export default [
    {
        path: '/admin/offers',
        component: () => import("../../components/admin/offers/OfferComponent.vue"),
        name: 'admin.offers',
        redirect: {name: 'admin.offers.index'},
        meta: {
            isFrontend: false,
            auth: true,
            permissionUrl: 'offers',
            breadcrumb: 'offers'
        },
        children: [
            {
                path: '',
                component: () => import("../../components/admin/offers/OfferListComponent.vue"),
                name: 'admin.offers.index',
                meta: {
                    isFrontend: false,
                    auth: true,
                    permissionUrl: 'offers',
                    breadcrumb: ''
                },
            },
            {
                path: "show/:id",
                component: () => import("../../components/admin/offers/OfferShowComponent.vue"),
                name: "admin.offer.show",
                meta: {
                    isFrontend: false,
                    auth: true,
                    permissionUrl: "offers",
                    breadcrumb: "view",
                },
            },
        ]
    }
]
