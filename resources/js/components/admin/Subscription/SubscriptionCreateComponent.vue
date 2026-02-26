<template>
    <LoadingComponent :props="loading"/>
    <div class="col-12">
        <div v-if="!hasActive" class="mb-4 bg-red-100 p-2 pl-4 rounded">
            <h2>Select a Plan</h2>
            <p>Your current subscription has expired. Please select and pay for a new
                subscription to
                continue using the system. Thank you.</p></div>

        <div v-if="hasActive" class="mb-4 bg-red-100 p-2 pl-4 rounded">
            <p>Select package to add to your existing subscription.</p></div>

        <form @submit.prevent="save" class="block w-full">
            <div class="w-full">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-2 w-full justify-between">
                    <div v-for="(plan, index) in packages" :key="plan.id"
                         @click="setSelected(index)" data-modal="#subscriptionModal"
                         :class="['block flex-1 border border-gray-200 rounded-lg shadow cursor-pointer', plan.selected ? 'bg-[#FFE6D2]' : 'bg-white']">
                        <div class="w-full bg-[#FF8C4B] py-3 rounded-t-lg text-white text-center">
                            {{ plan.name }}
                        </div>
                        <div class="my-8">
                            <p class="text-3xl font-extrabold text-center my-5">UGX {{ formatWithSeparator(plan.amount) }}</p>
                            <p class="text-gray-700 text-center">Pay every {{ plan.duration }} month(s)</p>
                            <p class="text-gray-700 text-center">Access to all features</p>
                            <p class="text-gray-700 text-center">24/7 Support</p>
                        </div>
                        <div data-modal="#subscriptionModal" @click="setSelected(index)" class="db-btn py-2 bg-orange-400 mt-5 text-white  w-full">
                            <i class="lab lab-fill-save"></i>
                            <span>SELECT</span>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <div id="subscriptionModal" class="modal">
        <div class="modal-dialog">
            <div class="modal-header">
                <h3 class="modal-title">Add subscription.</h3>
                <button class="modal-close fa-solid fa-xmark text-xl text-slate-400 hover:text-red-500"
                        @click="reset"></button>
            </div>
            <SubscriptionPaymentCreateModalComponent :package="selected" @addPayment="save"/>
        </div>
    </div>
</template>
<script>
import SmSidebarModalCreateComponent from "../components/buttons/SmSidebarModalCreateComponent";
import LoadingComponent from "../components/LoadingComponent";
import alertService from "../../../services/alertService";
import appService from "../../../services/appService";

import activityEnum from "../../../enums/modules/activityEnum";
import askEnum from "../../../enums/modules/askEnum";
import statusEnum from "../../../enums/modules/statusEnum";
import isRecurringEnum from "../../../enums/modules/isRecuringEnum";

import {addMonths, format} from "date-fns";
import {formatWithSeparator} from "../../../utils/functions";
import PosPaymentCreateComponent from "../pos/PosPaymentCreateComponent.vue";
import SubscriptionPaymentCreateModalComponent from "./SubscriptionPaymentCreateModalComponent.vue";

export default {
    name: "ExpenseCreateComponent",
    components: {SubscriptionPaymentCreateModalComponent, PosPaymentCreateComponent, SmSidebarModalCreateComponent, LoadingComponent,},
    data() {
        return {
            tag: "",
            loading: {
                isActive: false
            },
            modal: {
                isShowModal: false
            },
            props: {
                form: {}
            },
            businessID: null,
            project_id: null,
            addButton: {
                title: 'Add Expense'
            },
            enums: {
                statusEnum: statusEnum,
                askEnum: isRecurringEnum,
                activityEnum: activityEnum,
                statusEnumArray: {
                    [statusEnum.ACTIVE]: this.$t("label.active"),
                    [statusEnum.INACTIVE]: this.$t("label.inactive")
                },
                askEnumArray: {
                    [askEnum.YES]: this.$t("label.yes"),
                    [askEnum.NO]: this.$t("label.no")
                },
                activityEnumArray: {
                    [activityEnum.ENABLE]: this.$t("label.enable"),
                    [activityEnum.DISABLE]: this.$t("label.disable")
                }
            },
            errors: {},
            productCategories: [],
            categories: [],
            productBrands: [],
            taxes: [],
            barcodes: [],
            recurringOptions: [],
            paymentMethods: [],
            cardBg: "bg-white",
            selected: {}
        }
    },
    computed: {
        hasActive: function () {
            return this.$store.getters['subscriptions/hasActive'];
        },
        packages: function () {
            return this.$store.getters['subscriptions/plans'];
        },
    },
    mounted() {
        this.loading.isActive = true;
        this.$store.dispatch('subscriptions/plans').then().catch()
        this.$store.dispatch('subscriptions/hasActive').then(res => {
            this.businessID = res.data.app_modules.business_id;
            this.project_id = res.data.app_modules.project_id;
            this.loading.isActive = false;
        }).catch((err) => {
            this.loading.isActive = false;
        });
    },
    methods: {
        formatWithSeparator,
        setSelected: function (index) {
            this.packages.forEach((item, i) => {
                item.selected = i === index;
            })
            this.selected = this.packages[index];
            this.selected.startsOn = format(new Date(), "dd/MM/yyyy");
            const months = this.selected.duration
            const endsOn = addMonths(new Date(), parseInt(months));
            this.selected.months = months;
            this.selected.charges = 0.04 * this.selected.amount;
            this.selected.total = this.selected.amount + this.selected.charges;
            this.selected.endsOn = format(endsOn, "dd/MM/yyyy");
            appService.modalShow('#subscriptionModal');
        },
        reset: function () {
            appService.modalHide()
        },
        handleDate: function (e) {
            if (e) {
                this.props.form.date = e[0];
            }
        },
        save: function (data) {
            this.loading.isActive = true;
            data.business_id = this.businessID;
            data.project_id = this.project_id;
            try {
                this.$store.dispatch('subscriptions/save', data).then((res) => {
                    appService.modalHide()
                    alertService.success("Subscription created pending confirmation");
                    this.loading.isActive = false;
                    this.$router.push({name: 'admin.subscriptions'});
                }).catch((error) => {
                    alertService.error("Something went wrong. Try again");
                    this.loading.isActive = false;
                })
            } catch (err) {
                this.loading.isActive = false;
            }
        }
    }
}
</script>
