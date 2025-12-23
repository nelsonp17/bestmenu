<script setup>
import statusEnum from "../../../../enums/modules/statusEnum";
import appService from "../../../../services/appService";
import SmIconDeleteComponent from "../../components/buttons/SmIconDeleteComponent.vue";
import SmIconModalEditComponent from "../../components/buttons/SmIconModalEditComponent.vue";
import ItemVariationCreateComponent from "./ItemVariationCreateComponent.vue";
import { useI18n } from "vue-i18n";
import { reactive, computed, onMounted, ref } from "vue";
import { useItemVariationStore } from "../../../../stores/itemVariation";
import { useToastServiceTenant } from "@/services/useToastServiceTenant";
import { useToastHandlerTenantStore } from "@/stores/tenant/toast_handler";
import ModalConfirmDelete from "@/components/frontend/components/ModalConfirmDelete.vue";
import PaginationTextComponent from "@/components/admin/components/pagination/PaginationTextComponent.vue";
import PaginationBox from "@/components/admin/components/pagination/PaginationBox.vue";
import PaginationSMBox from "@/components/admin/components/pagination/PaginationSMBox.vue";
import { useBranchStore } from "@/stores/branch";

const props = defineProps({
  item: { type: String },
});

const { t: $t } = useI18n();
const itemVariationStore = useItemVariationStore();
const toastService = useToastServiceTenant();
const toastHandlerTenantStore = useToastHandlerTenantStore();
const branchStore = useBranchStore();
const loading = reactive({
  isActive: false,
});

const currentBranchData = computed(() => {
  return branchStore.show;
});

const enums = {
  statusEnum: statusEnum,
  statusEnumArray: {
    [statusEnum.ACTIVE]: $t("label.active"),
    [statusEnum.INACTIVE]: $t("label.inactive"),
  },
};

const variationProps = reactive({
  id: 0,
  form: {
    name: "",
    price: null,
    item_attribute_id: null,
    caution: "",
    status: statusEnum.ACTIVE,
  },
  search: {
    paginate: 1,
    page: 1,
    per_page: 10,
    order_column: "item_attribute_name",
    order_type: "asc",
  },
});

// Variables para el modal de confirmación de eliminación
const variationIdToDelete = ref(null);
const showDeleteModal = ref(false);

// Referencia al componente ItemVariationCreateComponent
const variationCreateRef = ref(null);

onMounted(() => {
  toastHandlerTenantStore.toastServiceTenant = toastService;
  variationProps.id = props.item;
  variationProps.search.id = props.item;
  list();
});

const variations = computed(() => itemVariationStore.lists || []);
const pagination = computed(() => itemVariationStore.pagination || []);
const paginationPage = computed(() => itemVariationStore.page || {});

const statusClass = (status) => {
  return appService.statusClass(status);
};

const list = async (page = 1) => {
  loading.isActive = true;
  variationProps.search.page = page;
  let res = null;
  try {
    res = await itemVariationStore.listsFn(variationProps.search);
  } catch (err) {
    res = err;
  } finally {
    loading.isActive = false;
    toastHandlerTenantStore.handleAlertRes(res, "");
  }
};

const editFn = (itemVariation) => {
  appService.modalShow();
  loading.isActive = true;

  try {
    // Establecer el ID del elemento que se está editando
    itemVariationStore.editFn(itemVariation.id);

    variationProps.form = {
      name: itemVariation.name,
      price: itemVariation.flat_price.replace(".", ","),
      item_attribute_id: itemVariation.item_attribute_id,
      caution: itemVariation.caution,
      status: itemVariation.status,
    };

    // Llamar a la función para establecer el formulario original después de un pequeño delay
    // para asegurar que Vue haya actualizado el DOM
    setTimeout(() => {
      if (
        variationCreateRef.value &&
        variationCreateRef.value.initializeForEdit
      ) {
        variationCreateRef.value.initializeForEdit();
      }
    }, 100);
  } catch (error) {
    console.error("Error in edit:", error);
  } finally {
    loading.isActive = false;
  }
};

const destroyFn = async (id) => {
  let res;
  try {
    loading.isActive = true;
    res = await itemVariationStore.destroyFn({
      item: props.item,
      id: id,
      search: variationProps.search,
    });
    hideDeleteModal();
  } catch (err) {
    res = err;
  } finally {
    loading.isActive = false;
    toastHandlerTenantStore.handleAlertRes(
      res,
      $t("message.variation_deleted_successfully"),
    );
  }
};

// Mostrar el modal de confirmación
const showConfirmDelete = (id) => {
  variationIdToDelete.value = id;
  showDeleteModal.value = true;
};

// Ocultar el modal de confirmación
const hideDeleteModal = () => {
  variationIdToDelete.value = null;
  showDeleteModal.value = false;
};

// Confirmar la eliminación
const confirmDelete = () => {
  destroyFn(variationIdToDelete.value);
};
</script>

<template>
  <ItemVariationCreateComponent
    ref="variationCreateRef"
    :props="variationProps"
    v-if="currentBranchData.option != 1"
  />
  <br /><br />
  <div class="db-card mb-5" v-if="variations.length > 0">
    <div class="db-card-header border-none">
      <h3 class="db-card-title">{{ $t("menu.variations") }}</h3>
    </div>
    <div class="db-table-responsive">
      <table class="db-table stripe">
        <thead class="db-table-head">
          <tr class="db-table-head-tr">
            <th class="db-table-head-th">{{ $t("label.variant") }}</th>
            <th class="db-table-head-th">{{ $t("label.name") }}</th>
            <th class="db-table-head-th">
              {{ $t("label.additional_price") }}
            </th>
            <th class="db-table-head-th">
              {{ $t("label.status") }}
            </th>
            <th class="db-table-head-th">
              {{ $t("label.action") }}
            </th>
          </tr>
        </thead>
        <tbody class="db-table-body">
          <tr
            class="db-table-body-tr"
            v-for="variation in variations"
            :key="variation.id"
          >
            <td class="db-table-body-td">
              {{ variation.item_attribute }}
            </td>
            <td class="db-table-body-td">
              {{ variation.name }}
            </td>
            <td class="db-table-body-td">
              {{ variation.flat_price.replace(".", ",") }}
            </td>
            <td class="db-table-body-td">
              <span :class="statusClass(variation.status)">
                {{ enums.statusEnumArray[variation.status] }}
              </span>
            </td>
            <td class="db-table-body-td">
              <SmIconModalEditComponent @click="editFn(variation)" v-if="currentBranchData.option != 1" />
              <SmIconDeleteComponent @click="showConfirmDelete(variation.id)" v-if="currentBranchData.option != 1" />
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
    :message="$t('label.confirm_delete_variation')"
    @confirm="confirmDelete"
    @cancel="hideDeleteModal"
  />
</template>
