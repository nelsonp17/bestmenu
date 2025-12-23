<template>
    <LoadingComponent :props="loading"/>
    <section class="pt-8 pb-16">
        <div class="container max-w-[360px] py-6 p-4 sm:px-6 shadow-xs rounded-2xl bg-white">
            <h2 class="capitalize mb-6 text-center text-[22px] font-semibold leading-[34px] text-heading">{{
                $t('label.forget_password') }}</h2>
            <form @submit.prevent="forgetPassword">
                <label class="text-sm capitalize mb-1 text-heading">{{ $t('label.email') }}</label>
                <input :class="errors.email ? 'invalid' : ''" v-model="form.email" type="email"
                       class="w-full h-12 rounded-lg border px-4 border-[#D9DBE9]">
                <small class="db-field-alert" v-if="errors.email">{{ errors.email[0] }}</small>
                <button type="submit" :disabled="loading.isActive"
                        class="w-full margin-top-6 h-12 mb-6 text-center capitalize font-medium rounded-3xl text-white bg-primary disabled:opacity-50">
                    {{ loading.isActive ? $t('button.saving') : $t('button.next') }}
                </button>
                <div class="flex items-center justify-center gap-2">
                    <span class="text-base text-[#6E7191]">{{ $t('label.already_have_an_account') }}</span>
                    <router-link class="text-base font-medium text-primary" :to="{name : 'auth.login' }">
                        {{ $t('button.login') }}
                    </router-link>
                </div>
            </form>
        </div>
    </section>
</template>
<script setup>
import alertService from "../../../services/alertService";
import LoadingComponent from "../components/LoadingComponent.vue";
import { reactive, ref } from "vue";
import { useAuthStore } from "../../../stores/index";
import { useI18n } from 'vue-i18n';
import { useRouter } from 'vue-router';
import ENV from "@/config/env";
import axios from "axios";

const { t: $t } = useI18n();
const router = useRouter();
const loading = reactive({
    isActive: false,
});
const form = ref({
    email: ""
});
const errors = ref({});

const authStore = useAuthStore();

const validateEmail = (email) => {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
};

const forgetPassword = async () => {
    // Limpiar errores previos
    errors.value = {};
    
    // Validar email
    if (!form.value.email) {
        errors.value.email = [$t('error.required')];
        return;
    }
    
    if (!validateEmail(form.value.email)) {
        errors.value.email = [$t('error.email')];
        return;
    }
    
    try {
        const query = `mutation RecoveryPassword($email: String!) {
            recoveryPassword(
                input: {
                    email: $email
                }
            ) {
                id
                email
            }
        }`;
        
        const variables = {
            email: form.value.email
        };
        
        loading.isActive = true;
        
        const res = await axios.post(location.origin + "/graphql", { 
            query, 
            variables 
        });
        
        if (res.data.errors) {
            throw new Error(res.data.errors[0].message);
        }
        
        loading.isActive = false;
        alertService.success($t('message.password_send'), 'top-right');
        
        // Limpiar el formulario después del éxito
        form.value.email = "";
        
    } catch (err) {
        loading.isActive = false;
        
        if (err.response?.data?.errors) {
            const graphqlErrors = err.response.data.errors;
            if (graphqlErrors[0].extensions?.validation) {
                errors.value = graphqlErrors[0].extensions.validation;
            } else {
                alertService.error(graphqlErrors[0].message, 'top-right');
            }
        } else if (err.message) {
            alertService.error(err.message, 'top-right');
        } else {
            alertService.error($t('error.something_wrong'), 'top-right');
        }
    }
};
</script>
