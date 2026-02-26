<template>
    <LoadingComponent :props="loading" />
    <button type="button" @click="appService.modalShow('#earn_points_modal');" data-modal="#earn_points_modal" class="db-btn h-[37px] text-white bg-primary">
        <i class="lab lab-add-circle-line"></i>
        <span>Earn Points</span>
    </button>
    <div id="earn_points_modal" class="modal">
        <div class="modal-dialog">
            <div class="modal-header">
                <h3 class="modal-title">Earn points</h3>
                <button class="modal-close fa-solid fa-xmark text-xl text-slate-400 hover:text-red-500"
                    @click="reset"></button>
            </div>
            <div class="modal-body">
                <form @submit.prevent="save">
                    <div class="form-row">
                        <div class="form-col-12">
                            <label for="name" class="db-field-title required">Points</label>
                            <input v-model="props.form.points" v-bind:class="errors.points ? 'invalid' : ''" type="number"
                                id="name" class="db-field-control">
                            <small class="db-field-alert" v-if="errors.points">{{ errors.points }}</small>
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

import statusEnum from "../../../../enums/modules/statusEnum";
import appService from "../../../../services/appService";
import alertService from "../../../../services/alertService";
import SmModalCreateComponent from "../../components/buttons/SmModalCreateComponent.vue";
import LoadingComponent from "../../components/LoadingComponent.vue";

export default {
    name: "RoyaltyCustomerPointsAddComponent",
    components: { SmModalCreateComponent, LoadingComponent },
    props: ['props'],
    data() {
        return {
            loading: {
                isActive: false
            },
            addButton: {
                title: "Earn Points"
            },
            enums: {
                statusEnum: statusEnum,
                statusEnumArray: {
                    [statusEnum.ACTIVE]: this.$t("label.active"),
                    [statusEnum.INACTIVE]: this.$t("label.inactive")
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
        }
    },
    computed: {
        appService() {
            return appService
        }
    },
    mounted() {
    },
    methods: {
        reset: function () {
            appService.modalHide();
            this.$store.dispatch('royalty/reset').then().catch();
            this.errors = {};
            this.$props.props.form = {
                points: "",
            }
        },
        save: function () {
            try {
                const fd = new FormData();
                fd.append('points', this.props.form.points);
                fd.append('id', this.props.form.customer_id);
                this.loading.isActive = true;
                this.$store.dispatch('royaltyCustomer/earnPoints', {
                    form: fd,
                }).then((res) => {
                    appService.modalHide();
                    this.loading.isActive = false;
                    alertService.successFlip((tempId === null ? 0 : 1), 'Points earned successfully');
                    this.props.form = {
                        points: "",
                    }
                    this.errors = {};
                    this.$refs.imageProperty.value = null;
                }).catch(({response}) => {
                    this.loading.isActive = false;
                    if (response && response.data) {
                        Object.entries(response.data.data).forEach(([key, value]) => {
                            this.errors = {[key]: value};
                        });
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
