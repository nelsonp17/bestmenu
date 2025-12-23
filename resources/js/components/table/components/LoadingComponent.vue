<template>
    <VueElementLoading spinner="bar-fade-scale" color="#696cff" :active="props.isActive" :is-full-screen="true"/>
</template>

<script setup>
import VueElementLoading from 'vue-element-loading';

const props = defineProps({
    isActive: Boolean
});
</script>
