<template>
    <LoadingComponent :props="loading"/>
    <SmModalCreateComponent :props="addButton"/>

    <div id="modal" class="modal">
        <div class="modal-dialog w-full max-w-[900px]">
            <div class="modal-header">
                <h3 class="modal-title">Production Process</h3>
                <button class="modal-close fa-solid fa-xmark text-xl text-slate-400 hover:text-red-500"
                        @click="reset"></button>
            </div>

            <div class="modal-body">
                <form @submit.prevent="save">
                    <div class="form-row">
                        <div class="form-col-12">
                            <label for="name" class="db-field-title required">{{ $t("label.name") }}</label>
                            <input v-model="props.form.name" v-bind:class="errors.name ? 'invalid' : ''" type="text"
                                   id="name" class="db-field-control">
                            <small class="db-field-alert" v-if="errors.name">{{ errors.name[0] }}</small>
                        </div>
                        <div class="form-col-12 sm:form-col-12">
                            <label for="item" class="db-field-title required">
                                Item to Produce
                            </label>
                            <vue-select ref="item" class="db-field-control f-b-custom-select"
                                        id="item" v-bind:class="errors.item_id ? 'invalid' : ''"
                                        v-model="props.form.item_id" :options="items" label-by="name"
                                        value-by="id" :closeOnSelect="true" :searchable="true" :clearOnClose="true"
                                        placeholder="--"
                                        search-placeholder="--"/>

                            <small class="db-field-alert" v-if="errors.item_id">
                                {{ errors.item_id[0] }}
                            </small>
                        </div>

                        <div class="form-col-12">
                            <div class="rounded-lg border border-amber-100">
                                <div class="row p-5">
                                    <div class="form-col-12 ">
                                        <label class="db-field-title ">
                                            Ingredients/Raw Materials
                                        </label>
                                        <div class="relative w-full h-12">
                                            <button type="button"
                                                    class="lab-line-qrcode absolute top-1/2 -translate-y-1/2 left-4 z-10 cursor-pointer"></button>
                                            <vue-select class="h-full pr-4 pl-11" v-model="ingredientId"
                                                        :options="AllIngredients"
                                                        label-by="name" value-by="id" :closeOnSelect="true"
                                                        :searchable="true"
                                                        :clearOnClose="true" :placeholder="$t('label.select_one')"
                                                        search-placeholder="--"
                                                        @update:modelValue="selectIngredient($event)"
                                            />
                                        </div>
                                        <small class="db-field-alert"
                                               v-if="errors.products">{{ errors.products[0] }}</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-col-12" v-if="datatable?.length>0">
                            <label class="db-field-title">Selected Ingredients</label>
                            <div class="db-table-responsive border rounded-md overflow-x-auto">
                                <table class="db-table">
                                    <thead class="db-table-head border-t-0">
                                    <tr class="db-table-head-tr">
                                        <th class="db-table-head-th">Name
                                        </th>
                                        <th class="db-table-head-th">
                                            Buying Price
                                        </th>
                                        <th class="db-table-head-th w-32">Qty</th>
                                        <th class="db-table-head-th">
                                            Cost Price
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
                                        </td>
                                        <td class="db-table-body-td">
                                          <number-input-formatted
                                              v-model="item.buying_price"
                                              :index="index"
                                              @updateQuantity="updateQuantity"
                                          />
                                        </td>
                                        <td class="db-table-body-td">
                                          <number-input-formatted
                                              v-model="item.quantity"
                                              :index="index"
                                              @updateQuantity="updateQuantity"
                                          />
                                        </td>
                                        <td class="db-table-body-td">
                                            {{ floatFormat(item.total) }}
                                        </td>
                                        <td class="db-table-body-td">
                                            <SmIconDeleteComponent @click.prevent="removeProduct(index)"/>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th class="db-table-body-td" colspan="2">Total cost</th>
                                        <th class="db-table-body-td"></th>
                                        <th class="db-table-body-td">
                                            {{ floatFormat(totalPrice) }}
                                        </th>
                                        <th class="db-table-body-td"></th>
                                    </tr>
                                    <tr>
                                        <th class="db-table-body-td text-primary text-xl" colspan="2">Overall cost</th>
                                        <th class="db-table-body-td text-xl text-primary" colspan="3">
<!--                                            <input v-on:keypress="onlyNumber($event) "-->
<!--                                                   v-model="this.overallCost"-->
<!--                                                   type="number"-->
<!--                                                   class="db-field-control">-->
                                          <number-input-formatted v-model="overallCost" />

                                        </th>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>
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
import SmIconDeleteComponent from "../../components/buttons/SmIconDeleteComponent.vue";
import {isProxy, toRaw} from "vue";
import NumberInputFormatted from "../../../custom/number-input-formatted.vue";

export default {
    name: "ProductionSetupCreateComponent",
    components: {NumberInputFormatted, SmIconDeleteComponent, SmModalCreateComponent, LoadingComponent},
    props: ['props'],
    data() {
        return {
            loading: {
                isActive: false
            },
            datatable: [],
            ingredients: [],
            data: this.props,
            finalItem: null,
            overallCost: null,
            addButton: {
                title: "Add Production Process"
            },
            ingredientId: null,
            enums: {
                statusEnum: statusEnum,
                statusEnumArray: {
                    [statusEnum.ACTIVE]: this.$t("label.active"),
                    [statusEnum.INACTIVE]: this.$t("label.inactive")
                }
            },
            selectedIngredient: null,
            search: {
                status: statusEnum.ACTIVE,
                parent_id: 0,
                order_column: 'id',
                order_type: 'desc'
            },
            image: "",
            errors: {},
            form: {
                name: "",
                item_id: null,
                // ingredients: null,
                status: statusEnum.ACTIVE,
            }
        }
    },
    computed: {
        items: function () {
            return this.$store.getters['production/items'];
        },
        AllIngredients: function () {
            return this.$store.getters['production/ingredients'];
        },
        formattedPrice: {
            get() {
                return this.formatNumber(this.internalPrice)
            },
            set(value) {
                const numericValue = value.replace(/,/g, '');
                if (!isNaN(numericValue) || numericValue === '') {
                    this.internalPrice = numericValue;
                    this.$emit('update:form', {...this.props.form, price: numericValue});
                }
            }
        },
        totalPrice: function () {
            const total = this.datatable.reduce((sum, item) => {
                return sum + +item.total;
            }, 0);
            this.overallCost = total;
            return total;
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
        setting: function () {
            return this.$store.getters['frontendSetting/lists']
        },
        formattedBuyingPrice: {
            get() {
                return this.formatNumber(this.internalBuyingPrice)
            },
            set(value) {
                const numericValue = value.replace(/,/g, '');
                if (!isNaN(numericValue) || numericValue === '') {
                    this.internalBuyingPrice = numericValue;
                    this.$emit('update:form', {...this.props.form, buying_price: numericValue});
                }
            }
        },
    },
    mounted() {
        this.$store.dispatch('production/items').then().catch();
        this.$store.dispatch('production/ingredients').then().catch();
    },
    methods: {
        formatNumber(value) {
            if (!value) return '';
            return Number(value).toLocaleString();
        },
        floatFormat: function (num) {
            return appService.floatFormat(num, this.setting.site_digit_after_decimal_point);
        },
        onlyNumber: function (e) {
            return appService.onlyNumber(e);
        },
        removeProduct: function (productIndex) {
            this.datatable.splice(productIndex, 1);
        },
        updateQuantity: function (i) {
            const tax = this.datatable[i].tax > 0 ? this.datatable[i].tax : 0;
            this.datatable[i].total_tax = tax * this.datatable[i].quantity;
            this.datatable[i].total_discount = this.datatable[i].discount * this.datatable[i].quantity;
            this.datatable[i].subtotal = (Number(this.datatable[i].quantity) * Number(this.datatable[i].buying_price)).toFixed(2);
            this.datatable[i].total = (+(this.datatable[i].quantity * this.datatable[i].buying_price) + (+this.datatable[i].total_tax) - (+this.datatable[i].total_discount)).toFixed(2);
        },
        updateIngredients(value) {
            if (this.props && this.props.form && this.props.form.ingredients) {
                this.ingredients = this.props.form.ingredients;
                this.datatable = [];
                if (isProxy(this.ingredients)) {
                    toRaw(this.ingredients).forEach((ingredient) => {
                        let item = {
                            name: ingredient.name,
                            quantity: ingredient.pivot.quantity,
                            buying_price: ingredient.pivot.buying_price,
                            discount: 0,
                            ingredient_id: ingredient.pivot.ingredient_id,
                            tax: 0,
                            total_tax: 0,
                            total_tax_rate: 0,
                            total_discount: 0,
                            subtotal: ingredient.pivot.quantity * ingredient.pivot.buying_price,
                            total: (+(ingredient.pivot.quantity * ingredient.pivot.buying_price) + (+0) - (+0)).toFixed(2),
                        }
                        this.datatable.push(item);
                    })
                }
            }
        },

        selectIngredient: function (id) {
            const ingredient = this.AllIngredients.find(ingredient => ingredient.id === id);
            if (ingredient) {
                this.selectedIngredient = {
                    name: ingredient.name,
                    quantity: 1,
                    buying_price: ingredient.buying_price,
                    discount: 0,
                    ingredient_id: ingredient.id,
                    mode: 'add'
                }
                this.ingredientCheck();
            }
        },
        ingredientCheck: function () {
            let ingredientExists = null;
            let oldQuantity = null;
            if (this.selectedIngredient.mode === 'edit') {
                ingredientExists = this.datatable[this.dataTableIndex];
            } else {
                if (this.datatable?.length > 0) {
                    ingredientExists = this.datatable.find(p =>
                        p.ingredient_id === this.selectedIngredient.ingredient_id
                    );
                }
            }

            if (ingredientExists) {
                oldQuantity = this.selectedIngredient.mode === 'edit' ? 0 : ingredientExists.quantity;
            }

            let tax = 0;
            let total_tax = 0;
            let total_tax_rate = 0;
            let totalDiscount = 0;

            total_tax = 0

            let finalItem = {
                mode: this.selectedIngredient.mode,
                name: this.selectedIngredient.name,
                quantity: this.selectedIngredient.quantity + oldQuantity,
                buying_price: +this.selectedIngredient.buying_price,
                discount: this.selectedIngredient.discount,
                ingredient_id: this.selectedIngredient.ingredient_id,
                tax: 0,
                total_tax: 0,
                total_tax_rate: 0,
                total_discount: 0,
                subtotal: this.selectedIngredient.quantity * this.selectedIngredient.buying_price,
                total: (+(this.selectedIngredient.quantity * this.selectedIngredient.buying_price) + (+total_tax) - (+totalDiscount)).toFixed(2),
            }
            this.finalItem = finalItem;

            if (!ingredientExists) {
                this.datatable.push(finalItem);
            } else {
                ingredientExists.quantity = finalItem.quantity;
                ingredientExists.buying_price = finalItem.buying_price;
                ingredientExists.discount = finalItem.discount;
                ingredientExists.tax = finalItem.tax;
                ingredientExists.total_tax = finalItem.total_tax;
                ingredientExists.total_discount = finalItem.total_discount;
                ingredientExists.subtotal = finalItem.subtotal;
                ingredientExists.total = finalItem.total;
            }
        },
        reset: function () {
            appService.modalHide();
            this.$store.dispatch('benefits/reset').then().catch();
            this.errors = {};
            this.$props.props.form = {
                name: "",
                item_id: null,
                ingredients: null,
                status: statusEnum.ACTIVE
            }
        },
        save: function () {
            try {
                const tempId = this.$store.getters['production/temp'].temp_id;
                this.loading.isActive = true;
                this.$store.dispatch('production/saveSetup', {
                    form: {
                        name: this.props.form.name,
                        item_id: this.props.form.item_id,
                        overall_cost: this.overallCost,
                        ingredients: this.datatable,
                    },
                    search: this.props.search
                }).then((res) => {
                    appService.modalHide();
                    this.loading.isActive = false;
                    alertService.successFlip((tempId === null ? 0 : 1), 'Production Process Saved Successfully');

                    this.datatable = [];
                    this.$props.props.form = {
                        name: "",
                        item_id: null,
                        ingredients: null,
                        status: statusEnum.ACTIVE
                    }
                    this.image = "";
                    this.errors = {};
                }).catch(({response}) => {
                    this.loading.isActive = false;
                    if (typeof response?.data?.errors === 'object') {
                        this.errors = response.data.errors;
                    } else {
                        alertService.error(response.data.message);
                    }
                })
            } catch (err) {
                this.loading.isActive = false;
                alertService.error(err)
            }
        },
    },
    watch: {
        props: {
            deep: true,
            immediate: true,
            handler(newValue, oldValue) {
                this.updateIngredients(newValue);
            }
        },
        'props.form.price': {
            immediate: true,
            handler(newValue) {
                this.internalPrice = newValue || '';
            }
        },
    },
}
</script>
