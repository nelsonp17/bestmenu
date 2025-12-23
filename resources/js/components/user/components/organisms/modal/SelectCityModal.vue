<template>
    <!-- * Modal -->
    <div
        id="select-city-modal"
        ref="itemInfoModal"
        class="modal ff-modal absolute top-0"
        style="z-index: 100"
    >
        <div
            class="bg-white min-h-[100vh] lg:flex lg:flex-col lg:justify-between"
        >
            <div>
                <div class="modal-header flex justify-center">
                    <!-- <h3 class="modal-title text-base font-medium">Buscar</h3> -->
                    <div class="flex items-center justify-between px-[10px] w-80 md:w-4/6 lg:w-1/2">
                            <img
                                class="w-36 md:w-60"
                                :src="'/images/theme-logo.png'"
                                alt="logo"
                            />
                        <!-- <span class="hidden cursor-pointer text-heading">{{ $t("button.login") }}</span> -->

                        <button class="bg-primary px-2 py-2 rounded-full text-white text-xs md:px-4 md:py-2 md:text-sm">{{ $t("button.login") }}</button>
                    </div>
                </div>

                <div class="md:flex md:justify-center">
                    <div
                        class="modal-body px-[10px] py-3 md:w-4/6 lg:w-1/2"
                    >
                        <form
                            class="flex flex-col items-center"
                            @submit.prevent="enter"
                        >
                            <div class="w-80 px-[10px] md:w-full">
                                <div class="mb-4 w-full flex justify-left">
                                    <h3
                                        class="modal-title text-base font-medium"
                                    >
                                        Elige Opción
                                    </h3>
                                </div>
                                <!-- * Tarjetas -->
                                <div class="mb-5">
                                    <div class="flex gap-8">
                                        <!-- * Menus -->
                                        <div
                                            :class="{
                                                'border-b-2 border-b-primary background text-heading':
                                                    select ===
                                                    $t('label.menus'),
                                            }"
                                            class="shadow border-b-2 border-transparent rounded-lg bg-[#F7F7FC] w-40 flex flex-col items-center justify-center cursor-pointer h-20 md:w-56 md:h-28 lg:w-80 lg:h-40"
                                            @click="selected($t('label.menus'))"
                                        >
                                            <i
                                                class="lab lab-reserve-line my-2"
                                            />
                                            <span class="text-sm font-normal"
                                                >Menus</span
                                            >
                                        </div>
                                        <!-- * Restaurantes -->
                                        <div
                                            :class="{
                                                'border-b-2 border-b-primary background text-heading':
                                                    select ===
                                                    $t('label.restaurants'),
                                            }"
                                            class="shadow border-b-2 border-transparent rounded-lg bg-[#F7F7FC] w-40 h-20 flex flex-col items-center justify-center cursor-pointer md:w-56 md:h-28 lg:w-80 lg:h-40"
                                            @click="
                                                selected(
                                                    $t('label.restaurants')
                                                )
                                            "
                                        >
                                            <i
                                                class="lab lab-dining-table my-2"
                                            />
                                            <span class="text-sm font-normal"
                                                >Restaurantes</span
                                            >
                                        </div>
                                    </div>
                                    <!-- Mensaje de error option -->
                                    <div class="w-full h-6 mt-1">
                                        <span
                                            v-if="errorOption"
                                            class="text-red-500"
                                        >
                                            * Es obligatorio seleccionar una
                                            opción.
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="w-80 px-[10px] md:w-full">
                                <div class="form-col-12 p-0 mb-5">
                                    <div class="mb-4 w-full flex justify-left">
                                        <h3
                                            class="modal-title text-base font-medium"
                                        >
                                            Elige ciudad
                                        </h3>
                                    </div>
                                    <div
                                        class="header-search-group group flex items-center justify-between border border-solid gap-0 px-2 w-full h-10 rounded-[0.375rem] transition bg-[#F7F7FC] focus-within:bg-white focus-within:border-primary"
                                    >
                                        <button
                                            type="submit"
                                            class="header-search-submit ml-0 mr-1"
                                        >
                                            <v-icon
                                                name="io-location-sharp"
                                                class="w-[18px] h-[18px] text-[#EF4444]"
                                            />
                                        </button>
                                        <input
                                            type="search"
                                            v-model="city"
                                            placeholder=""
                                            class="header-search-field w-full h-full font-normal text-paragraph focus:outline-none placeholder-paragraph"
                                            ref="searchInput"
                                        />
                                    </div>
                                    <!-- Mensaje de error city -->
                                    <div class="w-full h-6 mt-1">
                                        <span
                                            v-if="errorCity"
                                            class="text-red-500"
                                        >
                                            * Es obligatorio este campo.
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <!-- * Botones -->
                            <div class="w-80 px-[10px] md:w-full">
                                <div class="form-col-12 p-0">
                                    <div class="flex flex-wrap gap-3">
                                        <button
                                            type="submit"
                                            class="db-btn py-2 text-white bg-primary"
                                        >
                                            <i class="lab lab-save"></i>
                                            <span>Entrar</span>
                                        </button>
                                        <button
                                            v-if="!firstTime"
                                            type="button"
                                            class="modal-btn-outline modal-close"
                                            @click="infoModalHide"
                                        >
                                            <i class="lab lab-close"></i>
                                            <span>{{
                                                $t("button.close")
                                            }}</span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- <div class="modal-footer bg-primary">
                <h1 class="w-full text-black border-b-[1px] border-b-[#E2E8F0]">hola soy un footer</h1>
            </div> -->

        </div>
    </div>
</template>

<script>

import { mapState } from "vuex";

export default {
    name: "SelectCityModal",
    data() {
        return {
            initialSelect: null,
            initialCity: "",

            errorOption: false,
            errorCity: false,

            select: null,

            firstTime: true,

            city: "",
        };
    },
    mounted() {
        this.infoModalShow();
    },

    computed: {
        ...mapState({
            modalCity: (state) => state.userSelectCity.modalCity,
        }),
    },

    watch: {
        modalCity(newValue, oldValue) {
            console.log(newValue);
            if (newValue) {
                this.infoModalShow();
                this.firstTime = false;
            }
        },
    },

    methods: {
        selected: function (select) {
            this.select = select;
        },

        enter: function () {
            console.log("entrar");

            if (this.select) {
                this.initialSelect = this.select;
            }

            if (this.city) {
                this.initialCity = this.city;
            }

            if (this.select && this.city) {
                this.errorOption = false;
                this.errorCity = false;
                this.infoModalHide();
            } else {
                this.errorOption = !this.select;
                this.errorCity = !this.city;
                return;
            }

            this.$store.dispatch("userSelectCity/save", this.city);

            this.$store.dispatch("userFilter/save", this.select);

            this.$store.dispatch("userFilter/saveSelection", this.select);
        },

        infoModalShow: function () {
            const modalTarget = this.$refs.itemInfoModal;
            modalTarget?.classList?.add("active");
            document.body.style.overflowY = "hidden";
        },

        infoModalHide: function () {
            const modalDiv = this.$refs.itemInfoModal;
            modalDiv?.classList?.remove("active");
            document.body.style.overflowY = "auto";

            this.$store.commit("userSelectCity/closeModalCity");

            setTimeout(() => {
                this.select = this.initialSelect;
                this.city = this.initialCity;
            }, 1000);
        },
    },
};
</script>

<style scoped>
.background {
    background-color: #dae8fd;
}
</style>
