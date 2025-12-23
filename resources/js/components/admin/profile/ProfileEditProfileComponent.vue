<template>
    <div class="col-12">
        <BreadcrumbComponent />
    </div>

    <LoadingComponent :props="loading" />
    <div class="col-12">
        <div class="db-card">
            <div class="db-card-header">
                <h3 class="db-card-title">{{ $t("button.edit_profile") }}</h3>
            </div>

            <div class="db-card-body">
                <form @submit.prevent="save">
                    <div class="form-row">
                        <div class="form-col-12 sm:form-col-6">
                            <label for="first_name" class="db-field-title required">{{ $t('label.first_name') }}</label>
                            <input type="text" id="first_name" class="db-field-control" v-model="form.first_name"
                                :class="errors.first_name ? 'invalid' : ''">
                            <small class="db-field-alert" v-if="errors.first_name">
                                {{ errors.first_name[0] }}
                            </small>
                        </div>

                        <div class="form-col-12 sm:form-col-6">
                            <label for="last_name" class="db-field-title required">{{ $t('label.last_name') }}</label>
                            <input type="text" id="last_name" class="db-field-control" v-model="form.last_name"
                                :class="errors.last_name ? 'invalid' : ''">
                            <small class="db-field-alert" v-if="errors.last_name">
                                {{ errors.last_name[0] }}
                            </small>
                        </div>

                        <div class="form-col-12 sm:form-col-6">
                            <label for="email" class="db-field-title required">{{ $t('label.email') }}</label>
                            <input type="text" id="email" class="db-field-control" v-model="form.email"
                                :class="errors.email ? 'invalid' : ''">
                            <small class="db-field-alert" v-if="errors.email">
                                {{ errors.email[0] }}
                            </small>
                        </div>

                        <div class="form-col-12 sm:form-col-6">
                            <label for="phone" class="db-field-title required">{{ $t('label.phone') }}</label>
                            <div :class="errors.phone ? 'invalid' : ''" class="db-field-control flex items-center">
                                <div class="w-fit flex-shrink-0 dropdown-group">
                                    <button type="button" class="flex items-center gap-1 dropdown-btn">
                                        {{ flag }}
                                        <span class="whitespace-nowrap flex-shrink-0 text-xs">
                                            {{ form.country_code }}
                                        </span>
                                        <input type="hidden" v-model="form.country_code">
                                    </button>
                                </div>
                                <input class="pl-2 text-sm w-full h-full" v-model="form.phone"
                                    v-on:keypress="phoneNumber($event)" type="text" id="phone" />
                            </div>
                            <small class="db-field-alert" v-if="errors.phone">
                                {{ errors.phone[0] }}
                            </small>
                        </div>

                        <div class="form-col-12">
                            <div class="flex flex-wrap gap-3">
                                <button type="submit" class="db-btn py-2 text-white bg-primary">
                                    <i class="lab lab-save"></i>
                                    <span>{{ $t("button.save") }}</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</template>

<script setup>
import BreadcrumbComponent from "../components/BreadcrumbComponent.vue";
import LoadingComponent from "../components/LoadingComponent.vue";
import alertService from "../../../services/alertService";
import appService from "../../../services/appService";
import { ref, reactive, onMounted } from "vue";
import { useI18n } from "vue-i18n";
import { useFrontendCountryCodeStore, useFrontendEditProfileStore, useFrontendSettingStore, useAuthStore, useGlobalStateStore } from "@/stores";

const { t } = useI18n();
const $t = t;

const loading = reactive({
    isActive: false,
});

const form = reactive({
    first_name: "",
    last_name: "",
    email: "",
    phone: "",
    country_code: ""
});

const flag = ref("");
const errors = ref({});

const frontendSettingStore = useFrontendSettingStore();
const authStore = useAuthStore();
const frontendCountryCodeStore = useFrontendCountryCodeStore();
const frontendEditProfileStore = useFrontendEditProfileStore();
const globalState = useGlobalStateStore();

onMounted(async () => {
    globalState.isLoading = true;
    try {
        loading.isActive = true;
        const settingRes = await frontendSettingStore.fetchLists();
        const profile = authStore.authInfo;
        form.first_name = profile.first_name;
        form.last_name = profile.last_name;
        form.email = profile.email;
        form.phone = profile.phone;
        // form.country_code = profile.first_name; // This seemed like a typo, country_code was being set to first_name. Corrected below.

        const countryCodeRes = await frontendCountryCodeStore.fetchShow(settingRes.data.data.company_country_code);
        flag.value = countryCodeRes.data.data.flag;
        form.country_code = countryCodeRes.data.data.calling_code;

    } catch (err) {
        alertService.error(err);
    } finally {
        loading.isActive = false;
        globalState.isLoading = false;
    }
});

const phoneNumber = (e) => {
    return appService.phoneNumber(e);
};

const save = async () => {
    globalState.isLoading = true;
    try {
        loading.isActive = true;
        const profileUpdateRes = await frontendEditProfileStore.updateProfile(form);
        await authStore.updateAuthInfo(profileUpdateRes.data.data); // Assuming updateAuthInfo is an action in authStore
        alertService.successFlip(1, $t("menu.profile"));
        errors.value = {};
    } catch (err) {
        errors.value = err?.response?.data?.errors || {};
        alertService.error(err);
    } finally {
        loading.isActive = false;
        globalState.isLoading = false;
    }
};
</script>
