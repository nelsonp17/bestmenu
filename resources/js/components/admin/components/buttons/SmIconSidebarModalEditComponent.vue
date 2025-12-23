<template>
    <button @click="$emit('click')" class="db-table-action edit">
        <i class="lab lab-edit-line"></i>
        <span class="db-tooltip">{{ $t('button.edit') }}</span>
    </button>
</template>

<script setup>
import { defineEmits } from 'vue';

defineEmits(['click']);
</script>

<style scoped>

</style>
