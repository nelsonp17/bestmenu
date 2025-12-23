<template>
    <div
        id="item-variation-modal"
        ref="itemVariationModal"
        class="modal ff-modal"
        style="z-index: 80"
    >
        <div class="modal-dialog max-w-[647px]" v-if="true">

        </div>
    </div>
</template>

<script>
// import itemDesignEnum from "../../../enums/modules/itemDesignEnum";
// import appService from "../../../services/appService";
// import "vue3-carousel/dist/carousel.css";
// import { Carousel, Slide, Pagination, Navigation } from "vue3-carousel";
// import _ from "lodash";
// import alertService from "../../../services/alertService";

export default {
    name: "ReserveModal",
    // components: {
    //     Carousel,
    //     Slide,
    //     Pagination,
    //     Navigation,
    // },
    // props: {
    //     items: Object,
    //     design: Number,
    //     type: Number,
    //     isFavorite: Boolean,
    // },
    // data() {
    //     return {
    //         item: null,
    //         itemInfo: null,
    //         addons: {},
    //         addonQuantity: {},
    //         itemArrays: [],
    //         itemDesignEnum: itemDesignEnum,
    //         settings: {
    //             itemsToShow: 4.3,
    //             wrapAround: false,
    //             snapAlign: "start",
    //         },
    //         addonSettings: {
    //             itemsToShow: 3,
    //             wrapAround: false,
    //             snapAlign: "start",
    //         },
    //         temp: {
    //             name: "",
    //             image: "",
    //             item_id: 0,
    //             quantity: 0,
    //             discount: 0,
    //             currency_price: 0,
    //             convert_price: 0,
    //             item_variations: {
    //                 variations: {},
    //                 names: {},
    //             },
    //             item_extras: {
    //                 extras: [],
    //                 names: [],
    //             },
    //             item_variation_total: 0,
    //             item_extra_total: 0,
    //             total_price: 0,
    //             instruction: "",
    //         },
    //         itemBreakpoints: {
    //             200: {
    //                 itemsToShow: 1.1,
    //                 wrapAround: false,
    //                 snapAlign: "start",
    //             },
    //             250: {
    //                 itemsToShow: 1.5,
    //                 wrapAround: false,
    //                 snapAlign: "start",
    //             },
    //             300: {
    //                 itemsToShow: 2.2,
    //                 wrapAround: false,
    //                 snapAlign: "start",
    //             },
    //             375: {
    //                 itemsToShow: 2.5,
    //                 wrapAround: false,
    //                 snapAlign: "start",
    //             },
    //             540: {
    //                 itemsToShow: 3.5,
    //                 wrapAround: false,
    //                 snapAlign: "start",
    //             },
    //             700: {
    //                 itemsToShow: 4.3,
    //                 wrapAround: false,
    //                 snapAlign: "start",
    //             },
    //         },
    //         addonBreakpoints: {
    //             200: {
    //                 itemsToShow: 1.1,
    //                 wrapAround: false,
    //                 snapAlign: "start",
    //             },
    //             250: {
    //                 itemsToShow: 1.3,
    //                 wrapAround: false,
    //                 snapAlign: "start",
    //             },
    //             300: {
    //                 itemsToShow: 1.4,
    //                 wrapAround: false,
    //                 snapAlign: "start",
    //             },
    //             375: {
    //                 itemsToShow: 1.7,
    //                 wrapAround: false,
    //                 snapAlign: "start",
    //             },
    //             540: {
    //                 itemsToShow: 2.5,
    //                 wrapAround: false,
    //                 snapAlign: "start",
    //             },
    //             700: {
    //                 itemsToShow: 3,
    //                 wrapAround: false,
    //                 snapAlign: "start",
    //             },
    //         },
    //     };
    // },
    // computed: {
    //     setting: function () {
    //         return this.$store.getters["frontendSetting/lists"];
    //     },
    // },
    // methods: {
    //     onlyNumber: function (e) {
    //         return appService.onlyNumber(e);
    //     },
    //     textShortener: function (text, number) {
    //         return appService.textShortener(text, number);
    //     },
    //     currencyFormat: function (amount, decimal, currency, position) {
    //         return appService.currencyFormat(
    //             amount,
    //             decimal,
    //             currency,
    //             position
    //         );
    //     },
    //     infoModalShow: function (name, caution) {
    //         this.itemInfo = {
    //             name: name,
    //             caution: caution,
    //         };

    //         console.log(this.$refs);
    //         const modalTarget = this.$refs.itemInfoModal;
    //         modalTarget?.classList?.add("active");
    //         document.body.style.overflowY = "hidden";
    //     },
    //     infoModalHide: function () {
    //         this.itemInfo = null;
    //         const modalDiv = this.$refs.itemInfoModal;
    //         modalDiv?.classList?.remove("active");
    //         document.body.style.overflowY = "auto";
    //     },
    //     variationModalShow: function (item) {
    //         // console.log(item);
    //         console.log(
    //             this.$store.getters["frontendItem/getItemById"](item.id)
    //         );
    //         this.item = item;

    //         if (this.item.itemAttributes.length > 0) {
    //             _.forEach(this.item.itemAttributes, (element) => {
    //                 if (
    //                     typeof this.item.variations[element.id][0] !==
    //                     "undefined"
    //                 ) {
    //                     this.temp.item_variations.variations[
    //                         this.item.variations[
    //                             element.id
    //                         ][0].item_attribute_id
    //                     ] = this.item.variations[element.id][0].id;
    //                     this.temp.item_variations.names[element.name] =
    //                         this.item.variations[element.id][0].name;
    //                     this.temp.item_variation_total +=
    //                         this.item.variations[element.id][0].convert_price;
    //                 }
    //             });
    //         }

    //         if (this.item.addons.length > 0) {
    //             _.forEach(this.item.addons, (addon) => {
    //                 this.addonQuantity[addon.id] = 1;
    //             });
    //         }

    //         this.temp.name = this.item.name;
    //         this.temp.image = this.item.thumb;
    //         this.temp.item_id = this.item.id;
    //         this.temp.quantity = 1;
    //         this.temp.discount = 0;
    //         this.temp.convert_price =
    //             item.offer.length > 0
    //                 ? item.offer[0].convert_price
    //                 : item.convert_price;
    //         this.temp.currency_price =
    //             item.offer.length > 0
    //                 ? item.offer[0].currency_price
    //                 : item.currency_price;
    //         this.temp.total_price =
    //             (item.offer.length > 0
    //                 ? item.offer[0].convert_price
    //                 : item.convert_price) + this.temp.item_variation_total;

    //         const modalTarget = this.$refs.itemVariationModal;
    //         modalTarget?.classList?.add("active");
    //         document.body.style.overflowY = "hidden";
    //     },
    //     variationModalHide: function () {
    //         this.item = null;

    //         this.temp.name = "";
    //         this.temp.image = "";
    //         this.temp.item_id = 0;
    //         this.temp.quantity = 0;
    //         this.temp.discount = 0;
    //         this.temp.currency_price = 0;
    //         this.temp.convert_price = 0;
    //         this.temp.item_variations = {
    //             variations: {},
    //             names: {},
    //         };
    //         this.temp.item_extras = {
    //             extras: [],
    //             names: [],
    //         };
    //         this.temp.item_variation_total = 0;
    //         this.temp.item_extra_total = 0;
    //         this.temp.total_price = 0;
    //         this.temp.instruction = "";

    //         const modalDiv = this.$refs.itemVariationModal;
    //         modalDiv?.classList?.remove("active");
    //         document.body.style.overflowY = "auto";
    //     },
    //     changeVariation: function (
    //         attributeId,
    //         variationId,
    //         variationName,
    //         variationPrice
    //     ) {
    //         this.temp.item_variations.variations[attributeId] = variationId;
    //         _.forEach(this.item.itemAttributes, (element) => {
    //             if (element.id === attributeId) {
    //                 this.temp.item_variations.names[element.name] =
    //                     variationName;
    //             }
    //         });
    //         this.totalPriceSetup();
    //     },
    //     changeVariationAdjust: function (attributeId, variationId) {
    //         _.forEach(this.item.variations[attributeId], (variation) => {
    //             if (variation.id === variationId) {
    //                 this.changeVariation(
    //                     attributeId,
    //                     variationId,
    //                     variation.name,
    //                     variation.convert_price
    //                 );
    //             }
    //         });
    //     },
    //     changeExtra: function (e, id, name) {
    //         if (e.target.checked) {
    //             this.temp.item_extras.extras.push(id);
    //             this.temp.item_extras.names.push(name);
    //         } else {
    //             for (let i = 0; i < this.temp.item_extras.extras.length; i++) {
    //                 if (this.temp.item_extras.extras[i] === id) {
    //                     this.temp.item_extras.extras.splice(i, 1);
    //                 }
    //             }
    //             for (let i = 0; i < this.temp.item_extras.names.length; i++) {
    //                 if (this.temp.item_extras.names[i] === name) {
    //                     this.temp.item_extras.names.splice(i, 1);
    //                 }
    //             }
    //         }
    //         this.totalPriceSetup();
    //     },
    //     totalPriceSetup: function () {
    //         let item_variation_total = 0;
    //         let item_extra_total = 0;
    //         let item_addon_total = 0;
    //         _.forEach(
    //             this.temp.item_variations.variations,
    //             (variationId, attributeId) => {
    //                 _.forEach(
    //                     this.item.variations[attributeId],
    //                     (itemVariation) => {
    //                         if (variationId === itemVariation.id) {
    //                             item_variation_total +=
    //                                 itemVariation.convert_price;
    //                         }
    //                     }
    //                 );
    //             }
    //         );

    //         _.forEach(this.temp.item_extras.extras, (extraId) => {
    //             _.forEach(this.item.extras, (itemExtra) => {
    //                 if (extraId === itemExtra.id) {
    //                     item_extra_total += itemExtra.convert_price;
    //                 }
    //             });
    //         });

    //         _.forEach(this.addons, (addon) => {
    //             item_addon_total += addon.total_price * addon.quantity;
    //         });

    //         this.temp.item_variation_total = item_variation_total;
    //         this.temp.item_extra_total = item_extra_total;
    //         this.temp.total_price = parseFloat(
    //             ((this.item.offer.length > 0
    //                 ? this.item.offer[0].convert_price
    //                 : this.item.convert_price) +
    //                 this.temp.item_variation_total +
    //                 this.temp.item_extra_total) *
    //                 this.temp.quantity +
    //                 item_addon_total
    //         );
    //     },
    //     quantityUp: function () {
    //         if (this.temp.quantity === 0) {
    //             this.temp.quantity = 1;
    //         }
    //         this.totalPriceSetup();
    //     },
    //     quantityIncrement: function () {
    //         this.temp.quantity++;
    //         if (this.temp.quantity <= 0) {
    //             this.temp.quantity = 1;
    //         }
    //         this.totalPriceSetup();
    //     },
    //     quantityDecrement: function () {
    //         this.temp.quantity--;
    //         if (this.temp.quantity <= 0) {
    //             this.temp.quantity = 1;
    //         }
    //         this.totalPriceSetup();
    //     },
    //     addonQuantityUp: function (id) {
    //         if (typeof this.addonQuantity[id] !== "undefined") {
    //             if (this.addonQuantity[id] === 0) {
    //                 this.addonQuantity[id] = 1;
    //             }
    //         }
    //         if (typeof this.addons[id] !== "undefined") {
    //             this.addons[id].quantity = this.addonQuantity[id];
    //         }

    //         this.totalPriceSetup();
    //     },
    //     addonQuantityIncrement: function (id) {
    //         if (typeof this.addonQuantity[id] !== "undefined") {
    //             this.addonQuantity[id]++;
    //             if (this.addonQuantity[id] <= 0) {
    //                 this.addonQuantity[id] = 1;
    //             }
    //             if (typeof this.addons[id] !== "undefined") {
    //                 this.addons[id].quantity = this.addonQuantity[id];
    //             }
    //             this.totalPriceSetup();
    //         }
    //     },
    //     addonQuantityDecrement: function (id) {
    //         if (typeof this.addonQuantity[id] !== "undefined") {
    //             this.addonQuantity[id]--;
    //             if (this.addonQuantity[id] <= 0) {
    //                 this.addonQuantity[id] = 1;
    //             }
    //             if (typeof this.addons[id] !== "undefined") {
    //                 this.addons[id].quantity = this.addonQuantity[id];
    //             }
    //             this.totalPriceSetup();
    //         }
    //     },
    //     changeAddon: function (addon) {
    //         if (typeof this.addons[addon.id] === "undefined") {
    //             this.addons[addon.id] = {
    //                 name: addon.addon_item_name,
    //                 image: addon.thumb,
    //                 item_id: addon.item_addon_id,
    //                 quantity: this.addonQuantity[addon.id],
    //                 discount: 0,
    //                 currency_price:
    //                     addon.offer.length > 0
    //                         ? addon.offer[0].currency_price
    //                         : addon.addon_item_currency_price,
    //                 convert_price:
    //                     addon.offer.length > 0
    //                         ? addon.offer[0].convert_price
    //                         : addon.addon_item_convert_price,
    //                 item_variations: {
    //                     variations: {},
    //                     names: {},
    //                 },
    //                 item_extras: {
    //                     extras: [],
    //                     names: [],
    //                 },
    //                 item_variation_total: addon.variation_total_convert_price,
    //                 item_extra_total: 0,
    //                 total_price: addon.total_convert_price,
    //                 instruction: "",
    //             };
    //             if (
    //                 addon.variations !== "undefined" &&
    //                 Object.keys(addon.variations).length !== 0
    //             ) {
    //                 _.forEach(addon.variations, (variationId, attributeId) => {
    //                     this.addons[addon.id].item_variations.variations[
    //                         attributeId
    //                     ] = variationId;
    //                 });
    //             }
    //             if (addon.variation_names.length > 0) {
    //                 _.forEach(addon.variation_names, (variation) => {
    //                     this.addons[addon.id].item_variations.names[
    //                         variation.attribute_name
    //                     ] = variation.name;
    //                 });
    //             }
    //         } else {
    //             delete this.addons[addon.id];
    //         }
    //         this.totalPriceSetup();
    //     },
    //     addToCart: function () {
    //         this.itemArrays = [
    //             {
    //                 name: this.temp.name,
    //                 image: this.temp.image,
    //                 item_id: this.temp.item_id,
    //                 quantity: this.temp.quantity,
    //                 discount: this.temp.discount,
    //                 currency_price: this.temp.currency_price,
    //                 convert_price: this.temp.convert_price,
    //                 item_variations: this.temp.item_variations,
    //                 item_extras: this.temp.item_extras,
    //                 item_variation_total: this.temp.item_variation_total,
    //                 item_extra_total: this.temp.item_extra_total,
    //                 instruction: this.temp.instruction,
    //             },
    //         ];

    //         if (
    //             this.addons !== "undefined" &&
    //             Object.keys(this.addons).length !== 0
    //         ) {
    //             _.forEach(this.addons, (addon) => {
    //                 this.itemArrays.push({
    //                     name: addon.name,
    //                     image: addon.image,
    //                     item_id: addon.item_id,
    //                     quantity: addon.quantity,
    //                     discount: addon.discount,
    //                     price: addon.price,
    //                     currency_price: addon.currency_price,
    //                     convert_price: addon.convert_price,
    //                     item_variations: addon.item_variations,
    //                     item_extras: addon.item_extras,
    //                     item_variation_total: addon.item_variation_total,
    //                     item_extra_total: addon.item_extra_total,
    //                     instruction: addon.instruction,
    //                 });
    //             });
    //         }

    //         if (this.itemArrays.length > 0) {
    //             this.$store
    //                 .dispatch("tableCart/lists", this.itemArrays)
    //                 .then((res) => {
    //                     this.item = null;
    //                     this.temp.name = "";
    //                     this.temp.image = "";
    //                     this.temp.item_id = 0;
    //                     this.temp.quantity = 0;
    //                     this.temp.discount = 0;
    //                     this.temp.currency_price = 0;
    //                     this.temp.convert_price = 0;
    //                     this.temp.item_variations = {
    //                         variations: {},
    //                         names: {},
    //                     };
    //                     this.temp.item_extras = {
    //                         extras: [],
    //                         names: [],
    //                     };
    //                     this.temp.item_variation_total = 0;
    //                     this.temp.item_extra_total = 0;
    //                     this.temp.total_price = 0;
    //                     this.temp.instruction = "";
    //                     this.addons = {};
    //                     this.itemArrays = [];

    //                     alertService.success(this.$t("message.add_to_cart"));
    //                     appService.modalHide("#item-variation-modal");
    //                 })
    //                 .catch();
    //         }
    //     },
    // },
};
</script>

<style scoped></style>
