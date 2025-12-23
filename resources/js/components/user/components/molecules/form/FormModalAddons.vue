<template>
    <h3
                        class="text-sm leading-6 font-medium capitalize mb-2 text-heading"
                    >
                        {{ $t("label.addons") }}
                    </h3>
                    <div class="swiper addon-swiper">
                        <div class="swiper-wrapper">
                            <Carousel
                                :settings="addonSettings"
                                :breakpoints="addonBreakpoints"
                            >
                                <slide
                                    v-for="addon in item.addons"
                                    :key="addon"
                                >
                                    <div class="swiper-slide w-fit relative">
                                        <div
                                            @click.prevent="changeAddon(addon)"
                                            class="addon cursor-pointer w-fit min-w-[200px] h-[70px] rounded-lg flex border border-[#EFF0F6]"
                                        >
                                            <img
                                                class="w-[68px] h-full object-cover rounded-l-lg flex-shrink-0"
                                                :src="addon.thumb"
                                                alt="thumbnail"
                                            />
                                            <div
                                                class="rounded-r-lg w-full py-1 px-2"
                                            >
                                                <span
                                                    class="block text-xs text-ellipsis whitespace-nowrap overflow-hidden w-fit max-w-[100px] capitalize text-heading"
                                                >
                                                    {{ addon.addon_item_name }}
                                                </span>
                                                <p
                                                    v-if="
                                                        addon.variation_names
                                                            .length > 0
                                                    "
                                                    class="text-left text-[10px] leading-4 capitalize mb-1.5 cursor-pointer"
                                                >
                                                    <span
                                                        v-for="(
                                                            variation,
                                                            variationIndex
                                                        ) in addon.variation_names"
                                                        :key="variationIndex"
                                                    >
                                                        {{
                                                            textShortener(
                                                                variation.name,
                                                                8
                                                            )
                                                        }}, &nbsp;
                                                    </span>
                                                </p>
                                                <span
                                                    class="block text-xs font-semibold text-heading text-left"
                                                >
                                                    {{
                                                        addon.total_convert_price
                                                    }}
                                                    €
                                                </span>
                                            </div>
                                        </div>
                                        <div
                                            class="flex flex-col items-end justify-between h-full absolute top-0 right-0 z-10 p-2"
                                        >
                                            <button
                                                type="button"
                                                class="info-btn"
                                                data-modal="#item-info-modal"
                                                @click.prevent="
                                                    infoModalShow(
                                                        addon.addon_item_name,
                                                        addon.caution
                                                    )
                                                "
                                            >
                                                <i
                                                    class="lab lab-information font-fill-paragraph transition lab-font-size-16"
                                                ></i>
                                            </button>

                                            <div
                                                class="flex items-center indec-group"
                                            >
                                                <button
                                                    @click.prevent="
                                                        addonQuantityDecrement(
                                                            addon.id
                                                        )
                                                    "
                                                    class="fa-solid fa-minus text-[8px] w-4 h-4 leading-3 text-center rounded-full border transition text-primary border-primary hover:bg-primary hover:text-white indec-minus"
                                                ></button>
                                                <input
                                                    v-on:keypress="
                                                        onlyNumber($event)
                                                    "
                                                    v-on:keyup="
                                                        addonQuantityUp(
                                                            addon.id
                                                        )
                                                    "
                                                    v-model="
                                                        addonQuantity[addon.id]
                                                    "
                                                    type="number"
                                                    class="text-center w-5 text-xs font-semibold text-heading indec-value"
                                                />
                                                <button
                                                    @click.prevent="
                                                        addonQuantityIncrement(
                                                            addon.id
                                                        )
                                                    "
                                                    class="fa-solid fa-plus text-[8px] w-4 h-4 leading-3 text-center rounded-full border transition text-primary border-primary hover:bg-primary hover:text-white indec-plus"
                                                ></button>
                                            </div>
                                        </div>
                                    </div>
                                </slide>
                            </Carousel>
                        </div>
                    </div>
</template>

<script>
    import { Carousel, Slide } from "vue3-carousel";
    export default {
        name: "FormModalAddons",
        components: {
            Carousel,
            Slide
        },
        data() {
            return {
                
            }
        },
        props: {
            item: {
                required: true
            },
            totalPriceSetup:{
                required: true,
                type: Function
            },
            addons:{
                required: true
            },
            addonQuantity: {
                required: true
            },
            addonSettings: {
                required: true
            },
            addonBreakpoints: {
                required: true
            }
        },
        methods: {
            changeAddon: function (addon) {
                if (typeof this.addons[addon.id] === "undefined") {
                    this.addons[addon.id] = {
                        name: addon.addon_item_name,
                        image: addon.thumb,
                        item_id: addon.item_addon_id,
                        quantity: this.addonQuantity[addon.id],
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
                            this.addons[addon.id].item_variations.variations[
                                attributeId
                            ] = variationId;
                        });
                    }
                    if (addon.variation_names.length > 0) {
                        _.forEach(addon.variation_names, (variation) => {
                            this.addons[addon.id].item_variations.names[
                                variation.attribute_name
                            ] = variation.name;
                        });
                    }
                } else {
                    delete this.addons[addon.id];
                }
                this.totalPriceSetup();
        
            },
            infoModalShow: function (name, caution) {
                this.itemInfo = {
                    name: name,
                    caution: caution,
                };
                const modalTarget = this.$refs.itemInfoModal;
                modalTarget?.classList?.add("active");
                document.body.style.overflowY = "hidden";
            },
            addonQuantityUp: function (id) {
            if (typeof this.addonQuantity[id] !== "undefined") {
                if (this.addonQuantity[id] === 0) {
                    this.addonQuantity[id] = 1;
                }
            }
            if (typeof this.addons[id] !== "undefined") {
                this.addons[id].quantity = this.addonQuantity[id];
            }

            this.totalPriceSetup();
            },
            addonQuantityIncrement: function (id) {
                if (typeof this.addonQuantity[id] !== "undefined") {
                    this.addonQuantity[id]++;
                    if (this.addonQuantity[id] <= 0) {
                        this.addonQuantity[id] = 1;
                    }
                    if (typeof this.addons[id] !== "undefined") {
                        this.addons[id].quantity = this.addonQuantity[id];
                    }
                    this.totalPriceSetup();
                }
            },
            addonQuantityDecrement: function (id) {
                if (typeof this.addonQuantity[id] !== "undefined") {
                    this.addonQuantity[id]--;
                    if (this.addonQuantity[id] <= 0) {
                        this.addonQuantity[id] = 1;
                    }
                    if (typeof this.addons[id] !== "undefined") {
                        this.addons[id].quantity = this.addonQuantity[id];
                    }
                    this.totalPriceSetup();
                }
            }
        }
    }

</script>