import ItemCategoryComponent from "../../components/admin/settings/ItemCategory/ItemCategoryComponent.vue";
import ItemCategoryListComponent from "../../components/admin/settings/ItemCategory/ItemCateogryListComponent.vue";
import ItemCategoryShowComponent from "../../components/admin/settings/ItemCategory/ItemCategoryShowComponent.vue";
import ItemAttributeComponent from "../../components/admin/settings/ItemAttribute/ItemAttributeComponent.vue";
import ItemAttributeListComponent from "../../components/admin/settings/ItemAttribute/ItemAttributeListComponent.vue";
import ProductAttributeShowComponent from "../../components/admin/settings/ItemAttribute/ProductAttributeShowComponent.vue";

export default [
    {
        path: "/admin/item-categories",
        component: ItemCategoryComponent,
        name: "admin.itemCategory",
        redirect: { name: "admin.itemCategory.list" },
        meta: {
            isFrontend: false,
            auth: true,
            permissionUrl: "settings",
            breadcrumb: "item_categories",
        },
        children: [
            {
                path: "list",
                component: ItemCategoryListComponent,
                name: "admin.itemCategory.list",
                meta: {
                    isFrontend: false,
                    auth: true,
                    permissionUrl: "settings",
                    breadcrumb: "",
                },
            },
            {
                path: "show/:id",
                component: ItemCategoryShowComponent,
                name: "admin.itemCategory.show",
                meta: {
                    isFrontend: false,
                    auth: true,
                    permissionUrl: "settings",
                    breadcrumb: "view",
                },
            },
        ],
    },
    {
        path: "/admin/item-attributes",
        component: ItemAttributeComponent,
        name: "admin.itemAttribute",
        redirect: { name: "admin.itemAttribute.list" },
        meta: {
            isFrontend: false,
            auth: true,
            permissionUrl: "settings",
            breadcrumb: "item_attributes",
        },
        children: [
            {
                path: "list",
                component: ItemAttributeListComponent,
                name: "admin.itemAttribute.list",
                meta: {
                    isFrontend: false,
                    auth: true,
                    permissionUrl: "settings",
                    breadcrumb: "",
                },
            },
            {
                path: "show/:id",
                component: ProductAttributeShowComponent,
                name: "admin.productAttribute.show",
                meta: {
                    isFrontend: false,
                    auth: true,
                    permissionUrl: "settings",
                    breadcrumb: "view",
                },
            },
        ],
    },
]
