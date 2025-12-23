<template>
    <LoadingComponent :props="loading"/>

    <div class="db-card db-tab-div active">
        <div class="db-card-header border-none">
            <h3 class="db-card-title">{{ $t("menu.taxes") }}</h3>
            <div class="db-card-filter">
                <TableLimitComponent :method="list" :search="props.search" :page="paginationPage"/>
                <TaxCreateComponent :props="props"/>
            </div>
        </div>

        <div class="db-table-responsive">
            <table class="db-table stripe">
                <thead class="db-table-head">
                <tr class="db-table-head-tr">
                    <th class="db-table-head-th">{{ $t("label.name") }}</th>
                    <th class="db-table-head-th">{{ $t("label.code") }}</th>
                    <th class="db-table-head-th">
                        {{ $t("label.tax_rate") }}
                    </th>
                    <th class="db-table-head-th">{{ $t('label.status') }}</th>
                    <th class="db-table-head-th">
                        {{ $t("label.action") }}
                    </th>
                </tr>
                </thead>
                <tbody class="db-table-body" v-if="taxes.length > 0">
                <tr class="db-table-body-tr" v-for="tax in taxes" :key="tax">
                    <td class="db-table-body-td">
                        {{ tax.name }}
                    </td>
                    <td class="db-table-body-td">
                        {{ tax.code }}
                    </td>
                    <td class="db-table-body-td">
                        {{ tax.tax_currency_rate }}
                    </td>
                    <td class="db-table-body-td">
                            <span :class="statusClass(tax.status)">
                                {{ enums.statusEnumArray[tax.status] }}
                            </span>
                    </td>
                    <td class="db-table-body-td">
                        <div class="flex justify-start items-center sm:items-start sm:justify-start gap-1.5">
                            <SmModalEditComponent @click="edit(tax)"/>
                            <SmDeleteComponent @click="destroy(tax.id)"/>
                        </div>
                    </td>
                </tr>
                </tbody>
            </table>
        </div>

        <div class="flex items-center justify-between border-t border-gray-200 bg-white px-4 py-6">
            <PaginationSMBox :pagination="pagination" :method="list"/>
            <div class="hidden sm:flex sm:flex-1 sm:items-center sm:justify-between">
                <PaginationTextComponent :props="{ page: paginationPage }"/>
                <PaginationBox :pagination="pagination" :method="list"/>
            </div>
        </div>
    </div>
</template>
<script setup>
import LoadingComponent from "../../components/LoadingComponent.vue";
import TaxCreateComponent from "./TaxCreateComponent.vue";
import alertService from "../../../../services/alertService";
import PaginationTextComponent from "../../components/pagination/PaginationTextComponent.vue";
import PaginationBox from "../../components/pagination/PaginationBox.vue";
import PaginationSMBox from "../../components/pagination/PaginationSMBox.vue";
import appService from "../../../../services/appService";
import TableLimitComponent from "../../components/TableLimitComponent.vue";
import SmDeleteComponent from "../../components/buttons/SmDeleteComponent.vue";
import SmModalEditComponent from "../../components/buttons/SmModalEditComponent.vue";
import taxTypeEnum from "../../../../enums/modules/taxTypeEnum";
import statusEnum from "../../../../enums/modules/statusEnum";
import { ref, reactive, onMounted, computed } from 'vue';
import { useI18n } from 'vue-i18n';
import { useTaxStore } from "../../../../stores/index";

const { t } = useI18n();
const $t = t;

const taxStore = useTaxStore();

const loading = reactive({
    isActive: false,
});
const enums = reactive({
    taxTypeEnum: taxTypeEnum,
    taxTypeEnumArray: {
        [taxTypeEnum.FIXED]: $t("label.fixed"),
        [taxTypeEnum.PERCENTAGE]: $t("label.percentage"),
    },
    statusEnum: statusEnum,
    statusEnumArray: {
        [statusEnum.ACTIVE]: $t("label.active"),
        [statusEnum.INACTIVE]: $t("label.inactive")
    }
});
const props = reactive({
    form: {
        name: "",
        code: "",
        tax_rate: "",
        status: statusEnum.ACTIVE,
    },
    search: {
        paginate: 1,
        page: 1,
        per_page: 10,
        order_column: "id",
        order_type: "desc",
    },
});

const taxes = computed(() => taxStore.lists);
const pagination = computed(() => taxStore.pagination);
const paginationPage = computed(() => taxStore.page);

const statusClass = (status) => {
    return appService.statusClass(status);
};
const textShortener = (text, number = 30) => {
    return appService.textShortener(text, number);
};
const list = (page = 1) => {
    loading.isActive = true;
    props.search.page = page;
    taxStore.listsAction(props.search)
        .then((res) => {
            loading.isActive = false;
        })
        .catch((err) => {
            loading.isActive = false;
        });
};
const edit = (tax) => {
    appService.modalShow();
    loading.isActive = true;
    taxStore.edit(tax.id);
    props.form = {
        name: tax.name,
        code: tax.code,
        tax_rate: tax.tax_currency_rate,
        status: tax.status,
    };
    loading.isActive = false;
};
const destroy = (id) => {
    appService.destroyConfirmation().then((res) => {
        try {
            loading.isActive = true;
            taxStore.destroyAction({
                id: id,
                search: props.search,
            }).then((res) => {
                loading.isActive = false;
                alertService.successFlip(
                    null,
                    $t("menu.taxes")
                );
            }).catch((err) => {
                loading.isActive = false;
                alertService.error(err.response.data.message);
            });
        } catch (err) {
            loading.isActive = false;
            alertService.error(err.response.data.message);
        }
    }).catch((err) => {
        loading.isActive = false;
    });
};

onMounted(() => {
    list();
});
</script>
