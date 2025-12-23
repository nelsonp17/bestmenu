<!-- eslint-disable vue/block-lang -->
<script setup>
import DiningTableCreateComponent from "./DiningTableCreateComponent.vue";
import alertService from "../../../services/alertService";
import PaginationTextComponent from "../components/pagination/PaginationTextComponent.vue";
import PaginationBox from "../components/pagination/PaginationBox.vue";
import PaginationSMBox from "../components/pagination/PaginationSMBox.vue";
import appService from "../../../services/appService";
import statusEnum from "../../../enums/modules/statusEnum";
import joinEnum from "../../../enums/modules/joinEnum";
import TableLimitComponent from "../components/TableLimitComponent.vue";
import SmIconDeleteComponent from "../components/buttons/SmIconDeleteComponent.vue";
import SmIconSidebarModalEditComponent from "../components/buttons/SmIconSidebarModalEditComponent.vue";
import SmIconQrCodeComponent from "../components/buttons/SmIconQrCodeComponent.vue";
import SmIconViewComponent from "../components/buttons/SmIconViewComponent.vue";
import ExportComponent from "../components/buttons/export/ExportComponent.vue";
import PrintComponent from "../components/buttons/export/PrintComponent.vue";
import ExcelComponent from "../components/buttons/export/ExcelComponent.vue";
import FilterComponent from "../components/buttons/collapse/FilterComponent.vue";
import {
  useZonesTableStore,
  useDiningTableStore,
  useBackendGlobalStateStore,
  useUserStore,
} from "@/stores";
import Select from "primevue/select";
import { ref, computed, onMounted, watch } from "vue";
import { useI18n } from "vue-i18n";
import { useToastServiceTenant } from "@/services/useToastServiceTenant";
import { useToastHandlerTenantStore } from "@/stores/tenant/toast_handler";
import ModalConfirmDelete from "@/components/frontend/components/ModalConfirmDelete.vue";
import { validateAndFormatNumber } from "@/tools/validated";
import { useGlobalStateStore } from "@/stores";

const { t: $t } = useI18n();

const zoneStore = useZonesTableStore();
const diningTableStore = useDiningTableStore();
const backendGlobalState = useBackendGlobalStateStore();
const userStore = useUserStore();
const toastService = useToastServiceTenant();
const toastHandlerTenantStore = useToastHandlerTenantStore();
const globalState = useGlobalStateStore();

const diningTableId = ref(null);
const showDeleteModal = ref(false);

const errors = ref({});
const enums = ref({
  statusEnum: statusEnum,
  statusEnumArray: {
    [statusEnum.ACTIVE]: $t("label.active"),
    [statusEnum.INACTIVE]: $t("label.inactive"),
  },

  joinEnum: joinEnum,
  joinEnumArray: {
    [joinEnum.YES]: $t("label.yes"),
    [joinEnum.NO]: $t("label.no"),
  },
});
const printObj = ref({
  id: "print",
  popTitle: $t("menu.dining_tables"),
});
const zoneProps = ref({
  search: {
    paginate: 0,
    order_column: "id",
    order_type: "asc",
  },
});
const props = ref({
  form: {
    table_number: "",
    minimum_capacity: "",
    maximum_capacity: "",
    description: "",
    user_id: [],
    zone_id: null,
    status: statusEnum.ACTIVE,
    join: joinEnum.YES,
    branch_id: null,
  },
  search: {
    paginate: 1,
    page: 1,
    per_page: 10,
    order_column: "id",
    order_type: "desc",

    branch_id: null,

    table_number: "",
    minimum_capacity: "",
    maximum_capacity: "",
    user_id: [],
    zone_id: null,
    status: null,
    join: null,
  },
});
const modalCancel = ref(null);

// Referencia al componente DiningTableCreateComponent
const diningTableCreateRef = ref(null);

const diningTables = computed(() => {
  return diningTableStore.lists || {};
});
const pagination = computed(() => {
  return diningTableStore.pagination || {};
});
const paginationPage = computed(() => {
  return diningTableStore.page || [];
});
const diningTableZones = computed(() => {
  return zoneStore.lists || [];
});
const branch = computed(() => {
  return backendGlobalState.branchShow || null;
});
const branchId = computed(() => {
  return backendGlobalState.branchShow?.id || null;
});

const zoneList = async () => {
  if (!branch.value || !branch.value.id) return;

  try {
    await zoneStore.fetchLists(zoneProps.value.search, branch.value.id);
  } catch (error) {
    console.error("Error loading zones:", error);
  }
};

const permissionChecker = (e) => {
  return appService.permissionChecker(e);
};

const numberOnly = (e) => {
  return appService.floatNumber(e);
};

const statusClass = (status) => {
  return appService.statusClass(status);
};

const validateAndFormatTableNumber = (event) => {
  const formatNumber = validateAndFormatNumber(event.target.value);

  event.target.value = formatNumber;
  props.value.search.table_number = formatNumber;

  // Limpiar error de table_number si existe
  if (errors && errors.value && errors.value.table_number) {
    delete errors.value.table_number;
  }
};

const validateAndFormatMinimumCapacity = (event) => {
  const formatNumber = validateAndFormatNumber(event.target.value);

  event.target.value = formatNumber;
  props.value.search.minimum_capacity = formatNumber;

  // Limpiar error de minimum_capacity si existe
  if (errors && errors.value && errors.value.minimum_capacity) {
    delete errors.value.minimum_capacity;
  }
};

const validateAndFormatMaximumCapacity = (event) => {
  const formatNumber = validateAndFormatNumber(event.target.value);

  event.target.value = formatNumber;
  props.value.search.maximum_capacity = formatNumber;

  // Limpiar error de maximum_capacity si existe
  if (errors && errors.value && errors.value.maximum_capacity) {
    delete errors.value.maximum_capacity;
  }
};

const search = () => {
  list();
};

const clear = () => {
  props.value.search.paginate = 1;
  props.value.search.page = 1;

  props.value.search.table_number = "";
  props.value.search.minimum_capacity = "";
  props.value.search.maximum_capacity = "";
  props.value.search.user_id = [];
  props.value.search.zone_id = null;
  props.value.search.status = null;
  props.value.search.join = null;
  list();
};

const list = async (page = 1) => {
  globalState.isLoading = true;
  props.value.search.page = page;
  props.value.search.branch_id = branchId.value;
  props.value.form.branch_id = branchId.value

  try {
    await diningTableStore.fetchLists(props.value.search);
  } catch (error) {
    console.error("Error fetching dining tables:", error);
  } finally {
    globalState.isLoading = false;
  }
};

const edit = async (diningTable) => {
  appService.sideDrawerShow();
  globalState.isLoading = true;

  try {
    diningTableStore.edit(diningTable.id);

    props.value.form = {
      table_number: diningTable.table_number,
      zone_id: diningTable.zone_id,
      minimum_capacity: diningTable.minimum_capacity,
      maximum_capacity: diningTable.maximum_capacity,
      status: diningTable.status,
      join: diningTable.join,
      description: diningTable.description,
      branch_id: diningTable.branch_id,
    };

    props.value.errors = {};

    // Llamar a la función para establecer el formulario original después de un pequeño delay
    // para asegurar que Vue haya actualizado el DOM
    setTimeout(() => {
      if (
        diningTableCreateRef.value &&
        diningTableCreateRef.value.initializeForEdit
      ) {
        diningTableCreateRef.value.initializeForEdit();
      }
    }, 100);
  } catch (error) {
    console.error("Error in edit:", error);
    alertService.error("Error al cargar los datos para editar");
  } finally {
    globalState.isLoading = false;
  }
};

const destroy = async (id) => {
  globalState.isLoading = true;
  let res = null;

  // Verificar si solo hay 1 elemento en la página actual antes de eliminar
  const currentPageHasOnlyOneItem = diningTables.value.length === 1;

  try {
    res = await diningTableStore.destroy({
      id: id,
      search: props.value.search,
    });

    infoModalHide();

    // Si solo había 1 elemento en la página actual y no estamos en la página 1
    if (currentPageHasOnlyOneItem && props.value.search.page > 1) {
      // Ir a la página anterior
      props.value.search.page = props.value.search.page - 1;
      list(props.value.search.page);
    }
  } catch (err) {
    res = err;
  } finally {
    globalState.isLoading = false;
    toastHandlerTenantStore.handleAlertRes(
      res,
      $t("message.dining_table_deleted_successfully"),
    );
  }
};

const xls = () => {
  globalState.isLoading = true;
  diningTableStore
    .export(props.value.search)
    .then((res) => {
      globalState.isLoading = false;
      const blob = new Blob([res.data], {
        type: "application/vnd.openxmlformats-officedocument.spreadsheetml.sheet",
      });
      const link = document.createElement("a");
      link.href = URL.createObjectURL(blob);
      link.download = $t("menu.dining_tables");
      link.click();
      URL.revokeObjectURL(link.href);
    })
    .catch((err) => {
      globalState.isLoading = false;
      alertService.error(err.response.data.message);
    });
};

const infoModalShow = (diningTableIdLocal) => {
  diningTableId.value = diningTableIdLocal;
  showDeleteModal.value = true;
};

const infoModalHide = () => {
  diningTableId.value = null;
  showDeleteModal.value = false;
};

const handleCreated = () => {
  // Refrescar la lista después de crear
  list();
};

const confirmDestroy = () => {
  destroy(diningTableId.value);
};

watch(
  () => branchId.value,
  (newBranch, oldBranch) => {
    if (newBranch != oldBranch) {
      list();
    }
  },
);

onMounted(async () => {
  if (branchId.value == null) return;
  globalState.isLoading = true;
  toastHandlerTenantStore.toastServiceTenant = toastService;

  props.value.search.page = 1;
  await zoneList();
  await list();
  globalState.isLoading = false;
});
</script>

<template>
  <div class="col-12">
    <div class="db-card">
      <div class="db-card-header border-none">
        <h3 class="db-card-title">{{ $t("menu.dining_tables") }}</h3>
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
          <DiningTableCreateComponent
            ref="diningTableCreateRef"
            :props="props"
            @created="handleCreated"
          />
        </div>
      </div>

      <!-- * Search -->
      <div class="table-filter-div">
        <form class="mb-5 p-4 sm:p-5" @submit.prevent="search">
          <div class="row">
            <!-- * Buscar por N° de Mesa -->
            <div class="col-12 sm:col-6 md:col-4 xl:col-3">
              <label for="table_number" class="db-field-title after:hidden">{{
                $t("label.table_number")
              }}</label>
              <input
                id="table_number"
                v-on:keypress="numberOnly($event)"
                v-model="props.search.table_number"
                type="text"
                class="db-field-control"
                :placeholder="$t('label.should_be_a_number')"
                @input="validateAndFormatTableNumber"
              />
            </div>

            <!-- * Zonas -->
            <div class="col-12 sm:col-6 md:col-4 xl:col-3">
              <label for="zone" class="db-field-title">{{
                $t("label.zone")
              }}</label>
              <Select
                class="db-field-control"
                id="menu_food_category_id"
                v-model="props.search.zone_id"
                :options="diningTableZones"
                optionLabel="name"
                optionValue="id"
                placeholder="--"
              />
            </div>

            <!-- * Buscar por Capacidad Máxima y Mínima -->
            <div class="col-12 sm:col-6 md:col-4 xl:col-3">
              <label for="size" class="db-field-title after:hidden">{{
                $t("label.minimum_capacity")
              }}</label>
              <input
                id="size"
                v-on:keypress="numberOnly($event)"
                v-model="props.search.minimum_capacity"
                type="text"
                class="db-field-control"
                :placeholder="$t('label.should_be_a_number')"
                @input="validateAndFormatMinimumCapacity"
              />
            </div>

            <div class="col-12 sm:col-6 md:col-4 xl:col-3">
              <label for="size" class="db-field-title after:hidden">{{
                $t("label.maximum_capacity")
              }}</label>
              <input
                id="size"
                v-on:keypress="numberOnly($event)"
                v-model="props.search.maximum_capacity"
                type="text"
                class="db-field-control"
                :placeholder="$t('label.should_be_a_number')"
                @input="validateAndFormatMaximumCapacity"
              />
            </div>

            <div class="col-12 sm:col-6 md:col-4 xl:col-3">
              <label for="searchStatus" class="db-field-title after:hidden">{{
                $t("label.status")
              }}</label>
              <Select
                class="db-field-control"
                id="searchStatus"
                v-model="props.search.status"
                :options="[
                  {
                    id: enums.statusEnum.ACTIVE,
                    name: $t('label.active'),
                  },
                  {
                    id: enums.statusEnum.INACTIVE,
                    name: $t('label.inactive'),
                  },
                ]"
                optionLabel="name"
                optionValue="id"
                placeholder="--"
              />
            </div>

            <div class="col-12">
              <div class="mt-4 flex flex-wrap gap-3">
                <button class="db-btn bg-primary py-2 text-white">
                  <i class="lab lab-search-line lab-font-size-16"></i>
                  <span>{{ $t("button.search") }}</span>
                </button>
                <button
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
                {{ $t("label.table_number") }}
              </th>

              <th class="db-table-head-th">
                {{ $t("label.zone") }}
              </th>

              <th class="db-table-head-th">
                {{ $t("label.minimum_capacity") }}
              </th>

              <th class="db-table-head-th">
                {{ $t("label.maximum_capacity") }}
              </th>

              <!-- <th class="db-table-head-th">
                {{ $t("label.waiter") }}
              </th> -->

              <th class="db-table-head-th">
                {{ $t("label.status") }}
              </th>
              <th class="db-table-head-th">
                {{ $t("label.availability") }}
              </th>
              <th
                class="db-table-head-th hidden-print"
                v-if="
                  permissionChecker('dining_tables_show') ||
                  permissionChecker('dining_tables_edit') ||
                  permissionChecker('dining_tables_delete')
                "
              >
                {{ $t("label.action") }}
              </th>
            </tr>
          </thead>
          <tbody class="db-table-body" v-if="diningTables.length > 0">
            <tr
              class="db-table-body-tr"
              v-for="diningTable in diningTables"
              :key="diningTable"
            >
              <td class="db-table-body-td">
                {{ diningTable.table_number }}
              </td>

              <td class="db-table-body-td">
                {{ diningTable.zone_name }}
              </td>

              <td class="db-table-body-td">
                {{ diningTable.minimum_capacity }}
              </td>

              <td class="db-table-body-td">
                {{ diningTable.maximum_capacity }}
              </td>

              <!-- <td class="db-table-body-td">
                <span
                  v-for="(waiter, waiterIndex) in diningTable.waiter"
                  :key="waiterIndex"
                >
                  {{ waiter.name
                  }}{{
                    waiterIndex < diningTable.waiter.length - 1 ? ",&nbsp;" : ""
                  }}
                </span>
              </td> -->

              <td class="db-table-body-td">
                <span :class="statusClass(diningTable.status)">
                  {{ enums.statusEnumArray[diningTable.status] }}
                </span>
              </td>

              <td class="db-table-body-td">
                <span>
                  {{ $t(`label.${diningTable.statuses.status}`) }}
                </span>
              </td>
              <td
                class="db-table-body-td hidden-print"
                v-if="
                  permissionChecker('dining_tables_show') ||
                  permissionChecker('dining_tables_edit') ||
                  permissionChecker('dining_tables_delete')
                "
              >
                <div
                  class="flex items-center justify-start gap-1.5 sm:items-start sm:justify-start"
                >
                  <SmIconQrCodeComponent
                    :link="'admin.diningTable.qr'"
                    :id="diningTable.id"
                    v-if="permissionChecker('dining_tables_show')"
                  />

                  <SmIconViewComponent
                    :link="'admin.diningTable.view'"
                    :id="diningTable.id"
                    v-if="permissionChecker('dining_tables_show')"
                  />

                  <SmIconSidebarModalEditComponent
                    @click="edit(diningTable)"
                    v-if="permissionChecker('dining_tables_edit')"
                  />
                  <SmIconDeleteComponent
                    v-if="permissionChecker('dining_tables_delete')"
                    @click.stop="infoModalShow(diningTable.id)"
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
    :message="$t('label.confirm_delete_dining_table')"
    @confirm="confirmDestroy"
    @cancel="infoModalHide"
  />
</template>

<style scoped>
@media print {
  .hidden-print {
    display: none !important;
  }
}
</style>
