<template>
    <section
        class="mb-32 lg:mb-16 mt-4 lg:mt-4 min-h-screen"
        @click="closeDropdown"
    >
        <div class="container">
            <LoadingComponent :props="loading" />

            <h3 class="drawer-title py-4">{{ $t("menu.favorites") }}</h3>
            <div v-if="categories.length > 0">
                <form class="py-2 mb-5" @submit.prevent="search">
                    <div class="row">
                        <!-- * Buscador Menú -->
                        <div class="col-3 pr-1 md:p-3 p-left sm-width">
                            <button
                                class="db-field-control text-sm"
                                :class="{
                                    'bg-primary text-white':
                                        selectedButton === 'Menú',
                                    'bg-[#F7F7FC] text-paragraph':
                                        selectedButton !== 'Menú',
                                }"
                                @click="selectButton('Menú')"
                            >
                                {{ $t("button.menu") }}
                            </button>
                        </div>

                        <!-- * Buscador Carta -->
                        <div class="col-3 px-1 md:p-3 sm-width">
                            <button
                                class="db-field-control text-sm"
                                :class="{
                                    'bg-primary text-white':
                                        selectedButton === 'Carta',
                                    'bg-[#F7F7FC] text-paragraph':
                                        selectedButton !== 'Carta',
                                }"
                                @click="selectButton('Carta')"
                            >
                                {{ $t("button.cart") }}
                            </button>
                        </div>

                        <!-- * Buscador Ofertas -->
                        <div class="col-3 px-1 md:p-3 sm-width">
                            <button
                                class="db-field-control text-sm"
                                :class="{
                                    'bg-primary text-white':
                                        selectedButton === 'Ofertas',
                                    'bg-[#F7F7FC] text-paragraph':
                                        selectedButton !== 'Ofertas',
                                }"
                                @click="selectButton('Ofertas')"
                            >
                                {{ $t("button.offers") }}
                            </button>
                        </div>

                        <!-- * Buscador Restaurantes -->
                        <div class="col-3 pl-1 md:p-3 p-right sm-width">
                            <button
                                class="db-field-control text-sm"
                                :class="{
                                    'bg-primary text-white':
                                        selectedButton === 'Restaurantes',
                                    'bg-[#F7F7FC] text-paragraph':
                                        selectedButton !== 'Restaurantes',
                                }"
                                @click="selectButton('Restaurantes')"
                            >
                                {{ $t("button.restaurants") }}
                            </button>
                        </div>
                    </div>

                    <div class="row justify-around">
                        <!-- * Buscador -->
                        <div class="col-7 md:col-6 p-left px-1">
                            <form
                                @submit.prevent="search"
                                class="db-field-control bg-[#F7F7FC] placeholder-paragraph focus-within:bg-white header-search-group group flex items-center justify-between border border-solid gap-0 px-3 w-full h-10 rounded-[0.375rem] transition"
                            >
                                <input
                                    type="search"
                                    v-model="searchItem"
                                    placeholder="Buscar"
                                    class="header-search-field w-full h-full font-normal text-paragraph focus:outline-none placeholder-paragraph"
                                    ref="searchInput"
                                />
                                <!-- * Icono de Buscador -->
                                <button
                                    type="submit"
                                    class="header-search-submit ml-2 mr-2"
                                >
                                    <i class="lab lab-search-normal" />
                                </button>
                            </form>
                        </div>
                        <!-- * Precio -->
                        <SelectComponent
                            ref="dropdown"
                            :title="$t('label.price')"
                        />
                    </div>
                </form>
            </div>

            <ItemComponent
                v-if="selectedButton !== $t('label.restaurants')"
                :isFavorite="true"
                :items="items"
                :type="itemProps.property.type"
                :design="itemProps.property.design"
            />

            <RestaurantComponent
                v-if="selectedButton === $t('label.restaurants')"
                :isFavorite="true"
                :items="items"
                :type="itemProps.property.type"
                :design="itemProps.property.design"
            />
        </div>
    </section>

    <div
        v-if="Object.keys(order).length > 0"
        ref="confirmOrder"
        id="confirm-order"
        class="modal confirm-order ff-modal"
    >
        <div class="modal-dialog max-w-[360px] relative">
            <button
                class="modal-close fa-regular fa-circle-xmark absolute top-5 right-5"
                @click.prevent="closeModal"
            ></button>
            <div class="modal-body">
                <h3
                    class="capitalize text-base font-medium text-center mt-2 mb-3"
                >
                    {{ $t("message.order_thank_you") }}
                </h3>
                <img
                    class="w-[120px] mx-auto mb-3"
                    :src="setting.image_confirm"
                    alt="gif"
                />
                <h3
                    class="capitalize text-lg font-medium text-center mb-3 text-primary"
                >
                    {{ $t("label.order_confirmed") }}
                </h3>
                <p class="text-sm leading-6 mb-4">
                    {{ $t("message.order_confirm") }}
                    <b class="font-medium">{{ $t("label.dining_table") }}. </b>
                    <strong
                        class="font-normal"
                        v-if="
                            setting.site_online_payment_gateway ===
                                enums.activityEnum.ENABLE &&
                            order.transaction === null &&
                            order.payment_status ===
                                enums.paymentStatusEnum.UNPAID &&
                            paymentMethod === 'digitalPayment'
                        "
                    >
                        {{ $t("message.choosing_payment_options") }}
                    </strong>
                </p>

                <div
                    class="flex gap-6"
                    v-if="
                        setting.site_online_payment_gateway ===
                            enums.activityEnum.ENABLE &&
                        order.transaction === null &&
                        order.payment_status ===
                            enums.paymentStatusEnum.UNPAID &&
                        paymentMethod === 'digitalPayment'
                    "
                >
                    <router-link
                        @click.prevent="closeModal"
                        class="w-full rounded-3xl text-center font-medium leading-6 py-3 border border-primary text-primary bg-white"
                        :to="{
                            name: 'table.tableOrder.details',
                            params: {
                                slug: this.$route.params.slug,
                                id: order.id,
                            },
                        }"
                    >
                        {{ $t("button.go_to_order") }}
                    </router-link>
                    <a
                        :href="'/payment/' + order.id + '/pay'"
                        class="w-full rounded-3xl text-center font-medium leading-6 py-3 text-white bg-primary"
                    >
                        {{ $t("button.pay_now") }}
                    </a>
                </div>

                <router-link
                    v-else
                    @click.prevent="closeModal"
                    class="w-full rounded-3xl text-center font-medium leading-6 py-3 text-white bg-primary"
                    :to="{
                        name: 'table.tableOrder.details',
                        params: { slug: this.$route.params.slug, id: order.id },
                    }"
                >
                    {{ $t("button.go_to_order") }}
                </router-link>
            </div>
        </div>
    </div>
</template>

<script>
import LoadingComponent from "../../table/components/LoadingComponent.vue";
import statusEnum from "../../../enums/modules/statusEnum";
import { Carousel, Slide, Pagination, Navigation } from "vue3-carousel";

import ItemComponent from "../../table/components/ItemComponent.vue";

import itemDesignEnum from "../../../enums/modules/itemDesignEnum";
import itemTypeEnum from "../../../enums/modules/itemTypeEnum";
import orderTypeEnum from "../../../enums/modules/orderTypeEnum";
import activityEnum from "../../../enums/modules/activityEnum";
import paymentStatusEnum from "../../../enums/modules/paymentStatusEnum";

import SelectComponent from "../../table/tableMenu/SelectComponent.vue";

import RestaurantComponent from "../../table/components/RestaurantComponent.vue";


export default {
    name: "FavoriteItemsComponent",
    components: {
        ItemComponent,
        LoadingComponent,
        Carousel,
        Slide,
        Pagination,
        Navigation,
        SelectComponent,
        RestaurantComponent,
    },
    data() {
        return {
            select: this.$t("label.menu"),

            selectedButton: "Menú",

            loading: {
                isActive: false,
            },

            category: {
                id: 0,
                name: this.$t("label.all") + " " + this.$t("label.items"),
            },
            categoryProps: {
                search: {
                    paginate: 0,
                    order_column: "id",
                    order_type: "asc",
                    status: statusEnum.ACTIVE,
                },
            },
            settings: {
                itemsToShow: 8,
                wrapAround: false,
                snapAlign: "start",
            },
            filterSettings: {
                itemsToShow: 10,
                wrapAround: false,
                snapAlign: "start",
            },
            breakpoints: {
                // 200px and up
                200: {
                    itemsToShow: 1.1,
                    wrapAround: false,
                    snapAlign: "start",
                },
                // 250px and up
                250: {
                    itemsToShow: 1.5,
                    wrapAround: false,
                    snapAlign: "start",
                },
                // 300px and up
                300: {
                    itemsToShow: 2.3,
                    wrapAround: false,
                    snapAlign: "start",
                },
                // 375px and up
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
                // 700px and up
                700: {
                    itemsToShow: 4.5,
                    wrapAround: false,
                    snapAlign: "start",
                },
                // 1024 and up
                1024: {
                    snapAlign: "start",
                    itemsToShow: 7,
                    wrapAround: false,
                },
                // 1180 and up
                1180: {
                    snapAlign: "start",
                    itemsToShow: 8,
                    wrapAround: false,
                },
            },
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
            enums: {
                activityEnum: activityEnum,
                paymentStatusEnum: paymentStatusEnum,
                itemTypeEnum: itemTypeEnum,
                itemDesignEnum: itemDesignEnum,
                orderTypeEnumArray: {
                    [orderTypeEnum.DELIVERY]: this.$t("label.delivery"),
                    [orderTypeEnum.TAKEAWAY]: this.$t("label.takeaway"),
                    [orderTypeEnum.DINING_TABLE]: this.$t("label.dining_table"),
                },
            },
        };
    },
    computed: {
        categories: function () {
            // return this.$store.getters["tableItemCategory/lists"];
            return [];
        },
        items: function () {
            return this.$store.getters["frontendItem/lists"];
        },
        setting: function () {
            return this.$store.getters["frontendSetting/lists"];
        },
        order: function () {
            return this.$store.getters["tableDiningOrder/show"];
        },
        paymentMethod: function () {
            return this.$store.getters["tableCart/paymentMethod"];
        },
    },
    mounted() {
        this.loading.isActive = true;
        this.itemList();
        // this.$store
        //     .dispatch("tableItemCategory/lists", this.categoryProps.search)
        //     .then((res) => {
        //         this.loading.isActive = false;
        //     })
        //     .catch((err) => {
        //         this.loading.isActive = false;
        //     });

        if (Object.keys(this.$route.query).length > 0) {
            this.loading.isActive = true;
            this.$store
                .dispatch("tableDiningOrder/show", this.$route.query.id)
                .then((res) => {
                    const modalTarget = this.$refs.confirmOrder;
                    modalTarget?.classList?.add("active");
                    document.body.style.overflowY = "hidden";
                    this.loading.isActive = false;
                })
                .catch((err) => {
                    this.loading.isActive = false;
                });
        }
    },
    methods: {
        selectButton(buttonName) {
            this.selectedButton = buttonName;

            // if (selectedButton === $t('label.restaurants')) {

            // }
        },

        closeDropdown() {
            this.$refs.dropdown.closeSelector();
        },

        closeModal: function () {
            const modalTarget = this.$refs.confirmOrder;
            modalTarget?.classList?.remove("active");
            document.body.style.overflowY = "auto";
            this.loading.isActive = false;
        },
        allCategory: function (category) {
            this.itemProps.search.item_category_id = "";
            this.category = {
                id: 0,
                name: category.name,
            };
            this.itemList();
        },
        setCategory: function (id, slug = null) {
            this.itemProps.search.item_category_id = id;
            this.itemList();
            if (slug !== null) {
                this.loading.isActive = true;
                // this.$store
                //     .dispatch("tableItemCategory/show", {
                //         slug: slug,
                //     })
                //     .then((res) => {
                //         this.category = res.data.data;
                //         this.loading.isActive = false;
                //     })
                //     .catch((err) => {
                //         this.loading.isActive = false;
                //     });
            }
        },
        itemList: function () {
            this.loading.isActive = true;
            this.$store
                .dispatch("frontendItem/lists", this.itemProps.search)
                .then((res) => {
                    this.loading.isActive = false;
                })
                .catch((err) => {
                    this.loading.isActive = false;
                });
        },
        itemTypeSet: function (e) {
            this.itemProps.property.type = e;
        },
        itemTypeReset: function () {
            this.itemProps.property.type = null;
        },
    },
};
</script>

<style scoped>
.p-left {
    padding-left: 12px;
}

.p-right {
    padding-right: 12px;
}

@media (max-width: 480px) {
    .sm-width {
        width: auto;
    }
}
</style>
