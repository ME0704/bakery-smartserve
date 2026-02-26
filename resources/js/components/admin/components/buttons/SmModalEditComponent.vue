<template>
    <button class="db-btn-outline sm success modal-btn m-0.5">
        <i class="lab lab-edit-line"></i>
        <span>{{ buttonText }}</span>
    </button>
</template>

<script>
export default {
    name: "SmModalEditComponent",
    props: {
        buttonText: {
            type: String,
            default: () => "Edit",
        },
    },
}
</script>

<style scoped>

</style>
