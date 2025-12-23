<template>
    <LoadingComponent :props="loading" />
    <section class="pb-16 pt-8">
        <div
            class="container max-w-[360px] rounded-2xl bg-white p-4 py-6 shadow-xs sm:px-6"
        >
            <h2
                class="mb-6 text-center text-[22px] font-semibold capitalize leading-[34px] text-heading"
            >
                {{ $t("label.verify_email") }}
            </h2>
            <form @submit.prevent="verifyCode">
                <label class="mb-1 text-sm text-heading first-letter:uppercase"
                    >{{ $t("message.enter_the_code_sent_to") }}
                    <span class="font-medium">{{
                        resetInfo.email
                    }}</span></label
                >
                <input
                    :class="errors.code ? 'invalid' : ''"
                    v-model="form.code"
                    type="number"
                    class="h-12 w-full rounded-lg border border-[#D9DBE9] px-4"
                />
                <small class="db-field-alert" v-if="errors.code">{{
                    errors.code[0]
                }}</small>
                <br />
                <button
                    @click.prevent="resendCode"
                    type="button"
                    class="mb-6 mt-2 text-xs font-medium capitalize text-primary transition hover:underline"
                >
                    {{ $t("button.resend_code") }}
                </button>
                <button
                    type="submit"
                    class="h-12 w-full rounded-3xl bg-primary text-center font-medium capitalize text-white"
                >
                    {{ $t("button.continue") }}
                </button>
            </form>
        </div>
    </section>
</template>

<script>
import alertService from "../../../services/alertService";
// import LoadingComponent from "../components/LoadingComponent.vue";

export default {
    name: "VerifyEmailComponent",
    // components: { LoadingComponent },
    data() {
        return {
            loading: {
                isActive: false,
            },
            form: {
                email: null,
                code: null,
            },
            errors: {},
        };
    },
    computed: {
        resetInfo: function () {
            return this.$store.getters["auth/resetInfo"];
        },
    },
    mounted() {
        this.emailChecking();
    },
    methods: {
        emailChecking: function () {
            if (this.$store.getters["auth/resetInfo"].email) {
                this.form.email = this.$store.getters["auth/resetInfo"].email;
            } else {
                this.$router.push({ name: "auth.forgetPassword" });
            }
        },
        resendCode: function () {
            try {
                this.loading.isActive = true;
                this.$store
                    .dispatch("auth/forgetPassword", this.form)
                    .then((res) => {
                        this.loading.isActive = false;
                        alertService.success(res.data.message, "bottom-Central");
                    })
                    .catch((err) => {
                        this.loading.isActive = false;
                        this.errors = err.response.data.errors;
                    });
            } catch (err) {
                this.loading.isActive = false;
                alertService.error(err.response.data.message);
            }
        },
        verifyCode: function () {
            try {
                this.loading.isActive = true;
                this.$store
                    .dispatch("auth/verifyCode", this.form)
                    .then((res) => {
                        this.loading.isActive = false;
                        alertService.success(res.data.message, "bottom-Central");
                        this.$router.push({ name: "auth.resetPassword" });
                    })
                    .catch((err) => {
                        this.loading.isActive = false;
                        this.errors = err.response.data.errors;
                    });
            } catch (err) {
                this.loading.isActive = false;
                alertService.error(err.response.data.message);
            }
        },
    },
};
</script>
