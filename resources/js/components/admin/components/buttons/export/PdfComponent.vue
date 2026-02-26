<template>
    <a href="#" @click.prevent="pdfDownload" class="db-card-filter-dropdown-menu">
        <i class="fa-regular fa-file-pdf"></i>PDF</a>
</template>

<script>

export default {
    name: "PdfComponent",
    props: {
        method: { type: Function }
    },
    methods: {
        pdfDownload: function () {
            this.method();
        }
    }
}
</script>
