<template>
    <header class="shadow-xs bg-white ff-header">
        <div class="container height-auto flex flex-col md:flex-row items-center justify-between">
            <div class="w-full flex items-center justify-center md:justify-between lg:gap-4 xl:gap-6 lg:justify-start lg:w-fit">
                <router-link
                    class="hidden md:flex"
                    :to="{
                        name: 'user',
                    }"
                >
                <img class="w-40" :src="setting.theme_logo" alt="logo" />
                </router-link>
            </div>
            <div class="flex items-center w-full mt-0 md:flex-row md:justify-end lg:gap-3">

                <!-- * Selecciona Ciudad Desktop -->
                <div class="hidden md:block w-80">
                    <div class="col-12 px-0">
                        <button
                            v-if="!searchItem"
                            @click.prevent="searchResetCity"
                            class="header-search-field font-normal text-[14px] header-search-group group flex items-center justify-between border border-solid px-2 w-full h-10 rounded-[0.375rem] bg-[#F7F7FC]"
                        >
                            <div>
                                <v-icon
                                    name="io-location-sharp"
                                    class="w-[18px] h-[18px] text-[#EF4444] ml-[1px] mr-1"
                                />
                                <span
                                    class="text-black pr-2 font-medium font-rubik" >Restaurantes</span
                                >
                                <span class="text-paragraph">Buscar</span>
                            </div>
                            <i
                                class="lab lab-close-circle-line lab-font-size-16 lab-font-weight-600 text-[#EF4444]"
                            />
                        </button>
<!--
                        <button
                            v-else-if="!!searchItem"
                            @click.stop="infoModalShow"
                            class="header-search-field font-normal text-[14px] header-search-group group flex items-Central justify-between px-2 w-full h-10 rounded-full bg-[#dae8fd]"
                        >
                            <div>
                                <v-icon
                                    name="gi-knife-fork"
                                    class="w-[18px] h-[18px] text-heading ml-[1px] mr-1"
                                />
                                <span
                                    class="text-primary pr-2 font-medium font-rubik"
                                    >{{ searchItem }}</span
                                >
                                <span class="text-primary font-normal">{{
                                    searchItemCity
                                }}</span>
                            </div>
                            <i
                                class="lab lab-close-circle-line lab-font-size-16 lab-font-weight-600 text-[#EF4444]"
                            />
                        </button> -->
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
                </div>

                <!-- * Dropdown menu: Desktop -->
                <div class="dropdown-group hidden lg:flex cursor-pointer">
                    <button
                        class="dropdown-btn items-center gap-2 flex min-w-32"
                    >
                        <h3 class="text-sm capitalize text-left leading-[17px]">
                            <!-- {{ $t("label.login") }} -->
                            {{ $t("menu.my_account")
                            }}<b class="block font-semibold">{{
                                authInfo.name
                            }}</b>
                        </h3>
                        <i
                            class="lab lab-arrow-down text-xs lab-font-size-14"
                        ></i>
                    </button>
                    <div class="dropdown-list fixed sm:absolute top-[75px] sm:top-12 left-0 z-[60] rounded-xl w-full h-[calc(100vh_-_75px)] overflow-y-auto sm:h-auto sm:w-[360px] p-4 shadow-paper bg-white">
                        <nav>
                            <router-link
                                :to="{ name: 'user.reserves' }"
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
                                :to="{ name: 'user' }"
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
                                :to="{ name: 'user.profile' }"
                                class="paper-link transition w-full flex items-center gap-3.5 py-3 border-b last:border-none border-[#EFF0F6]">
                                <i class="lab lab-profile lab-font-size-17 font-medium"></i>
                                <span class="text-sm leading-6 capitalize">{{ $t("button.profile") }}</span>
                            </router-link>
                             <!-- * Cambiar idioma Desktop -->
                            <div
                                v-if="
                                setting.site_language_switch ===
                                enums.activityEnum.ENABLE"
                                class="">
                                <button class="paper-link transition w-full flex items-center gap-3.5 py-3 border-b last:border-none border-[#EFF0F6] dropdown-btn">
                                    <img
                                        :src="language.image"
                                        alt="flag"
                                        class="w-4 h-4 rounded-full" />
                                    <span class="text-sm leading-6 capitalize">
                                        {{ $t("button." + language.name) }}
                                    </span>
                                </button>
                                <ul
                                    style="position: static; z-index: 80;"
                                    v-if="languages.length > 0"
                                    class="p-2 min-w-[180px] rounded-lg shadow-xl absolute top-12 ltr:right-0 rtl:left-0 z-10 border border-gray-200 bg-white hidden dropdown-list">
                                    <li
                                        class="flex items-center gap-2 py-1.5 px-2.5 rounded-md cursor-pointer hover:bg-gray-100"
                                        @click="changeLanguage(language.id, language.code)"
                                        v-for="language in languages"
                                        :key="language.id">
                                        <img
                                            :src="language.image"
                                            alt="flag"
                                            class="w-4 h-4 rounded-full"
                                        />
                                        <span class="text-sm leading-6 capitalize">{{
                                            $t("button." + language.name)
                                        }}</span>
                                    </li>
                                </ul>
                            </div>
                            <router-link
                                :to="{ name: 'user' }"
                                class="paper-link transition w-full flex items-center gap-3.5 py-3 border-b last:border-none border-[#EFF0F6]">
                                <i class="lab lab-logout lab-font-size-17 font-medium" style="color: red;"></i>
                                <span class="text-sm leading-6 capitalize">{{
                                    $t("button.logout")
                                }}</span>
                            </router-link>

                                        <!-- <router-link
                                        :to="{ name: 'user.profile' }"
                                        class="paper-link transition w-full flex items-Central gap-3.5 py-3 border-b last:border-none border-[#EFF0F6]">
                                            <i class="lab lab-languages lab-font-size-17 font-medium"></i>
                                            <span class="text-sm leading-6 capitalize">{{ $t("label.language")}}</span>
                                        </router-link> -->
                                    </nav>
                                </div>
                            </div>

                <button class="lg:flex items-center justify-center gap-1.5 w-fit rounded-3xl capitalize text-sm font-medium h-8 px-3 transition text-white bg-primary">
                    <span>{{ $t("label.login")}}</span>
                </button>
                <!-- TODO:  -->
                <!-- * Cambiar idioma Desktop -->
                <!-- <div
                    v-if="
                    setting.site_language_switch ===
                    enums.activityEnum.ENABLE"
                    class="hidden lg:block relative dropdown-group w-full sm:w-fit">
                    <button class="flex items-Central justify-Central gap-1.5 w-fit rounded-3xl capitalize text-sm font-medium h-8 px-3 border transition text-heading bg-white border-gray-200 dropdown-btn">
                        <img
                            :src="language.image"
                            alt="flag"
                            class="w-4 h-4 rounded-full" />
                        <span class="whitespace-nowrap">
                            {{ $t("button." + language.name) }}
                        </span>
                    </button>
                    <ul
                        v-if="languages.length > 0"
                        class="p-2 min-w-[180px] rounded-lg shadow-xl absolute top-12 ltr:right-0 rtl:left-0 z-10 border border-gray-200 bg-white hidden dropdown-list">
                        <li
                            class="flex items-Central gap-2 py-1.5 px-2.5 rounded-md cursor-pointer hover:bg-gray-100"
                            @click="changeLanguage(language.id, language.code)"
                            v-for="language in languages"
                            :key="language.id">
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
                </div> -->

                <!-- * Carrito Desktop -->
                <button
                class="webcart hidden lg:flex items-center justify-center gap-1.5 w-fit rounded-3xl capitalize text-sm font-medium h-8 px-3 transition text-white bg-primary"
                :class="{
                        'bg-red': subtotal > 0,
                    }">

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
</template>

<script>
import statusEnum from "../../../../enums/modules/statusEnum";
import activityEnum from "../../../../enums/modules/activityEnum";
import { mapState } from "vuex";
import appService from "../../../../services/appService";
export default {
    name: "OrganismHeader",
    data() {
        return {
            showButtonCity: false,

            showButton: false,

            searchItemCity: "",

            searchItem: "",

            select: this.$t("label.menus"),

            menuItems: [
                this.$t("label.menus"),
                this.$t("label.offers"),
                this.$t("label.restaurants"),
            ],

            showDropdown: false,

            rotateArrow180: false,

            population_and_restaurants: [],

            deferredPrompt: null,
            loading: {
                isActive: false,
            },
            searchItem: "",
            enums: {
                activityEnum: activityEnum,
            },
            languageProps: {
                paginate: 0,
                order_column: "id",
                order_type: "asc",
                status: statusEnum.ACTIVE,
            },
        }
    },
    computed: {
        ...mapState({
            lists: (state) => state.userRestaurantName.lists,
            city: (state) => state.userSelectCity.city,
            selection: (state) => state.userFilter.selection,
        }),

        authInfo: function () {
            return this.$store.getters['auth/authInfo'];
        },
        setting: function () {
            return this.$store.getters["frontendSetting/lists"];
        },
        language: function () {
            return this.$store.getters["frontendLanguage/show"];
        },
        languages: function () {
            return this.$store.getters["frontendLanguage/lists"];
        },
        subtotal: function () {
            return this.$store.getters["tableCart/subtotal"];
        },
    },
    mounted() {
        this.loading.isActive = true;

        this.$store
            .dispatch("frontendSetting/lists")
            .then((res) => {
                // ! No esta funcionando como debería
                // console.log(res.data);
                this.defaultLanguage = res.data.data.site_default_language;
                const globalState = this.$store.getters["globalState/lists"];

                if (globalState.language_id > 0) {
                    this.defaultLanguage = globalState.language_id;
                }

                this.$store
                    .dispatch("frontendLanguage/lists", this.languageProps)
                    .then()
                    .catch();

                this.$store
                    .dispatch("frontendLanguage/show", this.defaultLanguage)
                    .then((res) => {
                        // console.log(res);
                        this.$i18n.locale = res.data.data.code;
                        this.$store.dispatch("globalState/init", {
                            language_code: res.data.data.code,
                        });
                    })
                    .catch();

                window.setTimeout(() => {
                    this.$store
                        .dispatch(
                            "tableDiningTable/show",
                            this.$route.params.slug
                        )
                        .then((res) => {
                            this.$store.dispatch(
                                "tableCart/initTable",
                                res.data.data
                            );
                        })
                        .catch((err) => {});
                }, 300);

                this.loading.isActive = false;
            })
            .catch((err) => {
                this.loading.isActive = false;
            });
    },

    methods: {
        exitRestaurant: function () {
            this.$store.commit("userRestaurantName/resetLists");

            this.infoModalHide();
        },

        infoModalShow: function () {
            const modalTarget = this.$refs.modalCancel;
            modalTarget?.classList?.add("active");
            document.body.style.overflowY = "hidden";
        },

        infoModalHide: function () {
            const modalDiv = this.$refs.modalCancel;
            modalDiv?.classList?.remove("active");
            document.body.style.overflowY = "auto";
        },

        sendFilter() {
            this.$store.dispatch("userFilter/save", this.select);
        },

        closeDropdown() {
            // Accede al método 'toggleDropdown' del componente hijo a través de la referencia 'dropdown'
            this.$refs.dropdown.closeSelector();
        },

        toggleDropdown() {
            this.showDropdown = !this.showDropdown;
            // this.lugarEspecifico = true;
            // if (this.showDropdown) {
            //     this.list();
            // }
            this.$nextTick(() => {
                if (this.showDropdown) {
                    this.$refs.searchInput.focus();
                }
            });

            setTimeout(() => {
                this.rotateArrow180 = !this.rotateArrow180;
            }, 100);
        },

        changeLanguage: function (id, code) {
            this.defaultLanguage = id;
            this.$store
                .dispatch("globalState/set", {
                    language_id: id,
                    language_code: code,
                })
                .then((res) => {
                    this.$store
                        .dispatch("frontendLanguage/show", id)
                        .then((res) => {
                            this.$i18n.locale = res.data.data.code;
                        })
                        .catch();
                })
                .catch();
        },

        currencyFormat(amount, decimal, currency, position) {
            return appService.currencyFormat(
                amount,
                decimal,
                currency,
                position
            );
        },
        search: function () {
            this.$store.dispatch("userFilter/save", this.select);

            if (
                typeof this.searchItem !== "undefined" &&
                this.searchItem !== ""
            ) {
                this.$router.push({
                    name: "table.search",
                    query: { s: this.searchItem },
                });
                this.searchItem = "";
            }
        },

        searchReset: function () {
            this.$store.commit("userRestaurantName/resetLists");
            this.searchItem = "";
        },

        searchResetCity: function () {
            // this.$store.commit("userSelectCity/resetLists");
            // this.searchItemCity = "";

            this.$store.commit("userRestaurantName/resetLists");
            this.searchItem = "";

            this.$store.commit("userSelectCity/openModalCity");
        },

        DownloadApp: function (id) {
            appService
                .downloadAppConfirmation()
                .then((res) => this.installPWA())
                .catch(() => {
                    return false;
                });
        },

        installPWA() {
            if (
                "serviceWorker" in navigator &&
                "BeforeInstallPromptEvent" in window
            ) {
                navigator.serviceWorker
                    .register("sw.js")
                    .then(() => {
                        if (this.deferredPrompt) {
                            // Instala la PWA sin mostrar el cuadro de diálogo
                            this.deferredPrompt.prompt();
                            this.deferredPrompt.userChoice.then(
                                (choiceResult) => {
                                    if (choiceResult.outcome === "accepted") {
                                        console.log(
                                            "PWA instalada correctamente."
                                        );
                                    } else {
                                        console.log(
                                            "El usuario rechazó la instalación de la PWA."
                                        );
                                    }
                                    this.deferredPrompt = null;
                                }
                            );
                        }
                    })
                    .catch((error) => {
                        console.error(
                            "Error al registrar el Service Worker:",
                            error
                        );
                    });
            }
        },
    },
}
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
