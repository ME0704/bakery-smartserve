<template>
  <LoadingComponent :props="loading"/>
  <SmModalCreateComponent :props="addButton"/>

  <div id="modal" class="modal">
    <div class="modal-dialog">
      <div class="modal-header">
        <h3 class="modal-title">Production Process</h3>
        <button class="modal-close fa-solid fa-xmark text-xl text-slate-400 hover:text-red-500"
                @click="reset"></button>
      </div>
      <div class="modal-body">
        <form @submit.prevent="save">
          <div class="form-row">
            <div class="form-col-12 sm:form-col-12">
              <label for="item" class="db-field-title required">
                Production Name
              </label>
              <vue-select ref="item" class="db-field-control f-b-custom-select"
                          id="item" v-bind:class="errors.setup_id ? 'invalid' : ''"
                          v-model="props.form.setup_id" :options="items" label-by="name"
                          value-by="id" :closeOnSelect="true" :searchable="true" :clearOnClose="true"
                          placeholder="--"
                          search-placeholder="--"/>

              <small class="db-field-alert" v-if="errors.setup_id">
                {{ errors.setup_id[0] }}
              </small>
            </div>
            <div class="form-col-12">
              <label for="name" class="db-field-title required">Quantity</label>
              <number-input-formatted id="name" v-model="props.form.quantity"/>
              <small class="db-field-alert" v-if="errors.quantity">{{ errors.quantity[0] }}</small>
              <small class="db-field-alert" v-if="quantityError">{{ quantityError }}</small>
            </div>

            <div class="form-col-12 sm:form-col-12">
              <label class="db-field-title required" for="active">
                Production Status
              </label>
              <div class="db-field-radio-group">
                <div class="db-field-radio">
                  <div class="custom-radio">
                    <input :value="enums.statusEnum.PROCESSING" v-model="props.form.status" type="radio"
                           id="processing" class="custom-radio-field"/>
                    <span class="custom-radio-span"></span>
                  </div>
                  <label for="processing" class="db-field-label">Processing</label>
                </div>
                <div class="db-field-radio">
                  <div class="custom-radio">
                    <input :value="enums.statusEnum.SCHEDULED" v-model="props.form.status" id="scheduled"
                           type="radio" class="custom-radio-field"/>
                    <span class="custom-radio-span"></span>
                  </div>
                  <label for="scheduled" class="db-field-label">Scheduled</label>
                </div>
                <div class="db-field-radio">
                  <div class="custom-radio">
                    <input :value="enums.statusEnum.COMPLETED" v-model="props.form.status" id="completed"
                           type="radio" class="custom-radio-field"/>
                    <span class="custom-radio-span"></span>
                  </div>
                  <label for="completed" class="db-field-label">Completed</label>
                </div>
                <div class="db-field-radio">
                  <div class="custom-radio">
                    <input :value="enums.statusEnum.CANCELLED" v-model="props.form.status" id="cancelled"
                           type="radio" class="custom-radio-field"/>
                    <span class="custom-radio-span"></span>
                  </div>
                  <label for="cancelled" class="db-field-label">Cancelled</label>
                </div>
              </div>
              <small class="db-field-alert" v-if="errors.status">{{
                  errors.status[0]
                }}</small>
            </div>
            <div class="form-col-12 sm:form-col-12" v-if="props.form.status === ProductionProcessEnum.SCHEDULED">
              <label class="db-field-title required">Start Date and Time</label>
              <Datepicker hideInputIcon autoApply v-model="props.form.schedule_start_date" :enableTimePicker="false"
                          :is24="false" :monthChangeOnScroll="false" utc="false"
                          :input-class-name="errors.schedule_start_date ? 'invalid' : ''">
                <template #am-pm-button="{ toggle, value }">
                  <button @click="toggle">{{ value }}</button>
                </template>
              </Datepicker>
              <small class="db-field-alert" v-if="errors.schedule_start_date">
                {{ errors.schedule_start_date[0] }}
              </small>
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
import NumberInputFormatted from "../../../custom/number-input-formatted.vue";

export default {
  name: "ProductionCreateComponent",
  components: {NumberInputFormatted, Datepicker, SmModalCreateComponent, LoadingComponent},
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
      quantityError: "",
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
    appService() {
      return appService
    },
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
        }).then(({data}) => {
          this.image = "";
          this.errors = {};
          if (data.message) {
            this.loading.isActive = false;
            this.quantityError = data.message;
          } else {
            this.loading.isActive = false;
            this.$props.props.form = {
              setup_id: null,
              quantity: "",
              schedule_start_date: null,
              status: ProductionProcessEnum.PROCESSING,
            }
            appService.modalHide();
            this.loading.isActive = false;
            alertService.successFlip((tempId === null ? 0 : 1), 'Saved Successfully');
          }
        }).catch(({response}) => {
          this.loading.isActive = false;
          if (response?.data) {
            this.errors = response.data.errors;
          }
          if (response.data.message) {
            this.loading.isActive = false;
            alertService.error(response.data.message);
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

