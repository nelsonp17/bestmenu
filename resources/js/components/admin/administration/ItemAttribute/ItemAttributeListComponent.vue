<script setup>
import { ref, reactive, computed, onMounted, watch } from "vue";
import { useI18n } from "vue-i18n";
import LoadingComponent from "../../components/LoadingComponent.vue";
import ItemAttributeCreateComponent from "./ItemAttributeCreateComponent.vue";
import alertService from "../../../../services/alertService";
import PaginationTextComponent from "../../components/pagination/PaginationTextComponent.vue";
import PaginationBox from "../../components/pagination/PaginationBox.vue";
import PaginationSMBox from "../../components/pagination/PaginationSMBox.vue";
import appService from "../../../../services/appService";
import statusEnum from "../../../../enums/modules/statusEnum";
import TableLimitComponent from "../../components/TableLimitComponent.vue";
import SmDeleteComponent from "../../components/buttons/SmDeleteComponent.vue";
import SmModalEditComponent from "../../components/buttons/SmModalEditComponent.vue";
import { useBranchStore } from "@/stores/branch";
import { useItemAttributeStore } from "@/stores/itemAttribute";
import { useDefaultAccessStore } from "@/stores/defaultAccess";
import { useGlobalStateStore } from "@/stores";
import ModalConfirmDelete from "@/components/frontend/components/ModalConfirmDelete.vue";

const { t } = useI18n();

// Stores
const branchStore = useBranchStore();
const itemAttributeStore = useItemAttributeStore();
const defaultAccessStore = useDefaultAccessStore();
const globalState = useGlobalStateStore();

// Reactive state (equivalent to data())
const loading = reactive({
  isActive: false,
});

const enums = {
  // This doesn't need to be reactive as its content is static after init
  statusEnum: statusEnum,
  statusEnumArray: {
    [statusEnum.ACTIVE]: t("label.active"),
    [statusEnum.INACTIVE]: t("label.inactive"),
  },
};

// This was a data property named 'props' in the original component.
// It's used internally and passed to ItemAttributeCreateComponent.
const props = reactive({
  form: {
    name: "",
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

// Computed properties
const itemAttributes = computed(() => itemAttributeStore.lists || {});
const pagination = computed(() => itemAttributeStore.pagination || {});
const paginationPage = computed(() => itemAttributeStore.page || {});
const branchID = computed(() => branchStore.currentBranch.id);

// Computed para obtener la sucursal actual
const currentBranchId = computed(() => {
  return defaultAccessStore.show?.branch_id || null;
});

// Computed para obtener los datos completos de la sucursal actual
const currentBranchData = computed(() => {
  return branchStore.show;
});

// Watchers
watch(branchID, (newValue, oldValue) => {
  if (newValue) {
    list();
  }
});

// Watcher para obtener datos de la sucursal cuando cambie el ID
// watch(currentBranchId, async (newBranchId, oldBranchId) => {
//   if (newBranchId && newBranchId !== oldBranchId) {
//     try {
//       await branchStore.fetchShow(newBranchId);
//       console.log("Datos completos de la sucursal actual:", currentBranchData.value);
//       console.log("Option de la sucursal:", currentBranchData.value?.option);
//     } catch (error) {
//       console.error("Error al obtener datos de la sucursal:", error);
//     }
//   }
// });

// Methods
const statusClass = (status) => {
  return appService.statusClass(status);
};


const list = async (page = 1) => {
    globalState.isLoading = true;
    loading.isActive = true;
    props.search.page = page;
    if (branchID.value) {
        try {
            await itemAttributeStore.fetchLists(props.search, branchID.value);
        } catch (err) {
            //
        } finally {
            loading.isActive = false;
            globalState.isLoading = false;
        }
    } else {
        loading.isActive = false;
        globalState.isLoading = false;
    }

};

const edit = (itemAttribute) => {
  appService.modalShow();
  loading.isActive = true;

  try {
    // Establecer el ID del elemento que se está editando
    itemAttributeStore.edit(itemAttribute.id);

    props.form = {
      name: itemAttribute.name,
      status: itemAttribute.status,
    };

    // Llamar a la función para establecer el formulario original después de un pequeño delay
    // para asegurar que Vue haya actualizado el DOM
    setTimeout(() => {
      if (
        itemAttributeCreateRef.value &&
        itemAttributeCreateRef.value.initializeForEdit
      ) {
        itemAttributeCreateRef.value.initializeForEdit();
      }
    }, 100);
  } catch (error) {
    console.error("Error in edit:", error);
  } finally {
    loading.isActive = false;
  }
};

// Mostrar el modal de confirmación
const showConfirmDelete = (id) => {
  itemAttributeIdToDelete.value = id;
  showDeleteModal.value = true;
};

// Ocultar el modal de confirmación
const hideDeleteModal = () => {
  itemAttributeIdToDelete.value = null;
  showDeleteModal.value = false;
};

const destroy = async (id) => {
  let res;
  try {
    globalState.isLoading = true;
    loading.isActive = true;
    res = await itemAttributeStore.destroy({
      id: id,
      search: props.search,
    });
    // Refetch list after successful deletion
    await itemAttributeStore.fetchLists(props.search, branchID.value);
    hideDeleteModal();
    alertService.successFlip(null, t("menu.item_attributes"));
  } catch (err) {
    res = err;
    alertService.error(
      err.response?.data?.message || t("message.common_error"),
    );
  } finally {
    loading.isActive = false;
    globalState.isLoading = false;
  }
};

// Variables para el modal de confirmación de eliminación
const itemAttributeIdToDelete = ref(null);
const showDeleteModal = ref(false);

// Referencia al componente ItemAttributeCreateComponent
const itemAttributeCreateRef = ref(null);

// Confirmar la eliminación
const confirmDelete = () => {
  destroy(itemAttributeIdToDelete.value);
};

// Lifecycle hooks
onMounted(async () => {
  console.log("currentBranchId: ", currentBranchId.value);
    globalState.isLoading = true;

  // // Obtener datos completos de la sucursal actual
  // if (currentBranchId.value) {
  //   try {
  //     await branchStore.fetchShow(currentBranchId.value);
  //     console.log("Datos completos de la sucursal actual:", currentBranchData.value);
  //     console.log("Option de la sucursal:", currentBranchData.value?.option);
  //   } catch (error) {
  //     console.error("Error al obtener datos de la sucursal:", error);
  //   }
  // }

  await list();
  globalState.isLoading = false;
});
</script>

<template>
  <LoadingComponent :props="loading" />

  <div class="db-card db-tab-div active">
    <div class="db-card-header border-none">
      <h3 class="db-card-title">{{ $t("menu.item_attributes") }}</h3>
      <div class="db-card-filter">
        <TableLimitComponent
          :method="list"
          :search="props.search"
          :page="paginationPage"
        />
        <ItemAttributeCreateComponent ref="itemAttributeCreateRef" :props="props" v-if="currentBranchData.option != 1" />
      </div>
    </div>

    <div class="db-table-responsive">
      <table class="db-table stripe">
        <thead class="db-table-head">
          <tr class="db-table-head-tr">
            <th class="db-table-head-th">{{ $t("label.name") }}</th>
            <th class="db-table-head-th">
              {{ $t("label.status") }}
            </th>
            <th class="db-table-head-th">
              {{ $t("label.action") }}
            </th>
          </tr>
        </thead>
        <tbody class="db-table-body" v-if="itemAttributes.length > 0">
          <tr
            class="db-table-body-tr"
            v-for="itemAttribute in itemAttributes"
            :key="itemAttribute"
          >
            <td class="db-table-body-td">
              {{ itemAttribute.name }}
            </td>
            <td class="db-table-body-td">
              <span :class="statusClass(itemAttribute.status)">
                {{ enums.statusEnumArray[itemAttribute.status] }}
              </span>
            </td>
            <td v-if="currentBranchData.option != 1" class="db-table-body-td">
              <div
                class="flex items-center justify-start gap-1.5 sm:items-start sm:justify-start"
              >
                <SmModalEditComponent @click="edit(itemAttribute)" v-if="currentBranchData.option != 1" />
                <SmDeleteComponent @click="showConfirmDelete(itemAttribute.id)" v-if="currentBranchData.option != 1" />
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
      <div class="hidden sm:flex sm:flex-1 sm:items-center sm:justify-between">
        <PaginationTextComponent :props="{ page: paginationPage }" />
        <PaginationBox :pagination="pagination" :method="list" />
      </div>
    </div>
  </div>

    <!-- Modal de confirmación de eliminación -->
    <ModalConfirmDelete
    :is-visible="showDeleteModal"
    :message="$t('label.confirm_delete_item_attribute')"
    @confirm="confirmDelete"
    @cancel="hideDeleteModal"
  />
</template>
