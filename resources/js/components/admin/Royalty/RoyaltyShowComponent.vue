<template>
    <LoadingComponent :props="loading"/>
    <div class="db-card">
        <div class="db-card-header">
            <h3 class="db-card-title">Royalty Package details</h3>
        </div>
        <div class="db-card-body">
            <div class="row">
                <div class="col-12 sm:col-7 md:pl-8">
                    <h3 class="text-lg font-medium capitalize mb-2 text-paragraph">{{ royaltyPackage.name }}</h3>
                    <label class="db-badge mb-3" :class="statusClass(royaltyPackage.status)">
                        {{ enums.statusEnumArray[royaltyPackage.status] }}
                    </label>
                    <p class="db-light-text">
                        {{ royaltyPackage.description }}
                    </p>
                </div>
            </div>
            <form @submit.prevent="save">
                <div class="form-col-12">
                    <div class="rounded-lg border border-amber-100">
                        <div class="row p-5">
                            <div class="form-col-12 ">
                                <label class="db-field-title ">
                                    Add Benefit
                                </label>
                                <div class="relative w-full h-12">
                                    <button type="button"
                                            class="lab-line-qrcode absolute top-1/2 -translate-y-1/2 left-4 z-10 cursor-pointer"></button>
                                    <vue-select class="h-full pr-4 pl-11" v-model="benefitID"
                                                :options="benefits"
                                                label-by="name" value-by="id" :closeOnSelect="true"
                                                :searchable="true"
                                                :clearOnClose="true" :placeholder="$t('label.select_one')"
                                                search-placeholder="--"
                                                @update:modelValue="selectBenefit($event)"
                                    />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="form-col-12">
                    <label class="db-field-title">Benefits</label>
                    <div class="db-table-responsive border rounded-md overflow-x-auto">
                        <table class="db-table">
                            <thead class="db-table-head border-t-0">
                            <tr class="db-table-head-tr">
                                <th class="db-table-head-th">Name</th>
                            </tr>
                            </thead>
                            <tbody class="db-table-body">
                            <tr v-for="(item, index) of datatable" :key="index" class="db-table-body-tr">
                                <td class="db-table-body-td font-medium">
                                    {{ item.name }}
                                </td>

                                <td class="db-table-body-td">
                                    <SmIconDeleteComponent @click.prevent="removeBenefit(index)"/>
                                </td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="col-12">
                    <div class="flex flex-wrap gap-3 mt-4">
                        <button type="submit" class="db-btn py-2 text-white bg-primary">
                            <i class="lab lab-save"></i>
                            <span>{{ $t("label.save") }}</span>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</template>

<script>

import LoadingComponent from "../components/LoadingComponent.vue";
import statusEnum from "../../../enums/modules/statusEnum";
import appService from "../../../services/appService";
import SmIconDeleteComponent from "../components/buttons/SmIconDeleteComponent.vue";
import alertService from "../../../services/alertService";

export default {
    name: "RoyaltyShowComponent",
    components: {
        SmIconDeleteComponent,
        LoadingComponent
    },
    data() {
        return {
            loading: {
                isActive: false
            },
            datatable: [],
            benefitID: null,
            finalItem: null,
            selectedBenefit: null,
            enums: {
                statusEnum: statusEnum,
                statusEnumArray: {
                    [statusEnum.ACTIVE]: this.$t("label.active"),
                    [statusEnum.INACTIVE]: this.$t("label.inactive")
                }
            }
        }
    },
    computed: {
        royaltyPackage: function () {
            return this.$store.getters['royalty/show'];
        }
        , benefits: function () {
            return this.$store.getters['benefits/lists'];
        },
    },
    mounted() {
        this.loading.isActive = true;
        this.$store.dispatch("benefits/lists", {}).then().catch();
        this.$store.dispatch('royalty/show', this.$route.params.id).then(res => {
            res.data.data.benefits.forEach(benefit => {
                this.datatable.push({
                    name: benefit.name,
                    id: benefit.id
                });
            });
            this.loading.isActive = false;
        }).catch((error) => {
            this.loading.isActive = false;
        });
    },
    methods: {
        statusClass: function (status) {
            return appService.statusClass(status);
        },
        removeBenefit: function (benefitID) {
            this.datatable.splice(benefitID, 1);
        },
        selectBenefit: function (id) {
            const benefit = this.benefits.find(benefit => benefit.id === id);
            if (benefit) {
                this.selectedBenefit = {
                    name: benefit.name,
                    id: benefit.id,
                    mode: 'add'
                }
                this.benefitCheck();
            }
        },
        benefitCheck: function () {
            let benefitExits = null;
            if (this.selectedBenefit.mode === 'edit') {
                benefitExits = this.datatable[this.dataTableIndex];
            } else {
                if (this.datatable?.length > 0) {
                    benefitExits = this.datatable.find(benefit =>
                        benefit.id === this.selectedBenefit.id
                    );
                }
            }

            let finalItem = {
                name: this.selectedBenefit.name,
                id: this.selectedBenefit.id,
            }
            this.finalItem = finalItem;

            if (!benefitExits) {
                this.datatable.push(finalItem);
            } else {
                benefitExits.name = finalItem.name;
                benefitExits.id = finalItem.id;
            }
        },
        save: function () {
            try {
                const fd = new FormData();
                fd.append('benefits', JSON.stringify(this.datatable.map(item => item.id)));
                fd.append('id', this.$route.params.id);
                const tempId = this.$store.getters['item/temp'].temp_id;
                this.loading.isActive = true;
                this.$store.dispatch('royalty/saveBenefits', {
                    benefits: this.datatable.map(item => item.id),
                    id: this.$route.params.id
                }).then((res) => {
                    appService.sideDrawerHide();
                    this.loading.isActive = false;
                    alertService.successFlip((tempId === null ? 0 : 1), this.$t('menu.items'));
                }).catch((err) => {
                    this.loading.isActive = false;
                    this.errors = {};
                    if (err.response && err.response.data && err.response.data.errors) {
                        this.errors = err.response.data.errors;
                    } else {
                        alertService.error(err.response.data.message);
                    }
                })
            } catch (err) {
                this.loading.isActive = false;
                alertService.error(err)
            }
        },
    }
}
</script>
