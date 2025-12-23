<script setup>
import LoadingComponent from "../components/LoadingComponent.vue";
import MenuFoodCreateComponent from "./MenuFoodCreateComponent.vue";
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
import MenuFoodInfoModalComponent from "./MenuFoodInfoModalComponent.vue";
import Select from "primevue/select";
import { validateAndFormatPrice } from "@/tools/validated";
import { ref, reactive, computed, onMounted } from "vue";
import { useI18n } from "vue-i18n";
import { useMenuFoodStore } from "../../../stores/menuFood";
import { useTaxStore } from "../../../stores/tax";
import { useMenuEditStore } from "../../../stores/menuEdit";
import { useToastServiceTenant } from "@/services/useToastServiceTenant";
import { useToastHandlerTenantStore } from "@/stores/tenant/toast_handler";
import ModalConfirmDelete from "@/components/frontend/components/ModalConfirmDelete.vue";
import { useDefaultAccessStore } from "../../../stores/defaultAccess.js";
import { useGlobalStateStore, useBranchStore } from "../../../stores";

const { t: $t } = useI18n();

const menuFoodStore = useMenuFoodStore();
const taxStore = useTaxStore();
const menuEditStore = useMenuEditStore();
const toastService = useToastServiceTenant();
const toastHandlerTenantStore = useToastHandlerTenantStore();
const defaultAccessStore = useDefaultAccessStore();
const globalState = useGlobalStateStore();
const branchStore = useBranchStore();

const menuFoodId = ref(null);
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
});

const printObj = reactive({
  id: "print",
  popTitle: $t("menu.menu_foods"),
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
    price: "",
    tax_id: null,
    status: statusEnum.ACTIVE,
    branch_id: null,
    description: "",
    caution: "",

    food_prep: 1,
    item_type: itemTypeEnum.VEG,
    order: 1,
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
  },
});

// Computed para obtener la sucursal actual
const currentBranchId = computed(() => {
  return defaultAccessStore.show?.branch_id || null;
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
    } else {
      props.search.price = "";
    }
  },
});
const menuFoods = computed(() => menuFoodStore.lists || []);
const pagination = computed(() => menuFoodStore.pagination || {});
const paginationPage = computed(() => menuFoodStore.page || {});

// Computed para obtener los datos completos de la sucursal actual
const currentBranchData = computed(() => {
  return branchStore.show;
});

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
  list();
};
const clear = () => {
  props.search.paginate = 1;
  props.search.page = 1;
  props.search.name = "";
  props.search.price = "";
  props.search.status = null;
  props.search.tax_id = null;
  props.search.item_type = null;

  list();
};
const list = async (page = 1) => {
  globalState.isLoading = true;
  loading.isActive = true;
  props.search.page = page;
  let res = null;

  // Convertir el precio de cadena a número
  const data = props.search;

  // Asignar branch_id de la sucursal actual
  if (currentBranchId.value) {
    data.branch_id = currentBranchId.value;
  }

  if (data.price) {
    data.price = parseFloat(formattedPrice.value.replace(",", "."));
  }
  try {
    res = await menuFoodStore.fetchLists(data);
  } catch (error) {
    res = error;
  } finally {
    loading.isActive = false;
    globalState.isLoading = false;
    toastHandlerTenantStore.handleAlertRes(res, "");
  }
};

// Función específica para manejar cuando se restaura un menú
const onMenuRestored = async () => {
  // El store ya se actualizó automáticamente en el método restore(),
  // solo necesitamos hacer scroll y reset de página si es necesario

  // Resetear a la página 1 para asegurar que el menú restaurado aparezca
  props.search.page = 1;

  // No necesitamos refrescar la lista porque el store ya se actualizó
  // Solo hacer scroll suave hacia arriba para mostrar el elemento restaurado
  setTimeout(() => {
    const tableElement = document.querySelector('.db-table-responsive');
    if (tableElement) {
      tableElement.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
  }, 300);
};
const destroy = async (id) => {
  globalState.isLoading = true;
  loading.isActive = true;
  let res = null;

  // Verificar si solo hay 1 elemento en la página actual antes de eliminar
  const currentPageHasOnlyOneItem = menuFoods.value.length === 1;

  try {
    res = await menuFoodStore.destroy({
      id: id,
      search: props.search,
    });

    infoModalHide();

    // Si la eliminación fue exitosa y solo había 1 elemento en la página actual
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
      $t("message.menu_food_deleted_successfully"),
    );
  }
};
const xls = async () => {
  globalState.isLoading = true;
  loading.isActive = true;
  let res = null;
  try {
    // Preparar datos con configuraciones de categorías
    const exportData = {
      ...props.search,
      menu_categories: {
        salads: menuEditStore.menuCategories.salads,
        starters: menuEditStore.menuCategories.starters,
        main_dish: menuEditStore.menuCategories.main_dish,
        desserts: menuEditStore.menuCategories.desserts,
        drinks: menuEditStore.menuCategories.drinks,
      },
    };

    res = await menuFoodStore.export(exportData);
    if (res && res.data) {
      // Check if response is successful and has data
      const blob = new Blob([res.data], {
        type: "application/vnd.openxmlformats-officedocument.spreadsheetml.sheet",
      });
      const link = document.createElement("a");
      link.href = URL.createObjectURL(blob);
      link.download = $t("menu.menu_foods");
      link.click();
      URL.revokeObjectURL(link.href);
    }
  } catch (error) {
    res = error;
  } finally {
    loading.isActive = false;
    globalState.isLoading = false;
    toastHandlerTenantStore.handleAlertRes(res);
  }
};

const infoModalShow = (menuFoodIdLocal) => {
  menuFoodId.value = menuFoodIdLocal;
  showDeleteModal.value = true;
};

const infoModalHide = () => {
  menuFoodId.value = null;
  showDeleteModal.value = false;
};

const validateAndFormatPriceLocal = (event) => {
  let value = event.target.value;

  const formatPrice = validateAndFormatPrice(value);

  event.target.value = formatPrice;
  props.form.price = formatPrice;
};

const confirmDestroy = () => {
  destroy(menuFoodId.value);
};

const transName = (name) => {
  if (
    name == "salads" ||
    name == "entrees" ||
    name == "desserts" ||
    name == "drinks" ||
    name == "main_dish"
  ) {
    return true;
  }
  return false;
};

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
    await list();

    let taxRes = null;
    let categoriesRes = null;

    taxRes = await taxStore.fetchLists(taxProps.search);
    categoriesRes = await menuEditStore.fetchMenuCategories();

  } catch (error) {
    console.error('Error en onMounted:', error);
  } finally {
    loading.isActive = false;
    globalState.isLoading = false;
  }

  if (props.search.price) {
    props.search.price = props.search.price.replace(/\./g, ",");
  }
});
</script>

<template>
  <LoadingComponent :props="loading" />
  <div class="col-12">
    <div class="db-card">
      <div class="db-card-header border-none">
        <h3 class="db-card-title">{{ $t("menu.menu_foods") }}</h3>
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
          <MenuFoodCreateComponent
            :props="props"
            @menu-restored="onMenuRestored"
            v-if="
              permissionChecker('menu-foods_create') &&
              currentBranchData.option != 1
            "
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
                @input="validateAndFormatPriceLocal"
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
                {{
                  transName(menuEditStore.menuCategories.salads)
                    ? $t(`label.${menuEditStore.menuCategories.salads}`)
                    : menuEditStore.menuCategories.salads || $t("label.salads")
                }}
              </th>
              <th class="db-table-head-th">
                {{
                  transName(menuEditStore.menuCategories.starters)
                    ? $t(`label.${menuEditStore.menuCategories.starters}`)
                    : menuEditStore.menuCategories.starters ||
                      $t("label.entrees")
                }}
              </th>

              <th class="db-table-head-th">
                {{
                  transName(menuEditStore.menuCategories.main_dish)
                    ? $t(`label.${menuEditStore.menuCategories.main_dish}`)
                    : menuEditStore.menuCategories.main_dish ||
                      $t("label.main_dish")
                }}
              </th>

              <th class="db-table-head-th">
                {{
                  transName(menuEditStore.menuCategories.desserts)
                    ? $t(`label.${menuEditStore.menuCategories.desserts}`)
                    : menuEditStore.menuCategories.desserts ||
                      $t("label.desserts")
                }}
              </th>
              <th class="db-table-head-th">
                {{
                  transName(menuEditStore.menuCategories.drinks)
                    ? $t(`label.${menuEditStore.menuCategories.drinks}`)
                    : menuEditStore.menuCategories.drinks || $t("label.drinks")
                }}
              </th>

              <th class="db-table-head-th">
                {{ $t("label.price") }}
              </th>
              <th class="db-table-head-th">
                {{ $t("label.status") }}
              </th>
              <th class="db-table-head-th">
                {{ $t("label.action") }}
              </th>
              <th
                class="db-table-head-th hidden-print"
                v-if="
                  permissionChecker('menu_foods_show') ||
                  permissionChecker('menu_foods_edit') ||
                  permissionChecker('menu_foods_delete')
                "
              >
                {{ $t("label.action") }}
              </th>
            </tr>
          </thead>
          <tbody class="db-table-body" v-if="menuFoods.length > 0">
            <tr
              class="db-table-body-tr"
              v-for="(menuFood, menuFoodIndex) in menuFoods"
              :key="menuFood"
            >
              <td class="db-table-body-td">
                {{ textShortener(menuFood.name, 40) }}
              </td>

              <!-- * Salads -->
              <td class="db-table-body-td">
                <MenuFoodInfoModalComponent
                  :menuFood="menuFood.salads"
                  :menuFoodIndex="menuFoodIndex"
                  modalTitle="salads"
                />
              </td>

              <!-- * Entrees -->
              <td class="db-table-body-td">
                <MenuFoodInfoModalComponent
                  :menuFood="menuFood.starters"
                  :menuFoodIndex="menuFoodIndex"
                  modalTitle="entrees"
                />
              </td>

              <!-- * Main dish -->
              <td class="db-table-body-td">
                <MenuFoodInfoModalComponent
                  :menuFood="menuFood.mains"
                  :menuFoodIndex="menuFoodIndex"
                  modalTitle="main_dish"
                />
              </td>

              <!-- * Desserts -->
              <td class="db-table-body-td">
                <MenuFoodInfoModalComponent
                  :menuFood="menuFood.desserts"
                  :menuFoodIndex="menuFoodIndex"
                  modalTitle="desserts"
                />
              </td>

              <!-- * Drinks  -->
              <td class="db-table-body-td">
                <MenuFoodInfoModalComponent
                  :menuFood="menuFood.drinks"
                  :menuFoodIndex="menuFoodIndex"
                  modalTitle="drinks"
                />
              </td>

              <!-- * Price -->
              <td class="db-table-body-td">
                {{ menuFood.flat_price.replace(/\./g, ",") }}
              </td>
              <td class="db-table-body-td">
                <span :class="statusClass(menuFood.status)">
                  {{ enums.statusEnumArray[menuFood.status] }}
                </span>
              </td>

              <td
                class="db-table-body-td hidden-print"
                v-if="
                  permissionChecker('menu-foods_show') ||
                  permissionChecker('menu-foods_edit') ||
                  permissionChecker('menu-foods_delete')
                "
              >
                <div
                  class="flex items-center justify-start gap-1.5 sm:items-start sm:justify-start"
                >
                  <SmIconViewComponent
                    :link="'admin.menu-food.show'"
                    :id="menuFood.id"
                    v-if="permissionChecker('menu-foods_show')"
                  />
                  <SmIconDeleteComponent
                    @click.stop="infoModalShow(menuFood.id)"
                    v-if="
                      permissionChecker('menu-foods_delete') &&
                      currentBranchData.option != 1
                    "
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
    :message="$t('message.safe_to_delete_the_menu_food')"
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

.tooltip {
  position: absolute;
  bottom: 50%;
  left: 50%;
  transform: translateX(-50%);
  background-color: #333;
  color: #fff;
  padding: 5px;
  border-radius: 4px;
  opacity: 0;
  pointer-events: none;
  transition: opacity 0.2s ease-in-out;
}

.with-tooltip:hover .tooltip {
  opacity: 1;
  pointer-events: auto;
}

.tooltip-text {
  font-size: 12px;
  line-height: 1.5;
}
</style>
