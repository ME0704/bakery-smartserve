<template>
    <button class="settings-btn w-full md:hidden flex items-center justify-center gap-2 p-2 rounded bg-primary text-white">
        <span class="capitalize">{{ $t('menu.settings_menu') }}</span>
        <i class="fa-solid fa-chevron-down text-sm"></i>
    </button>
    <div class="h-0 overflow-hidden md:h-auto md:overflow-auto transition-all duration-300">
        <nav class="db-card p-3">
            <router-link v-if="permissionChecker('ingredients_and_stock_ingredients')" :to="{ name: 'admin.ingredients_and_stock.ingredients' }" class="db-tab-btn">
                <img
                    width="20"
                    :src="`/svg/ingredient.svg`"
                    alt="Ingredients"
                    class="menu-icon"
                />
                Ingredients
            </router-link>
            <router-link v-if="permissionChecker('ingredients_and_stock_ingredients_stock_list')"  :to="{ name: 'admin.ingredients_and_stock.ingredients.stock_list' }" class="db-tab-btn">
                <img
                    width="20"
                    :src="`/svg/ingredients_stock.svg`"
                    alt="Ingredients"
                    class="menu-icon"
                />
                Ingredient stock
            </router-link>
            <router-link v-if="permissionChecker('ingredients_and_stock_ingredients_purchase')"  :to="{ name: 'admin.ingredients_and_stock.purchase.ingredients' }" class="db-tab-btn">
                <img
                    width="20"
                    :src="`/svg/Ingredient_purchase.svg`"
                    alt="Ingredients"
                    class="menu-icon"
                />
                Purchase Ingredient
            </router-link>
            <router-link v-if="permissionChecker('ingredients_and_stock_stock_list')"  :to="{ name: 'admin.ingredients_and_stock.stock_list' }" class="db-tab-btn">
                <img
                    width="20"
                    :src="`/svg/Item_stock.svg`"
                    alt="Ingredients"
                    class="menu-icon"
                />
                Item Stock
            </router-link>
            <router-link v-if="permissionChecker('ingredients_and_stock_stock_list_purchase')"  :to="{ name: 'admin.ingredients_and_stock.purchase' }" class="db-tab-btn">
                <img
                    width="20"
                    :src="`/svg/Purchase_item.svg`"
                    alt="Ingredients"
                    class="menu-icon"
                />
                Purchase Items
            </router-link>
            <router-link v-if="permissionChecker('ingredients_and_stock_stock_suppliers')"  :to="{ name: 'admin.ingredients_and_stock.supplier' }" class="db-tab-btn">
                <img
                    width="20"
                    :src="`/svg/Suppliers.svg`"
                    alt="Ingredients"
                    class="menu-icon"
                />
                {{ $t("menu.suppliers") }}
            </router-link>
            <router-link v-if="permissionChecker('ingredients_and_stock_stock_suppliers')"  :to="{ name: 'admin.ingredients_and_stock.unit' }"
                         class="db-tab-btn">
                <img
                    width="20"
                    :src="`/svg/Suppliers.svg`"
                    alt="Ingredients"
                    class="menu-icon"
                />
                Units
            </router-link>
        </nav>
    </div>
</template>

<script>
import appService from "../../../services/appService";

export default {
    name: "IngredientsStockComponent",
    methods: {
        permissionChecker(e) {
            return appService.permissionChecker(e);
        },
    }
};
</script>
