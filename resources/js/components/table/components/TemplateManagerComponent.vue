<template>
    <div class="" v-if="templateId === 1">
        <ContactUsComponent />
    </div>
</template>

<script setup>
import ContactUsComponent from "../page/ContactUsComponent.vue";

defineProps({
    templateId: Number
});
</script>
