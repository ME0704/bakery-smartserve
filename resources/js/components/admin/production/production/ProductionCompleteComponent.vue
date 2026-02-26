<template>
    <LoadingComponent :props="loading"/>
    <!--    <SmModalCreateComponent :props="addButton"/>-->

    <div id="complete-modal" class="modal">
        <div class="modal-dialog">
            <div class="modal-header">
                <h3 class="modal-title">Complete Production Process</h3>
                <button class="modal-close fa-solid fa-xmark text-xl text-slate-400 hover:text-red-500"
                        @click="reset"></button>
            </div>
            <div class="modal-body">
                <form @submit.prevent="complete">
                    <div class="form-row">
                        <div class="form-col-12">
                            <label for="quantity" class="db-field-title required">Expected Results</label>
                            <input v-model="props.form.quantity" v-bind:class="errors.quantity ? 'invalid' : ''" type="number" readonly
                                   id="quantity" class="db-field-control">
                            <small class="db-field-alert" v-if="errors.quantity">{{ errors.quantity[0] }}</small>
                        </div>
                        <div class="form-col-12">
                            <label for="actual_quantity" class="db-field-title required">Actual Results</label>
                            <input v-model="props.form.actual_quantity" v-bind:class="errors.actual_quantity ? 'invalid' : ''" type="number"
                                   id="actual_quantity" class="db-field-control">
                            <small class="db-field-alert" v-if="errors.actual_quantity">{{ errors.actual_quantity[0] }}</small>
                        </div>

                        <div class="form-col-12 sm:form-col-12">
                            <label for="damage_type" class="db-field-title ">
                                Damage Type
                            </label>
                            <vue-select ref="damage_type" class="db-field-control f-b-custom-select"
                                        id="damage_type" v-bind:class="errors.damage_type ? 'invalid' : ''"
                                        v-model="props.form.damage_type" :options="['Ingredients','Finished Product']" :closeOnSelect="true" :searchable="true"
                                        :clearOnClose="true"
                                        placeholder="--"
                                        search-placeholder="--"/>

                            <small class="db-field-alert" v-if="errors.damage_type">
                                {{ errors.damage_type[0] }}
                            </small>
                        </div>
                        <div class="form-col-12">
                            <label for="damage_result" class="db-field-title ">Damage Results</label>
                            <input v-model="props.form.damage_result" v-bind:class="errors.damage_result ? 'invalid' : ''" type="text"
                                   id="damage_result" class="db-field-control">
                            <small class="db-field-alert" v-if="errors.damage_result">{{ errors.damage_result[0] }}</small>
                        </div>
                        <div class="form-col-12">
                            <label for="damage_reason" class="db-field-title ">Damage Reason</label>
                            <!--                            <input v-model="props.form.damage_reason" v-bind:class="errors.damage_reason ? 'invalid' : ''" type="text"-->
                            <!--                                   id="damage_reason" class="db-field-control">-->
                            <textarea v-model="props.form.damage_reason" v-bind:class="errors.caution ? 'invalid' : ''"
                                      id="caution" rows="2" class="db-field-control"></textarea>
                            <small class="db-field-alert" v-if="errors.damage_reason">{{ errors.damage_reason[0] }}</small>
                        </div>

                        <div class="form-col-12">
                            <div class="modal-btns">
                                <button type="button" class="modal-btn-outline modal-close" @click="reset">
                                    <i class="lab lab-fill-close-circle"></i>
                                    <span>{{ $t('button.close') }}</span>
                                </button>

                                <button type="submit" class="db-btn py-2 text-white bg-primary">
                                    <i class="lab lab-fill-save"></i>
                                    <span>{{ $t('button.save') }}</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</template>
<script>

import SmModalCreateComponent from "../../components/buttons/SmModalCreateComponent.vue";
import LoadingComponent from "../../components/LoadingComponent.vue";
import statusEnum from "../../../../enums/modules/statusEnum";
import alertService from "../../../../services/alertService";
import appService from "../../../../services/appService";
import productionProcessEnum from "../../../../enums/modules/productionProcessEnum";
import ProductionProcessEnum from "../../../../enums/modules/productionProcessEnum";
import Datepicker from "@vuepic/vue-datepicker";
import {format} from "date-fns";

export default {
    name: "ProductionCompleteComponent",
    components: {Datepicker, SmModalCreateComponent, LoadingComponent},
    props: ['props'],
    data() {
        return {
            loading: {
                isActive: false
            },
            addButton: {
                title: "Add Production Process"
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
            search: {
                status: statusEnum.ACTIVE,
                parent_id: 0,
                order_column: 'id',
                order_type: 'desc'
            },
            image: "",
            errors: {},
            form: {
                name: "",
                item_id: null,
                ingredients: null,
                status: statusEnum.ACTIVE,
            }
        }
    },
    computed: {
        ProductionProcessEnum() {
            return ProductionProcessEnum
        },
        items: function () {
            return this.$store.getters['productionProcess/items'];
        },

        ingredients: function () {
            return this.$store.getters['productionProcess/ingredients'];
        },
    },
    mounted() {
        this.$store.dispatch('productionProcess/items').then().catch();
    },
    methods: {
        reset: function () {
            appService.modalHide();
            this.$store.dispatch('productionProcess/reset').then().catch();
            this.errors = {};
            this.$props.props.form = {
                setup_id: null,
                quantity: "",
                ingredients: null,
                schedule_start_date: null,
                status: ProductionProcessEnum.PROCESSING,
            }
        },
        save: function () {
            try {
                const tempId = this.$store.getters['productionProcess/temp'].temp_id;
                this.loading.isActive = true;
                const form = {
                    setup_id: this.props.form.setup_id,
                    quantity: this.props.form.quantity,
                    status: this.props.form.status,
                }
                if (this.props.form.status === ProductionProcessEnum.SCHEDULED) {
                    form.schedule_start_date = format(new Date(this.props.form.schedule_start_date), "yyyy-MM-dd");
                }
                this.$store.dispatch('productionProcess/save', {
                    form,
                    search: this.props.search
                }).then((res) => {
                    appService.modalHide();
                    this.loading.isActive = false;
                    alertService.successFlip((tempId === null ? 0 : 1), 'Saved Successfully');
                    this.$props.props.form = {
                        setup_id: null,
                        quantity: "",
                        schedule_start_date: null,
                        status: ProductionProcessEnum.PROCESSING,
                    }
                    this.image = "";
                    this.errors = {};
                }).catch(({response}) => {
                    this.loading.isActive = false;
                    if (response?.data) {
                        this.errors = response.data.errors;
                    }
                })
            } catch (err) {
                this.loading.isActive = false;
                alertService.error(err)
            }
        },
        complete: function () {
            try {
                const tempId = this.$store.getters['productionProcess/temp'].temp_id;
                this.loading.isActive = true;
                const form = {
                    actual_quantity: this.props.form.actual_quantity,
                    status: productionProcessEnum.COMPLETED,
                }
                if (this.props.form.damage_type) {
                    form.damage_type = this.props.form.damage_type;
                }
                if (this.props.form.damage_result) {
                    form.damage_result = this.props.form.damage_result;
                }
                if (this.props.form.damage_reason) {
                    form.damage_reason = this.props.form.damage_reason;
                }
                this.$store.dispatch('productionProcess/save', {
                    form,
                    search: this.props.search
                }).then((res) => {
                    appService.modalHide();
                    this.loading.isActive = false;
                    alertService.successFlip((tempId === null ? 0 : 1), 'Saved Successfully');
                    this.$props.props.form = {
                        setup_id: null,
                        quantity: "",
                        schedule_start_date: null,
                        status: ProductionProcessEnum.PROCESSING,
                    }
                    this.image = "";
                    this.errors = {};
                }).catch(({response}) => {
                    this.loading.isActive = false;
                    if (response?.data) {
                        this.errors = response.data.errors;
                    }
                })
            } catch (err) {
                this.loading.isActive = false;
                alertService.error(err)
            }
        }
    }
}
</script>
<style>
.multiselect__tag-icon {
    color: white !important;
}

.multiselect__tag {
    background-color: #f79a22 !important;
    color: white !important;
}
</style>
