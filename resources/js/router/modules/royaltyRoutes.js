import RoyaltyComponent from "../../components/admin/Royalty/RoyaltyComponent.vue";
import RoyaltyListComponent from "../../components/admin/Royalty/RoyaltyListComponent.vue";
import RoyaltyShowComponent from "../../components/admin/Royalty/RoyaltyShowComponent.vue";
import RoyaltyCustomerCreateComponent from "../../components/admin/Royalty/customers/RoyaltyCustomerCreateComponent.vue";
import RoyaltyCustomerListComponent from "../../components/admin/Royalty/customers/RoyaltyCustomerListComponent.vue";
import RewardsAndRoyaltySettings from "../../components/admin/Royalty/RewardsAndRoyaltySettings.vue";

export default [
    {
        path: '/admin/royalty',
        component: RoyaltyComponent,
        name: 'admin.royalty',
        redirect: {name: 'admin.royalty'},
        meta: {
            isFrontend: false,
            auth: true,
            permissionUrl: 'royalty',
            breadcrumb: 'royalty'
        },
        children: [
            {
                path: '',
                component: RoyaltyListComponent,
                name: 'admin.royalty.list',
                meta: {
                    isFrontend: false,
                    auth: true,
                    permissionUrl: 'royalty',
                    breadcrumb: ''
                },
            },
            {
                path: "show/:id",
                component: RoyaltyShowComponent,
                name: "admin.royalty.show",
                meta: {
                    isFrontend: false,
                    auth: true,
                    permissionUrl: "royalty",
                    breadcrumb: "view",
                },
            }  , {
                path: "settings",
                component: RewardsAndRoyaltySettings,
                name: "admin.royalty.settings",
                meta: {
                    isFrontend: false,
                    auth: true,
                    permissionUrl: "royalty",
                    breadcrumb: "settings",
                },
            }
        ]
    }
]
