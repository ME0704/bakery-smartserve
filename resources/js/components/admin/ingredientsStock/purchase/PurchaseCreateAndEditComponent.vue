<template>
    <LoadingComponent :props="loading"/>
    <div class="col-12">
        <form @submit.prevent="save" class="block w-full">
            <div class="db-card mb-6">
                <div class="db-card-header">
                    <h3 class="db-card-title">Item purchase</h3>
                </div>
                <div class="db-card-body">
                    <div class="row">
                        <div class="form-col-12 sm:form-col-6">
                            <label class="db-field-title required">{{
                                    $t("label.date")
                                }}</label>
                            <Datepicker hideInputIcon autoApply v-model="props.form.date" :enableTimePicker="true"
                                        :is24="false" :monthChangeOnScroll="false" utc="false"
                                        :input-class-name="errors.date ? 'invalid' : ''">
                                <template #am-pm-button="{ toggle, value }">
                                    <button @click="toggle">{{ value }}</button>
                                </template>
                            </Datepicker>
                            <small class="db-field-alert" v-if="errors.date">
                                {{ errors.date[0] }}
                            </small>
                        </div>
<!--                        <div class="form-col-12 sm:form-col-6">-->
<!--                            <label class="db-field-title ">{{-->
<!--                                    $t("label.reference_no")-->
<!--                                }}</label>-->
<!--                            <input name="reference_no" v-model="props.form.reference_no" type="text"-->
<!--                                   class="db-field-control"/>-->
<!--                            <small class="db-field-alert" v-if="errors.reference_no">{{-->
<!--                                    errors.reference_no[0]-->
<!--                                }}</small>-->
<!--                        </div>-->
                        <div class="form-col-12 sm:form-col-6">
                            <label class="db-field-title required">{{
                                    $t("label.status")
                                }}</label>

                            <vue-select v-model="props.form.status" class="db-field-control f-b-custom-select"
                                        :options="enums.statusEnumArray" label-by="statusKey" value-by="statusValue"
                                        :closeOnSelect="true" :searchable="true" :clearOnClose="true" placeholder="--"
                                        search-placeholder="--"/>
                            <small class="db-field-alert" v-if="errors.status">{{ errors.status[0] }}</small>
                        </div>
                        <div class="form-col-12 sm:form-col-6">
                            <label class="db-field-title ">{{
                                    $t("label.attachments")
                                }}</label>
                            <input @change="changeFile" v-bind:class="errors.file ? 'invalid' : ''" type="file"
                                   ref="fileProperty" accept="image/png , image/jpeg, image/jpg , application/pdf "
                                   class="db-field-control cursor-pointer" id="image"/>
                            <small class="db-field-alert" v-if="errors.file">{{
                                    errors.file[0]
                                }}</small>
                        </div>
                        <div class="form-col-12 sm:form-col-6">
                            <label class="db-field-title required">{{ $t("label.supplier") }}</label>

                            <vue-select v-model="props.form.supplier_id" class="db-field-control f-b-custom-select"
                                        :options="suppliers" label-by="name" value-by="id" :closeOnSelect="true"
                                        :searchable="true"
                                        :clearOnClose="true" placeholder="--" search-placeholder="--"/>

                            <small class="db-field-alert" v-if="errors.supplier_id">{{
                                    errors.supplier_id[0]
                                }}</small>
                        </div>
                        <div class="form-col-12 sm:form-col-6">
                            <label for="maximum_purchase_quantity" class="db-field-title">Shipping Charges</label>
                            <input v-model="formattedShippingAmount"
                                   v-bind:class="errors.shipping_charges ? 'invalid' : ''" type="text"
                                   id="maximum_purchase_quantity" class="db-field-control">
                            <small class="db-field-alert" v-if="errors.shipping_charges">
                                {{ errors.shipping_charges }}
                            </small>
                        </div>
                        <div class="form-col-12">
                            <div class="rounded-lg border border-amber-100">
                                <h4 class="w-full px-4 py-3 font-medium rounded-t-lg bg-amber-100 text-amber-600">
                                    {{ $t("message.selection_message") }}
                                </h4>
                                <div class="row p-5">
                                    <div class="form-col-12 ">
                                        <label class="db-field-title required">{{
                                                $t("label.add_products")
                                            }}</label>
                                        <div class="relative w-full h-12">
                                            <button type="button"
                                                    class="lab-line-qrcode absolute top-1/2 -translate-y-1/2 left-4 z-10 cursor-pointer"></button>
                                            <vue-select class="h-full pr-4 pl-11" v-model="productId"
                                                        :options="products"
                                                        label-by="name" value-by="id" :closeOnSelect="true"
                                                        :searchable="true"
                                                        :clearOnClose="true" :placeholder="$t('label.select_one')"
                                                        search-placeholder="--"
                                                        @update:modelValue="selectProduct($event)"/>
                                        </div>
                                        <small class="db-field-alert" v-if="errors.products">{{
                                                errors.products[0]
                                            }}</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-col-12">
                            <label class="db-field-title">{{ $t('label.products') }}</label>
                            <div class="db-table-responsive border rounded-md">
                                <table class="db-table">
                                    <thead class="db-table-head border-t-0">
                                    <tr class="db-table-head-tr">
                                        <th class="db-table-head-th">
                                            {{ $t("label.product") }}
                                        </th>
                                        <th class="db-table-head-th">
                                            {{ $t("label.unit_cost") }}
                                        </th>
                                        <th class="db-table-head-th">
                                            {{ $t("label.quantity") }}
                                        </th>
                                        <th class="db-table-head-th">
                                            {{ $t("label.sub_total") }}
                                        </th>
                                        <th class="db-table-head-th">
                                            {{ $t("label.actions") }}
                                        </th>
                                    </tr>
                                    </thead>
                                    <tbody class="db-table-body">
                                    <tr v-for="(item, index) of datatable" :key="index" class="db-table-body-tr">
                                        <td class="db-table-body-td font-medium">
                                            {{ item.name }}
                                            <span v-if="item.variation_names">
                                                    ( {{ $t('label.variation') }} : {{ item.variation_names }})
                                                </span>
                                        </td>
                                        <td class="db-table-body-td">
                                            <input v-on:keypress="onlyNumber($event)" @keyup="updateQuantity(index)"
                                                   v-model="item.price" @click=" $event.target.select()" type="number"
                                                    class="db-field-control">
                                        </td>
                                        <td class="db-table-body-td">
                                            <input v-on:keypress="onlyNumber($event)" @keyup="updateQuantity(index)"
                                                   v-model="item.quantity" @click=" $event.target.select()"
                                                   type="text"
                                                    class="db-field-control">
                                        </td>
                                        <td class="db-table-body-td">
                                            {{ floatFormat(item.total) }}
                                        </td>
                                        <td class="db-table-body-td">
                                            <SmIconSidebarModalEditComponent @click.prevent="editDatatable(index)"/>
                                            <SmIconDeleteComponent @click.prevent="removeProduct(index)"/>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th class="db-table-body-td" colspan="2">{{ $t('label.total') }}</th>
                                        <th class="db-table-body-td ">
                                                <span class="pl-3">
                                                    {{  totalQuantity  }}
                                                </span>
                                        </th>
                                        <th class="db-table-body-td">
                                            {{ floatFormat(totalPrice) }}
                                        </th>
                                        <th class="db-table-body-td"></th>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <ProductModalComponent :item="selectedProduct" :modal="modal" :productId="this.productId"
                                               v-on:submitItem="modalSubmit" ref="productModal"/>
                    </div>
                    <div class="row pt-5">
                        <div class="form-col-12">
                            <div :class="errors.note ? 'invalid textarea-error-box-style' : ''">
                                <label class="db-field-title">
                                    {{ $t("label.note") }}
                                </label>
                                <quill-editor v-model:value="props.form.note" class="!h-40 textarea-border-radius"/>
                                <small class="db-field-alert" v-if="errors.note">{{ errors.note[0] }}</small>
                            </div>
                        </div>
                        <div class="form-col-12 sm:form-col-6">
                            <label class="db-field-title" for="active">Add Payment</label>
                            <div class="db-field-radio-group">
                                <div class="db-field-radio">
                                    <div class="custom-radio">
                                        <input :value="enums.askEnum.YES" v-model="props.form.addPayment" id="yes"
                                               type="radio" class="custom-radio-field">
                                        <span class="custom-radio-span"></span>
                                    </div>
                                    <label for="yes" class="db-field-label">Yes</label>
                                </div>
                                <div class="db-field-radio">
                                    <div class="custom-radio">
                                        <input :value="enums.askEnum.NO" v-model="props.form.addPayment" type="radio"
                                               id="no" class="custom-radio-field">
                                        <span class="custom-radio-span"></span>
                                    </div>
                                    <label for="no" class="db-field-label">No</label>
                                </div>
                            </div>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-4 gap-2" v-show="props.form.addPayment===AskEnum.YES">
                            <div>
                                <label for="amount" class="db-field-title required">Amount</label>
                                <input v-model="formattedAmount"
                                       v-bind:class="errors.amount ? 'invalid' : ''" type="text"
                                       id="amount" class="db-field-control">
                                <small class="db-field-alert" v-if="errors.amount">
                                    {{ errors.amount }}
                                </small>
                            </div>
                            <div class="">
                                <label for="searchStartDate" class="db-field-title after:hidden required">Paid On</label>
                                <Datepicker hideInputIcon autoApply v-model="props.form.payment_date"
                                            :enableTimePicker="false"
                                            :is24="false" :monthChangeOnScroll="false" utc="false">
                                    <template #am-pm-button="{ toggle, value }">
                                        <button @click="toggle">{{ value }}</button>
                                    </template>
                                </Datepicker>
                                <small class="db-field-alert" v-if="errors.payment_date">{{ errors.payment_date }}</small>
                            </div>
                            <div class="">
                                <label for="unit" class="db-field-title required">Payment Method</label>
                                <vue-select class="db-field-control f-b-custom-select" id="unit_id"
                                            v-bind:class="errors.payment_method ? 'invalid' : ''"
                                            v-model="props.form.payment_method" :options="paymentMethods"
                                            label-by="name" value-by="id" :closeOnSelect="true" :searchable="true"
                                            :clearOnClose="true"
                                            placeholder="--" search-placeholder="--"/>
                                <small class="db-field-alert" v-if="errors.payment_method">
                                    {{ errors.payment_method }}
                                </small>
                            </div>
                            <div class=""
                                 v-show="props.form.payment_method===2 || props.form.payment_method===3 || props.form.payment_method===4 ">
                                <label for="maximum_purchase_quantity" class="db-field-title required">{{
                                        referenceLabel
                                    }}</label>
                                <input v-model="props.form.reference_no"
                                       v-bind:class="errors.reference_no ? 'invalid' : ''" type="text"
                                       id="maximum_purchase_quantity" class="db-field-control">

                                <small class="db-field-alert" v-if="errors.reference_no">
                                    {{ errors.reference_no }}
                                </small>
                            </div>
                            <div class=""
                                 v-if="props.form.payment_method===2">
                                <label for="maximum_purchase_quantity" class="db-field-title required">Charges</label>
                                <input v-model="formattedCharges"
                                       v-bind:class="errors.charges ? 'invalid' : ''" type="text"
                                       id="maximum_purchase_quantity" class="db-field-control">

                                <small class="db-field-alert" v-if="errors.charges">
                                    {{ errors.charges }}
                                </small>
                            </div>
                            <div class="form-col-12">
                                <label for="file" class="db-field-title">
                                    {{ $t("label.file") }}
                                </label>
                                <input @change="changePaymentFile" v-bind:class="errors.paymentFile ? 'invalid' : ''" id="payment-file" type="file"
                                       class="db-field-control" ref="paymentFileProperty" accept="file/png, file/jpeg, file/jpg"/>
                                <small class="db-field-alert" v-if="errors.paymentFile">{{
                                        errors.paymentFile[0]
                                    }}</small>
                            </div>
                        </div>


                        <div class="form-col-12">
                            <div class="flex flex-wrap gap-3">
                                <button v-if="permissionChecker('ingredients_and_stock_stock_list_purchase_create')" type="submit"
                                        class="db-btn text-white bg-primary">
                                    <i class="fa-solid fa-circle-check"></i>
                                    <span class="tracking-wide">
                                        {{ $t("button.save") }}
                                    </span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</template>

<script lang="js">

import Datepicker from "@vuepic/vue-datepicker";
import {quillEditor} from 'vue3-quill'
import LoadingComponent from "../../components/LoadingComponent.vue";
import ProductModalComponent from "../../components/product/ProductModalComponent.vue";
import SmIconSidebarModalEditComponent from "../../components/buttons/SmIconSidebarModalEditComponent.vue";
import purchaseStatusEnum from "../../../../enums/modules/purchaseStatusEnum";
import askEnum from "../../../../enums/modules/askEnum";
import AskEnum from "../../../../enums/modules/askEnum";
import {paymentMethods} from "../../../../utils/data";
import SmIconDeleteComponent from "../../components/buttons/SmIconDeleteComponent.vue";
import appService from "../../../../services/appService";
import alertService from "../../../../services/alertService";
import {formatNumber} from "../../../../utils/functions";

export default {
    name: 'PurchaseCreateAndEditComponent',
    components: {
        Datepicker,
        quillEditor,
        LoadingComponent,
        ProductModalComponent,
        SmIconDeleteComponent,
        SmIconSidebarModalEditComponent
    },
    data() {
        return {
            file: "",
            paymentFile: "",
            productId: null,
            errors: {},
            datatable: [],
            loading: {
                isActive: false
            },
            modal: {
                isShowModal: false
            },
            enums: {
                statusEnum: purchaseStatusEnum,
                askEnum: askEnum,
                statusEnumArray: [
                    {statusValue: purchaseStatusEnum.PENDING, statusKey: this.$t('label.pending')},
                    {statusValue: purchaseStatusEnum.ORDERED, statusKey: this.$t('label.ordered')},
                    {statusValue: purchaseStatusEnum.RECEIVED, statusKey: this.$t('label.received')},
                ]
            },
            props: {
                form: {
                    purchase_id: 0,
                    supplier_id: null,
                    date: "",
                    reference_no: '',
                    total: null,
                    status: null,
                    note: "",
                    addPayment: askEnum.NO,
                    amount: "",
                    payment_date: "",
                    payment_method: "",
                    paymentMethods: "",
                    payment_reference_no: "",
                    products: []
                }
            },
            selectedProduct: {
                name: "",
                quantity: 0,
                tax_id: [],
                price: 0,
                discount: 0,
                variation_id: 0,
                variation_names: "",
                product_id: 0,
                sku: "",
                is_variation: false,
                mode: 'add'
            },
            dataTableIndex: null,
            recurringOptions: [],
            paymentMethods: [],
        }
    },
    mounted() {
        this.productList();
        this.$store.dispatch('supplier/lists', {page: 1});
        this.purchaseInfo();
        this.paymentMethods = paymentMethods
    },
    computed: {
        askEnum() {
            return askEnum
        },
        AskEnum() {
            return AskEnum
        },
        setting: function () {
            return this.$store.getters['frontendSetting/lists']
        },
        products: function () {
            return this.$store.getters['product/purchasableList'];
        },
        subtotal: function () {
            return this.datatable.reduce((sum, item) => {
                return sum + +item.subtotal;
            }, 0);
        },
        suppliers: function () {
            return this.$store.getters['supplier/lists'];
        },
        totalPrice: function () {
            return this.datatable.reduce((sum, item) => {
                return sum + +item.total;
            }, 0);
        },
        totalQuantity: function () {
            return this.datatable.reduce((sum, item) => {
                return sum + +item.quantity;
            }, 0);
        },
        totalDiscount: function () {
            return this.datatable.reduce((sum, item) => {
                return sum + +item.total_discount;
            }, 0);
        },
        totalTax: function () {
            return this.datatable.reduce((sum, item) => {
                return sum + +item.total_tax;
            }, 0);
        },
        referenceLabel() {
            switch (this.props.form.payment_method) {
                case 2:
                    return 'Phone Number'
                case 3:
                    return 'Check No.'
                case 4:
                    return 'Account Number'
            }
        },
        formattedAmount: {
            get() {
                return formatNumber(this.props.form.amount)
            },
            set(value) {
                const numericValue = value.replace(/,/g, '');
                if (!isNaN(numericValue) || numericValue === '') {
                    this.props.form.amount = numericValue;
                }
            }
        },
        formattedShippingAmount: {
            get() {
                return formatNumber(this.props.form.shipping_charges)
            },
            set(value) {
                const numericValue = value.replace(/,/g, '');
                if (!isNaN(numericValue) || numericValue === '') {
                    this.props.form.shipping_charges = numericValue;
                }
            }
        },
        formattedCharges: {
            get() {
                return formatNumber(this.props.form.charges)
            },
            set(value) {
                const numericValue = value.replace(/,/g, '');
                if (!isNaN(numericValue) || numericValue === '') {
                    this.props.form.charges = numericValue;
                }
            }
        },
    },
    methods: {
        permissionChecker(e) {
            return appService.permissionChecker(e);
        },
        changeFile: function (e) {
            this.file = e.target.files[0];
        },
        changePaymentFile: function (e) {
            this.paymentFile = e.target.files[0];
        },
        floatFormat: function (num) {
            return appService.floatFormat(num, this.setting.site_digit_after_decimal_point);
        },
        onlyNumber: function (e) {
            return appService.onlyNumber(e);
        },
        taxRateById(id) {
            return this.$refs.productModal.taxRateById(id);
        },
        selectProduct: function (id) {
            const product = this.products.find(product => product.id === id);
            if (product) {
                this.selectedProduct = {
                    name: product.name,
                    quantity: 1,
                    sku: product.sku,
                    tax_id: product.taxes,
                    tax: product.tax,
                    price: product.price,
                    discount: 0,
                    variation_id: 0,
                    variation_names: '',
                    product_id: product.id,
                    is_variation: product.is_variation,
                    mode: 'add'
                }

                if (product.is_variation) {
                    this.loadInitialVariations(product.id);
                    this.modal.isShowModal = true;
                } else {
                    this.productCheck();
                }
            }
        },
        modalSubmit: function () {
            this.productCheck();
            this.modal.isShowModal = false;
            this.productId = null;
        },
        productCheck: function () {
            let productExist = null;
            let oldQuantity = null;
            if (this.selectedProduct.mode === 'edit') {
                productExist = this.datatable[this.dataTableIndex];
            } else {
                if (this.datatable.length > 0) {
                    productExist = this.datatable.find(p =>
                        p.product_id === this.selectedProduct.product_id && p.variation_id === this.selectedProduct.variation_id
                    );
                }
            }

            if (productExist) {
                oldQuantity = this.selectedProduct.mode === 'edit' ? 0 : productExist.quantity;
            }

            let tax = 0;
            let total_tax = 0;
            let total_tax_rate = 0;
            let totalDiscount = this.selectedProduct.discount * this.selectedProduct.quantity;

            total_tax = this.selectedProduct.tax?.tax_rate ?? 0

            let finalItem = {
                mode: this.selectedProduct.mode,
                name: this.selectedProduct.name,
                quantity: this.selectedProduct.quantity + oldQuantity,
                tax_id: this.selectedProduct.tax_id,
                price: +this.selectedProduct.price,
                discount: this.selectedProduct.discount,
                variation_id: this.selectedProduct.variation_id,
                variation_names: this.selectedProduct.variation_names,
                product_id: this.selectedProduct.product_id,
                is_variation: this.selectedProduct.is_variation,
                tax: tax,
                total_tax: total_tax,
                total_tax_rate: total_tax_rate,
                total_discount: totalDiscount,
                subtotal: this.selectedProduct.quantity * this.selectedProduct.price,
                total: (+(this.selectedProduct.quantity * this.selectedProduct.price) + (+total_tax) - (+totalDiscount)).toFixed(2),
                sku: this.selectedProduct.sku,
                item_id: this.selectedProduct.is_variation ? this.selectedProduct.variation_id : this.selectedProduct.product_id
            }

            if (!productExist) {
                this.datatable.push(finalItem);
            } else {
                productExist.quantity = finalItem.quantity;
                productExist.tax_id = finalItem.tax_id;
                productExist.price = finalItem.price;
                productExist.discount = finalItem.discount;
                productExist.tax = finalItem.tax;
                productExist.total_tax = finalItem.total_tax;
                productExist.total_tax_rate = finalItem.total_tax_rate;
                productExist.total_discount = finalItem.total_discount;
                productExist.subtotal = finalItem.subtotal;
                productExist.total = finalItem.total;
                productExist.sku = finalItem.sku;
                productExist.item_id = finalItem.is_variation ? finalItem.variation_id : finalItem.product_id;
                productExist.variation_names = finalItem.variation_names;
                productExist.variation_id = finalItem.variation_id;
            }
        },
        editDatatable: function (index) {
            const product = this.datatable[index];
            this.selectedProduct = {
                name: product.name,
                quantity: product.quantity,
                tax_id: product.tax_id,
                price: product.price,
                discount: product.discount,
                variation_id: product.variation_id,
                variation_names: product.variation_names,
                product_id: product.product_id,
                is_variation: product.is_variation,
                sku: product.sku,
                mode: 'edit'
            }

            this.dataTableIndex = index;
            this.loadInitialVariations(product.product_id);
            this.modal.isShowModal = true;
        },
        save: function () {
            try {
                const fd = new FormData();
                fd.append('supplier_id', this.props.form.supplier_id);
                fd.append('date', this.props.form.date ? this.props.form.date : '');
                fd.append('reference_no', this.props.form.reference_no);
                fd.append('subtotal', this.subtotal);
                fd.append('tax', this.totalTax);
                fd.append('tax_id', this.tax_id);
                fd.append('discount', this.totalDiscount);
                fd.append('total', this.totalPrice);
                fd.append('status', this.props.form.status);
                fd.append('note', this.props.form.note);
                fd.append('products', JSON.stringify(this.datatable));
                fd.append('amount', this.props.form.amount);
                fd.append('payment_date', this.props.form.payment_date);
                fd.append('payment_method', this.props.form.payment_method);
                fd.append('reference_no', this.props.form.reference_no);
                fd.append('add_payment', this.props.form.addPayment);
                fd.append('shipping_charges', this.props.form.shipping_charges);
                fd.append('charges', this.props.form.charges);
                if (this.file) {
                    fd.append('file', this.file);
                }
                if (this.paymentFile) {
                    fd.append('payment_file', this.paymentFile);
                }
                this.loading.isActive = true;
                const tempId = this.$store.getters['purchase/temp'].temp_id;
                this.$store.dispatch('purchase/saveStock', {form: fd})
                    .then((res) => {
                        this.loading.isActive = false;
                        alertService.successFlip((tempId === null ? 0 : 1), this.$t('menu.purchase'));
                        this.reset();
                        this.$router.push({name: 'admin.ingredients_and_stock.purchase.list'});
                    })
                    .catch((err) => {
                        this.loading.isActive = false;
                        this.errors = err.response.data.errors;
                        if (this.errors.global) {
                            alertService.error(this.errors.global[0]);
                        }
                    })
            } catch (err) {
                this.loading.isActive = false;
                alertService.error(err);
            }
        },
        removeProduct: function (productIndex) {
            this.datatable.splice(productIndex, 1);
        },
        updateQuantity: function (i) {
            const tax = this.datatable[i].tax > 0 ? this.datatable[i].tax : 0;
            this.datatable[i].total_tax = tax * this.datatable[i].quantity;
            this.datatable[i].total_discount = this.datatable[i].discount * this.datatable[i].quantity;
            this.datatable[i].subtotal = (Number(this.datatable[i].quantity) * Number(this.datatable[i].price)).toFixed(2);
            this.datatable[i].total = (+(this.datatable[i].quantity * this.datatable[i].price) + (+this.datatable[i].total_tax) - (+this.datatable[i].total_discount)).toFixed(2);
        },
        productList: function () {
            this.loading.isActive = true;
            this.$store.dispatch('product/getPurchasableProduct').then(res => {
                this.loading.isActive = false;
            }).catch((err) => {
                this.loading.isActive = false;
            });
        },
        loadInitialVariations: function (product_id) {
            this.loading.isActive = true;
            this.$store.commit('productVariation/initialVariation', []);
            this.$store.dispatch("productVariation/initialVariation", product_id).then((res) => {
                this.loading.isActive = false;
            }).catch((err) => {
                this.loading.isActive = false;
            });
        },
        purchaseInfo: function () {
            if (!isNaN(this.$route.params.id)) {
                this.$store.dispatch('purchase/edit', this.$route.params.id).then((res) => {
                    this.getPurchase(res.data.data);
                })
            }
        },
        getPurchase: function (purchase) {
            this.props.form.purchase_id = purchase.id;
            this.props.form.date = purchase.date;
            this.props.form.supplier_id = purchase.supplier_id;
            this.props.form.reference_no = purchase.reference_no ? purchase.reference_no : '';
            this.props.form.total = purchase.total;
            this.props.form.status = purchase.status;
            this.props.form.note = purchase.note;
            const products = [];
            for (let i = 0; i < purchase.products.length; i++) {
                const product = purchase.products[i];
                const tax_id = [];
                let total_tax_rate = 0;
                if (product.taxes) {
                    for (let j = 0; j < product.taxes.length; j++) {
                        const tax = product.taxes[j];
                        tax_id.push(tax.tax_id);
                        total_tax_rate = total_tax_rate + +tax.tax_rate;
                    }
                }
                products.push({
                    product_id: product.product_id,
                    item_id: product.item_id,
                    variation_names: product.variation_names,
                    sku: product.sku,
                    name: product.product_name,
                    price: this.floatFormat(product.price),
                    quantity: product.quantity,
                    discount: product.discount > 0 ? product.discount / product.quantity : 0,
                    total_discount: +product.discount,
                    tax: product.tax > 0 ? product.tax / product.quantity : 0,
                    total_tax: product.tax,
                    total_tax_rate: total_tax_rate,
                    tax_id: tax_id,
                    subtotal: product.subtotal,
                    total: product.total,
                    is_variation: !!product.product_variation,
                    variation_id: product.product_variation ? product.item_id : 0
                });
            }
            this.datatable = products;
        },
        reset: function () {
            this.props.form.purchase_id = 0;
            this.props.form.supplier_id = null;
            this.props.form.date = "";
            this.props.form.payment_method = null;
            this.props.form.date = "";
            this.props.form.payment_date = "";
            this.props.form.reference_no = "";
            this.props.form.amount = "";
            this.props.form.reference_no = "";
            this.props.form.reference_no = "";
            this.props.form.total = null;
            this.props.form.status = null;
            this.props.form.note = "";
            this.props.form.products = [];
            this.datatable = [];
            this.file = "";
            this.$refs["fileProperty"].value = "";
            this.errors = {}
        }
    }
}
</script>
