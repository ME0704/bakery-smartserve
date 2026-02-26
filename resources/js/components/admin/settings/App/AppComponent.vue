<template>
    <LoadingComponent :props="loading"/>

    <div id="company" class="db-card db-tab-div active">
        <div class="db-card-header">
            <h3 class="db-card-title">App Settings</h3>
        </div>
        <div class="db-card-body">
            <form @submit.prevent="save">
                <div class="form-row">
                    <div class="form-col-12 sm:form-col-6">
                        <label class="db-field-title required" for="enable">Dining Table Required.</label>
                        <div class="db-field-radio-group">
                            <div class="db-field-radio">
                                <div class="custom-radio">
                                    <input :value="enums.activityEnum.ENABLE" v-model="form.site_dining_table"
                                           id="online_payment_gateway_enable" type="radio" class="custom-radio-field"/>
                                    <span class="custom-radio-span"></span>
                                </div>
                                <label for="online_payment_gateway_enable" class="db-field-label">{{
                                        $t("label.enable")
                                    }}</label>
                            </div>
                            <div class="db-field-radio">
                                <div class="custom-radio">
                                    <input :value="enums.activityEnum.DISABLE" v-model="form.site_dining_table"
                                           type="radio" id="online_payment_gateway_disable" class="custom-radio-field"/>
                                    <span class="custom-radio-span"></span>
                                </div>
                                <label for="online_payment_gateway_disable" class="db-field-label">{{
                                        $t("label.disable")
                                    }}</label>
                            </div>
                        </div>
                        <small class="db-field-alert" v-if="errors.site_dining_table">{{
                                errors.site_dining_table[0]
                            }}</small>
                    </div>

                    <div class="form-col-12 sm:form-col-6">
                        <label class="db-field-title required" for="enable">POS Order & Pay</label>
                        <div class="db-field-radio-group">
                            <div class="db-field-radio">
                                <div class="custom-radio">
                                    <input :value="enums.activityEnum.ENABLE" v-model="form.site_order_and_pay"
                                           id="language_switch_enable" type="radio" class="custom-radio-field"/>
                                    <span class="custom-radio-span"></span>
                                </div>
                                <label for="language_switch_enable" class="db-field-label">{{
                                        $t("label.enable")
                                    }}</label>
                            </div>
                            <div class="db-field-radio">
                                <div class="custom-radio">
                                    <input :value="enums.activityEnum.DISABLE" v-model="form.site_order_and_pay"
                                           type="radio" id="language_switch_disable" class="custom-radio-field"/>
                                    <span class="custom-radio-span"></span>
                                </div>
                                <label for="language_switch_disable" class="db-field-label">{{
                                        $t("label.disable")
                                    }}</label>
                            </div>
                        </div>
                        <small class="db-field-alert" v-if="errors.site_order_and_pay">{{
                                errors.site_order_and_pay[0]
                            }}</small>
                    </div>
<!--                    <div class="form-col-12 sm:form-col-6">-->
<!--                        <label class="db-field-title required" for="enable">Token No.</label>-->
<!--                        <div class="db-field-radio-group">-->
<!--                            <div class="db-field-radio">-->
<!--                                <div class="custom-radio">-->
<!--                                    <input :value="enums.activityEnum.ENABLE" v-model="form.token"-->
<!--                                           id="token_enabled" type="radio" class="custom-radio-field"/>-->
<!--                                    <span class="custom-radio-span"></span>-->
<!--                                </div>-->
<!--                                <label for="token_enabled" class="db-field-label">{{-->
<!--                                        $t("label.enable")-->
<!--                                    }}</label>-->
<!--                            </div>-->
<!--                            <div class="db-field-radio">-->
<!--                                <div class="custom-radio">-->
<!--                                    <input :value="enums.activityEnum.DISABLE" v-model="form.token"-->
<!--                                           type="radio" id="token_d" class="custom-radio-field"/>-->
<!--                                    <span class="custom-radio-span"></span>-->
<!--                                </div>-->
<!--                                <label for="token_d" class="db-field-label">{{-->
<!--                                        $t("label.disable")-->
<!--                                    }}</label>-->
<!--                            </div>-->
<!--                        </div>-->
<!--                        <small class="db-field-alert" v-if="errors.token">{{-->
<!--                                errors.token[0]-->
<!--                            }}</small>-->
<!--                    </div>-->

                    <div class="form-col-12">
                        <button type="submit" class="db-btn text-white bg-primary">
                            <i class="lab lab-save"></i>
                            <span>{{ $t("button.save") }}</span>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</template>

<script>

import activityEnum from "../../../../enums/modules/activityEnum";
import LoadingComponent from "../../components/LoadingComponent";
import alertService from "../../../../services/alertService";
import appService from "../../../../services/appService";

export default {
    name: "AppComponent",
    components: {LoadingComponent},
    data() {
        return {
            loading: {
                isActive: false
            },
            form: {
                site_dining_table: null,
                site_order_and_pay: null,
                token: null,
                site_date_format: null,
                site_time_format: null,
                site_default_timezone: null,
                site_default_branch: null,
                site_default_currency: null,
                site_default_currency_symbol: null,
                site_default_language: null,
                site_language_switch: null,
                site_app_debug: null,
                site_auto_update: null,
                site_currency_position: null,
                site_email_verification: null,
                site_phone_verification: null,
                site_digit_after_decimal_point: null,
                site_google_map_key: null,
                site_copyright: null,
                site_online_payment_gateway: null,
                site_default_sms_gateway: null,
                site_food_preparation_time: null,
            },
            enums: {
                activityEnum: activityEnum,
            },
            errors: {}
        }
    },
    computed: {},
    mounted() {
        this.list();
    },
    methods: {
        floatNumber(e) {
            return appService.floatNumber(e);
        },
        list: function () {
            this.loading.isActive = true;
            this.$store.dispatch('site/lists').then(res => {
                this.form = {
                    site_order_and_pay: res.data.data.site_order_and_pay,
                    site_dining_table: res.data.data.site_dining_table,
                    token: res.data.data.token,
                    site_date_format: res.data.data.site_date_format,
                    site_time_format: res.data.data.site_time_format,
                    site_default_timezone: res.data.data.site_default_timezone,
                    site_default_branch: res.data.data.site_default_branch,
                    site_default_currency: res.data.data.site_default_currency,
                    site_default_currency_symbol: res.data.data.site_default_currency_symbol,
                    site_default_language: res.data.data.site_default_language,
                    site_language_switch: res.data.data.site_language_switch,
                    site_app_debug: res.data.data.site_app_debug,
                    site_auto_update: res.data.data.site_auto_update,
                    site_currency_position: res.data.data.site_currency_position,
                    site_email_verification: res.data.data.site_email_verification,
                    site_phone_verification: res.data.data.site_phone_verification,
                    site_digit_after_decimal_point: res.data.data.site_digit_after_decimal_point,
                    site_google_map_key: res.data.data.site_google_map_key,
                    site_copyright: res.data.data.site_copyright,
                    site_online_payment_gateway: res.data.data.site_online_payment_gateway,
                    site_default_sms_gateway: res.data.data.site_default_sms_gateway === 0 ? null : res.data.data.site_default_sms_gateway,
                    site_food_preparation_time: res.data.data.site_food_preparation_time,
                }
                this.loading.isActive = false;
            }).catch((err) => {
                this.loading.isActive = false;
            });

        },
        save: function () {
            try {
                this.loading.isActive = true;
                this.$store.dispatch("site/save", this.form).then((res) => {
                    this.loading.isActive = false;
                    alertService.successFlip(res.config.method === "put" ?? 0, this.$t("menu.site"));
                    this.list();
                    this.$store.dispatch('frontendSetting/lists').then().catch();
                    this.errors = {};
                }).catch((err) => {
                    this.loading.isActive = false;
                    this.errors = {};
                    if (err.response && err.response.data && err.response.data.errors) {
                        this.errors = err.response.data.errors;
                    } else {
                        alertService.error(err.response.data.message);
                    }
                });
            } catch (err) {
                this.loading.isActive = false;
                alertService.error(err);
            }
        },
    }
}
</script>
