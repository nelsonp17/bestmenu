<script setup>
import statusEnum from "../../../../enums/modules/statusEnum";
import appService from "../../../../services/appService";
import SmIconDeleteComponent from "../../components/buttons/SmIconDeleteComponent.vue";
import SmIconModalEditComponent from "../../components/buttons/SmIconModalEditComponent.vue";
import MenuFoodEntreeCreateComponent from "./MenuFoodEntreeCreateComponent.vue";
import MenuFoodEntreeSelectorComponent from "./MenuFoodEntreeSelectorComponent.vue";
import preparedBy from "../../../../enums/modules/preparedBy";
import { reactive, computed, onMounted, ref } from "vue";
import { useI18n } from "vue-i18n";
import { useMenuFoodEntreeStore } from "@/stores";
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
const menuFoodEntreeStore = useMenuFoodEntreeStore();
const menuEditStore = useMenuEditStore();
const branchStore = useBranchStore();

const currentBranchData = computed(() => {
  return branchStore.show;
});

// Variables para el modal de confirmación de eliminación
const entreeIdToDelete = ref(null);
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
const entreeProps = reactive({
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


const entrees = computed(() => menuFoodEntreeStore.lists || {});
const activeEntrees = computed(() =>
  entrees.value.filter((entree) => entree.status === 5),
);
const pagination = computed(() => menuFoodEntreeStore.pagination || {});
const paginationPage = computed(() => menuFoodEntreeStore.page || {});

// Referencia al componente MenuFoodEntreeCreateComponent
const entreeCreateRef = ref(null);

const statusClass = (status) => {
  return appService.statusClass(status);
};

const list = async (page = 1) => {
  loading.isActive = true;
  entreeProps.search.page = page;
  let res = null;

  const data = {
    id: props.item,
    ...entreeProps.search
  };

  try {
    res = await menuFoodEntreeStore.fetchLists(data);
  } catch (error) {
    res = error;
  } finally {
    loading.isActive = false;
    toastHandlerTenantStore.handleAlertRes(res, "");
  }
};

const edit = async (menuFoodEntree) => {
  appService.modalShow("#entreeModal");
  loading.isActive = true;

  try {
    await menuFoodEntreeStore.edit(menuFoodEntree.id);

    entreeProps.form = {
      name: menuFoodEntree.name,
      price: menuFoodEntree.flat_price.replace(".", ","),
      food_prep: menuFoodEntree.food_prep,
      prepared_by: menuFoodEntree.prepared_by,
      status: menuFoodEntree.status,
    };

    // Llamar a la función para establecer el formulario original después de un pequeño delay
    // para asegurar que Vue haya actualizado el DOM
    setTimeout(() => {
      if (entreeCreateRef.value && entreeCreateRef.value.initializeForEdit) {
        entreeCreateRef.value.initializeForEdit();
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
  const currentPageHasOnlyOneItem = entrees.value.length === 1;

  try {
    loading.isActive = true;
    res = await menuFoodEntreeStore.destroy({
      item: props.item,
      id: id,
      search: entreeProps.search,
    });

    hideDeleteModal();

    // Si solo había 1 elemento en la página actual y no estamos en la página 1
    if (currentPageHasOnlyOneItem && entreeProps.search.page > 1) {
      // Ir a la página anterior
      entreeProps.search.page = entreeProps.search.page - 1;
      await list(entreeProps.search.page);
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
  entreeIdToDelete.value = id;
  showDeleteModal.value = true;
};

// Ocultar el modal de confirmación
const hideDeleteModal = () => {
  entreeIdToDelete.value = null;
  showDeleteModal.value = false;
};

// Confirmar la eliminación
const confirmDelete = () => {
  destroy(entreeIdToDelete.value);
};

// Función para manejar el cambio de selección del selector de entrantes
const handleEntreeSelectionChange = async (selectionData) => {
  try {
    loading.isActive = true;
    const res = await menuFoodEntreeStore.includeEntree({
      id: selectionData.menuId,
      form: {
        include: selectionData.include,
      },
    });

    toastHandlerTenantStore.handleAlertRes(
      res,
      $t("message.entree_include_updated_successfully"),
    );
  } catch (error) {
    toastHandlerTenantStore.handleAlertRes(error, "");
  } finally {
    loading.isActive = false;
  }
};

onMounted(() => {
  toastHandlerTenantStore.toastServiceTenant = toastService;
  entreeProps.id = props.item;
  entreeProps.search.id = props.item;
  list();
});
</script>

<template>
  <div class="">
    <MenuFoodEntreeCreateComponent
      v-if="currentBranchData.option != 1"
      ref="entreeCreateRef"
      :props="entreeProps"
      :food-prep="foodPrep"
      :category-name="menuEditStore.menuCategories?.starters"
    />
    <div
      class="form-col-12 sm:form-col-6 mt-4"
      v-if="currentBranchData.option != 1 && activeEntrees.length > 0"
    >
      <label for="name" class="db-field-title">{{
        $t("label.select_number_of_entrees")
      }}</label>
      <MenuFoodEntreeSelectorComponent
        :entrees="activeEntrees"
        :menu-id="props.item"
        @selection-changed="handleEntreeSelectionChange"
      />
    </div>
  </div>
  <br /><br />
  <div class="db-card" v-if="entrees.length > 0">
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
        <tbody class="db-table-body" v-if="entrees.length > 0">
          <tr class="db-table-body-tr" v-for="entree in entrees" :key="entree.id">
            <td class="db-table-body-td">
              {{ entree.name }}
            </td>
            <td class="db-table-body-td text-center">
              {{ entree.flat_price.replace(".", ",") }}
            </td>
            <th class="db-table-head-th text-center">
              {{ enums.preparedByArray[entree.prepared_by] }}
            </th>
            <th class="db-table-head-th text-center">
              {{ entree.food_prep }}
            </th>
            <td class="db-table-body-td">
              <span :class="statusClass(entree.status)">
                {{ enums.statusEnumArray[entree.status] }}
              </span>
            </td>
            <td class="db-table-body-td">
              <SmIconModalEditComponent
                @click="edit(entree)"
                v-if="currentBranchData.option != 1"
              />
              <SmIconDeleteComponent
                @click="showConfirmDelete(entree.id)"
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
