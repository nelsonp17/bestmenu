<template>
    <LoadingComponent :props="loading" />

    <div id="company" class="db-card db-tab-div active">
        <div class="db-card-header">
            <h3 class="db-card-title">{{ $t("menu.mail") }}</h3>
        </div>
        <div class="db-card-body">
            <form @submit.prevent="save">
                <div class="form-row">
                    <div class="form-col-12 sm:form-col-6">
                        <label for="mail_host" class="db-field-title required">{{ $t("label.mail_host") }}</label>
                        <input v-model="form.mail_host" v-bind:class="errors.mail_host ? 'invalid' : ''" type="text"
                            id="mail_host" class="db-field-control" />
                        <small class="db-field-alert" v-if="errors.mail_host">{{
                            errors.mail_host[0]
                        }}</small>
                    </div>

                    <div class="form-col-12 sm:form-col-6">
                        <label for="mail_port" class="db-field-title required">{{ $t("label.mail_port") }}</label>
                        <input v-model="form.mail_port" v-bind:class="errors.mail_port ? 'invalid' : ''" type="text"
                            id="mail_port" class="db-field-control" />
                        <small class="db-field-alert" v-if="errors.mail_port">{{
                            errors.mail_port[0]
                        }}</small>
                    </div>

                    <div class="form-col-12 sm:form-col-6">
                        <label for="mail_username" class="db-field-title required">{{
                            $t("label.mail_username")
                        }}</label>
                        <input v-model="form.mail_username" v-bind:class="errors.mail_username ? 'invalid' : ''"
                            type="text" id="mail_username" class="db-field-control" />
                        <small class="db-field-alert" v-if="errors.mail_username">{{ errors.mail_username[0] }}</small>
                    </div>

                    <div class="form-col-12 sm:form-col-6">
                        <label for="mail_password" class="db-field-title">{{
                            $t("label.mail_password")
                        }}</label>
                        <input v-model="form.mail_password" v-bind:class="errors.mail_password ? 'invalid' : ''"
                            type="text" id="mail_password" class="db-field-control" />
                        <small class="db-field-alert" v-if="errors.mail_password">{{ errors.mail_password[0] }}</small>
                    </div>

                    <div class="form-col-12 sm:form-col-6">
                        <label for="mail_from_name" class="db-field-title required">{{
                            $t("label.mail_from_name")
                        }}</label>
                        <input v-model="form.mail_from_name" v-bind:class="
                            errors.mail_from_name ? 'invalid' : ''
                        " type="text" id="mail_from_name" class="db-field-control" />
                        <small class="db-field-alert" v-if="errors.mail_from_name">{{
                            errors.mail_from_name[0]
                        }}</small>
                    </div>

                    <div class="form-col-12 sm:form-col-6">
                        <label for="mail_from_email" class="db-field-title required">{{
                            $t("label.mail_from_email")
                        }}</label>
                        <input v-model="form.mail_from_email" v-bind:class="
                            errors.mail_from_email ? 'invalid' : ''
                        " type="text" id="mail_from_email" class="db-field-control" />
                        <small class="db-field-alert" v-if="errors.mail_from_email">{{
                            errors.mail_from_email[0]
                        }}</small>
                    </div>

                    <div class="form-col-12 sm:form-col-6">
                        <label class="db-field-title required" for="active">{{
                            $t("label.mail_encryption")
                        }}</label>
                        <div class="db-field-radio-group">
                            <div class="db-field-radio">
                                <div class="custom-radio">
                                    <input :value="enums.encryptionEnum.SSL" v-model="form.mail_encryption" id="ssl"
                                        type="radio" class="custom-radio-field" />
                                    <span class="custom-radio-span"></span>
                                </div>
                                <label for="ssl" class="db-field-label">{{
                                    $t("label.ssl")
                                }}</label>
                            </div>
                            <div class="db-field-radio">
                                <div class="custom-radio">
                                    <input :value="enums.encryptionEnum.TLS" v-model="form.mail_encryption" type="radio"
                                        id="tls" class="custom-radio-field" />
                                    <span class="custom-radio-span"></span>
                                </div>
                                <label for="tls" class="db-field-label">{{
                                    $t("label.tls")
                                }}</label>
                            </div>
                        </div>
                        <small class="db-field-alert" v-if="errors.mail_encryption">{{
                            errors.mail_encryption[0]
                        }}</small>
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
import encryptionEnum from "../../../../enums/modules/encryptionEnum";
import { useMailStore } from "@/stores/mail"; // Assuming store is named mailStore.js or similar in @/stores

const { t } = useI18n();

// Pinia store
const mailStore = useMailStore();

// Reactive state (equivalent to data())
const loading = reactive({
    isActive: false,
});

const enums = { // This doesn't need to be reactive as its content is static after init
    encryptionEnum: encryptionEnum,
    encryptionEnumArray: {
        [encryptionEnum.SSL]: t("label.ssl"),
        [encryptionEnum.TLS]: t("label.tls"),
    },
};

const form = reactive({
    mail_host: "",
    mail_port: "",
    mail_username: "",
    mail_password: "",
    mail_encryption: "",
    mail_from_name: "",
    mail_from_email: "",
});

const errors = ref({});

// Lifecycle hook (equivalent to mounted())
onMounted(() => {
    try {
        loading.isActive = true;
        mailStore.fetchLists().then((res) => {
            form.mail_host = res.data.data.mail_host;
            form.mail_port = res.data.data.mail_port;
            form.mail_username = res.data.data.mail_username;
            form.mail_password = res.data.data.mail_password;
            form.mail_encryption = res.data.data.mail_encryption;
            form.mail_from_name = res.data.data.mail_from_name;
            form.mail_from_email = res.data.data.mail_from_email;
            loading.isActive = false;
        }).catch((err) => {
            loading.isActive = false;
            // Assuming alertService.error can handle the error object directly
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
        mailStore.save(form).then((res) => {
            loading.isActive = false;
            alertService.successFlip(
                res.config.method === "put" ?? 0, // Kept original logic
                t("menu.mail")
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
