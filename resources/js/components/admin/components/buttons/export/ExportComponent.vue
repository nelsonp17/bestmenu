<template>
    <button class="db-card-filter-btn dropdown-btn">
        <i class="lab lab-file-export lab-font-size-17"></i>
        <span>{{ $t('button.export') }}</span>
    </button>
</template>

<script setup>
import { useI18n } from 'vue-i18n';

const { t: $t } = useI18n();
</script>
<style lang="css" scoped>
    .db-card-filter-btn{
        padding-top: 9px;
        padding-bottom: 9px;
    }
</style>
