<template>
  <LoadingComponent :props="loading"/>

  <div id="orderpayment" class="modal">
    <div class="modal-dialog max-w-[428px] w-full">
      <div class="modal-header pb-3 border-b border-[#D9DBE9]">
        <h3 class="capitalize font-medium">Order Payment</h3>
        <button class="modal-close fa-regular fa-circle-xmark" @click="reset"></button>
      </div>
      <div class="modal-body">
        <div class="mb-4">
          <div
              class="flex justify-between items-center h-12 w-full rounded-lg py-1.5 px-2 placeholder:text-[10px] placeholder:text-[#6E7191] bg-[#F7F7FC]">
            <span class="text-sm font-normal text-[#2E2F38]">Total Amount</span>
            <span class="text-primary text-base font-medium">{{
                currencyFormat(props.form.total,
                    setting.site_digit_after_decimal_point, setting.site_default_currency_symbol,
                    setting.site_currency_position)
              }}</span>
          </div>
        </div>
        <div class="mb-4">
          <h3 class="capitalize font-medium mb-2">Select Payment Method</h3>
          <nav class="flex flex-wrap gap-4 active-group">
            <button data-tab="#cash" type="button" v-for="(paymentMethod, index) in paymentMethods" :key="index"
                    class="other-tabBtn w-fit flex flex-col items-center gap-2 rounded-lg py-3 px-7 border bg-[#F7F7FC] border-[#F7F7FC]"
                    :class="props.form.pos_payment_method === paymentMethod.id ? 'active' : ''"
                    @click="setPaymentMethod(paymentMethod.id, 'cashInput')">
              <i class="lab lab-cash lab-font-size-24"></i>
              <span class="text-xs font-normal leading-none text-heading">{{ paymentMethod.name }}</span>
            </button>
          </nav>
        </div>
        <div id="cash" class="data-tab active">
          <div class="mb-4">
            <h3 class="capitalize font-medium mb-2">{{ $t("label.received_amount") }}</h3>
            <number-input-formatted v-model="paid"/>
            <!--            <input v-model="formattedTotal"-->
            <!--                   @change="handleInput" id="cashInput" ref="cashInput" v-on:keypress="floatNumber($event)"-->
            <!--                   class="h-12 w-full rounded-lg border py-1.5 px-4 border-[#D9DBE9] text-black">-->
          </div>
        </div>
        <div
            class="flex justify-between mb-4 items-center h-12 w-full rounded-lg py-1.5 px-2 placeholder:text-[10px] placeholder:text-[#6E7191] bg-[#F7F7FC]">
          <span class="text-sm font-normal text-[#2E2F38]">Change</span>
          <span class="text-primary text-base font-medium">{{
              currencyFormat(change,
                  setting.site_digit_after_decimal_point, setting.site_default_currency_symbol,
                  setting.site_currency_position)
            }}</span>
        </div>
        <button @click="confirmOrder" type="button"
                class="rounded-3xl text-base py-2 px-3 font-medium w-full text-white bg-primary">Confirm & Print Reciept
        </button>
      </div>
    </div>
  </div>

  <ReceiptComponent :order="order"/>
</template>
<script>
import LoadingComponent from "../components/LoadingComponent";
import appService from "../../../services/appService";
import alertService from "../../../services/alertService";
import posPaymentMethodEnum from "../../../enums/modules/posPaymentMethodEnum";
import sourceEnum from "../../../enums/modules/sourceEnum";
import isAdvanceOrderEnum from "../../../enums/modules/isAdvanceOrderEnum";
import orderTypeEnum from "../../../enums/modules/orderTypeEnum";
import {SwiperSlide} from "swiper/vue";
import activityEnum from "../../../enums/modules/activityEnum";
import ReceiptComponent from "./ReceiptComponent.vue";
import {addThousandsSeparators, removeNonNumeric} from "../../../utils/functions";
import NumberInputFormatted from "../../custom/number-input-formatted.vue";

export default {
  name: "PaymentComponent",
  components: {NumberInputFormatted, SwiperSlide, LoadingComponent, ReceiptComponent},
  props: {
    props: Object,
  },
  data() {
    return {
      loading: {
        isActive: false,
      },
      order: {},
      paid: "",
      received: "",
      posPaymentMethodEnum: posPaymentMethodEnum,
      inputIdName: "cashInput"
    };
  },
  computed: {
    setting: function () {
      return this.$store.getters['frontendSetting/lists'];
    },
    site: function () {
      return this.$store.getters['site/lists'];
    },
    formattedTotal: {
      get() {
        return this.formatWithSeparator(this.paid);
      },
      set(value) {
        this.paid = this.removeNonNumeric(value);
      },
    },
    change: function () {
      return Math.abs(this.paid - this.removeNonNumeric(this.props.form.total));
    },
    paymentMethods: function () {
      return this.$store.getters['user/paymentMethods'];
    },
  },
  mounted() {
    this.loading.isActive = true;
    this.$store.dispatch('user/paymentMethodsList').then(_ => {
      this.loading.isActive = false;
    }).catch(_ => {
      this.loading.isActive = false;
    });
    this.$store.dispatch('site/lists').then(_ => {
      this.loading.isActive = false;
    }).catch(_ => {
      this.loading.isActive = false;
    });
  },
  watch: {
    paid(newValue, oldValue) {
      this.handleValueChange(newValue);
    }
  },
  methods: {
    addThousandsSeparators,
    currencyFormat: function (amount, decimal, currency, position) {
      return appService.currencyFormat(amount, decimal, currency, position);
    },
    handleValueChange(value) {
      // console.log("New processed value:", value);
    },
    removeNonNumeric(value) {
      if (typeof value == "string") {
        return value.replace(/[^0-9.]/g, '');
      }
      return value
    },
    formatWithSeparator(value) {
      if (!value) return '';
      const parts = value.toString().split('.');
      parts[0] = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, ',');
      return parts.join('.');
    },
    handleInput(event) {
      const value = event.target.value;
      console.log(value)
      this.paid = this.removeNonNumeric(value);
    },
    floatNumber(e) {
      return appService.floatNumber(e);
    },
    reset: function () {
      Object.keys(this.$refs).forEach(refName => {
        if (this.$refs[refName].value !== undefined) {
          this.$refs[refName].value = "";
        }
      });
      this.$props.props.form.pos_payment_note = "";
      appService.modalHide('#orderpayment');
    },
    setPaymentMethod: function (method, Idname = "") {

      this.$props.props.form.pos_payment_method = method;
      this.$props.props.form.pos_payment_note = "";
    },
    confirmOrder: function () {
      try {
        // if (this.$props.props.form.pos_payment_method === this.posPaymentMethodEnum.CASH && this.$refs.cashInput.value) {
        if (this.$props.props.form.pos_payment_method === this.posPaymentMethodEnum.CASH && this.paid) {
          this.$props.props.form.pos_received_amount = this.paid;
        } else {
          this.$props.props.form.pos_received_amount = null;
        }
        if (this.site.site_dining_table !== activityEnum.ENABLE) {
          delete this.$props.props.form.dining_table_id;
        }

        this.$props.props.form.pos_payment_note = "";
        if (this.paid !== "") {
          this.$props.props.form.paid = this.paid;
        }
        if (this.change !== "") {
          this.$props.props.form.change = removeNonNumeric(this.change);
        }

        this.$store.dispatch("defaultAccess/show").then((res) => {
          this.$props.props.form.branch_id = res.data.data.branch_id;
          this.$store.dispatch('posOrder/save', this.$props.props.form).then(orderResponse => {
            this.$props.props.form.token = "";
            this.$props.props.form.subtotal = null;
            this.$props.props.form.discount = 0;
            this.$props.props.form.delivery_time = null;
            this.$props.props.form.delivery_charge = null;
            this.$props.props.form.total = 0;
            this.$props.props.form.order_type = orderTypeEnum.TAKEAWAY;
            this.$props.props.form.is_advance_order = isAdvanceOrderEnum.NO;
            this.$props.props.form.source = sourceEnum.POS;
            this.$props.props.form.address_id = null;
            this.$props.props.form.dining_table_id = null;
            this.$props.props.form.coupon_id = null;
            this.$props.props.form.items = [];
            this.$props.props.form.pos_payment_method = this.posPaymentMethodEnum.CASH;
            this.$props.props.form.pos_payment_note = null;
            this.$props.props.form.pos_received_amount = null;
            appService.modalHide('#orderpayment');
            this.$store.dispatch('posCart/resetCart').then(res => {
              this.loading.isActive = false;
            }).catch();
            this.$store.dispatch('posOrder/show', orderResponse.data.data.id).then(res => {
              this.order = res.data.data;
              this.loading.isActive = false;
            }).catch((error) => {
              this.loading.isActive = false;
              alertService.error(error.response.data.message);
            });
            this.reset();
            appService.modalShow('#receiptModal');
          }).catch((err) => {
            this.loading.isActive = false;
            const message = err.response.data?.message
            if (message) {
              alertService.error(message);
            }
            if (typeof err.response.data.errors === 'object') {
              _.forEach(err.response.data.errors, (error) => {
                alertService.error(error[0]);
              });
            }
          });
        }).catch((err) => {
          this.loading.isActive = false;
        });

      } catch (err) {
        this.loading.isActive = false;
        alertService.error(err);
      }
    },
  },
};
</script>
