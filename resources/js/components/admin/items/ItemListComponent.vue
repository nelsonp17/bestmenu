<!-- eslint-disable vue/block-lang -->
<script setup>
import { ref, reactive, computed, onMounted, watch } from "vue";
import LoadingComponent from "../components/LoadingComponent.vue";
import ItemCreateComponent from "./ItemCreateComponent.vue";
import alertService from "../../../services/alertService";
import statusEnum from "../../../enums/modules/statusEnum";
import itemTypeEnum from "../../../enums/modules/itemTypeEnum";
import PaginationTextComponent from "../components/pagination/PaginationTextComponent.vue";
import PaginationBox from "../components/pagination/PaginationBox.vue";
import PaginationSMBox from "../components/pagination/PaginationSMBox.vue";
import appService from "../../../services/appService";
import TableLimitComponent from "../components/TableLimitComponent.vue";
import SmIconDeleteComponent from "../components/buttons/SmIconDeleteComponent.vue";
import SmIconViewComponent from "../components/buttons/SmIconViewComponent.vue";
import FilterComponent from "../components/buttons/collapse/FilterComponent.vue";
import ExportComponent from "../components/buttons/export/ExportComponent.vue";
import PrintComponent from "../components/buttons/export/PrintComponent.vue";
import ExcelComponent from "../components/buttons/export/ExcelComponent.vue";
import preparedBy from "../../../enums/modules/preparedBy";
import { useLetterSectionsStore } from "../../../stores/letterSections";
import Select from "primevue/select";
import { validateAndFormatPrice } from "@/tools/validated";
import { useItemStore } from "../../../stores/item";
import { useTaxStore } from "../../../stores/tax";
import { useBackendGlobalStateStore } from "../../../stores/backendGlobalState";
import { useI18n } from "vue-i18n";
import { useToastServiceTenant } from "@/services/useToastServiceTenant";
import { useToastHandlerTenantStore } from "@/stores/tenant/toast_handler";
import ModalConfirmDelete from "@/components/frontend/components/ModalConfirmDelete.vue";
import { useGlobalStateStore, useBranchStore } from "../../../stores";
import { useDefaultAccessStore } from "../../../stores/defaultAccess.js";

const { t: $t } = useI18n();

const itemStore = useItemStore();
const taxStore = useTaxStore();
const letterSectionsStore = useLetterSectionsStore();
const backendGlobalStateStore = useBackendGlobalStateStore();
const globalState = useGlobalStateStore();
const branchStore = useBranchStore();
const defaultAccessStore = useDefaultAccessStore();
const toastService = useToastServiceTenant();
const toastHandlerTenantStore = useToastHandlerTenantStore();

const itemId = ref(null);
const showDeleteModal = ref(false);
const loading = reactive({
  isActive: false,
});
const enums = reactive({
  statusEnum: statusEnum,
  itemTypeEnum: itemTypeEnum,
  statusEnumArray: {
    [statusEnum.ACTIVE]: $t("label.active"),
    [statusEnum.INACTIVE]: $t("label.inactive"),
  },
  preparedBy: preparedBy,
  preparedByArray: {
    [preparedBy.KITCHEN]: $t("menu.kitchen"),
    [preparedBy.WAITER]: $t("label.waiter"),
  },
});

const printObj = reactive({
  id: "print",
  popTitle: $t("menu.items"),
});

const taxProps = reactive({
  search: {
    paginate: 0,
    order_column: "id",
    order_type: "asc",
  },
});

const props = reactive({
  form: {
    name: "",
    letter_section_id: null,
    price: "",
    tax_id: null,
    prepared_by: null,
    food_prep: 5,
    status: statusEnum.ACTIVE,
    branch_id: null,
    description: "",
    caution: "",

    // ? No sabemos si se necesita ?
    item_type: itemTypeEnum.VEG,
    order: 1,
    //
  },
  search: {
    paginate: 1,
    page: 1,
    per_page: 10,
    order_column: "id",
    order_type: "desc",
    name: "",
    price: "",
    status: null,
    branch_id: null,
    tax_id: null,
    item_type: null,
    letter_section_id: null,
  },
});

// Computed para obtener la sucursal actual
const currentBranchId = computed(() => {
  return defaultAccessStore.show?.branch_id || null;
});

const currentBranchData = computed(() => {
  return branchStore.show;
});

const branch = computed(() => {
  return backendGlobalStateStore.branchShow;
});
const formattedPrice = computed({
  get() {
    return props.search.price
      ? String(props.search?.price).replace(/\./g, ",")
      : "";
  },
  set(value) {
    if (value) {
      // Solo modifica si el valor no es nulo o undefined
      props.search.price = value.replace(/[^0-9,]/g, "").replace(/,/g, ".");
    }
  },
});

const items = computed(() => {
  return itemStore.lists;
});

const pagination = computed(() => {
  return itemStore.pagination || {};
});

const paginationPage = computed(() => {
  return itemStore.page || {};
});

const letterSections = computed(() => {
  return letterSectionsStore.lists;
});

const lists = async () => {
  if (branch.value.id === undefined) return;
  globalState.isLoading = true;
  try {
    await letterSectionsStore.fetchLists({}, branch.value.id);
  } finally {
    globalState.isLoading = false;
  }
};

const handleUseItem = (item) => {
  props.form.name = item.name;
  props.form.letter_section_id = item.letter_section_id;
  props.form.price = item.price;
  props.form.tax_id = item.tax_id;
  props.form.prepared_by = item.prepared_by;
  props.form.food_prep = item.food_prep;
  props.form.status = item.status;
  props.form.description = item.description;
  props.form.caution = item.caution;
  props.form.item_type = item.item_type;
};

const validateAndFormatPriceFn = (event) => {
  const formatPrice = validateAndFormatPrice(event.target.value);

  event.target.value = formatPrice;
  props.search.price = formatPrice.replace(/,/g, ".");
};

const permissionChecker = (e) => {
  return appService.permissionChecker(e);
};

const statusClass = (status) => {
  return appService.statusClass(status);
};

const textShortener = (text, number = 30) => {
  return appService.textShortener(text, number);
};

const search = () => {
  listFn();
};

const listFn = async (page = 1) => {
  globalState.isLoading = true;
  loading.isActive = true;
  props.search.page = page;

  console.log(page);

  // Convertir el precio de cadena a número
  const data = props.search;

  // Asignar branch_id de la sucursal actual
  if (currentBranchId.value) {
    data.branch_id = currentBranchId.value;
  }

  if (data.price) {
    data.price = parseFloat(formattedPrice.value.replace(",", "."));
  }

  data.opc = "true";
  try {
    await itemStore.fetchLists(data);
  } catch (err) {
    console.error(err);
  } finally {
    loading.isActive = false;
    globalState.isLoading = false;
  }
};

const xls = async () => {
  globalState.isLoading = true;
  loading.isActive = true;
  try {
    const res = await itemStore.export(props.search);
    loading.isActive = false;
    const blob = new Blob([res.data], {
      type: "application/vnd.openxmlformats-officedocument.spreadsheetml.sheet",
    });
    const link = document.createElement("a");
    link.href = URL.createObjectURL(blob);
    link.download = $t("menu.items");
    link.click();
    URL.revokeObjectURL(link.href);
  } catch (err) {
    loading.isActive = false;
    alertService.error(err.response.data.message);
  } finally {
    globalState.isLoading = false;
  }
};

const infoModalShow = (itemIdLocal) => {
  itemId.value = itemIdLocal;
  showDeleteModal.value = true;
};

const infoModalHide = () => {
  itemId.value = null;
  showDeleteModal.value = false;
};

const confirmDestroy = () => {
  destroy(itemId.value);
};

const destroy = async (id) => {
  let res;

  // Verificar si solo hay 1 elemento en la página actual antes de eliminar
  const currentPageHasOnlyOneItem = items.value.length === 1;

  globalState.isLoading = true;
  try {
    loading.isActive = true;
    res = await itemStore.destroy({ id: id, search: props.search });

    infoModalHide();

    // Si solo había 1 elemento en la página actual y no estamos en la página 1
    if (currentPageHasOnlyOneItem && props.search.page > 1) {
      // Ir a la página anterior
      props.search.page = props.search.page - 1;
      await listFn(props.search.page);
    }
  } catch (err) {
    res = err;
  } finally {
    loading.isActive = false;
    globalState.isLoading = false;
    toastHandlerTenantStore.handleAlertRes(
      res,
      $t("message.item_deleted_successfully"),
    );
  }
};

// Función específica para manejar cuando se restaura un item
const onItemRestored = async () => {
  console.log('🎯 Evento item-restored recibido en ItemListComponent');

  // El store ya se actualizó automáticamente en el método restore(),
  // solo necesitamos hacer scroll y reset de página si es necesario

  console.log('📄 Página actual antes del reset:', props.search.page);
  // Resetear a la página 1 para asegurar que el item restaurado aparezca
  props.search.page = 1;
  console.log('📄 Página reseteada a:', props.search.page);

  // No necesitamos refrescar la lista porque el store ya se actualizó
  // Solo hacer scroll suave hacia arriba para mostrar el elemento restaurado
  setTimeout(() => {
    const tableElement = document.querySelector('.db-table-responsive');
    if (tableElement) {
      console.log('📜 Haciendo scroll a la tabla');
      tableElement.scrollIntoView({ behavior: 'smooth', block: 'start' });
    } else {
      console.log('⚠️ No se encontró el elemento .db-table-responsive para hacer scroll');
    }
  }, 300);
};

const clear = () => {
  props.search.name = "";
  props.search.price = "";
  props.search.status = null;
  props.search.tax_id = null;
  props.search.item_type = null;
  props.search.letter_section_id = null;
  formattedPrice.value = "";
  listFn();
};

watch(
  () => branch.value.id,
  async (newValue) => {
    if (newValue != undefined) {
      await lists();
    }
  },
);

onMounted(async () => {
  // Inicializar el servicio de toast primero
  toastHandlerTenantStore.toastServiceTenant = toastService;

  globalState.isLoading = true;
  loading.isActive = true;
  props.search.page = 1;

  try {
    // PRIMERO cargar datos de defaultAccess para obtener la sucursal actual
    await defaultAccessStore.fetchAccessData();

    // LUEGO ejecutar las operaciones que pueden generar errores
    await listFn();

    let taxRes = null;
    let letterSectionsRes = null;

    taxRes = await taxStore.fetchLists(taxProps.search);
    letterSectionsRes = await lists();

  } catch (error) {
    console.error('Error en onMounted:', error);
  } finally {
    loading.isActive = false;
    globalState.isLoading = false;
  }
});
</script>

<template>
  <LoadingComponent :props="loading" />
  <div class="col-12">
    <div class="db-card">
      <div class="db-card-header border-none">
        <h3 class="db-card-title">{{ $t("menu.items") }}</h3>
        <div class="db-card-filter">
          <TableLimitComponent
            :method="lists"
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
          <ItemCreateComponent
            @created="listFn"
            @item-restored="onItemRestored"
            :props="props"
            v-if="permissionChecker('items_create') && currentBranchData.option != 1"
          />
        </div>
      </div>

      <div class="table-filter-div">
        <form class="mb-5 p-4 sm:p-5" @submit.prevent="search">
          <div class="row">
            <div class="col-12 sm:col-6 md:col-4 xl:col-3">
              <label for="name" class="db-field-title after:hidden">{{
                $t("label.name")
              }}</label>
              <input
                id="name"
                v-model="props.search.name"
                type="text"
                class="db-field-control"
              />
            </div>
            <div class="col-12 sm:col-6 md:col-4 xl:col-3">
              <label for="price" class="db-field-title after:hidden">{{
                $t("label.price")
              }}</label>
              <input
                id="price"
                v-model="formattedPrice"
                type="text"
                class="db-field-control"
                @input="validateAndFormatPriceFn"
              />
            </div>
            <div class="col-12 sm:col-6 md:col-4 xl:col-3">
              <label for="letter_section_id" class="db-field-title">{{
                $t("label.letter_section")
              }}</label>

              <Select
                id="letter_section_id"
                v-model="props.search.letter_section_id"
                :options="letterSections"
                optionLabel="name"
                optionValue="id"
                placeholder="--"
                class="db-field-control"
                dropdownIcon="pi pi-sort-down-fill"
              />
            </div>

            <div class="col-12 sm:col-6 md:col-4 xl:col-3">
              <label for="searchStatus" class="db-field-title after:hidden">{{
                $t("label.status")
              }}</label>

              <Select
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
                class="db-field-control"
                dropdownIcon="pi pi-sort-down-fill"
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
                {{ $t("label.name") }}
              </th>
              <th class="db-table-head-th">
                {{ $t("label.section") }}
              </th>
              <th class="db-table-head-th">
                {{ $t("label.price") }}
              </th>
              <th class="db-table-head-th">
                {{ $t("label.prepared_by") }}
              </th>
              <th class="db-table-head-th">
                {{ $t("label.preparation_time_min") }}
              </th>
              <th class="db-table-head-th">
                {{ $t("label.status") }}
              </th>
              <th
                class="db-table-head-th hidden-print"
                v-if="
                  permissionChecker('items_show') ||
                  permissionChecker('items_edit') ||
                  permissionChecker('items_delete')
                "
              >
                {{ $t("label.action") }}
              </th>
            </tr>
          </thead>
          <tbody class="db-table-body" v-if="items.length > 0">
            <tr class="db-table-body-tr" v-for="item in items" :key="item">
              <td class="db-table-body-td">
                {{ textShortener(item.name, 40) }}
              </td>
              <td class="db-table-body-td">
                {{ item.letter_section?.name }}
              </td>
              <td class="db-table-body-td">
                {{ item.flat_price.replace(/\./g, ",") }}
              </td>
              <td class="db-table-body-td text-center">
                {{ enums.preparedByArray[item.prepared_by] }}
              </td>
              <td class="db-table-body-td text-center">
                {{ item.food_prep }}
              </td>
              <td class="db-table-body-td">
                <span :class="statusClass(item.status)">
                  {{ enums.statusEnumArray[item.status] }}
                </span>
              </td>
              <td
                class="db-table-body-td hidden-print"
                v-if="
                  permissionChecker('items_show') ||
                  permissionChecker('items_edit') ||
                  permissionChecker('items_delete')
                "
              >
                <div
                  class="flex items-center justify-start gap-1.5 sm:items-start sm:justify-start"
                >
                  <SmIconViewComponent
                    :link="'admin.item.show'"
                    :id="item.id"
                    v-if="permissionChecker('items_show')"
                  />
                  <SmIconDeleteComponent
                    @click.stop="infoModalShow(item.id)"
                    v-if="permissionChecker('items_delete') && currentBranchData.option != 1"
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
        <PaginationSMBox :pagination="pagination" :method="lists" />
        <div
          class="hidden sm:flex sm:flex-1 sm:items-center sm:justify-between"
        >
          <PaginationTextComponent :props="{ page: paginationPage }" />
          <PaginationBox :pagination="pagination" :method="listFn" />
        </div>
      </div>
    </div>
  </div>

  <!-- Componente ModalConfirmDelete -->
  <ModalConfirmDelete
    :is-visible="showDeleteModal"
    :message="$t('message.safe_to_delete_the_item')"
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
