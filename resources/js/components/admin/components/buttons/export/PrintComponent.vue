<template>
    <button @click="printComponent" class="db-card-filter-dropdown-menu">
        <i class="lab lab-printer-line lab-font-size-17"></i>
        {{ $t('button.print') }}
    </button>
</template>

<script setup>
import { defineProps } from 'vue';
import { useI18n } from 'vue-i18n';

const props = defineProps(['props']);
const { t: $t } = useI18n();

const printComponent = () => {
    window.print();
};
</script>
