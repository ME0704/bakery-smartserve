<template>
    <LoadingComponent :props="loading"/>

    <div class="db-card db-tab-div active">
        <div class="db-card-header border-none">
            <h3 class="db-card-title">Production Process</h3>
            <div class="db-card-filter">
                <TableLimitComponent :method="list" :search="props.search" :page="paginationPage"/>
<!--                <ProductionCreateComponent :props="props" v-if="permissionChecker('production_setup')"/>-->
            </div>
        </div>

        <div class="db-table-responsive">
            <table class="db-table stripe">
                <thead class="db-table-head">
                <tr class="db-table-head-tr">
                    <th class="db-table-head-th">Date Finished</th>
                    <th class="db-table-head-th">Production Name</th>
                    <th class="db-table-head-th">Expected Results</th>
                    <th class="db-table-head-th">Actual Results</th>
                    <th class="db-table-head-th">Damage Type</th>
                    <th class="db-table-head-th">Damage Results</th>
                    <th class="db-table-head-th">Damage Reason</th>
                </tr>
                </thead>
                <tbody class="db-table-body" v-if="lists?.length > 0">
                <tr class="db-table-body-tr" v-for="item in lists" :key="item">
                    <td class="db-table-body-td">{{ item?.end_date }}</td>
                    <td class="db-table-body-td">{{ item?.setup?.name }}</td>
                    <td class="db-table-body-td">{{ item?.quantity }}</td>
                    <td class="db-table-body-td">{{ item?.actual_quantity }}</td>
                    <td class="db-table-body-td">{{ item?.damage_type }}</td>
                    <td class="db-table-body-td">{{ item?.damage_result }}</td>
                    <td class="db-table-body-td">{{ item?.damage_reason }}</td>
                </tr>
                </tbody>
            </table>
        </div>

        <div class="flex items-center justify-between border-t border-gray-200 bg-white px-4 py-6">
            <PaginationSMBox :pagination="pagination" :method="list"/>
            <div class="hidden sm:flex sm:flex-1 sm:items-center sm:justify-between">
                <PaginationTextComponent :props="{ page: paginationPage }"/>
                <PaginationBox :pagination="pagination" :method="list"/>
            </div>
        </div>
    </div>
    <ProductionCompleteComponent :props="props" v-if="permissionChecker('production_setup')"/>
</template>
<script>

import TableLimitComponent from "../../components/TableLimitComponent.vue";
import PaginationSMBox from "../../components/pagination/PaginationSMBox.vue";
import PaginationBox from "../../components/pagination/PaginationBox.vue";
import PaginationTextComponent from "../../components/pagination/PaginationTextComponent.vue";
import LoadingComponent from "../../components/LoadingComponent.vue";
import SmDeleteComponent from "../../components/buttons/SmDeleteComponent.vue";
import SmModalEditComponent from "../../components/buttons/SmModalEditComponent.vue";
import SmViewComponent from "../../components/buttons/SmViewComponent.vue";
import appService from "../../../../services/appService";
import RoyaltyBenefitsCreateComponent from "../../Royalty/benefits/RoyaltyBenefitsCreateComponent.vue";
import ProductionCreateComponent from "./ProductionCreateComponent.vue";
import ProductionProcessEnum from "../../../../enums/modules/productionProcessEnum";
import productionProcessEnum from "../../../../enums/modules/productionProcessEnum";
import SmIconViewComponent from "../../components/buttons/SmIconViewComponent.vue";
import ProductionCompleteComponent from "./ProductionCompleteComponent.vue";

export default {
    name: "FinshedProductionListComponent",
    components: {
        ProductionCompleteComponent,
        SmIconViewComponent,
        ProductionCreateComponent,
        RoyaltyBenefitsCreateComponent,
        TableLimitComponent,
        PaginationSMBox,
        PaginationBox,
        PaginationTextComponent,
        LoadingComponent,
        SmDeleteComponent,
        SmModalEditComponent,
        SmViewComponent
    },
    data() {
        return {
            loading: {
                isActive: false
            },
            enums: {
                statusEnum: productionProcessEnum,
                statusEnumArray: {
                    [productionProcessEnum.PROCESSING]: "Processing",
                    [productionProcessEnum.SCHEDULED]: "Scheduled",
                    [productionProcessEnum.COMPLETED]: "Completed",
                    [productionProcessEnum.CANCELLED]: "Cancelled",
                }
            },
            props: {
                form: {
                    setup_id: null,
                    quantity: "",
                    actual_quantity: "",
                    damage_type: "",
                    damage_result: "",
                    damage_reason: "",
                    expected_result: "",
                    actual_result: "",
                    schedule_start_date: null,
                    status: ProductionProcessEnum.PROCESSING,
                },
                search: {
                    paginate: 1,
                    page: 1,
                    per_page: 10,
                    order_column: 'id',
                    order_type: 'desc',
                }
            }
        }
    },
    computed: {
        lists: function () {
            return this.$store.getters['productionProcess/completed'];
        },
        pagination: function () {
            return this.$store.getters['productionProcess/pagination'];
        },
        paginationPage: function () {
            return this.$store.getters['productionProcess/page'];
        }
    },
    mounted() {
        this.list();
    },
    methods: {
        statusClass: function (status) {
            return appService.productionStatus(status);
        },
        permissionChecker(e) {
            return appService.permissionChecker(e);
        },
        textShortener: function (text, number = 30) {
            return appService.textShortener(text, number);
        },
        list: function (page = 1) {
            this.loading.isActive = true;
            this.props.search.page = page;
            this.$store.dispatch('productionProcess/completed', this.props.search).then(res => {
                this.loading.isActive = false;
            }).catch((err) => {
                this.loading.isActive = false;
            });
        },
    }
}
</script>
