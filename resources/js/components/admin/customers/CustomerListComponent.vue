<script setup>
import { ref, reactive, computed, onMounted, nextTick } from "vue";
import LoadingComponent from "../components/LoadingComponent.vue";
import ModalCustomerCreate from "./ModalCustomerCreate.vue";
import alertService from "../../../services/alertService";
import PaginationTextComponent from "../components/pagination/PaginationTextComponent.vue";
import PaginationBox from "../components/pagination/PaginationBox.vue";
import PaginationSMBox from "../components/pagination/PaginationSMBox.vue";
import appService from "../../../services/appService";
import TableLimitComponent from "../components/TableLimitComponent.vue";
import SmIconDeleteComponent from "../components/buttons/SmIconDeleteComponent.vue";
import FilterComponent from "../components/buttons/collapse/FilterComponent.vue";
import ExportComponent from "../components/buttons/export/ExportComponent.vue";
import PrintComponent from "../components/buttons/export/PrintComponent.vue";
import ExcelComponent from "../components/buttons/export/ExcelComponent.vue";
import { useCountryCodeStore } from "@/stores/countryCode.js";
import { useCompanyStore } from "@/stores/company.js";
import {
  useCustomerStore,
  useDefaultAccessStore,
  useGlobalStateStore,
} from "@/stores/index";
import { useI18n } from "vue-i18n";
import { useToastServiceTenant } from "@/services/useToastServiceTenant";
import { useToastHandlerTenantStore } from "@/stores/tenant/toast_handler";
import ModalConfirmDelete from "@/components/frontend/components/ModalConfirmDelete.vue";

const { t: $t } = useI18n();
const customerStore = useCustomerStore();
const defaultAccessStore = useDefaultAccessStore();
const countryCodeStore = useCountryCodeStore();
const companyStore = useCompanyStore();
const globalState = useGlobalStateStore();

const toastService = useToastServiceTenant();
const toastHandlerTenantStore = useToastHandlerTenantStore();

// Template refs
const customerId = ref(null);
const showDeleteModal = ref(false);
const modalCustomerCreateRef = ref(null);
const isEditMode = ref(false);
const selectedCustomer = ref(null);

const loading = reactive({
  isActive: false,
});

const printObj = reactive({
  id: "print",
  popTitle: $t("menu.customers"),
});
const props = reactive({
  form: {
    id: "",
    // status: statusEnum.ACTIVE,
    name: "",
    nif: "",
    address: "",
    cod_country: 782,
    codigo_state: "",
    city_id: "",
    zip_code: "",
    country_code: "",
    phone: "",
    email: "",
  },
  search: {
    id: "",
    paginate: 1,
    page: 1,
    per_page: 10,
    order_column: "id",
    order_type: "desc",
    name: "",
    nif: "",
    email: "",
    phone: "",
    // status: null,
  },
  errors: {},
});
const flag = ref("");
const country_code = ref("");

const defaultAccess = computed(() => defaultAccessStore.show);
const customers = computed(() => customerStore.lists);
const pagination = computed(() => customerStore.pagination);
const paginationPage = computed(() => customerStore.page);
const countryCodeComputed = computed(() => countryCodeStore.codeShow);

const permissionChecker = (e) => {
  return appService.permissionChecker(e);
};

const phoneNumber = (e) => {
  return appService.phoneNumber(e);
};
const textShortener = (text, number = 30) => {
  return appService.textShortener(text, number);
};
const search = () => {
  props.search.page = 1;
  list(1);
};
const clear = () => {
  props.search.paginate = 1;
  props.search.page = 1;
  props.search.name = "";
  props.search.nif = "";
  props.search.email = "";
  props.search.phone = "";
  // props.search.status = null;
  props.search.branch_id = null;
  list(1);
};

const list = async (page = 1) => {
  globalState.isLoading = true;
  loading.isActive = true;
  props.search.page = page;
  try {
    await customerStore.fetchListGraphql(props.search);
  } catch (err) {
    //
  } finally {
    loading.isActive = false;
    globalState.isLoading = false;
  }
};

const edit = async (customer) => {
  isEditMode.value = true;
  selectedCustomer.value = customer;
  appService.modalShow("#customerModal");
  customerStore.current_customer = customer;
  modalCustomerCreateRef.value.listar();
};

const destroy = async (id) => {
  let res;

  // Verificar si solo hay 1 elemento en la página actual antes de eliminar
  const currentPageHasOnlyOneItem = customers.value.length === 1;
  globalState.isLoading = true;

  try {
    loading.isActive = true;
    res = await customerStore.destroyAction({
      id: id,
      search: props.search,
    });

    infoModalHide();

    // Si solo había 1 elemento en la página actual y no estamos en la página 1
    if (currentPageHasOnlyOneItem && props.search.page > 1) {
      // Ir a la página anterior
      props.search.page = props.search.page - 1;
      await list(props.search.page);
    }
  } catch (err) {
    res = err;
  } finally {
    loading.isActive = false;
    globalState.isLoading = false;
    toastHandlerTenantStore.handleAlertRes(
      res,
      $t("message.customer_deleted_successfully"),
    );
  }
};

const xls = async () => {
  globalState.isLoading = true;
  loading.isActive = true;
  try {
    const res = await customerStore.exportAction(props.search);
    const blob = new Blob([res.data], {
      type: "application/vnd.openxmlformats-officedocument.spreadsheetml.sheet",
    });
    const link = document.createElement("a");
    link.href = URL.createObjectURL(blob);
    link.download = $t("menu.customers");
    link.click();
    URL.revokeObjectURL(link.href);
  } catch (err) {
    alertService.error(err.response.data.message);
  } finally {
    loading.isActive = false;
    globalState.isLoading = false;
  }
};

const infoModalShow = (customerIdLocal) => {
  customerId.value = customerIdLocal;
  showDeleteModal.value = true;
};

const infoModalHide = () => {
  customerId.value = null;
  showDeleteModal.value = false;
};

const openCreateModal = () => {
  isEditMode.value = false;
  selectedCustomer.value = null;
  appService.modalShow("#customerModal");
};

const closeCustomerModal = () => {
  appService.modalHide("#customerModal");
  isEditMode.value = false;
  selectedCustomer.value = null;
};

const handleCustomerCreated = () => {
  clear();
};

const handleCustomerUpdated = () => {
  list();
};

const confirmDestroy = () => {
  destroy(customerId.value);
};

onMounted(async () => {
  globalState.isLoading = true;
  loading.isActive = true;
  toastHandlerTenantStore.toastServiceTenant = toastService;

  await list();

  defaultAccessStore.show;

  const companyRes = await companyStore.companyInstance();

  const res = await countryCodeStore.adminCodeShow(companyRes?.country?.iso3);

  if (country_code.value === "") {
    country_code.value = res?.data?.data?.calling_code;
  }

  flag.value = res?.data?.data?.flag;

  loading.isActive = false;
  globalState.isLoading = false;
});
</script>

<template>
  <LoadingComponent :props="loading" />
  <div class="col-12">
    <div class="db-card">
      <div class="db-card-header border-none">
        <h3 class="db-card-title">{{ $t("menu.customers") }}</h3>
        <div class="db-card-filter">
          <TableLimitComponent
            :method="list"
            :search="props.search"
            :page="paginationPage"
          />
          <FilterComponent />
          <div class="dropdown-group">
            <ExportComponent />
            <div class="dropdown-list db-card-filter-dropdown-list">
              <PrintComponent :props="printObj" />
              <ExcelComponent :method="xls" />
            </div>
          </div>
          <button
            v-if="permissionChecker('customers_create')"
            class="db-btn bg-primary py-2 text-white"
            data-modal="#customerModal"
            @click="openCreateModal"
          >
            <i class="lab lab-plus"></i>
            <span>{{ $t("button.add_customer") }}</span>
          </button>
        </div>
      </div>

      <!-- Filter -->
      <div class="table-filter-div">
        <form class="mb-5 p-4 sm:p-5" @submit.prevent="search">
          <div class="row">
            <div class="col-12 sm:col-6 md:col-4 xl:col-3">
              <label for="searchName" class="db-field-title after:hidden">{{
                $t("label.name")
              }}</label>
              <input
                id="searchName"
                v-model="props.search.name"
                type="text"
                class="db-field-control"
                @keyup.enter="search"
              />
            </div>
            <div class="col-12 sm:col-6 md:col-4 xl:col-3">
              <label for="searchNif" class="db-field-title after:hidden">{{
                $t("label.nif")
              }}</label>
              <input
                id="searchNif"
                v-model="props.search.nif"
                type="text"
                class="db-field-control"
                @keyup.enter="search"
              />
            </div>
            <div class="col-12 sm:col-6 md:col-4 xl:col-3">
              <label for="searchEmail" class="db-field-title after:hidden">{{
                $t("label.email")
              }}</label>
              <input
                id="searchEmail"
                v-model="props.search.email"
                type="text"
                class="db-field-control"
                @keyup.enter="search"
              />
            </div>

            <div class="col-12 sm:col-6 md:col-4 xl:col-3">
              <label for="searchPhone" class="db-field-title after:hidden">{{
                $t("label.phone")
              }}</label>
              <div class="db-field-control flex items-center">
                <div class="dropdown-group w-fit flex-shrink-0">
                  <button
                    type="button"
                    class="dropdown-btn flex items-center gap-1"
                  >
                    {{ flag }}
                    <span class="flex-shrink-0 whitespace-nowrap text-xs">
                      {{ country_code }}
                    </span>
                  </button>
                </div>
                <input
                  id="searchPhone"
                  v-model="props.search.phone"
                  v-on:keypress="phoneNumber($event)"
                  type="text"
                  class="h-full w-full pl-2 text-sm"
                  @keyup.enter="search"
                />
              </div>
            </div>

            <div class="col-12">
              <div class="mt-4 flex flex-wrap gap-3">
                <button type="submit" class="db-btn bg-primary py-2 text-white">
                  <i class="lab lab-search-line lab-font-size-16"></i>
                  <span>{{ $t("button.search") }}</span>
                </button>
                <button
                  type="button"
                  class="db-btn bg-gray-600 py-2 text-white"
                  @click="clear"
                >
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
              <th class="db-table-head-th">
                {{ $t("label.name") }}
              </th>
              <th class="db-table-head-th">
                {{ $t("label.nif") }}
              </th>
              <th class="db-table-head-th">
                {{ $t("label.email") }}
              </th>
              <th class="db-table-head-th">
                {{ $t("label.phone") }}
              </th>
              <th
                class="db-table-head-th hidden-print"
                v-if="
                  permissionChecker('customers_show') ||
                  permissionChecker('customers_edit') ||
                  permissionChecker('customers_delete')
                "
              >
                {{ $t("label.action") }}
              </th>
            </tr>
          </thead>
          <tbody class="db-table-body" v-if="customers.length > 0">
            <tr
              class="db-table-body-tr"
              v-for="customer in customers"
              :key="customer.id"
            >
              <td class="db-table-body-td">
                {{ textShortener(customer?.user_customer?.name, 20) }}
              </td>
              <td class="db-table-body-td">
                {{ customer?.user_customer?.nif }}
              </td>
              <td class="db-table-body-td">
                {{ customer?.user_customer?.email }}
              </td>
              <td class="db-table-body-td">
                {{
                  customer?.user_customer?.phone &&
                  customer?.user_customer?.phone !== ""
                    ? customer?.user_customer.country_code +
                      "" +
                      customer?.user_customer?.phone
                    : "Sin número agregado"
                }}
              </td>
              <td
                class="db-table-body-td hidden-print"
                v-if="
                  permissionChecker('customers_show') ||
                  permissionChecker('customers_edit') ||
                  permissionChecker('customers_delete')
                "
              >
                <div
                  class="flex items-center justify-start gap-1.5 sm:items-start sm:justify-start"
                >
                  <button
                    class="db-table-action edit"
                    data-modal="#customerModal"
                    @click="edit(customer)"
                    v-if="
                      permissionChecker('customers_edit') &&
                      customer?.user_customer?.is_mobile === false
                    "
                  >
                    <i class="lab lab-edit-line"></i>
                    <span class="db-tooltip">{{ $t("button.edit") }}</span>
                  </button>
                  <SmIconDeleteComponent
                    @click.stop="infoModalShow(customer.id)"
                    v-if="permissionChecker('customers_delete')"
                  />
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <div
        class="flex items-center justify-between border-t border-gray-200 bg-white px-4 py-6"
      >
        <PaginationSMBox :pagination="pagination" :method="list" />
        <div
          class="hidden sm:flex sm:flex-1 sm:items-center sm:justify-between"
        >
          <PaginationTextComponent :props="{ page: paginationPage }" />
          <PaginationBox :pagination="pagination" :method="list" />
        </div>
      </div>
    </div>
  </div>

  <!-- Modal para confirmar eliminación -->
  <ModalConfirmDelete
    :is-visible="showDeleteModal"
    :message="$t('label.confirm_delete_customer')"
    @confirm="confirmDestroy"
    @cancel="infoModalHide"
  />

  <!-- Modal para crear/editar cliente -->
  <ModalCustomerCreate
    ref="modalCustomerCreateRef"
    :customer-data="selectedCustomer"
    :is-edit-mode="isEditMode"
    :search-params="props.search"
    @created="handleCustomerCreated"
    @updated="handleCustomerUpdated"
  />
</template>

<style scoped>
@media print {
  .hidden-print {
    display: none !important;
  }
}
</style>
