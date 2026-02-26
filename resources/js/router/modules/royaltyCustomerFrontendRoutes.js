import RoyaltyCustomerComponent from "../../components/admin/Royalty/customers/RoyaltyCustomerComponent.vue";
import RoyaltyCustomerShowComponent from "../../components/admin/Royalty/customers/RoyaltyCustomerShowComponent.vue";
import RoyaltyCustomerEditComponent from "../../components/admin/Royalty/customers/RoyaltyCustomerEditComponent.vue";
import RoyaltyCustomerCreateFrontendComponent from "../../components/admin/Royalty/customers/RoyaltyCustomerCreateFrontendComponent.vue";

export default [
    {
        path: '/royalty/customer/',
        component: RoyaltyCustomerComponent,
        name: 'admin.royalty.customers.frontend',
        redirect: {name: 'admin.royalty.customer.frontend.create'},
        meta: {
            isFrontend: true,
            auth: false,
            permissionUrl: 'royalty/customers',
            breadcrumb: 'royalty_customers'
        },
        children: [
            {
                path: 'edit/:id',
                component: RoyaltyCustomerEditComponent,
                name: 'admin.royalty.customer.frontend.edit',
                meta: {
                    isFrontend: true,
                    auth: false,
                    permissionUrl: 'royalty_customer',
                    breadcrumb: 'edit'
                }
            },
            {
                path: '/signup/register',
                component: RoyaltyCustomerCreateFrontendComponent,
                name: 'admin.royalty.customer.frontend.create',
                meta: {
                    isFrontend: true,
                    auth: false,
                    permissionUrl: 'royalty_customer',
                    breadcrumb: ''
                },
            },
            {
                path: "show/:id",
                component: RoyaltyCustomerShowComponent,
                name: "admin.royalty.customer.frontend.show",
                meta: {
                    isFrontend: true,
                    auth: false,
                    permissionUrl: "royalty",
                    breadcrumb: "view",
                },
            },
        ]
    }
]
