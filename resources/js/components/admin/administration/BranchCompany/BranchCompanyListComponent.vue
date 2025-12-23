<!-- eslint-disable vue/block-lang -->
<script setup>
import { ref, reactive, computed, onMounted, watch } from "vue";
import { useI18n } from "vue-i18n";
import BranchCompanyCreateComponent from "./BranchCompanyCreateComponent.vue";
import PaginationTextComponent from "../../components/pagination/PaginationTextComponent.vue";
import PaginationBox from "../../components/pagination/PaginationBox.vue";
import PaginationSMBox from "../../components/pagination/PaginationSMBox.vue";
import appService from "../../../../services/appService";
import statusEnum from "../../../../enums/modules/statusEnum";
import TableLimitComponent from "../../components/TableLimitComponent.vue";
import SmDeleteComponent from "../../components/buttons/SmDeleteComponent.vue";
import SmModalEditComponent from "../../components/buttons/SmModalEditComponent.vue";
// import SmViewComponent from "../../components/buttons/SmViewComponent.vue";
import {
  useBranchStore,
  useBackendGlobalStateStore,
  useSiteAdministrationStore,
  useGlobalStateStore,
} from "@/stores";
import ModalConfirmDelete from "@/components/frontend/components/ModalConfirmDelete.vue";
import { useToastServiceTenant } from "@/services/useToastServiceTenant";
import { useToastHandlerTenantStore } from "@/stores/tenant/toast_handler";

const { t } = useI18n();
const $t = t;

const branchStore = useBranchStore();
const backendGlobalStateStore = useBackendGlobalStateStore();
const siteAdministrationStore = useSiteAdministrationStore(); // Assuming this store exists
const toastService = useToastServiceTenant();
const toastHandlerTenantStore = useToastHandlerTenantStore();
const globalState = useGlobalStateStore();
const branchCompanyCreateComponent = ref(null);

const enums = reactive({
  statusEnum: statusEnum,
  statusEnumArray: {
    [statusEnum.ACTIVE]: $t("label.active"),
    [statusEnum.INACTIVE]: $t("label.inactive"),
  },
});

const props = reactive({
  // This is the local 'props' data object from the original component
  form: {
    id: "",
    name: "",
    email: "",
    phone: "",
    latitude: "",
    longitude: "",
    cod_country: 782,
    cod_state: "",
    city_id: "",
    zip_code: "",
    address: "",
    description: "",
    status: statusEnum.ACTIVE,
    country_code: "",
    option: 1,
  },
  search: {
    paginate: 1,
    page: 1,
    per_page: 10,
    order_column: "id",
    order_type: "desc",
  },
});

const default_branch = ref(null);
const branchId = ref(null);
const showDeleteModal = ref(false);

const branches = computed(() => branchStore.listsPage);
const pagination = computed(() => branchStore.paginationPage);
const paginationPage = computed(() => branchStore.pagePage || {});
const branchGlobal = computed(() => backendGlobalStateStore.branchShow);

const statusClass = (status) => {
  return appService.statusClass(status);
};

// const textShortener = (text, number = 30) => {
//     return appService.textShortener(text, number);
// };

const siteList = async () => {
  if (branchGlobal.value?.id === undefined) return;
  globalState.isLoading = true;
  try {
    const res = await siteAdministrationStore.fetchLists(branchGlobal.value.id); // Assumes 'lists' action exists
    console.log("res", res);
    default_branch.value = res?.data?.data?.default_branch;
  } catch (err) {
    console.error(err); // Consider logging the error
  } finally {
    globalState.isLoading = false;
  }
};

const list = async (page = 1) => {
  props.search.page = page;
  globalState.isLoading = true;
  try {
    await branchStore.fetchListsPage(props.search);
  } catch (err) {
    console.error(err); // Consider logging the error
  } finally {
    globalState.isLoading = false;
  }
};

const edit = async (branchItem) => {
  if (branchCompanyCreateComponent.value) {
    await branchCompanyCreateComponent.value.getLocation(branchItem.country_data?.cod_country, branchItem.state_data?.codigo_state)
    // Cargar los estados del país seleccionado
    // await branchCompanyCreateComponent.value.getStatesByCountry(
    //   branchItem.country_data?.cod_country,
    // );

    // // Cargar las ciudades del estado seleccionado
    // await branchCompanyCreateComponent.value.getCitiesByState(
    //   branchItem.state_data?.codigo_state,
    // );
    }
  // console.log(branchItem);
  appService.modalShow();
  branchStore.edit({
    // Assuming edit action in store sets temporary data for the form
    temp_id: branchItem.id,
    isEditing: true,
  });
  props.form = {
    id: branchItem.id, // Keep track of ID for editing
    name: branchItem.name,
    email: branchItem.email,
    phone: branchItem.phone,
    latitude: branchItem.latitude,
    longitude: branchItem.longitude,
    city_id: branchItem.city_data?.id,
    cod_country: branchItem.country_data?.cod_country,
    cod_state: branchItem.state_data?.codigo_state,
    zip_code: branchItem.zip_code,
    address: branchItem.address,
    description: branchItem.description,
    status: branchItem.status,
    country_code: branchItem.country_code,
    option: branchItem.option,
  };

  // Ahora que los datos están establecidos, inicializar el formulario original
  if (branchCompanyCreateComponent.value) {
    // Agregar un pequeño delay para asegurar que los datos estén completamente cargados
    setTimeout(() => {
      branchCompanyCreateComponent.value.initializeForEdit();
    }, 100);
  }

};

const infoModalShow = (id) => {
  branchId.value = id;
  showDeleteModal.value = true;
};

const infoModalHide = () => {
  branchId.value = null;
  showDeleteModal.value = false;
};

const destroy = async () => {
  let res;
  globalState.isLoading = true;
  try {
    res = await branchStore.destroy({
      id: branchId.value,
      search: props.search,
    });
    await backendGlobalStateStore.fetchBranches({}); // Refresh global branches
    infoModalHide();
  } catch (err) {
    res = err;
  } finally {
    globalState.isLoading = false;
    toastHandlerTenantStore.handleAlertRes(
      res,
      $t("message.branch_deleted_successfully"),
    );
  }
};

watch(branchGlobal, (newValue) => {
  if (newValue?.id !== undefined) {
    siteList();
  }
});

onMounted(() => {
  list();
  siteList();
  toastHandlerTenantStore.toastServiceTenant = toastService;
});
</script>

<template>

  <div class="db-card db-tab-div active">
    <div class="db-card-header border-none">
      <h3 class="db-card-title">{{ $t("label.branches") }}</h3>
      <div class="db-card-filter">
        <template v-if="branches.length > 0 && pagination.total > 0">
          <TableLimitComponent
            :method="list"
            :search="props.search"
            :page="paginationPage"
          />
        </template>
        <BranchCompanyCreateComponent
          ref="branchCompanyCreateComponent"
          :props="props"
        />
      </div>
    </div>

    <div class="db-table-responsive">
      <table class="db-table stripe">
        
        <thead class="db-table-head">
          <tr class="db-table-head-tr">
            <th class="db-table-head-th">{{ $t("label.name") }}</th>
            <th class="db-table-head-th">{{ $t("label.type") }}</th>
            <th class="db-table-head-th">
              {{ $t("label.status") }}
            </th>
            <th class="db-table-head-th">
              {{ $t("label.action") }}
            </th>
          </tr>
        </thead>

        <tbody class="db-table-body" v-if="branches.length > 0">
          <tr class="db-table-body-tr" v-for="branch in branches" :key="branch">
            <td class="db-table-body-td" v-if="default_branch === branch.id">
              {{ branch.name }} ({{ $t("label.default") }})
            </td>
            <td class="db-table-body-td" v-else>
              {{ branch.name }}
            </td>
            <td class="db-table-body-td">
              {{ branch.option == 1 ? $t("label.shared_menu") : $t("label.independent_menu") }}
            </td>
            <td class="db-table-body-td">
              <span :class="statusClass(branch.status)">
                {{ enums.statusEnumArray[branch.status] }}
              </span>
            </td>
            <td class="db-table-body-td">
              <div
                class="flex items-center justify-start gap-1.5 sm:items-start sm:justify-start"
              >
                <!-- <SmViewComponent
                  :link="'admin.administrations.branch.show'"
                  :id="branch.id"
                /> -->
                <SmModalEditComponent @click="edit(branch)" />
                  <!-- v-if="default_branch !== null && default_branch !== branch.id && branch.option !== null" -->
                  <SmDeleteComponent
                  @click="infoModalShow(branch.id)"
                  v-if="default_branch !== null && default_branch !== branch.id && branch.option !== null"
                />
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
    :is-visible="showDeleteModal"
    :message="$t('label.confirm_delete_branch')"
    @confirm="destroy"
    @cancel="infoModalHide"
  />
</template>
