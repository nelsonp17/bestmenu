<template>
    <section class="pt-8 pb-16 bg-slate-50">
        <img :src="theme?.theme_logo || '/images/theme/theme-logo.png'" alt="logo" class="w-40 mx-auto mb-6" />
        <div
            class="container max-w-[360px] py-6 p-4 mb-6 sm:px-6 shadow-xs rounded-2xl bg-white"
        >
            <h2
                class="capitalize mb-6 text-center text-[22px] font-semibold leading-[34px] text-heading"
            >
                {{ t('label.welcome_back') }}
            </h2>
            <div
                v-if="errors?.validation"
                class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 mb-5 rounded relative"
                role="alert"
            >
                <span class="block sm:inline">{{ errors?.validation }}</span>
                <span
                    class="absolute top-0 bottom-0 right-0 px-4 py-3 cursor-pointer"
                    @click="close"
                >
                    <i class="lab lab-close-circle-line margin-top-5-px"></i>
                </span>
            </div>
            <form @submit.prevent="login">
                <div class="mb-4">
                    <label
                        for="formEmail"
                        class="text-sm capitalize mb-1 text-heading"
                        >{{ t('label.email') }}</label
                    >
                    <input
                        type="text"
                        :class="errors?.email ? 'invalid' : ''"
                        v-model="form.email"
                        class="w-full h-12 rounded-lg border px-4 border-[#D9DBE9]"
                        id="formEmail"
                    />
                    <small class="db-field-alert" v-if="errors?.email">{{
                        errors?.email[0]
                    }}</small>
                </div>
                <div class="mb-4">
                    <label
                        for="formPassword"
                        class="text-sm capitalize mb-1 text-heading"
                        >{{ t('label.password') }}</label
                    >
                    <input
                        autocomplete="off"
                        type="password"
                        :class="errors?.password ? 'invalid' : ''"
                        v-model="form.password"
                        class="w-full h-12 rounded-lg border px-4 border-[#D9DBE9]"
                        id="formPassword"
                    />
                    <small class="db-field-alert" v-if="errors?.password">{{
                        errors?.password[0]
                    }}</small>
                </div>
                <div class="mb-4">
                    <label
                        for="formPassword"
                        class="text-sm capitalize mb-1 text-heading"
                        >Código de acceso</label
                    >
                    <input
                        autocomplete="off"
                        type="text"
                        v-model="form.code"
                        class="w-full h-12 rounded-lg border px-4 border-[#D9DBE9]"
                        id="formCode"
                    />
                </div>
                <div class="flex items-center justify-between mb-6">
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
                            {{ t('label.remember_me') }}
                        </label>
                    </div>
                    <router-link
                        :to="{ name: 'auth.forgetPassword' }"
                        class="capitalize text-xs font-medium transition text-primary hover:underline"
                    >
                        {{ t('button.forget_password') }}
                    </router-link>
                </div>
                <button
                    type="submit"
                    :disabled="isSend"
                    class="w-full h-12 text-center capitalize font-medium rounded-3xl mb-6 text-white bg-primary hover:cursor-pointer"
                >
                    {{ t('button.login') }}
                </button>
            </form>

        </div>

        <div
            v-if="demo === 'true' || demo === 'TRUE' || demo === 'True' || demo === '1' || demo === 1"
            class="container max-w-[360px] py-6 p-4 sm:px-6 shadow-xs rounded-2xl bg-white"
        >
            <h2 class="mb-6 text-center text-lg font-medium text-heading">
                {{ t('message.for_quick_demo') }}
            </h2>
            <nav class="grid grid-cols-2 gap-3">
                <button
                    :disabled="isSend"
                    @click.prevent="setupCredit('admin')"
                    class="click-to-prop w-full h-10 leading-10 rounded-lg text-center text-sm capitalize text-white bg-orange-500 hover:cursor-pointer"
                    id="adminClick"
                >
                    {{ t('label.admin') }}
                </button>
            </nav>
        </div>
    </section>
</template>

<script setup lang="ts">
import { ref, computed, onMounted } from 'vue';
import { useRouter } from 'vue-router';
import { useI18n } from 'vue-i18n';
import { useAuthStore } from '@/stores/central/auth';
import { useFrontendSettingStore } from '@/stores/frontend/frontendSetting';
import alertService from '@/services/alertService';
import ENV from '@/config/env';

interface Theme {
    theme_logo?: string;
}

const router = useRouter();
const { t } = useI18n();
const authStore = useAuthStore();
const frontendSettingStore = useFrontendSettingStore();

interface Form {
    email: string;
    password: string;
    code: string;
}

const form = ref<Form>({
    email: '',
    password: '',
    code: '',
});

interface ValidationErrors {
    email?: string[];
    password?: string[];
    validation?: string;
}

const errors = ref<ValidationErrors>({
    email: [],
    password: [],
});

const demo = ref<string | number>(ENV.DEMO);
const isSend = ref(false);
const theme = computed<Theme>(() => frontendSettingStore.theme as unknown as Theme);

onMounted(async () => {
    await frontendSettingStore.fetchTheme();
});

const login = async () => {
    try {
        isSend.value = true;
        await authStore.login(form.value);
        alertService.success(t('message.login_success'));
        router.push('/dashboard');
    } catch (err: any) {
        //console.log(err)
        //errors.value = err.response?.data?.message;
        if(err.response.data?.message){
            alertService.error(err.response.data?.message);
        }
        if(err.response.status === 422){
            errors.value = err.response.data?.errors;
        }
        
    }
    isSend.value = false;
};

const close = () => {
    errors.value = {
        email: [],
        password: [],
        validation: ''
    };
};

const setupCredit = (e: string) => {
    if (e === 'admin') {
        form.value.email = 'admin@example.com';
        form.value.password = '123456';
    }
    //login();
};
</script>