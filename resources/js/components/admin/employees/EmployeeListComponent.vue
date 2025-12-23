<script setup>
import EmployeeCreateComponent from "./EmployeeCreateComponent.vue";
import PaginationTextComponent from "../components/pagination/PaginationTextComponent.vue";
import PaginationBox from "../components/pagination/PaginationBox.vue";
import PaginationSMBox from "../components/pagination/PaginationSMBox.vue";
import appService from "../../../services/appService";
import statusEnum from "../../../enums/modules/statusEnum";
import TableLimitComponent from "../components/TableLimitComponent.vue";
import SmIconViewComponent from "../components/buttons/SmIconViewComponent.vue";
import SmIconDeleteComponent from "../components/buttons/SmIconDeleteComponent.vue";
import FilterComponent from "../components/buttons/collapse/FilterComponent.vue";
import ExportComponent from "../components/buttons/export/ExportComponent.vue";
import PrintComponent from "../components/buttons/export/PrintComponent.vue";
import ExcelComponent from "../components/buttons/export/ExcelComponent.vue";
import { useCountryCodeStore } from "@/stores/countryCode.js";
import { useCompanyStore } from "@/stores/company.js";
import Select from "primevue/select";
import { ref, reactive, computed, onMounted, watch } from "vue";
import { useEmployeeStore } from "../../../stores/employee";
import { useRoleStore } from "../../../stores/role";
import { useDefaultAccessStore } from "../../../stores/defaultAccess";
import { useGlobalStateStore } from "../../../stores";
import { useI18n } from "vue-i18n";
import { useToastServiceTenant } from "@/services/useToastServiceTenant";
import { useToastHandlerTenantStore } from "@/stores/tenant/toast_handler";
import ModalConfirmDelete from "@/components/frontend/components/ModalConfirmDelete.vue";

const { t: $t } = useI18n();

const countryCodeStore = useCountryCodeStore();
const companyStore = useCompanyStore();
const employeeStore = useEmployeeStore();
const roleStore = useRoleStore();
const defaultAccessStore = useDefaultAccessStore();
const globalState = useGlobalStateStore();

const toastService = useToastServiceTenant();
const toastHandlerTenantStore = useToastHandlerTenantStore();

// Template refs
const employeeCreateComponent = ref(null);
const employeeId = ref(null);

const enums = reactive({
  statusEnum: statusEnum,
  statusEnumArray: {
    [statusEnum.ACTIVE]: $t("label.active"),
    [statusEnum.INACTIVE]: $t("label.inactive"),
  },
});

const printObj = reactive({
  id: "print",
  popTitle: $t("menu.employees"),
});

const props = reactive({
  form: {
    name: "",
    email: "",
    country_code: "",
    phone: "",
    password: "",
    branch_id: null,
    role_id: null,
    status: statusEnum.ACTIVE,
  },
  search: {
    paginate: 1,
    page: 1,
    per_page: 10,
    order_column: "id",
    order_type: "desc",
    name: "",
    email: "",
    phone: "",
    branch_id: null, // Se inicializará con la sucursal actual en onMounted
    role_id: null,
    status: null,
  },
});

const country_code = ref("");
const flag = ref("");
const showDeleteModal = ref(false);

const defaultAccess = computed(() => {
  return defaultAccessStore.show;
});

const roles = computed(() => {
  return roleStore.lists;
});

// Computed para roles con traducciones
const translatedRoles = computed(() => {
  return roles.value.map((role) => ({
    ...role,
    name: $t(`roles.${role.name}`, role.name),
  }));
});

const canDeleteEmployee = computed(() => {
  return (employeeRole) => employeeRole !== "Admin";
});

const employees = computed(() => {
  return employeeStore.lists;
});

const pagination = computed(() => {
  return employeeStore.lists
    ? employeeStore.pagination || { total: 0, per_page: 10 }
    : { total: 0, per_page: 10 };
});

const paginationPage = computed(() => {
  return employeeStore.page || 1;
});

const permissionChecker = (e) => {
  return appService.permissionChecker(e);
};

const statusClass = (status) => {
  return appService.statusClass(status);
};

const phoneNumber = (e) => {
  return appService.phoneNumber(e);
};

const textShortener = (text, number = 30) => {
  return appService.textShortener(text, number);
};

const search = () => {
  list();
};

const clear = () => {
  props.search.paginate = 1;
  props.search.page = 1;
  props.search.name = "";
  props.search.email = "";
  props.search.phone = "";
  props.search.branch_id = defaultAccess.value?.branch_id || null; // Mantener sucursal actual
  props.search.role_id = null;
  props.search.status = null;
  list();
};

const list = async (page = 1) => {
  globalState.isLoading = true;
  console.info("Entro en la lista");
  // loading.isActive = true;
  props.search.page = page;

  // Asegurar que branch_id esté definido antes de hacer la consulta
  if (
    !props.search.branch_id ||
    props.search.branch_id === null ||
    props.search.branch_id === undefined
  ) {
    const currentBranchId = defaultAccess.value?.branch_id;
    if (currentBranchId) {
      props.search.branch_id = currentBranchId;
    } else {
      console.warn("No se pudo obtener branch_id, omitiendo consulta");
      globalState.isLoading = false;
      return;
    }
  }


  try {
    await employeeStore.fetchLists(props.search);
  } catch (err) {
    console.log(err);
  } finally {
    globalState.isLoading = false;
  }
};

const destroy = async (id) => {
  let res;
  globalState.isLoading = true;

  // Verificar si solo hay 1 elemento en la página actual antes de eliminar
  const currentPageHasOnlyOneItem = employees.value.length === 1;

  try {
    res = await employeeStore.destroy({
      id: id,
      search: props.search,
    });

    infoModalHide();

    // Si solo había 1 elemento en la página actual y no estamos en la página 1
    if (currentPageHasOnlyOneItem && props.search.page > 1) {
      // Ir a la página anterior
      props.search.page = props.search.page - 1;
      await list(props.search.page);
    }
  } catch (err) {
    res = err;
    // Manejar específicamente el error de eliminación de Admin
    if (err.response?.data?.message === $t("all.message.cannot_delete_admin")) {
      toastService.error($t("all.message.cannot_delete_admin"));
    } else {
      toastHandlerTenantStore.handleAlertRes(
        res,
        $t("message.employee_deleted_successfully"),
      );
    }
    infoModalHide();
    return;
  } finally {
    globalState.isLoading = false;
    toastHandlerTenantStore.handleAlertRes(
      res,
      $t("message.employee_deleted_successfully"),
    );
  }
};

const xls = async () => {
  let res;
  globalState.isLoading = true;
  try {
    res = await employeeStore.export(props.search);
    const blob = new Blob([res.data], {
      type: "application/vnd.openxmlformats-officedocument.spreadsheetml.sheet",
    });
    const link = document.createElement("a");
    link.href = URL.createObjectURL(blob);
    link.download = $t("menu.employees");
    link.click();
    URL.revokeObjectURL(link.href);
  } catch (err) {
    res = err;
  } finally {
    globalState.isLoading = false;
    toastHandlerTenantStore.handleAlertRes(
      res,
      $t("message.employee_exported_successfully"),
    );
  }
};

const infoModalShow = (employeeIdLocal) => {
  employeeId.value = employeeIdLocal;
  showDeleteModal.value = true;
};

const infoModalHide = () => {
  employeeId.value = null;
  showDeleteModal.value = false;
};

const confirmDestroy = () => {
  destroy(employeeId.value);
};

// Watcher para detectar cambios de sucursal
watch(
  () => defaultAccess.value?.branch_id,
  (newBranchId, oldBranchId) => {
    if (newBranchId) {
      console.log("Sucursal cambió de", oldBranchId, "a", newBranchId);

      // Actualizar form y search
      props.form.branch_id = newBranchId;
      props.search.branch_id = newBranchId;

      // Si no hay oldBranchId, es la primera carga
      if (!oldBranchId) {
        console.log("Primera carga de sucursal:", newBranchId);
      }

      list(1); // Recargar desde la primera página
    }
  },
  { immediate: true }, // Ejecutar inmediatamente para capturar la primera carga
);

onMounted(async () => {
  globalState.isLoading = true;
  console.info("componente montado");
  toastHandlerTenantStore.toastServiceTenant = toastService;

  // Inicializar datos básicos
  if (defaultAccessStore.show?.country_code) {
    country_code.value = defaultAccessStore.show.country_code;
  }

  // await branchStore.fetchLists({
  //   order_column: "id",
  //   order_type: "asc",
  //   status: statusEnum.ACTIVE,
  // });

  await roleStore.fetchLists({
    order_column: "id",
    order_type: "asc",
    excepts: "1",
  });

  const companyRes = await companyStore.companyInstance();
  const res = await countryCodeStore.adminCodeShow(companyRes?.country?.iso3);
  if (props.form.country_code === "") {
    props.form.country_code = res?.data?.data?.calling_code;
    country_code.value = res?.data?.data?.calling_code;
  }
  flag.value = res?.data?.data?.flag;

  console.info("Llegando", defaultAccess.value?.branch_id);
  props.form.branch_id = defaultAccess.value?.branch_id;
  if (defaultAccess.value?.branch_id) {
    console.info("Entro en condición");
    await list(1);
  } else {
    console.info("Entro en el else");
    await defaultAccessStore.fetchAccessData();
    await list(1);
  }
  globalState.isLoading = false;
});
</script>

<template>
  <div class="col-12">
    <div class="db-card">
      <div class="db-card-header border-none">
        <h3 class="db-card-title">{{ $t("menu.employees") }}</h3>
        <div class="db-card-filter">
          <TableLimitComponent
            :method="list"
            :search="props.search"
            :page="pagination"
          />
          <FilterComponent />
          <div class="dropdown-group">
            <ExportComponent />
            <div class="dropdown-list db-card-filter-dropdown-list">
              <PrintComponent :props="printObj" />
              <ExcelComponent :method="xls" />
            </div>
          </div>
          <EmployeeCreateComponent
            ref="employeeCreateComponent"
            :props="props"
            v-if="permissionChecker('employees_create')"
          />
        </div>
      </div>

      <div class="table-filter-div">
        <form class="mb-5 p-4 sm:p-5" @submit.prevent="search">
          <div class="row">
            <div class="col-12 sm:col-6 md:col-4 xl:col-3">
              <label for="searchName" class="db-field-title after:hidden">{{
                $t("label.name")
              }}</label>
              <input
                id="searchName"
                v-model="props.search.name"
                type="text"
                class="db-field-control"
              />
            </div>
            <div class="col-12 sm:col-6 md:col-4 xl:col-3">
              <label for="searchEmail" class="db-field-title after:hidden">{{
                $t("label.email")
              }}</label>
              <input
                id="searchEmail"
                v-model="props.search.email"
                type="text"
                class="db-field-control"
              />
            </div>
            <div class="col-12 sm:col-6 md:col-4 xl:col-3">
              <label for="searchPhone" class="db-field-title after:hidden">{{
                $t("label.phone")
              }}</label>
              <input
                id="searchPhone"
                v-model="props.search.phone"
                v-on:keypress="phoneNumber($event)"
                type="text"
                class="db-field-control"
              />
            </div>

            <div class="col-12 sm:col-6 md:col-4 xl:col-3">
              <label for="searchStatus" class="db-field-title after:hidden">{{
                $t("label.status")
              }}</label>
              <Select
                class="db-field-control"
                id="searchStatus"
                v-model="props.search.status"
                :options="[
                  {
                    id: enums.statusEnum.ACTIVE,
                    name: $t('label.active'),
                  },
                  {
                    id: enums.statusEnum.INACTIVE,
                    name: $t('label.inactive'),
                  },
                ]"
                optionLabel="name"
                optionValue="id"
                placeholder="--"
              />
            </div>

            <!-- * Filtro para sucursal - Solo sucursal actual -->
            <!-- <div class="col-12 sm:col-6 md:col-4 xl:col-3">
              <label for="searchBranch" class="db-field-title after:hidden">
                {{ $t("label.branch") }}
              </label>
              <Select
                class="db-field-control"
                id="searchBranch"
                v-model="props.search.branch_id"
                :options="[
                  {
                    id: defaultAccess.branch_id,
                    name: $t('label.current_branch'),
                  },
                ]"
                optionLabel="name"
                optionValue="id"
                placeholder="--"
                disabled
              />
            </div> -->

            <div class="col-12 sm:col-6 md:col-4 xl:col-3">
              <label for="role_id" class="db-field-title required">{{
                $t("label.role")
              }}</label>

              <Select
                class="db-field-control"
                id="role_id"
                v-model="props.search.role_id"
                :options="translatedRoles"
                optionLabel="name"
                optionValue="id"
                placeholder="--"
              />
            </div>

            <div class="col-12">
              <div class="mt-4 flex flex-wrap gap-3">
                <button class="db-btn bg-primary py-2 text-white">
                  <i class="lab lab-search-line lab-font-size-16"></i>
                  <span>{{ $t("button.search") }}</span>
                </button>
                <button
                  class="db-btn bg-gray-600 py-2 text-white"
                  @click="clear"
                >
                  <i class="lab lab-cross-line-2 lab-font-size-22"></i>
                  <span>{{ $t("button.clear") }}</span>
                </button>
              </div>
            </div>
          </div>
        </form>
      </div>

      <div class="db-table-responsive">
        <table class="db-table stripe" id="print">
          <thead class="db-table-head">
            <tr class="db-table-head-tr">
              <th class="db-table-head-th">
                {{ $t("label.name") }}
              </th>
              <th class="db-table-head-th">
                {{ $t("label.email") }}
              </th>
              <th class="db-table-head-th">
                {{ $t("label.phone") }}
              </th>
              <th class="db-table-head-th">
                {{ $t("label.role") }}
              </th>
              <th class="db-table-head-th">
                {{ $t("label.status") }}
              </th>
              <th
                class="db-table-head-th hidden-print"
                v-if="
                  permissionChecker('employees_show') ||
                  permissionChecker('employees_delete')
                "
              >
                {{ $t("label.action") }}
              </th>
            </tr>
          </thead>
          <tbody class="db-table-body" v-if="employees.length > 0">
            <tr
              class="db-table-body-tr"
              v-for="employee in employees"
              :key="employee"
            >
              <td class="db-table-body-td">
                {{ textShortener(employee.name, 20) }}
              </td>
              <td class="db-table-body-td">
                {{ employee.email }}
              </td>
              <td class="db-table-body-td">
                {{
                  employee.phone && employee.phone !== ""
                    ? employee.country_code + " " + employee.phone
                    : "Sin número agregado"
                }}
              </td>
              <td class="db-table-body-td">
                {{ $t(`roles.${employee.role}`, employee.role) }}
              </td>
              <td class="db-table-body-td">
                <span :class="statusClass(employee.status)">
                  {{ enums.statusEnumArray[employee.status] }}
                </span>
              </td>
              <td
                class="db-table-body-td hidden-print"
                v-if="
                  permissionChecker('employees_show') ||
                  permissionChecker('employees_delete')
                "
              >
                <div
                  class="flex items-center justify-start gap-1.5 sm:items-start sm:justify-start"
                >
                  <SmIconViewComponent
                    :link="'admin.employees.show'"
                    :id="employee.id"
                    v-if="permissionChecker('employees_show')"
                  />
                  <SmIconDeleteComponent
                    @click.stop="infoModalShow(employee.id)"
                    v-if="
                      permissionChecker('employees_delete') &&
                      canDeleteEmployee(employee.role)
                    "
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
        <div
          class="hidden sm:flex sm:flex-1 sm:items-center sm:justify-between"
        >
          <PaginationTextComponent :props="{ page: paginationPage }" />
          <PaginationBox :pagination="pagination" :method="list" />
        </div>
      </div>
    </div>
  </div>

  <!-- Modal para confirmar eliminación -->
  <ModalConfirmDelete
    :is-visible="showDeleteModal"
    :message="$t('label.safe_to_delete_the_employee')"
    @confirm="confirmDestroy"
    @cancel="infoModalHide"
  />
</template>

<style scoped>
@media print {
  .hidden-print {
    display: none !important;
  }
}
</style>
