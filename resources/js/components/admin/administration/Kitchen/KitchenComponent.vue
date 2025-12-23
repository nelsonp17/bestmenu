<template>
  <LoadingComponent :props="loading" />

  <div class="mb-4 rounded-lg bg-[#f8e9ca] p-4 text-yellow-800" role="alert">
    <span class="font-medium">
      {{ $t("message.changes_apply_after_24_hours") }}
    </span>
  </div>

  <div class="db-card db-tab-div active">
    <div class="db-card-header border-none">
      <h3 class="db-card-title">{{ $t("menu.kitchen_type") }}</h3>
      <div class="db-card-filter items-center">
        <TableLimitComponent
          :method="kitchenHandle"
          :search="props.search"
          :page="paginationPage"
        />
        <FilterComponent />

        <KitchenCreateComponent
          :form="props.form"
          :typeRestaurantList="props.typeRestaurantList"
          :search="props.search"
          @created="kitchenRefresh"
        />
      </div>
    </div>

    <div class="table-filter-div">
      <form class="mb-5 p-4 sm:p-5" @submit.prevent="search">
        <div class="row">
          <div class="col-12 sm:col-6 md:col-4 xl:col-3">
            <label for="name" class="db-field-title after:hidden">
              {{ $t("label.name") }}
            </label>
            <input
              v-model="props.search.name"
              id="name"
              type="text"
              class="db-field-control"
            />
          </div>

          <div class="col-12">
            <div class="mt-4 flex flex-wrap gap-3">
              <button class="db-btn bg-primary py-2 text-white">
                <i class="lab lab-search-line lab-font-size-16"></i>
                <span>{{ $t("button.search") }}</span>
              </button>
              <button class="db-btn bg-gray-600 py-2 text-white" @click="clear">
                <i class="lab lab-cross-line-2 lab-font-size-22"></i>
                <span>{{ $t("button.clear") }}</span>
              </button>
            </div>
          </div>
        </div>
      </form>
    </div>

    <div class="db-table-responsive" v-if="kitchenList.length > 0">
      <table class="db-table stripe">
        <thead class="db-table-head">
          <tr class="db-table-head-tr">
            <th class="db-table-head-th">
              {{ $t("label.name") }}
            </th>
            <th class="db-table-head-th">
              {{ $t("label.description") }}
            </th>
            <th class="db-table-head-th">
              {{ $t("label.action") }}
            </th>
          </tr>
        </thead>

        <tbody class="db-table-body">
          <tr
            class="db-table-body-tr"
            v-for="(elem, index) in kitchenList"
            :key="elem.id"
          >
            <td class="db-table-body-td">
              {{ elem.type_restaurant.name }}
            </td>
            <td class="db-table-body-td">
              <span v-if="elem.type_restaurant.description == null"
                ><b>No tiene descripción</b></span
              >
              <span v-else>{{ elem.type_restaurant.description }}</span>
            </td>
            <td class="db-table-body-td">
              <div
                class="flex items-center justify-start gap-1.5 sm:items-start sm:justify-start"
              >
                <SmDeleteComponent @click="destroy(elem.id)" />
              </div>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <div
      v-else
      class="flex items-center justify-between border-t border-gray-200 bg-white px-4 py-6"
    >
      <p>{{ $t("message.not_record_kitchen") }}</p>
    </div>

    <div
      class="flex items-center justify-between border-t border-gray-200 bg-white px-4 py-6"
    >
      <PaginationSMBox :pagination="pagination" :method="kitchenHandle" />
      <div class="hidden sm:flex sm:flex-1 sm:items-center sm:justify-between">
        <PaginationTextComponent :props="{ page: paginationPage }" />
        <PaginationBox :pagination="pagination" :method="listFn" />
      </div>
    </div>
  </div>
</template>

<script setup>
// Importaciones de dependencias de Vue
import { ref, reactive, computed, watch, onMounted } from "vue";
import { useI18n } from "vue-i18n";

// Importaciones de componentes locales
import LoadingComponent from "../../components/LoadingComponent.vue";
import KitchenCreateComponent from "./KitchenCreateComponent.vue";
import SmDeleteComponent from "../../components/buttons/SmDeleteComponent.vue";
// import SmModalEditComponent from "../../components/buttons/SmModalEditComponent.vue";
// import SmViewComponent from "../../components/buttons/SmViewComponent.vue";

import TableLimitComponent from "../../components/TableLimitComponent.vue";
import FilterComponent from "../../components/buttons/collapse/FilterComponent.vue";
import PaginationSMBox from "../../components/pagination/PaginationSMBox.vue";
import PaginationTextComponent from "../../components/pagination/PaginationTextComponent.vue";
import PaginationBox from "../../components/pagination/PaginationBox.vue";

// Importaciones de servicios y otros módulos
import appService from "../../../../services/appService";

// Importa el store de Pinia
import {
  useCompanyStore,
  useKitchenStore,
  useToastHandlerTenantStore,
  useGlobalStateStore,
} from "@/stores";
import { useToastServiceTenant } from "@/services/useToastServiceTenant";

// Inicialización de i18n y Vuex store
const { t: $t } = useI18n();
const kitchenStore = useKitchenStore();
const companyStore = useCompanyStore();
const toastHandlerTenantStore = useToastHandlerTenantStore();
const toastService = useToastServiceTenant();
const globalState = useGlobalStateStore();

// Estado reactivo
const loading = reactive({
  isActive: false,
});

// ref
const kitchenList = computed(() => kitchenStore.list_of_found.data || []);

// variables computed
const pagination = computed(() => kitchenStore.pagination || []);
const paginationPage = computed(() => kitchenStore.page || {});

// reactive
const props = reactive({
  form: {
    type_restaurant_id: null,
    company_id: null,
  },
  typeRestaurantList: [],
  search: {
    paginate: 1,
    page: 1,
    per_page: 10,
    order_column: "id",
    order_type: "desc",
    name: "",
  },
});

// Métodos principales
const list = async () => {
  globalState.isLoading = true;
  loading.isActive = true;
  kitchenStore.company_id = companyStore.currentCompany.id;
  props.form.company_id = companyStore.currentCompany.id;

  await kitchenHandle();
  globalState.isLoading = false;
};

const kitchenRefresh = async () => {
  props.typeRestaurantList = kitchenStore.list_of_missing_ids;
};

const listFn = async (page = 1) => {
  globalState.isLoading = true;
  loading.isActive = true;
  props.search.page = page;

  console.log(page);

  try {
    await kitchenStore.fetchLists(props.search);
  } catch (err) {
    console.error(err);
  } finally {
    loading.isActive = false;
    globalState.isLoading = false;
  }
};

const kitchenHandle = async () => {
  globalState.isLoading = true;
  loading.isActive = true;
  let res;
  try {
    res = await kitchenStore.fetchLists(props.search);
    kitchenRefresh();
  } catch (err) {
    res = err;
  } finally {
    loading.isActive = false;
    globalState.isLoading = false;
    toastHandlerTenantStore.handleAlertRes(res, "");
  }
};

const destroy = (id) => {
  const data = {
    id,
    search: props.search,
  };
  appService
    .destroyConfirmation()
    .then(async () => {
      let res = null;
      globalState.isLoading = true;
      try {
        res = await kitchenStore.destroy(data);
        kitchenRefresh();
      } catch (err) {
        res = err;
      } finally {
        loading.isActive = false;
        globalState.isLoading = false;
        toastHandlerTenantStore.handleAlertRes(res, $t("menu.type_restaurant"));
      }
    })
    .catch((err) => {
      loading.isActive = false;
    });
};

const search = async (page = 1) => {
  props.search.page = page;
  await kitchenHandle();
};
const clear = async () => {
  props.search.paginate = 1;
  props.search.page = 1;
  props.search.name = "";
  props.search.per_page = 10;
  props.search.order_column = "id";
  props.search.order_type = "desc";
  await kitchenHandle();
};

// Ciclo de vida
onMounted(async () => {
  globalState.isLoading = true;
  toastHandlerTenantStore.toastServiceTenant = toastService;
  await list();
  globalState.isLoading = false;
});
</script>

<style scoped>
.drag-over {
  @apply !bg-primary-light;
}
</style>
