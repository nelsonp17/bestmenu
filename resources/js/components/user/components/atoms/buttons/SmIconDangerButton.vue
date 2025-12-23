<template>
    <button class="db-table-action delete">
        <i :class="iconClass"></i>
        <span class="db-tooltip">{{tooltip}}</span>
    </button>
</template>

<script>
export default {
    name: "SmIconDangerButton",
    props:{
        iconClass: {
            type: String,
            default: "lab lab-delete"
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
