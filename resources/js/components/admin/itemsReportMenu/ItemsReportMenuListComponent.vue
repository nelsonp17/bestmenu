<template>
    <LoadingComponent :props="loading" />
    <div class="col-12">
        <div class="db-card db-tab-div active">
            <div class="db-card-header border-none">
                <h3 class="db-card-title">{{ $t('menu.items_report_menu') }}</h3>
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
                            <label for="item_category_id" class="db-field-title required">{{
                                $t("label.category")
                            }}</label>

                            <Select
                                class="db-field-control"
                                id="item_category_id"
                                v-model="props.search.item_category_id"
                                :options="itemCategories"
                                optionLabel="name"
                                optionValue="id"
                                placeholder="--"
                            />
                        </div>

                        <div class="col-12 sm:col-6 md:col-4 xl:col-3">
                            <label for="item_type" class="db-field-title after:hidden">{{
                                $t('label.type')
                            }}</label>
                            <Select
                                class="db-field-control"
                                id="item_type"
                                v-model="props.search.item_type"
                                :options="[
                                    { id: enums.itemTypeEnum.VEG, name: $t('label.veg') },
                                    { id: enums.itemTypeEnum.NON_VEG, name: $t('label.non_veg') }
                                ]"
                                optionLabel="name"
                                optionValue="id"
                                placeholder="--"
                            />
                        </div>

                        <div class="col-12 sm:col-6 md:col-4 xl:col-3">
                            <label for="name" class="db-field-title required">{{
                                $t("label.name")
                            }}</label>

                            <Select
                                class="db-field-control"
                                id="name"
                                v-model="props.search.name"
                                :options="items"
                                optionLabel="name"
                                optionValue="name"
                                placeholder="--"
                            />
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
                            <th class="db-table-head-th">{{ $t('label.category') }}</th>
                            <th class="db-table-head-th">{{ $t('label.type') }}</th>
                            <th class="db-table-head-th">{{ $t('label.quantity') }}</th>
                        </tr>
                    </thead>
                    <tbody class="db-table-body" v-if="itemsReports.length > 0">
                        <tr class="db-table-body-tr" v-for="itemsReport in itemsReports" :key="itemsReport">
                            <td class="db-table-body-td">{{ itemsReport.name }}</td>
                            <td class="db-table-body-td">{{ itemsReport.category_name }}</td>
                            <td class="db-table-body-td">
                                {{ enums.itemTypeEnumArray[itemsReport.item_type] }}
                            </td>
                            <td class="db-table-body-td">{{ itemsReport.order }}</td>
                        </tr>
                    </tbody>

                    <tfoot class="db-table-foot border-t" v-if="itemsReports.length > 0">
                        <tr>
                            <td class="db-table-body-td">{{ $t('label.total') }}</td>
                            <td></td>
                            <td></td>
                            <td class="db-table-body-td"> {{ subTotal(itemsReports) }}</td>
                        </tr>
                    </tfoot>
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
import itemTypeEnum from "../../../enums/modules/itemTypeEnum";
import paymentTypeEnum from "../../../enums/modules/paymentTypeEnum";
import TableLimitComponent from "../components/TableLimitComponent.vue";
import FilterComponent from "../components/buttons/collapse/FilterComponent.vue";
import ExportComponent from "../components/buttons/export/ExportComponent.vue";
// import print from 'vue3-print-nb';
import PrintComponent from "../components/buttons/export/PrintComponent.vue";
import ExcelComponent from "../components/buttons/export/ExcelComponent.vue";
import Datepicker from "@vuepic/vue-datepicker";
import "@vuepic/vue-datepicker/dist/main.css";
import { ref, reactive, computed, onMounted } from 'vue';
import { endOfMonth, endOfYear, startOfMonth, startOfYear, subMonths } from 'date-fns';
import SmIconViewComponent from "../components/buttons/SmIconViewComponent.vue";
import Select from 'primevue/select';
import { useI18n } from 'vue-i18n';
// import statusEnum from "../../../enums/modules/statusEnum";
import { useMenuFoodStore } from '../../../stores/menuFood.js';
import { useItemCategoryStore } from '../../../stores/itemCategory.js';
import { useMenuFoodsReportStore } from '../../../stores/articlesReport.js';

const { t: $t } = useI18n();

const menuFoodStore = useMenuFoodStore();
const itemCategoryStore = useItemCategoryStore();
const menuFoodsReportStore = useMenuFoodsReportStore();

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
    itemTypeEnum: itemTypeEnum,
    paymentTypeEnum: paymentTypeEnum,
    itemTypeEnumArray: {
        [itemTypeEnum.VEG]: $t("label.veg"),
        [itemTypeEnum.NON_VEG]: $t("label.non_veg")
    },
    paymentTypeEnumArray: {
        [paymentTypeEnum.CASH_ON_DELIVERY]: $t("label.cash_on_delivery"),
        [paymentTypeEnum.E_WALLET]: $t("label.e_wallet"),
        [paymentTypeEnum.PAYPAL]: $t("label.paypal")
    },
});

const printLoading = ref(true);

const printObj = reactive({
    id: "print",
    popTitle: $t('menu.menu_foods_report')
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
        name: null,
        item_category_id: null,
        item_type: null,
        from_date: "",
        to_date: "",
    }
});

const itemsReports = computed(() => menuFoodsReportStore.lists);
const items = computed(() => menuFoodsReportStore.lists);
const itemCategories = computed(() => itemCategoryStore.lists);
const pagination = computed(() => menuFoodsReportStore.pagination);
const paginationPage = computed(() => menuFoodsReportStore.page);

const floatNumber = (e) => {
    return appService.floatNumber(e);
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

const clear = () => {
    props.search.paginate = 1;
    props.search.page = 1;
    props.search.name = null;
    props.search.item_category_id = null;
    props.search.item_type = null;
    props.search.from_date = "";
    props.search.to_date = "";
    list();
};

const list = (page = 1) => {
    loading.isActive = true;
    props.search.page = page;
    menuFoodsReportStore.fetchLists(props.search).then(res => {
        loading.isActive = false;
    }).catch((err) => {
        loading.isActive = false;
    });
};

const xls = () => {
    loading.isActive = true;
    menuFoodsReportStore.export(props.search).then(res => {
        loading.isActive = false;
        const blob = new Blob([res.data], { type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' });
        const link = document.createElement('a');
        link.href = URL.createObjectURL(blob);
        link.download = $t("menu.items_report_menu");
        link.click();
        URL.revokeObjectURL(link.href);
    }).catch((err) => {
        loading.isActive = false;
        alertService.error(err.response.data.message);
    });
};

onMounted(() => {
    list();
    loading.isActive = true;
    props.search.page = 1;
    menuFoodStore.fetchLists(props.search).then(res => {
        loading.isActive = false;
    }).catch((err) => {
        loading.isActive = false;
    });
    itemCategoryStore.fetchLists(props.search).then(res => {
        loading.isActive = false;
    }).catch((err) => {
        loading.isActive = false;
    });
});
</script>
<style scoped>
@media print {
    .hidden-print {
        display: none !important;
    }
}

.active{
    overflow: visible;
}
</style>
