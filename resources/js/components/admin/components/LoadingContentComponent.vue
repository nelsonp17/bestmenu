<template>
    <VueElementLoading spinner="bar-fade-scale" color="#696cff" :active="props.isActive" :is-full-screen="false"/>
</template>

<script setup>
import VueElementLoading from 'vue-element-loading';

import { defineProps } from 'vue';
const props = defineProps({
    isActive: {
        type: Boolean,
        default: false
    }
});
</script>
