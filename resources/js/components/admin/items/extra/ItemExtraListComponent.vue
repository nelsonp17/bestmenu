<script setup>
import statusEnum from "../../../../enums/modules/statusEnum";
import appService from "../../../../services/appService";
import SmIconDeleteComponent from "../../components/buttons/SmIconDeleteComponent.vue";
import SmIconModalEditComponent from "../../components/buttons/SmIconModalEditComponent.vue";
import ItemExtraCreateComponent from "./ItemExtraCreateComponent.vue";
import { useI18n } from "vue-i18n";
import { reactive, ref, computed, onMounted } from "vue";
import { useItemExtraStore } from "../../../../stores/itemExtra";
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
const itemExtraStore = useItemExtraStore();
const toastService = useToastServiceTenant();
const toastHandlerTenantStore = useToastHandlerTenantStore();
const branchStore = useBranchStore();
const currentBranchData = computed(() => {
  return branchStore.show;
});
const loading = reactive({
  isActive: false,
});

const enums = {
  statusEnum: statusEnum,
  statusEnumArray: {
    [statusEnum.ACTIVE]: $t("label.active"),
    [statusEnum.INACTIVE]: $t("label.inactive"),
  },
};

const extraProps = reactive({
  id: 0,
  form: {
    name: "",
    price: null,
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

// Variables para el modal de confirmación de eliminación
const extraIdToDelete = ref(null);
const showDeleteModal = ref(false);

// Referencia al componente ItemExtraCreateComponent
const extraCreateRef = ref(null);

const extras = computed(() => itemExtraStore.lists || []);
const pagination = computed(() => itemExtraStore.pagination || []);
const paginationPage = computed(() => itemExtraStore.page || {});

const statusClass = (status) => {
  return appService.statusClass(status);
};

const list = async (page = 1) => {
  loading.isActive = true;
  extraProps.search.page = page;
  let res = null;
  try {
    res = await itemExtraStore.listsFn(extraProps.search);
    loading.isActive = false;
  } catch (err) {
    loading.isActive = false;
    toastHandlerTenantStore.handleAlertRes(res, "");
  }
};

const editFn = (itemExtra) => {
  appService.modalShow("#extraModal");
  loading.isActive = true;

  try {
    // Establecer el ID del elemento que se está editando
    itemExtraStore.editFn(itemExtra.id);

    extraProps.form = {
      name: itemExtra.name,
      price: itemExtra.flat_price.replace(".", ","),
      status: itemExtra.status,
    };

    // Llamar a la función para establecer el formulario original después de un pequeño delay
    // para asegurar que Vue haya actualizado el DOM
    setTimeout(() => {
      if (extraCreateRef.value && extraCreateRef.value.initializeForEdit) {
        extraCreateRef.value.initializeForEdit();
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
    res = await itemExtraStore.destroyFn({
      item: props.item,
      id: id,
      search: extraProps.search,
    });
    hideDeleteModal();
  } catch (err) {
    res = err;
  } finally {
    loading.isActive = false;
    toastHandlerTenantStore.handleAlertRes(
      res,
      $t("message.extra_deleted_successfully"),
    );
  }
};

// Mostrar el modal de confirmación
const showConfirmDelete = (id) => {
  extraIdToDelete.value = id;
  showDeleteModal.value = true;
};

// Ocultar el modal de confirmación
const hideDeleteModal = () => {
  extraIdToDelete.value = null;
  showDeleteModal.value = false;
};

// Confirmar la eliminación
const confirmDelete = () => {
  destroyFn(extraIdToDelete.value);
};

onMounted(() => {
  toastHandlerTenantStore.toastServiceTenant = toastService;
  extraProps.id = props.item;
  extraProps.search.id = props.item;
  list();
});
</script>

<template>
  <ItemExtraCreateComponent ref="extraCreateRef" :props="extraProps" v-if="currentBranchData.option != 1" />
  <br /><br />
  <div class="db-card" v-if="extras.length > 0">
    <div class="db-table-responsive">
      <table class="db-table stripe">
        <thead class="db-table-head">
          <tr class="db-table-head-tr">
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
        <tbody class="db-table-body" v-if="extras.length > 0">
          <tr class="db-table-body-tr" v-for="extra in extras" :key="extra">
            <td class="db-table-body-td">
              {{ extra.name }}
            </td>
            <td class="db-table-body-td">
              {{ extra.flat_price.replace(".", ",") }}
            </td>
            <td class="db-table-body-td">
              <span :class="statusClass(extra.status)">
                {{ enums.statusEnumArray[extra.status] }}
              </span>
            </td>
            <td class="db-table-body-td">
              <SmIconModalEditComponent @click="editFn(extra)" v-if="currentBranchData.option != 1" />
              <SmIconDeleteComponent @click="showConfirmDelete(extra.id)" v-if="currentBranchData.option != 1" />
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
    :message="$t('label.confirm_delete_extra')"
    @confirm="confirmDelete"
    @cancel="hideDeleteModal"
  />
</template>
