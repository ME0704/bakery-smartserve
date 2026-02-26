<template>
    <LoadingComponent :props="loading"/>
    <div class="modal-body space-y-2">
        <h2 class="text-xl font-bold text-center"> Summary</h2>
        <div class="grid grid-cols-2 gap-2">
            <p class="font-bold">Sub Total Due:</p>
            <p>UGX {{ formatWithSeparator(package.amount) }}</p>
            <p class="font-bold">Starting on:</p>
            <p>{{ package.startsOn }}</p>
            <p class="font-bold">Ending on:</p>
            <p>{{ package.endsOn }}</p>
            <p class="font-bold">Period:</p>
            <p>{{ package.months }} Month(s)</p>
            <p class="font-bold">Charges & Tax:</p>
            <p>UGX {{ formatWithSeparator(package.charges) }}</p>
            <p class="font-bold">Total Amount:</p>
            <p>UGX {{ formatWithSeparator(package.total) }}</p>
        </div>
        <div>
            <!--            <p> NB: Cancel anytime visiting the subscription page in You Account.</p>-->
            <p> By clicking "Pay Now you agree took Terms and conditions</p>
        </div>
        <div class="form-col-12 my-5">
            <label for="phone" class="db-field-title font-bold">MTN or Airtel Mobile Money Number.</label>
<!--            <div :class="errors.phone ? 'invalid' : ''" class="db-field-control flex items-center">-->
<!--                <div class="w-fit flex-shrink-0 dropdown-group">-->
<!--                    <button type="button" class="flex items-center gap-1 dropdown-btn">-->
<!--                        {{ flag }}-->
<!--                        <span class="whitespace-nowrap flex-shrink-0 text-xs">-->
<!--                                        {{ props.form.country_code }}-->
<!--                                    </span>-->
<!--                        <input type="hidden" v-model="props.form.country_code">-->
<!--                    </button>-->
<!--                </div>-->
<!--                <input v-model="props.form.phone" v-on:keypress="phoneNumber($event)" v-bind:class="errors.phone-->
<!--                                    ? 'invalid' : ''" type="text" id="phone"  class="pl-2 text-sm w-full h-full" />-->
<!--            </div>-->
            <div :class="errors.phone ? 'invalid' : ''" class="db-field-control flex items-center">
                <div class="w-fit flex-shrink-0 dropdown-group">
                    <button disabled type="button" class="flex items-center  dropdown-btn">
                        {{ form.flag }}
                        <span class="whitespace-nowrap flex-shrink-0 text-xs">+256</span>
                        <!--                        <i class="fa-solid fa-caret-down text-xs"></i>-->
                    </button>
                    <ul
                        class="p-1.5 w-24 rounded-lg shadow-xl absolute top-8 -left-4 z-10 border border-gray-200 bg-white hidden dropdown-list !h-52 !overflow-x-hidden !overflow-y-auto thin-scrolling">
                        <li v-for="countryCode in countryCodes" @click="change(countryCode)"
                            class="flex items-center gap-2 p-1.5 rounded-md cursor-pointer hover:bg-gray-100">
                            {{ countryCode.flag_emoji }}
                            <span class="whitespace-nowrap text-xs">{{ site.company_calling_code }}</span>
                        </li>
                    </ul>
                </div>
                <input v-model="form.phone" v-on:keypress="phoneNumber($event)" v-bind:class="errors.phone
                                ? 'invalid' : ''" type="text" id="phone" class="pl-2 text-sm w-full h-full"/>
            </div>
            <p class="text-sm italic my-5">Make sure you have at least <span class="font-bold">UGX {{ addThousandsSeparators(this.telcoCharges +
                this.package.total)
                }}</span> on
                your mobile
                money account.</p>
            <div class="w-3/4 mx-auto py-5"><img src="/Mobile_Money_Banner.png" alt="phone" class=""/></div>

            <small class="db-field-alert" v-if="errors.phone">
                {{ errors.phone[0] }}
            </small>
        </div>
        <button @click="save" :disabled="!validPhone" class="db-btn py-2 mt-5 text-white bg-orange-400 w-full">
            <i class="lab lab-fill-save"></i>
            <span>PAY NOW</span>
        </button>
    </div>
</template>
<script>

import LoadingComponent from "../components/LoadingComponent.vue";
import {addThousandsSeparators, formatWithSeparator} from "../../../utils/functions";
import appService from "../../../services/appService";

export default {
    name: "SubscriptionPaymentCreateModalComponent",
    components: {LoadingComponent}, props: {package: Object},
    emits: ['addPayment'],
    data() {
        return {
            loading: {
                isActive: false,
            },
            form: {
                amount: 0,
                phone: "",
                country_code: "",
                calling_code: "",
                flag: "",
                package: {},
            },
            errors: {},
        };
    },
    mounted() {
        this.loading.isActive = true;
        this.$store.dispatch('company/lists').then(_ => {
            this.loading.isActive = false;
        }).catch(_ => {
            this.loading.isActive = false;
        });
        this.$store.dispatch('countryCode/lists');
        this.$store.dispatch('company/lists').then(companyRes => {
            this.form.phone = companyRes.data.data.company_phone;
            this.form.calling_code = res.data.data.company_calling_code;
            this.$store.dispatch('countryCode/show', companyRes.data.data.company_country_code).then(res => {
                this.form.country_code = res.data.data.calling_code;
                this.form.calling_code = res.data.data.calling_code;
                this.form.flag = res.data.data.flag_emoji;
                this.form.flag = res.data.data.flag_emoji;
                this.loading.isActive = false;
            }).catch((err) => {
                this.loading.isActive = false;
            });
        }).catch((err) => {
            this.loading.isActive = false;
        });
    },
    computed: {
        site: function () {
            return this.$store.getters['company/lists'];
        },
        countryCodes: function () {
            return this.$store.getters['countryCode/lists'];
        },
        validPhone: function () {
            return this.form.phone.length === 9;
        },
        telcoCharges: function () {
            const amount = this.package?.total ?? 0;

            if (typeof amount !== 'number' || isNaN(amount)) {
                return 0;
            }

            if (amount >= 500 && amount <= 2500) return 120;
            if (amount >= 2501 && amount <= 5000) return 150;
            if (amount >= 5001 && amount <= 15000) return 550;
            if (amount >= 15001 && amount <= 30000) return 650;
            if (amount >= 30001 && amount <= 45000) return 750;
            if (amount >= 45001 && amount <= 60000) return 850;
            if (amount >= 60001 && amount <= 125000) return 950;
            if (amount >= 125001 && amount <= 250000) return 1050;
            if (amount >= 250001 && amount <= 500000) return 1300;

            return 3350;

            // Default case
            // const amount = this.package?.total
            // if (amount >= 500 && amount <= 2500) {
            //     return 120
            // } else if (amount >= 2501 && amount <= 5000) {
            //     return 150
            // } else if (amount >= 5001 && amount <= 15000) {
            //     return 550
            // } else if (amount >= 15001 && amount <= 30000) {
            //     return 650
            // } else if (amount >= 30001 && amount <= 45000) {
            //     return 750
            // } else if (amount >= 45001 && amount <= 60000) {
            //     return 850
            // } else if (amount >= 60001 && amount <= 125000) {
            //     return 950
            // } else if (amount >= 125001 && amount <= 250000) {
            //     return 1050
            // } else if (amount >= 250001 && amount <= 500000) {
            //     return 1300
            // } else {
            //     return 3350
            // }
        }
    },
    methods: {
        addThousandsSeparators,
        formatWithSeparator,
        phoneNumber(e) {
            return appService.phoneNumber(e);
        },
        change: function (e) {
            this.form.flag = e.flag_emoji;
            this.form.country_code = e.calling_code;
        },
        save: function () {
            this.$emit('addPayment', this.form)
        }
    },
    watch: {
        package: {
            immediate: true,
            handler(newValue, oldValue) {
                // this.form.package = newValue
                this.form = {...this.form, ...newValue}
            }
        },
        'form': function (val, oldVal) {
            // console.log(val)
        }
    },
};
</script>
