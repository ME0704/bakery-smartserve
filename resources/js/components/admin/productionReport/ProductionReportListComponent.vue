<template>
  <LoadingComponent :props="loading"/>
  <div class="col-12">
    <div class="db-card db-tab-div active">
      <div class="db-card-header border-none">
        <h3 class="db-card-title">Production Report</h3>
        <div class="db-card-filter">
          <TableLimitComponent :method="list" :search="props.search" :page="paginationPage"/>
          <FilterComponent/>
          <div class="dropdown-group">
            <ExportComponent/>
            <div class="dropdown-list db-card-filter-dropdown-list">
              <PrintComponent :props="printObj"/>
              <ExcelComponent :method="xls"/>
            </div>
          </div>
        </div>
      </div>
      <div class="table-filter-div">
        <form class="p-4 sm:p-5 mb-5" @submit.prevent="search">
          <div class="row">
            <div class="col-12 sm:col-6 md:col-4 xl:col-3">
              <label for="order_id" class="db-field-title after:hidden">{{ $t('label.order_id') }}</label>
              <input id="order_id" v-model="props.search.order_serial_no" type="text"
                     class="db-field-control">
            </div>
            <div class="col-12 sm:col-6 md:col-4 xl:col-3">
              <label for="searchStatus" class="db-field-title after:hidden">{{
                  $t('label.status')
                }}</label>
              <!--                            <vue-select class="db-field-control f-b-custom-select" id="searchStatus"-->
              <!--                                        v-model="props.search.status" :options="[-->
              <!--                                    { id: enums.orderStatusEnum.PENDING, name: $t('label.pending') },-->
              <!--                                    { id: enums.orderStatusEnum.ACCEPT, name: $t('label.accept') },-->
              <!--                                    { id: enums.orderStatusEnum.PROCESSING, name: $t('label.processing') },-->
              <!--                                    { id: enums.orderStatusEnum.OUT_FOR_DELIVERY, name: $t('label.out_for_delivery') },-->
              <!--                                    { id: enums.orderStatusEnum.DELIVERED, name: $t('label.delivered') },-->
              <!--                                    { id: enums.orderStatusEnum.CANCELED, name: $t('label.canceled') },-->
              <!--                                    { id: enums.orderStatusEnum.REJECTED, name: $t('label.rejected') },-->
              <!--                                    { id: enums.orderStatusEnum.RETURNED, name: $t('label.returned') }-->
              <!--                                ]" label-by="name" value-by="id" :closeOnSelect="true" :searchable="true"-->
              <!--                                        :clearOnClose="true" placeholder="&#45;&#45;" search-placeholder="&#45;&#45;"/>-->
            </div>

            <div class="col-12 sm:col-6 md:col-4 xl:col-3">
              <label for="searchStartDate" class="db-field-title after:hidden">{{
                  $t('label.date')
                }}</label>
              <Datepicker hideInputIcon autoApply :enableTimePicker="false" utc="false"
                          @update:modelValue="handleDate" v-model="props.form.date" range
                          :preset-ranges="presetRanges">
                <template #yearly="{ label, range, presetDateRange }">
                  <span @click="presetDateRange(range)">{{ label }}</span>
                </template>
              </Datepicker>
            </div>

            <!--                        <div class="col-12 sm:col-6 md:col-4 xl:col-3">-->
            <!--                            <label for="searchStatus" class="db-field-title after:hidden">{{-->
            <!--                                    $t('label.payment_type')-->
            <!--                                }}</label>-->
            <!--                            <vue-select class="db-field-control f-b-custom-select" id="searchStatus"-->
            <!--                                        v-model="props.search.payment_method" :options="paymentGateways" label-by="name"-->
            <!--                                        value-by="id" :closeOnSelect="true" :searchable="true" :clearOnClose="true" placeholder="&#45;&#45;"-->
            <!--                                        search-placeholder="&#45;&#45;"/>-->
            <!--                        </div>-->

            <div class="col-12">
              <div class="flex flex-wrap gap-3 mt-4">
                <button class="db-btn py-2 text-white bg-primary">
                  <i class="lab lab-search-line lab-font-size-16"></i>
                  <span>{{ $t('button.search') }}</span>
                </button>
                <button class="db-btn py-2 text-white bg-gray-600" @click="clear">
                  <i class="lab lab-cross-line-2 lab-font-size-22"></i>
                  <span>{{ $t('button.clear') }}</span>
                </button>
              </div>
            </div>
          </div>
        </form>
      </div>
      <div class="db-table-responsive">
        <table class="db-table stripe" id="print" :dir="direction">
          <thead class="db-table-head">
          <tr class="db-table-head-tr">
            <th class="db-table-head-th">Batch No</th>
            <th class="db-table-head-th">Production <br> date</th>
            <th class="db-table-head-th">Production <br> type</th>
            <th class="db-table-head-th">Expected <br> results</th>
            <th class="db-table-head-th">Actual <br> results</th>
            <th class="db-table-head-th">Production <br> cost</th>
            <th class="db-table-head-th">Production <br> value</th>
            <th class="db-table-head-th">Damages</th>
            <th class="db-table-head-th">Production <br> status</th>
          </tr>
          </thead>
          <tbody class="db-table-body" v-if="productionReport.length > 0">
          <tr class="db-table-body-tr" v-for="productionReport in productionReport" :key="productionReport">
            <td class="db-table-body-td">{{ productionReport.id }}</td>
            <td class="db-table-body-td">{{ productionReport.end_date }}</td>
            <td class="db-table-body-td">{{ productionReport?.setup?.name }}</td>
            <td class="db-table-body-td">{{ productionReport?.quantity }}</td>
            <td class="db-table-body-td">{{ productionReport?.actual_quantity }}</td>
            <td class="db-table-body-td">{{ productionReport?.production_cost }}</td>
            <td class="db-table-body-td">{{ productionReport.production_value }}</td>
            <td class="db-table-body-td">{{ productionReport.damage_result }}</td>
            <td class="db-table-body-td">
                            <span :class="statusClass(productionReport?.status)">
                                {{ enums.statusEnumArray[productionReport?.status] }}
                            </span>
            </td>
          </tr>
          </tbody>
        </table>
      </div>

      <div class="flex items-center justify-between border-t border-gray-200 bg-white px-4 py-6">
        <PaginationSMBox :pagination="pagination" :method="list"/>
        <div class="hidden sm:flex sm:flex-1 sm:items-center sm:justify-between">
          <PaginationTextComponent :props="{ page: paginationPage }"/>
          <PaginationBox :pagination="pagination" :method="list"/>
        </div>
      </div>
    </div>
  </div>
</template>
<script>
import LoadingComponent from "../components/LoadingComponent";
import alertService from "../../../services/alertService";
import PaginationTextComponent from "../components/pagination/PaginationTextComponent";
import PaginationBox from "../components/pagination/PaginationBox";
import PaginationSMBox from "../components/pagination/PaginationSMBox";
import appService from "../../../services/appService";
import paymentStatusEnum from "../../../enums/modules/paymentStatusEnum";
import orderStatusEnum from "../../../enums/modules/orderStatusEnum";
import paymentTypeEnum from "../../../enums/modules/paymentTypeEnum";
import TableLimitComponent from "../components/TableLimitComponent";
import FilterComponent from "../components/buttons/collapse/FilterComponent";
import ExportComponent from "../components/buttons/export/ExportComponent";
import print from 'vue3-print-nb';
import PrintComponent from "../components/buttons/export/PrintComponent";
import ExcelComponent from "../components/buttons/export/ExcelComponent";
import Datepicker from "@vuepic/vue-datepicker";
import "@vuepic/vue-datepicker/dist/main.css";
import {ref} from 'vue';
import {endOfMonth, endOfYear, startOfMonth, startOfYear, subMonths} from 'date-fns';
import SmIconViewComponent from "../components/buttons/SmIconViewComponent";
import statusEnum from "../../../enums/modules/statusEnum";
import sourceEnum from "../../../enums/modules/sourceEnum";
import displayModeEnum from "../../../enums/modules/displayModeEnum";
import {addThousandsSeparators} from "../../../utils/functions";
import productionProcessEnum from "../../../enums/modules/productionProcessEnum";

export default {
  name: "ProductionReportListComponent",
  components: {
    TableLimitComponent,
    PaginationSMBox,
    PaginationBox,
    PaginationTextComponent,
    LoadingComponent,
    ExportComponent,
    FilterComponent,
    PrintComponent,
    ExcelComponent,
    Datepicker,
    SmIconViewComponent
  },
  setup() {
    const date = ref();

    const presetRanges = ref([
      {label: 'Today', range: [new Date(), new Date()]},
      {label: 'This month', range: [startOfMonth(new Date()), endOfMonth(new Date())]},
      {
        label: 'Last month',
        range: [startOfMonth(subMonths(new Date(), 1)), endOfMonth(subMonths(new Date(), 1))],
      },
      {label: 'This year', range: [startOfYear(new Date()), endOfYear(new Date())]},
      {
        label: 'This year (slot)',
        range: [startOfYear(new Date()), endOfYear(new Date())],
        slot: 'yearly',
      },
    ]);

    return {
      date,
      presetRanges,
    }
  },
  data() {
    return {
      loading: {
        isActive: false
      },
      enums: {
        paymentStatusEnum: paymentStatusEnum,
        paymentTypeEnum: paymentTypeEnum,
        orderStatusEnum: orderStatusEnum,
        sourceEnum: sourceEnum,
        statusEnum: productionProcessEnum,
        statusEnumArray: {
          [productionProcessEnum.PROCESSING]: "Processing",
          [productionProcessEnum.SCHEDULED]: "Scheduled",
          [productionProcessEnum.COMPLETED]: "Completed",
          [productionProcessEnum.CANCELLED]: "Cancelled",
        },

        sourceObject: [
          {
            name: this.$t("label.web"),
            value: sourceEnum.WEB,
          },
          {
            name: this.$t("label.app"),
            value: sourceEnum.APP,
          },
          {
            name: this.$t("label.pos"),
            value: sourceEnum.POS,
          },
        ],
      },
      printLoading: true,
      printObj: {
        id: "print",
        popTitle: this.$t('menu.sales_report')
      },
      props: {
        form: {
          date: null,
        },
        search: {
          paginate: 1,
          page: 1,
          per_page: 10,
          order_column: 'id',
          payment_status: null,
          payment_method: null,
          order_serial_no: "",
          status: null,
          from_date: "",
          to_date: "",
          source: null,
        }
      },
      currency: null
    }
  },
  mounted() {
    this.list();
    this.$store.dispatch("paymentGateway/lists", {
      order_column: 'id',
      order_type: 'asc',
      status: statusEnum.ACTIVE
    });
  },
  computed: {
    productionReport: function () {
      return this.$store.getters['productionReport/lists'];
    },
    pagination: function () {
      return this.$store.getters['productionReport/pagination'];
    },
    paginationPage: function () {
      return this.$store.getters['productionReport/page'];
    },
    paymentGateways: function () {
      return this.$store.getters["paymentGateway/lists"];
    },
    direction: function () {
      return this.$store.getters['frontendLanguage/show'].display_mode === displayModeEnum.RTL ? 'rtl' : 'ltr';
    },
  },
  methods: {
    floatNumber(e) {
      return appService.floatNumber(e);
    },
    total(items) {
      const total = items.reduce((acc, ele) => {
        return acc + parseInt(ele.total_amount_price);
      }, 0);
      return addThousandsSeparators(total, currency);
    },
    statusClass: function (status) {
      return appService.productionStatus(status);
    },
    textShortener: function (text, number = 30) {
      return appService.textShortener(text, number);
    },
    search: function () {
      this.list();
    },
    handleDate: function (e) {
      if (e) {
        this.props.search.from_date = e[0];
        this.props.search.to_date = e[1];
      } else {
        this.props.form.date = null;
        this.props.search.from_date = null;
        this.props.search.to_date = null;
      }
    },

    clear: function () {
      this.props.search.paginate = 1;
      this.props.search.page = 1;
      this.props.search.order_serial_no = "";
      this.props.search.payment_status = null;
      this.props.search.payment_method = null;
      this.props.search.status = null;
      this.props.search.from_date = "";
      this.props.search.to_date = "";
      this.props.search.source = null;
      this.list();
    },
    list: function (page = 1) {
      this.loading.isActive = true;
      this.props.search.page = page;
      this.$store.dispatch('productionReport/lists', this.props.search).then(({data}) => {
        this.currency = data?.app_modules?.currency
        this.loading.isActive = false;
      }).catch((err) => {
        this.loading.isActive = false;
      });
    },

    xls: function () {
      this.loading.isActive = true;
      this.$store.dispatch('productionReport/export', this.props.search).then(res => {
        this.loading.isActive = false;
        const blob = new Blob([res.data], {type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'});
        const link = document.createElement('a');
        link.href = URL.createObjectURL(blob);
        link.download = this.$t("menu.sales_report");
        link.download = this.$t("menu.sales_report");
        link.click();
        URL.revokeObjectURL(link.href);
      }).catch((err) => {
        this.loading.isActive = false;
        alertService.error(err.response.data.message);
      });
    }
  }
}
</script>
<style scoped>
@media print {
  .hidden-print {
    display: none !important;
  }
}

</style>
