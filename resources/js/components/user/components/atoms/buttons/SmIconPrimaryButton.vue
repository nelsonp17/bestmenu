<template>
    <button class="db-table-action view">
        <i :class="iconClass"></i>
        <span class="db-tooltip">{{tooltip}}</span>
    </button>
</template>

<script>
export default {
    name: "SmIconPrimaryButton",
    props:{
        iconClass: {
            type: String,
            default: "lab lab-taxes"
        },
        tooltip: {
            type: String,
            default: ""
        }
    }
}
</script>

<style scoped>

</style>
