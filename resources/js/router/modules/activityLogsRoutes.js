import ActivityLogsListComponent from "../../components/admin/transactions/ActivityLogsListComponent.vue";


export default [
    {
        path: '/admin/activity_logs',
        component: ActivityLogsListComponent,
        name: 'admin.activity_logs.list',
        meta: {
            isFrontend: false,
            auth: true,
            permissionUrl: 'activity_logs',
            breadcrumb: 'activity_logs'
        }
    }
]
