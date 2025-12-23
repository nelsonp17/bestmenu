<template>
    <LoadingComponent :props="loading" />
    <div class="col-12">
        <div class="db-card">
            <div class="db-card-header border-none">
                <h3 class="db-card-title">{{ $t("menu.superadmin") }}</h3>
                <div class="db-card-filter">
                    <TableLimitComponent :method="list" :search="props.search" :page="paginationPage" />
                    <FilterComponent />
                    <div class="dropdown-group">
                        <ExportComponent />
                        <div class="dropdown-list db-card-filter-dropdown-list">
                            <PrintComponent :props="printObj" />
                            <ExcelComponent :method="xls" />
                        </div>
                    </div>
                    <AdministratorCreateComponent :props="props" v-if="permissionChecker('administrators_create')" />
                </div>
            </div>

            <div class="table-filter-div">
                <form class="p-4 sm:p-5 mb-5" @submit.prevent="search">
                    <div class="row">
                        <div class="col-12 sm:col-6 md:col-4 xl:col-3">
                            <label for="searchName" class="db-field-title after:hidden">{{ $t('label.name') }}</label>
                            <input id="searchName" v-model="props.search.name" type="text" class="db-field-control">
                        </div>
                        <div class="col-12 sm:col-6 md:col-4 xl:col-3">
                            <label for="searchEmail" class="db-field-title after:hidden">{{ $t('label.email') }}</label>
                            <input id="searchEmail" v-model="props.search.email" type="text" class="db-field-control">
                        </div>
                        <div class="col-12 sm:col-6 md:col-4 xl:col-3">
                            <label for="searchPhone" class="db-field-title after:hidden">{{ $t('label.phone') }}</label>
                            <input id="searchPhone" v-model="props.search.phone" v-on:keypress="phoneNumber($event)"
                                type="text" class="db-field-control">
                        </div>

                        <div class="col-12 sm:col-6 md:col-4 xl:col-3">
                            <label for="searchStatus" class="db-field-title after:hidden">{{
                                $t('label.status')
                            }}</label>
                            <Select class="db-field-control" id="searchStatus"
                                v-model="props.search.status" 
                                :options="[
                                    { id: enums.statusEnum.ACTIVE, name: $t('label.active') },
                                    { id: enums.statusEnum.INACTIVE, name: $t('label.inactive') }
                                ]"
                                optionLabel="name" 
                                optionValue="id"
                                placeholder="--" />
                        </div>

                        <div class="col-12 sm:col-6 md:col-4 xl:col-3" v-if="branches.length > 1">
                            <label for="searchBranch" class="db-field-title after:hidden">
                                {{ $t('label.branch') }}
                            </label>
                            <Select class="db-field-control" id="searchBranch"
                                v-model="props.search.branch_id"
                                :options="[
                                    { id: defaultAccess.branch_id, name: $t('label.current_branch') }, 
                                    { id: 0, name: $t('label.all_branch') }
                                ]"
                                optionLabel="name" 
                                optionValue="id"
                                placeholder="--" />
                        </div>

                        <div class="col-12">
                            <div class="flex flex-wrap gap-3 mt-4">
                                <button class="db-btn py-2 text-white bg-primary">
                                    <i class="lab lab-search-line lab-font-size-16"></i>
                                    <span>{{ $t('button.search') }}</span>
                                </button>
                                <button class="db-btn py-2 text-white bg-gray-600" @click="clear">
                                    <i class="lab lab-cross-line-2 lab-font-size-22"></i>
                                    <span>{{ $t('button.clear') }}</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="db-table-responsive">
                <table class="db-table stripe" id="print">
                    <thead class="db-table-head">
                        <tr class="db-table-head-tr">
                            <th class="db-table-head-th">
                                {{ $t("label.name") }}
                            </th>
                            <th class="db-table-head-th">
                                {{ $t("label.email") }}
                            </th>
                            <th class="db-table-head-th">
                                {{ $t("label.phone") }}
                            </th>
                            <th class="db-table-head-th">
                                {{ $t("label.status") }}
                            </th>
                            <th class="db-table-head-th hidden-print"
                                v-if="permissionChecker('administrators_show') || permissionChecker('administrators_edit') || permissionChecker('administrators_delete')">
                                {{ $t("label.action") }}
                            </th>
                        </tr>
                    </thead>
                    <tbody class="db-table-body" v-if="administrators.length > 0">
                        <tr class="db-table-body-tr" v-for="administrator in administrators" :key="administrator">
                            <td class="db-table-body-td">
                                {{ textShortener(administrator.name, 20) }}
                            </td>
                            <td class="db-table-body-td">
                                {{ administrator.email }}
                            </td>
                            <td class="db-table-body-td">
                                {{ administrator.country_code + '' + administrator.phone }}
                            </td>
                            <td class="db-table-body-td ">
                                <span :class="statusClass(administrator.status)">
                                    {{
                                        enums.statusEnumArray[administrator.status]
                                    }}
                                </span>
                            </td>
                            <td class="db-table-body-td hidden-print"
                                v-if="permissionChecker('administrators_show') || permissionChecker('administrators_edit') || permissionChecker('administrators_delete')">
                                <div class="flex justify-start items-center sm:items-start sm:justify-start gap-1.5">
                                    <SmIconViewComponent :link="'admin.administrators.show'" :id="administrator.id"
                                        v-if="permissionChecker('administrators_show')" />
                                    <SmIconSidebarModalEditComponent @click="edit(administrator)"
                                        v-if="permissionChecker('administrators_edit')" />
                                    <SmIconDeleteComponent @click="destroy(administrator.id)"
                                        v-if="administrator.id !== 1 && permissionChecker('administrators_delete')" />
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="flex items-center justify-between border-t border-gray-200 bg-white px-4 py-6">
                <PaginationSMBox :pagination="pagination" :method="list" />
                <div class="hidden sm:flex sm:flex-1 sm:items-center sm:justify-between">
                    <PaginationTextComponent :props="{ page: paginationPage }" />
                    <PaginationBox :pagination="pagination" :method="list" />
                </div>
            </div>
        </div>
    </div>
</template>
<script setup>
import LoadingComponent from "../components/LoadingComponent.vue";
import AdministratorCreateComponent from "./AdministratorCreateComponent.vue";
import alertService from "../../../services/alertService";
import PaginationTextComponent from "../components/pagination/PaginationTextComponent.vue";
import PaginationBox from "../components/pagination/PaginationBox.vue";
import PaginationSMBox from "../components/pagination/PaginationSMBox.vue";
import appService from "../../../services/appService";
import statusEnum from "../../../enums/modules/statusEnum";
import TableLimitComponent from "../components/TableLimitComponent.vue";
import SmIconDeleteComponent from "../components/buttons/SmIconDeleteComponent.vue";
import SmIconViewComponent from "../components/buttons/SmIconViewComponent.vue";
import SmIconSidebarModalEditComponent from "../components/buttons/SmIconSidebarModalEditComponent.vue";
import FilterComponent from "../components/buttons/collapse/FilterComponent.vue";
import ExportComponent from "../components/buttons/export/ExportComponent.vue";
import print from 'vue3-print-nb';
import PrintComponent from "../components/buttons/export/PrintComponent.vue";
import ExcelComponent from "../components/buttons/export/ExcelComponent.vue";
import { useBranchStore } from "../../../stores/branch";
import { useCountryCodeStore } from "@/stores/countryCode.js";
import { useCompanyStore } from "@/stores/company.js";
import Select from 'primevue/select';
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

const loading = reactive({
    isActive: false,
});
const enums = reactive({
    statusEnum: statusEnum,
    statusEnumArray: {
        [statusEnum.ACTIVE]: $t("label.active"),
        [statusEnum.INACTIVE]: $t("label.inactive"),
    },
});
const printLoading = ref(true);
const printObj = reactive({
    id: "print",
    popTitle: $t('menu.administrators')
});
const props = reactive({
    form: {
        name: "",
        email: "",
        phone: "",
        password: "",
        password_confirmation: "",
        branch_id: null,
        country_code: "",
        status: statusEnum.ACTIVE,
    },
    search: {
        paginate: 1,
        page: 1,
        per_page: 10,
        order_column: "id",
        order_type: "desc",
        name: "",
        email: "",
        phone: "",
        branch_id: null,
        status: null
    },
});
const country_code = ref("");
const flag = ref('');

const defaultAccess = computed(() => defaultAccessStore.show);
const branches = computed(() => branchStore.lists);
const administrators = computed(() => administratorStore.lists);
const pagination = computed(() => administratorStore.pagination);
const paginationPage = computed(() => administratorStore.page);

const permissionChecker = (e) => {
    return appService.permissionChecker(e);
};
const statusClass = (status) => {
    return appService.statusClass(status);
};
const textShortener = (text, number = 30) => {
    return appService.textShortener(text, number);
};
const search = () => {
    list();
};
const clear = () => {
    props.search.paginate = 1;
    props.search.page = 1;
    props.search.name = "";
    props.search.email = "";
    props.search.phone = "";
    props.search.branch_id = null;
    props.search.status = null;
    list();
};
const list = (page = 1) => {
    loading.isActive = true;
    props.search.page = page;
    administratorStore.listsAction(props.search)
        .then((res) => {
            loading.isActive = false;
        })
        .catch((err) => {
            loading.isActive = false;
        });
};
const edit = (administrator) => {
    appService.sideDrawerShow();
    loading.isActive = true;
    administratorStore.editAction(administrator.id)
        .then((res) => {
            loading.isActive = false;
            props.errors = {};
            props.form = {
                name: administrator.name,
                email: administrator.email,
                phone: administrator.phone,
                password: administrator.password,
                branch_id: administrator.branch_id === 0 ?
                    0 : administrator.branch_id,
                status: administrator.status,
                country_code: country_code.value,
            };
        })
        .catch((err) => {
            alertService.error(err.response.data.message);
        });
};
const destroy = (id) => {
    appService
        .destroyConfirmation()
        .then((res) => {
            try {
                loading.isActive = true;
                administratorStore.destroyAction({
                    id: id,
                    search: props.search,
                })
                    .then((res) => {
                        loading.isActive = false;
                        alertService.successFlip(
                            null,
                            $t("menu.administrators")
                        );
                    })
                    .catch((err) => {
                        loading.isActive = false;
                        alertService.error(err.response.data.message);
                    });
            } catch (err) {
                loading.isActive = false;
                alertService.error(err.response.data.message);
            }
        })
        .catch((err) => {
            loading.isActive = false;
        });
};

const xls = () => {
    loading.isActive = true;
    administratorStore.exportAction(props.search).then(res => {
        loading.isActive = false;
        const blob = new Blob([res.data], {
            type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
        });
        const link = document.createElement('a');
        link.href = URL.createObjectURL(blob);
        link.download = $t("menu.administrators");
        link.click();
        URL.revokeObjectURL(link.href);
    }).catch((err) => {
        loading.isActive = false;
        alertService.error(err.response.data.message);
    });
};

onMounted(async () => {
    list();
    defaultAccessStore.showAction();

    await branchStore.fetchLists({
        order_column: "id",
        order_type: "asc",
        status: statusEnum.ACTIVE,
    });

    const companyRes = await companyStore.companyInstance();
    const res = await countryCodeStore.adminCodeShow(companyRes?.country?.iso3);
    if (props.form.country_code === "") {
        props.form.country_code = res?.data?.data?.calling_code;
        country_code.value = res?.data?.data?.calling_code;
    }
    flag.value = res?.data?.data?.flag;

    loading.isActive = false;
});
</script>
<style scoped>
@media print {
    .hidden-print {
        display: none !important;
    }
}
</style>
