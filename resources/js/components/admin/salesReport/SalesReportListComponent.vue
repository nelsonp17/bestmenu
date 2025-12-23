<template>
    <LoadingComponent :props="loading" />
    <div class="col-12">
        <div class="db-card db-tab-div active">
            <div class="db-card-header border-none">
                <h3 class="db-card-title">{{ $t('menu.sales_report') }}</h3>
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
                            <label for="order_id" class="db-field-title after:hidden">{{ $t('label.order_id') }}</label>
                            <input id="order_id" v-model="props.search.order_serial_no" type="text"
                                class="db-field-control">
                        </div>
                        <div class="col-12 sm:col-6 md:col-4 xl:col-3">
                            <label for="searchStatus" class="db-field-title after:hidden">{{
                                $t('label.status')
                            }}</label>
                            <Select
                                class="db-field-control f-b-custom-select"
                                id="searchStatus"
                                v-model="props.search.status"
                                :options="[
                                    { id: enums.orderStatusEnum.PENDING, name: $t('label.pending') },
                                    { id: enums.orderStatusEnum.ACCEPT, name: $t('label.accept') },
                                    { id: enums.orderStatusEnum.PROCESSING, name: $t('label.processing') },
                                    { id: enums.orderStatusEnum.OUT_FOR_DELIVERY, name: $t('label.out_for_delivery') },
                                    { id: enums.orderStatusEnum.DELIVERED, name: $t('label.delivered') },
                                    { id: enums.orderStatusEnum.CANCELED, name: $t('label.canceled') },
                                    { id: enums.orderStatusEnum.REJECTED, name: $t('label.rejected') },
                                    { id: enums.orderStatusEnum.RETURNED, name: $t('label.returned') }
                                ]"
                                optionLabel="name"
                                optionValue="id"
                                :filter="true"
                                placeholder="--"
                            ></Select>
                        </div>

                        <div class="col-12 sm:col-6 md:col-4 xl:col-3">
                            <label for="searchStartDate" class="db-field-title after:hidden">{{
                                $t('label.date')
                            }}</label>
                            <Datepicker hideInputIcon autoApply :enableTimePicker="false" utc="false"
                                @update:modelValue="handleDate" v-model="props.form.date" range
                                :preset-ranges="presetRanges">
                                <template #yearly="{ label, range, presetDateRange }">
                                    <span @click="presetDateRange(range)">{{ label }}</span>
                                </template>
                            </Datepicker>
                        </div>

                        <div class="col-12 sm:col-6 md:col-4 xl:col-3">
                            <label for="searchStatus" class="db-field-title after:hidden">{{
                                $t('label.paid_status')
                            }}</label>
                            <Select
                                class="db-field-control f-b-custom-select"
                                id="searchStatus"
                                v-model="props.search.payment_status"
                                :options="[
                                    { id: enums.paymentStatusEnum.PAID, name: $t('label.paid') },
                                    { id: enums.paymentStatusEnum.UNPAID, name: $t('label.unpaid') }
                                ]"
                                optionLabel="name"
                                optionValue="id"
                                :filter="true"
                                placeholder="--"
                            ></Select>
                        </div>

                        <div class="col-12 sm:col-6 md:col-4 xl:col-3">
                            <label for="searchStatus" class="db-field-title after:hidden">{{
                                $t('label.payment_type')
                            }}</label>
                            <Select
                                class="db-field-control f-b-custom-select"
                                id="searchStatus"
                                v-model="props.search.payment_method"
                                :options="paymentGateways"
                                optionLabel="name"
                                optionValue="id"
                                :filter="true"
                                placeholder="--"
                            ></Select>
                        </div>
                        <div class="col-12 sm:col-6 md:col-4 xl:col-3">
                            <label for="source" class="db-field-title after:hidden">{{
                                $t('label.source')
                            }}</label>
                            <Select
                                class="db-field-control f-b-custom-select"
                                id="source"
                                v-model="props.search.source"
                                :options="enums.sourceObject"
                                optionLabel="name"
                                optionValue="value"
                                :filter="true"
                                placeholder="--"
                            ></Select>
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
                            <th class="db-table-head-th">{{ $t('label.order_id') }}</th>
                            <th class="db-table-head-th">{{ $t('label.invoice_id') }}</th>
                            <th class="db-table-head-th">{{ $t('label.date') }}</th>
                            <th class="db-table-head-th">{{ $t('label.customer') }}</th>
                            <th class="db-table-head-th">{{ $t('label.subtotal') }}</th>
                            <th class="db-table-head-th">{{ $t('label.iva') }} 10%</th>
                            <th class="db-table-head-th">{{ $t('label.total') }}</th>
                            <th class="db-table-head-th">{{ $t('label.payment_type') }}</th>
                            <th class="db-table-head-th">{{ $t('label.payment_status') }}</th>
                            <th class="db-table-head-th">{{ $t('label.document') }}</th>

                        </tr>
                    </thead>
                    <tbody class="db-table-body" v-if="salesReports.length > 0">
                        <tr class="db-table-body-tr" v-for="salesReport in salesReports" :key="salesReport">
                            <td class="db-table-body-td">{{ salesReport.order_serial_no }}</td>
                            <td class="db-table-body-td">{{ salesReport.id }}</td>
                            <td class="db-table-body-td">{{ formatDate(salesReport.order_datetime) }}</td>
                            <td class="db-table-body-td">{{ salesReport.customer.name }}</td>
                            <td class="db-table-body-td">{{ parseFloat(salesReport.subtotal) }}</td>
                            <td class="db-table-body-td">{{ salesReport.total_tax }}</td>

                            <td class="db-table-body-td">{{ salesReport.total_amount_price }}</td>
                            <td class="db-table-body-td">
                                <span v-if="salesReport.transaction">
                                    {{ salesReport.transaction.payment_method }}
                                </span>
                                <span v-else>
                                    {{ enums.paymentTypeEnumArray[salesReport.payment_method] }}
                                </span>
                            </td>
                            <td class="db-table-body-td">
                                <span :class="statusClass(salesReport.payment_status)">
                                    {{ enums.paymentStatusEnumArray[salesReport.payment_status] }}
                                </span>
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
import alertService from "../../../services/alertService";
import PaginationTextComponent from "../components/pagination/PaginationTextComponent.vue";
import PaginationBox from "../components/pagination/PaginationBox.vue";
import PaginationSMBox from "../components/pagination/PaginationSMBox.vue";
import appService from "../../../services/appService";
import paymentStatusEnum from "../../../enums/modules/paymentStatusEnum";
import orderStatusEnum from "../../../enums/modules/orderStatusEnum";
import paymentTypeEnum from "../../../enums/modules/paymentTypeEnum";
import TableLimitComponent from "../components/TableLimitComponent.vue";
import FilterComponent from "../components/buttons/collapse/FilterComponent.vue";
import ExportComponent from "../components/buttons/export/ExportComponent.vue";
import print from 'vue3-print-nb';
import PrintComponent from "../components/buttons/export/PrintComponent.vue";
import ExcelComponent from "../components/buttons/export/ExcelComponent.vue";
import Datepicker from "@vuepic/vue-datepicker";
import "@vuepic/vue-datepicker/dist/main.css";
import { ref, reactive, computed, onMounted } from 'vue';
import { endOfMonth, endOfYear, startOfMonth, startOfYear, subMonths } from 'date-fns';
import SmIconViewComponent from "../components/buttons/SmIconViewComponent.vue";
import statusEnum from "../../../enums/modules/statusEnum";
import sourceEnum from "../../../enums/modules/sourceEnum";
import Select from 'primevue/select';
import { useI18n } from 'vue-i18n';
import { useSalesReportStore, usePaymentGatewayStore, useGlobalStateStore } from '../../../stores/index';

const { t: $t } = useI18n();
const salesReportStore = useSalesReportStore();
const paymentGatewayStore = usePaymentGatewayStore();
const globalState = useGlobalStateStore();

const date = ref();

const presetRanges = ref([
    { label: 'Today', range: [new Date(), new Date()] },
    { label: 'This month', range: [startOfMonth(new Date()), endOfMonth(new Date())] },
    {
        label: 'Last month',
        range: [startOfMonth(subMonths(new Date(), 1)), endOfMonth(subMonths(new Date(), 1))],
    },
    { label: 'This year', range: [startOfYear(new Date()), endOfYear(new Date())] },
    {
        label: 'This year (slot)',
        range: [startOfYear(new Date()), endOfYear(new Date())],
        slot: 'yearly',
    },
]);

const loading = reactive({
    isActive: false
});

const enums = reactive({
    paymentStatusEnum: paymentStatusEnum,
    paymentTypeEnum: paymentTypeEnum,
    orderStatusEnum: orderStatusEnum,
    sourceEnum: sourceEnum,
    paymentStatusEnumArray: {
        [paymentStatusEnum.PAID]: $t("label.paid"),
        [paymentStatusEnum.UNPAID]: $t("label.unpaid")
    },
    paymentTypeEnumArray: {
        [paymentTypeEnum.CASH_ON_DELIVERY]: $t("label.cash_on_delivery"),
        [paymentTypeEnum.E_WALLET]: $t("label.e_wallet"),
        [paymentTypeEnum.PAYPAL]: $t("label.paypal"),
        [paymentTypeEnum.GOOGLE_PAY]: $t("menu.google_pay"),
        [paymentTypeEnum.CREDIT]: $t("label.credit")
    },
    orderStatusEnumArray: {
        [orderStatusEnum.PENDING]: $t("label.pending"),
        [orderStatusEnum.ACCEPT]: $t("label.accept"),
        [orderStatusEnum.PROCESSING]: $t("label.processing"),
        [orderStatusEnum.OUT_FOR_DELIVERY]: $t("label.out_for_delivery"),
        [orderStatusEnum.DELIVERED]: $t("label.delivered"),
        [orderStatusEnum.CANCELED]: $t("label.canceled"),
        [orderStatusEnum.REJECTED]: $t("label.rejected"),
        [orderStatusEnum.RETURNED]: $t("label.returned")
    },
    sourceObject: [
        {
            name: $t("label.web"),
            value: sourceEnum.WEB,
        },
        {
            name: $t("label.app"),
            value: sourceEnum.APP,
        },
        {
            name: $t("label.pos"),
            value: sourceEnum.POS,
        },
    ],
});

const printLoading = ref(true);
const printObj = reactive({
    id: "print",
    popTitle: $t('menu.sales_report')
});

const props = reactive({
    form: {
        date: null,
    },
    search: {
        paginate: 1,
        page: 1,
        per_page: 10,
        order_column: 'id',
        payment_status: 5,
        payment_method: null,
        order_serial_no: "",
        status: null,
        from_date: "",
        to_date: "",
        source: null,
    }
});

const salesReports = computed(() => salesReportStore.lists);
const pagination = computed(() => salesReportStore.pagination);
const paginationPage = computed(() => salesReportStore.page);
const paymentGateways = computed(() => paymentGatewayStore.lists);

onMounted(async () => {
    globalState.isLoading = true;
    await list();
    await paymentGatewayStore.fetchLists({
        order_column: 'id',
        order_type: 'asc',
        status: statusEnum.ACTIVE,
        payment_status: 5
    });
    globalState.isLoading = false;
});

function formatDate(datetime) {
    return datetime.split(',')[0];
}

function floatNumber(e) {
    return appService.floatNumber(e);
}

function statusClass(status) {
    return appService.statusClass(status);
}

function textShortener(text, number = 30) {
    return appService.textShortener(text, number);
}

function search() {
    list();
}

function handleDate(e) {
    if (e) {
        props.search.from_date = e[0];
        props.search.to_date = e[1];
    } else {
        props.form.date = null;
        props.search.from_date = null;
        props.search.to_date = null;

    }
}

function clear() {
    props.search.paginate = 1;
    props.search.page = 1;
    props.search.order_serial_no = "";
    props.search.payment_status = null;
    props.search.payment_method = null;
    props.search.status = null;
    props.search.from_date = "";
    props.search.to_date = "";
    props.search.source = null;
    list();
}

async function list(page = 1) {
    globalState.isLoading = true;
    loading.isActive = true;
    props.search.page = page;
    try {
        await salesReportStore.fetchLists(props.search);
    } catch (err) {
        //
    } finally {
        loading.isActive = false;
        globalState.isLoading = false;
    }
}

async function xls() {
    globalState.isLoading = true;
    loading.isActive = true;
    try {
        const res = await salesReportStore.export(props.search);
        const blob = new Blob([res.data], { type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' });
        const link = document.createElement('a');
        link.href = URL.createObjectURL(blob);
        link.download = $t("menu.sales_report");
        link.click();
        URL.revokeObjectURL(link.href);
    } catch (err) {
        alertService.error(err.response.data.message);
    } finally {
        loading.isActive = false;
        globalState.isLoading = false;
    }
}
</script>
<style scoped>
@media print {
    .hidden-print {
        display: none !important;
    }
}
</style>
