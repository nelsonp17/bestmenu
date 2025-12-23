<!-- eslint-disable vue/block-lang -->
<script setup>
import statusEnum from "../../../../enums/modules/statusEnum";
import appService from "../../../../services/appService";
import SmIconDeleteComponent from "../../components/buttons/SmIconDeleteComponent.vue";
import SmIconModalEditComponent from "../../components/buttons/SmIconModalEditComponent.vue";
import ItemAddonCreateComponent from "./ItemAddonCreateComponent.vue";
import { reactive, computed, onMounted, ref } from "vue";
import { useItemAddonStore } from "../../../../stores/itemAddon";
import { useI18n } from "vue-i18n";
import { useToastServiceTenant } from "@/services/useToastServiceTenant";
import { useToastHandlerTenantStore } from "@/stores/tenant/toast_handler";
import ModalConfirmDelete from "@/components/frontend/components/ModalConfirmDelete.vue";
import { useItemVariationStore } from "../../../../stores/itemVariation";
import PaginationTextComponent from "@/components/admin/components/pagination/PaginationTextComponent.vue";
import PaginationBox from "@/components/admin/components/pagination/PaginationBox.vue";
import PaginationSMBox from "@/components/admin/components/pagination/PaginationSMBox.vue";
import { useBranchStore } from "@/stores/branch";

const { t: $t } = useI18n();

const itemAddonStore = useItemAddonStore();
const itemVariationStore = useItemVariationStore();
const toastService = useToastServiceTenant();
const toastHandlerTenantStore = useToastHandlerTenantStore();
const branchStore = useBranchStore();
const currentBranchData = computed(() => {
  return branchStore.show;
});

const props = defineProps({
  item: { type: String },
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
});

const addonProps = reactive({
  id: props.item,
  form: {
    addon_item_id: null,
    addon_item_variation: {},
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
const addonIdToDelete = ref(null);
const showDeleteModal = ref(false);

// Referencia al componente ItemAddonCreateComponent
const addonCreateRef = ref(null);

const addons = computed(() => itemAddonStore.lists || []);
const pagination = computed(() => itemAddonStore.pagination || []);
const paginationPage = computed(() => itemAddonStore.page || {});

const statusClass = (status) => {
  return appService.statusClass(status);
};

const list = async (page = 1) => {
  loading.isActive = true;
  addonProps.search.page = page;
  let res = null;
  try {
    res = await itemAddonStore.fetchLists(addonProps.search);
  } catch (err) {
    res = err;
  } finally {
    loading.isActive = false;
    toastHandlerTenantStore.handleAlertRes(res, "");
  }
};

const edit = async (addon) => {
  try {
    // Establecer el ID del elemento que se está editando
    itemAddonStore.edit(addon.id);

    // Mostrar el modal
    appService.modalShow("#addonModal");
    loading.isActive = true;

    // Preparar el formulario con los datos del addon
    // Importante: Usar item_addon_id en lugar de addon_item_id
    addonProps.form = {
      addon_item_id: addon.item_addon_id, // Usar item_addon_id que es el ID correcto del item
      addon_item_variation: {},
    };

    // Parsear las variaciones seleccionadas con manejo de errores
    let selectedVariations = {};
    try {
      if (
        addon.addon_item_variation &&
        typeof addon.addon_item_variation === "string"
      ) {
        selectedVariations = JSON.parse(addon.addon_item_variation);
      } else if (addon.variations && typeof addon.variations === "object") {
        selectedVariations = addon.variations;
      }
    } catch (e) {
      console.error("Error parsing variations:", e);
      selectedVariations = {};
    }

    // Verificar que item_addon_id sea válido antes de obtener variaciones
    if (addon.item_addon_id) {
      try {
        // Obtener las variaciones del item
        const res = await itemVariationStore.listGroupByAttributesFn({
          id: addon.item_addon_id, // Usar item_addon_id que es el ID correcto del item
          paginate: 0,
          order_column: "id",
          order_type: "asc",
          vuex: false,
        });

        if (res && res.data && res.data.data) {
          // Asignar las variaciones seleccionadas al formulario
          addonProps.form.addon_item_variation = selectedVariations;

          // Actualizar el componente hijo con las variaciones cargadas
          setTimeout(() => {
            if (addonCreateRef.value) {
              // Primero cargar las variaciones
              if (addonCreateRef.value.loadVariations) {
                addonCreateRef.value.loadVariations(
                  res.data.data,
                  selectedVariations,
                );
              }

              // Luego inicializar el formulario original para la detección de cambios
              if (addonCreateRef.value.initializeForEdit) {
                addonCreateRef.value.initializeForEdit();
              }
            }
          }, 200);
        } else {
          console.error("No se recibieron datos de variaciones válidos");
          // Si no hay datos de variaciones, al menos inicializar el formulario
          if (addonCreateRef.value && addonCreateRef.value.initializeForEdit) {
            addonCreateRef.value.initializeForEdit();
          }
        }
      } catch (variationError) {
        console.error("Error al obtener variaciones:", variationError);
        // Si falla la obtención de variaciones, al menos inicializar el formulario
        if (addonCreateRef.value && addonCreateRef.value.initializeForEdit) {
          addonCreateRef.value.initializeForEdit();
        }
      }
    } else {
      console.warn("addon_item_id no es válido:", addon.item_addon_id);
      // Si no hay item_id válido, al menos inicializar el formulario
      if (addonCreateRef.value && addonCreateRef.value.initializeForEdit) {
        addonCreateRef.value.initializeForEdit();
      }
    }
  } catch (error) {
    console.error("Error in edit:", error);
  } finally {
    loading.isActive = false;
  }
};

const destroy = async (id) => {
  let res;

  // Verificar si solo hay 1 elemento en la página actual antes de eliminar
  const currentPageHasOnlyOneItem = addons.value.length === 1;

  try {
    loading.isActive = true;
    res = await itemAddonStore.destroy({
      item: props.item,
      id: id,
      search: addonProps.search,
    });

    hideDeleteModal();

    // Si solo había 1 elemento en la página actual y no estamos en la página 1
    if (currentPageHasOnlyOneItem && addonProps.search.page > 1) {
      // Ir a la página anterior
      addonProps.search.page = addonProps.search.page - 1;
      await list(addonProps.search.page);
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
  addonIdToDelete.value = id;
  showDeleteModal.value = true;
};

// Ocultar el modal de confirmación
const hideDeleteModal = () => {
  addonIdToDelete.value = null;
  showDeleteModal.value = false;
};

// Confirmar la eliminación
const confirmDelete = () => {
  destroy(addonIdToDelete.value);
};

onMounted(() => {
  toastHandlerTenantStore.toastServiceTenant = toastService;
  addonProps.id = props.item;
  addonProps.search.id = props.item;
  list();
});
</script>

<template>
  <ItemAddonCreateComponent ref="addonCreateRef" :props="addonProps" v-if="currentBranchData.option != 1" />
  <br /><br />
  <div class="db-card" v-if="addons.length > 0">
    <div class="db-table-responsive">
      <table class="db-table stripe">
        <thead class="db-table-head">
          <tr class="db-table-head-tr">
            <th class="db-table-head-th">{{ $t("label.name") }}</th>
            <th class="db-table-head-th">{{ $t("label.additional_price") }}</th>
            <th class="db-table-head-th">{{ $t("label.status") }}</th>
            <th class="db-table-head-th">{{ $t("label.action") }}</th>
          </tr>
        </thead>
        <tbody class="db-table-body" v-if="addons.length > 0">
          <tr class="db-table-body-tr" v-for="addon in addons" :key="addon">
            <td class="db-table-body-td">
              {{ addon.addon_item_name }}<br />
              <template v-if="addon.variation_names.length > 0">
                <span
                  v-for="(variationName, index) in addon.variation_names"
                  :key="index"
                >
                  {{ variationName.attribute_name }} : {{ variationName.name }}
                  <span v-if="index + 1 < addon.variation_names.length"
                    >,
                  </span>
                </span>
              </template>
            </td>
            <td class="db-table-body-td">
              {{ addon.total_flat_price.replace(".", ",") }}
            </td>
            <td class="db-table-body-td">
              <span :class="statusClass(addon.addon_item_status)">
                {{ enums.statusEnumArray[addon.addon_item_status] }}
              </span>
            </td>
            <td class="db-table-body-td">
              <SmIconModalEditComponent @click="edit(addon)" v-if="currentBranchData.option != 1" />
              <SmIconDeleteComponent @click="showConfirmDelete(addon.id)" v-if="currentBranchData.option != 1" />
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
    :message="$t('label.confirm_delete_addon')"
    @confirm="confirmDelete"
    @cancel="hideDeleteModal"
  />
</template>
