import ProductionSetupListComponent from "../../components/admin/production/setup/ProductionSetupListComponent.vue";
import ProductionSetupComponent from "../../components/admin/production/setup/ProductionSetupComponent.vue";
import ProductionListComponent from "../../components/admin/production/production/ProductionListComponent.vue";
import FinshedProductionListComponent from "../../components/admin/production/production/FinshedProductionListComponent.vue";

export default [
    {
        path: '/admin/production',
        name: 'admin.production',
        component: ProductionSetupComponent,
        redirect: {name: 'admin.production.setup'},
        meta: {
            isFrontend: false,
            auth: true,
            permissionUrl: 'production',
            breadcrumb: 'production'
        },
        children: [
            {
                path: 'setup',
                component: ProductionSetupListComponent,
                name: 'admin.production.setup',
                meta: {
                    isFrontend: false,
                    auth: true,
                    permissionUrl: 'production',
                    breadcrumb: 'setup'
                }
            },
            {
                path: 'manufacturing',
                component: ProductionListComponent,
                name: 'admin.production.manufacturing',
                meta: {
                    isFrontend: false,
                    auth: true,
                    permissionUrl: 'production',
                    breadcrumb: 'production'
                }
            },
            {
                path: 'output',
                component: FinshedProductionListComponent,
                name: 'admin.production.output',
                meta: {
                    isFrontend: false,
                    auth: true,
                    permissionUrl: 'production',
                    breadcrumb: 'output'
                }
            },
        ]
    }
]
