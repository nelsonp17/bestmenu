<script setup>
import statusEnum from "../../../../enums/modules/statusEnum";
import appService from "../../../../services/appService";
import SmIconDeleteComponent from "../../components/buttons/SmIconDeleteComponent.vue";
import SmIconModalEditComponent from "../../components/buttons/SmIconModalEditComponent.vue";
import MenuFoodDrinkCreateComponent from "./MenuFoodDrinkCreateComponent.vue";
import preparedBy from "../../../../enums/modules/preparedBy";
import MenuFoodDrinkSelectorComponent from "./MenuFoodDrinkSelectorComponent.vue";
import { ref, reactive, computed, onMounted } from "vue";
import { useI18n } from "vue-i18n";
import { useMenuFoodDrinkStore } from "@/stores";
import { useMenuEditStore } from "@/stores/menuEdit";
import { useToastServiceTenant } from "@/services/useToastServiceTenant";
import { useToastHandlerTenantStore } from "@/stores/tenant/toast_handler";
import ModalConfirmDelete from "@/components/frontend/components/ModalConfirmDelete.vue";
import PaginationTextComponent from "@/components/admin/components/pagination/PaginationTextComponent.vue";
import PaginationBox from "@/components/admin/components/pagination/PaginationBox.vue";
import PaginationSMBox from "@/components/admin/components/pagination/PaginationSMBox.vue";
import { useBranchStore } from "@/stores";

const { t: $t } = useI18n();

const menuFoodDrinkStore = useMenuFoodDrinkStore();
const menuEditStore = useMenuEditStore();
const branchStore = useBranchStore();
const toastService = useToastServiceTenant();
const toastHandlerTenantStore = useToastHandlerTenantStore();

const currentBranchData = computed(() => {
  return branchStore.show;
});

// Variables para el modal de confirmación de eliminación
const drinkIdToDelete = ref(null);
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
const drinkProps = reactive({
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

const drinks = computed(() => menuFoodDrinkStore.lists || {});
const activeDrinks = computed(() =>
  drinks.value.filter((drink) => drink.status === 5),
);
const pagination = computed(() => menuFoodDrinkStore.pagination || {});
const paginationPage = computed(() => menuFoodDrinkStore.page || {});

// Referencia al componente MenuFoodDrinkCreateComponent
const drinkCreateRef = ref(null);

const statusClass = (status) => {
  return appService.statusClass(status);
};

const list = async (page = 1) => {
  loading.isActive = true;
  drinkProps.search.page = page;
  let res = null;

  const data = {
    id: props.item,
    ...drinkProps.search
  };

  try {
    res = await menuFoodDrinkStore.fetchLists(data);
  } catch (err) {
    res = err;
  } finally {
    loading.isActive = false;
    toastHandlerTenantStore.handleAlertRes(res, "");
  }
};
const edit = async (menuFoodDrink) => {
  appService.modalShow("#drinkModal");
  loading.isActive = true;

  try {
    await menuFoodDrinkStore.edit(menuFoodDrink.id);

    drinkProps.form = {
      name: menuFoodDrink.name,
      price: menuFoodDrink.flat_price.replace(".", ","),
      food_prep: menuFoodDrink.food_prep,
      prepared_by: menuFoodDrink.prepared_by,
      status: menuFoodDrink.status,
    };

    // Llamar a la función para establecer el formulario original después de un pequeño delay
    // para asegurar que Vue haya actualizado el DOM
    setTimeout(() => {
      if (drinkCreateRef.value && drinkCreateRef.value.initializeForEdit) {
        drinkCreateRef.value.initializeForEdit();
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
  const currentPageHasOnlyOneItem = drinks.value.length === 1;

  try {
    loading.isActive = true;
    res = await menuFoodDrinkStore.destroy({
      item: props.item,
      id: id,
      search: drinkProps.search,
    });

    hideDeleteModal();

    // Si solo había 1 elemento en la página actual y no estamos en la página 1
    if (currentPageHasOnlyOneItem && drinkProps.search.page > 1) {
      // Ir a la página anterior
      drinkProps.search.page = drinkProps.search.page - 1;
      await list(drinkProps.search.page);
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
  drinkIdToDelete.value = id;
  showDeleteModal.value = true;
};

// Ocultar el modal de confirmación
const hideDeleteModal = () => {
  drinkIdToDelete.value = null;
  showDeleteModal.value = false;
};

// Confirmar la eliminación
const confirmDelete = () => {
  destroy(drinkIdToDelete.value);
};

// Función para manejar el cambio de selección del selector de bebidas
const handleDrinkSelectionChange = async (selectionData) => {
  try {
    loading.isActive = true;
    const res = await menuFoodDrinkStore.includeDrink({
      id: selectionData.menuId,
      form: {
        include: selectionData.include,
      },
    });

    toastHandlerTenantStore.handleAlertRes(
      res,
      $t("message.drink_include_updated_successfully"),
    );
  } catch (error) {
    toastHandlerTenantStore.handleAlertRes(error, "");
  } finally {
    loading.isActive = false;
  }
};

onMounted(() => {
  drinkProps.id = props.item;
  drinkProps.search.id = props.item;
  toastHandlerTenantStore.toastServiceTenant = toastService;
  list();
});
</script>

<template>
  <div>
    <MenuFoodDrinkCreateComponent
      v-if="currentBranchData.option != 1"
      ref="drinkCreateRef"
      :props="drinkProps"
      :food-prep="foodPrep"
      :category-name="menuEditStore.menuCategories?.drinks"
    />
    <div
      class="form-col-12 sm:form-col-6 mt-4"
      v-if="currentBranchData.option != 1 && activeDrinks.length > 0"
    >
      <label for="name" class="db-field-title">{{
        $t("label.select_number_of_drinks")
      }}</label>
      <MenuFoodDrinkSelectorComponent
        :drinks="activeDrinks"
        :menu-id="props.item"
        @selection-changed="handleDrinkSelectionChange"
      />
    </div>
  </div>
  <br /><br />
  <div class="db-card" v-if="drinks.length > 0">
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
        <tbody class="db-table-body" v-if="drinks.length > 0">
          <tr class="db-table-body-tr" v-for="drink in drinks" :key="drink.id">
            <td class="db-table-body-td">
              {{ drink.name }}
            </td>
            <td class="db-table-body-td text-center">
              {{ drink.flat_price.replace(".", ",") }}
            </td>
            <th class="db-table-head-th text-center">
              {{ enums.preparedByArray[drink.prepared_by] }}
            </th>
            <th class="db-table-head-th text-center">
              {{ drink.food_prep }}
            </th>
            <td class="db-table-body-td">
              <span :class="statusClass(drink.status)">
                {{ enums.statusEnumArray[drink.status] }}
              </span>
            </td>
            <td class="db-table-body-td">
              <SmIconModalEditComponent
                @click="edit(drink)"
                v-if="currentBranchData.option != 1"
              />
              <SmIconDeleteComponent
                @click="showConfirmDelete(drink.id)"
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
