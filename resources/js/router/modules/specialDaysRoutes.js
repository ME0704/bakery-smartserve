import SpecialDaysComponent from "../../components/admin/Royalty/SpecialDays/SpecialDaysComponent.vue";
import SpecialDaysListComponent from "../../components/admin/Royalty/SpecialDays/SpecialDaysListComponent.vue";

export default [
    {
        path: '/admin/royalty/special-days',
        component: SpecialDaysComponent,
        name: 'admin.royalty.special_days',
        redirect: {name: 'admin.royalty.special_days.list'},
        meta: {
            isFrontend: false,
            auth: true,
            permissionUrl: 'royalty',
            breadcrumb: 'special_days'
        },
        children: [
            {
                path: '',
                component: SpecialDaysListComponent,
                name: 'admin.royalty.special_days.list',
                meta: {
                    isFrontend: false,
                    auth: true,
                    permissionUrl: 'royalty',
                    breadcrumb: 'list'
                },
            }
        ]
    }
]
