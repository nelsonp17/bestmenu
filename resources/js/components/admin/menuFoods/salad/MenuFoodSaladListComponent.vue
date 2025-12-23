<script setup>
import LoadingComponent from "../../components/LoadingComponent.vue";
import statusEnum from "../../../../enums/modules/statusEnum";
import appService from "../../../../services/appService";
import SmIconDeleteComponent from "../../components/buttons/SmIconDeleteComponent.vue";
import SmIconModalEditComponent from "../../components/buttons/SmIconModalEditComponent.vue";
import MenuFoodSaladCreateComponent from "./MenuFoodSaladCreateComponent.vue";
import preparedBy from "../../../../enums/modules/preparedBy";
import { ref, reactive, computed, onMounted } from "vue";
import { useI18n } from "vue-i18n";
import { useMenuFoodSaladStore } from "@/stores";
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

const menuFoodSaladStore = useMenuFoodSaladStore();
const menuEditStore = useMenuEditStore();
const branchStore = useBranchStore();

const currentBranchData = computed(() => {
  return branchStore.show;
});

// Variables para el modal de confirmación de eliminación
const saladIdToDelete = ref(null);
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
const saladProps = reactive({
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

const salads = computed(() => menuFoodSaladStore.lists || {});
const pagination = computed(() => menuFoodSaladStore.pagination || {});
const paginationPage = computed(() => menuFoodSaladStore.page || {});

// Referencia al componente MenuFoodSaladCreateComponent
const saladCreateRef = ref(null);

const statusClass = (status) => {
  return appService.statusClass(status);
};
const edit = async (menuFoodSalad) => {
  appService.modalShow("#saladModal");
  loading.isActive = true;

  try {
    await menuFoodSaladStore.edit(menuFoodSalad.id);

    saladProps.form = {
      name: menuFoodSalad.name,
      price: menuFoodSalad.flat_price.replace(".", ","),
      food_prep: menuFoodSalad.food_prep,
      prepared_by: menuFoodSalad.prepared_by,
      status: menuFoodSalad.status,
    };

    // Llamar a la función para establecer el formulario original después de un pequeño delay
    // para asegurar que Vue haya actualizado el DOM
    setTimeout(() => {
      if (saladCreateRef.value && saladCreateRef.value.initializeForEdit) {
        saladCreateRef.value.initializeForEdit();
      }
    }, 100);
  } catch (error) {
    console.error("Error in edit:", error);
  } finally {
    loading.isActive = false;
  }
};
const destroy = async (id) => {
  let res;

  // Verificar si solo hay 1 elemento en la página actual antes de eliminar
  const currentPageHasOnlyOneItem = salads.value.length === 1;

  try {
    loading.isActive = true;
    res = await menuFoodSaladStore.destroy({
      item: props.item,
      id: id,
      search: saladProps.search,
    });

    hideDeleteModal();

    // Si solo había 1 elemento en la página actual y no estamos en la página 1
    if (currentPageHasOnlyOneItem && saladProps.search.page > 1) {
      // Ir a la página anterior
      saladProps.search.page = saladProps.search.page - 1;
      await list(saladProps.search.page);
    }
  } catch (err) {
    res = err;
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
  saladIdToDelete.value = id;
  showDeleteModal.value = true;
};

// Ocultar el modal de confirmación
const hideDeleteModal = () => {
  saladIdToDelete.value = null;
  showDeleteModal.value = false;
};

// Confirmar la eliminación
const confirmDelete = () => {
  destroy(saladIdToDelete.value);
};

const list = async (page = 1) => {
  loading.isActive = true;
  saladProps.search.page = page;
  let res = null;

  // Convertir el precio de cadena a número
  const data = {
    id: props.item,
    ...saladProps.search
  };

  if (data.price) {
    data.price = parseFloat(formattedPrice.value.replace(",", "."));
  }
  try {
    res = await menuFoodSaladStore.fetchLists(data);
  } catch (error) {
    res = error;
  } finally {
    loading.isActive = false;
    toastHandlerTenantStore.handleAlertRes(res, "");
  }
};

onMounted(() => {
  saladProps.id = props.item;
  saladProps.search.id = props.item;
  toastHandlerTenantStore.toastServiceTenant = toastService;
  list();
});
</script>

<template>
  <LoadingComponent :props="loading" />
  <div class="flex">
    <MenuFoodSaladCreateComponent
      v-if="currentBranchData.option != 1"
      ref="saladCreateRef"
      :props="saladProps"
      :food-prep="foodPrep"
      :category-name="menuEditStore.menuCategories?.salads"
    />
  </div>
  <br /><br />
  <div class="db-card" v-if="salads.length > 0">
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
        <tbody class="db-table-body" v-if="salads.length > 0">
          <tr class="db-table-body-tr" v-for="salad in salads" :key="salad">
            <td class="db-table-body-td">
              {{ salad.name }}
            </td>
            <td class="db-table-body-td text-center">
              {{ salad.flat_price.replace(".", ",") }}
            </td>
            <th class="db-table-head-th text-center">
              {{ enums.preparedByArray[salad.prepared_by] }}
            </th>
            <th class="db-table-head-th text-center">
              {{ salad.food_prep }}
            </th>
            <td class="db-table-body-td">
              <span :class="statusClass(salad.status)">
                {{ enums.statusEnumArray[salad.status] }}
              </span>
            </td>
            <td class="db-table-body-td">
              <SmIconModalEditComponent
                @click="edit(salad)"
                v-if="currentBranchData.option != 1"
              />
              <SmIconDeleteComponent
                @click="showConfirmDelete(salad.id)"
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
