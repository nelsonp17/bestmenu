<template>
    <div class="col-12">
        <div class="db-card">
            <div class="db-card-header border-none">
                <h3 class="db-card-title">{{ $t("menu.table_orders") }}</h3>
                <div class="db-card-filter">
                    <TableLimitComponent :method="list" :search="props.search" :page="pagination" />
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
                <form class="mb-5 p-4 sm:p-5" @submit.prevent="search">
                    <div class="row">
                        <div class="col-12 sm:col-6 md:col-4 xl:col-3">
                            <label for="order_id" class="db-field-title after:hidden">{{ $t("label.order_id") }}</label>
                            <input id="order_id" v-model="props.search.serial" type="text"
                                class="db-field-control" />
                        </div>

                        <div class="col-12 sm:col-6 md:col-4 xl:col-3">
                            <label for="searchStatus" class="db-field-title after:hidden">{{ $t("label.status")
                            }}</label>
                            <Select class="db-field-control" id="searchStatus" v-model="props.search.status" :options="[
                                { id: 'pending', name: $t('label.pending') },
                                { id: 'accept', name: $t('label.accept') },
                                { id: 'processing', name: $t('label.processing') },
                                { id: 'delivered', name: $t('label.delivered') },
                                { id: 'rejected', name: $t('label.rejected') },
                            ]" optionLabel="name" optionValue="id" placeholder="--" />
                        </div>

                        <div class="col-12 sm:col-6 md:col-4 xl:col-3">
                            <label for="user_id" class="db-field-title">{{ $t("label.customer") }}</label>
                            <Select class="db-field-control" id="user_id" v-model="props.search.user_id"
                                :options="customers" optionLabel="name" optionValue="id" placeholder="--" :filter="true" />
                        </div>

                        <div class="col-12 sm:col-6 md:col-4 xl:col-3">
                            <label for="searchStartDate" class="db-field-title after:hidden">{{ $t("label.from_date")
                            }}</label>
                            <DatePicker v-model="props.search.from_date" showIcon name="from_date" fluid />
                        </div>

                        <div class="col-12 sm:col-6 md:col-4 xl:col-3">
                            <label for="searchStartDate" class="db-field-title after:hidden">{{ $t("label.to_date")
                            }}</label>
                            <DatePicker v-model="props.search.to_date" showIcon name="to_date" fluid />
                        </div>

                        <div class="col-12">
                            <div class="mt-4 flex flex-wrap gap-3">
                                <button class="db-btn bg-primary py-2 text-white">
                                    <i class="lab lab-search-line lab-font-size-16"></i>
                                    <span>{{ $t("button.search") }}</span>
                                </button>
                                <button class="db-btn bg-gray-600 py-2 text-white" @click="clear">
                                    <i class="lab lab-cross-line-2 lab-font-size-22"></i>
                                    <span>{{ $t("button.clear") }}</span>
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
                            <th class="db-table-head-th">{{ $t("label.order_id") }}</th>
                            <th class="db-table-head-th">{{ $t("label.date") }}</th>
                            <th class="db-table-head-th">{{ $t("label.order_type") }}</th>
                            <th class="db-table-head-th">{{ $t("label.customer") }}</th>
                            <th class="db-table-head-th">{{ $t("label.amount") }}</th>
                            <th class="db-table-head-th">{{ $t("label.status") }}</th>
                            <th class="db-table-head-th hidden-print">
                                {{ $t("label.action") }}
                            </th>
                        </tr>
                    </thead>
                    <tbody class="db-table-body" v-if="orders.length > 0">
                        <tr class="db-table-body-tr" v-for="order in orders" :key="order.id">
                            <td class="db-table-body-td">{{ order.serial }}</td>
                            <td class="db-table-body-td">{{ order.order_datetime }}</td>
                            <td class="db-table-body-td">
                                {{order.type_order}}
                            </td>
                            <td class="db-table-body-td">
                                {{ textShortener(order.customer.name, 20) }}
                            </td>
                            <td class="db-table-body-td">{{ order.total }} € </td>
                            <td class="db-table-body-td">
                                {{ order.status }}
                            </td>
                            <td class="db-table-body-td hidden-print">
                                <div class="flex items-center justify-start gap-1.5 sm:items-start sm:justify-start">
                                    <SmIconViewComponent :link="'admin.table.order.show'" :id="order.id"
                                     />
                                    <SmIconEmailComponent />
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
import { ref, reactive, computed, onMounted } from "vue";
import { useI18n } from "vue-i18n";
import Select from "primevue/select";
import DatePicker from "primevue/datepicker";
import PaginationTextComponent from "../components/pagination/PaginationTextComponent.vue";
import PaginationBox from "../components/pagination/PaginationBox.vue";
import PaginationSMBox from "../components/pagination/PaginationSMBox.vue";
import TableLimitComponent from "../components/TableLimitComponent.vue";
import SmIconViewComponent from "../components/buttons/SmIconViewComponent.vue";
import FilterComponent from "../components/buttons/collapse/FilterComponent.vue";
import ExportComponent from "../components/buttons/export/ExportComponent.vue";
import ExcelComponent from "../components/buttons/export/ExcelComponent.vue";
import PrintComponent from "../components/buttons/export/PrintComponent.vue";
import SmIconEmailComponent from "../components/buttons/SmIconEmailComponent.vue";
import statusEnum from "../../../enums/modules/statusEnum";
import alertService from "../../../services/alertService";
import appService from "../../../services/appService";
import { useTableOrderStore, useUserStore, useGlobalStateStore } from "../../../stores";

const { t: $t } = useI18n();


const props = reactive({
    form: { date: null },
    search: {
        paginate: 1,
        page: 1,
        per_page: 10,
        order_column: "id",
        order_by: "desc",
        serial: "",
        status: null,
        to_date: "",
        from_date: "",
    },
});


const printObj = reactive({
    id: "print",
    popTitle: $t("menu.table_orders"),
});


const tableOrderStore = useTableOrderStore();
const userStore = useUserStore();
const globalState = useGlobalStateStore();

const orders = computed(() => tableOrderStore.lists || []);
const customers = computed(() => userStore.lists || []);
const pagination = computed(() => tableOrderStore.pagination || []);
const paginationPage = computed(() => tableOrderStore.page || []);

const list = async (page = 1) => {
    globalState.isLoading = true;
    props.search.page = page;
    try {
        const searchProps = { ...props.search };
        if (searchProps.from_date instanceof Date) {
            searchProps.from_date = searchProps.from_date.toISOString().split('T')[0];
        }
        if (searchProps.to_date instanceof Date) {
            searchProps.to_date = searchProps.to_date.toISOString().split('T')[0];
        }
        await tableOrderStore.fetchLists(searchProps);
    } catch (err) {
        //
    } finally {
        globalState.isLoading = false;
    }
};

const textShortener = (text, number = 30) => appService.textShortener(text, number);

const search = async () => {
    globalState.isLoading = true;
    props.search.page = 1;
    try {
        const searchProps = { ...props.search };
        if (searchProps.from_date instanceof Date) {
            searchProps.from_date = searchProps.from_date.toISOString().split('T')[0];
        }
        if (searchProps.to_date instanceof Date) {
            searchProps.to_date = searchProps.to_date.toISOString().split('T')[0];
        }
        await tableOrderStore.fetchLists(searchProps);
    } catch (err) {
        //
    } finally {
        globalState.isLoading = false;
    }
};


const clear = () => {
    props.search.paginate = 1;
    props.search.page = 1;
    props.search.order_by = "desc";
    props.search.order_serial_no = "";
    props.search.status = null;
    props.search.from_date = "";
    props.search.to_date = "";
    props.search.user_id = null;
    props.form.date = null;
    list();
};

const xls = async () => {
    globalState.isLoading = true;
    try {
        const res = await tableOrderStore.exportAction(props.search);
        const blob = new Blob([res.data], { type: "application/vnd.openxmlformats-officedocument.spreadsheetml.sheet" });
        const link = document.createElement("a");
        link.href = URL.createObjectURL(blob);
        link.download = $t("menu.table_orders");
        link.click();
        URL.revokeObjectURL(link.href);
    } catch (err) {
        alertService.error(err.response.data.message);
    } finally {
        globalState.isLoading = false;
    }
};

onMounted(async () => {
    globalState.isLoading = true;
    await list();
    await userStore.fetchLists({
        order_column: "id",
        order_type: "asc",
        status: statusEnum.ACTIVE,
    });
    globalState.isLoading = false;
});
</script>