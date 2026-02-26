<template>
    <div class="row">
        <div class="col-12">
            <BreadcrumbComponent/>
        </div>
        <LoadingComponent :props="loading"/>
        <div class="col-12">
            <div class="db-card">
                <div class="db-card-header border-none">
                    <h3 class="db-card-title">Activity Logs</h3>
                    <div class="db-card-filter">
                        <TableLimitComponent :method="list" :search="props.search" :page="paginationPage"/>
                        <FilterComponent/>
                        <div class="dropdown-group">
                            <div class="dropdown-list db-card-filter-dropdown-list">
                                <PrintComponent :props="printObj"/>
                                <ExcelComponent :method="xls"/>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="table-filter-div">
                    <form class="p-4 sm:p-5 mb-5" @submit.prevent="search">
                        <div class="row">
                            <div class="col-12 sm:col-6 md:col-4 xl:col-3">
                                <label for="user_id" class="db-field-title after:hidden">User</label>
                                <vue-select class="db-field-control f-b-custom-select" id="user_id"
                                            v-model="props.search.user_id" :options="allUsers" label-by="name"
                                            value-by="id" :closeOnSelect="true" :searchable="true" :clearOnClose="true"
                                            placeholder="--" search-placeholder="--"/>
                            </div>

                            <div class="col-12 sm:col-6 md:col-4 xl:col-3">
                                <label for="order_serial_no" class="db-field-title after:hidden">Action</label>
                                <input id="order_serial_no" v-model="props.search.action" type="text"
                                       class="db-field-control">
                            </div>


                            <div class="col-12 sm:col-6 md:col-4 xl:col-3">
                                <label for="searchStartDate" class="db-field-title after:hidden">{{
                                        $t('label.date')
                                    }}</label>
                                <Datepicker hideInputIcon autoApply :enableTimePicker="false" utc="false"
                                            @update:modelValue="handleDate" v-model="props.form.date" range
                                            :preset-ranges="presetRanges">
                                    <template #yearly="{ label, range, presetDateRange }">
                                        <span @click="presetDateRange(range)">{{ label }}</span>
                                    </template>
                                </Datepicker>
                            </div>

                            <div class="col-12">
                                <div class="flex flex-wrap gap-3 mt-4">
                                    <button class="db-btn py-2 text-white bg-primary">
                                        <i class="lab lab-search-line lab-font-size-16"></i>
                                        <span>{{ $t('button.search') }}</span>
                                    </button>
                                    <button class="db-btn py-2 text-white bg-gray-600" @click="clear">
                                        <i class="lab lab-cross-line-2 lab-font-size-22"></i>
                                        <span>{{ $t('button.clear') }}</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="db-table-responsive">
                    <table class="db-table stripe" id="print" :dir="direction">
                        <thead class="db-table-head">
                        <tr class="db-table-head-tr">
                            <th class="db-table-head-th">User</th>
                            <th class="db-table-head-th">Action</th>
                            <th class="db-table-head-th">Date</th>
                        </tr>
                        </thead>
                        <tbody class="db-table-body" v-if="activityLogs.length > 0">
                        <tr class="db-table-body-tr" v-for="activityLog in activityLogs" :key="activityLog">
                            <td class="db-table-body-td">
                                {{ activityLog.user.name }}
                            </td>
                            <td class="db-table-body-td">
                                {{ activityLog.action }}
                            </td>
                            <td class="db-table-body-td">
                                {{ activityLog.created_at }}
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
        </div>
    </div>
</template>
<script>
import LoadingComponent from "../components/LoadingComponent";
import PaginationTextComponent from "../components/pagination/PaginationTextComponent";
import PaginationBox from "../components/pagination/PaginationBox";
import PaginationSMBox from "../components/pagination/PaginationSMBox";
import appService from "../../../services/appService";
import TableLimitComponent from "../components/TableLimitComponent";
import FilterComponent from "../components/buttons/collapse/FilterComponent";
import ExportComponent from "../components/buttons/export/ExportComponent";
import PrintComponent from "../components/buttons/export/PrintComponent";
import ExcelComponent from "../components/buttons/export/ExcelComponent";
import Datepicker from "@vuepic/vue-datepicker";
import "@vuepic/vue-datepicker/dist/main.css";
import {ref} from 'vue';
import {endOfMonth, endOfYear, startOfMonth, startOfYear, subMonths} from 'date-fns';
import BreadcrumbComponent from "../components/BreadcrumbComponent";
import displayModeEnum from "../../../enums/modules/displayModeEnum";

export default {
    name: "ActivityLogsListComponent",
    components: {
        TableLimitComponent,
        PaginationSMBox,
        PaginationBox,
        PaginationTextComponent,
        LoadingComponent,
        FilterComponent,
        ExportComponent,
        PrintComponent,
        ExcelComponent,
        Datepicker,
        BreadcrumbComponent
    },
    setup() {
        const date = ref();

        const presetRanges = ref([
            {label: 'Today', range: [new Date(), new Date()]},
            {label: 'This month', range: [startOfMonth(new Date()), endOfMonth(new Date())]},
            {
                label: 'Last month',
                range: [startOfMonth(subMonths(new Date(), 1)), endOfMonth(subMonths(new Date(), 1))],
            },
            {label: 'This year', range: [startOfYear(new Date()), endOfYear(new Date())]},
            {
                label: 'This year (slot)',
                range: [startOfYear(new Date()), endOfYear(new Date())],
                slot: 'yearly',
            },
        ]);

        return {
            date,
            presetRanges,
        }
    },
    data() {
        return {
            loading: {
                isActive: false
            },
            enums: {},
            printLoading: true,
            printObj: {
                id: "print",
                popTitle: this.$t("menu.activityLogs"),
            },
            props: {
                form: {
                    date: null,
                },
                search: {
                    paginate: 1,
                    page: 1,
                    per_page: 10,
                    order_column: 'id',
                    order_type: "desc",
                    branch_id: null,
                    user_id: null,
                    action: "",
                    from_date: "",
                    to_date: ""
                }
            }
        }
    },
    mounted() {
        this.$store.dispatch("defaultAccess/show").then(res => {
            this.props.search.branch_id = res.data.data.branch_id;
        }).catch();
        this.list();
        this.$store.dispatch('user/allUsers').then().catch();
    },
    computed: {
        activityLogs: function () {
            return this.$store.getters['activityLogs/lists'];
        },
        allUsers: function () {
            return this.$store.getters['user/allUsers'];
        },
        pagination: function () {
            return this.$store.getters['activityLogs/pagination'];
        },
        paginationPage: function () {
            return this.$store.getters['activityLogs/page'];
        },
        direction: function () {
            return this.$store.getters['frontendLanguage/show'].display_mode === displayModeEnum.RTL ? 'rtl' : 'ltr';
        },
    },
    methods: {
        statusClass: function (status) {
            return appService.statusClass(status);
        },
        textShortener: function (text, number = 30) {
            return appService.textShortener(text, number);
        },
        search: function () {
            this.list();
        },
        handleDate: function (e) {
            if (e) {
                this.props.search.from_date = e[0];
                this.props.search.to_date = e[1];
            } else {
                this.props.form.date = null;
                this.props.search.from_date = null;
                this.props.search.to_date = null;
            }
        },
        clear: function () {
            this.props.search.paginate = 1;
            this.props.search.page = 1;
            this.props.search.order_type = "desc";
            this.props.search.user_id = null;
            this.props.search.transaction_no = "";
            this.props.search.payment_method = null;
            this.props.search.from_date = "";
            this.props.search.to_date = "";
            this.props.form.date = "";
            this.list();
        },
        list: function (page = 1) {
            this.loading.isActive = true;
            this.props.search.page = page;
            this.$store.dispatch('activityLogs/lists', this.props.search).then(res => {
                this.loading.isActive = false;
            }).catch((err) => {
                this.loading.isActive = false;
            });
        }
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
