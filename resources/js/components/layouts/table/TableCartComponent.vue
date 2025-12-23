<template>
    <!-- * Probar con min-h-screen -->
    <aside
        id="cart"
        class="w-screen min-h-screen fixed top-[80px] md:top-[64px] lg:top-[74px] left-0 z-80 opacity-0 invisible bg-black/60 transition"
    >
        <div
            class="max-w-sm w-full min-h-screen absolute top-0 right-0 translate-x-full bg-white transition"
        >
            <div
                :class="
                    carts.length === 0
                        ? 'flex items-center justify-center flex-col text-center overflow-y-auto'
                        : 'thin-scrolling'
                "
                class="h-[calc(100vh-250px)] lg:h-[calc(100vh-220px)] p-4 relative"
            >
                <h3
                    :class="carts.length === 0 ? 'mb-16' : 'mb-5'"
                    class="text-xl font-semibold capitalize text-center"
                >
                    {{ $t("label.my_cart") }}
                </h3>
                <button
                    class="fa-solid fa-xmark absolute top-2 right-3 text-white bg-[#FB4E4E] xmark-btn"
                ></button>

                <div
                    v-if="carts.length === 0"
                    class="flex items-center justify-center flex-col text-center overflow-y-auto"
                >
                    <img
                        class="w-40 mb-12"
                        :src="setting.image_cart"
                        alt="gif"
                    />
                    <p class="text-sm max-w-xs">
                        {{ $t("message.empty_cart") }}
                    </p>
                </div>

                <div v-if="carts.length > 0" class="mb-5">
                    <div
                        v-for="(cart, cartIndex) in carts"
                        :key="cartIndex"
                        class="mb-3 pb-3 border-b last:mb-0 last:pb-0 last:border-b-0 border-gray-2"
                    >
                        <div class="flex items-center gap-3 mb-2">
                            <img
                                class="w-16 h-16 rounded-lg flex-shrink-0"
                                :src="cart.image"
                                alt="thumbnail"
                            />
                            <div class="w-full">
                                <a
                                    href="#"
                                    class="text-sm font-medium capitalize transition text-heading hover:underline"
                                >
                                    {{ cart.name }}
                                </a>
                                <p
                                    v-if="
                                        Object.keys(
                                            cart.item_variations.variations
                                        ).length !== 0
                                    "
                                    class="capitalize text-xs mb-1.5"
                                >
                                    <span
                                        v-for="(
                                            variation,
                                            variationName,
                                            variationIndex
                                        ) in cart.item_variations.names"
                                        :key="variationIndex"
                                    >
                                        {{ variationName }}: {{ variation }},
                                        &nbsp;</span
                                    >
                                </p>
                                <div
                                    class="flex items-center justify-between gap-2"
                                >
                                    <h3 class="text-xs font-semibold">
                                        {{
                                            currencyFormat(
                                                cart.total,
                                                setting.site_digit_after_decimal_point,
                                                setting.site_default_currency_symbol,
                                                setting.site_currency_position
                                            )
                                        }}
                                    </h3>
                                    <div class="flex items-center indec-group">
                                        <VariationModal></VariationModal>
                                        <div class="w-2"></div>
                                        <button
                                            @click.prevent="quantityDecrement(cartIndex)"
                                            :class="
                                                cart.quantity === 1
                                                    ? 'fa-trash-can'
                                                    : 'fa-minus'
                                            "
                                            class="fa-solid text-[10px] w-[18px] h-[18px] leading-4 text-center rounded-full border transition text-primary border-primary hover:bg-primary hover:text-white indec-minus"
                                        ></button>
                                        <input
                                            v-on:keypress="onlyNumber($event)"
                                            v-on:keyup="quantityUp(index, $event)"
                                            type="number"
                                            :value="cart.quantity"
                                            class="text-center w-7 text-xs font-semibold text-heading indec-value"
                                        />
                                        <button
                                            @click.prevent="quantityIncrement(cartIndex)"
                                            class="fa-solid fa-plus text-[10px] w-[18px] h-[18px] leading4 text-center rounded-full border transition text-primary border-primary hover:bg-primary hover:text-white indec-plus"
                                        ></button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <ul
                            v-if="
                                cart.item_extras.extras.length > 0 ||
                                cart.instruction !== ''
                            "
                            class="flex flex-col gap-1.5"
                        >
                            <li
                                v-if="cart.item_extras.extras.length > 0"
                                class="flex gap-1"
                            >
                                <h3
                                    class="capitalize text-xs w-fit whitespace-nowrap"
                                >
                                    {{ $t("label.extras") }}:
                                </h3>
                                <p class="text-xs">
                                    <span
                                        v-for="(extra, extraIndex) in cart.item_extras.names"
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
                                    class="capitalize text-xs w-fit whitespace-nowrap"
                                >
                                    {{ $t("label.instruction") }}:
                                </h3>
                                <p class="text-xs">{{ cart.instruction }}</p>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <div v-if="carts.length > 0" class="p-4">
                <div
                    class="flex items-center justify-between gap-2 rounded-xl p-3 mb-3 border border-gray-1"
                >
                    <h3 class="capitalize text-sm font-medium">
                        {{ $t("label.subtotal") }}
                    </h3>
                    <h4 class="text-sm font-medium text-[#1AB759]">
                        {{
                            currencyFormat(
                                subtotal,
                                setting.site_digit_after_decimal_point,
                                setting.site_default_currency_symbol,
                                setting.site_currency_position
                            )
                        }}
                    </h4>
                </div>
                <router-link
                    @click.prevent="closeSidebar"
                    :to="{
                        name: 'table.checkout',
                        params: { slug: this.$route.params.slug },
                    }"
                    class="rounded-3xl text-center capitalize text-[15px] py-3 px-3 w-full text-white bg-primary"
                >
                    {{ $t("button.proceed_checkout") }}
                </router-link>
            </div>
        </div>
    </aside>
</template>

<script setup>
import appService from "../../../services/appService";
import VariationModal from "../../user/components/organisms/modal/VariationModal.vue";
import { useFrontendSettingStore, useTableCartStore } from "@/stores";
import { computed, onMounted } from "vue";
import { useRoute, useRouter } from 'vue-router';
import { useI18n } from 'vue-i18n';

const { t: $t } = useI18n();
const route = useRoute();
const router = useRouter();
const frontendSetting = useFrontendSettingStore();
const tableCart = useTableCartStore();

const setting = computed(() => frontendSetting.lists);
const carts = computed(() => tableCart.lists);
const subtotal = computed(() => tableCart.subtotal);

const onlyNumber = (e) => {
    return appService.onlyNumber(e);
};

const currencyFormat = (amount, decimal, currency, position) => {
    return appService.currencyFormat(
        amount,
        decimal,
        currency,
        position
    );
};

const closeSidebar = () => {
    const cart = document.getElementById("cart");
    const body = document.querySelector("body");
    cart?.classList?.remove("active");
    body.style.overflowY = "auto";
};

const quantityUp = (id, e) => {
    if (e.target.value > 0) {
        tableCart.setQuantity({
            id: id,
            status: e.target.value,
        });
    }
};

const editItemModal = (cart) => {
    // const modalTarget = this.$refs.itemVariationModal;
    // console.log(VariationModal.methods.variationModalShow);
    // modalTarget?.classList?.add("active");
    // document.body.style.overflowY = "hidden";
};

const quantityIncrement = (id) => {
    tableCart.setQuantity({ id: id, status: "increment" });
};

const quantityDecrement = (id) => {
    tableCart.setQuantity({ id: id, status: "decrement" });
};

onMounted(() => {
    // You can perform any necessary initialization here
});
</script>
