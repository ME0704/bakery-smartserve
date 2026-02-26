<template>
    <LoadingComponent :props="loading"/>
    <div class="col-12">
        <!--        <div class="db-card">-->
        <div class="db-card-header border-none">
            <div class="gap-5 flex items-center">
                <div class="custom-checkbox">
                    <input type="checkbox" class="custom-checkbox-field" id="enableSound"
                           :value="true"
                           :checked="this.isSoundEnabled"
                           @change="enableSound">
                    <i class="fa-solid fa-check custom-checkbox-icon"></i>
                </div>
                <label class="cursor-pointer" for="enableSound">Enable Sound Notifications</label>
            </div>

            <div class="form-col-12 sm:form-col-6">
                <label class="db-field-title" for="yes">Filter By</label>
                <div class="db-field-radio-group">
                    <div class="db-field-radio">
                        <div class="custom-radio">
                            <input type="radio" v-model="props.form.itemType" id="food"
                                   :value="enums.askEnum.YES" class="custom-radio-field">
                            <span class="custom-radio-span"></span>
                        </div>
                        <label for="food" class="db-field-label">Food section</label>
                    </div>
                    <div class="db-field-radio">
                        <div class="custom-radio">
                            <input type="radio" class="custom-radio-field" v-model="props.form.itemType"
                                   id="Beverage" :value="enums.askEnum.NO">
                            <span class="custom-radio-span"></span>
                        </div>
                        <label for="Beverage" class="db-field-label">Drinks section</label>
                    </div>
                    <div class="db-field-radio">
                        <div class="custom-radio">
                            <input type="radio" class="custom-radio-field" v-model="props.form.itemType"
                                   id="All" :value="enums.askEnum.ALL">
                            <span class="custom-radio-span"></span>
                        </div>
                        <label for="All" class="db-field-label">All section</label>
                    </div>
                </div>
            </div>

            <div v-if="filteredOrders.length<1" class="w-full flex items-center justify-center">
                <img class="w-1/2 mx-auto" :src="setting.no_kitchen_orders" alt="logo">
            </div>
            <div class="grid w-full grid-cols-1 md:grid-cols-2 gap-5">
                <div class="db-card w-full p-4 my-4 col-6" v-for="order in filteredOrders" :key="order">
                    <div class="flex flex-wrap gap-y-5 items-end justify-between">
                        <div>
                            <div class="flex flex-wrap items-start gap-y-2 gap-x-6 mb-5">
                                <p class="text-2xl font-medium">
                                    {{ $t('label.order_id') }}:
                                    <span class="text-heading">
                                #{{ order.order_serial_no }}
                            </span>
                                </p>
                                <div class="flex items-center gap-2 mt-1.5">
                            <span
                                :class="'text-xs capitalize h-5 leading-5 px-2 rounded-3xl text-[#FB4E4E] bg-[#FFDADA]' + statusClass(order.payment_status)">
                                {{ enums.paymentStatusEnumArray[order.payment_status] }}
                            </span>
                                    <span
                                        :class="'text-xs capitalize px-2 rounded-3xl ' + orderStatusClass(order.status)">
                                {{ enums.orderStatusEnumArray[order.status] }}
                            </span>
                                </div>
                            </div>
                            <ul class="flex flex-col gap-2">
                                <li class="flex items-center gap-2">
                                    <i class="lab lab-calendar-line lab-font-size-16"></i>
                                    <span class="text-xs">{{ order.order_datetime }}</span>
                                </li>
                                <li class="text-xs">{{ $t('label.payment_type') }}:<span class="text-heading"> {{ $t('label.cash') }}</span></li>
                                <li class="text-xs">{{ $t('label.order_type') }}:<span class="text-heading">{{ this.$t("label.pos") }}</span></li>
                                <li class="text-xs">Table:<span class="text-heading">{{ order.dining_table }}</span></li>
                                <li class="text-xs">Created By:<span class="text-heading">{{ order.created_by }}</span></li>
                                <li class="text-xs" v-if=" order.delivery_date">{{
                                        $t('label.delivery_time')
                                    }}:
                                    <span class="text-heading">
                                {{ order.delivery_date }}
                            </span>
                                </li>
                                <li class="text-xs" v-if="order.token">{{
                                        $t('label.token_no')
                                    }}:
                                    <span class="text-heading">
                                #{{ order.token }}
                            </span>
                                </li>
                            </ul>
                            <div class="mt-5">
                                <div v-for="orderItem in order.orderItems">
                                    <div class="flex gap-2 p-2 items-center" v-if="showOrderItem(orderItem)">
                                        <div class="custom-checkbox">
                                            <input type="checkbox" class="custom-checkbox-field" :id="orderItem.id"
                                                   :value="orderItem.id"
                                                   :checked="orderItem.status===orderItemStatusEnum.COMPLETED"
                                                   @change="enable(order.id,orderItem.id,$event)">
                                            <i class="fa-solid fa-check custom-checkbox-icon"></i>
                                        </div>

                                        <div class="">
                                            <label class="cursor-pointer" :for="orderItem.id">
                                                {{ orderItem.quantity }} x {{ `${variations(orderItem)} ${orderItem.order_item.name}` }}</label>
                                            <p v-if="orderItem.instruction">Instructions: {{ orderItem.instruction }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="my-10"></div>
                    <button v-if="showComplete(order.orderItems)" type="button"
                            @click="completeOrder(order.id)"
                            class="bottom-0 my-3 mt-10 flex items-center justify-center text-white gap-2 px-4 h-[38px] rounded shadow-db-card bg-[#2AC769]">
                        <i class="lab lab-save"></i>
                        <span class="text-sm capitalize text-white">Complete</span>
                    </button>
                </div>
            </div>
        </div>
        <!--        </div>-->
    </div>
</template>
<script>
import LoadingComponent from "../components/LoadingComponent";
import alertService from "../../../services/alertService";
import PaginationTextComponent from "../components/pagination/PaginationTextComponent";
import PaginationBox from "../components/pagination/PaginationBox";
import PaginationSMBox from "../components/pagination/PaginationSMBox";
import appService from "../../../services/appService";
import orderStatusEnum from "../../../enums/modules/orderStatusEnum";
import orderTypeEnum from "../../../enums/modules/orderTypeEnum";
import TableLimitComponent from "../components/TableLimitComponent";
import SmIconDeleteComponent from "../components/buttons/SmIconDeleteComponent";
import SmIconViewComponent from "../components/buttons/SmIconViewComponent";
import FilterComponent from "../components/buttons/collapse/FilterComponent";
import ExportComponent from "../components/buttons/export/ExportComponent";
import PrintComponent from "../components/buttons/export/PrintComponent";
import ExcelComponent from "../components/buttons/export/ExcelComponent";
import Datepicker from "@vuepic/vue-datepicker";
import "@vuepic/vue-datepicker/dist/main.css";
import {ref} from 'vue';
import {endOfMonth, endOfYear, startOfMonth, startOfYear, subMonths} from 'date-fns';
import statusEnum from "../../../enums/modules/statusEnum";
import displayModeEnum from "../../../enums/modules/displayModeEnum";
import SmIconEditComponent from "../components/buttons/SmIconEditComponent.vue";
import SmIconSidebarModalEditComponent from "../components/buttons/SmIconSidebarModalEditComponent.vue";
import ItemCreateComponent from "../items/ItemCreateComponent.vue";
import paymentStatusEnum from "../../../enums/modules/paymentStatusEnum";
import VueSimpleAlert from "vue3-simple-alert";
import {TimerEnums} from "../../../enums/timerEnums.ts";
import askEnum from "../../../enums/modules/askEnum";
import AskEnum from "../../../enums/modules/askEnum";
import orderItemStatusEnum from "../../../enums/modules/orderItemStatusEnum";
import itemTypeEnum from "../../../enums/modules/itemTypeEnum";
import ItemTypeEnum from "../../../enums/modules/itemTypeEnum";

export default {
    name: "KitchenOrderListComponent",
    components: {
        ItemCreateComponent,
        SmIconSidebarModalEditComponent,
        SmIconEditComponent,
        TableLimitComponent,
        PaginationSMBox,
        PaginationBox,
        PaginationTextComponent,
        LoadingComponent,
        SmIconDeleteComponent,
        SmIconViewComponent,
        FilterComponent,
        ExportComponent,
        PrintComponent,
        ExcelComponent,
        Datepicker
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
            filter: itemTypeEnum.ALL,
            lastOrderId: 0,
            isSoundEnabled: false,
            interval1: TimerEnums.INTERVAL,
            timer1: null,
            imageSrc: require('./kitchen.png'),
            orderStatus: orderStatusEnum.ACCEPT,
            disabledStatue: {},
            checkedStatue: {},
            enums: {
                orderStatusEnum: orderStatusEnum,
                paymentStatusEnum: paymentStatusEnum,
                orderTypeEnum: orderTypeEnum,
                askEnum: askEnum,
                orderStatusEnumArray: {
                    [orderStatusEnum.ACCEPT]: this.$t("label.accept"),
                    [orderStatusEnum.PENDING]: this.$t("label.pending"),
                    [orderStatusEnum.PROCESSING]: this.$t("label.processing"),
                    [orderStatusEnum.DELIVERED]: this.$t("label.delivered"),
                    [orderStatusEnum.COMPLETED]: "Completed",
                },
                orderTypeEnumArray: {
                    [orderTypeEnum.POS]: this.$t("label.pos"),
                },
                paymentStatusEnumArray: {
                    [paymentStatusEnum.PAID]: this.$t("label.paid"),
                    [paymentStatusEnum.UNPAID]: this.$t("label.unpaid")
                },
            },
            printLoading: true,
            printObj: {
                id: "print",
                popTitle: this.$t("menu.online_orders"),
            },
            props: {
                form: {
                    date: null,
                    itemType: askEnum.ALL
                },
                search: {
                    paginate: 1,
                    page: 1,
                    per_page: 10,
                    order_column: 'id',
                    order_by: "desc",
                    order_serial_no: "",
                    order_type: orderTypeEnum.CHEF_BOARD,
                    user_id: null,
                    status: orderStatusEnum.ACCEPT,
                    from_date: "",
                    to_date: "",
                }
            }
        }
    },
    mounted() {
        this.list();
        this.startPolling();
        this.$store.dispatch('user/lists', {
            order_column: 'id',
            order_type: 'asc',
            status: statusEnum.ACTIVE
        });
        this.$store.dispatch("site/lists", this.props.search).then().catch();
    },
    beforeRouteLeave(to, from, next) {
        if (this.timer1) {
            clearInterval(this.timer1);
        }
        next();
    },
    beforeDestroy() {
        if (this.timer1) {
            clearInterval(this.timer1);
        }
    },
    computed: {
        ItemTypeEnum() {
            return ItemTypeEnum
        },
        orderItemStatusEnum() {
            return orderItemStatusEnum
        },
        orderStatusEnum() {
            return orderStatusEnum
        },
        setting: function () {
            return this.$store.getters['frontendSetting/lists'];
        },
        site: function () {
            return this.$store.getters['site/lists'];
        },
        filteredOrders() {
            if (this.props.form.itemType !== AskEnum.ALL) {
                // return this.orders.filter(order => order.status !== this.orderStatusEnum.PREPARED && order.orderItems.some(orderItem => orderItem.order_item.item_type ===
                //     this.props.form.itemType));

                // this.orders.forEach(order => {
                //      order.orderItems.forEach(orderItem => {
                //          console.log(orderItem.order_item.item_type)
                //      });
                //  });


                // return this.orders.filter(order => order.orderItems.some(orderItem => orderItem.order_item.item_type === this.props.form.itemType));
                return this.orders.filter(order =>
                    order.orderItems.some(orderItem =>
                        orderItem.order_item.item_type === this.props.form.itemType
                    )
                );

            } else {
                return this.orders.filter(order => order.status !== this.orderStatusEnum.PREPARED);
            }
        },

        orders: function () {
            return this.$store.getters['posOrder/lists'];
        },
        customers: function () {
            return this.$store.getters['user/lists'];
        },
        pagination: function () {
            return this.$store.getters['posOrder/pagination'];
        },
        paginationPage: function () {
            return this.$store.getters['posOrder/page'];
        },
        direction: function () {
            return this.$store.getters['frontendLanguage/show'].display_mode === displayModeEnum.RTL ? 'rtl' : 'ltr';
        },
    },
    methods: {
        startPolling() {
            this.timer1 = setInterval(() => {
                this.polling()
            }, 5000)
        },
        showOrderItem(orderItem) {
            if (this.props.form.itemType === askEnum.ALL) {
                return true;
            } else {
                return orderItem.order_item.item_type === this.props.form.itemType;
            }
        }, variations: function (orderItem) {
            const variations = JSON.parse(orderItem.item_variations);
            if (variations.length > 0) {
                return variations[0]?.name;
            }
            return '';
        }, permissionChecker(e) {
            return appService.permissionChecker(e);
        }, enable: function (orderID, orderItemID, event) {
            if (event.target.checked === true) {
                this.changeStatusChefBoard(orderID, orderItemID, 2)
            } else {
                this.changeStatusChefBoard(orderID, orderItemID, 1)
            }
        }, edit: function (product) {
            this.loading.isActive = true;
            this.$store.dispatch('posOrder/edit', product.id);
            this.loading.isActive = false;
        }, enableSound: function () {
            this.isSoundEnabled = true;
        }, statusClass: function (status) {
            return appService.statusClass(status);
        }, orderStatusClass: function (status) {
            return appService.orderStatusClass(status);
        }, textShortener: function (text, number = 30) {
            return appService.textShortener(text, number);
        }, search: function () {
            this.list();
        }, handleDate: function (e) {
            if (e) {
                this.props.search.from_date = e[0];
                this.props.search.to_date = e[1];
            } else {
                this.props.form.date = null;
                this.props.search.from_date = null;
                this.props.search.to_date = null;
            }
        }, clear: function () {
            this.props.search.paginate = 1;
            this.props.search.page = 1;
            this.props.search.order_by = "desc";
            this.props.search.order_serial_no = "";
            this.props.search.status = null;
            this.props.search.excepts = orderTypeEnum.DELIVERY + '|' + orderTypeEnum.TAKEAWAY;
            this.props.search.from_date = "";
            this.props.search.to_date = "";
            this.props.search.user_id = null;
            this.props.form.date = null;
            this.list();
        }, list: function (page = 1) {
            this.loading.isActive = true;
            this.props.search.page = page;
            const payload = {
                ...this.props.search, type: this.props.form.itemType
            }
            this.$store.dispatch('posOrder/chefLists', payload).then(res => {
                if (res.data.data.length > 0) {
                    this.lastOrderId = res.data.data[0].id;
                }
                this.loading.isActive = false;
            }).catch((err) => {
                this.loading.isActive = false;
            });
        },
        showComplete: function (orderItems) {
            return orderItems.every(orderItem => orderItem.status === orderItemStatusEnum.COMPLETED);
        },
        polling: function () {
            const payload = {
                ...this.props.search, type: this.props.form.itemType
            }
            this.$store.dispatch('posOrder/chefLists', payload).then(res => {
                const {data} = res.data;
                const dataLength = data.length;
                const lastID = data[dataLength - 1].id;
                if (dataLength > 0) {
                    if (this.lastOrderId < lastID) {
                        this.lastOrderId = lastID;
                        this.playSound(data);
                    } else {
                    }
                }
            }).catch((err) => {
                this.loading.isActive = false;
            });
        },
        playSound: function (orders) {
            const audio = new Audio(orders[0].order_notification_audio);
            audio.play().catch(error => {
                console.error('Audio playback failed:', error);
            });
            // }
        }, destroy: function (id) {
            appService.destroyConfirmation().then((res) => {
                try {
                    this.loading.isActive = true;
                    this.$store.dispatch('posOrder/destroy', {id: id, search: this.props.search}).then((res) => {
                        this.loading.isActive = false;
                        alertService.successFlip(null, this.$t('menu.pos_orders'));
                    }).catch((err) => {
                        this.loading.isActive = false;
                        alertService.error(err.response.data.message);
                    })
                } catch (err) {
                    this.loading.isActive = false;
                    alertService.error(err.response.data.message);
                }
            }).catch((err) => {
                this.loading.isActive = false;
            })
        }, changeStatus: function (orderID, orderItemID, orderItemStatus) {
            try {
                // this.loading.isActive = true;
                this.$store.dispatch("posOrder/changeStatus", {
                    id: orderID,
                    orderItemID: orderItemID,
                    status: orderStatusEnum.PROCESSING,
                    orderItemStatus: orderItemStatus
                }).then((res) => {
                    this.loading.isActive = false;
                    this.orders.find(order => order.id === id).status = res.data.data.status;
                    alertService.successFlip(
                        1,
                        this.$t("label.status")
                    );
                }).catch((err) => {
                    this.loading.isActive = false;
                    alertService.error(err.response.data.message);
                });
            } catch (err) {
                this.loading.isActive = false;
                alertService.error(err.response.data.message);
            }
        }, changeStatusChefBoard: function (orderID, orderItemID, orderItemStatus) {
            try {
                // this.loading.isActive = true;
                this.$store.dispatch("posOrder/changeStatusChefBoard", {
                    id: orderID,
                    orderItemID: orderItemID,
                    status: orderStatusEnum.PROCESSING,
                    orderItemStatus: orderItemStatus
                }).then((res) => {
                    this.loading.isActive = false;
                    this.orders.find(order => order.id === orderID).status = res.data.data.status;
                    alertService.successFlip(
                        1,
                        this.$t("label.status")
                    );
                }).catch((err) => {
                    this.loading.isActive = false;
                    console.log(err)
                    alertService.error(err.response.data.message);
                });
            } catch (err) {
                this.loading.isActive = false;
                alertService.error(err.response.data.message);
            }
        }, completeOrder: function (id) {
            VueSimpleAlert.confirm(
                "Make this order complete",
                "Are you sure?",
                "warning",
                {
                    confirmButtonText: "Yes, Complete",
                    cancelButtonText: "No, Cancel!",
                    confirmButtonColor: "#696cff",
                    cancelButtonColor: "#8592a3",
                }
            ).then(res => {
                if (res) {
                    try {
                        this.loading.isActive = true;
                        this.$store.dispatch("posOrder/changeStatus", {
                            id: id,
                            // status: orderStatusEnum.DELIVERED,
                            status: orderStatusEnum.PREPARED,
                        }).then((res) => {
                            this.loading.isActive = false;
                            this.orders.find(order => order.id === id).status = res.data.data.status;
                            alertService.successFlip(
                                1,
                                this.$t("label.status")
                            );
                        }).catch((err) => {
                            this.loading.isActive = false;
                            alertService.error(err.response.data.message);
                        });
                    } catch (err) {
                        this.loading.isActive = false;
                        alertService.error(err.response.data.message);
                    }
                }
            }).catch((err) => {
                console.log('err', err)
            })
        }, xls: function () {
            this.loading.isActive = true;
            this.$store.dispatch("posOrder/export", this.props.search).then((res) => {
                this.loading.isActive = false;
                const blob = new Blob([res.data], {
                    type: "application/vnd.openxmlformats-officedocument.spreadsheetml.sheet",
                });
                const link = document.createElement("a");
                link.href = URL.createObjectURL(blob);
                link.download = this.$t("menu.pos_orders");
                link.click();
                URL.revokeObjectURL(link.href);
            }).catch((err) => {
                this.loading.isActive = false;
                alertService.error(err.response.data.message);
            });
        },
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
