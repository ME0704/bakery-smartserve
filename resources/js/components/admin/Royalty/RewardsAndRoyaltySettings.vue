<template>
  <LoadingComponent :props="loading"/>

  <div id="company" class="db-card db-tab-div active">
    <div class="db-card-header">
      <h3 class="db-card-title">Royalty Settings</h3>
    </div>
    <div class="db-card-body">
      <p class="text-xl  font-semibold text-center px-5" style="margin-top: 30px;margin-bottom: 30px">Self Registration Link</p>
      <div class="flex justify-center items-center gap-10">
        <!--                <router-link :to="{ name: 'admin.royalty.customer.frontend.create' }" class="mx-10">-->
        <!--                    {{ qrcodeData.url }}-->
        <!--                </router-link>-->
        <i @click="copyText(qrcodeData.url)" class="fa-regular fa-clipboard text-primary cursor-pointer"><span class="ms-5">Copy Link</span></i>
      </div>

      <div class="text-center">
        <a class="db-table-action qr-code" :href="qrcodeData.qrcode" download>
          <img class="w-24 sm:w-30 mx-auto my-4" :src="qrcodeData.qrcode" alt="qrcode">
        </a>
      </div>
    </div>
  </div>

  <div id="company" class="db-card db-tab-div active">
    <div class="db-card-header">
      <h3 class="db-card-title">Royalty Points Exchange Rate.</h3>
    </div>
    <div class="db-card-body">
      <form @submit.prevent="save">
        <div class="form-row">
          <div class="form-col-12 sm:form-col-6">
            <label for="points" class="db-field-title required">Points</label>
            <input v-model="form.points" v-bind:class="errors.points ? 'invalid' : ''" type="number"
                   id="points" class="db-field-control"/>
            <small class="db-field-alert" v-if="errors.points">{{
                errors.points[0]
              }}</small>
          </div>

          <div class="form-col-12 sm:form-col-6">
            <label for="value" class="db-field-title required">Value in {{currency}}</label>
            <input v-model="form.value" v-bind:class="errors.value ? 'invalid' : ''" type="number"
                   id="value" class="db-field-control"/>
            <small class="db-field-alert" v-if="errors.value">{{
                errors.value[0]
              }}</small>
          </div>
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

import LoadingComponent from "../components/LoadingComponent.vue";
import otpTypeEnum from "../../../enums/modules/otpTypeEnum";
import otpDigitLimitEnum from "../../../enums/modules/otpDigitLimitEnum";
import otpExpireTimeEnum from "../../../enums/modules/otpExpireTimeEnum";
import alertService from "../../../services/alertService";

export default {
  name: "RewardsAndRoyaltySettings",
  components: {LoadingComponent},
  data() {
    return {
      loading: {
        isActive: false,
      },
      qrcodeData: {
        url: "",
        qrcode: "",
      },
      form: {
        points: 0,
        value: 0,
      },
      enums: {
        otpTypeEnum: otpTypeEnum,
        otpDigitLimitEnum: otpDigitLimitEnum,
        otpExpireTimeEnum: otpExpireTimeEnum,
      },
      errors: {},
      currency:null
    };
  },
  computed: {
    qrCode: function () {
      return this.$store.getters['royaltyCustomer/qrCode'];
    },
  },
  mounted() {
    try {
      this.loading.isActive = true;
      this.$store.dispatch('royaltyCustomer/qrCode').then(({data}) => {
        this.currency = data?.app_modules?.currency
        this.qrcodeData.url = data.data.url;
        this.qrcodeData.qrcode = data.data.qrcode;
      }).catch();
      this.$store.dispatch('royaltyCustomer/exchangeRate').then(res => {
        this.form.value = res.data.data.value;
        this.form.points = res.data.data.points;
      }).catch();
      this.loading.isActive = false;
    } catch (err) {
      this.loading.isActive = false;
      alertService.error(err);
    }
  },
  methods: {
    copyText(text) {
      navigator.clipboard.writeText(text)
          .then(() => {
            alertService.successInfo(1, this.$t("Link copied to clipboard!")
            );
          })
          .catch(err => {
            console.error('Failed to copy text:', err);
          });
    },
    save: function () {
      try {
        this.loading.isActive = true;
        this.$store.dispatch("royaltyCustomer/saveEchanageRate", this.form).then((res) => {
          this.loading.isActive = false;
          alertService.successFlip("Exchange rate saved successfully");
          this.errors = {};
        }).catch((err) => {
          this.loading.isActive = false;
          this.errors = err.response?.data?.errors;
        });
      } catch (err) {
        this.loading.isActive = false;
        alertService.error(err);
      }
    },
  },
};
</script>
