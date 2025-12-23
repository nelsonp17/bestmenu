<template>
    <button class="db-card-filter-btn table-filter-btn" v-if="multiple===false">
        <i class="lab lab-filter lab-font-size-14"></i>
        <span>{{ $t('button.filter') }}</span>
    </button>
    <button class="db-card-filter-btn  table-filter-btn-tab-id" :data-table-id="tableId" v-else>
        <i class="lab lab-filter lab-font-size-14"></i>
        <span>{{ $t('button.filter') }}</span>
    </button>

</template>

<script setup>
defineProps({
    multiple: {
        default: false
    },
    tableId: {
        type: String,
        default: ''
    }
})
</script>
<style lang="css" scoped>
    .db-card-filter-btn{
        padding-top: 11px;
        padding-bottom: 10px;
    }
</style>
