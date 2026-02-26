<template>
    <LoadingComponent :props="loading"/>

    <div class="db-card db-tab-div active">
        <div class="db-card-header border-none">
            <h3 class="db-card-title">Production Process</h3>
            <div class="db-card-filter">
                <TableLimitComponent :method="list" :search="props.search" :page="paginationPage"/>
                <ProductionCreateComponent :props="props" v-if="permissionChecker('production_manufacturing_create')"/>
            </div>
        </div>

        <div class="db-table-responsive">
            <table class="db-table stripe">
                <thead class="db-table-head">
                <tr class="db-table-head-tr">
                    <th class="db-table-head-th">ID</th>
                    <th class="db-table-head-th">Production Name</th>
                    <th class="db-table-head-th">Quantity</th>
                    <th class="db-table-head-th">Status</th>
                    <th class="db-table-head-th">Scheduled Date</th>
                    <th class="db-table-head-th">Start Date/Time</th>
                    <th class="db-table-head-th">Action</th>
                </tr>
                </thead>
                <tbody class="db-table-body" v-if="lists?.length > 0">
                <tr class="db-table-body-tr" v-for="item in lists" :key="item">
                    <td class="db-table-body-td">{{ item?.id }}</td>
                    <td class="db-table-body-td">{{ item?.setup?.name }}</td>
                    <td class="db-table-body-td">{{ item?.quantity }}</td>
                    <td class="db-table-body-td">
                            <span :class="statusClass(item.status)">
                                {{ enums.statusEnumArray[item.status] }}
                            </span>
                    </td>
                    <td class="db-table-body-td">{{ item?.schedule_start_date }}</td>
                    <td class="db-table-body-td">{{ item?.start_date }}</td>
                    <td class="db-table-body-td">
                        <div class="flex justify-start items-center sm:items-start sm:justify-start gap-1.5">
                            <SmModalEditComponent @click="edit(item)" :disabled="item.status ===productionProcessEnum.COMPLETED"
                                                  v-if="permissionChecker('production_manufacturing_edit')"
                                                  button-text="Edit"/>
                            <SmModalEditComponent @click="complete(item)" :disabled="item.status ===productionProcessEnum.COMPLETED"
                                                  v-if="permissionChecker('production_manufacturing_edit')"
                                                  button-text="Complete"/>
                            <SmDeleteComponent @click="cancel(item.id)" :disabled="item.status ===productionProcessEnum.COMPLETED"
                                               v-if="permissionChecker('production_manufacturing_delete')" button-text="Cancel"/>
                            <SmDeleteComponent @click="destroy(item.id)" :disabled="item.status ===productionProcessEnum.COMPLETED"
                                               v-if="permissionChecker('production_manufacturing_delete')" button-text="Delete"/>
                        </div>
                    </td>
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
    <ProductionCompleteComponent :props="props" v-if="permissionChecker('production_manufacturing_edit')"/>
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
import alertService from "../../../../services/alertService";
import RoyaltyBenefitsCreateComponent from "../../Royalty/benefits/RoyaltyBenefitsCreateComponent.vue";
import ProductionCreateComponent from "./ProductionCreateComponent.vue";
import ProductionProcessEnum from "../../../../enums/modules/productionProcessEnum";
import productionProcessEnum from "../../../../enums/modules/productionProcessEnum";
import SmIconViewComponent from "../../components/buttons/SmIconViewComponent.vue";
import ProductionCompleteComponent from "./ProductionCompleteComponent.vue";

export default {
    name: "ProductionListComponent",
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
        productionProcessEnum() {
            return productionProcessEnum
        },
        lists: function () {
            return this.$store.getters['productionProcess/lists'];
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
            this.$store.dispatch('productionProcess/lists', this.props.search).then(res => {
                this.loading.isActive = false;
            }).catch((err) => {
                this.loading.isActive = false;
            });
        },

        edit: function (process) {
            appService.modalShow();
            this.loading.isActive = true;
            this.$store.dispatch('productionProcess/edit', parseInt(process.id));
            this.props.form = {
                ...this.props.form, ...process,
            };
            this.props.form.setup_id = parseInt(process?.setup?.id);
            this.loading.isActive = false;
        },
        complete: function (productSetup) {
            appService.modalShow('#complete-modal');
            this.loading.isActive = true;
            this.$store.dispatch('productionProcess/edit', parseInt(productSetup.id));
            this.props.form = {
                ...this.props.form, quantity: productSetup.quantity,
            };
            this.loading.isActive = false;
        },
        destroy: function (id) {
            appService.destroyConfirmation().then((res) => {
                try {
                    this.loading.isActive = true;
                    this.$store.dispatch('productionProcess/destroy', {id: parseInt(id), search: this.props.search}).then((res) => {
                        this.loading.isActive = false;
                        alertService.successFlip(null, 'Deleted');
                    }).catch((err) => {
                        this.loading.isActive = false;
                        alertService.error(err.response.data.message);
                    })
                } catch (err) {
                    this.loading.isActive = false;
                    alertService.error(err.response.data.message);
                }
            }).catch((err) => {
                this.loading.isActive = false;
            })
        },
        cancel: function (id) {
            appService.canelConfirmation().then((res) => {
                try {
                    this.loading.isActive = true;
                    this.$store.dispatch('productionProcess/cancel', {id: parseInt(id), search: this.props.search}).then((res) => {
                        this.loading.isActive = false;
                        alertService.successFlip(null, 'Cancelled');
                    }).catch((err) => {
                        this.loading.isActive = false;
                        alertService.error(err.response.data.message);
                    })
                } catch (err) {
                    this.loading.isActive = false;
                    alertService.error(err.response.data.message);
                }
            }).catch((err) => {
                this.loading.isActive = false;
            })
        }
    }
}
</script>
