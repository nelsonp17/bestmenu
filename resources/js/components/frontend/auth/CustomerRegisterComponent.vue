<template>
    <form @submit.prevent="register">
        <div class="form-row">
            <!-- * Nombre fiscal -->
            <div class="form-col-12 sm:form-col-6">
                <label for="name" class="text-sm capitalize mb-1 text-heading">
                    <!-- {{ $t("label.fiscal_name") }} -->
                    Nombre
                </label>
                <input
                    v-model="form.name"
                    v-bind:class="errors.name ? 'invalid' : ''"
                    type="text"
                    id="name"
                    class="db-field-control"
                />
                <small class="db-field-alert" v-if="errors.name">{{
                    errors.name[0]
                }}</small>
                <ErrorMessage
                 class="text-red-600" name="name"></ErrorMessage>
            </div>

            <!-- * NIF  -->
            <div class="form-col-12 sm:form-col-6">
                <label for="nif" class="text-sm mb-1 text-heading">
                    <!-- {{ $t("label.nif") }} -->
                    DNI o NIF
                </label>
                <input
                    v-model="form.nif"
                    v-bind:class="errors.nif ? 'invalid' : ''"
                    type="text"
                    id="nif"
                    class="db-field-control"
                />
                <small class="db-field-alert" v-if="errors.nif">{{
                    errors.nif[0]
                }}</small>
            </div>

            <!-- * Direccion -->
            <div class="form-col-12 sm:form-col-12">
                <label
                    for="address"
                    class="text-sm capitalize mb-1 text-heading"
                    >{{ $t("label.address") }}</label
                >
                <input
                    v-model="form.address"
                    v-bind:class="errors.address ? 'invalid' : ''"
                    type="text"
                    id="address"
                    class="db-field-control"
                />
                <small class="db-field-alert" v-if="errors.address">{{
                    errors.address[0]
                }}</small>
            </div>

            <!-- * País -->
            <div class="form-col-12 sm:form-col-6">
                <label for="country" class="text-sm mb-1 text-heading">{{
                    $t("label.country")
                }}</label>
                <!-- <input
                    v-model="form.country"
                    v-bind:class="errors.country ? 'invalid' : ''"
                    type="text"
                    id="country"
                    class="db-field-control"
                /> -->
                <Select
                    class="db-field-control"
                    id="country"
                    v-bind:class="errors.country ? 'invalid' : ''"
                    v-model="form.country"
                    :options="countries"
                    placeholder="--"
                    :showClear="true"
                />
                <small class="db-field-alert" v-if="errors.country">{{
                    errors.country[0]
                }}</small>
            </div>

            <!-- * Provincia -->
            <div class="form-col-12 sm:form-col-6">
                <label
                    for="province"
                    class="text-sm capitalize mb-1 text-heading"
                    >{{ $t("label.province") }}</label
                >
                <!-- <input
                    v-model="form.province"
                    v-bind:class="errors.province ? 'invalid' : ''"
                    type="text"
                    id="province"
                    class="db-field-control"
                /> -->
                <Select
                    class="db-field-control"
                    id="province"
                    v-bind:class="errors.province ? 'invalid' : ''"
                    v-model="form.province"
                    :options="provinces"
                    placeholder="--"
                    :showClear="true"
                />
                <small class="db-field-alert" v-if="errors.province">{{
                    errors.province[0]
                }}</small>
            </div>

            <!-- * Población -->
            <div class="form-col-12 sm:form-col-6">
                <label
                    for="population"
                    class="text-sm capitalize mb-1 text-heading"
                    >{{ $t("label.population") }}</label
                >
                <!-- <input
                    v-model="form.population"
                    v-bind:class="errors.population ? 'invalid' : ''"
                    type="text"
                    id="population"
                    class="db-field-control"
                /> -->
                <Select
                    class="db-field-control"
                    id="population"
                    v-bind:class="errors.population ? 'invalid' : ''"
                    v-model="form.population"
                    :options="populations"
                    placeholder="--"
                    :showClear="true"
                />
                <small class="db-field-alert" v-if="errors.population">{{
                    errors.population[0]
                }}</small>
            </div>

            <!-- * Código postal -->
            <div class="form-col-12 sm:form-col-6">
                <label
                    for="zip_code"
                    class="text-sm capitalize mb-1 text-heading"
                    >{{ $t("label.zip_code") }}</label
                >
                <input
                    v-model="form.zip_code"
                    v-bind:class="errors.zip_code ? 'invalid' : ''"
                    type="text"
                    id="zip_code"
                    class="db-field-control"
                />
                <small class="db-field-alert" v-if="errors.zip_code">{{
                    errors.zip_code[0]
                }}</small>
            </div>

            <!-- * Email -->
            <div class="form-col-12 sm:form-col-12">
                <label class="text-sm capitalize mb-1 text-heading" for="phone"
                    >Email</label
                >
                <input
                    v-model="form.email"
                    v-bind:class="errors.email ? 'invalid' : ''"
                    type="text"
                    id="email"
                    class="db-field-control"
                />
                <small class="db-field-alert" v-if="errors.email">{{
                    errors.email[0]
                }}</small>
            </div>

            <!-- * Contraseña-->
            <div class="form-col-12 sm:form-col-12">
                <label
                    class="text-sm capitalize mb-1 text-heading"
                    for="password"
                    >{{ $t("label.password") }}</label
                >
                <div class="relative">
                    <input
                        v-model="form.password"
                        v-bind:class="errors.password ? 'invalid' : ''"
                        :type="showPassword ? 'text' : 'password'"
                        id="password"
                        class="db-field-control pl-3"
                        name="password"
                        autocomplete="off"
                    />
                    <small class="db-field-alert" v-if="errors.password">{{
                        errors.password[0]
                    }}</small>
                    <button
                        class="absolute right-2 top-1/2 -translate-y-1/2 transform focus:outline-none"
                        type="button"
                        @click="showPassword = !showPassword"
                        tabindex="-1"
                    >
                        <v-icon
                            :name="showPassword ? 'hi-eye-off' : 'hi-eye'"
                        />
                    </button>
                </div>
            </div>

            <!-- * Confirmación de Contraseña -->
            <div class="form-col-12 sm:form-col-12">
                <label
                    class="text-sm capitalize mb-1 text-heading"
                    for="password_confirmation"
                    >{{ $t("label.password_confirmation") }}</label
                >
                <div class="relative">
                    <input
                        v-model="form.password_confirmation"
                        v-bind:class="
                            errors.password_confirmation ? 'invalid' : ''
                        "
                        :type="showPasswordConfirmation ? 'text' : 'password'"
                        id="password_confirmation"
                        class="db-field-control pl-3"
                        name="password_confirmation"
                        autocomplete="off"
                    />
                    <small
                        class="db-field-alert"
                        v-if="errors.password_confirmation"
                        >{{ errors.password_confirmation[0] }}</small
                    >
                    <button
                        class="absolute right-2 top-1/2 -translate-y-1/2 transform focus:outline-none"
                        type="button"
                        @click="
                            showPasswordConfirmation = !showPasswordConfirmation
                        "
                        tabindex="-1"
                    >
                        <v-icon
                            :name="
                                showPasswordConfirmation
                                    ? 'hi-eye-off'
                                    : 'hi-eye'
                            "
                        />
                    </button>
                </div>
            </div>

            <!-- * Términos y condiciones -->
            <div class="flex items-center justify-between mt-4 mb-8">
                <div class="db-field-checkbox p-0">
                    <div class="custom-checkbox w-3 h-3">
                        <input
                            type="checkbox"
                            id="checkbox2"
                            class="custom-checkbox-field"
                            v-model="agree"
                        />
                        <i
                            class="fa-solid fa-check custom-checkbox-icon leading-[9px] text-[9px] rounded-[3px] border-[#6E7191]"
                        ></i>
                    </div>
                    <label
                        for="checkbox2"
                        class="db-field-label text-xs text-heading"
                    >
                        Estoy de acuerdo con la política de privacidad y los
                        términos
                    </label>
                </div>
            </div>

            <button
                type="submit"
                class="w-full h-12 text-center capitalize font-medium rounded-3xl mb-8 text-white bg-primary"
            >
                {{ $t("button.register") }}
            </button>
        </div>
    </form>
</template>

<script setup>
// import router from "../../../router/routers";
import LoadingComponent from "../components/LoadingComponent.vue";
import alertService from "../../../services/alertService";
import ENV from "../../../config/env";
import Select from 'primevue/select';
import { ref, reactive } from 'vue';
import { useI18n } from 'vue-i18n';
import { useAuthStore } from "../../../stores/index";

const { t: $t } = useI18n();
const showPassword = ref(false);
const showPasswordConfirmation = ref(false);
const deferredPrompt = ref(null);
const loading = reactive({
    isActive: false,
});
const user_type = ref([$t("label.diner"), $t("label.restaurant")]);
const countries = ref(["country 1", "country 2", "country 3", "country 4"]);
const provinces = ref([
    "provincia 1",
    "provincia 2",
    "provincia 3",
    "provincia 4",
]);
const populations = ref([
    "population 1",
    "population 2",
    "population 3",
    "population 4",
]);
const form = ref({
    name: "",
    nif: "",
    country: "",
    province: "",
    population: "",
    zip_code: "",
    address: "",
    email: "",
    password: "",
    password_confirmation: "",
});
const errors = ref({});
const permissions = ref({});
const firstMenu = ref(null);
const demo = ref(ENV.DEMO);
const agree = ref(false);

const authStore = useAuthStore();

const register = async () => {
    if (agree.value) {
        console.log(form.value);
        console.log(agree.value);

        try {
            const res = await authStore.register(form.value);
            console.log(res);
            form.value = {
                name: "",
                nif: "",
                country: "",
                province: "",
                population: "",
                zip_code: "",
                address: "",
                email: "",
                password: "",
                password_confirmation: "",
            };
            agree.value = false;
            errors.value = {};
        } catch (err) {
            console.log(err);
            errors.value = err.response.data.errors;
        }
    } else {
        alertService.error("Debes aceptar los términos y condiciones");
    }
};

const register2 = async () => {
    try {
        // const tempId = this.$store.getters["customer/temp"].temp_id;
        // this.loading.isActive = true;

        console.log(form.value);

        // this.$store
        //     .dispatch("customer/register", this.form)
        //     .then((res) => {
        //         // const customerId = res.data.data.id;

        //         console.log(res);
        //         // appService.sideDrawerHide();
        //         // this.loading.isActive = false;
        //         // alertService.successFlip(
        //         //     tempId === null ? 0 : 1,
        //         //     this.$t("menu.customers")
        //         // );
        //         this.form = {
        //             name: "",
        //             nif: "",
        //             country: "",
        //             province: "",
        //             population: "",
        //             zip_code: "",
        //             address: "",
        //             email: "",
        //             password: "",
        //             password_confirmation: "",
        //         };
        //         this.errors = {};
        //     })
        //     .catch((err) => {
        //         // this.loading.isActive = false;
        //         this.errors = err.response.data.errors;
        //         // console.log("error", this.errors);
        //     });
    } catch (err) {
        // this.loading.isActive = false;
        // alertService.error(err);
    }
};
</script>
