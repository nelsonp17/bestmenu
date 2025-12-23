<template>
    <div class="col-12">
        <div class="db-card p-4">
            <div class="flex flex-wrap gap-y-5 items-end justify-between">
                <div>
                    <div class="flex flex-wrap items-start gap-y-2 gap-x-6 mb-5">
                        <p class="text-2xl font-medium">
                            {{ $t("label.order_id") }}:
                            <span class="text-heading"> #{{ order?.serial }} </span>
                        </p>
                        <div class="flex items-center gap-2 mt-1.5">
                            <span :class="'text-xs capitalize px-2 rounded-3xl ' + orderStatusClass(order?.status)
                                ">
                                {{ enums.orderStatusEnumArray[order?.status] }}
                            </span>
                        </div>
                    </div>
                    <ul class="flex flex-col gap-2">
                        <li class="flex items-center gap-2">
                            <i class="lab lab-calendar-line lab-font-size-16"></i>
                            <span class="text-xs">{{ order?.order_datetime }}</span>
                        </li>
                        <li class="text-xs">
                            {{ $t("label.order_type") }}:
                            <span class="text-heading">
                                {{ order?.type_order }}
                            </span>
                        </li>
                        <li class="text-xs" v-if="order?.dining_table">
                            {{ $t("label.table_name") }}:
                            <span class="text-heading">
                                {{ order?.dining_table.table_number }}
                            </span>
                        </li>
                    </ul>
                </div>

                    <TableOrderReasonComponent />
                    <button type="button" @click="changeStatus(enums.orderStatusEnum.ACCEPT)"
                        class="flex items-center justify-center text-white gap-2 px-4 h-[38px] rounded shadow-db-card bg-[#2AC769]">
                        <i class="lab lab-save"></i>
                        <span class="text-sm capitalize text-white">{{ $t("button.accept") }}</span>
                    </button>


                    <div class="relative">
                        <select v-model="order_status" @change="orderStatus($event)"
                            class="text-sm capitalize appearance-none pl-4 pr-10 h-[38px] rounded border border-primary bg-white text-primary">
                            <option value="pending">Pendiente</option>
                            <option value="pay">Pagado</option>
                        </select>
                        <i
                            class="lab lab-arrow-down-2 lab-font-size-16 absolute top-1/2 right-3.5 -translate-y-1/2 text-primary"></i>
                    </div>

                    <!-- <TableOrderReceiptComponent :order="order" :orderItems="orderItems" :orderUser="orderUser" /> -->
            </div>
        </div>
    </div>

    <div class="col-12 sm:col-6">
        <div class="row">
            <div class="col-12">
                <div class="db-card">
                    <div class="db-card-header">
                        <h3 class="db-card-title">{{ $t("label.order_details") }}</h3>
                    </div>
                    <div class="db-card-body">
                        <div class="pl-3">
                            <div class="mb-3 pb-3 border-b last:mb-0 last:pb-0 last:border-b-0 border-gray-2"
                                v-if="orderItems?.length > 0" v-for="item in orderItems" :key="item">
                                <div class="flex items-center gap-3 relative">
                                    <h3
                                        class="absolute top-5 -left-3 text-sm w-[26px] h-[26px] leading-[26px] text-center rounded-full text-white bg-heading">
                                        {{ item.quantity }}
                                    </h3>
                                    <img class="w-16 h-16 rounded-lg flex-shrink-0" :src="item.item_image"
                                        alt="thumbnail" />

                                    <div class="w-full">
                                        <a href="#"
                                            class="text-sm font-medium capitalize transition text-heading hover:underline">
                                            {{ item.item_name }}
                                        </a>
                                        <p v-if="item.item_variations.length !== 0" class="capitalize text-xs mb-1.5">
                                            <span v-for="(variation, index) in item.item_variations">
                                                {{ variation.variation_name }}: {{ variation.name
                                                }}<span v-if="index + 1 < item.item_variations.length">,&nbsp;</span>
                                            </span>
                                        </p>
                                        <h3 class="text-xs font-semibold">{{ item.total_currency_price }}</h3>
                                    </div>
                                </div>

                                <ul v-if="item.item_extras.length > 0 || item.instruction !== ''"
                                    class="flex flex-col gap-1.5 mt-2">
                                    <li class="flex gap-1" v-if="item.item_extras.length > 0">
                                        <h3 class="capitalize text-xs w-fit whitespace-nowrap">
                                            {{ $t("label.extras") }}:
                                        </h3>
                                        <p class="text-xs">
                                            <span v-for="(extra, index) in item.item_extras">
                                                {{ extra.name
                                                }}<span v-if="index + 1 < item.item_extras.length">,&nbsp;</span>
                                            </span>
                                        </p>
                                    </li>
                                    <li class="flex gap-1" v-if="item.instruction !== ''">
                                        <h3 class="capitalize text-xs w-fit whitespace-nowrap">
                                            {{ $t("label.instruction") }}:
                                        </h3>
                                        <p class="text-xs">{{ item.instruction }}</p>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12" v-if="order?.status === enums.orderStatusEnum.REJECTED">
                <div class="db-card">
                    <div class="db-card-header">
                        <h3 class="db-card-title">{{ $t("label.reason") }}</h3>
                    </div>
                    <div class="db-card-body">
                        <p>{{ order?.reason }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 sm:col-6">
        <div class="row">
            <div class="col-12">
                <div class="db-card p-1">
                    <ul class="flex flex-col gap-2 p-3 border-b border-dashed border-[#EFF0F6]">
                        <li class="flex items-center justify-between text-heading">
                            <span class="text-sm leading-6 capitalize">{{ $t("label.subtotal") }}</span>
                            <span class="text-sm leading-6 capitalize">{{
                                order?.subtotal
                            }}€</span>
                        </li>
                    </ul>
                    <div class="flex items-center justify-between p-3">
                        <h4 class="text-sm leading-6 font-bold capitalize">
                            {{ $t("label.total") }}
                        </h4>
                        <h5 class="text-sm leading-6 font-bold capitalize">
                            {{ order?.total }}€
                        </h5>
                    </div>
                </div>
            </div>
            <div class="col-12">
                <div class="db-card">
                    <div class="db-card-body">
                        <div class="flex items-center gap-3 mb-4">
                            <i class="lab lab-user-line lab-font-size-20"></i>
                            <h4 class="font-semibold text-sm capitalize text-[#374151]">
                                {{ textShortener(order?.customer?.name, 20) }}
                            </h4>
                        </div>
                        <div class="flex items-center gap-3 mb-4">
                            <h4 class="font-semibold text-sm capitalize text-[#374151]">
                                {{ $t("label.waiter")}}:
                            </h4>
                            <h3 class="text-sm capitalize text-[#374151]">{{ order?.waiter?.id || 'No asignado' }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import appService from "../../../services/appService";
import orderStatusEnum from "../../../enums/modules/orderStatusEnum";
import orderTypeEnum from "../../../enums/modules/orderTypeEnum";
import alertService from "../../../services/alertService";
import TableOrderReasonComponent from "./TableOrderReasonComponent.vue";
import TableOrderReceiptComponent from "./TableOrderReceiptComponent.vue";
import { ref, reactive, computed, onMounted, watch } from "vue";
import { useRoute } from "vue-router";
import { useTableOrderStore, useGlobalStateStore } from "../../../stores";
import { useI18n } from 'vue-i18n';

const { t: $t } = useI18n();

const route = useRoute();
const tableOrderStore = useTableOrderStore();

const globalState = useGlobalStateStore();

const order_status = ref(null);
const enums = reactive({
    orderStatusEnum: orderStatusEnum,
    orderStatusEnumArray: {
        [orderStatusEnum.PENDING]: $t("label.pending"),
        [orderStatusEnum.ACCEPT]: $t("label.accept"),
        [orderStatusEnum.PROCESSING]: $t("label.processing"),
        [orderStatusEnum.DELIVERED]: $t("label.delivered"),
        [orderStatusEnum.REJECTED]: $t("label.rejected"),
    },
    orderStatusObject: [
        {
            name: $t("label.accept"),
            value: orderStatusEnum.ACCEPT,
        },
        {
            name: $t("label.processing"),
            value: orderStatusEnum.PROCESSING,
        },
        {
            name: $t("label.delivered"),
            value: orderStatusEnum.DELIVERED,
        },
        {
            name: $t("label.canceled"),
            value: orderStatusEnum.CANCELED,
        },
    ],
    orderTypeEnum: orderTypeEnum,
    orderTypeEnumArray: {
        [orderTypeEnum.DINING_TABLE]: $t("label.dine_in"),
    },
});

const order = computed(() => tableOrderStore.show);
const orderItems = computed(() => tableOrderStore.orderItems || []);
const orderUser = computed(() => tableOrderStore.orderUser || {});

const orderStatusClass = (status) => {
    return appService.orderStatusClass(status);
};
const textShortener = (text, number = 30) => {
    return appService.textShortener(text, number);
};
const changeStatus = async (status) => {
    try {
        await appService.acceptOrder();
        const res = await tableOrderStore.changeStatus({
            id: route.params.id,
            status: status,
        });
        order_status.value = res.data.data.status;
        alertService.successFlip(1, $t("label.status"));
    } catch (err) {
        alertService.error(err.response?.data?.message || err.message);
    }
};

const orderStatus = async (e) => {
    try {
        await tableOrderStore.changeStatus({
            id: route.params.id,
            status: e.target.value,
        });
        alertService.successFlip(1, $t("label.status"));
    } catch (err) {
        alertService.error(err.response?.data?.message || err.message);
    }
};

onMounted(async () => {
    globalState.isLoading = true;
    try {
        const res = await tableOrderStore.fetchshow(route.params.id);
        order_status.value = res.data.data.status;
    } catch (error) {
        //
    } finally {
        globalState.isLoading = false;
    }
});
</script>
