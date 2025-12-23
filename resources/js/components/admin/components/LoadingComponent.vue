<template>
    <VueElementLoading spinner="bar-fade-scale" color="#3498db" :active="props.isActive" :is-full-screen="true"/>
</template>

<script setup>
import VueElementLoading from 'vue-element-loading';

const props = defineProps({
    isActive: {
        type: Boolean,
        default: false
    }
});

</script>
