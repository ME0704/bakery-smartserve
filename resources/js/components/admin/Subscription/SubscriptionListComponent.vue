<template>
    <LoadingComponent :props="loading"/>
    <div class="col-12">
        <div class="db-card">
            <div class="db-card-header border-none">
                <h3 class="db-card-title">Subscriptions</h3>
                <div class="db-card-filter">
                    <TableLimitComponent :method="list" :search="props.search" :page="paginationPage"/>
                    <FilterComponent/>
                    <div class="dropdown-group">
                        <ExportComponent/>
                        <div class="dropdown-list db-card-filter-dropdown-list">
                            <PrintComponent :props="printObj"/>
                            <ExcelComponent :method="xls"/>
                        </div>
                    </div>
                    <!--          <ExpenseCreateComponent :props="props" v-if="permissionChecker('products_create')"/>-->
                    <router-link @click="reset" to="subscriptions/create"
                                 class="db-btn h-[37px] text-white bg-primary">
                        <i class="lab lab-line-add-circle"></i>
                        <span>Add Subscription</span>
                    </router-link>
                </div>
            </div>

            <div class="table-filter-div">
                <form class="p-4 sm:p-5 mb-5" @submit.prevent="search">
                    <div class="row">
                        <div class="col-12 sm:col-12 md:col-6 xl:col-6">
                            <label for="searchName" class="db-field-title after:hidden">
                                {{ $t("label.name") }}
                            </label>
                            <input id="searchName" v-model="props.search.name" type="text" class="db-field-control"/>
                        </div>

                        <div class="col-12 sm:col-6 md:col-6 xl:col-6">
                            <label for="searchStartDate" class="db-field-title after:hidden">{{
                                    $t('label.date')
                                }}</label>
                            <DatePickerComponent @update:modelValue="handleDate" inputStyle="filter"
                                                 v-model="modelValue"/>
                        </div>

                        <div class="col-12">
                            <div class="flex flex-wrap gap-3 mt-4">
                                <button class="db-btn py-2 text-white bg-primary">
                                    <i class="lab lab-line-search lab-font-size-16"></i>
                                    <span>{{ $t("button.search") }}</span>
                                </button>
                                <button class="db-btn py-2 text-white bg-gray-600" @click="clear">
                                    <i class="lab lab-line-cross lab-font-size-22"></i>
                                    <span>{{ $t("button.clear") }}</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            <div class="db-table-responsive">
                <table class="db-table stripe" id="print">
                    <thead class="db-table-head">
                    <tr class="db-table-head-tr">
                        <th class="db-table-head-th">Plan</th>
                        <th class="db-table-head-th">Invoice No</th>
                        <th class="db-table-head-th">Amount</th>
                        <th class="db-table-head-th">Start Date</th>
                        <th class="db-table-head-th">End Date</th>
                        <th class="db-table-head-th">Suscription Status</th>
                        <th class="db-table-head-th">Payment Status</th>
                        <th class="db-table-head-th">Payment Message</th>
                    </tr>
                    </thead>

                    <tbody class="db-table-body" v-if="subscriptions.length > 0">
                    <tr class="db-table-body-tr" v-for="subscription in subscriptions" :key="subscription.id">
                        <td class="db-table-body-td">{{ subscription.plan }}</td>
                        <td class="db-table-body-td">{{ subscription.invoice_no }}</td>
                        <td class="db-table-body-td">{{ addThousandsSeparators(subscription.amount) }}</td>
                        <td class="db-table-body-td">{{ subscription.starts_at }}</td>
                        <td class="db-table-body-td">{{ subscription.expires_at }}</td>

                        <td class="db-table-body-td">
                                <span :class="statusClass(subscription.status)">
                                    {{ enums.statusEnumArray[subscription.status] }}
                                </span>
                        </td>
                        <td class="db-table-body-td">
                                <span :class="statusClass(subscription.payment_status)">
                                    {{ enums.statusEnumArray[subscription.payment_status] }}
                                </span>
                        </td>
                        <td class="db-table-body-td">{{ subscription.vendor_message }}</td>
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
    </div>
</template>
<script>
import LoadingComponent from "../components/LoadingComponent";
import alertService from "../../../services/alertService";
import statusEnum from "../../../enums/modules/statusEnum";
import askEnum from "../../../enums/modules/askEnum";
import PaginationTextComponent from "../components/pagination/PaginationTextComponent";
import PaginationBox from "../components/pagination/PaginationBox";
import PaginationSMBox from "../components/pagination/PaginationSMBox";
import appService from "../../../services/appService";
import TableLimitComponent from "../components/TableLimitComponent";
import SmIconSidebarModalEditComponent from "../components/buttons/SmIconSidebarModalEditComponent";
import SmIconDeleteComponent from "../components/buttons/SmIconDeleteComponent";
import SmIconViewComponent from "../components/buttons/SmIconViewComponent";
import FilterComponent from "../components/buttons/collapse/FilterComponent";
import ExportComponent from "../components/buttons/export/ExportComponent";
import PrintComponent from "../components/buttons/export/PrintComponent";
import ExcelComponent from "../components/buttons/export/ExcelComponent";
import activityEnum from "../../../enums/modules/activityEnum";
import DatePickerComponent from "../components/DatePickerComponent.vue";
import purchasePaymentStatusEnum from "../../../enums/modules/purchasePaymentStatusEnum";
import SmIconEditComponent from "../components/buttons/SmIconEditComponent.vue";
import SubscriptionCreateComponent from "./SubscriptionCreateComponent.vue";
import {addThousandsSeparators} from "../../../utils/functions";

export default {
    name: "SubscriptionListComponent",
    components: {
        SmIconEditComponent,
        DatePickerComponent,
        TableLimitComponent,
        PaginationSMBox,
        PaginationBox,
        PaginationTextComponent,
        SubscriptionCreateComponent,
        LoadingComponent,
        SmIconSidebarModalEditComponent,
        SmIconDeleteComponent,
        SmIconViewComponent,
        FilterComponent,
        ExportComponent,
        PrintComponent,
        ExcelComponent
    },
    data() {
        return {
            loading: {
                isActive: false
            },
            interval: 1000,
            timer: null,
            enums: {
                purchasePaymentStatusEnum: purchasePaymentStatusEnum,
                statusEnum: statusEnum,
                askEnum: askEnum,
                activityEnum: activityEnum,
                statusEnumArray: {
                    [statusEnum.ACTIVE_2]: this.$t("label.active"),
                    [statusEnum.EXPIRED]: "Expired",
                    [statusEnum.PENDING]: "Pending",
                    [statusEnum.SUCCESS]: "Success",
                    [statusEnum.FAILED]: "Failed",
                },
                purchasePaymentStatusEnumArray: {
                    [purchasePaymentStatusEnum.PENDING]: this.$t("label.pending"),
                    [purchasePaymentStatusEnum.PARTIAL_PAID]: this.$t("label.partial_paid"),
                    [purchasePaymentStatusEnum.FULLY_PAID]: this.$t("label.fully_paid"),
                }
            },
            printLoading: true,
            printObj: {
                id: "print",
                popTitle: this.$t("menu.products"),
            },
            searchProps: {
                paginate: 0,
                order_column: 'id',
                order_type: 'asc'
            },
            props: {
                form: {
                    name: "",
                },
                search: {
                    paginate: 1,
                    page: 1,
                    per_page: 10,
                    order_column: 'id',
                    order_type: 'desc',
                    name: "",
                    from_date: "",
                    to_date: "",
                }
            },
            modelValue: null
        }
    },
    computed: {
        subscriptions: function () {
            return this.$store.getters['subscriptions/lists'];
        },
        purchases: function () {
            return this.$store.getters['purchase/lists'];
        },
        pagination: function () {
            return this.$store.getters['subscriptions/pagination'];
        },
        paginationPage: function () {
            return this.$store.getters['subscriptions/page'];
        },
    },
    mounted() {
        this.list();
        this.startPolling()
    },
    beforeRouteLeave(to, from, next) {
        if (this.timer) {
            clearInterval(this.timer);
        }
        next();
    },
    beforeDestroy() {
        if (this.timer) {
            clearInterval(this.timer);
        }
    },
    methods: {
        addThousandsSeparators,
        permissionChecker(e) {
            return appService.permissionChecker(e);
        },
        startPolling() {
            this.timer = setInterval(() => {
                this.props.search.page = 1;
                this.$store.dispatch('subscriptions/lists', this.props.search).then().catch();
            }, 1000)
        },
        reset: function () {
            this.$store.dispatch('subscriptions/reset').then().catch();
        },
        addPayment: function (id) {
            appService.modalShow('#purchasePayment');
            this.loading.isActive = true;
            this.$store.dispatch("subscriptions/payment", id);
            this.loading.isActive = false;
        },
        purchasePaymentStatusClass: function (status) {
            return appService.purchasePaymentStatusClass(status);
        },
        paymentList: function (id) {
            appService.modalShow('#purchasePaymentList');
            this.loading.isActive = true;
            this.$store.dispatch("purchase/payment", id);
            this.loading.isActive = false;
        },
        handleDate: function (e) {
            if (e) {
                this.props.search.from_date = e[0];
                this.props.search.to_date = e[1];
            } else {
                this.props.search.from_date = null;
                this.props.search.to_date = null;
            }
        },
        statusClass: function (status) {
            return appService.statusClass2(status);
        },
        textShortener: function (text, number = 30) {
            return appService.textShortener(text, number);
        },
        search: function () {
            this.list();
        },
        clear: function () {
            this.props.search.paginate = 1;
            this.props.search.page = 1;
            this.props.search.name = "";
            this.list();
        },
        list: function (page = 1) {
            this.loading.isActive = true;
            this.props.search.page = page;
            this.$store.dispatch('subscriptions/lists', this.props.search).then(res => {
                this.loading.isActive = false;
            }).catch((err) => {
                this.loading.isActive = false;
            });
        },
        edit: function (product) {
            this.loading.isActive = true;
            appService.sideDrawerShow();
            this.$store.dispatch('subscriptions/edit', product.id);
            this.loading.isActive = false;
            this.props.form.name = product.name;
        },
        destroy: function (id) {
            appService.destroyConfirmation().then((res) => {
                try {
                    this.loading.isActive = true;
                    this.$store.dispatch('subscriptions/destroy', {id: id, search: this.props.search}).then((res) => {
                        this.loading.isActive = false;
                        alertService.successFlip(null, this.$t('menu.products'));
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
        xls: function () {
            this.loading.isActive = true;
            this.$store.dispatch("subscriptions/export", this.props.search).then((res) => {
                this.loading.isActive = false;
                const blob = new Blob([res.data], {
                    type: "application/vnd.openxmlformats-officedocument.spreadsheetml.sheet",
                });
                const link = document.createElement("a");
                link.href = URL.createObjectURL(blob);
                link.download = 'ExpenseCategory.xlsx';
                link.click();
                URL.revokeObjectURL(link.href);
            }).catch((err) => {
                this.loading.isActive = false;
                alertService.error(err.response.data.message);
            });
        },
    }
}
</script>

<style scoped>
@media print {
    .hidden-print {
        display: none !important;
    }
}
</style>
