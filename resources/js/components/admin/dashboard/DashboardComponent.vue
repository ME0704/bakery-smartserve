<template>
    <LoadingComponent :props="loading"/>
    <!--    <div v-if="demo === 'true' || demo === 'TRUE' || demo === 'True' || demo === '1' || demo === 1"-->
    <!--        class="mb-4 bg-red-100 p-2 pl-4  rounded">-->
    <!--        <h2 class="mb-1">{{ $t('label.reminder') }}</h2>-->
    <!--        <p>{{ $t('label.data_reset') }}</p>-->
    <!--    </div>-->

    <div class="mb-8 mt-10">
        <h3 class="font-semibold text-[26px] leading-10 capitalize text-primary">{{ visitorMessage() }}</h3>
        <h4 class="font-medium text-[22px] leading-[34px] capitalize">{{ authInfo.name }}</h4>
    </div>
    <!--========OVERVIEW START=============-->
    <OverviewComponent v-if="permissionChecker('dashboard')"/>
    <!--========OVERVIEW END=============-->
    <div class="row" v-if="permissionChecker('dashboard')">
        <!--========SALES SUMMARY START=============-->
        <SalesSummaryComponent/>
        <!--========SALES SUMMARY END=============-->

        <!--========CUSTOMER STATS START=============-->
        <CustomerStatsComponent/>
        <!--========CUSTOMER STATS END=============-->

        <!--========FEATURED ITEMS START=============-->
        <FeaturedItemsComponent/>
        <!--========FEATURED ITEMS END=============-->

        <!--========MOST POPULAR ITEMS START=============-->
        <MostPopularItemsComponent/>
        <!--========MOST POPULAR ITEMS END=============-->
    </div>
<!--    <ExceptionComponent v-else/>-->
    <section v-else class="pt-16 pb-12 flex flex-col items-center justify-center text-center">
        <h3 class="capitalize text-[26px] font-medium leading-[40px] mb-2">{{ $t('message.403_page') }}</h3>
        <p class="text-lg font-normal leading-[34px] mb-8">{{ $t('message.not_authorize') }}</p>
    </section>

</template>

<script>
import LoadingComponent from "../components/LoadingComponent";
import OverviewComponent from "./OverviewComponent";
import FeaturedItemsComponent from "./FeaturedItemsComponent";
import MostPopularItemsComponent from "./MostPopularItemsComponent";
import SalesSummaryComponent from "./SalesSummaryComponent";
import CustomerStatsComponent from "./CustomerStatsComponent";
import ENV from "../../../config/env";
import appService from "../../../services/appService";
import SmIconViewComponent from "../components/buttons/SmIconViewComponent.vue";
import ExceptionComponent from "../../frontend/otherPage/ExceptionComponent.vue";

export default {
    name: "DashboardComponent",
    components: {
        ExceptionComponent,
        SmIconViewComponent,
        LoadingComponent,
        OverviewComponent,
        FeaturedItemsComponent,
        MostPopularItemsComponent,
        SalesSummaryComponent,
        CustomerStatsComponent
    },
    data() {
        return {
            loading: {
                isActive: false,
            },
            demo: ENV.DEMO
        };
    },

    computed: {
        authInfo: function () {
            return this.$store.getters.authInfo;
        }
    },
    methods: {
        permissionChecker(e) {
            return appService.permissionChecker(e);
        },
        visitorMessage: function () {
            let greet;
            let myDate = new Date();
            let hrs = myDate.getHours();
            if (hrs < 12) {
                greet = this.$t('message.good_morning');
            } else if (hrs >= 12 && hrs <= 17) {
                greet = this.$t('message.good_afternoon');
            } else if (hrs >= 17 && hrs <= 24) {
                greet = this.$t('message.good_evening');
            }
            return greet;
        }
    }
}
</script>
