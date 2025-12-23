<script setup>
import LoadingComponent from "../../components/LoadingComponent.vue";
import ZonesTableCreateComponent from "./ZonesTableCreateComponent.vue";
import alertService from "../../../../services/alertService";
import PaginationTextComponent from "../../components/pagination/PaginationTextComponent.vue";
import PaginationBox from "../../components/pagination/PaginationBox.vue";
import PaginationSMBox from "../../components/pagination/PaginationSMBox.vue";
import appService from "../../../../services/appService";
import statusEnum from "../../../../enums/modules/statusEnum";
import TableLimitComponent from "../../components/TableLimitComponent.vue";
import SmDeleteComponent from "../../components/buttons/SmDeleteComponent.vue";
import SmModalEditComponent from "../../components/buttons/SmModalEditComponent.vue";
import SmViewComponent from "../../components/buttons/SmViewComponent.vue";
import { useZonesTableStore, useBackendGlobalStateStore, useGlobalStateStore } from "@/stores";
import { reactive, computed, onMounted, watch, ref } from "vue";
import { useI18n } from "vue-i18n";
import ModalConfirmDelete from "@/components/frontend/components/ModalConfirmDelete.vue";

const { t: $t } = useI18n();
const zonesTableStore = useZonesTableStore();
const backendGlobalState = useBackendGlobalStateStore();
const globalState = useGlobalStateStore();

const zoneId = reactive({ value: null });
const showDeleteModal = reactive({ value: false });

// Referencia al componente ZoneCreateComponent
const zoneCreateRef = ref(null);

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

const props = reactive({
  form: {
    name: "",
    status: statusEnum.ACTIVE,
    description: "",
  },
  search: {
    paginate: 1,
    page: 1,
    per_page: 10,
    order_column: "id",
    order_type: "desc",
  },
});

const zones = computed(() => {
  console.log("zones computed:", zonesTableStore.lists);
  return zonesTableStore.lists || [];
});

const pagination = computed(() => {
  console.log("pagination computed:", zonesTableStore.pagination);
  return zonesTableStore.pagination || {};
});

const paginationPage = computed(() => {
  console.log("paginationPage computed:", zonesTableStore.page);
  return zonesTableStore.page || {};
});

const branch = computed(() => {
  return backendGlobalState.branchShow;
});

watch(branch, (newValue) => {
  if (newValue.id != undefined) {
    zonesTableStore.branch_id = newValue.id;
    list();
  }
});

onMounted(async () => {
  globalState.isLoading = true;
  console.log("ZoneListComponent mounted, branch:", branch.value);
  if (branch.value.id != undefined) {
    zonesTableStore.branch_id = branch.value.id;
  }
  if (zonesTableStore.branch_id) {
    console.info("on mounted - calling list()");
    await list();
  } else {
    console.warn("No branch_id available on mount");
  }
  globalState.isLoading = false;
});

const statusClass = (status) => {
  return appService.statusClass(status);
};

// const textShortener = (text, number = 30) => {
//   return appService.textShortener(text, number);
// };

const list = async (page = 1) => {
  if (branch.value.id === undefined) return;

  globalState.isLoading = true;
  loading.isActive = true;
  props.search.page = page;

  console.log("consulta log", props.search);

  try {
      await zonesTableStore.fetchLists(props.search, branch.value.id);
  } catch (err) {
      //
  } finally {
      loading.isActive = false;
      globalState.isLoading = false;
  }
};

const edit = async (zone) => {
  appService.modalShow();
  globalState.isLoading = true;
  loading.isActive = true;

  try {
    zonesTableStore.edit({
      tempId: zone.id,
      isEditing: true,
    });

    props.form = {
      name: zone.name,
      status: zone.status,
      description: zone.description,
    };

    // Llamar a la función para establecer el formulario original después de un pequeño delay
    // para asegurar que Vue haya actualizado el DOM
    setTimeout(() => {
      if (
        zoneCreateRef.value &&
        zoneCreateRef.value.initializeForEdit
      ) {
        zoneCreateRef.value.initializeForEdit();
      }
    }, 100);
  } catch (error) {
    console.error("Error in edit:", error);
    alertService.error("Error al cargar los datos para editar");
  } finally {
    loading.isActive = false;
    globalState.isLoading = false;
  }
};

const destroy = (id) => {
  infoModalShow(id);
};

const confirmDestroy = async () => {
  globalState.isLoading = true;
  loading.isActive = true;

  try {
    await zonesTableStore.destroy({
      id: zoneId.value,
      search: props.search,
    });

    alertService.successFlip(null, $t("menu.table_areas"));
    infoModalHide();
  } catch (err) {
    alertService.error(err.response.data.message);
  } finally {
    loading.isActive = false;
    globalState.isLoading = false;
  }
};

const infoModalShow = (zoneIdLocal) => {
  zoneId.value = zoneIdLocal;
  showDeleteModal.value = true;
};

const infoModalHide = () => {
  zoneId.value = null;
  showDeleteModal.value = false;
};
</script>

<template>
  <LoadingComponent :props="loading" />

  <div class="db-card db-tab-div active">
    <div class="db-card-header border-none">
      <h3 class="db-card-title">{{ $t("menu.table_areas") }}</h3>
      <div class="db-card-filter">
        <TableLimitComponent
          :method="list"
          :search="props.search"
          :page="paginationPage"
        />
        <ZonesTableCreateComponent
          ref="zoneCreateRef"
          :props="props"
        />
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
        <tbody class="db-table-body" v-if="zones.length > 0">
          <tr class="db-table-body-tr" v-for="zone in zones" :key="zone">
            <td class="db-table-body-td">
              {{ zone.name }}
            </td>
            <td class="db-table-body-td">
              <span :class="statusClass(zone.status)">
                {{ enums.statusEnumArray[zone.status] }}
              </span>
            </td>
            <td class="db-table-body-td">
              <div
                class="flex items-center justify-start gap-1.5 sm:items-start sm:justify-start"
              >
                <SmViewComponent
                  :link="'admin.administrations.zones-table.show'"
                  :id="zone.id"
                />
                <SmModalEditComponent @click="edit(zone)" />
                <SmDeleteComponent @click="destroy(zone.id)" />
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

  <!-- Modal para confirmar eliminación -->
  <ModalConfirmDelete
    :is-visible="showDeleteModal.value"
    :message="$t('message.confirm_delete_zone')"
    @confirm="confirmDestroy"
    @cancel="infoModalHide"
  />
</template>
