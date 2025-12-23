<template>
    <VueElementLoading spinner="bar-fade-scale" color="#696cff" :active="isActive" :is-full-screen="true"/>
</template>

<script setup>
import VueElementLoading from 'vue-element-loading';
import { defineProps } from 'vue';

defineProps({
    isActive: {
        type: Boolean,
        default: false
    }
});
</script>
