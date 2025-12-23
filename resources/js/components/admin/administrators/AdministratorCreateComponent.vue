<template>
    <LoadingComponent :props="loading"/>
    <SmSidebarModalCreateComponent :props="addButton"/>

    <div id="sidebar" class="drawer">
        <div class="drawer-header">
            <h3 class="drawer-title">{{ $t("menu.superadmin") }}</h3>
            <button class="fa-solid fa-xmark close-btn" @click="reset"></button>
        </div>
        <div class="drawer-body">
            <form @submit.prevent="save">
                <div class="form-row">
                    <div class="form-col-12 sm:form-col-6">
                        <label for="name" class="db-field-title required">{{
                                $t("label.name")
                            }}</label>
                        <input v-model="props.form.name" v-bind:class="errors.name ? 'invalid' : ''" type="text"
                               id="name"
                               class="db-field-control"/>
                        <small class="db-field-alert" v-if="errors.name">{{
                                errors.name[0]
                            }}</small>
                    </div>

                    <div class="form-col-12 sm:form-col-6">
                        <label for="email" class="db-field-title required">{{
                                $t("label.email")
                            }}</label>
                        <input v-model="props.form.email" v-bind:class="errors.email ? 'invalid' : ''" type="text"
                               id="email" class="db-field-control"/>
                        <small class="db-field-alert" v-if="errors.email">{{
                                errors.email[0]
                            }}</small>
                    </div>

                    <div class="form-col-12 sm:form-col-6">
                        <label for="phone" class="text-xs capitalize mb-1 text-heading">{{ $t('label.phone') }}</label>
                        <div :class="errors.phone ? 'invalid' : ''" class="db-field-control flex items-center">
                            <div class="w-fit flex-shrink-0 dropdown-group">
                                <button type="button" class="flex items-center gap-1 dropdown-btn">
                                    {{ flag }}
                                    <span class="whitespace-nowrap flex-shrink-0 text-xs">
                                        {{ props.form.country_code }}
                                    </span>
                                    <input type="hidden" v-model="props.form.country_code">
                                </button>

                            </div>
                            <input v-model="props.form.phone" v-on:keypress="phoneNumber($event)" v-bind:class="errors.phone
                                ? 'invalid' : ''" type="text" id="phone"
                                   class="pl-2 text-sm w-full h-full"/>
                        </div>

                        <small class="db-field-alert" v-if="errors.phone">
                            {{ errors.phone[0] }}
                        </small>
                    </div>

                    <div class="form-col-12 sm:form-col-6">
                        <label class="db-field-title required" for="active">{{
                                $t("label.status")
                            }}</label>
                        <div class="db-field-radio-group">
                            <div class="db-field-radio">
                                <div class="custom-radio">
                                    <input :value="enums.statusEnum.ACTIVE" v-model="props.form.status" id="active"
                                           type="radio" class="custom-radio-field"/>
                                    <span class="custom-radio-span"></span>
                                </div>
                                <label for="active" class="db-field-label">{{
                                        $t("label.active")
                                    }}</label>
                            </div>
                            <div class="db-field-radio">
                                <div class="custom-radio">
                                    <input :value="enums.statusEnum.INACTIVE" v-model="props.form.status" type="radio"
                                           id="inactive" class="custom-radio-field"/>
                                    <span class="custom-radio-span"></span>
                                </div>
                                <label for="inactive" class="db-field-label">{{
                                        $t("label.inactive")
                                    }}</label>
                            </div>
                        </div>
                    </div>

                    <div class="form-col-12 sm:form-col-6">
                        <label for="password" class="db-field-title required">{{
                                $t("label.password")
                            }}</label>
                        <input v-model="props.form.password" v-bind:class="errors.password ? 'invalid' : ''"
                               type="password"
                               id="password" class="db-field-control" autocomplete="off"/>
                        <small class="db-field-alert" v-if="errors.password">{{
                                errors.password[0]
                            }}</small>
                    </div>

                    <div class="form-col-12 sm:form-col-6">
                        <label for="password_confirmation" class="db-field-title required">{{
                                $t("label.password_confirmation")
                            }}</label>
                        <input v-model="props.form.password_confirmation"
                               v-bind:class="errors.password_confirmation ? 'invalid' : ''" type="password"
                               id="password_confirmation" class="db-field-control" autocomplete="off"/>
                        <small class="db-field-alert" v-if="errors.password_confirmation">{{
                                errors.password_confirmation[0]
                            }}</small>
                    </div>

                    <div class="form-col-12 sm:form-col-6">
                        <label class="db-field-title required" for="current_branch">{{
                                $t("label.branch")
                            }}</label>
                        <div class="db-field-radio-group" v-if="branches.length > 1">
                            <div class="db-field-radio">
                                <div class="custom-radio">
                                    <input class="custom-radio-field" v-model="props.form.branch_id" type="radio"
                                           v-bind:class="errors.branch_id ? 'is-invalid' : ''" id="current_branch"
                                           :value="defaultAccess.branch_id" :checked="
                                        props.form.branch_id === '' ||
                                        props.form.branch_id === null ||
                                        props.form.branch_id ===
                                        defaultAccess.branch_id
                                    "/>
                                    <span class="custom-radio-span"></span>
                                </div>
                                <label for="current_branch" class="db-field-label">{{
                                        $t("label.current_branch")
                                    }}</label>
                            </div>
                            <div class="db-field-radio">
                                <div class="custom-radio">
                                    <input class="custom-radio-field" v-model="props.form.branch_id" type="radio"
                                           v-bind:class="errors.branch_id ? 'is-invalid' : ''" id="all_branch" value="0"
                                           :checked="props.form.branch_id === 0"/>
                                    <span class="custom-radio-span"></span>
                                </div>
                                <label for="all_branch" class="db-field-label">{{ $t("label.all_branch") }}</label>
                            </div>
                        </div>
                    </div>

                    <div class="form-col-12">
                        <div class="flex flex-wrap gap-3 mt-4">
                            <button type="submit" class="db-btn py-2 text-white bg-primary">
                                <i class="lab lab-save"></i>
                                <span>{{ $t("label.save") }}</span>
                            </button>
                            <button type="button" class="modal-btn-outline modal-close" @click="reset">
                                <i class="lab lab-close"></i>
                                <span>{{ $t("button.close") }}</span>
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</template>
<script setup>
import SmSidebarModalCreateComponent from "../components/buttons/SmSidebarModalCreateComponent.vue";
import LoadingComponent from "../components/LoadingComponent.vue";
import statusEnum from "../../../enums/modules/statusEnum";
import alertService from "../../../services/alertService";
import appService from "../../../services/appService";
import { useBranchStore } from '../../../stores/branch';
import { useCountryCodeStore } from "@/stores/countryCode.js";
import { useCompanyStore } from "@/stores/company.js";
import { ref, reactive, onMounted, computed } from 'vue';
import { useI18n } from 'vue-i18n';
import { useAdministratorStore, useDefaultAccessStore } from "../../../stores/index";

const { t } = useI18n();
const $t = t;

const administratorStore = useAdministratorStore();
const defaultAccessStore = useDefaultAccessStore();
const branchStore = useBranchStore();
const countryCodeStore = useCountryCodeStore();
const companyStore = useCompanyStore();

const props = defineProps(['props']);

const loading = reactive({
    isActive: false,
});
const addButton = reactive({
    title: $t("button.add_administrator"),
});
const enums = reactive({
    statusEnum: statusEnum,
    statusEnumArray: {
        [statusEnum.ACTIVE]: $t("label.active"),
        [statusEnum.INACTIVE]: $t("label.inactive"),
    },
});
const errors = ref({});
const flag = ref("");
const country_code = ref("");

const defaultAccess = computed(() => defaultAccessStore.show);
const branches = computed(() => branchStore.lists);

const phoneNumber = (e) => {
    return appService.phoneNumber(e);
};
const reset = () => {
    appService.sideDrawerHide();
    administratorStore.reset();
    errors.value = {};
    props.props.form = {
        name: "",
        email: "",
        phone: "",
        password: "",
        password_confirmation: "",
        branch_id: defaultAccess.value.branch_id,
        status: statusEnum.ACTIVE,
        country_code: country_code.value,
    };
};

const save = async () => {
    try {
        const tempId = administratorStore.temp.temp_id;
        loading.isActive = true;
        await administratorStore.save(props.props);
        appService.sideDrawerHide();
        loading.isActive = false;
        alertService.successFlip(
            tempId === null ? 0 : 1,
            $t("menu.administrators")
        );
        props.props.form = {
            name: "",
            email: "",
            phone: "",
            password: "",
            password_confirmation: "",
            branch_id: defaultAccess.value.branch_id,
            status: statusEnum.ACTIVE,
            country_code: country_code.value,
        };
        errors.value = {};
    } catch (err) {
        loading.isActive = false;
        errors.value = err.response.data.errors;
    }
};

onMounted(async () => {
    loading.isActive = true;
    defaultAccessStore.showAction();
    await branchStore.fetchLists({
        order_column: "id",
        order_type: "asc",
        status: statusEnum.ACTIVE,
    });

    const companyRes = await companyStore.companyInstance();
    const res = await countryCodeStore.adminCodeShow(companyRes?.country?.iso3);
    if (props.props.form.country_code === "") {
        props.props.form.country_code = res?.data?.data?.calling_code;
        country_code.value = res?.data?.data?.calling_code;
    }
    flag.value = res?.data?.data?.flag;

    loading.isActive = false;
});
</script>
