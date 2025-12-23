<template> 
    <div class="mb-4" v-if="item.itemAttributes.length > 1">
        <div class="row">
            <div
                v-for="(
                    itemAttribute, itemAttributeIndex
                ) in item.itemAttributes"
                :key="itemAttributeIndex"
                class="col-12 sm:col-6"
            >
                <label
                    class="text-sm leading-6 block font-medium capitalize mb-1.5 text-heading"
                >
                    {{ itemAttribute.name }}
                </label>
                <div class="relative">
                    <i
                        class="lab lab-arrow-down text-sm absolute top-1/2 right-2.5 -translate-y-1/2 lab-font-size-16"
                    ></i>
                    <select
                        @change.prevent="
                            changeVariationAdjust(
                                itemAttribute.id,
                                temp.item_variations.variations[
                                    itemAttribute.id
                                ]
                            )
                        "
                        v-model="
                            temp.item_variations.variations[
                                itemAttribute.id
                            ]
                        "
                        class="text-xs capitalize rounded-lg h-10 w-full py-1.5 px-2.5 appearance-none transition border border-[#EFF0F6] text-heading hover:border-primary/30"
                    >
                        <!-- cambiar a currency_price -->
                        <option
                            :value="variation.id"
                            v-for="variation in item.variations[
                                itemAttribute.id
                            ]"
                            :key="variation"
                        >
                            {{ variation.name }} +{{
                                variation.currency_price
                            }}
                        </option>
                    </select>
                </div>
            </div>
        </div>
    </div>

    <div class="mb-4" v-else-if="item.itemAttributes.length > 0">
        <h3
            class="text-sm leading-6 font-medium capitalize mb-2 text-heading"
        >
            {{ item.itemAttributes[0].name }}
        </h3>
        <div class="swiper size-swiper">
            <div class="swiper-wrapper size-tabs">
                <Carousel
                    :settings="settings"
                    :breakpoints="itemBreakpoints"
                >
                    <slide
                        class="swiper-slide"
                        v-for="variation in item.variations[
                            item.itemAttributes[0].id
                        ]"
                        :key="variation"
                    >
                        <label
                            :class="
                                temp.item_variations.variations[
                                    variation.item_attribute_id
                                ] === variation.id
                                    ? 'active'
                                    : ''
                            "
                            :for="
                                variation.item_attribute_id +
                                '-' +
                                variation.name
                            "
                            class="swiper-slide variation-margin-right w-full h-[52px] cursor-pointer py-2 px-3 gap-2 rounded-lg flex items-center border transition border-[#F7F7FC] bg-[#F7F7FC]"
                        >
                            <div class="custom-radio sm">
                                <input
                                    :value="variation.id"
                                    @click="
                                        changeVariation(
                                            variation.item_attribute_id,
                                            variation.id,
                                            variation.name,
                                            variation.convert_price
                                        )
                                    "
                                    v-model="
                                        temp.item_variations
                                            .variations[
                                            variation
                                                .item_attribute_id
                                        ]
                                    "
                                    type="radio"
                                    :id="
                                        variation.item_attribute_id +
                                        '-' +
                                        variation.name
                                    "
                                    class="custom-radio-field"
                                />
                                <span
                                    class="custom-radio-span"
                                ></span>
                            </div>
                            <div>
                                <h3
                                    class="block capitalize text-xs text-heading"
                                >
                                    {{
                                        textShortener(
                                            variation.name,
                                            15
                                        )
                                    }}
                                </h3>
                                <h4
                                    v-if="variation.price > 0"
                                    class="block text-xs font-medium text-heading"
                                >
                                    +{{ variation.convert_price }} €
                                </h4>
                            </div>
                        </label>
                    </slide>
                </Carousel>
            </div>
        </div>
    </div>
</template>

<script>

    import "vue3-carousel/dist/carousel.css";
    import { Carousel, Slide,  } from "vue3-carousel";
    import appService from "../../../../../services/appService";
    import _ from "lodash";

    export default {
        name: "FormModalFilling",
        components: {
            Carousel,
            Slide
        },
        data() {
            return {
                settings: {
                    itemsToShow: 4.3,
                    wrapAround: false,
                    snapAlign: "start",
                },
                itemBreakpoints: {
                    200: {
                        itemsToShow: 1.1,
                        wrapAround: false,
                        snapAlign: "start",
                    },
                    250: {
                        itemsToShow: 1.5,
                        wrapAround: false,
                        snapAlign: "start",
                    },
                    300: {
                        itemsToShow: 2.2,
                        wrapAround: false,
                        snapAlign: "start",
                    },
                    375: {
                        itemsToShow: 2.5,
                        wrapAround: false,
                        snapAlign: "start",
                    },
                    540: {
                        itemsToShow: 3.5,
                        wrapAround: false,
                        snapAlign: "start",
                    },
                    700: {
                        itemsToShow: 4.3,
                        wrapAround: false,
                        snapAlign: "start",
                    },
                }
            }
        },
        props:{
            item: {
                required: true
            },
            temp: {
                required: true
            },
            totalPriceSetup: {
                required: true,
                type: Function
            }
        },
        methods: {
            textShortener: (text, number) => appService.textShortener(text, number),
            changeVariation: function (
                attributeId,
                variationId,
                variationName,
                variationPrice
            ) {
                this.temp.item_variations.variations[attributeId] = variationId;
                _.forEach(this.item.itemAttributes, (element) => {
                    if (element.id === attributeId) {
                        this.temp.item_variations.names[element.name] =
                            variationName;
                    }
                });
                this.totalPriceSetup();
            }
        }
    }
</script>