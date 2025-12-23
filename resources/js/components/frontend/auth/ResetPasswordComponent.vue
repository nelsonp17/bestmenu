<template>
    <LoadingComponent :props="loading"/>
    <section class="pt-8 pb-16">
        <div class="container max-w-[360px] py-6 p-4 sm:px-6 shadow-xs rounded-2xl bg-white">
            <h2 class="capitalize mb-6 text-center text-[22px] font-semibold leading-[34px] text-heading">
                {{ $t('label.create_new_password') }}</h2>
            <form @submit.prevent="resetPassword">
                <div class="mb-4">
                    <label class="text-sm capitalize mb-1 text-heading">{{ $t('label.new_password') }}</label>
                    <input :class="errors.password ? 'invalid' : ''" v-model="form.password" type="password"
                           class="w-full h-12 rounded-lg border px-4 border-[#D9DBE9]">
                    <small class="db-field-alert" v-if="errors.password">{{ errors.password[0] }}</small>
                </div>

                <div class="mb-4">
                    <label class="text-sm capitalize mb-1 text-heading">{{ $t('label.confirm_password') }}</label>
                    <input :class="errors.password_confirmation ? 'invalid' : ''" v-model="form.password_confirmation"
                           type="password"
                           class="w-full h-12 rounded-lg border px-4 border-[#D9DBE9]">
                    <small class="db-field-alert" v-if="errors.password_confirmation">{{
                            errors.password_confirmation[0]
                        }}</small>
                </div>

                <button type="submit"
                        class="w-full h-12 text-center capitalize font-medium rounded-3xl text-white bg-primary">
                    {{ $t('button.submit') }}
                </button>
            </form>
        </div>
    </section>
</template>

<script setup>
import LoadingComponent from "../components/LoadingComponent.vue";
import alertService from "../../../services/alertService";
import { ref, reactive, onMounted } from "vue";
import { useAuthStore } from "../../../stores/index";
import { useI18n } from 'vue-i18n';
import { useRouter, useRoute } from 'vue-router';

const { t: $t } = useI18n();
const router = useRouter();
const route = useRoute();
const loading = reactive({
    isActive: false,
});
const form = ref({
    email: null,
    password: null,
    password_confirmation: null
});
const errors = ref({});

const authStore = useAuthStore();

const emailChecking = () => {
    if (authStore.resetInfo?.email) {
        form.value.email = authStore.resetInfo.email;
    } else {
        router.push({ name: 'auth.verifyEmail' });
    }
};

const resetPassword = async () => {
    try {
        loading.isActive = true;
        await authStore.resetPassword(form.value);
        await authStore.login({
            email: form.value.email,
            password: form.value.password
        });
        loading.isActive = false;
        alertService.success($t('label.password_changed'));
        router.push({ name: "admin.dashboard" });
    } catch (err) {
        loading.isActive = false;
        errors.value = err.response.data.errors;
    }
};

onMounted(() => {
    emailChecking();
});
</script>
