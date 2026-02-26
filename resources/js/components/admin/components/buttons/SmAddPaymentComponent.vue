<template>
<!--    <router-link class="db-table-action view db-table-action edit" :to="{ name: this.$props.link, params: { id: this.$props.id } }">-->
<!--        <i class="fa fa-credit-card"></i>-->
<!--        <span class="db-tooltip">Add Payment</span>-->
<!--    </router-link>-->

    <router-link
        class="db-table-action view db-table-action edit"
        :to="shouldEnableLink ? { name: this.$props.link, params: { id: this.$props.id } } : null"
        :class="{ 'cursor-not-allowed pointer-events-none text-gray-400': !shouldEnableLink }">
        <i class="fa fa-credit-card"></i>
        <span class="db-tooltip">Add Payment</span>
    </router-link>

</template>

<script>
export default {
    name: "SmAddPaymentComponent",
    props: {
        link: String,
        id: Number,
        shouldEnableLink: {
            type: Boolean,
            default: true
        }
    }
}
</script>
