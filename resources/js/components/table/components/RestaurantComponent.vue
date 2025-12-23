<template>
    <!--========ITEM PART START=========-->
    <div
        v-if="design === itemDesignEnum.LIST"
        class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 md:gap-6 mb-4"
    >
        <div
            v-for="item in items"
            :key="item"
            v-show="type === null || type === item.item_type"
            class="product-card-list"
        >
            <img
                class="product-card-list-image"
                :src="item.thumb"
                alt="thumbnail"
            />
            <div class="product-card-list-content-group">
                <div
                    class="product-card-list-header-group relative w-full mb-1"
                >
                    <div class="flex w-[80%] gap-2">
                        <h3
                            class="product-card-list-title font-medium font-rubik"
                        >
                            Nombre comercial del restaurante
                        </h3>

                        <!-- <button
                            class="product-card-list-info-btn info-btn mt-0"
                            data-modal="#item-info-modal"
                            @click.prevent="
                                infoModalShow(item.name, item.caution)
                            "
                        >
                            <i
                                class="lab lab-information font-fill-paragraph transition lab-font-size-16"
                            ></i>
                        </button> -->
                    </div>

                    <button class="absolute right-0" @click.prevent="">
                        <v-icon
                            class="text-[#FB4E4E]"
                            :name="isFavorite ? 'oi-heart-fill' : 'oi-heart'"
                        />
                    </button>
                </div>

                <!-- * Google rating -->
                <!-- <div class="product-card-list-price-group mb-2">
                    <h3 class="product-card-list-price-current text-xs">
                        Google ⭐⭐⭐ (123)
                    </h3>
                </div> -->

                <div class="mb-3 text-sm">
                    <p class="flex items-center text-xs">
                        <v-icon
                            name="io-location-sharp"
                            class="w-[16px] h-[16px] text-[#EF4444]"
                        />
                        <span class="ml-1">Dirección del restaurante</span>
                    </p>
                    <!-- <p class="flex justify-between">
                        <span>Población</span>
                        <span class="pr-12">Teléfono</span>
                    </p> -->
                </div>

                <!-- * Botones -->
                <div class="product-card-list-footer-group justify-stretch">
                    <button class="product-card-list-cart-btn add-btn px-3">
                        <span class="text-xs text-primary transition">
                            llamar
                        </span>
                    </button>

                    <button
                        class="product-card-list-cart-btn add-btn px-3"
                        @click.prevent="variationModalShow(item)"
                        data-modal="#item-variation-modal"
                    >
                        <span class="text-xs text-primary transition">{{
                            $t("button.reserve")
                        }}</span>
                    </button>

                    <button
                        @click="
                            enterRestaurant('Nombre comercial del restaurante')
                        "
                        class="product-card-list-cart-btn add-btn px-3"
                    >
                        <span class="text-xs text-primary transition">{{
                            $t("button.cart")
                        }}</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
    <div
        v-else-if="design === itemDesignEnum.GRID"
        class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3 lg:gap-6"
    >
        <div
            v-for="item in items"
            :key="item"
            v-show="type === null || type === item.item_type"
            class="product-card-grid"
        >
            <img
                class="product-card-grid-image"
                :src="item.cover"
                alt="product"
            />
            <div class="product-card-grid-content-group">
                <div class="product-card-grid-header-group">
                    <h3 class="product-card-grid-title">
                        {{ textShortener(item.name, 26) }}
                    </h3>
                    <button
                        type="button"
                        class="product-card-grid-info-btn info-btn"
                        data-modal="#item-info-modal"
                        @click.prevent="infoModalShow(item.name, item.caution)"
                    >
                        <i
                            class="lab lab-information font-fill-paragraph transition lab-font-size-16"
                        ></i>
                    </button>
                </div>
                <p class="product-card-grid-describe char-limit">
                    {{ textShortener(item.description, 75) }}
                </p>
                <div class="product-card-grid-footer-group">
                    <div class="product-card-grid-price-group">
                        <!-- Cambiar convert_price a currency_price -->
                        <del
                            v-if="item.offer.length > 0"
                            class="product-card-grid-price-previous"
                        >
                            {{ item.convert_price }} €
                        </del>
                        <h4 class="product-card-grid-price-current">
                            {{
                                item.offer.length > 0
                                    ? item.offer[0].convert_price
                                    : item.convert_price
                            }}
                            €
                        </h4>
                    </div>
                    <button
                        @click.prevent="variationModalShow(item)"
                        data-modal="#item-variation-modal"
                        class="product-card-grid-cart-btn add-btn"
                    >
                        <i
                            class="lab lab-bag-2 font-fill-primary transition lab-font-size-14"
                        ></i>
                        <span class="text-xs text-primary transition">{{
                            $t("button.add")
                        }}</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
    <!--========ITEM PART END===========-->

    <!--========INFO PART START=========-->
    <div
        id="item-info-modal"
        ref="itemInfoModal"
        class="modal ff-modal info-modal"
        style="z-index: 70"
    >
        <div class="modal-dialog" v-if="itemInfo">
            <div class="modal-header">
                <h3 class="modal-title text-base font-medium">
                    {{ itemInfo.name }}
                </h3>
                <button
                    class="modal-close fa-regular fa-circle-xmark"
                    @click.prevent="infoModalHide"
                ></button>
            </div>

            <!-- * Nueva parte del modal -->
            <div class="modal-body">
                {{ itemInfo.caution }}
            </div>
            <div class="modal-header">
                <h3 class="modal-title text-base font-medium">
                    Nombre comercial del restaurante
                </h3>
            </div>
            <div class="modal-body">
                <p>
                    <i class="lab lab-location-line mr-2" />
                    <span>Dirección comercial + icono de google maps</span>
                </p>

                <p>
                    <i class="lab lab-call-calling-linear mr-2" />
                    <span>Teléfono comercial</span>
                </p>

                <p>
                    <i class="lab lab-calendar-line mr-2" />
                    <span>Reservar</span>
                </p>
            </div>

            <!-- Divider -->
            <!-- <div class="w-full h-0.5 rounded bg-gray-200 mb-10" /> -->
        </div>
    </div>
    <!--========INFO PART END===========-->

    <!--========VARIATION PART START=========-->
    <!-- * Modal de Reserva -->
    <div
        id="item-variation-modal"
        ref="itemVariationModal"
        class="modal ff-modal"
        style="z-index: 60"
    >
        <div class="modal-dialog max-w-[647px]" v-if="item">
            <div class="modal-header items-start border-none pb-0">
                <div class="flex gap-4">
                    <div class="flex-auto">
                        <div class="flex items-start gap-2 mb-1">
                            <!-- {{ item.name }} {{ city }} -->
                            <h3 class="text-sm font-semibold capitalize">
                                Nombre comercial del restaurante
                                <span class="text-paragraph">{{
                                    $store.state.userSelectCity.city
                                }}</span>
                            </h3>
                            <button
                                type="button"
                                class="info-btn mt-0.5"
                                data-modal="#item-info-modal"
                                @click.prevent="
                                    infoModalShow(item.name, item.caution)
                                "
                            ></button>
                        </div>
                    </div>
                </div>
                <button
                    class="modal-close lab-close-circle-line font-fill-danger lab-font-size-24"
                    @click.prevent="variationModalHide"
                ></button>
            </div>
            <div class="modal-body">
                <form>
                    <div class="mb-10">
                        <h3 class="text-sm font-semibold capitalize mb-4">
                            Datos Reserva
                        </h3>
                        <div class="flex gap-3 mb-6 md:gap-6">
                            <Select
                                class="db-field-control"
                                v-model="selectedPersonas"
                                :options="personas"
                                placeholder="Personas"
                                :showClear="true"
                            />
                            <Select
                                class="db-field-control"
                                v-model="selectedFecha"
                                :options="fecha"
                                placeholder="Fecha"
                                :showClear="true"
                            />
                            <Select
                                class="db-field-control"
                                v-model="selectedHora"
                                :options="hora"
                                placeholder="Hora"
                                :showClear="true"
                            />
                        </div>
                        <Select
                            class="db-field-control"
                            v-model="selectedZona"
                            :options="zona"
                            placeholder="Zona"
                            :showClear="true"
                        />
                    </div>

                    <div class="mb-10">
                        <h3 class="text-sm font-semibold capitalize mb-4">
                            Datos Personales
                        </h3>
                        <div class="flex gap-3 mb-6 md:gap-6">
                            <input
                                type="text"
                                placeholder="Nombre"
                                class="db-field-control"
                            />
                            <input
                                type="text"
                                placeholder="Teléfono"
                                class="db-field-control"
                            />
                        </div>

                        <input
                            type="text"
                            placeholder="Escribe una petición especial (opcional)"
                            class="db-field-control"
                        />
                    </div>

                    <button
                        @click.prevent="reserve"
                        type="button"
                        class="flex items-center justify-center gap-3 rounded-3xl text-base py-3 px-3 font-medium w-full text-white bg-primary"
                    >
                        <span>
                            {{ $t("button.reserve") }}
                        </span>
                    </button>
                </form>
            </div>
        </div>
    </div>
    <!--========VARIATION PART END===========-->
</template>

<script setup>
import itemDesignEnum from "../../../enums/modules/itemDesignEnum";
import appService from "../../../services/appService";
import "vue3-carousel/dist/carousel.css";
import { Carousel, Slide, Pagination, Navigation } from "vue3-carousel";
import _ from "lodash";
import alertService from "../../../services/alertService";
import Select from 'primevue/select';
import { ref, reactive, computed, watch, onMounted } from 'vue';
import { useUserOptionStore } from '../../../stores/user/userOption';
import { useUserRestaurantNameStore } from '../../../stores/user/userRestaurantName';
import { useUserSelectCityStore } from '../../../stores/user/userSelectCity';
import { useFrontendSettingStore } from '../../../stores/frontend/frontendSetting';
import { useRouter } from 'vue-router';
import { useI18n } from 'vue-i18n';

const { t: $t } = useI18n();
const router = useRouter();

const userOptionStore = useUserOptionStore();
const userRestaurantNameStore = useUserRestaurantNameStore();
const userSelectCityStore = useUserSelectCityStore();
const frontendSettingStore = useFrontendSettingStore();

const props = defineProps({
    items: Object,
    design: Number,
    type: Number,
    isFavorite: Boolean,
    city: String,
});

const searchItemCity = ref("");

const personas = ref(["persona 1", "persona 2"]);

const fecha = ref(["fecha 1", "fecha 2"]);

const hora = ref(["hora 1", "hora 2"]);

const zona = ref(["zona 1", "zona 2"]);

const item = ref(null);
const itemInfo = ref(null);
const addons = ref({});
const addonQuantity = reactive({});
const itemArrays = ref([]);
const settings = reactive({
    itemsToShow: 4.3,
    wrapAround: false,
    snapAlign: "start",
});
const addonSettings = reactive({
    itemsToShow: 3,
    wrapAround: false,
    snapAlign: "start",
});
const selectedPersonas = ref(null);
const selectedFecha = ref(null);
const selectedHora = ref(null);
const selectedZona = ref(null);

const itemInfoModal = ref(null);
const itemVariationModal = ref(null);

onMounted(() => {
    // searchItemCity.value = props.city;
});

watch(() => props.city, (newCity) => {
    searchItemCity.value = newCity;
});

const selection = computed(() => userOptionStore.selection);
const cart = computed(() => userRestaurantNameStore.lists);
const city = computed(() => userSelectCityStore.city);
const modalCity = computed(() => userSelectCityStore.modalCity);
const setting = computed(() => {
    console.log(frontendSettingStore.lists);
    return frontendSettingStore.lists;
});

const reserve = () => {
    alertService.success("Reserva confirmada");
    appService.modalHide("#item-variation-modal");
};

const openReserveModal = () => {
    alertService.info("Reserve modal is not implemented yet.");
};

const enterRestaurant = (restaurant) => {
    router.push("/carts");
    userRestaurantNameStore.save(restaurant);
};

const onlyNumber = (e) => {
    return appService.onlyNumber(e);
};

const textShortener = (text, number) => {
    return appService.textShortener(text, number);
};

const currencyFormat = (amount, decimal, currency, position) => {
    console.log(currency);
    return appService.currencyFormat(
        amount,
        decimal,
        currency,
        position
    );
};

const infoModalShow = (name, caution) => {
    itemInfo.value = {
        name: name,
        caution: caution,
    };
    const modalTarget = itemInfoModal.value;
    modalTarget?.classList?.add("active");
    document.body.style.overflowY = "hidden";
};

const infoModalHide = () => {
    itemInfo.value = null;
    const modalDiv = itemInfoModal.value;
    modalDiv?.classList?.remove("active");
    document.body.style.overflowY = "auto";
};

const variationModalShow = (itemData) => {
    item.value = itemData;

    if (item.value.itemAttributes.length > 0) {
        _.forEach(item.value.itemAttributes, (element) => {
            if (
                typeof item.value.variations[element.id][0] !==
                "undefined"
            ) {
                temp.item_variations.variations[
                    item.value.variations[
                        element.id
                    ][0].item_attribute_id
                ] = item.value.variations[element.id][0].id;
                temp.item_variations.names[element.name] =
                    item.value.variations[element.id][0].name;
                temp.item_variation_total +=
                    item.value.variations[element.id][0].convert_price;
            }
        });
    }

    if (item.value.addons.length > 0) {
        _.forEach(item.value.addons, (addon) => {
            addonQuantity[addon.id] = 1;
        });
    }

    temp.name = item.value.name;
    temp.image = item.value.thumb;
    temp.item_id = item.value.id;
    temp.quantity = 1;
    temp.discount = 0;
    temp.convert_price =
        item.value.offer.length > 0
            ? item.value.offer[0].convert_price
            : item.value.convert_price;
    temp.currency_price =
        item.value.offer.length > 0
            ? item.value.offer[0].currency_price
            : item.value.currency_price;
    temp.total_price =
        (item.value.offer.length > 0
            ? item.value.offer[0].convert_price
            : item.value.convert_price) + temp.item_variation_total;

    const modalTarget = itemVariationModal.value;
    modalTarget?.classList?.add("active");
    document.body.style.overflowY = "hidden";
};

const variationModalHide = () => {
    item.value = null;

    temp.name = "";
    temp.image = "";
    temp.item_id = 0;
    temp.quantity = 0;
    temp.discount = 0;
    temp.currency_price = 0;
    temp.convert_price = 0;
    temp.item_variations = {
        variations: {},
        names: {},
    };
    temp.item_extras = {
        extras: [],
        names: {},
    };
    temp.item_variation_total = 0;
    temp.item_extra_total = 0;
    temp.total_price = 0;
    temp.instruction = "";

    const modalDiv = itemVariationModal.value;
    modalDiv?.classList?.remove("active");
    document.body.style.overflowY = "auto";
};

const changeVariation = (
    attributeId,
    variationId,
    variationName,
    variationPrice
) => {
    temp.item_variations.variations[attributeId] = variationId;
    _.forEach(item.value.itemAttributes, (element) => {
        if (element.id === attributeId) {
            temp.item_variations.names[element.name] =
                variationName;
        }
    });
    totalPriceSetup();
};

const changeVariationAdjust = (attributeId, variationId) => {
    _.forEach(item.value.variations[attributeId], (variation) => {
        if (variation.id === variationId) {
            changeVariation(
                attributeId,
                variationId,
                variation.name,
                variation.convert_price
            );
        }
    });
};

const changeExtra = (e, id, name) => {
    if (e.target.checked) {
        temp.item_extras.extras.push(id);
        temp.item_extras.names.push(name);
    } else {
        for (let i = 0; i < temp.item_extras.extras.length; i++) {
            if (temp.item_extras.extras[i] === id) {
                temp.item_extras.extras.splice(i, 1);
            }
        }
        for (let i = 0; i < temp.item_extras.names.length; i++) {
            if (temp.item_extras.names[i] === name) {
                temp.item_extras.names.splice(i, 1);
            }
        }
    }
    totalPriceSetup();
};

const totalPriceSetup = () => {
    let item_variation_total = 0;
    let item_extra_total = 0;
    let item_addon_total = 0;
    _.forEach(
        temp.item_variations.variations,
        (variationId, attributeId) => {
            _.forEach(
                item.value.variations[attributeId],
                (itemVariation) => {
                    if (variationId === itemVariation.id) {
                        item_variation_total +=
                            itemVariation.convert_price;
                    }
                }
            );
        }
    );

    _.forEach(temp.item_extras.extras, (extraId) => {
        _.forEach(item.value.extras, (itemExtra) => {
            if (extraId === itemExtra.id) {
                item_extra_total += itemExtra.convert_price;
            }
        });
    });

    _.forEach(addons.value, (addon) => {
        item_addon_total += addon.total_price * addon.quantity;
    });

    temp.item_variation_total = item_variation_total;
    temp.item_extra_total = item_extra_total;
    temp.total_price = parseFloat(
        ((item.value.offer.length > 0
            ? item.value.offer[0].convert_price
            : item.value.convert_price) +
            temp.item_variation_total +
            temp.item_extra_total) *
            temp.quantity +
            item_addon_total
    );
};

const quantityUp = () => {
    if (temp.quantity === 0) {
        temp.quantity = 1;
    }
    totalPriceSetup();
};

const quantityIncrement = () => {
    temp.quantity++;
    if (temp.quantity <= 0) {
        temp.quantity = 1;
    }
    totalPriceSetup();
};

const quantityDecrement = () => {
    temp.quantity--;
    if (temp.quantity <= 0) {
        temp.quantity = 1;
    }
    totalPriceSetup();
};

const addonQuantityUp = (id) => {
    if (typeof addonQuantity[id] !== "undefined") {
        if (addonQuantity[id] === 0) {
            addonQuantity[id] = 1;
        }
    }
    if (typeof addons.value[id] !== "undefined") {
        addons.value[id].quantity = addonQuantity[id];
    }

    totalPriceSetup();
};

const addonQuantityIncrement = (id) => {
    if (typeof addonQuantity[id] !== "undefined") {
        addonQuantity[id]++;
        if (addonQuantity[id] <= 0) {
            addonQuantity[id] = 1;
        }
        if (typeof addons.value[id] !== "undefined") {
            addons.value[id].quantity = addonQuantity[id];
        }
        totalPriceSetup();
    }
};

const addonQuantityDecrement = (id) => {
    if (typeof addonQuantity[id] !== "undefined") {
        addonQuantity[id]--;
        if (addonQuantity[id] <= 0) {
            addonQuantity[id] = 1;
        }
        if (typeof addons.value[id] !== "undefined") {
            addons.value[id].quantity = addonQuantity[id];
        }
        totalPriceSetup();
    }
};

const changeAddon = (addon) => {
    if (typeof addons.value[addon.id] === "undefined") {
        addons.value[addon.id] = {
            name: addon.addon_item_name,
            image: addon.thumb,
            item_id: addon.item_addon_id,
            quantity: addonQuantity[addon.id],
            discount: 0,
            currency_price:
                addon.offer.length > 0
                    ? addon.offer[0].currency_price
                    : addon.addon_item_currency_price,
            convert_price:
                addon.offer.length > 0
                    ? addon.offer[0].convert_price
                    : addon.addon_item_convert_price,
            item_variations: {
                variations: {},
                names: {},
            },
            item_extras: {
                extras: [],
                names: [],
            },
            item_variation_total: addon.variation_total_convert_price,
            item_extra_total: 0,
            total_price: addon.total_convert_price,
            instruction: "",
        };
        if (
            addon.variations !== "undefined" &&
            Object.keys(addon.variations).length !== 0
        ) {
            _.forEach(addon.variations, (variationId, attributeId) => {
                addons.value[addon.id].item_variations.variations[
                    attributeId
                ] = variationId;
            });
        }
        if (addon.variation_names.length > 0) {
            _.forEach(addon.variation_names, (variation) => {
                addons.value[addon.id].item_variations.names[
                    variation.attribute_name
                ] = variation.name;
            });
        }
    } else {
        delete addons.value[addon.id];
    }
    totalPriceSetup();
};

const addToCart = () => {
    itemArrays.value = [
        {
            name: temp.name,
            image: temp.image,
            item_id: temp.item_id,
            quantity: temp.quantity,
            discount: temp.discount,
            currency_price: temp.currency_price,
            convert_price: temp.convert_price,
            item_variations: temp.item_variations,
            item_extras: temp.item_extras,
            item_variation_total: temp.item_variation_total,
            item_extra_total: temp.item_extra_total,
            instruction: temp.instruction,
        },
    ];

    if (
        addons.value !== "undefined" &&
        Object.keys(addons.value).length !== 0
    ) {
        _.forEach(addons.value, (addon) => {
            itemArrays.value.push({
                name: addon.name,
                image: addon.image,
                item_id: addon.item_id,
                quantity: addon.quantity,
                discount: addon.discount,
                price: addon.price,
                currency_price: addon.currency_price,
                convert_price: addon.convert_price,
                item_variations: addon.item_variations,
                'item-extras': addon.item_extras,
                item_variation_total: addon.item_variation_total,
                item_extra_total: addon.item_extra_total,
                instruction: addon.instruction,
            });
        });
    }

    if (itemArrays.value.length > 0) {
        userRestaurantNameStore
            .save(itemArrays.value)
            .then((res) => {
                item.value = null;
                temp.name = "";
                temp.image = "";
                temp.item_id = 0;
                temp.quantity = 0;
                temp.discount = 0;
                temp.currency_price = 0;
                temp.convert_price = 0;
                temp.item_variations = {
                    variations: {},
                    names: {},
                };
                temp.item_extras = {
                    extras: [],
                    names: {},
                };
                temp.item_variation_total = 0;
                temp.item_extra_total = 0;
                temp.total_price = 0;
                temp.instruction = "";
                addons.value = {};
                itemArrays.value = [];

                alertService.success($t("message.add_to_cart"));
                appService.modalHide("#item-variation-modal");
            })
            .catch();
    }
};
</script>
