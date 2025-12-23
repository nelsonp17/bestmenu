<template>
    <!-- <form @submit.prevent="register">
        <div class="form-row">
            <div class="form-col-12 sm:form-col-6">
                <label
                    class="text-sm capitalize mb-1 text-heading"
                    for="restaurant_name"
                    >Nombre del restaurante</label
                >
                <input
                    v-bind:class="errors.restaurant_name ? 'invalid' : ''"
                    type="text"
                    id="restaurant_name"
                    class="db-field-control"
                />
                <small class="db-field-alert" v-if="errors.restaurant_name">{{
                    errors.restaurant_name[0]
                }}</small>
            </div>

            <div class="form-col-12 sm:form-col-6">
                <label class="text-sm capitalize mb-1 text-heading" for="nif"
                    >NIF</label
                >
                <input
                    v-bind:class="errors.nif ? 'invalid' : ''"
                    type="text"
                    id="nif"
                    class="db-field-control"
                />
                <small class="db-field-alert" v-if="errors.nif">{{
                    errors.nif[0]
                }}</small>
            </div>

            <div class="form-col-12 sm:form-col-6">
                <label class="text-sm capitalize mb-1 text-heading" for="phone"
                    >País</label
                >
                <input
                    v-bind:class="errors.phone ? 'invalid' : ''"
                    type="text"
                    id="phone"
                    class="db-field-control"
                />
                <small class="db-field-alert" v-if="errors.phone">{{
                    errors.phone[0]
                }}</small>
            </div>

            <div class="form-col-12 sm:form-col-6">
                <label class="text-sm capitalize mb-1 text-heading" for="phone"
                    >Provincia</label
                >
                <input
                    v-bind:class="errors.phone ? 'invalid' : ''"
                    type="text"
                    id="phone"
                    class="db-field-control"
                />
                <small class="db-field-alert" v-if="errors.phone">{{
                    errors.phone[0]
                }}</small>
            </div>

            <div class="form-col-12 sm:form-col-6">
                <label class="text-sm capitalize mb-1 text-heading" for="phone"
                    >Población</label
                >
                <input
                    v-bind:class="errors.phone ? 'invalid' : ''"
                    type="text"
                    id="phone"
                    class="db-field-control"
                />
                <small class="db-field-alert" v-if="errors.phone">{{
                    errors.phone[0]
                }}</small>
            </div>

            <div class="form-col-12 sm:form-col-6">
                <label class="text-sm capitalize mb-1 text-heading" for="phone"
                    >Código Postal</label
                >
                <input
                    v-bind:class="errors.phone ? 'invalid' : ''"
                    type="text"
                    id="phone"
                    class="db-field-control"
                />
                <small class="db-field-alert" v-if="errors.phone">{{
                    errors.phone[0]
                }}</small>
            </div>

            <div class="form-col-12 sm:form-col-12">
                <label class="text-sm capitalize mb-1 text-heading" for="phone"
                    >Dirección</label
                >
                <input
                    v-bind:class="errors.phone ? 'invalid' : ''"
                    type="text"
                    id="phone"
                    class="db-field-control"
                />
                <small class="db-field-alert" v-if="errors.phone">{{
                    errors.phone[0]
                }}</small>
            </div>

            <div class="form-col-12 sm:form-col-12">
                <label class="text-sm capitalize mb-1 text-heading" for="image"
                    >Tarjeta de identificación fiscal</label
                >
                <input
                    v-bind:class="errors.image ? 'invalid' : ''"
                    type="file"
                    id="image"
                    class="db-field-control"
                    accept=".jpeg, .jpg, .png, .pdf"
                />
                <small class="db-field-alert" v-if="errors.image">{{
                    errors.image[0]
                }}</small>
            </div>

            <div class="form-col-12 sm:form-col-12">
                <label class="text-sm capitalize mb-1 text-heading" for="phone"
                    >Email</label
                >
                <input
                    v-bind:class="errors.phone ? 'invalid' : ''"
                    type="text"
                    id="phone"
                    class="db-field-control"
                />
                <small class="db-field-alert" v-if="errors.phone">{{
                    errors.phone[0]
                }}</small>
            </div>

            <div class="form-col-12 sm:form-col-12">
                <label
                    class="text-sm capitalize mb-1 text-heading"
                    for="password"
                    >{{ $t("label.password") }}</label
                >
                <div class="relative">
                    <input
                        class="db-field-control pl-3"
                        :type="showPassword ? 'text' : 'password'"
                        name="password"
                        id="password"
                        v-model="password"
                        autocomplete="on"
                        required
                    />
                    <small class="db-field-alert" v-if="errors.password">{{
                        errors.password[0]
                    }}</small>
                    <button
                        type="button"
                        @click="showPassword = !showPassword"
                        class="absolute right-2 top-1/2 -translate-y-1/2 transform focus:outline-none"
                    >
                        <v-icon
                            :name="showPassword ? 'hi-eye-off' : 'hi-eye'"
                        />
                    </button>
                </div>
            </div>

            <div class="form-col-12 sm:form-col-12">
                <label
                    class="text-sm capitalize mb-1 text-heading"
                    for="password_confirmation"
                    >{{ $t("label.password_confirmation") }}</label
                >
                <div class="relative">
                    <input
                        class="db-field-control pl-3"
                        :type="showPasswordConfirmation ? 'text' : 'password'"
                        name="password_confirmation"
                        id="password_confirmation"
                        v-model="password_confirmation"
                        autocomplete="on"
                        required
                    />
                    <small
                        class="db-field-alert"
                        v-if="errors.password_confirmation"
                        >{{ errors.password_confirmation[0] }}</small
                    >
                    <button
                        type="button"
                        @click="
                            showPasswordConfirmation = !showPasswordConfirmation
                        "
                        class="absolute right-2 top-1/2 -translate-y-1/2 transform focus:outline-none"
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

            <div class="flex items-Central justify-between mt-4 mb-8">
                <div class="db-field-checkbox p-0">
                    <div class="custom-checkbox w-3 h-3">
                        <input
                            type="checkbox"
                            id="checkbox2"
                            class="custom-checkbox-field"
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
                class="w-full h-12 text-Central capitalize font-medium rounded-3xl mb-8 text-white bg-primary"
            >
                {{ $t("button.register") }}
            </button>
        </div>
    </form> -->
    <vee-form :validation-schema="schema" @submit="register">
        <div class="form-row">
                <!-- <h2>{{ $t("label.restaurant_name")}}</h2> -->

                <!-- Name of restaurant -->
                <div class="form-col-12 sm:form-col-6">
                    <label class="text-sm capitalize mb-1 text-heading" for="restaurant_name">{{ $t("label.restaurant_name") }}</label>
                    <vee-field
                        type="text"
                        name="restaurant_name"
                        class="db-field-control"
                    />
                    <ErrorMessage class="text-red-600" name="restaurant_name" />
                    <small class="db-field-alert" v-if="errors.restaurant_name">{{
                        errors.restaurant_name[0]
                    }}</small>
                </div>

                <!-- NIF -->
                <div class="form-col-12 sm:form-col-6">
                    <label class="text-sm capitalize mb-1 text-heading" for="nif">{{ $t("label.nif") }}</label>
                    <vee-field
                        type="text"
                        name="nif"
                        class="db-field-control"
                    />
                    <ErrorMessage class="text-red-600" name="nif" />
                    <small class="db-field-alert" v-if="errors.nif">{{
                        errors.nif[0]
                    }}</small>
                </div>

                <!-- Country -->
                <div class="form-col-12 sm:form-col-6">
                    <label class="text-sm capitalize mb-1 text-heading" for="country">{{ $t("label.country") }}</label>
                    <vee-field
                        type="text"
                        name="country"
                        class="db-field-control"
                    />
                    <ErrorMessage class="text-red-600" name="country" />
                    <small class="db-field-alert" v-if="errors.country">{{
                        errors.country[0]
                    }}</small>
                </div>

                <!-- Province -->
                <div class="form-col-12 sm:form-col-6">
                    <label class="text-sm capitalize mb-1 text-heading" for="province">{{ $t("label.province") }}</label>
                    <vee-field
                        type="text"
                        name="province"
                        class="db-field-control"
                    />
                    <ErrorMessage class="text-red-600" name="province" />
                    <small class="db-field-alert" v-if="errors.province">{{
                        errors.province[0]
                    }}</small>
                </div>
                <!-- Population -->
                <div class="form-col-12 sm:form-col-6">
                    <label class="text-sm capitalize mb-1 text-heading" for="population">{{ $t("label.population") }}</label>
                    <vee-field
                        type="text"
                        name="population"
                        class="db-field-control"
                    />
                    <ErrorMessage class="text-red-600" name="population" />
                    <small class="db-field-alert" v-if="errors.population">{{
                        errors.population[0]
                    }}</small>
                </div>
                <!-- Zip Code -->
                <div class="form-col-12 sm:form-col-6">
                    <label class="text-sm capitalize mb-1 text-heading" for="zip_code">{{ $t("label.zip_code") }}</label>
                    <vee-field
                        type="number"
                        name="zip_code"
                        class="db-field-control"
                    />
                    <ErrorMessage class="text-red-600" name="zip_code" />
                    <small class="db-field-alert" v-if="errors.zip_code">{{
                        errors.zip_code[0]
                    }}</small>
                </div>
                <!-- Address -->
                <div class="form-col-12">
                    <label class="text-sm capitalize mb-1 text-heading" for="country">{{ $t("label.address") }}</label>
                    <vee-field
                        type="text"
                        name="address"
                        class="db-field-control"
                    />
                    <ErrorMessage class="text-red-600" name="address" />
                    <small class="db-field-alert" v-if="errors.address">{{
                        errors.address[0]
                    }}</small>
                </div>
                <!-- Tax ID card -->
                <div class="form-col-12 sm:form-col-12">
                    <label class="text-sm capitalize mb-1 text-heading" for="tax_id_card"
                        >{{$t("label.tax_id_card")}}</label>
                    <vee-field
                        type="file"
                        name="tax_id_card"
                        class="db-field-control"
                        accept=".jpeg, .jpg, .png"
                    />

                    <ErrorMessage class="text-red-600" name="tax_id_card" />
                    <small class="db-field-alert" v-if="errors.tax_id_card">{{
                        errors.tax_id_card[0]
                    }}</small>
                </div>

                <!-- Email -->
                <div class="form-col-12">
                    <label class="text-sm capitalize mb-1 text-heading" for="email">{{ $t("label.email") }}</label>
                    <vee-field
                        type="text"
                        name="email"
                        class="db-field-control"
                    />
                    <ErrorMessage class="text-red-600" name="email" />
                    <small class="db-field-alert" v-if="errors.email">{{
                        errors.email[0]
                    }}</small>
                </div>
                <!-- Password -->
            <div class="form-col-12 sm:form-col-12">
                <label
                    class="text-sm capitalize mb-1 text-heading"
                    for="password"
                    >{{ $t("label.password") }}</label
                >
                <div class="relative">
                    <vee-field
                        class="db-field-control pl-3"
                        :type="showPassword ? 'text' : 'password'"
                        name="password"
                        autocomplete="on"
                        required
                    />

                    <ErrorMessage class="text-red-600" name="password" />
                    <small class="db-field-alert" v-if="errors.password">{{
                        errors.password[0]
                    }}</small>
                    <button
                        type="button"
                        @click="showPassword = !showPassword"
                        class="absolute right-2 top-1/2 -translate-y-1/2 transform focus:outline-none"
                    >
                        <v-icon
                            :name="showPassword ? 'hi-eye-off' : 'hi-eye'"
                        />
                    </button>
                </div>
            </div>

            <!-- Send button -->
            <div class="form-col-12 sm:form-col-12">
                    <button
                    type="submit"
                    class="w-full h-12 text-center capitalize font-medium rounded-3xl mb-8 text-white bg-primary">
                        {{ $t("button.register") }}
                    </button>
            </div>
        </div>
    </vee-form>
</template>

<script>
// import router from "../../../router/routers";
// import LoadingComponent from "../components/LoadingComponent.vue";
// import alertService from "../../../services/alertService";

export default {
    name: "RegisterComponent",
    // components: { LoadingComponent },
    data() {
        return {
            showPassword: false,
            showPasswordConfirmation: false,

            deferredPrompt: null,
            loading: {
                isActive: false,
            },

            user_type: [this.$t("label.diner"), this.$t("label.restaurant")],

            form: {
                user: "",
                email: "",
                password: "",
                password_confirmation: "",
            },
            errors: {},
            permissions: {},
            firstMenu: null,
            schema: {
                restaurant_name: `required|max:60|restaurant_name:^[a-zA-Z0-9 .'"]+$`,
                nif: "required|integer|min_value:1|max_value:999999999",
                country: "required|alpha_spaces|max:40",
                province: "required|alpha_spaces|max:40",
                population: "required|alpha_spaces|max:40",
                zip_code: "required|integer|min_value:0|max_value:99999",
                address: "required|max:100",
                tax_id_card: "required",
                email: "required|email",
                password: "required|min:6|max:60|regex:^(?=.*[A-Za-z])(?=.*[0-9]).*$",
            },
        };
    },

    methods: {
        register: function (value) {
            console.log(value);

            // try {
            //     this.loading.isActive = true;
            //     this.$store
            //         .dispatch("login", this.form)
            //         .then((res) => {
            //             console.log(res);
            //             this.loading.isActive = false;

            //             alertService.success(this.$t("message.login_success"));
            //             router.push({ name: "admin.dashboard" });
            //         })
            //         .catch((err) => {
            //             this.loading.isActive = false;
            //             this.errors = err.response.data.errors;
            //         });
            // } catch (err) {
            //     this.loading.isActive = false;
            // }
        },
        close: function () {
            this.errors = {};
        },
    },
};
</script>
