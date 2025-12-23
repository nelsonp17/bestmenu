<template>

    <button
        @click="variationModalShow"
        class="text-[10px] w-[18px] h-[18px] rounded-full border transition text-primary border-primary hover:bg-primary hover:text-white indec-plus">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-3" style="margin-left: 2px;">
            <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L6.832 19.82a4.5 4.5 0 0 1-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 0 1 1.13-1.897L16.863 4.487Zm0 0L19.5 7.125" />
        </svg>
    </button>

    <teleport to='body' >
        <div
        id="item-variation-modal"
        ref="itemVariationModal"
        class="modal ff-modal"
        style="z-index: 80">
        <div class="modal-dialog max-w-[647px]" v-if="item">
            <VariationModalHeader :infoModalShow="infoModalShow" :item="item" :variationModalHide="variationModalHide"></VariationModalHeader>
            <div class="modal-body">
                <div class="flex items-center gap-2 mb-4">
                    <FormModalQuantity
                        :temp="temp"
                        :totalPriceSetup="totalPriceSetup"
                    ></FormModalQuantity>
                </div>
                <FormModalFilling
                    :item="item"
                    :temp="temp"
                    :totalPriceSetup="totalPriceSetup"
                >
                </FormModalFilling>
                <div class="mb-5" >
                    <FormModalAddons
                        :item="item"
                        :totalPriceSetup="totalPriceSetup"
                        :addons="addons"
                        :addonQuantity="addonQuantity"
                        :addonSettings="addonSettings"
                        :addonBreakpoints="addonBreakpoints"
                    ></FormModalAddons>
                </div>
                <div class="mb-5">
                    <FormModalSpecialInstructions
                        :temp="temp">
                        
                    </FormModalSpecialInstructions>
                </div>
                <BaseFullButton
                v-if="currencyFormat"
                    :label="`${$t('button.add_to_cart')} - ${currencyFormat(
                        temp.total_price,
                        setting.site_digit_after_decimal_point,
                        setting.site_default_currency_symbol,
                        setting.site_currency_position
                        )} `"
                    
                ></BaseFullButton>
            </div>
        </div>
    </div>
    </teleport>
    


</template>

<script>
    import itemDesignEnum from "../../../../../enums/modules/itemDesignEnum";
    import statusEnum from "../../../../../enums/modules/statusEnum";
    import FormModalAddons from "../../molecules/form/FormModalAddons.vue";
    import FormModalFilling from "../../molecules/form/FormModalFilling.vue";
    import FormModalQuantity from "../../molecules/form/FormModalQuantity.vue";
    import FormModalSpecialInstructions from "../../molecules/form/FormModalSpecialInstructions.vue";
    import VariationModalHeader from "../../molecules/header/VariationModalHeader.vue";
    import BaseFullButton from "../../atoms/buttons/BaseFullButton.vue";
    import { Teleport } from 'vue';

    
    import _ from "lodash";
    import appService from "../../../../../services/appService";
    

    export default {
        name: "VariationModal",
        components: {
            VariationModalHeader,
            FormModalQuantity,
            FormModalFilling,
            FormModalAddons,
            FormModalSpecialInstructions,
            BaseFullButton,
            Teleport
        },
        data() {
            return {
                item: null,
                itemProps: {
                    search: {
                        paginate: 0,
                        order_column: "id",
                        order_type: "asc",
                        item_category_id: "",
                        status: statusEnum.ACTIVE,
                    },
                    property: {
                        design: itemDesignEnum.LIST,
                        type: null,
                    },
                },
                temp: {
                    name: "",
                    image: "",
                    item_id: 0,
                    quantity: 0,
                    discount: 0,
                    currency_price: 0,
                    convert_price: 0,
                    item_variations: {
                        variations: {},
                        names: {},
                    },
                    item_extras: {
                        extras: [],
                        names: [],
                    },
                    item_variation_total: 0,
                    item_extra_total: 0,
                    total_price: 0,
                    instruction: "",
                },
                addonQuantity: {},
                addons: {},
                addonSettings: {
                    itemsToShow: 3,
                    wrapAround: false,
                    snapAlign: "start",
                },
                addonBreakpoints: {
                    200: {
                        itemsToShow: 1.1,
                        wrapAround: false,
                        snapAlign: "start",
                    },
                    250: {
                        itemsToShow: 1.3,
                        wrapAround: false,
                        snapAlign: "start",
                    },
                    300: {
                        itemsToShow: 1.4,
                        wrapAround: false,
                        snapAlign: "start",
                    },
                    375: {
                        itemsToShow: 1.7,
                        wrapAround: false,
                        snapAlign: "start",
                    },
                    540: {
                        itemsToShow: 2.5,
                        wrapAround: false,
                        snapAlign: "start",
                    },
                    700: {
                        itemsToShow: 3,
                        wrapAround: false,
                        snapAlign: "start",
                    },
                },
                settings: {
                    itemsToShow: 4.3,
                    wrapAround: false,
                    snapAlign: "start",
                },
                addonSettings: {
                    itemsToShow: 3,
                    wrapAround: false,
                    snapAlign: "start",
                },
            }
        },
        computed: {
            setting: function () {
                return this.$store.getters["frontendSetting/lists"];
            },
            items: function () {
                return this.$store.getters["frontendItem/lists"];
            },
        },
        mounted(){
            this.$store
                .dispatch("frontendItem/lists", this.itemProps.search)
                .then((res) => {
                })
                .catch((err) => {
                    console.log(err);
                });
        
        },
        methods: {
            variationModalShow: function () {
                const item = this.$store.getters["frontendItem/getItemById"](1);
                this.item = item;
                if (this.item.itemAttributes.length > 0) {
                    _.forEach(this.item.itemAttributes, (element) => {
                        if (
                            typeof this.item.variations[element.id][0] !==
                            "undefined"
                        ) {
                            this.temp.item_variations.variations[
                                this.item.variations[
                                    element.id
                                ][0].item_attribute_id
                            ] = this.item.variations[element.id][0].id;
                            this.temp.item_variations.names[element.name] =
                                this.item.variations[element.id][0].name;
                            this.temp.item_variation_total +=
                                this.item.variations[element.id][0].convert_price;
                        }
                    });
                }

                if (this.item.addons.length > 0) {
                    _.forEach(this.item.addons, (addon) => {
                        this.addonQuantity[addon.id] = 1;
                    });
                }

                this.temp.name = this.item.name;
                this.temp.image = this.item.thumb;
                this.temp.item_id = this.item.id;
                this.temp.quantity = 1;
                this.temp.discount = 0;
                this.temp.convert_price =
                    item.offer.length > 0
                        ? item.offer[0].convert_price
                        : item.convert_price;
                this.temp.currency_price =
                    item.offer.length > 0
                        ? item.offer[0].currency_price
                        : item.currency_price;
                this.temp.total_price =
                    (item.offer.length > 0
                        ? item.offer[0].convert_price
                        : item.convert_price) + this.temp.item_variation_total;

                const modalTarget = this.$refs.itemVariationModal;
                modalTarget?.classList?.add("active");
                document.body.style.overflowY = "hidden";
                this.totalPriceSetup();
            },
            quantityIncrement: function () {
            this.temp.quantity++;
            if (this.temp.quantity <= 0) {
                this.temp.quantity = 1;
            }
            this.totalPriceSetup();
            },
            quantityDecrement: function () {
                this.temp.quantity--;
                if (this.temp.quantity <= 0) {
                    this.temp.quantity = 1;
                }
                this.totalPriceSetup();
            },
            totalPriceSetup: function () {
                let item_variation_total = 0;
                let item_extra_total = 0;
                let item_addon_total = 0;
                _.forEach(this.temp.item_variations.variations, (variationId, attributeId) => {
                    _.forEach(this.item.variations[attributeId], (itemVariation) => {
                        if (variationId === itemVariation.id) {
                            item_variation_total += itemVariation.convert_price;
                        }
                    });
                });

                _.forEach(this.temp.item_extras.extras, (extraId) => {
                    _.forEach(this.item.extras, (itemExtra) => {
                        if (extraId === itemExtra.id) {
                            item_extra_total += itemExtra.convert_price;
                        }
                    });
                });

                _.forEach(this.addons, (addon) => {
                    item_addon_total += (addon.total_price * addon.quantity);
                });

                this.temp.item_variation_total = item_variation_total;
                this.temp.item_extra_total = item_extra_total;
                this.temp.total_price = parseFloat((((this.item.offer.length > 0 ? this.item.offer[0].convert_price : this.item.convert_price) + this.temp.item_variation_total + this.temp.item_extra_total) * this.temp.quantity) + item_addon_total);
            },
            variationModalHide: function () {
                this.item = null;

                this.temp.name = "";
                this.temp.image = "";
                this.temp.item_id = 0;
                this.temp.quantity = 0;
                this.temp.discount = 0;
                this.temp.currency_price = 0;
                this.temp.convert_price = 0;
                this.temp.item_variations = {
                    variations: {},
                    names: {},
                };
                this.temp.item_extras = {
                    extras: [],
                    names: [],
                };
                this.temp.item_variation_total = 0;
                this.temp.item_extra_total = 0;
                this.temp.total_price = 0;
                this.temp.instruction = "";

                const modalDiv = this.$refs.itemVariationModal;
                modalDiv?.classList?.remove("active");
                document.body.style.overflowY = "auto";
            },
            currencyFormat: function (amount, decimal, currency, position) {
                           
                return appService.currencyFormat(
                    amount,
                    decimal,
                    currency,
                    position
                );
            },
            infoModalShow(name, caution){
                console.log(name);
                this.itemInfo = {
                    name: name,
                    caution: caution,
                };
                const modalTarget = this.$refs.itemInfoModal;
                // console.log(document.getElementById("item-info-modal"))
                // console.log(this.$refs);
                modalTarget?.classList?.add("active");
                document.body.style.overflowY = "hidden";
            },
        },
        
    }
</script>

<style>
</style>