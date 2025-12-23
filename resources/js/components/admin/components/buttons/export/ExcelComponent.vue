<template>
    <a href="#" @click.prevent="excelDownload" class="db-card-filter-dropdown-menu">
        <i class="lab lab-file-excel lab-font-size-15"></i>
        {{ $t('button.excel') }}
    </a>
</template>

<script setup>
import { defineProps } from 'vue';
import { useI18n } from 'vue-i18n';

const props = defineProps({
    method: { type: Function, required: true }
});
const { t: $t } = useI18n();

const excelDownload = () => {
    props.method();
};
</script>
