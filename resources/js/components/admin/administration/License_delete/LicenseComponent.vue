<template>
    <LoadingComponent :props="loading" />

    <div id="company" class="db-card db-tab-div active">
        <div class="db-card-header">
            <h3 class="db-card-title">{{ $t("menu.license") }}</h3>
        </div>
        <div class="db-card-body">
            <form @submit.prevent="save">
                <div class="form-row">
                    <div class="form-col-12 sm:form-col-6">
                        <label for="license_key" class="db-field-title required">{{ $t("label.license_key") }}</label>
                        <input v-model="form.license_key" v-bind:class="errors.license_key ? 'invalid' : ''" type="text"
                            id="license_key" class="db-field-control" />
                        <small class="db-field-alert" v-if="errors.license_key">{{ errors.license_key[0] }}</small>
                    </div>
                    <div class="form-col-12">
                        <button type="submit" class="db-btn text-white bg-primary">
                            <i class="lab lab-save"></i>
                            <span>{{ $t("button.save") }}</span>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</template>

<script setup>
import { reactive, ref, onMounted } from "vue";
import { useI18n } from 'vue-i18n';
import LoadingComponent from "../../components/LoadingComponent.vue";
import alertService from "../../../../services/alertService";
import { useLicenseStore } from "@/stores/license"; // Assuming store is named licenseStore.js or similar in @/stores

const { t } = useI18n();

// Pinia store
const licenseStore = useLicenseStore();

// Reactive state (equivalent to data())
const loading = reactive({
    isActive: false,
});

const form = reactive({
    license_key: "",
});

const errors = ref({});

// Lifecycle hook (equivalent to mounted())
onMounted(() => {
    try {
        loading.isActive = true;
        licenseStore.fetchLists().then((res) => {
            form.license_key = res.data.data.license_key;
            loading.isActive = false;
        }).catch((err) => {
            loading.isActive = false;
            // Assuming alertService.error can handle the error object directly
            // or you might need to extract a message from err if it's different from Vuex error handling
            alertService.error(err);
        });
    } catch (err) {
        loading.isActive = false;
        alertService.error(err);
    }
});

// Methods (equivalent to methods object)
const save = () => {
    try {
        loading.isActive = true;
        licenseStore.save(form).then((res) => {
            loading.isActive = false;
            alertService.successFlip(
                res.config.method === "put" ?? 0, // Kept original logic
                t("menu.license")
            );
            errors.value = {};
        }).catch((err) => {
            loading.isActive = false;
            errors.value = err.response.data.errors;
        });
    } catch (err) {
        loading.isActive = false;
        alertService.error(err);
    }
};
</script>
