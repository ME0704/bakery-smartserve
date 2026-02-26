<template>
<!--    <router-link  class="db-table-action edit" :to="{ name: this.$props.link, params: { id: this.$props.id } }">-->
<!--        <i class="lab lab-edit-line"></i>-->
<!--        <span class="db-tooltip">{{ $t('button.edit') }}</span>-->
<!--    </router-link>-->

    <router-link
        class="db-table-action edit"
        :to="shouldEnableLink ? { name: this.$props.link, params: { id: this.$props.id } } : null"
        :class="{ 'cursor-not-allowed pointer-events-none text-gray-400': !shouldEnableLink }">
        <i class="lab lab-edit-line"></i>
        <span class="db-tooltip">{{ $t('button.edit') }}</span>
    </router-link>
</template>

<script>
export default {
    name: "SmIconEditComponent",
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

<style scoped>

</style>
