<template>
    <LoadingComponent :props="loading" />
    <OrderDetailsComponent :order="order" :orderItems="orderItems" :orderBranch="orderBranch"
        :orderAddress="orderAddress" />
</template>
<script setup>

import LoadingComponent from "../components/LoadingComponent.vue";
// import alertService from "../../../services/alertService";
import appService from "../../../services/appService";
import OrderDetailsComponent from "../components/OrderDetailsComponent.vue";
import { ref, reactive, onMounted, computed } from 'vue';
import { useMyOrderDetailsStore } from "@/stores";
import { useRoute } from 'vue-router';

const route = useRoute();
const myOrderDetailsStore = useMyOrderDetailsStore();

const loading = reactive({
    isActive: false,
});

const order = computed(() => myOrderDetailsStore.orderDetails);
const orderItems = computed(() => myOrderDetailsStore.orderItems);
const orderBranch = computed(() => myOrderDetailsStore.orderBranch);
const orderAddress = computed(() => myOrderDetailsStore.orderAddress);

const orderStatusClass = (status) => {
    return appService.orderStatusClass(status);
};

onMounted(() => {
    if (route.params.id) {
        loading.isActive = true;
        myOrderDetailsStore.orderDetailsAction({
            id: route.params.id,
            orderId: route.params.orderId
        }).then((res) => {
            loading.isActive = false;
        }).catch((error) => {
            loading.isActive = false;
        });
    }
});
</script>
