<template>
    <LoadingComponent :props="loading" />
    <SmSidebarModalCreateComponent :props="addButton" />

    <div id="sidebar" class="drawer">
        <div class="drawer-header">
            <h3 class="drawer-title">{{ $t("menu.users") }}</h3>
            <button class="fa-solid fa-xmark close-btn" @click="reset"></button>
        </div>
        <div class="drawer-body">
            <form @submit.prevent="save">
                <div class="form-row">
                    <div class="form-col-12 sm:form-col-6">
                        <label for="name" class="db-field-title required">{{
                            $t("label.name")
                        }}</label>
                        <input
                            v-model="props.form.name"
                            v-bind:class="errors.name ? 'invalid' : ''"
                            type="text"
                            id="name"
                            class="db-field-control"
                        />
                        <small class="db-field-alert" v-if="errors.name">{{
                            errors.name[0]
                        }}</small>
                    </div>

                    <div class="form-col-12 sm:form-col-6">
                        <label for="email" class="db-field-title required">{{
                            $t("label.email")
                        }}</label>
                        <input
                            v-model="props.form.email"
                            v-bind:class="errors.email ? 'invalid' : ''"
                            type="text"
                            id="email"
                            class="db-field-control"
                        />
                        <small class="db-field-alert" v-if="errors.email">{{
                            errors.email[0]
                        }}</small>
                    </div>

                    <div class="form-col-12 sm:form-col-6">
                        <label
                            for="phone"
                            class="mb-1 text-xs capitalize text-heading"
                            >{{ $t("label.phone") }}</label
                        >
                        <div
                            :class="errors.phone ? 'invalid' : ''"
                            class="db-field-control flex items-center"
                        >
                            <div class="dropdown-group w-fit flex-shrink-0">
                                <button
                                    type="button"
                                    class="dropdown-btn flex items-center gap-1"
                                >
                                    {{ flag }}
                                    <span
                                        class="flex-shrink-0 whitespace-nowrap text-xs"
                                    >
                                        {{ props.form.country_code }}
                                    </span>
                                    <input
                                        type="hidden"
                                        v-model="props.form.country_code"
                                    />
                                </button>
                            </div>
                            <input
                                v-model="props.form.phone"
                                v-on:keypress="phoneNumber($event)"
                                v-bind:class="errors.phone ? 'invalid' : ''"
                                type="text"
                                id="phone"
                                class="h-full w-full pl-2 text-sm"
                            />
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
                                    <input
                                        :value="enums.statusEnum.ACTIVE"
                                        v-model="props.form.status"
                                        id="active"
                                        type="radio"
                                        class="custom-radio-field"
                                    />
                                    <span class="custom-radio-span"></span>
                                </div>
                                <label for="active" class="db-field-label">{{
                                    $t("label.active")
                                }}</label>
                            </div>
                            <div class="db-field-radio">
                                <div class="custom-radio">
                                    <input
                                        :value="enums.statusEnum.INACTIVE"
                                        v-model="props.form.status"
                                        type="radio"
                                        id="inactive"
                                        class="custom-radio-field"
                                    />
                                    <span class="custom-radio-span"></span>
                                </div>
                                <label for="inactive" class="db-field-label">{{
                                    $t("label.inactive")
                                }}</label>
                            </div>
                        </div>
                        <small class="db-field-alert" v-if="errors.status">{{
                            errors.status[0]
                        }}</small>
                    </div>

                    <div class="form-col-12 sm:form-col-6">
                        <label for="password" class="db-field-title required">{{
                            $t("label.password")
                        }}</label>
                        <input
                            v-model="props.form.password"
                            v-bind:class="errors.password ? 'invalid' : ''"
                            type="password"
                            id="password"
                            class="db-field-control"
                            autocomplete="off"
                        />
                        <small class="db-field-alert" v-if="errors.password">{{
                            errors.password[0]
                        }}</small>
                    </div>

                    <div class="form-col-12 sm:form-col-6">
                        <label
                            for="password_confirmation"
                            class="db-field-title required"
                            >{{ $t("label.password_confirmation") }}</label
                        >
                        <input
                            v-model="props.form.password_confirmation"
                            v-bind:class="
                                errors.password_confirmation ? 'invalid' : ''
                            "
                            type="password"
                            id="password_confirmation"
                            class="db-field-control"
                            autocomplete="off"
                        />
                        <small
                            class="db-field-alert"
                            v-if="errors.password_confirmation"
                            >{{ errors.password_confirmation[0] }}</small
                        >
                    </div>

                    <!-- * Rol -->
                    <div class="form-col-12 sm:form-col-6">
                        <label for="role_id" class="db-field-title required">{{
                            $t("label.role")
                        }}</label>

                        <Select
                            class="db-field-control"
                            id="role_id"
                            v-bind:class="errors.role_id ? 'invalid' : ''"
                            v-model="props.form.role_id"
                            :options="roles"
                            optionLabel="name"
                            optionValue="id"
                            placeholder="--"
                            :showClear="true"
                        />
                        <small class="db-field-alert" v-if="errors.role_id">{{
                            errors.role_id[0]
                        }}</small>
                    </div>

                    <div
                        class="form-col-12 sm:form-col-6"
                        v-if="branches.length > 1"
                    >
                        <label
                            class="db-field-title required"
                            for="branch_id"
                            >{{ $t("label.branch_id") }}</label
                        >
                        <div class="db-field-radio-group">
                            <div class="db-field-radio">
                                <div class="custom-radio">
                                    <input
                                        class="custom-radio-field"
                                        v-model="props.form.branch_id"
                                        type="radio"
                                        v-bind:class="
                                            errors.branch_id ? 'is-invalid' : ''
                                        "
                                        id="current_branch"
                                        :value="defaultAccess.branch_id"
                                        :checked="
                                            props.form.branch_id === '' ||
                                            props.form.branch_id === null ||
                                            props.form.branch_id ===
                                                defaultAccess.branch_id
                                        "
                                    />
                                    <span class="custom-radio-span"></span>
                                </div>
                                <label
                                    for="current_branch"
                                    class="db-field-label"
                                    >{{ $t("label.current_branch") }}</label
                                >
                            </div>
                            <div class="db-field-radio">
                                <div class="custom-radio">
                                    <input
                                        class="custom-radio-field"
                                        v-model="props.form.branch_id"
                                        type="radio"
                                        v-bind:class="
                                            errors.branch_id ? 'is-invalid' : ''
                                        "
                                        id="all_branch"
                                        :value="0"
                                        :checked="props.form.branch_id === 0"
                                    />
                                    <span class="custom-radio-span"></span>
                                </div>
                                <label
                                    for="all_branch"
                                    class="db-field-label"
                                    >{{ $t("label.all_branch") }}</label
                                >
                            </div>
                        </div>
                    </div>

                    <div class="form-col-12">
                        <div class="mt-4 flex flex-wrap gap-3">
                            <button
                                type="submit"
                                class="db-btn bg-primary py-2 text-white"
                            >
                                <i class="lab lab-save"></i>
                                <span>{{ $t("label.save") }}</span>
                            </button>
                            <button
                                type="button"
                                class="modal-btn-outline modal-close"
                                @click="reset"
                            >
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
import Select from 'primevue/select';
import statusEnum from "../../../enums/modules/statusEnum";
import alertService from "../../../services/alertService";
import appService from "../../../services/appService";
import { useBranchStore } from "../../../stores/branch";
import { useCountryCodeStore } from "@/stores/countryCode.js";
import { useCompanyStore } from "@/stores/company.js";
import { ref, reactive, computed, onMounted } from 'vue';
import { useStore } from '../../../stores/index';

const store = useStore();
const branchStore = useBranchStore();
const countryCodeStore = useCountryCodeStore();
const companyStore = useCompanyStore();

const props = defineProps(['props']);

const loading = reactive({
    isActive: false,
});
const addButton = reactive({
    title: $t("button.add_user"),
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

const defaultAccess = computed(() => {
    return store.getters["defaultAccess/show"];
});
const branches = computed(() => {
    return branchStore.lists;
});
const roles = computed(() => {
    return store.getters["role/lists"];
});

onMounted(async () => {
    loading.isActive = true;
    store.dispatch("defaultAccess/show");

    branchStore.fetchLists({
        order_column: "id",
        order_type: "asc",
        status: statusEnum.ACTIVE,
    });
    store.dispatch("role/lists", {
        order_column: "id",
        order_type: "asc",
        excepts: "1|2|3|4|5",
    });

    const companyRes = await companyStore.companyInstance();
    const res = await countryCodeStore.adminCodeShow(
        companyRes?.country?.iso3,
    );
    if (props.props.form.country_code === "") {
        props.props.form.country_code = res?.data?.data?.calling_code;
        country_code.value = res?.data?.data?.calling_code;
    }
    flag.value = res?.data?.data?.flag;
});

const phoneNumber = (e) => {
    return appService.phoneNumber(e);
};
const reset = () => {
    appService.sideDrawerHide();
    store.dispatch("employee/reset");
    errors.value = {};
    props.props.form = {
        name: "",
        email: "",
        phone: "",
        password: "",
        password_confirmation: "",
        branch_id: defaultAccess.value.branch_id,
        status: statusEnum.ACTIVE,
        role_id: null,
        country_code: country_code.value,
    };
};
const save = () => {
    try {
        const tempId = store.getters["employee/temp"].temp_id;
        loading.isActive = true;
        store
            .dispatch("employee/save", props)
            .then((res) => {
                appService.sideDrawerHide();
                loading.isActive = false;
                alertService.successFlip(
                    tempId === null ? 0 : 1,
                    $t("menu.employees"),
                );
                props.props.form = {
                    name: "",
                    email: "",
                    phone: "",
                    password: "",
                    password_confirmation: "",
                    branch_id: defaultAccess.value.branch_id,
                    status: statusEnum.ACTIVE,
                    role_id: null,
                    country_code: country_code.value,
                };
                errors.value = {};
            })
            .catch((err) => {
                loading.isActive = false;
                errors.value = err.response.data.errors;
            });
    } catch (err) {
        loading.isActive = false;
        alertService.error(err);
    }
};

defineExpose({
    phoneNumber,
    reset,
    save,
    loading,
    addButton,
    enums,
    errors,
    flag,
    country_code,
    defaultAccess,
    branches,
    roles,
});
</script>
