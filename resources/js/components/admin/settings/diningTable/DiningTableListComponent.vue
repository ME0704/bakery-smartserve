<template>
    <LoadingComponent :props="loading"/>

    <div class="col-12">
        <div class="db-card">
            <div class="db-card-header border-none">
                <h3 class="db-card-title">{{ $t('menu.dining_tables') }}</h3>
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
                    <DiningTableCreateComponent :props="props"/>
                </div>
            </div>

            <div class="table-filter-div">
                <form class="p-4 sm:p-5 mb-5" @submit.prevent="search">
                    <div class="row">
                        <div class="col-12 sm:col-6 md:col-4 xl:col-3">
                            <label for="name" class="db-field-title after:hidden">{{
                                    $t("label.name")
                                }}</label>
                            <input id="name" v-model="props.search.name" type="text" class="db-field-control"/>
                        </div>
                        <div class="col-12 sm:col-6 md:col-4 xl:col-3">
                            <label for="size" class="db-field-title after:hidden">{{
                                    $t("label.size")
                                }}</label>
                            <input id="size" v-on:keypress="numberOnly($event)" v-model="props.search.size" type="text"
                                   class="db-field-control"/>
                        </div>

                        <div class="col-12 sm:col-6 md:col-4 xl:col-3">
                            <label for="searchStatus" class="db-field-title after:hidden">{{
                                    $t("label.status")
                                }}</label>
                            <vue-select class="db-field-control f-b-custom-select" id="searchStatus"
                                        v-model="props.search.status" :options="[
                                    { id: enums.statusEnum.ACTIVE, name: $t('label.active') },
                                    { id: enums.statusEnum.INACTIVE, name: $t('label.inactive') },
                                ]" label-by="name" value-by="id" :closeOnSelect="true" :searchable="true"
                                        :clearOnClose="true" placeholder="--" search-placeholder="--"/>
                        </div>

                        <div class="col-12">
                            <div class="flex flex-wrap gap-3 mt-4">
                                <button class="db-btn py-2 text-white bg-primary">
                                    <i class="lab lab-search-line lab-font-size-16"></i>
                                    <span>{{ $t("button.search") }}</span>
                                </button>
                                <button class="db-btn py-2 text-white bg-gray-600" @click="clear">
                                    <i class="lab lab-cross-line-2 lab-font-size-22"></i>
                                    <span>{{ $t("button.clear") }}</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            <div
                class="grid gap-3 sm:gap-[18px] grid-cols-[repeat(auto-fill,_minmax(140px,_1fr))] sm:grid-cols-[repeat(auto-fill,_minmax(185px,_1fr))] mb-8 ms-5">
                <div v-for="item in diningTables" :key="item"
                     class="rounded-2xl border transition border-[#EFF0F6] hover:shadow-xs bg-white h-fit cursor-pointer">
                    <img  class="w-full" :src="item.image" :alt="item.name"/>
                    <div class="min-h-0">
                        <div class="py-3 px-3 rounded-b-2xl">
                            <h3 class="text-sm mb-3 font-medium font-rubik capitalize text-ellipsis whitespace-nowrap overflow-hidden">
                                size: {{ item.size}}</h3>
                            <h3 class="text-sm mb-3 font-medium font-rubik capitalize text-ellipsis whitespace-nowrap overflow-hidden">
                                orders: {{ item.orders}}</h3>
                            <div class="flex flex-col">
                                <h4 class="font-rubik">
                                    Name: {{ item.name }}</h4>
                            </div>
                        </div>
                    </div>
                    <div class="min-h-0">
                        <div class="py-3 px-3 rounded-b-2xl">
                            <div class="flex justify-start items-center sm:items-start sm:justify-start gap-1.5" v-if="permissionChecker('dining_tables_show') || permissionChecker('dining_tables_edit') || permissionChecker('dining_tables_delete')">
                                <SmIconQrCodeComponent :link="item.qr"/>
                                <SmIconViewComponent :link="'admin.diningTable.show'" :id="item.id"
                                                     v-if="permissionChecker('dining_tables_show')"/>
                                <SmIconSidebarModalEditComponent @click="edit(item)"
                                                                 v-if="permissionChecker('dining_tables_edit')"/>
                                <SmIconDeleteComponent @click="destroy(item.id)"
                                                       v-if="permissionChecker('dining_tables_delete')"/>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

<!--            <div class="db-table-responsive">-->
<!--                <table class="db-table stripe" id="print">-->
<!--                    <thead class="db-table-head">-->
<!--                    <tr class="db-table-head-tr">-->
<!--                        <th class="db-table-head-th">{{ $t('label.name') }}</th>-->
<!--                        <th class="db-table-head-th">{{ $t('label.size') }}</th>-->
<!--                        <th class="db-table-head-th">{{ $t('label.status') }}</th>-->
<!--                        <th class="db-table-head-th hidden-print"-->
<!--                            v-if="permissionChecker('dining_tables_show') || permissionChecker('dining_tables_edit') || permissionChecker('dining_tables_delete')">-->
<!--                            {{ $t('label.action') }}-->
<!--                        </th>-->
<!--                    </tr>-->
<!--                    </thead>-->
<!--                    <tbody class="db-table-body" v-if="diningTables.length > 0">-->
<!--                    <tr class="db-table-body-tr" v-for="diningTable in diningTables" :key="diningTable">-->
<!--                        <td class="db-table-body-td">{{ diningTable.name }}</td>-->
<!--                        <td class="db-table-body-td">{{ diningTable.size }}</td>-->
<!--&lt;!&ndash;                        <td class="db-table-body-td">&ndash;&gt;-->
<!--&lt;!&ndash;                                <span :class="statusClass(diningTable.status)">&ndash;&gt;-->
<!--&lt;!&ndash;                                    {{ enums.statusEnumArray[diningTable.status] }}&ndash;&gt;-->
<!--&lt;!&ndash;                                </span>&ndash;&gt;-->
<!--&lt;!&ndash;                        </td> &ndash;&gt;-->
<!--                        <td class="db-table-body-td"><img width="150" :src="diningTable.image" :alt="diningTable.name"/></td>-->
<!--                        <td class="db-table-body-td hidden-print"-->
<!--                            v-if="permissionChecker('dining_tables_show') || permissionChecker('dining_tables_edit') || permissionChecker('dining_tables_delete')">-->
<!--                            <div class="flex justify-start items-center sm:items-start sm:justify-start gap-1.5">-->
<!--                                <SmIconQrCodeComponent :link="diningTable.qr"/>-->
<!--                                <SmIconViewComponent :link="'admin.diningTable.show'" :id="diningTable.id"-->
<!--                                                     v-if="permissionChecker('dining_tables_show')"/>-->
<!--                                <SmIconSidebarModalEditComponent @click="edit(diningTable)"-->
<!--                                                                 v-if="permissionChecker('dining_tables_edit')"/>-->
<!--                                <SmIconDeleteComponent @click="destroy(diningTable.id)"-->
<!--                                                       v-if="permissionChecker('dining_tables_delete')"/>-->
<!--                            </div>-->
<!--                        </td>-->
<!--                    </tr>-->
<!--                    </tbody>-->
<!--                </table>-->
<!--            </div>-->

            <div class="flex items-center justify-between border-t border-gray-200 bg-white px-4 py-6 mt-20">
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
import LoadingComponent from "../../components/LoadingComponent.vue";
import DiningTableCreateComponent from "./DiningTableCreateComponent.vue";
import alertService from "../../../../services/alertService";
import PaginationTextComponent from "../../components/pagination/PaginationTextComponent.vue";
import PaginationBox from "../../components/pagination/PaginationBox.vue";
import PaginationSMBox from "../../components/pagination/PaginationSMBox.vue";
import appService from "../../../../services/appService";
import statusEnum from "../../../../enums/modules/statusEnum";
import TableLimitComponent from "../../components/TableLimitComponent.vue";
import SmIconDeleteComponent from "../../components/buttons/SmIconDeleteComponent.vue";
import SmIconSidebarModalEditComponent from "../../components/buttons/SmIconSidebarModalEditComponent.vue";
import SmIconQrCodeComponent from "../../components/buttons/SmIconQrCodeComponent.vue";
import SmIconViewComponent from "../../components/buttons/SmIconViewComponent.vue";
import ExportComponent from "../../components/buttons/export/ExportComponent.vue";
import PrintComponent from "../../components/buttons/export/PrintComponent.vue";
import ExcelComponent from "../../components/buttons/export/ExcelComponent.vue";
import FilterComponent from "../../components/buttons/collapse/FilterComponent.vue";
import ENV from "../../../../config/env";

export default {
    name: "DiningTableListComponent",
    components: {
        TableLimitComponent,
        PaginationSMBox,
        PaginationBox,
        PaginationTextComponent,
        DiningTableCreateComponent,
        LoadingComponent,
        SmIconDeleteComponent,
        SmIconSidebarModalEditComponent,
        SmIconQrCodeComponent,
        SmIconViewComponent,
        ExportComponent,
        PrintComponent,
        ExcelComponent,
        FilterComponent
    },
    data() {
        return {
            loading: {
                isActive: false
            },
            printLoading: true,
            printObj: {
                id: "print",
                popTitle: this.$t("menu.dining_tables"),
            },
            enums: {
                statusEnum: statusEnum,
                statusEnumArray: {
                    [statusEnum.ACTIVE]: this.$t("label.active"),
                    [statusEnum.INACTIVE]: this.$t("label.inactive"),
                    [statusEnum.AVAILABLE]: this.$t("label.available"),
                    [statusEnum.RESERVED]: this.$t("label.reserved"),
                    [statusEnum.BILL_PRINTED]: this.$t("label.bill_printed"),
                    [statusEnum.OCCUPIED]: this.$t("label.occupied"),
                }
            },
            props: {
                form: {
                    branch_id: null,
                    name: "",
                    size: "",
                    status: statusEnum.ACTIVE,
                },
                search: {
                    paginate: 1,
                    page: 1,
                    per_page: 10,
                    order_column: 'id',
                    order_type: 'desc',
                    name: "",
                    size: "",
                    status: null,
                }
            },
            demo: ENV.DEMO
        }
    },
    computed: {
        diningTables: function () {
            return this.$store.getters['diningTable/lists'];
        },
        pagination: function () {
            return this.$store.getters['diningTable/pagination'];
        },
        paginationPage: function () {
            return this.$store.getters['diningTable/page'];
        }
    },
    mounted() {
        this.list();
    },
    methods: {
        permissionChecker(e) {
            return appService.permissionChecker(e);
        },
        demoChecker: function (tableId) {
            return ((this.demo === 'true' || this.demo === 'TRUE' || this.demo === '1' || this.demo === 1) && tableId !== 1 && tableId !== 2)
                || this.demo === 'false' || this.demo === 'FALSE' || this.demo === "";
        },
        numberOnly: function (e) {
            return appService.floatNumber(e);
        },
        statusClass: function (status) {
            return appService.statusClass(status);
        },
        textShortener: function (text, number = 30) {
            return appService.textShortener(text, number);
        },
        list: function (page = 1) {
            this.loading.isActive = true;
            this.props.search.page = page;
            this.$store.dispatch('diningTable/lists', this.props.search).then(res => {
                this.loading.isActive = false;
            }).catch((err) => {
                this.loading.isActive = false;
            });
        },
        search: function () {
            this.list();
        },
        clear: function () {
            this.props.search.paginate = 1;
            this.props.search.page = 1;
            this.props.search.name = "";
            this.props.search.size = "";
            this.props.search.status = null;
            this.list();
        },
        edit: function (diningTable) {
            appService.sideDrawerShow();
            this.loading.isActive = true;
            this.$store.dispatch('diningTable/edit', diningTable.id);
            this.props.form = {
                branch_id: diningTable.branch_id,
                name: diningTable.name,
                size: diningTable.size,
                status: diningTable.status,
            };
            this.loading.isActive = false;
        },
        destroy: function (id) {
            appService.destroyConfirmation().then((res) => {
                try {
                    this.loading.isActive = true;
                    this.$store.dispatch('diningTable/destroy', {id: id, search: this.props.search}).then((res) => {
                        this.loading.isActive = false;
                        alertService.successFlip(null, this.$t('menu.dining_tables'));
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
            this.$store.dispatch("diningTable/export", this.props.search).then((res) => {
                this.loading.isActive = false;
                const blob = new Blob([res.data], {
                    type: "application/vnd.openxmlformats-officedocument.spreadsheetml.sheet",
                });
                const link = document.createElement("a");
                link.href = URL.createObjectURL(blob);
                link.download = this.$t("menu.dining_tables");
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
