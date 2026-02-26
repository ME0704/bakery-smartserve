import RoyaltyCustomerCreateComponent from "../../components/admin/Royalty/customers/RoyaltyCustomerCreateComponent.vue";
import RoyaltyCustomerListComponent from "../../components/admin/Royalty/customers/RoyaltyCustomerListComponent.vue";
import RoyaltyCustomerComponent from "../../components/admin/Royalty/customers/RoyaltyCustomerComponent.vue";
import RoyaltyCustomerShowComponent from "../../components/admin/Royalty/customers/RoyaltyCustomerShowComponent.vue";
import RoyaltyCustomerEditComponent from "../../components/admin/Royalty/customers/RoyaltyCustomerEditComponent.vue";
import TermsComponent from "../../components/admin/Royalty/customers/TermsComponent.vue";

export default [
    {
        path: '/admin/royalty/customers',
        component: RoyaltyCustomerComponent,
        name: 'admin.royalty.customers',
        redirect: {name: 'admin.royalty.customers'},
        meta: {
            isFrontend: false,
            auth: true,
            permissionUrl: 'royalty/customers',
            breadcrumb: 'royalty_customers'
        },
        children: [
            {
                path: '',
                component: RoyaltyCustomerListComponent,
                name: 'admin.royalty.customers.list',
                meta: {
                    isFrontend: false,
                    auth: true,
                    permissionUrl: 'royalty',
                    breadcrumb: ''
                },
            },
            {
                path: 'edit/:id',
                component: RoyaltyCustomerEditComponent,
                name: 'admin.royalty.customer.edit',
                meta: {
                    isFrontend: false,
                    auth: true,
                    permissionUrl: 'royalty_customer',
                    breadcrumb: 'edit'
                }
            },
            {
                path: '/customers/create',
                component: RoyaltyCustomerCreateComponent,
                name: 'admin.royalty.customer.create',
                meta: {
                    isFrontend: false,
                    auth: true,
                    permissionUrl: 'royalty_customer',
                    breadcrumb: ''
                },
            },
            {
                path: "show/:id",
                component: RoyaltyCustomerShowComponent,
                name: "admin.royalty.customer.show",
                meta: {
                    isFrontend: false,
                    auth: true,
                    permissionUrl: "royalty",
                    breadcrumb: "view",
                },
            },
            {
                path: "show/:id",
                component: TermsComponent,
                name: "admin.royalty.customer.terms",
                meta: {
                    isFrontend: false,
                    auth: true,
                    permissionUrl: "royalty",
                    breadcrumb: "view",
                },
            }
        ]
    }
]
