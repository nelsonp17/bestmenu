<!-- eslint-disable vue/block-lang -->
<script setup>
import StoolsCreateComponent from "./StoolsCreateComponent.vue";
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
  useZonesBarStore,
  useStoolsStore,
  useBackendGlobalStateStore,
  useGlobalStateStore,
} from "@/stores";
import Select from "primevue/select";
import { ref, computed, onMounted, watch } from "vue";
import { useI18n } from "vue-i18n";
import { useToastServiceTenant } from "@/services/useToastServiceTenant";
import { useToastHandlerTenantStore } from "@/stores/tenant/toast_handler";
import ModalConfirmDelete from "@/components/frontend/components/ModalConfirmDelete.vue";
import { validateAndFormatNumber } from "@/tools/validated";

const { t: $t } = useI18n();

const zoneStore = useZonesBarStore();
const stoolsStore = useStoolsStore();
const backendGlobalState = useBackendGlobalStateStore();
const toastService = useToastServiceTenant();
const toastHandlerTenantStore = useToastHandlerTenantStore();
const globalState = useGlobalStateStore();

const stoolId = ref(null);
const showDeleteModal = ref(false);

// const loading = ref({
//   isActive: false,
// });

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
const branchId = computed(() => {
  return backendGlobalState.branchShow?.id || null;
});
const printObj = ref({
  id: "print",
  popTitle: $t("menu.stools"),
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
    stool_number: "",
    description: "",
    zone_stool_id: null,
    minimum_capacity: 1,
    maximum_capacity: 1,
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
    stool_number: "",
    zone_stool_id: null,
    status: null,
    join: null,
  },
});

// Referencia al componente StoolCreateComponent
const stoolsCreateRef = ref(null);

const stools = computed(() => {
  return stoolsStore.lists || {};
});
const pagination = computed(() => {
  return stoolsStore.pagination || {};
});
const paginationPage = computed(() => {
  return stoolsStore.page || [];
});
const barZones = computed(() => {
  return zoneStore.lists || [];
});
const branch = computed(() => {
  return backendGlobalState.branchShow || null;
});

const zoneList = async () => {
  if (!branch.value || !branch.value.id) return;
  globalState.isLoading = true;
  // loading.value.isActive = true;
  try {
    await zoneStore.fetchLists(zoneProps.value.search, branch.value.id);
  } catch (error) {
    console.error("Error loading zones:", error);
  } finally {
    // loading.value.isActive = false;
    globalState.isLoading = false;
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
  props.value.search.stool_number = formatNumber;

  // Limpiar error de stool_number si existe
  if (errors && errors.value && errors.value.stool_number) {
    delete errors.value.stool_number;
  }
};

const search = () => {
  list();
};

const clear = () => {
  props.value.search.paginate = 1;
  props.value.search.page = 1;
  props.value.search.stool_number = "";
  props.value.search.zone_stool_id = null;
  props.value.search.status = null;
  props.value.search.join = null;
  list();
};

const list = async (page = 1) => {
  globalState.isLoading = true;
  // loading.value.isActive = true;
  props.value.search.page = page;
  props.value.search.branch_id = branchId.value;
  props.value.form.branch_id = branchId.value
  try {
    await stoolsStore.fetchLists(props.value.search);
  } catch (err) {
    // handle error
  } finally {
    // loading.value.isActive = false;
    globalState.isLoading = false;
  }
};

const edit = async (stool) => {
  appService.sideDrawerShow();
  globalState.isLoading = true;
  // loading.value.isActive = true;

  try {
    await stoolsStore.edit(stool.id);

    props.value.form = {
      table_number: stool.table_number,
      zone_stool_id: stool.zone_stool_id,
      minimum_capacity: stool.minimum_capacity || 1,
      maximum_capacity: stool.maximum_capacity || 1,
      status: stool.status,
      join: stool.join,
      description: stool.description,
      branch_id: stool.branch_id,
    };

    props.value.errors = {};

    // Llamar a la función para establecer el formulario original después de un pequeño delay
    // para asegurar que Vue haya actualizado el DOM
    setTimeout(() => {
      if (stoolsCreateRef.value && stoolsCreateRef.value.initializeForEdit) {
        stoolsCreateRef.value.initializeForEdit();
      }
    }, 100);
  } catch (error) {
    console.error("Error in edit:", error);
    alertService.error("Error al cargar los datos para editar");
  } finally {
    // loading.value.isActive = false;
    globalState.isLoading = false;
  }
};

const destroy = async (id) => {
  globalState.isLoading = true;
  // loading.value.isActive = true;
  let res = null;

  // Verificar si solo hay 1 elemento en la página actual antes de eliminar
  const currentPageHasOnlyOneItem = stools.value.length === 1;

  try {
    res = await stoolsStore.destroy({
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
    // loading.value.isActive = false;
    globalState.isLoading = false;
    toastHandlerTenantStore.handleAlertRes(
      res,
      $t("message.stool_deleted_successfully"),
    );
  }
};

const xls = async () => {
  globalState.isLoading = true;
  // loading.value.isActive = true;
  try {
    const res = await stoolsStore.export(props.value.search);
    const blob = new Blob([res.data], {
      type: "application/vnd.openxmlformats-officedocument.spreadsheetml.sheet",
    });
    const link = document.createElement("a");
    link.href = URL.createObjectURL(blob);
    link.download = $t("menu.stools");
    link.click();
    URL.revokeObjectURL(link.href);
  } catch (err) {
    alertService.error(err.response.data.message);
  } finally {
    // loading.value.isActive = false;
    globalState.isLoading = false;
  }
};

const infoModalShow = (stoolIdLocal) => {
  stoolId.value = stoolIdLocal;
  showDeleteModal.value = true;
};

const infoModalHide = () => {
  stoolId.value = null;
  showDeleteModal.value = false;
};

const handleCreated = () => {
  // Refrescar la lista después de crear
  list();
};

const confirmDestroy = () => {
  destroy(stoolId.value);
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

  await list();

  props.value.search.page = 1;
  await zoneList();
  globalState.isLoading = false;
});
</script>

<template>
  <div class="col-12">
    <div class="db-card">
      <div class="db-card-header border-none">
        <h3 class="db-card-title">{{ $t("menu.stools") }}</h3>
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
          <StoolsCreateComponent
            ref="stoolsCreateRef"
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
              <label for="stool_number" class="db-field-title after:hidden">{{
                $t("label.stool_number")
              }}</label>
              <input
                id="stool_number"
                v-on:keypress="numberOnly($event)"
                v-model="props.search.stool_number"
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
                v-model="props.search.zone_stool_id"
                :options="barZones"
                optionLabel="name"
                optionValue="id"
                placeholder="--"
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
                {{ $t("label.stool_number") }}
              </th>

              <th class="db-table-head-th">
                {{ $t("label.zone") }}
              </th>

              <th class="db-table-head-th">
                {{ $t("label.status") }}
              </th>
              <th class="db-table-head-th">
                {{ $t("label.availability") }}
              </th>
              <th
                class="db-table-head-th hidden-print"
                v-if="
                  permissionChecker('stools_show') ||
                  permissionChecker('stools_edit') ||
                  permissionChecker('stools_delete')
                "
              >
                {{ $t("label.action") }}
              </th>
            </tr>
          </thead>
          <tbody class="db-table-body" v-if="stools.length > 0">
            <tr class="db-table-body-tr" v-for="stool in stools" :key="stool">
              <td class="db-table-body-td">
                {{ stool.table_number }}
              </td>

              <td class="db-table-body-td">
                {{ stool.zone_name }}
              </td>

              <td class="db-table-body-td">
                <span :class="statusClass(stool.status)">
                  {{ enums.statusEnumArray[stool.status] }}
                </span>
              </td>
              <td class="db-table-body-td">
                <span>
                  {{ $t(`label.${stool.statuses.table_state}`) }}
                </span>
              </td>
              <td
                class="db-table-body-td hidden-print"
                v-if="
                  permissionChecker('stools_show') ||
                  permissionChecker('stools_edit') ||
                  permissionChecker('stools_delete')
                "
              >
                <div
                  class="flex items-center justify-start gap-1.5 sm:items-start sm:justify-start"
                >
                  <SmIconQrCodeComponent
                    :link="'admin.stools.qr'"
                    :id="stool.id"
                    v-if="permissionChecker('stools_show')"
                  />

                  <SmIconViewComponent
                    :link="'admin.stools.view'"
                    :id="stool.id"
                    v-if="permissionChecker('stools_show')"
                  />
                  <SmIconSidebarModalEditComponent
                    @click="edit(stool)"
                    v-if="permissionChecker('stools_edit')"
                  />
                  <SmIconDeleteComponent
                    v-if="permissionChecker('stools_delete')"
                    @click.stop="infoModalShow(stool.id)"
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
    :message="$t('label.confirm_delete_stool')"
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
