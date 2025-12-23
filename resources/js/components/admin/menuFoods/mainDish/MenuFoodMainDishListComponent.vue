<script setup>
import statusEnum from "../../../../enums/modules/statusEnum";
import appService from "../../../../services/appService";
import SmIconDeleteComponent from "../../components/buttons/SmIconDeleteComponent.vue";
import SmIconModalEditComponent from "../../components/buttons/SmIconModalEditComponent.vue";
import MenuFoodMainDishCreateComponent from "./MenuFoodMainDishCreateComponent.vue";
import preparedBy from "../../../../enums/modules/preparedBy";
import { ref, reactive, computed, onMounted } from "vue";
import { useI18n } from "vue-i18n";
import { useMenuFoodMainDishStore } from "@/stores";
import { useMenuEditStore } from "@/stores/menuEdit";
import { useToastServiceTenant } from "@/services/useToastServiceTenant";
import { useToastHandlerTenantStore } from "@/stores/tenant/toast_handler";
import ModalConfirmDelete from "@/components/frontend/components/ModalConfirmDelete.vue";
import PaginationTextComponent from "@/components/admin/components/pagination/PaginationTextComponent.vue";
import PaginationBox from "@/components/admin/components/pagination/PaginationBox.vue";
import PaginationSMBox from "@/components/admin/components/pagination/PaginationSMBox.vue";
import { useBranchStore } from "@/stores";

const { t: $t } = useI18n();
const toastService = useToastServiceTenant();
const toastHandlerTenantStore = useToastHandlerTenantStore();

const menuFoodMainDishStore = useMenuFoodMainDishStore();
const menuEditStore = useMenuEditStore();
const branchStore = useBranchStore();

const currentBranchData = computed(() => {
  return branchStore.show;
});

// Variables para el modal de confirmación de eliminación
const mainDishIdToDelete = ref(null);
const showDeleteModal = ref(false);

const props = defineProps({
  item: { type: [String, Number] },
  foodPrep: { type: Number },
});

const loading = reactive({
  isActive: false,
});
const enums = reactive({
  statusEnum: statusEnum,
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
const mainDishProps = reactive({
  id: 0,
  form: {
    name: "",
    price: null,
    food_prep: 5,
    prepared_by: null,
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

const mainDishes = computed(() => menuFoodMainDishStore.lists || {});
const pagination = computed(() => menuFoodMainDishStore.pagination || {});
const paginationPage = computed(() => menuFoodMainDishStore.page || {});

// Referencia al componente MenuFoodMainDishCreateComponent
const mainDishCreateRef = ref(null);

const statusClass = (status) => {
  return appService.statusClass(status);
};

const list = async (page = 1) => {
  loading.isActive = true;
  mainDishProps.search.page = page;
  let res = null;

  const data = {
    id: props.item,
    ...mainDishProps.search
  };

  try {
    res = await menuFoodMainDishStore.fetchLists(data);
  } catch (err) {
    res = err;
  } finally {
    loading.isActive = false;
    toastHandlerTenantStore.handleAlertRes(res, "");
  }
};

const edit = async (menuFoodMainDish) => {
  appService.modalShow("#mainDishModal");
  loading.isActive = true;

  try {
    await menuFoodMainDishStore.edit(menuFoodMainDish.id);

    mainDishProps.form = {
      name: menuFoodMainDish.name,
      price: menuFoodMainDish.flat_price.replace(".", ","),
      food_prep: menuFoodMainDish.food_prep,
      prepared_by: menuFoodMainDish.prepared_by,
      status: menuFoodMainDish.status,
    };

    // Llamar a la función para establecer el formulario original después de un pequeño delay
    // para asegurar que Vue haya actualizado el DOM
    setTimeout(() => {
      if (
        mainDishCreateRef.value &&
        mainDishCreateRef.value.initializeForEdit
      ) {
        mainDishCreateRef.value.initializeForEdit();
      }
    }, 100);
  } catch (error) {
    console.error("Error in edit:", error);
  } finally {
    loading.isActive = false;
  }
};
const destroy = async (id) => {
  let res = null;

  // Verificar si solo hay 1 elemento en la página actual antes de eliminar
  const currentPageHasOnlyOneItem = mainDishes.value.length === 1;

  try {
    loading.isActive = true;
    res = await menuFoodMainDishStore.destroy({
      item: props.item,
      id: id,
      search: mainDishProps.search,
    });

    hideDeleteModal();

    // Si solo había 1 elemento en la página actual y no estamos en la página 1
    if (currentPageHasOnlyOneItem && mainDishProps.search.page > 1) {
      // Ir a la página anterior
      mainDishProps.search.page = mainDishProps.search.page - 1;
      await list(mainDishProps.search.page);
    }
  } catch (error) {
    res = error;
  } finally {
    loading.isActive = false;
    toastHandlerTenantStore.handleAlertRes(
      res,
      $t("message.addon_deleted_successfully"),
    );
  }
};

// Mostrar el modal de confirmación
const showConfirmDelete = (id) => {
  mainDishIdToDelete.value = id;
  showDeleteModal.value = true;
};

// Ocultar el modal de confirmación
const hideDeleteModal = () => {
  mainDishIdToDelete.value = null;
  showDeleteModal.value = false;
};

// Confirmar la eliminación
const confirmDelete = () => {
  destroy(mainDishIdToDelete.value);
};

onMounted(() => {
  toastHandlerTenantStore.toastServiceTenant = toastService;
  mainDishProps.id = props.item;
  mainDishProps.search.id = props.item;
  list();
});
</script>

<template>
  <div class="flex">
    <MenuFoodMainDishCreateComponent
      v-if="currentBranchData.option != 1"
        ref="mainDishCreateRef"
        :props="mainDishProps"
        :food-prep="foodPrep"
        :category-name="menuEditStore.menuCategories?.main_dish"
      />
  </div>
  <br /><br />
  <div class="db-card" v-if="mainDishes.length > 0">
    <div class="db-table-responsive">
      <table class="db-table stripe">
        <thead class="db-table-head">
          <tr class="db-table-head-tr">
            <th class="db-table-head-th">{{ $t("label.name") }}</th>
            <th class="db-table-head-th">
              {{ $t("label.additional_price") }}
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
            <th class="db-table-head-th">
              {{ $t("label.action") }}
            </th>
          </tr>
        </thead>
        <tbody class="db-table-body" v-if="mainDishes.length > 0">
          <tr
            class="db-table-body-tr"
            v-for="mainDish in mainDishes"
            :key="mainDish"
          >
            <td class="db-table-body-td">
              {{ mainDish.name }}
            </td>
            <td class="db-table-body-td text-center">
              {{ mainDish.flat_price.replace(".", ",") }}
            </td>
            <th class="db-table-head-th text-center">
              {{ enums.preparedByArray[mainDish.prepared_by] }}
            </th>
            <th class="db-table-head-th text-center">
              {{ mainDish.food_prep }}
            </th>
            <td class="db-table-body-td">
              <span :class="statusClass(mainDish.status)">
                {{ enums.statusEnumArray[mainDish.status] }}
              </span>
            </td>
            <td class="db-table-body-td">
              <SmIconModalEditComponent @click="edit(mainDish)" v-if="currentBranchData.option != 1" />
              <SmIconDeleteComponent @click="showConfirmDelete(mainDish.id)" v-if="currentBranchData.option != 1" />
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Paginación -->
    <div
      class="flex items-center justify-between border-t border-gray-200 bg-white px-4 py-6"
    >
      <PaginationSMBox :pagination="pagination" :method="list" />
      <div class="hidden sm:flex sm:flex-1 sm:items-center sm:justify-between">
        <PaginationTextComponent :props="{ page: paginationPage }" />
        <PaginationBox :pagination="pagination" :method="list" />
      </div>
    </div>
  </div>

  <!-- Modal de confirmación de eliminación -->
  <ModalConfirmDelete
    :is-visible="showDeleteModal"
    :message="$t('label.confirm_delete_category')"
    @confirm="confirmDelete"
    @cancel="hideDeleteModal"
  />
</template>
