<template>
    <LoadingComponent :props="loading" />
    <section class="pt-8 pb-16">
        <div class="container max-w-[965px]">

            <router-link
                :to="{
                    name: 'table.menu.table',
                    // params: { slug: $route.params.slug },
                }"
                class="text-xs font-medium inline-flex mb-3 items-center gap-2 text-primary"
            >
                <i class="lab lab-undo lab-font-size-16"></i>
                <span>{{ $t("label.back_to_home") }}</span>
            </router-link>

            <div class="row">
                <template v-if="!tableSelected">
                    <div class="col-12 md:col-7">

                        <div class="mb-6 rounded-2xl shadow-xs bg-white" style="padding: 0px 10px;">
                                <h3
                                    class="font-medium p-4 "
                                >
                                    {{ $t("label.order_details") }}
                                </h3>
                                <div class="row">
                                    <div class="col-12">
                                        <Select
                                        class="db-field-control"
                                        id="option"
                                        v-model="checkoutProps.form.type"
                                        :options="types"
                                        optionLabel="name"
                                        placeholder="Selecciona opción del pedido"
                                        :showClear="true"
                                        />
                                    </div>


                                        <!-- <small class="db-field-alert">
                                            {{ errors.Test[0]}}
                                        </small>  -->

                                    <div class="col-12" v-if="checkoutProps.form.type != null">


                                        <transition name="fade">
                                            <div class="row" v-if="checkoutProps.form.type.id == 1">
                                                <!-- Comensales -->
                                                <div class="col-12 sm:col-4">
                                                    <Select
                                                    v-model="checkoutProps.form.diners"
                                                    :options="diners"
                                                    optionLabel="name"
                                                    placeholder="№ de comensales"
                                                    class="w-full md:w-14rem drop-form"
                                                    >
                                                        <template #value="slotProps">
                                                            <div v-if="slotProps.value" class="flex align-items-center">
                                                                <div class="drop-text">{{ slotProps.value.name }} Personas</div>

                                                            </div>
                                                            <div v-else class="flex align-items-center" style="font-size: 15px;">
                                                                Nro de comensales
                                                            </div>
                                                        </template>
                                                        <template #option="slotProps">
                                                            <div class="flex align-items-center">

                                                                <div class="drop-text">{{ slotProps.option.name }}</div>
                                                            </div>
                                                        </template>
                                                    </Select>
                                                    <!-- <small class="db-field-alert">
                                                        {{ errors.Test[0]}}
                                                    </small>  -->
                                                </div>
                                                <!-- Date -->
                                                <div class="col-12 sm:col-4">
                                                    <Select
                                                    v-model="checkoutProps.form.diners"
                                                    :options="diners"
                                                    optionLabel="name"
                                                    placeholder="№ de comensales"
                                                    class="w-full md:w-14rem drop-form"
                                                    >
                                                        <template #value="slotProps">
                                                            <div v-if="slotProps.value" class="flex align-items-center">
                                                                <div class="drop-text">{{ slotProps.value.name }} Fecha</div>

                                                            </div>
                                                            <div v-else class="flex align-items-center" style="font-size: 15px;">
                                                                Nro de comensales
                                                            </div>
                                                        </template>
                                                        <template #option="slotProps">
                                                            <div class="flex align-items-center">

                                                                <div class="drop-text">{{ slotProps.option.name }}</div>
                                                            </div>
                                                        </template>
                                                    </Select>
                                                    <!-- <small class="db-field-alert">
                                                        {{ errors.Test[0]}}
                                                    </small>  -->
                                                </div>
                                                <!-- Time -->
                                                <div class="col-12 sm:col-4">
                                                    <Select
                                                    v-model="checkoutProps.form.diners"
                                                    :options="diners"
                                                    optionLabel="name"
                                                    placeholder="№ de comensales"
                                                    class="w-full md:w-14rem drop-form"
                                                    >
                                                        <template #value="slotProps">
                                                            <div v-if="slotProps.value" class="flex align-items-center">
                                                                <div class="drop-text">{{ slotProps.value.name }} Hora</div>

                                                            </div>
                                                            <div v-else class="flex align-items-center" style="font-size: 15px;">
                                                                Hora de Reserva
                                                            </div>
                                                        </template>
                                                        <template #option="slotProps">
                                                            <div class="flex align-items-center">

                                                                <div class="drop-text">{{ slotProps.option.name }}</div>
                                                            </div>
                                                        </template>
                                                    </Select>
                                                    <!-- <small class="db-field-alert">
                                                        {{ errors.Test[0]}}
                                                    </small>  -->
                                                </div>
                                                <!-- Zona -->
                                                <div class="col-12">
                                                    <Select
                                                    v-model="checkoutProps.form.diners"
                                                    :options="diners"
                                                    optionLabel="name"
                                                    placeholder="№ de comensales"
                                                    class="w-full md:w-14rem drop-form"
                                                    >
                                                        <template #value="slotProps">
                                                            <div v-if="slotProps.value" class="flex align-items-center">
                                                                <div class="drop-text">Zona {{ slotProps.value.name }}</div>

                                                            </div>
                                                            <div v-else class="flex align-items-center" style="font-size: 15px;">
                                                                Zona
                                                            </div>
                                                        </template>
                                                        <template #option="slotProps">
                                                            <div class="flex align-items-center">
                                                                <div class="drop-text">{{ slotProps.option.name }}</div>
                                                            </div>
                                                        </template>
                                                    </Select>
                                                    <!-- <small class="db-field-alert">
                                                        {{ errors.Test[0]}}
                                                    </small>  -->
                                                </div>
                                            </div>
                                        </transition>


                                    </div>

                                </div>

                        </div>

                        <div class="mb-6 rounded-2xl shadow-xs bg-white" v-if="checkoutProps.form.type != null" style="padding: 0px 10px;">
                                <transition name="fade">
                                    <h3
                                        class="font-medium p-4 "
                                        v-if="checkoutProps.form.type.id == 1"
                                    >
                                        {{ $t("label.personal_data") }}
                                    </h3>
                                </transition>
                                <transition name="fade">
                                    <h3
                                        class="font-medium p-4 "
                                        v-if="checkoutProps.form.type.id == 2"
                                    >
                                        {{ $t("label.delivery_details") }}
                                    </h3>
                                </transition>
                                <div class="row">
                                    <div class="col-12 sm:col-6">
                                        <input type="text" name="name" class="db-field-control" :placeholder="$t('label.name')">
                                        <!-- <small class="db-field-alert">
                                            {{ errors.Test[0]}}
                                        </small>  -->
                                    </div>
                                    <div class="col-12 sm:col-6">
                                        <input type="text" name="phone" class="db-field-control" :placeholder="$t('label.phone')" >
                                        <!-- <small class="db-field-alert">
                                            {{ errors.Test[0]}}
                                        </small>  -->
                                    </div>
                                    <div class="col-12 sm:col-12">
                                        <input type="text" name="comments" class="db-field-control" :placeholder="$t('label.comments')">
                                        <!-- <small class="db-field-alert">
                                            {{ errors.Test[0]}}
                                        </small>  -->
                                    </div>
                                </div>
                        </div>
                        <div class="mb-6 rounded-2xl shadow-xs bg-white" style="padding: 0px 10px;">
                                <h3
                                    class=" font-medium p-4 "
                                >
                                    Datos restaurante
                                </h3>
                                <div  class="row">
                                    <div class="col-12 sm:col-4">
                                        <h3>Dirección comercial</h3>
                                    </div>
                                    <div class="col-12 sm:col-4">
                                        <h4>-Población</h4>
                                    </div>
                                    <div class="col-12 sm:col-4">
                                        <h4>-Telefono</h4>
                                    </div>
                                </div>
                        </div>

                        <div class="mb-6 rounded-2xl shadow-xs bg-white"  style="padding: 0px 10px;">
                            <h3
                                class="font-medium p-4 border-b border-gray-100"
                            >
                                {{ $t("label.payment_method") }}
                            </h3>
                            <!-- <ul class="p-4 flex flex-col gap-5">
                                <li class="flex items-Central gap-1.5">
                                    <div class="custom-radio">
                                        <input
                                            type="radio"
                                            id="cash"
                                            v-model="paymentMethod"
                                            value="cashCard"
                                            class="custom-radio-field"
                                        />
                                        <span
                                            class="custom-radio-span border-gray-400"
                                        ></span>
                                    </div>
                                    <label
                                        for="cash"
                                        class="db-field-label text-heading"
                                        >{{ $t("label.cash_card") }}</label
                                    >
                                </li>
                                <li class="flex items-Central gap-1.5">
                                    <div class="custom-radio">
                                        <input
                                            type="radio"
                                            id="digital"
                                            v-model="paymentMethod"
                                            value="digitalPayment"
                                            class="custom-radio-field"
                                        />
                                        <span
                                            class="custom-radio-span border-gray-400"
                                        ></span>
                                    </div>
                                    <label
                                        for="digital"
                                        class="db-field-label text-heading"
                                        >{{ $t("label.digital_payment") }}</label
                                    >
                                </li>
                            </ul> -->
                            <div class="row">
                                <div class="col-12">

                                    <Select
                                    class="db-field-control"
                                    id="payment"
                                    v-model="paymentMethod"
                                    :options="paymentMethods"
                                    optionLabel="name"
                                    placeholder="Seleccione el método de pago"
                                    :showClear="true"
                                    />
                                </div>
                            </div>
                        </div>

                        <button
                            type="button"
                            class="hidden md:block w-full rounded-3xl font-medium leading-6 py-3 text-white bg-primary"
                            @click="orderSubmit"
                        >
                            {{ $t("button.place_order") }}
                        </button>
                    </div>
                </template>

                <template v-else>
                    <div class="col-12 md:col-7">
                        <div class="mb-6 rounded-2xl shadow-xs bg-white" style="padding: 0px 10px;">
                            <h3
                                class="font-medium p-4 "
                            >
                                {{ $t("label.table") }}
                            </h3>
                        </div>
                        <div class="mb-6 rounded-2xl shadow-xs bg-white" style="padding: 0px 10px;">
                            <h3

                                class=" font-medium p-4 "
                            >
                                Datos restaurante
                            </h3>
                            <div  class="row">
                                <div class="col-12 sm:col-4">
                                    <h3>Dirección comercial</h3>
                                </div>
                                <div class="col-12 sm:col-4">
                                    <h4>-Población</h4>
                                </div>
                                <div class="col-12 sm:col-4">
                                    <h4>-Telefono</h4>
                                </div>
                            </div>
                        </div>


                        <button
                            type="button"
                            class="hidden md:block w-full rounded-3xl font-medium leading-6 py-3 text-white bg-primary"

                        >
                            {{ $t("button.add_to_order") }}
                        </button>
                        <br>
                        <button
                            type="button"
                            class="hidden md:block w-full rounded-3xl font-medium leading-6 py-3 text-white bg-secondary"

                        >
                            {{ $t("button.view_order") }}
                        </button>
                        <br>
                        <button
                            type="button"
                            class="hidden md:block w-full rounded-3xl font-medium leading-6 py-3 text-white bg-danger"

                        >
                            {{ $t("button.pay_now") }}
                        </button>
                    </div>

                </template>

                <div class="col-12 md:col-5" >
                    <div class="rounded-2xl shadow-xs bg-white">
                        <div class="p-4 border-b">
                            <h3 class="font-medium mb-3 text-center">
                                {{ $t("label.cart_summary") }}
                            </h3>
                            <div class="pl-3">
                                <div
                                    v-for="cart, cartIndex in carts"
                                    :key="cartIndex"
                                    class="mb-3 pb-3 border-b last:mb-0 last:pb-0 last:border-b-0 border-gray-2"
                                >
                                    <div
                                        class="flex items-center gap-3 relative"
                                    >
                                        <h3
                                            class="absolute top-5 -left-3 text-sm w-[26px] h-[26px] leading-[26px] text-center rounded-full text-white bg-heading"
                                        >
                                            {{ cart.quantity }}
                                        </h3>
                                        <img
                                            :src="cart.image"
                                            alt="thumbnail"
                                            class="w-16 h-16 rounded-lg flex-shrink-0"
                                        />

                                        <div class="w-full">
                                            <span
                                                class="text-sm font-medium transition text-heading"
                                            >
                                                {{ cart.name }}
                                            </span>
                                            <p
                                                v-if="
                                                    Object.keys(
                                                        cart.item_variations
                                                            .variations
                                                    ).length !== 0
                                                "
                                                class="text-xs mb-1.5"
                                            >
                                                <span
                                                    v-for="(
                                                        variation, variationName, variationIndex
                                                    ) in cart.item_variations
                                                        .names"
                                                        :key="variationIndex"
                                                >
                                                    {{ variationName }}:
                                                    {{ variation }}, &nbsp;
                                                </span>
                                            </p>
                                            <h4 class="text-xs font-semibold">
                                                {{
                                                    currencyFormat(
                                                        cart.total,
                                                        setting.site_digit_after_decimal_point,
                                                        setting.site_default_currency_symbol,
                                                        setting.site_currency_position
                                                    )
                                                }}
                                            </h4>
                                        </div>
                                    </div>
                                    <ul
                                        v-if="
                                            cart.item_extras.extras.length >
                                                0 || cart.instruction !== ''
                                        "
                                        class="flex flex-col gap-1.5 mt-2"
                                    >
                                        <li
                                            v-if="
                                                cart.item_extras.extras.length >
                                                0
                                            "
                                            class="flex gap-1"
                                        >
                                            <h3
                                                class="text-xs w-fit whitespace-nowrap"
                                            >
                                                {{ $t("label.extras") }}:
                                            </h3>
                                            <p class="text-xs">
                                                <span
                                                    v-for="extra, extraIndex in cart
                                                        .item_extras.names"
                                                        :key="extraIndex"
                                                >
                                                    {{ extra }}, &nbsp;
                                                </span>
                                            </p>
                                        </li>
                                        <li
                                            v-if="cart.instruction !== ''"
                                            class="flex gap-1"
                                        >
                                            <h3
                                                class="text-xs w-fit whitespace-nowrap"
                                            >
                                                {{ $t("label.instruction") }}:
                                            </h3>
                                            <p class="text-xs">
                                                {{ cart.instruction }}
                                            </p>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="p-4">
                            <div
                                class="rounded-xl mb-6 border border-[#EFF0F6]"
                            >
                                <ul
                                    class="flex flex-col gap-2 p-3 border-b border-dashed border-[#EFF0F6]"
                                >
                                    <li
                                        class="flex items-center justify-between text-heading"
                                    >
                                        <span
                                            class="text-sm leading-6 capitalize"
                                        >
                                            {{ $t("label.subtotal") }}
                                        </span>
                                        <span
                                            class="text-sm leading-6 capitalize"
                                        >
                                            {{
                                                currencyFormat(
                                                    subtotal,
                                                    setting.site_digit_after_decimal_point,
                                                    setting.site_default_currency_symbol,
                                                    setting.site_currency_position
                                                )
                                            }}
                                        </span>
                                    </li>
                                </ul>
                                <div
                                    class="flex items-center justify-between p-3"
                                >
                                    <h4
                                        class="text-sm leading-6 font-semibold capitalize"
                                    >
                                        {{ $t("label.total") }}
                                    </h4>
                                    <h5
                                        class="text-sm leading-6 font-semibold capitalize"
                                    >
                                        {{
                                            currencyFormat(
                                                subtotal,
                                                setting.site_digit_after_decimal_point,
                                                setting.site_default_currency_symbol,
                                                setting.site_currency_position
                                            )
                                        }}
                                    </h5>
                                </div>
                            </div>
                            <button
                                type="button"
                                class="block md:hidden w-full rounded-3xl capitalize font-medium leading-6 py-3 text-white bg-primary"
                                @click="orderSubmit"
                            >
                                {{ $t("button.place_order") }}
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>

<script setup>
import LoadingComponent from "../../table/components/LoadingComponent.vue";
import appService from "../../../services/appService";
import sourceEnum from "../../../enums/modules/sourceEnum";
import _ from "lodash";
import OrderTypeEnum from "../../../enums/modules/orderTypeEnum";
import IsAdvanceOrderEnum from "../../../enums/modules/isAdvanceOrderEnum";
// import router from "../../../router/routers";
import alertService from "../../../services/alertService";
// import VueDatePicker from '@vuepic/vue-datepicker';

import Select from 'primevue/select';
// import { Calendar } from 'v-calendar';
import 'v-calendar/style.css';
import { useFrontendSettingStore, useTableCartStore, useTableDiningOrderStore, useUserRestaurantStore } from "@/stores";
import { ref, computed, onMounted } from "vue";
import { useRouter } from 'vue-router';
import { useI18n } from 'vue-i18n';

const { t: $t } = useI18n();
const router = useRouter();
const frontendSetting = useFrontendSettingStore();
const tableCart = useTableCartStore();
const tableDiningOrder = useTableDiningOrderStore();
const userRestaurant = useUserRestaurantStore();

const dateCalendar = ref(new Date());
const showCalendar = ref(false);
const attributes = ref([
    {
        highlight: {
            color: 'red',
            fillMode: 'outline'
        },
        dates: [],
    },
]);
const disabledDates = ref([
    {
        repeat: {
            weekdays: [],
        },
    },
]);
const loading = ref({
    isActive: false,
});
const types = ref([
    {
        id: 1,
        name: "Reservar comida"
    },
    {
        id: 2,
        name: "Recoger en local"
    }
]);
const paymentMethods = ref([
    {
        id: 1,
        name: "Google pay"
    },
    {
        id: 2,
        name: "Tarjeta cash"
    }
]);
const placeOrderShow = ref(false);
const paymentMethod = ref(null);
const checkoutProps = ref({
    form: {
        dining_table_id: null,
        customer_id: 2,
        branch_id: null,
        subtotal: 0,
        discount: 0,
        delivery_charge: 0,
        delivery_time: null,
        total: 0,
        order_type: OrderTypeEnum.DINING_TABLE,
        is_advance_order: IsAdvanceOrderEnum.NO,
        source: sourceEnum.WEB,
        address_id: null,
        items: [],
        type: null,
        date: null,
        time: null,
        diners: 2
    },
});
const errors = ref({
    test: [
        "Error de prueba"
    ]
});

onMounted(() => {
    if (tableCart.lists.length === 0) {
        router.push({
            name: "table.menu.table",
            // params: { slug: this.$route.params.slug },
        });
    }
});

const setting = computed(() => frontendSetting.lists);
const carts = computed(() => tableCart.lists);
const subtotal = computed(() => tableCart.subtotal);
const table = computed(() => tableCart.table);
const diners = computed(() => {
    const dinersArray = [];

    for (let index = 1; index <= 99; index++) {
        dinersArray.push({ name: index });
    }

    return dinersArray;
});
const tableSelected = computed(() => {
    if (userRestaurant.restaurantId && userRestaurant.restaurantTableId) {
        return true;
    } else {
        return false;
    }
});

const calendarModal = () => {
    if (checkoutProps.value.form.type == null || checkoutProps.value.form.type.id != 1) {
        return;
    }
    appService.modalShow("#calendarModal");
};

const updateDate = (event) => {
    if (!event) return checkoutProps.value.form.date = null;
    checkoutProps.value.form.date = event.date;
};

const currencyFormat = (amount, decimal, currency, position) => {
    return appService.currencyFormat(
        amount,
        decimal,
        currency,
        position
    );
};

const orderSubmit = () => {
    loading.value.isActive = true;
    checkoutProps.value.form.dining_table_id = table.value.id;
    checkoutProps.value.form.branch_id = table.value.branch_id;
    checkoutProps.value.form.subtotal = subtotal.value;
    checkoutProps.value.form.total = parseFloat(subtotal.value).toFixed(
        setting.value.site_digit_after_decimal_point
    );
    checkoutProps.value.form.items = [];
    _.forEach(carts.value, (item, index) => {
        let item_variations = [];
        if (Object.keys(item.item_variations.variations).length > 0) {
            _.forEach(
                item.item_variations.variations,
                (value, index) => {
                    item_variations.push({
                        id: value,
                        item_id: item.item_id,
                        item_attribute_id: index,
                    });
                }
            );
        }

        if (Object.keys(item.item_variations.names).length > 0) {
            let i = 0;
            _.forEach(item.item_variations.names, (value, index) => {
                item_variations[i].variation_name = index;
                item_variations[i].name = value;
                i++;
            });
        }

        let item_extras = [];
        if (item.item_extras.extras.length) {
            _.forEach(item.item_extras.extras, (value) => {
                item_extras.push({
                    id: value,
                    item_id: item.item_id,
                });
            });
        }

        if (item.item_extras.names.length) {
            let i = 0;
            _.forEach(item.item_extras.names, (value) => {
                item_extras[i].name = value;
                i++;
            });
        }

        checkoutProps.value.form.items.push({
            item_id: item.item_id,
            item_price: item.convert_price,
            branch_id: checkoutProps.value.form.branch_id,
            instruction: item.instruction,
            quantity: item.quantity,
            discount: item.discount,
            total_price: item.total,
            item_variation_total: item.item_variation_total,
            item_extra_total: item.item_extra_total,
            item_variations: item_variations,
            item_extras: item_extras,
        });
    });
    checkoutProps.value.form.items = JSON.stringify(
        checkoutProps.value.form.items
    );

    tableDiningOrder.save(checkoutProps.value.form)
        .then((orderResponse) => {
            checkoutProps.value.form.subtotal = 0;
            checkoutProps.value.form.discount = 0;
            checkoutProps.value.form.delivery_charge = 0;
            checkoutProps.value.form.delivery_time = null;
            checkoutProps.value.form.total = 0;
            checkoutProps.value.form.items = [];

            tableCart.resetCart()
                .then((res) => {
                    loading.value.isActive = false;
                    tableCart.setPaymentMethod(paymentMethod.value)
                        .then()
                        .catch();
                    router.push({
                        name: "table.menu.table",
                        // params: { slug: this.table.slug },
                        // query: { id: orderResponse.data.data.id },
                    });
                })
                .catch();
        })
        .catch((err) => {
            loading.value.isActive = false;
            if (typeof err.response.data.errors === "object") {
                _.forEach(err.response.data.errors, (error) => {
                    alertService.error(error[0]);
                });
            }
        });
};
</script>

<style scoped>

.date-box{
    height: 100%;
    width: 100%;
    border-radius: 5px;
    border: 1px solid #e5e7eb;
}
i {
    position: relative;
    right: -10px;
    top: 5px;
    color: #959595;
}

input {
    color: grey;
    font-family: 'Public Sans', sans-serif;
    font-size: 15px;
}

.dp__theme_light {
    --dp-text-color: #8d8fa8;
}

.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.3s ease;
}

.fade-enter-from,
.fade-leave-to {
  opacity: 0;
}

.drop-form {
    max-height: 2.5rem;
    border: 1px solid #e5e7eb;
    background-color: rgb(255 255 255 / var(--tw-bg-opacity));
    color: #6e7191;
}
.drop-text{
    font-family: 'Public Sans', sans-serif;
    font-size: 15px;
    color: #65758c;
}

.bg-secondary {
    background-color: #6e7191;
}

.bg-danger {
    background-color: #ef4f7d;
}
</style>
