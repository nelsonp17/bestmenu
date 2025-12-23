<template>
    <LoadingComponent :props="loading" />

    <header class="shadow-xs bg-white ff-header">
        <div
            class="container height-auto flex flex-col md:flex-row items-center justify-between"
        >
            <div
                class="w-full flex items-center justify-center md:justify-between lg:gap-4 xl:gap-6 lg:justify-start lg:w-fit"
            >
                <router-link
                    class="hidden md:flex"
                    :to="{
                        name: 'table.menu.table',
                        // params: { slug: this.$route.params.slug },
                    }"
                >
                    <img class="w-40" :src="setting.theme_logo" alt="logo" />
                </router-link>
            </div>

            <div
                class="flex items-center w-full mt-0 md:flex-row md:justify-end lg:gap-3"
            >
                <!-- * Selecciona Ciudad Desktop -->
                <div class="lg:flex lg:justify-center lg:w-full">
                    <div class="hidden md:block w-80">
                        <div class="col-12 px-0">
                            <button
                                v-if="!searchItem"
                                @click.prevent="searchResetCity"
                                class="header-search-field font-normal text-[14px] header-search-group group flex items-center justify-between border border-solid px-2 w-full h-10 rounded-full bg-[#F7F7FC]"
                            >
                                <div>
                                    <v-icon
                                        name="io-location-sharp"
                                        class="w-[18px] h-[18px] text-[#EF4444] ml-[1px] mr-1"
                                    />
                                    <span
                                        class="text-heading pr-2 font-medium font-rubik"
                                        >{{ selection }}</span
                                    >
                                    <span class="text-paragraph">{{ city }}</span>
                                </div>
                                <i
                                    class="lab lab-close-circle-line lab-font-size-16 lab-font-weight-600 text-[#EF4444]"
                                />
                            </button>
                            <button
                                v-else-if="!!searchItem"
                                @click.stop="infoModalShow"
                                class="header-search-field font-normal text-[14px] header-search-group group flex items-center justify-between px-2 w-full h-10 rounded-full bg-[#dae8fd]"
                            >
                                <div>
                                    <v-icon
                                        name="gi-knife-fork"
                                        class="w-[18px] h-[18px] text-heading ml-[1px] mr-1"
                                    />
                                    <span
                                        class="text-heading pr-2 font-medium font-rubik"
                                        >{{ searchItem }}</span
                                    >
                                    <span class="text-heading font-normal">{{
                                        searchItemCity
                                    }}</span>
                                </div>
                                <i
                                    class="lab lab-close-circle-line lab-font-size-16 lab-font-weight-600 text-[#EF4444]"
                                />
                            </button>
                        </div>
                    </div>
                </div>

                <!-- * Filtros Mobile -->
                <div class="block md:hidden w-full">
                    <!-- * Selecciona Restaurante Mobile -->
                    <div v-if="false" class="col-12 px-1">
                        <div class="form-col-12 p-0">
                            <!-- @submit.prevent="search" -->
                            <form
                                class="header-search-group group flex items-center justify-between border border-solid gap-0 px-2 w-full h-10 rounded-[0.375rem] transition bg-[#F7F7FC] focus-within:bg-white focus-within:border-primary"
                            >
                                <div class="flex items-center gap-2">
                                    <button
                                        type="submit"
                                        class="header-search-submit ml-[1px] mr-1"
                                    >
                                        <v-icon
                                            name="io-location-sharp"
                                            class="w-[18px] h-[18px] text-[#EF4444]"
                                        />
                                    </button>
                                    <!-- <span
                                                    class="text-paragraph header-search-field w-full h-full text-sm placeholder-paragraph font-normal mb-[2px]"
                                                    >{{
                                                        $t(
                                                            "button.select_city_or_restaurant"
                                                        )
                                                    }}</span
                                                > -->
                                </div>

                                <input
                                    type="search"
                                    v-model="searchItem"
                                    placeholder="Elige ciudad"
                                    class="header-search-field w-full h-full font-normal text-heading focus:outline-none placeholder-paragraph"
                                    ref="searchInput"
                                    disabled
                                />

                                <!-- * Eliminar Restaurante Elegido -->
                                <button
                                    v-if="showButton"
                                    type="button"
                                    @click.prevent="searchReset"
                                    class="header-search-button transition"
                                >
                                    <i
                                        class="lab lab-close-circle-line lab-font-size-16 lab-font-weight-600 text-[#EF4444]"
                                    ></i>
                                </button>

                                <!-- * Lector QR Mobile -->
                                <!-- <button
                                    @click="toggleDropdown"
                                    class="header-search-submit mb-[1px] ml-0 mr-0 lg:hidden"
                                >
                                    <v-icon
                                        name="bi-qr-code-scan"
                                        class="w-[20px] h-[20px]"
                                    />
                                </button> -->

                                <!-- <button
                                                @click="toggleDropdown"
                                                class="p-3"
                                            >
                                                <span
                                                    class="icon arrow-downward"
                                                    :class="{
                                                        'rotate-180':
                                                            rotateArrow180,
                                                    }"
                                                ></span>
                                            </button> -->
                            </form>
                        </div>

                        <!-- <div class="form-col-12">
                                        <h3
                                            class="text-[#1f1f39] font-medium text-Central"
                                        >
                                            <i
                                                class="lab lab-send-2 text-primary"
                                            />
                                            {{ $t("button.current_location") }}
                                        </h3>
                                    </div>

                                    <div class="form-col-12">
                                        <button
                                            @click="toggleDropdown"
                                            class="w-full bg-primary h-10 rounded-full text-white font-medium"
                                        >
                                            {{ $t("button.apply") }}
                                        </button>
                                    </div> -->
                    </div>

                    <!-- * Selecciona Ciudad Mobile -->
                    <div class="col-12 px-0">
                        <button
                            v-if="!searchItem"
                            @click.prevent="searchResetCity"
                            class="header-search-field font-normal text-[14px] header-search-group group flex items-center justify-between px-2 w-full h-10 rounded-full bg-[#F7F7FC]"
                        >
                            <div>
                                <v-icon
                                    name="io-location-sharp"
                                    class="w-[18px] h-[18px] text-[#EF4444] ml-[1px] mr-1"
                                />
                                <!-- <span
                                        class="text-heading font-sans-serif pr-2"
                                        >{{ selection }}</span
                                    > -->
                                <span
                                    class="text-heading pr-2 font-medium font-rubik"
                                    >{{ selection }}</span
                                >
                                <span class="text-paragraph">{{ city }}</span>
                            </div>
                            <i
                                class="lab lab-close-circle-line lab-font-size-16 lab-font-weight-600 text-[#EF4444]"
                            />
                        </button>

                        <button
                            v-else-if="!!searchItem"
                            @click.stop="infoModalShow"
                            class="header-search-field font-normal text-[14px] header-search-group group flex items-center justify-between px-2 w-full h-10 rounded-full bg-[#dae8fd]"
                        >
                            <div>
                                <v-icon
                                    name="gi-knife-fork"
                                    class="w-[18px] h-[18px] text-heading ml-[1px] mr-1"
                                />
                                <span
                                    class="text-heading pr-2 font-medium font-rubik"
                                    >{{ searchItem }}</span
                                >
                                <span class="text-heading font-normal">{{
                                    searchItemCity
                                }}</span>
                            </div>
                            <i
                                class="lab lab-close-circle-line lab-font-size-16 lab-font-weight-600 text-[#EF4444]"
                            />
                        </button>
                    </div>
                </div>

                <!-- * Iniciar sesión Desktop -->
                <div class="dropdown-group hidden lg:flex cursor-pointer">
                    <button
                        class="dropdown-btn items-center gap-2 flex min-w-32"
                    >
                        <img
                            class="flex-shrink-0 w-8 h-8 object-cover rounded-lg"
                            :src="authInfo.image"
                            alt="avatar"
                        />
                        <h3 class="text-sm capitalize text-left leading-[17px]">
                            <!-- {{ $t("label.login") }} -->
                            {{ $t("label.hello")
                            }}<b class="block font-semibold">{{
                                authInfo.name
                            }}</b>
                        </h3>
                        <i
                            class="lab lab-arrow-down text-xs lab-font-size-14"
                        ></i>
                    </button>

                    <!-- * Modal de títulos -->
                    <div
                        class="dropdown-list fixed sm:absolute top-[75px] sm:top-12 left-0 z-[60] rounded-xl w-full h-[calc(100vh_-_75px)] overflow-y-auto sm:h-auto sm:w-[360px] p-4 shadow-paper bg-white"
                    >
                        <nav>
                            <!-- * Menu -->
                            <!-- <router-link
                                :to="{ name: 'table.menu.table' }"
                                class="paper-link transition w-full flex items-Central gap-3.5 py-3 border-b last:border-none border-[#EFF0F6]"
                            >
                                <i
                                    class="lab lab-menu-2 lab-font-size-17"
                                ></i>
                                <span class="text-sm leading-6 capitalize">{{
                                    $t("button.menu")
                                }}</span>
                            </router-link> -->

                            <!-- * Reservas -->
                            <router-link
                                :to="{ name: 'reserves' }"
                                class="paper-link transition w-full flex items-center gap-3.5 py-3 border-b last:border-none border-[#EFF0F6]"
                            >
                                <i
                                    class="lab lab-calendar-line lab-font-size-17"
                                ></i>
                                <span class="text-sm leading-6 capitalize">{{
                                    $t("button.reservations")
                                }}</span>
                            </router-link>

                            <!-- * Favoritos -->
                            <router-link
                                :to="{ name: 'favorites' }"
                                class="paper-link transition w-full flex items-center gap-3.5 py-3 border-b last:border-none border-[#EFF0F6]"
                            >
                                <v-icon
                                    name="oi-heart"
                                    class="text-17 stroke-[0.05px]"
                                />
                                <span class="text-sm leading-6 capitalize">{{
                                    $t("button.favorites")
                                }}</span>
                            </router-link>

                            <!-- * Perfil -->
                            <router-link
                                :to="{ name: 'profile' }"
                                class="paper-link transition w-full flex items-center gap-3.5 py-3 border-b last:border-none border-[#EFF0F6]"
                            >
                                <i
                                    class="lab lab-profile lab-font-size-17 font-medium"
                                ></i>
                                <span class="text-sm leading-6 capitalize">{{
                                    $t("button.profile")
                                }}</span>
                            </router-link>

                            <!-- <button
                                @click="logout()"
                                class="paper-link transition w-full flex items-Central gap-3.5 py-3 border-b last:border-none border-[#EFF0F6]"
                            >
                                <i class="lab lab-logout lab-font-size-17"></i>
                                <span class="text-sm leading-6 capitalize">{{
                                    $t("button.logout")
                                }}</span>
                            </button> -->
                        </nav>
                    </div>
                </div>

                <!-- * Cambiar idioma Desktop -->
                <div
                    v-if="
                        setting.site_language_switch ===
                        enums.activityEnum.ENABLE
                    "
                    class="hidden lg:block relative dropdown-group w-full sm:w-fit"
                >
                    <button
                        class="flex items-center justify-center gap-1.5 w-fit rounded-3xl capitalize text-sm font-medium h-8 px-3 border transition text-heading bg-white border-gray-200 dropdown-btn"
                    >
                        <img
                            :src="language.image"
                            alt="flag"
                            class="w-4 h-4 rounded-full"
                        />
                        <span class="whitespace-nowrap">
                            {{ $t("button." + language.name) }}
                            <!-- {{ $t(`button.${language.name}`) }} -->
                        </span>
                    </button>
                    <ul
                        v-if="languages.length > 0"
                        class="p-2 min-w-[180px] rounded-lg shadow-xl absolute top-12 ltr:right-0 rtl:left-0 z-10 border border-gray-200 bg-white hidden dropdown-list"
                    >
                        <li
                            class="flex items-center gap-2 py-1.5 px-2.5 rounded-md cursor-pointer hover:bg-gray-100"
                            @click="changeLanguage(language.id, language.code)"
                            v-for="language in languages"
                            :key="language.id"
                        >
                            <img
                                :src="language.image"
                                alt="flag"
                                class="w-4 h-4 rounded-full"
                            />
                            <span class="text-heading capitalize text-sm">{{
                                $t("button." + language.name)
                            }}</span>
                        </li>
                    </ul>
                </div>

                <!-- * Carrito Desktop -->
                <button
                    class="webcart hidden lg:flex items-center justify-center gap-1.5 w-fit rounded-3xl capitalize text-sm font-medium h-8 px-3 transition text-white bg-primary"
                    :class="{
                        'bg-red': subtotal > 0,
                    }"
                >
                    <i class="fa-solid fa-bag-shopping text-sm"></i>
                    <span class="whitespace-nowrap">
                        {{
                            currencyFormat(
                                subtotal,
                                setting.site_digit_after_decimal_point,
                                setting.site_default_currency_symbol,
                                setting.site_currency_position
                            )
                        }}
                    </span>
                </button>
            </div>
        </div>
    </header>

    <!-- * Modal de salida de restaurante -->
    <div
        id="modal-cancel"
        ref="modalCancel"
        class="modal flex items-center justify-center"
    >
        <div
            class="modal-cancel-div bg-white flex items-center justify-center rounded-lg"
        >
            <div class="flex flex-col gap-y-2">
                <div class="flex flex-col items-center justify-center">
                    <div
                        class="flex swal2-icon swal2-warning swal2-animate-warning-icon text-red-400"
                        style="color: #fb4e4e; border-color: #fb4e4e"
                    ></div>
                    <h1 class="text-2xl font-semibold text-center">
                        Estas seguro de que quieres salir del restaurante
                    </h1>
                </div>
                <div class="flex items-center justify-center gap-32 mb-4 mt-5">
                    <button
                        @click.prevent="exitRestaurant"
                        class="p-1 px-6 rounded text-lg font-semibold bg-[#696CFF] transition-transform duration-200 hover:scale-110 text-white"
                    >
                        {{ $t("label.yes") }}
                    </button>
                    <button
                        @click.stop="infoModalHide"
                        class="p-1 px-6 rounded text-lg font-semibold bg-[#8592A3] transition-transform duration-200 hover:scale-110 text-white"
                    >
                        {{ $t("label.no") }}
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import statusEnum from "../../../enums/modules/statusEnum";
import appService from "../../../services/appService";
import LoadingComponent from "../../frontend/components/LoadingComponent.vue";
import activityEnum from "../../../enums/modules/activityEnum";
import { ref, computed, onMounted, reactive, nextTick, watch } from 'vue';
import { useI18n } from 'vue-i18n';
import { useAuthStore, useFrontendSettingStore, useFrontendLanguageStore, useTableCartStore, useGlobalStateStore, useUserRestaurantNameStore, useUserSelectCityStore, useUserOptionStore } from "../../../stores";

const authStore = useAuthStore();
const frontendSettingStore = useFrontendSettingStore();
const frontendLanguageStore = useFrontendLanguageStore();
const tableCartStore = useTableCartStore();
const globalStateStore = useGlobalStateStore();
const userRestaurantNameStore = useUserRestaurantNameStore();
const userSelectCityStore = useUserSelectCityStore();
const userOptionStore = useUserOptionStore();

const { t: $t } = useI18n();

const showButtonCity = ref(false);
const showButton = ref(false);
const searchItemCity = ref("");
const searchItem = ref("");
const select = ref($t("label.menus"));
const menuItems = ref([
    $t("label.menus"),
    $t("label.offers"),
    $t("label.restaurants"),
]);
const showDropdown = ref(false);
const rotateArrow180 = ref(false);
const population_and_restaurants = ref([]);
const loading = reactive({
    isActive: false,
});
const enums = reactive({
    activityEnum: activityEnum,
});
const languageProps = reactive({
    paginate: 0,
    order_column: "id",
    order_type: "asc",
    status: statusEnum.ACTIVE,
});
const modalCancel = ref(null);

const lists = computed(() => userRestaurantNameStore.lists);
const city = computed(() => userSelectCityStore.city);
const selection = computed(() => userOptionStore.selection);
const authInfo = computed(() => authStore.getAuthInfo);
const setting = computed(() => frontendSettingStore.lists);
const language = computed(() => frontendLanguageStore.show);
const languages = computed(() => frontendLanguageStore.lists);
const subtotal = computed(() => tableCartStore.subtotal);

watch(searchItem, (newValue) => {
    showButton.value = newValue;
});

watch(searchItemCity, (newValue) => {
    showButtonCity.value = newValue;
});

watch(lists, (newFilter) => {
    if (newFilter.length > 25) {
        searchItem.value = newFilter.substring(0, 25);
    } else {
        searchItem.value = newFilter;
    }
});

watch(city, (newCity) => {
    if (newCity.length > 25) {
        searchItemCity.value = newCity.substring(0, 25);
    } else {
        searchItemCity.value = newCity;
    }
});

watch(() => $t("label.menus"), () => {
    menuItems.value = [
        $t("label.menus"),
        $t("label.offers"),
        $t("label.restaurants"),
    ];
});

watch(select, () => {
    sendFilter();
});

onMounted(async () => {
    loading.isActive = true;

    try {
        const res = await frontendSettingStore.fetchLists();
        // ! No esta funcionando como debería
        // console.log(res.data);
        let defaultLanguage = res.data.data.site_default_language;
        const globalState = globalStateStore.lists;

        if (globalState.language_id > 0) {
            defaultLanguage = globalState.language_id;
        }

        await frontendLanguageStore.fetchLists(languageProps);

        const languageRes = await frontendLanguageStore.fetchShow(defaultLanguage);
        // console.log(languageRes);
        $i18n.locale = languageRes.data.data.code;
        await globalStateStore.init({
            language_code: languageRes.data.data.code,
        });

        // window.setTimeout(() => {
        //     this.$store
        //         .dispatch(
        //             "tableDiningTable/show",
        //             this.$route.params.slug
        //         )
        //         .then((res) => {
        //             this.$store.dispatch(
        //                 "tableCart/initTable",
        //                 res.data.data
        //             );
        //         })
        //         .catch((err) => {});
        // }, 300);

        loading.isActive = false;
    } catch (err) {
        loading.isActive = false;
        console.error(err);
    }
});

const exitRestaurant = () => {
    userRestaurantNameStore.resetLists();

    infoModalHide();
    this.$router.push({ name: "restaurants" });
};

const infoModalShow = () => {
    const modalTarget = modalCancel.value;
    modalTarget?.classList?.add("active");
    document.body.style.overflowY = "hidden";
};

const infoModalHide = () => {
    const modalDiv = modalCancel.value;
    modalDiv?.classList?.remove("active");
    document.body.style.overflowY = "auto";
};

const sendFilter = () => {
    userOptionStore.save(select.value);
};

const closeDropdown = () => {
    // Accede al método 'toggleDropdown' del componente hijo a través de la referencia 'dropdown'
    this.$refs.dropdown.closeSelector();
};

const toggleDropdown = () => {
    showDropdown.value = !showDropdown.value;
    // this.lugarEspecifico = true;
    // if (this.showDropdown) {
    //     this.list();
    // }
    nextTick(() => {
        if (showDropdown.value) {
            this.$refs.searchInput.focus();
        }
    });

    setTimeout(() => {
        rotateArrow180.value = !rotateArrow180.value;
    }, 100);
};

const changeLanguage = async (id, code) => {
    let defaultLanguage = id;
    try {
        await globalStateStore.set({
            language_id: id,
            language_code: code,
        });
        const res = await frontendLanguageStore.fetchShow(id);
        $i18n.locale = res.data.data.code;
    } catch (err) {
        console.error(err);
    }
};

const currencyFormat = (amount, decimal, currency, position) => {
    return appService.currencyFormat(
        amount,
        decimal,
        currency,
        position
    );
};
const search = () => {
    userOptionStore.save(select.value);

    if (
        typeof searchItem.value !== "undefined" &&
        searchItem.value !== ""
    ) {
        this.$router.push({
            name: "table.search",
            query: { s: searchItem.value },
        });
        searchItem.value = "";
    }
};

const searchReset = () => {
    userRestaurantNameStore.resetLists();
    searchItem.value = "";
};

const searchResetCity = () => {
    this.$router.push("/main");

    userRestaurantNameStore.resetLists();
    searchItem.value = "";

    userSelectCityStore.openModalCity();
};

</script>

<style scoped>
.bg-red {
    background-color: #ef4444;
}

.font-sans-serif {
    font-family: "Public Sans", sans-serif;
}

@media (max-width: 1024px) {
    .height-auto {
        height: auto;
    }
}
</style>
