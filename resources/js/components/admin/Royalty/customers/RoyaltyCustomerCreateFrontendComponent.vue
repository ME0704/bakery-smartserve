<template>
    <header class="shadow-xs bg-white ff-header h-20">
        <div class="container flex flex-col lg:flex-row items-center justify-between">
            <div class="w-full flex items-center justify-between gap-3 xl:gap-8 lg:justify-start lg:w-fit">
                <img class="w-28 sm:w-40" :src="setting.theme_logo" alt="logo">
            </div>
        </div>
    </header>
    <p class="text-2xl  font-semibold text-center px-5" style="margin-top: 30px;margin-bottom: 30px">Rewards & Royalty Signup Form</p>
    <form @submit.prevent="save" style="margin-bottom: 150px">
        <div class="form-row px-5 md:px-0 md:w-3/4 md:mx-auto">
            <div class="form-col-12 sm:form-col-6">
                <label for="name" class="db-field-title required">{{
                        $t("label.name")
                    }}</label>
                <input v-model="form.name" v-bind:class="errors.name ? 'invalid' : ''" type="text"
                       id="name" class="db-field-control"/>
                <small class="db-field-alert" v-if="errors.name">{{
                        errors.name[0]
                    }}</small>
            </div>

            <div class="form-col-12 sm:form-col-6">
                <label for="email" class="db-field-title">{{
                        $t("label.email")
                    }}</label>
                <input v-model="form.email" v-bind:class="errors.email ? 'invalid' : ''" type="text"
                       id="email" class="db-field-control"/>
                <small class="db-field-alert" v-if="errors.email">{{
                        errors.email[0]
                    }}</small>
            </div>
            
            <div class="form-col-12 sm:form-col-6">
                <label for="phone" class="text-xs capitalize mb-1 text-heading required">{{ $t('label.phone') }}</label>
                <div :class="errors.phone ? 'invalid' : ''" class="db-field-control flex items-center">
                    <div class="w-fit flex-shrink-0 dropdown-group">
                        <button type="button" class="flex items-center gap-1 dropdown-btn">
                            {{ flag }}
                            <span class="whitespace-nowrap flex-shrink-0 text-xs">
                                        {{ form.country_code }}
                                    </span>
                            <input type="hidden" v-model="form.country_code">
                        </button>
                    </div>
                    <input v-model="form.phone" v-on:keypress="phoneNumber($event)" v-bind:class="errors.phone
                            ? 'invalid' : ''" type="text" id="phone" class="pl-2 text-sm w-full h-full"/>
                </div>
                <small class="db-field-alert" v-if="errors.phone">
                    {{ errors.phone[0] }}
                </small>
            </div>

            <div class="form-col-12 sm:form-col-6">
                <label class="db-field-title required">Date of Birth</label>
                <Datepicker hideInputIcon autoApply v-model="form.dob" :enableTimePicker="false"
                            :is24="false" :monthChangeOnScroll="false" utc="false"
                            :input-class-name="errors.dob ? 'invalid' : ''">
                    <template #am-pm-button="{ toggle, value }">
                        <button @click="toggle">{{ value }}</button>
                    </template>
                </Datepicker>
                <small class="db-field-alert" v-if="errors.dob">
                    {{ errors.dob[0] }}
                </small>
            </div>

            <div class="form-col-12 sm:form-col-6">
                <label for="city" class="db-field-title">City/Town</label>
                <input v-model="form.city" v-bind:class="errors.city ? 'invalid' : ''" type="text"
                       id="city" class="db-field-control"/>
                <small class="db-field-alert" v-if="errors.city">{{
                        errors.city[0]
                    }}</small>
            </div>
            <div class="form-col-12 sm:form-col-6" v-if="countryCodes">
                <label class="db-field-title required">Country</label>
                <vue-select class="db-field-control f-b-custom-select"
                            :options="countryCodes" v-model="this.form.country" value-by="country_name" label-by="country_name"
                            :closeOnSelect="true" :searchable="true" :clearOnClose="true" placeholder="--"
                            search-placeholder="--"/>
                <small class="db-field-alert" v-if="errors.country">{{ errors.country[0] }}</small>
            </div>

            <div class="form-col-12 sm:form-col-6">
                <label class="db-field-title required">Preferred Location for Rewards:</label>
                <vue-select class="db-field-control f-b-custom-select"
                            :options="branches" v-model="form.reward_location"
                            value-by="name" label-by="name"
                            :closeOnSelect="true" :searchable="true" :clearOnClose="true" placeholder="--"
                            search-placeholder="--"/>
                <small class="db-field-alert" v-if="errors.reward_location">{{ errors.reward_location[0] }}</small>
            </div>
            <div class="form-col-12 sm:form-col-6">
                <label class="db-field-title required">Preferred Contact Method</label>
                <vue-select class="db-field-control f-b-custom-select"
                            :options="contactMethods" v-model="form.contact_method" value-by="name" label-by="name"
                            :closeOnSelect="true" :searchable="true" :clearOnClose="true" placeholder="--"
                            search-placeholder="--"/>
                <small class="db-field-alert" v-if="errors.contact_method">{{ errors.contact_method[0] }}</small>
            </div>
            <div class="form-col-12 sm:form-col-6">
                <label class="db-field-title required">How did you hear about the Reward Program</label>
                <vue-select class="db-field-control f-b-custom-select"
                            :options="infoSources" v-model="form.info_source" value-by="name" label-by="name"
                            :closeOnSelect="true" :searchable="true" :clearOnClose="true" placeholder="--"
                            search-placeholder="--"/>
                <small class="db-field-alert" v-if="errors.info_source">{{ errors.info_source[0] }}</small>
            </div>
            <div class="form-col-12 sm:form-col-6" v-if="this.form.info_source ==='Friend'">
                <label class="db-field-title required">Referrer ID.</label>

                <vue-select class="db-field-control f-b-custom-select" v-model="this.form.referer" :options="royaltyCustomers" label-by="name"
                            :close-on-select="true"
                            :searchable="true"
                            :clear-on-close="true"
                            value-by="customer_id"
                            placeholder="--"
                            search-placeholder="--">
                    <template #label="{ selected }">
                        <template v-if="selected">
                            <div>{{ selected.name }} {{ selected.customer_id }}</div>
                        </template>
                        <template v-else>---</template>
                    </template>
                    <template #dropdown-item="{ option }">
                        <div>{{ option.name }} : {{ option.customer_id }}</div>
                    </template>
                </vue-select>


                <small class="db-field-alert" v-if="errors.info_source">{{ errors.info_source[0] }}</small>
            </div>

            <!--                <div class="form-col-12 sm:form-col-6">-->
            <!--                    <label class="db-field-title required" for="active">-->
            <!--                        {{ $t("label.status") }}-->
            <!--                    </label>-->
            <!--                    <div class="db-field-radio-group">-->
            <!--                        <div class="db-field-radio">-->
            <!--                            <div class="custom-radio">-->
            <!--                                <input :value="enums.statusEnum.ACTIVE" v-model="form.status" id="active"-->
            <!--                                       type="radio" class="custom-radio-field"/>-->
            <!--                                <span class="custom-radio-span"></span>-->
            <!--                            </div>-->
            <!--                            <label for="active" class="db-field-label">{{-->
            <!--                                    $t("label.active")-->
            <!--                                }}</label>-->
            <!--                        </div>-->
            <!--                        <div class="db-field-radio">-->
            <!--                            <div class="custom-radio">-->
            <!--                                <input :value="enums.statusEnum.INACTIVE" v-model="form.status" type="radio"-->
            <!--                                       id="inactive" class="custom-radio-field"/>-->
            <!--                                <span class="custom-radio-span"></span>-->
            <!--                            </div>-->
            <!--                            <label for="inactive" class="db-field-label">{{-->
            <!--                                    $t("label.inactive")-->
            <!--                                }}</label>-->
            <!--                        </div>-->
            <!--                    </div>-->
            <!--                    <small class="db-field-alert" v-if="errors.status">{{-->
            <!--                            errors.status[0]-->
            <!--                        }}</small>-->
            <!--                </div>-->
            <div class="form-col-12 sm:form-col-6 hidden">
                <label class="db-field-title required">Tier</label>
                <vue-select class="db-field-control f-b-custom-select"
                            :options="tiers" v-model="this.form.package_id" value-by="id" label-by="name"
                            :closeOnSelect="true" :searchable="true" :clearOnClose="true" placeholder="--"
                            search-placeholder="--"/>
                <small class="db-field-alert" v-if="errors.package_id">{{ errors.package_id[0] }}</small>
            </div>
            <div class="form-col-12 sm:form-col-12 flex gap-3 items-center ">
                <div class="custom-checkbox">
                    <input type="checkbox" class="custom-checkbox-field" id="enableSound"
                           :value="true"
                           :checked="this.form.accepted"
                           @change="setAccepted">
                    <i class="fa-solid fa-check custom-checkbox-icon"></i>
                </div>
                <label class="cursor-pointer" for="">I agree to <span data-modal="#terms_modal" class="text-primary hover:underline"> Terms & Conditions
                    .</span></label>
            </div>

            <div class="form-col-12">
                <div class="flex flex-wrap gap-3 mt-4">
                    <button :disabled="!this.form.accepted" type="submit" class="db-btn py-2 text-white bg-primary"
                            :class="{ 'cursor-not-allowed': !this.form.accepted }">
                        <i class="lab lab-save"></i>
                        <span>Join Reward Program</span>
                    </button>
                </div>
            </div>
        </div>
    </form>
    <TermsComponent/>
    <footer class="bg-primary fixed bottom-0 w-full">
        <div class="container">
            <div class="flex flex-col md:flex-row items-center justify-between gap-5 py-8">
                <p class="text-sm text-white">{{ setting.site_copyright }}</p>
            </div>
        </div>
    </footer>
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
import Datepicker from "@vuepic/vue-datepicker";
import {format} from "date-fns";
import TermsComponent from "./TermsComponent.vue";
import TableNavbarComponent from "../../../layouts/table/TableNavBarComponent.vue";
import BackendMenuComponent from "../../../layouts/backend/BackendMenuComponent.vue";
import TableCartComponent from "../../../layouts/table/TableCartComponent.vue";
import BackendNavbarComponent from "../../../layouts/backend/BackendNavbarComponent.vue";
import TableFooterComponent from "../../../layouts/table/TableFooterComponent.vue";

export default {
    name: "RoyaltyCustomerCreateFrontendComponent",
    components: {
        TableFooterComponent, BackendNavbarComponent, TableCartComponent, BackendMenuComponent, TableNavbarComponent,
        TermsComponent,
        Datepicker,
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
                isActive: false,
            },
            locations: ["Mophyz Churrasco Rodizio Kampala"],
            enums: {
                statusEnum: statusEnum,
                statusEnumArray: {
                    [statusEnum.ACTIVE]: this.$t("label.active"),
                    [statusEnum.INACTIVE]: this.$t("label.inactive"),
                },
            },
            errors: {},
            flag: "",
            form: {
                email: "",
                name: "",
                phone: "",
                reward_location: "",
                city: "",
                dob: "",
                country: null,
                country_code: "",
                contact_method: null,
                contact: null,
                status: statusEnum.ACTIVE,
                info_source: null,
                package_id: null,
                referer: null,
                accepted: false,
            },

            infoSources: [
                {name: "Website"},
                {name: "Social Media"},
                {name: "Friend"},
                {name: "Advertisement"},
                {name: "Other"}
            ],
        };
    },
    mounted() {
        this.loading.isActive = true;
        this.$store.dispatch('countryCode/lists').then().catch();
        this.$store.dispatch('royalty/lists').then().catch();
        this.$store.dispatch('branch/lists').then().catch();
        this.$store.dispatch('royaltyCustomer/lists').then().catch();
        this.$store.dispatch('company/lists').then(companyRes => {
            this.$store.dispatch('countryCode/show', companyRes.data.data.company_country_code).then(res => {
                if (this.form.country_code === "") {
                    this.form.country_code = res.data.data.calling_code;
                    this.country_code = res.data.data.calling_code;
                }
                this.flag = res.data.data.flag_emoji;
                this.loading.isActive = false;

            }).catch((err) => {
                this.loading.isActive = false;
            });
        }).catch((err) => {
            this.loading.isActive = false;
        });
        this.$store.dispatch('frontendSetting/lists').then(res => {
            this.loading.isActive = false;
        }).catch((err) => {
            this.loading.isActive = false;
        });
    },
    computed: {
        appService() {
            return appService
        },
        setting: function () {
            return this.$store.getters['frontendSetting/lists'];
        },
        addButton: function () {
            return {title: this.$t('button.add_customer')};
        },
        branches: function () {
            return this.$store.getters['branch/lists'];
        },
        countryCodes: function () {
            return this.$store.getters['countryCode/lists'];
        },
        royaltyCustomers: function () {
            return this.$store.getters['royaltyCustomer/lists'];
        },
        // tiers: function () {
        //     return this.$store.getters['royalty/lists'];
        // },
        tiers: function () {
            const tiers = this.$store.getters['royalty/lists'];
            this.form.package_id = tiers[0]?.id;
            return tiers;
        },
        contactMethods: function () {
            return [
                {name: "Email"},
                {name: "Phone"},
                {name: "SMS"}
            ]
        },
    },
    methods: {
        phoneNumber(e) {
            return appService.phoneNumber(e);
        },
        showTerms: function () {
            document.body.style.overflowY = "hidden";
            // appService.modalShow("#terms_modal");
        },
        setAccepted(event) {
            this.form.accepted = event.target.checked;
        },
        reset: function () {
            appService.sideDrawerHide();
            this.$store.dispatch("royaltyCustomer/reset").then().catch();
            this.errors = {};
            this.form = {
                email: "",
                name: "",
                phone: "",
                reward_location: "",
                city: "",
                dob: "",
                country: "",
                country_code: "",
                contact_method: null,
                contact: null,
                status: statusEnum.ACTIVE,
                package_id: null,
                info_source: null,
                referer: null,
                accepted: false,
            };
        },

        save: function () {
            try {
                const tempId = this.$store.getters["royaltyCustomer/temp"].temp_id;
                this.loading.isActive = true;
                this.form.status = statusEnum.INACTIVE;
                if (this.form.dob) {
                    this.form.dob = format(new Date(this.form.dob), "yyyy-MM-dd");
                }
                this.$store.dispatch("royaltyCustomer/saveFrontend", {form: this.form})
                    .then((res) => {
                        appService.sideDrawerHide();
                        this.loading.isActive = false;
                        alertService.successFlip(
                            tempId === null ? 0 : 1,
                            this.$t("menu.customers")
                        );
                        this.form = {
                            email: "",
                            name: "",
                            phone: "",
                            reward_location: "",
                            city: "",
                            dob: "",
                            country: null,
                            country_code: "",
                            contact_method: null,
                            contact: null,
                            status: statusEnum.ACTIVE,
                            info_source: null,
                            package_id: null,
                            referer: null,
                            accepted: false,
                        }
                        this.errors = {};
                    })
                    .catch((err) => {
                        this.loading.isActive = false;
                        this.errors = err.response.data.errors;
                    });

            } catch (err) {
                this.loading.isActive = false;
                alertService.error(err);
            }
        },
    },
}
</script>
<style scoped>
.db-breadcrumb {
    display: none;
}
</style>
