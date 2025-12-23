<script setup>
import statusEnum from "../../../../enums/modules/statusEnum";
import appService from "../../../../services/appService";
import SmIconDeleteComponent from "../../components/buttons/SmIconDeleteComponent.vue";
import SmIconModalEditComponent from "../../components/buttons/SmIconModalEditComponent.vue";
import MenuFoodDessertCreateComponent from "./MenuFoodDessertCreateComponent.vue";
import preparedBy from "../../../../enums/modules/preparedBy";
import { ref, reactive, computed, onMounted } from "vue";
import { useI18n } from "vue-i18n";
import { useMenuFoodDessertStore } from "@/stores";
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

const menuFoodDessertStore = useMenuFoodDessertStore();
const menuEditStore = useMenuEditStore();

const branchStore = useBranchStore();
const currentBranchData = computed(() => {
  return branchStore.show;
});

const props = defineProps({
  item: { type: [String, Number] },
  foodPrep: { type: Number },
});

// Variables para el modal de confirmación de eliminación
const dessertIdToDelete = ref(null);
const showDeleteModal = ref(false);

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
const dessertProps = reactive({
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

const desserts = computed(() => menuFoodDessertStore.lists || {});
const pagination = computed(() => menuFoodDessertStore.pagination || {});
const paginationPage = computed(() => menuFoodDessertStore.page || {});

// Referencia al componente MenuFoodDessertCreateComponent
const dessertCreateRef = ref(null);

const statusClass = (status) => {
  return appService.statusClass(status);
};

const list = async (page = 1) => {
  loading.isActive = true;
  dessertProps.search.page = page;
  let res = null;

  const data = {
    id: props.item,
    ...dessertProps.search
  };

  try {
    res = await menuFoodDessertStore.fetchLists(data);
  } catch (error) {
    res = error;
  } finally {
    loading.isActive = false;
    toastHandlerTenantStore.handleAlertRes(res, "");
  }
};

const edit = async (menuFoodDessert) => {
  appService.modalShow("#dessertModal");
  loading.isActive = true;

  try {
    await menuFoodDessertStore.edit(menuFoodDessert.id);

    dessertProps.form = {
      name: menuFoodDessert.name,
      price: menuFoodDessert.flat_price.replace(".", ","),
      food_prep: menuFoodDessert.food_prep,
      prepared_by: menuFoodDessert.prepared_by,
      status: menuFoodDessert.status,
    };

    // Llamar a la función para establecer el formulario original después de un pequeño delay
    // para asegurar que Vue haya actualizado el DOM
    setTimeout(() => {
      if (dessertCreateRef.value && dessertCreateRef.value.initializeForEdit) {
        dessertCreateRef.value.initializeForEdit();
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
  const currentPageHasOnlyOneItem = desserts.value.length === 1;

  try {
    loading.isActive = true;
    res = await menuFoodDessertStore.destroy({
      item: props.item,
      id: id,
      search: dessertProps.search,
    });

    hideDeleteModal();

    // Si solo había 1 elemento en la página actual y no estamos en la página 1
    if (currentPageHasOnlyOneItem && dessertProps.search.page > 1) {
      // Ir a la página anterior
      dessertProps.search.page = dessertProps.search.page - 1;
      await list(dessertProps.search.page);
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
  dessertIdToDelete.value = id;
  showDeleteModal.value = true;
};

// Ocultar el modal de confirmación
const hideDeleteModal = () => {
  dessertIdToDelete.value = null;
  showDeleteModal.value = false;
};

// Confirmar la eliminación
const confirmDelete = () => {
  destroy(dessertIdToDelete.value);
};

onMounted(() => {
  dessertProps.id = props.item;
  dessertProps.search.id = props.item;
  toastHandlerTenantStore.toastServiceTenant = toastService;
  list();
});
</script>

<template>
  <div class="flex">
    <MenuFoodDessertCreateComponent
      v-if="currentBranchData.option != 1"
      ref="dessertCreateRef"
      :props="dessertProps"
      :food-prep="foodPrep"
      :category-name="menuEditStore.menuCategories?.desserts"
    />
  </div>
  <br /><br />
  <div class="db-card" v-if="desserts.length > 0">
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
        <tbody class="db-table-body" v-if="desserts.length > 0">
          <tr
            class="db-table-body-tr"
            v-for="dessert in desserts"
            :key="dessert"
          >
            <td class="db-table-body-td">
              {{ dessert.name }}
            </td>
            <td class="db-table-body-td text-center">
              {{ dessert.flat_price.replace(".", ",") }}
            </td>
            <th class="db-table-head-th text-center">
              {{ enums.preparedByArray[dessert.prepared_by] }}
            </th>
            <th class="db-table-head-th text-center">
              {{ dessert.food_prep }}
            </th>
            <td class="db-table-body-td">
              <span :class="statusClass(dessert.status)">
                {{ enums.statusEnumArray[dessert.status] }}
              </span>
            </td>
            <td class="db-table-body-td">
              <SmIconModalEditComponent
                @click="edit(dessert)"
                v-if="currentBranchData.option != 1"
              />
              <SmIconDeleteComponent
                @click="showConfirmDelete(dessert.id)"
                v-if="currentBranchData.option != 1"
              />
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
