<template>
    <aside class="db-sidebar mt-5" :style="{ marginTop: headerHeight + 'px',paddingBottom: headerHeight + 'px' }">
        <div class="db-sidebar-header">
            <button class="fa-solid fa-xmark xmark-btn close-db-menu"></button>
        </div>
        <!--        {{ menus }}-->
        <nav class="db-sidebar-nav">
            <ul class="db-sidebar-nav-list" v-if="menus.length > 0" v-for="menu in menus" :key="menu">
                <li class="db-sidebar-nav-item" v-if="menu.url === '#' && menu.status===1">
                    <a href="javascript:void(0);" class="db-sidebar-nav-title">
                        {{ menu.name }}
                    </a>
                </li>

                <li class="db-sidebar-nav-item" v-else>
                    <router-link :to="'/admin/' + menu.url" class="db-sidebar-nav-menu">
                        <img
                            v-if="menu.svg"
                            width="20"
                            :src="`/svg/${menu.svg}`"
                            :alt="menu.name"
                            class="menu-icon"
                        />
                        <i class="text-sm" :class="menu.icon" v-else></i>
                        <span class="text-base flex-auto"> {{ menu.name }}</span>
                    </router-link>
                </li>

                <li class="db-sidebar-nav-item" v-if="menu.children  && menu.status===1" v-for="children in menu.children">
                    <router-link :to="'/admin/' + children.url" class="db-sidebar-nav-menu">
                        <!--                        <i class="text-sm" :class="children.icon"></i>-->
                        <img
                            v-if="children.svg !== null"
                            width="20"
                            :src="`/svg/${children.svg}`"
                            :alt="children.name"
                            class="menu-icon"
                        />
                        <i class="text-sm" :class="children.icon" v-else></i>
                        <span class="text-base flex-auto">{{ children.name }}</span>
                    </router-link>
                </li>
            </ul>
        </nav>
    </aside>
</template>

<script>

import constants from "../../../enums/modules/constants";

export default {
    name: "BackendMenuComponent",
    data: function () {
        return {
            activeParentId: 1,
            activeChildId: 0
        }
    },
    computed: {
        setting: function () {
            return this.$store.getters['frontendSetting/lists'];
        },
        headerHeight: function () {
            const height = this.$store.getters['company/headerHeight']
            const imageHeight = this.$store.getters['company/imageHeight']
            if (imageHeight >= constants.IMAGE_SIZE) {
                return height
            } else {
                return constants.DEFAULT_HEADER_MARGIN_BOTTOM;
            }
        },
        menus: function () {
            return this.$store.getters.authMenu;
        }
    }
}
</script>
