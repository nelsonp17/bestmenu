<template>
    <div class="col-12">
        <div class="db-card db-tab-div active">
            <div class="db-card-header border-none">
                <h3 class="db-card-title">
                    {{ $t("menu.items_report_letter") }}
                </h3>
                <div class="db-card-filter">
                    <TableLimitComponent
                        :method="list"
                        :search="props.search"
                        :page="paginationPage"
                    />
                    <FilterComponent :multiple="true" table-id="table-filter-item" />
                    <div class="dropdown-group">
                        <ExportComponent />
                        <div class="dropdown-list db-card-filter-dropdown-list">
                            <PrintComponent :props="printObj" />
                            <ExcelComponent :method="xls" />
                        </div>
                    </div>
                </div>
            </div>
            <div class="table-filter-div" id="table-filter-item">
                <form class="mb-5 p-4 sm:p-5" @submit.prevent="search">
                    <div class="row">
                        <div class="col-12 sm:col-6 md:col-4 xl:col-3">
                            <label for="name" class="db-field-title required">
                                {{ $t("label.name") }}
                            </label>

                            <Select
                                showClear
                                class="db-field-control"
                                v-model="props.search.name"
                                :options="items"
                                placeholder="--"
                                inputId="name"
                                filter
                            />
                        </div>

                        <div class="col-12 sm:col-6 md:col-4 xl:col-3">
                            <label
                                for="searchStartDate"
                                class="db-field-title after:hidden"
                                >{{ $t("label.date") }}</label
                            >
                            <Datepicker
                                hideInputIcon
                                autoApply
                                :enableTimePicker="false"
                                utc="false"
                                @update:modelValue="handleDate"
                                v-model="props.form.date"
                                range
                                :preset-ranges="presetRanges"
                                text-input
                            >
                                <template
                                    #yearly="{ label, range, presetDateRange }"
                                >
                                    <span @click="presetDateRange(range)">{{
                                        label
                                    }}</span>
                                </template>
                            </Datepicker>
                        </div>

                        <div class="col-12">
                            <div class="mt-4 flex flex-wrap gap-3">
                                <button
                                    class="db-btn bg-primary py-2 text-white"
                                >
                                    <i
                                        class="lab lab-search-line lab-font-size-16"
                                    ></i>
                                    <span>{{ $t("button.search") }}</span>
                                </button>
                                <button
                                    class="db-btn bg-gray-600 py-2 text-white"
                                    @click="clear"
                                >
                                    <i
                                        class="lab lab-cross-line-2 lab-font-size-22"
                                    ></i>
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
                            <th class="db-table-head-th">
                                {{ $t("label.name") }}
                            </th>
                            <th class="db-table-head-th">
                                {{ $t("label.tax") }}
                            </th>
                            <th class="db-table-head-th">
                                {{ $t("label.price") }}
                            </th>
                            <th class="db-table-head-th">
                                {{ $t("label.quantity") }}
                            </th>
                        </tr>
                    </thead>
                    <tbody class="db-table-body" v-if="reports.length > 0">
                        <tr
                            class="db-table-body-tr"
                            v-for="(itemsReport, i) in reports"
                            :key="i"
                        >
                            <td class="db-table-body-td">
                                {{ itemsReport.name }}
                            </td>
                            <td class="db-table-body-td">
                                {{ itemsReport.tax?.tax_currency_rate }}%
                            </td>
                            <td class="db-table-body-td">
                                {{ itemsReport.currency_price }}
                            </td>
                            <td class="db-table-body-td">
                                {{ itemsReport.order }}
                            </td>
                        </tr>
                    </tbody>

                    <tfoot
                        class="db-table-foot border-t"
                        v-if="reports.length > 0"
                    >
                        <tr>
                            <td class="db-table-body-td">
                                {{ $t("label.total") }}
                            </td>
                            <td></td>
                            <td></td>
                            <td class="db-table-body-td">
                                {{ subTotal(reports) }}
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <div
                class="flex items-center justify-between border-t border-gray-200 bg-white px-4 py-6"
            >
                <PaginationSMBox :pagination="pagination" :method="list" />
                <div
                    class="hidden sm:flex sm:flex-1 sm:items-center sm:justify-between"
                >
                    <PaginationTextComponent
                        :props="{ page: paginationPage }"
                    />
                    <PaginationBox
                        :pagination="paginationPage"
                        :method="list"
                    />
                </div>
            </div>
        </div>
    </div>
</template>
<script setup>
import PaginationTextComponent from "../components/pagination/PaginationTextComponent.vue";
import PaginationBox from "../components/pagination/PaginationBox.vue";
import PaginationSMBox from "../components/pagination/PaginationSMBox.vue";
import appService from "../../../services/appService";
import categoryEnum from "../../../enums/modules/categoryEnum";
import paymentTypeEnum from "../../../enums/modules/paymentTypeEnum";
import TableLimitComponent from "../components/TableLimitComponent.vue";
import FilterComponent from "../components/buttons/collapse/FilterComponent.vue";
import ExportComponent from "../components/buttons/export/ExportComponent.vue";
import PrintComponent from "../components/buttons/export/PrintComponent.vue";
import ExcelComponent from "../components/buttons/export/ExcelComponent.vue";
import Datepicker from "@vuepic/vue-datepicker";

import "@vuepic/vue-datepicker/dist/main.css";
import { computed, reactive, ref } from "vue";
import {
    endOfMonth,
    endOfYear,
    startOfMonth,
    startOfYear,
    subMonths,
} from "date-fns";
import Select from "primevue/select";
import { useArticlesReport } from "@/stores/articlesReport";
import { useI18n } from "vue-i18n";

const { t: $t } = useI18n();

const props = defineProps(["list", "search", "form", "loading", 'xls']);
const date = ref();
const articlesReport = useArticlesReport();
const presetRanges = ref([
    { label: "Today", range: [new Date(), new Date()] },
    {
        label: "This month",
        range: [startOfMonth(new Date()), endOfMonth(new Date())],
    },
    {
        label: "Last month",
        range: [
            startOfMonth(subMonths(new Date(), 1)),
            endOfMonth(subMonths(new Date(), 1)),
        ],
    },
    {
        label: "This year",
        range: [startOfYear(new Date()), endOfYear(new Date())],
    },
    {
        label: "This year (slot)",
        range: [startOfYear(new Date()), endOfYear(new Date())],
        slot: "yearly",
    },
]);
const enums = reactive({
    categoryEnum: categoryEnum,
    paymentTypeEnum: paymentTypeEnum,
    paymentTypeEnumArray: {
        [paymentTypeEnum.CASH_ON_DELIVERY]: $t("label.cash_on_delivery"),
        [paymentTypeEnum.E_WALLET]: $t("label.e_wallet"),
        [paymentTypeEnum.PAYPAL]: $t("label.paypal"),
    },
});
const printLoading = ref(true);
const printObj = ref({
    id: "print",
    popTitle: $t("menu.items_report_letter"),
});
const reports = computed(() => articlesReport.items.lists);
const items = computed(() => articlesReport.items.nameList.map((value)=>value.name));
const pagination = computed(() => {
    return JSON.parse(JSON.stringify(articlesReport.items.pagination));
});
const paginationPage = computed(() => articlesReport.items.page);

const floatNumber = (e) => appService.floatNumber(e);
const statusClass = (status) => appService.statusClass(status);
const textShortener = (text, number = 30) => appService.textShortener(text, number);
const search = async () => await props.list();
const handleDate = (e) => {
    if (e) {
        props.search.from_date = e[0];
        props.search.to_date = e[1];
    } else {
        props.form.date = null;
        props.search.from_date = null;
        props.search.to_date = null;
    }
};
const subTotal = (items) => {
    return items.reduce((acc, ele) => {
        return acc + parseInt(ele.order);
    }, 0);
};
const clear = async () => {
    props.search.paginate = 1;
    props.search.page = 1;
    props.search.name = null;
    props.search.category = null;
    props.search.from_date = "";
    props.search.to_date = "";
    await props.list();
};

</script>
<style scoped>
@media print {
    .hidden-print {
        display: none !important;
    }
}

.active {
    overflow: visible;
}
</style>
