<template>
    <LoadingComponent :props="loading" />
    <div class="row">
        <div class="col-12">
            <BreadcrumbComponent />
        </div>

        <div class="col-12">
            <div class="db-card db-tab-div active">
                <div class="db-card-header border-none">
                    <h3 class="db-card-title">{{ $t('menu.credit_balance_report') }}</h3>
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
                    </div>
                </div>
                <div class="table-filter-div">
                    <form class="p-4 sm:p-5 mb-5" @submit.prevent="search">
                        <div class="row">
                            <div class="col-12 sm:col-6 md:col-4 xl:col-3">
                                <label for="searchName" class="db-field-title after:hidden">{{
                                    $t("label.name")
                                }}</label>
                                <input id="searchName" v-model="props.search.name" type="text" class="db-field-control" />
                            </div>
                            <div class="col-12 sm:col-6 md:col-4 xl:col-3">
                                <label for="searchEmail" class="db-field-title after:hidden">{{
                                    $t("label.email")
                                }}</label>
                                <input id="searchEmail" v-model="props.search.email" type="text" class="db-field-control" />
                            </div>
                            <div class="col-12 sm:col-6 md:col-4 xl:col-3">
                                <label for="searchPhone" class="db-field-title after:hidden">{{
                                    $t("label.phone")
                                }}</label>
                                <input id="searchPhone" v-model="props.search.phone" v-on:keypress="phoneNumber($event)"
                                    type="text" class="db-field-control" />
                            </div>
                            <div class="col-12 sm:col-6 md:col-4 xl:col-3">
                                <label for="role_id" class="db-field-title">{{
                                    $t("label.role")
                                }}</label>

                                <Select class="db-field-control" 
                                    id="role_id"
                                    v-model="props.search.role_id" 
                                    :options="roles"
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
                                <th class="db-table-head-th">{{ $t('label.name') }}</th>
                                <th class="db-table-head-th">{{ $t('label.email') }}</th>
                                <th class="db-table-head-th">{{ $t('label.phone') }}</th>
                                <th class="db-table-head-th">{{ $t('label.balance') }}</th>
                            </tr>
                        </thead>
                        <tbody class="db-table-body" v-if="creditBalanceReports.length > 0">
                            <tr class="db-table-body-tr" v-for="user in creditBalanceReports" :key="user">
                                <td class="db-table-body-td">{{ user.name }}</td>
                                <td class="db-table-body-td">{{ user.email }}</td>
                                <td class="db-table-body-td">{{ user.country_code + '' + user.phone }}</td>
                                <td class="db-table-body-td">{{ user.balance }}</td>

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
    </div>
</template>

<script setup>
import { ref, reactive, computed, onMounted } from 'vue';
import BreadcrumbComponent from "../components/BreadcrumbComponent.vue";
import LoadingComponent from "../components/LoadingComponent.vue";
import alertService from "../../../services/alertService";
import PaginationTextComponent from "../components/pagination/PaginationTextComponent.vue";
import PaginationBox from "../components/pagination/PaginationBox.vue";
import PaginationSMBox from "../components/pagination/PaginationSMBox.vue";
import appService from "../../../services/appService";
import TableLimitComponent from "../components/TableLimitComponent.vue";
import FilterComponent from "../components/buttons/collapse/FilterComponent.vue";
import ExportComponent from "../components/buttons/export/ExportComponent.vue";
import PrintComponent from "../components/buttons/export/PrintComponent.vue";
import ExcelComponent from "../components/buttons/export/ExcelComponent.vue";
import "@vuepic/vue-datepicker/dist/main.css";
import Select from 'primevue/select';
import { useI18n } from 'vue-i18n';
import { useCreditBalanceReportStore, useRoleStore, useGlobalStateStore } from '@/stores';

const { t: $t } = useI18n();
const creditBalanceReportStore = useCreditBalanceReportStore();
const roleStore = useRoleStore();
const globalState = useGlobalStateStore();

const loading = reactive({
    isActive: false
});
const printLoading = ref(true);
const printObj = reactive({
    id: "print",
    popTitle: $t('menu.credit_balance_report')
});
const props = reactive({
    search: {
        paginate: 1,
        page: 1,
        per_page: 10,
        order_column: 'id',
        name: "",
        email: "",
        phone: "",
        role_id: null,
        branch_id: null
    }
});

const creditBalanceReports = computed(() => creditBalanceReportStore.lists);
const pagination = computed(() => creditBalanceReportStore.pagination);
const paginationPage = computed(() => creditBalanceReportStore.page);
const roles = computed(() => roleStore.lists);

const phoneNumber = (e) => {
    return appService.phoneNumber(e);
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
    props.search.role_id = null;
    list();
};
const list = async (page = 1) => {
    globalState.isLoading = true;
    loading.isActive = true;
    props.search.page = page;
    try {
        await creditBalanceReportStore.listsAction(props.search);
    } catch (err) {
        //
    } finally {
        loading.isActive = false;
        globalState.isLoading = false;
    }
};

const xls = async () => {
    globalState.isLoading = true;
    loading.isActive = true;
    try {
        const res = await creditBalanceReportStore.exportAction(props.search);
        const blob = new Blob([res.data], { type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' });
        const link = document.createElement('a');
        link.href = URL.createObjectURL(blob);
        link.download = $t("menu.credit_balance_report");
        link.click();
        URL.revokeObjectURL(link.href);
    } catch (err) {
        alertService.error(err.response.data.message);
    } finally {
        loading.isActive = false;
        globalState.isLoading = false;
    }
};

onMounted(async () => {
    globalState.isLoading = true;
    await list();
    await roleStore.fetchLists({
        order_column: "id",
        order_type: "asc",
    });
    globalState.isLoading = false;
});
</script>

<style scoped>
@media print {
    .hidden-print {
        display: none !important;
    }
}
</style>
