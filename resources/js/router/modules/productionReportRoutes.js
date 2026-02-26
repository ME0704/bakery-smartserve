import ProductionReportListComponent from "../../components/admin/productionReport/ProductionReportListComponent.vue";
import ProductionsReportComponent from "../../components/admin/productionReport/ProductionsReportComponent.vue";

export default [
    {
        path: "/admin/production-report",
        component: ProductionsReportComponent,
        name: "admin.production-report",
        redirect: { name: "admin.production-report.list" },
        meta: {
            isFrontend: false,
            auth: true,
            permissionUrl: "production-report",
            breadcrumb: "production_report",
        },
        children: [
            {
                path: "",
                component: ProductionReportListComponent,
                name: "admin.production-report.list",
                meta: {
                    isFrontend: false,
                    auth: true,
                    permissionUrl: "production-report",
                    breadcrumb: "",
                },
            },
        ],
    },
];
