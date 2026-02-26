<template>
    <LoadingComponent :props="loading"/>

    <div class="db-card db-tab-div active">
        <div class="db-card-header border-none">
            <h3 class="db-card-title">Royalty Customers</h3>
            <div class="db-card-filter">
                <TableLimitComponent :method="list" :search="props.search" :page="paginationPage"/>
                <FilterComponent/>
                <router-link :to="{ name: 'admin.royalty.customer.create' }" v-if="permissionChecker('royalty_customers_create')">
                    <button type="button" class="db-btn h-[37px] text-white bg-primary">
                        <i class="lab lab-add-circle-line"></i>
                        <span>{{ addButton.title }}</span>
                    </button>
                </router-link>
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
                        <label for="customer_id" class="db-field-title after:hidden">Customer ID</label>
                        <input id="customer_id" v-model="props.search.customer_id" type="text" class="db-field-control"/>
                    </div>

                    <div class="col-12 sm:col-6 md:col-4 xl:col-3">
                        <label for="package_id" class="db-field-title">Package</label>
                        <vue-select class="db-field-control f-b-custom-select" id="package_id"
                                    v-model="props.search.package_id" :options="royaltyPackages" label-by="name"
                                    value-by="id" :closeOnSelect="true" :searchable="true" :clearOnClose="true" placeholder="--"
                                    search-placeholder="--"/>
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

        <div class="db-table-responsive">
            <table class="db-table stripe">
                <thead class="db-table-head">
                <tr class="db-table-head-tr">
                    <th class="db-table-head-th">Name</th>
                    <th class="db-table-head-th">ID</th>
                    <th class="db-table-head-th">Phone</th>
                    <th class="db-table-head-th">Email</th>
                    <th class="db-table-head-th">Status</th>
                    <th class="db-table-head-th">Action</th>
                </tr>
                </thead>
                <tbody class="db-table-body" v-if="royaltyCustomers.length > 0">
                <tr class="db-table-body-tr" v-for="royaltyCustomer in royaltyCustomers" :key="royaltyCustomer">
                    <td class="db-table-body-td">{{ royaltyCustomer.name }}</td>
                    <td class="db-table-body-td">{{ royaltyCustomer.customer_id }}</td>
                    <td class="db-table-body-td">{{ royaltyCustomer.country_code }}{{ royaltyCustomer.phone }}</td>
                    <td class="db-table-body-td">{{ royaltyCustomer.email }}</td>
                    <td class="db-table-body-td">
                            <span :class="statusClass(royaltyCustomer.status)">
                                {{ enums.statusEnumArray[royaltyCustomer.status] }}
                            </span>
                    </td>
                    <td class="db-table-body-td">
                        <div class="flex justify-start items-center sm:items-start sm:justify-start gap-1.5">
                            <SmIconQrCodeComponent :link="royaltyCustomer.qr_code"/>
                            <SmIconViewComponent :link="'admin.royalty.customer.show'" :id="royaltyCustomer.id"
                                                 v-if="permissionChecker('royalty_customers_show')"/>
                            <SmIconEditComponent @click="edit(royaltyCustomer)" :link="'admin.royalty.customer.edit'" :id="royaltyCustomer.id"
                                                 v-if="permissionChecker('royalty_customers_edit')"/>

                            <SmIconDeleteComponent @click="destroy(royaltyCustomer.id)"
                                                   v-if="permissionChecker('royalty_customers_delete')"/>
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
import statusEnum from "../../../../enums/modules/statusEnum";
import appService from "../../../../services/appService";
import alertService from "../../../../services/alertService";
import RoyaltyCreateComponent from "../RoyaltyCreateComponent.vue";
import RoyaltyCustomerCreateComponent from "./RoyaltyCustomerCreateComponent.vue";
import SmModalCreateComponent from "../../components/buttons/SmModalCreateComponent.vue";
import SmModalAddComponent from "../../components/buttons/SmModalAddComponent.vue";
import FilterComponent from "../../components/buttons/collapse/FilterComponent.vue";
import SmIconEditComponent from "../../components/buttons/SmIconEditComponent.vue";
import SmIconViewComponent from "../../components/buttons/SmIconViewComponent.vue";
import SmIconDeleteComponent from "../../components/buttons/SmIconDeleteComponent.vue";
import SmIconQrCodeComponent from "../../components/buttons/SmIconQrCodeComponent.vue";

export default {
    name: "RoyaltyCustomerListComponent",
    components: {
        SmIconQrCodeComponent,
        SmIconDeleteComponent,
        SmIconViewComponent,
        SmIconEditComponent,
        FilterComponent,
        SmModalAddComponent,
        SmModalCreateComponent,
        RoyaltyCustomerCreateComponent,
        RoyaltyCreateComponent,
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
                statusEnum: statusEnum,
                statusEnumArray: {
                    [statusEnum.ACTIVE]: this.$t("label.active"),
                    [statusEnum.INACTIVE]: this.$t("label.inactive")
                }
            },
            props: {
                form: {
                    name: "",
                    description: "",
                    status: statusEnum.ACTIVE,
                },
                search: {
                    paginate: 1,
                    page: 1,
                    per_page: 10,
                    order_column: 'id',
                    order_type: 'desc',
                    name: '',
                    customer_id: '',
                    package_id: null,
                    status: null,
                }
            }
        }
    },
    computed: {
        royaltyCustomers: function () {
            return this.$store.getters['royaltyCustomer/lists'];
        },
        royaltyPackages: function () {
            return this.$store.getters['royalty/lists'];
        },
        addButton: function () {
            return {title: "Add Customer"};
        },
        pagination: function () {
            return this.$store.getters['royaltyCustomer/pagination'];
        },
        paginationPage: function () {
            return this.$store.getters['royaltyCustomer/page'];
        }
    },
    mounted() {
        this.list();
        this.$store.dispatch('royalty/lists').then().catch();
    },
    methods: {
        statusClass: function (status) {
            return appService.statusClass(status);
        },
        permissionChecker(e) {
            return appService.permissionChecker(e);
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
            this.props.search.customer_id = "";
            this.props.search.package_id = null;
            this.props.search.status = null;
            this.list();
        },
        list: function (page = 1) {
            this.loading.isActive = true;
            this.props.search.page = page;
            this.$store.dispatch('royaltyCustomer/lists', this.props.search).then(res => {
                this.loading.isActive = false;
            }).catch((err) => {
                this.loading.isActive = false;
            });
        },
        edit: function (royaltyCustomer) {
            appService.modalShow();
            this.loading.isActive = true;
            this.$store.dispatch('royaltyCustomer/edit', royaltyCustomer.id);
            this.props.form = {
                name: royaltyCustomer.name,
                dob: royaltyCustomer.dob,
                status: royaltyCustomer.status,
                description: royaltyCustomer.description
            };
            this.loading.isActive = false;
        },
        destroy: function (id) {
            appService.destroyConfirmation().then((res) => {
                try {
                    this.loading.isActive = true;
                    this.$store.dispatch('royaltyCustomer/destroy', {id: id, search: this.props.search}).then((res) => {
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
        }
    }
}
</script>
