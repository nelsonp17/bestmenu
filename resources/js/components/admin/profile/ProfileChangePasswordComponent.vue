<template>
    <div class="col-12">
        <BreadcrumbComponent />
    </div>

    <LoadingComponent :props="loading" />
    <div class="col-12">
        <div class="db-card">
            <div class="db-card-header">
                <h3 class="db-card-title">{{ $t("label.change_password") }}</h3>
            </div>
            <div class="db-card-body">
                <form @submit.prevent="changePassword">
                    <div class="form-row">
                        <div class="form-col-12 sm:form-col-6">
                            <label for="old_password" class="db-field-title required">
                                {{ $t('label.old_password') }}
                            </label>
                            <input v-model="form.old_password" v-bind:class="errors.old_password ? 'invalid' : ''"
                                id="old_password" type="password" class="db-field-control">
                            <small class="db-field-alert" v-if="errors.old_password">
                                {{ errors.old_password[0] }}
                            </small>
                        </div>

                        <div class="form-col-12 sm:form-col-6">
                            <label for="password" class="db-field-title required">
                                {{ $t("label.password") }}
                            </label>
                            <input v-model="form.password" v-bind:class="errors.password ? 'invalid' : ''" type="password"
                                id="password" class="db-field-control" autocomplete="off" />
                            <small class="db-field-alert" v-if="errors.password">
                                {{ errors.password[0] }}
                            </small>
                        </div>

                        <div class="form-col-12 sm:form-col-6">
                            <label for="confirm_password" class="db-field-title required">
                                {{ $t("label.confirm_password") }}
                            </label>
                            <input v-model="form.password_confirmation"
                                v-bind:class="errors.password_confirmation ? 'invalid' : ''" type="password"
                                id="confirm_password" class="db-field-control" autocomplete="off" />
                            <small class="db-field-alert" v-if="errors.password_confirmation">
                                {{ errors.password_confirmation[0] }}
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
import alertService from "../../../services/alertService";
import LoadingComponent from "../components/LoadingComponent.vue";
import { useI18n } from 'vue-i18n';
import { reactive } from "vue";
import { useFrontendEditProfileStore } from "@/stores";
import { ref } from "vue";

const loading = reactive({
    isActive: false,
});
const { t } = useI18n();
const $t = t;
const form = ref({
    old_password: "",
    password: "",
    password_confirmation: "",
});
const errors = ref({});
const frontendEditProfile = useFrontendEditProfileStore();

const changePassword = async () => {
    loading.isActive = true;
    try {
        await frontendEditProfile.changePassword(form.value);
        loading.isActive = false;
        alertService.successFlip(
            true,
            $t("menu.password")
        );

        form.value = {
            old_password: "",
            password: "",
            password_confirmation: "",
        };
        errors.value = {};
    } catch (err) {
        alertService.error(err);
        this.errors = err?.response?.data?.errors;
    }
    loading.isActive = false;
}
</script>
