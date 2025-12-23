<template>
    <LoadingComponent :props="loading" />
    <div class="db-card db-tab-div active">
        <div class="db-card-header border-none">
            <h3 class="db-card-title">{{ $t("label.address") }}</h3>
            <div class="db-card-filter">
                <TableLimitComponent :method="list" :search="address.search" :page="paginationPage" />
                <EmployeeAddressCreateComponent :props="address" />
            </div>
        </div>

        <div class="db-table-responsive">
            <table class="db-table stripe">
                <thead class="db-table-head">
                    <tr class="db-table-head-tr">
                        <th class="db-table-head-th">
                            {{ $t("label.label") }}
                        </th>
                        <th class="db-table-head-th">
                            {{ $t("label.address") }}
                        </th>
                        <th class="db-table-head-th">
                            {{ $t("label.apartment") }}
                        </th>
                        <th class="db-table-head-th">
                            {{ $t("label.action") }}
                        </th>
                    </tr>
                </thead>
                <tbody class="db-table-body" v-if="addresses.length > 0">
                    <tr class="db-table-body-tr" v-for="address in addresses" :key="address">
                        <td class="db-table-body-td">
                            {{ address.label }}
                        </td>
                        <td class="db-table-body-td">
                            {{ address.address }}
                        </td>
                        <td class="db-table-body-td">
                            {{ address.apartment }}
                        </td>
                        <td class="db-table-body-td">
                            <div class="flex justify-start items-center sm:items-start sm:justify-start gap-1.5">
                                <SmIconSidebarModalEditComponent @click="edit(address)" />
                                <SmIconDeleteComponent @click="destroy(address.id)" />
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
</template>

<script setup>
import alertService from "../../../../services/alertService";
import LoadingComponent from "../../components/LoadingComponent.vue";
import TableLimitComponent from "../../components/TableLimitComponent.vue";
import EmployeeAddressCreateComponent from "./EmployeeAddressCreateComponent.vue";
import appService from "../../../../services/appService";
import SmIconDeleteComponent from "../../components/buttons/SmIconDeleteComponent.vue";
import SmIconSidebarModalEditComponent from "../../components/buttons/SmIconSidebarModalEditComponent.vue";
import labelEnum from "../../../../enums/modules/labelEnum";
import PaginationTextComponent from "../../components/pagination/PaginationTextComponent.vue";
import PaginationBox from "../../components/pagination/PaginationBox.vue";
import PaginationSMBox from "../../components/pagination/PaginationSMBox.vue";
import { ref, reactive, computed, onMounted } from 'vue';
import { useRoute } from 'vue-router';
import { useStore } from '../../../../stores/index';

const store = useStore();
const route = useRoute();

const props = defineProps(["props"]);

const loading = reactive({
    isActive: false,
});
const address = reactive({
    form: {
        address: "",
        apartment: "",
        latitude: "",
        longitude: "",
        label: "",
    },
    search: {
        paginate: 1,
        page: 1,
        per_page: 10,
        order_column: "id",
        order_type: "desc",
    },
    status: false,
    switchLabel: "",
    isMap: false,
});

const addresses = computed(() => {
    return store.getters["employeeAddress/lists"];
});
const pagination = computed(() => {
    return store.getters["employeeAddress/pagination"];
});
const paginationPage = computed(() => {
    return store.getters["employeeAddress/page"];
});

onMounted(() => {
    list();
});

const list = (page = 1) => {
    loading.isActive = true;
    address.search.page = page;
    store
        .dispatch("employeeAddress/lists", {
            id: props.props,
            search: address.search,
        })
        .then((res) => {
            loading.isActive = false;
        })
        .catch((err) => {
            loading.isActive = false;
        });
};
const edit = (addressData) => {
    appService.modalShow();
    loading.isActive = true;
    store
        .dispatch("employeeAddress/edit", addressData.id)
        .then((res) => {
            loading.isActive = false;
            address.isMap = true;
            address.form = {
                address: addressData.address,
                apartment: addressData.apartment,
                latitude: addressData.latitude,
                longitude: addressData.longitude,
                label: addressData.label,
            };
            if (address.form.label === $t("label.home")) {
                address.status = false;
                address.switchLabel = labelEnum.HOME;
            } else if (address.form.label === $t("label.work")) {
                address.status = false;
                address.switchLabel = labelEnum.WORK;
            } else {
                address.status = true;
                address.switchLabel = labelEnum.OTHER;
            }
        })
        .catch((err) => {
            alertService.error(err.response.data.message);
        });
};
const destroy = (addressId) => {
    appService
        .destroyConfirmation()
        .then((res) => {
            try {
                loading.isActive = true;
                store
                    .dispatch("employeeAddress/destroy", {
                        id: props.props,
                        addressId: addressId,
                        search: address.search,
                    })
                    .then((res) => {
                        loading.isActive = false;
                        alertService.successFlip(null, $t("label.address"));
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

defineExpose({
    list,
    edit,
    destroy,
    loading,
    address,
    addresses,
    pagination,
    paginationPage,
});
</script>
