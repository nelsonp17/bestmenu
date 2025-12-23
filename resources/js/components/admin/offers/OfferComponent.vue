<template>
    <div class="row">
        <div class="col-12">
            <BreadcrumbComponent />
        </div>

        <router-view></router-view>
    </div>
</template>

<script setup>
import BreadcrumbComponent from "../components/BreadcrumbComponent.vue";
import { defineOptions } from 'vue';

defineOptions({
    name: "OfferComponent",
    components: {
        BreadcrumbComponent
    }
});
</script>

<style scoped>

</style>
