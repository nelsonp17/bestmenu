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
import { ref, reactive, computed, onMounted } from 'vue';
import { useRoute } from 'vue-router';
import { useStore } from '../../../stores/index';

const store = useStore();
const route = useRoute();

const loading = reactive({
    isActive: false,
});

const order = computed(() => {
    return store.getters['myOrderDetails/orderDetails'];
});
const orderItems = computed(() => {
    return store.getters['myOrderDetails/orderItems'];
});
const orderBranch = computed(() => {
    return store.getters['myOrderDetails/orderBranch'];
});
const orderAddress = computed(() => {
    return store.getters['myOrderDetails/orderAddress'];
});

onMounted(() => {
    if (route.params.id) {
        loading.isActive = true;
        store.dispatch("myOrderDetails/orderDetails", {
            id: route.params.id,
            orderId: route.params.orderId
        }).then((res) => {
            loading.isActive = false;
        }).catch((error) => {
            loading.isActive = false;
        });
    }
});

const orderStatusClass = (status) => {
    return appService.orderStatusClass(status);
};

defineExpose({
    orderStatusClass,
    loading,
    order,
    orderItems,
    orderBranch,
    orderAddress,
});
</script>
