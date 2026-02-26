<template>
    <LoadingComponent :props="loading"/>

    <div class="db-card db-tab-div active">
        <div class="db-card-header border-none">
            <h3 class="db-card-title">Production Setup</h3>
            <div class="db-card-filter">
                <TableLimitComponent :method="list" :search="props.search" :page="paginationPage"/>
                <ProductionSetupCreateComponent :props="props" v-if="permissionChecker('production_planning_create')"/>
            </div>
        </div>

        <div class="db-table-responsive">
            <table class="db-table stripe">
                <thead class="db-table-head">
                <tr class="db-table-head-tr">
                    <th class="db-table-head-th">ID</th>
                    <th class="db-table-head-th">Production Name</th>
                    <th class="db-table-head-th">Item to Produce</th>
                    <th class="db-table-head-th">Ingredients</th>
                    <th class="db-table-head-th">Action</th>
                </tr>
                </thead>
                <tbody class="db-table-body" v-if="lists?.length > 0">
                <tr class="db-table-body-tr" v-for="item in lists" :key="item">
                    <td class="db-table-body-td">{{ item?.id }}</td>
                    <td class="db-table-body-td">{{ item?.name }}</td>
                    <td class="db-table-body-td">{{ item?.item?.name }}</td>
                    <td class="db-table-body-td">{{ item?.item?.raw_materials?.map(raw_material => raw_material.name).join(', ') }}</td>
                    <td class="db-table-body-td">
                        <div class="flex justify-start items-center sm:items-start sm:justify-start gap-1.5">
                            <SmModalEditComponent @click="edit(item)" v-if="permissionChecker('production_planning_edit')"/>
                            <SmDeleteComponent @click="destroy(item.id)" v-if="permissionChecker('production_planning_delete')"/>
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
import RoyaltyBenefitsCreateComponent from "../../Royalty/benefits/RoyaltyBenefitsCreateComponent.vue";
import ProductionSetupCreateComponent from "./ProductionSetupCreateComponent.vue";

export default {
    name: "ProductionSetupListComponent",
    components: {
        ProductionSetupCreateComponent,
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
                statusEnum: statusEnum,
                statusEnumArray: {
                    [statusEnum.ACTIVE]: this.$t("label.active"),
                    [statusEnum.INACTIVE]: this.$t("label.inactive")
                }
            },
            props: {
                form: {
                    name: "",
                    item_id: null,
                    ingredients: null,
                    status: statusEnum.ACTIVE,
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
            return this.$store.getters['production/lists'];
        },
        pagination: function () {
            return this.$store.getters['production/pagination'];
        },
        paginationPage: function () {
            return this.$store.getters['production/page'];
        }
    },
    mounted() {
        this.list();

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
        list: function (page = 1) {
            this.loading.isActive = true;
            this.props.search.page = page;
            this.$store.dispatch('production/lists', this.props.search).then(res => {
                this.loading.isActive = false;
            }).catch((err) => {
                this.loading.isActive = false;
            });
        },

        edit: function (productSetup) {
            appService.modalShow();
            this.loading.isActive = true;
            this.$store.dispatch('production/edit', parseInt(productSetup.id));
            this.props.errors = {};
            this.props.form = {
                name: productSetup.name,
                item_id: productSetup?.item?.id,
                ingredients: productSetup?.item?.raw_materials,
            };
            this.loading.isActive = false;
        },
        destroy: function (id) {
            appService.destroyConfirmation().then((res) => {
                try {
                    this.loading.isActive = true;
                    this.$store.dispatch('production/destroySetup', {id: parseInt(id), search: this.props.search}).then((res) => {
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
