<template>
    <button class="db-btn-outline sm danger modal-btn m-0.5">
        <i class="lab lab-delete"></i>
        <span>{{ buttonText }}</span>
    </button>
</template>

<script>
export default {
    name: "SmDeleteComponent",
    props: {
        buttonText: {
            type: String,
            default: () => "Delete",
        },
    },
}
</script>

<style scoped>

</style>
