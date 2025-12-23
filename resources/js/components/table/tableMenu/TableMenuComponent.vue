<template>
    <section
        class="mb-32 lg:mb-16 mt-8 lg:mt-4 min-h-screen"
        @click="closeDropdown"
    >
        <div class="container">
            <LoadingComponent :props="loading" />

            <div class="swiper mb-7 menu-swiper" v-if="categories.length > 1">
                <div v-if="!searchItemCart" class="swiper-wrapper">
                    <Carousel :settings="settings" :breakpoints="breakpoints">
                        <Slide
                            class="swiper-slide"
                            v-for="(category, index) in categories"
                            :key="category.id"
                            :class="
                                category.id ===
                                    itemProps.search.item_category_id ||
                                (category.id === 0 &&
                                    itemProps.search.item_category_id === '')
                                    ? 'pos-group'
                                    : ''
                            "
                        >
                            <router-link
                                v-if="index === 0"
                                to="#"
                                @click.prevent="allCategory(category)"
                                class="swiper-slide w-32 flex flex-col items-center text-center gap-4 p-3 rounded-2xl border-b-2 border-transparent transition hover:bg-primary-light bg-[#F7F7FC] overflow-hidden"
                            >
                                <img
                                    class="h-10 drop-shadow-category"
                                    :src="category.thumb"
                                    alt="category"
                                />
                                <h3
                                    class="w-full text-xs leading-[16px] whitespace-nowrap overflow-hidden text-ellipsis font-medium font-rubik"
                                >
                                    {{ category.name }}
                                </h3>
                            </router-link>
                            <router-link
                                v-else
                                to="#"
                                @click.prevent="
                                    setCategory(category.id, category.slug)
                                "
                                class="swiper-slide w-32 flex flex-col items-center text-center gap-4 p-3 rounded-2xl border-b-2 border-transparent transition hover:bg-primary-light bg-[#F7F7FC] overflow-hidden"
                            >
                                <img
                                    class="h-10 drop-shadow-category"
                                    :src="category.thumb"
                                    alt="category"
                                />
                                <h3
                                    class="w-full text-xs leading-[16px] whitespace-nowrap overflow-hidden text-ellipsis font-medium font-rubik"
                                >
                                    {{ category.name }}
                                </h3>
                            </router-link>
                        </Slide>
                    </Carousel>
                </div>

                <div v-if="!!searchItemCart" class="swiper-wrapper">
                    <Carousel :settings="settings" :breakpoints="breakpoints">
                        <Slide
                            class="swiper-slide"
                            v-for="(cartCategory, index) in cartCategories"
                            :key="cartCategory.id"
                            :class="
                                cartCategory.id ===
                                    itemProps.search.item_category_id ||
                                (cartCategory.id === 0 &&
                                    itemProps.search.item_category_id === '')
                                    ? 'pos-group'
                                    : ''
                            "
                        >
                            <router-link
                                v-if="index === 0"
                                to="#"
                                @click.prevent="allCategory(cartCategory)"
                                class="swiper-slide w-32 flex flex-col items-center text-center gap-4 p-3 rounded-2xl border-b-2 border-transparent transition hover:bg-primary-light bg-[#F7F7FC] overflow-hidden"
                            >
                                <img
                                    class="h-10 drop-shadow-category"
                                    :src="cartCategory.thumb"
                                    alt="cartCategory"
                                />
                                <h3
                                    class="w-full text-xs leading-[16px] whitespace-nowrap overflow-hidden text-ellipsis font-medium font-rubik"
                                >
                                    {{ cartCategory.name }}
                                </h3>
                            </router-link>
                            <router-link
                                v-else
                                to="#"
                                @click.prevent="
                                    setCategory(
                                        cartCategory.id,
                                        cartCategory.slug
                                    )
                                "
                                class="swiper-slide w-32 flex flex-col items-center text-center gap-4 p-3 rounded-2xl border-b-2 border-transparent transition hover:bg-primary-light bg-[#F7F7FC] overflow-hidden"
                            >
                                <img
                                    class="h-10 drop-shadow-category"
                                    :src="category.thumb"
                                    alt="category"
                                />
                                <h3
                                    class="w-full text-xs leading-[16px] whitespace-nowrap overflow-hidden text-ellipsis font-medium font-rubik"
                                >
                                    {{ category.name }}
                                </h3>
                            </router-link>
                        </Slide>
                    </Carousel>
                </div>
            </div>

            <!-- * Filtros -->
            <div class="block" v-if="categories.length > 0">
                <form class="p-2 mb-5" @submit.prevent="search">
                    <div class="row justify-around">
                        <!-- * Buscador -->
                        <div
                            class="col-7 md:col-6 p-left px-1"
                            :class="{
                                'col-12 md:col-12 p-right':
                                    select === $t('label.restaurants') &&
                                    !searchItemCart,
                            }"
                        >
                            <form
                                @submit.prevent="search"
                                class="db-field-control bg-[#F7F7FC] placeholder-paragraph focus-within:bg-white header-search-group group flex items-center justify-between border border-solid gap-0 px-3 w-full h-10 rounded-[0.375rem] transition"
                            >
                                <!-- * Icono de Buscador -->
                                <div class="flex items-center gap-2">
                                    <button
                                        type="submit"
                                        class="header-search-submit ml-[-2px] mr-1"
                                    >
                                        <i class="lab lab-search-normal" />
                                    </button>
                                </div>

                                <input
                                    type="search"
                                    v-model="searchItem"
                                    placeholder="Buscar"
                                    class="header-search-field w-full h-full font-normal text-heading focus:outline-none placeholder-paragraph"
                                    ref="searchInput"
                                />
                            </form>
                        </div>

                        <!-- * Precio -->
                        <SelectComponent
                            v-if="
                                select !== $t('label.restaurants') ||
                                !!searchItemCart
                            "
                            ref="dropdown"
                            :title="$t('label.price')"
                            @filter="handlePriceFilter"
                        />
                    </div>
                </form>
            </div>

            <ItemComponent
                v-if="select !== $t('label.restaurants') || !!searchItemCart"
                :isFavorite="false"
                :items="items"
                :type="itemProps.property.type"
                :design="itemProps.property.design"
            />
        </div>
    </section>
</template>

<script setup>
import LoadingComponent from "../../table/components/LoadingComponent.vue";
import statusEnum from "../../../enums/modules/statusEnum";
import { Carousel, Slide, Pagination, Navigation } from "vue3-carousel";
import ItemComponent from "../components/ItemComponent.vue";
import itemDesignEnum from "../../../enums/modules/itemDesignEnum";
import itemTypeEnum from "../../../enums/modules/itemTypeEnum";
import orderTypeEnum from "../../../enums/modules/orderTypeEnum";
import activityEnum from "../../../enums/modules/activityEnum";
import paymentStatusEnum from "../../../enums/modules/paymentStatusEnum";
import SelectComponent from "./SelectComponent.vue";
import RestaurantComponent from "../components/RestaurantComponent.vue";
import { useI18n } from 'vue-i18n';
import { computed, reactive, ref, onMounted, watch } from "vue";
import { useFrontendItemStore, useFrontendSettingStore, useTableDiningOrderStore, useTableCartStore, useTableItemCategoryStore } from '../../../stores/index.js';
import { useRoute, useRouter } from 'vue-router';
import { mapState } from "vuex"

const { t: $t } = useI18n();
const route = useRoute();
const router = useRouter();

const loading = reactive({
    isActive: false,
});

const searchItem = ref("");
const searchItemCart = ref("");
const select = ref($t("label.menus"));
const searchItemCity = ref("");

const menuItems = ref([$t("label.menus"), $t("label.restaurants")]);

const cartCategories = ref([
    {
        id: 0,
        name: "Todos",
        slug: "all-items",
        description: "",
        status: 5,
        thumb: "https://i.imgur.com/Uebx3yc.jpeg",
        cover: "https://i.imgur.com/Uebx3yc.jpeg",
    },
    {
        id: 11,
        name: "Entrantes",
        slug: "beverages",
        description: "",
        status: 5,
        thumb: "https://i.imgur.com/ro11nfM.png",
        cover: "https://i.imgur.com/ro11nfM.png",
    },
    {
        id: 10,
        name: "Principales",
        slug: "side-orders",
        description: "",
        status: 5,
        thumb: "https://i.imgur.com/Uebx3yc.jpeg",
        cover: "https://i.imgur.com/Uebx3yc.jpeg",
    },
    {
        id: 9,
        name: "Postres",
        slug: "zoop-soups",
        description: "",
        status: 5,
        thumb: "https://i.imgur.com/rBo6eoy.png",
        cover: "https://i.imgur.com/rBo6eoy.png",
    },
    {
        id: 8,
        name: "Bebidas",
        slug: "house-special-salads",
        description: "",
        status: 5,
        thumb: "https://i.imgur.com/7exoltl.png",
        cover: "https://i.imgur.com/7exoltl.png",
    },
    {
        id: 7,
        name: "Menu",
        slug: "seafood-entrees",
        description: "",
        status: 5,
        thumb: "https://i.imgur.com/Uebx3yc.jpeg",
        cover: "https://i.imgur.com/Uebx3yc.jpeg",
    },
]);

const settings = reactive({
    itemsToShow: 8,
    wrapAround: false,
    snapAlign: "start",
});

const filterSettings = reactive({
    itemsToShow: 10,
    wrapAround: false,
    snapAlign: "start",
});

const breakpoints = reactive({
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
});

const itemProps = reactive({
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
});

const category = reactive({
    id: 0,
    name: $t("label.all") + " " + $t("label.items"),
});

const frontendItemStore = useFrontendItemStore();
const frontendSettingStore = useFrontendSettingStore();
const tableDiningOrderStore = useTableDiningOrderStore();
const tableCartStore = useTableCartStore();
const tableItemCategoryStore = useTableItemCategoryStore();

const categories = computed(() => tableItemCategoryStore.lists);
const items = computed(() => frontendItemStore.lists);
const setting = computed(() => frontendSettingStore.lists);
const order = computed(() => tableDiningOrderStore.show);
const paymentMethod = computed(() => tableCartStore.paymentMethod);

const dropdown = ref(null);

const search = () => {
    if (
        typeof searchItem.value !== "undefined" &&
        searchItem.value !== ""
    ) {
        router.push({
            name: "table.search",
            query: { s: searchItem.value },
        });
        searchItem.value = "";
    }
};

const searchReset = () => {
    searchItem.value = "";
};

const closeDropdown = () => {
    dropdown.value?.closeSelector();
};

const allCategory = (categoryData) => {
    itemProps.search.item_category_id = "";
    category.id = 0;
    category.name = categoryData.name;
    itemList();
};

const setCategory = (id, slug = null) => {
    itemProps.search.item_category_id = id;
    itemList();
    if (slug !== null) {
        loading.isActive = true;
        tableItemCategoryStore.fetchShow({
                slug: slug,
            })
            .then(() => {
                category.name = tableItemCategoryStore.show.name;
                loading.isActive = false;
            })
            .catch(() => {
                loading.isActive = false;
            });
    }
};

const itemList = () => {
    loading.isActive = true;
    frontendItemStore.fetchLists(itemProps.search)
        .then(() => {
            loading.isActive = false;
        })
        .catch(() => {
            loading.isActive = false;
        });
};

const itemTypeSet = (e) => {
    itemProps.property.type = e;
};

const itemTypeReset = () => {
    itemProps.property.type = null;
};

const handlePriceFilter = (priceRange) => {
    console.log('priceRange', priceRange)
};

onMounted(() => {
    loading.isActive = true;

    itemList();

    tableItemCategoryStore.fetchLists(categoryProps.search)
        .then(() => {
            loading.isActive = false;
        })
        .catch(() => {
            loading.isActive = false;
        });
});

defineOptions({
    name: "TableMenuComponent",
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
    computed: {
        ...mapState({
            lists: (state) => state.userOption.lists,
            cart: (state) => state.userRestaurantName.lists,
            city: (state) => state.userSelectCity.city,
        }),
    },
});
</script>

<style scoped>
@media (min-width: 600px) {
    .p-left {
        padding-left: 4px;
    }

    .p-right {
        padding-right: 4px;
    }
}
</style>
