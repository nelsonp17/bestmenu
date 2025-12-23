<script setup>
import VueDatePicker from "@vuepic/vue-datepicker";
import moment from "moment";
import Select from "primevue/select";

import axios from "axios";
import PaginationTextComponent from "../components/pagination/PaginationTextComponent.vue";
import PaginationBox from "../components/pagination/PaginationBox.vue";
import PaginationSMBox from "../components/pagination/PaginationSMBox.vue";
import appService from "../../../services/appService";
import alertService from "../../../services/alertService";
import reserveStatusEnum from "../../../enums/modules/reserveStatusEnum";
import askEnum from "../../../enums/modules/askEnum";
import itemTypeEnum from "../../../enums/modules/itemTypeEnum";
import FilterComponent from "../components/buttons/collapse/FilterComponent.vue";
import ExportComponent from "../components/buttons/export/ExportComponent.vue";
import PrintComponent from "../components/buttons/export/PrintComponent.vue";
import ExcelComponent from "../components/buttons/export/ExcelComponent.vue";
import ReserveCreateComponent from "./ReserveCreateComponent.vue";
import SmIconSidebarModalEditComponent from "../components/buttons/SmIconSidebarModalEditComponent.vue";
import SmIconDeleteComponent from "../components/buttons/SmIconDeleteComponent.vue";
import SmIconCompletedComponent from "../components/buttons/SmIconCompletedComponent.vue";
import SmIconCancelComponent from "../components/buttons/SmIconCancelComponent.vue";
import ReserveEditComponent from "./ReserveEditComponent.vue";
import { ref, computed, onMounted, watch } from "vue";
import {
  useReserveStore,
  useCustomerStore,
  useGlobalStateStore,
  useBackendGlobalStateStore,
} from "@/stores";
import { useI18n } from "vue-i18n";
import { useToastServiceTenant } from "@/services/useToastServiceTenant";
import { useToastHandlerTenantStore } from "@/stores/tenant/toast_handler";
import { useDatepickerLocale } from "@/utils/composables/useDatepickerLocale";
import ModalConfirmDelete from "@/components/frontend/components/ModalConfirmDelete.vue";
import ModalConfirmCancel from "@/components/frontend/components/ModalConfirmCancel.vue";
import ModalConfirmComplete from "@/components/frontend/components/ModalConfirmComplete.vue";
import { validateAndFormatNumber } from "@/tools/validated";

const { t: $t } = useI18n();
const { datepickerLocale } = useDatepickerLocale();

const format = (date) => {
  if (!date) return;
  const day = date.getDate();
  const month = date.getMonth() + 1;
  const year = date.getFullYear();

  return `${day}/${month}/${year}`;
};

const reserveStore = useReserveStore();
const customerStore = useCustomerStore();
const globalState = useGlobalStateStore();
const backendGlobalState = useBackendGlobalStateStore();
const toastService = useToastServiceTenant();
const toastHandlerTenantStore = useToastHandlerTenantStore();
const reserveId = ref(null);

const dateFilter = ref(null);
const viewFilter = ref("reservas");

const showDeleteModal = ref(false);
const showCancelModal = ref(false);
const showCompleteModal = ref(false);

const errors = ref({});

const enums = ref({
  statusEnum: reserveStatusEnum,
  itemTypeEnum: itemTypeEnum,
  askEnum: askEnum,
  statusEnumArray: {
    [reserveStatusEnum.PENDING]: $t("label.pending"),
    [reserveStatusEnum.CANCELLED]: $t("label.cancelled"),
    [reserveStatusEnum.COMPLETED]: $t("label.completed"),
    [reserveStatusEnum.TO_ASSIGN]: $t("label.to_assign"),
  },
  viewFilterEnum: [
    { id: "reservas", name: "Reservas" },
    { id: "sin_asignar", name: "Sin asignar" },
    { id: "historial", name: "Historial" },
  ],
});

const props = ref({
  form: {
    date: null,
    time: {},
    name: null,
    numberDiners: null,
    zone_id: null,
    dining_table_id: [],
    country_code: "+34",
    phone: null,
    zone_notes: "",
    clientObservation: "",
    state: reserveStatusEnum.PENDING,
  },
  search: {
    paginate: 1,
    page: 1,
    per_page: 10,
    order_column: "id",
    order_type: "desc",
    date: null,
    name: null,
    phone: null,
    table_number: null,
    branch_id: null,
  },
});

const printObj = ref({
  id: "print",
  popTitle: $t("menu.items"),
});

const reserves = computed(() => {
  return reserveStore.lists || [];
});

const paginationPage = computed(() => reserveStore.page || {});
const pagination = computed(() => reserveStore.pagination || []);

// Computed para determinar si mostrar la paginación basada en el total de registros filtrados
const showPagination = computed(() => {
  const perPage = props.value.search.per_page || 10;
  const totalRecords = pagination.value?.total || 0;

  // Mostrar paginación si hay más registros que los que caben en una página
  return totalRecords > perPage;
});

const branch = computed(() => backendGlobalState.branchShow || null);
const branchId = computed(() => backendGlobalState.branchShow?.id || null);

const getDiningTables = (reserve) => {
  const tables = [];
  const stools = [];

  reserve.group.forEach((group) => {
    // Si dining_table existe y tiene table_number válido, es una mesa
    if (group.dining_table && group.dining_table.table_number) {
      tables.push(group.dining_table.table_number);
    }
    // Si no, usa el table_number del stool
    else if (group.stool && group.stool.table_number) {
      stools.push(group.stool.table_number);
    }
  });

  if (tables.length > 0) {
    return `Mesa: ${tables.join(",")}`;
  }
  if (stools.length > 0) {
    return `Taburete: ${stools.join(",")}`;
  }

  return "Sin asignar";
};

const list = async (page = 1) => {
  globalState.isLoading = true;
  props.value.search.page = page;
  props.value.search.branch_id = branchId.value;
  props.value.form.branch_id = branchId.value;

  try {
    // Limpiar datos anteriores antes de cargar nuevos
    reserveStore.clearLists();
    await reserveStore.fetchLists(props.value.search);
  } catch (err) {
    console.error(err);
  } finally {
    globalState.isLoading = false;
  }
};

const edit = async (item) => {
  try {
    reserveStore.edit({ id: item.id, status: item.state });
    errors.value = {};
    // item.date ya viene como timestamp completo del backend (ej: "2024-11-04 15:30:00")
    const reservationDateTime = moment(item.date);
    const dateParsed = reservationDateTime.toDate();
    const timeSplit = item.time.split(":");
    const mappedTables = item.group
      ? item.group.map((g) => ({
          id: g.dining_table_id || g.stool_id,
          table_number: g.dining_table?.table_number || g.stool?.table_number,
          minimum_capacity: g.dining_table?.minimum_capacity,
          maximum_capacity: g.dining_table?.maximum_capacity,
          zone_id: g.dining_table?.zone_id || g.stool?.zone_stool_id,
        }))
      : [];
    const zoneIdFromTables =
      mappedTables.length > 0 ? mappedTables[0].zone_id : null;

    console.log(item);

    const formData = {
      date: dateParsed,
      time: {
        time: item.time,
        time_obj: {
          hours: parseInt(timeSplit[0]),
          minutes: parseInt(timeSplit[1]),
          seconds: 0,
        },
        max_diners: item.number_diners,
        duration_minutes: item.duration_minutes,
      },
      numberDiners: item.number_diners,
      name: item.user_name,
      country_code: item.country_code,
      phone: item.phone,
      dining_table_id: mappedTables,
      zone_id: zoneIdFromTables,
      zone_notes: item.zone_notes,
      clientObservation: item.client_observation,
      state: item.state,
      duration_minutes: item.duration_minutes, // Este debe estar en el nivel raíz para transformFormData
      branch_id: branchId.value,
    };

    props.value.form = formData;

    // Abrir el drawer de edición
    appService.sideDrawerShow("#sidebar-edit");
  } catch (err) {
    console.error("Error loading reserve for editing:", err);
    alertService.error("Error al cargar los datos de la reserva");
  }
};

const confirmDestroy = () => {
  destroy(reserveId.value);
};

const confirmCancel = () => {
  changeStateReserve(reserveId.value, "cancelled");
};

const confirmComplete = () => {
  changeStateReserve(reserveId.value, "completed");
};

const destroy = async (id) => {
  globalState.isLoading = true;
  try {
    await reserveStore.destroy({
      id: id,
      search: props.value.search,
    });
    infoModalHide("delete");
    alertService.successFlip(null, $t("menu.reserves"));
  } catch (err) {
    alertService.error(err.response.data.message);
  } finally {
    globalState.isLoading = false;
  }
};

const changeStateReserve = async (id, status) => {
  globalState.isLoading = true;
  try {
    await axios.post("/admin/reserves/change_state", {
      reserve_id: id,
      status: status,
    });
    await list();
    infoModalHide(status);
    alertService.successFlip("Reserva cancelada con éxito");
  } catch (err) {
    alertService.error(
      err.response.data.message || "Error al cancelar la reserva",
    );
  } finally {
    globalState.isLoading = false;
  }
};

const xls = () => {};

const search = async () => {
  globalState.isLoading = true;
  try {
    // Conectar el dateFilter con props.search.date formateado correctamente
    if (dateFilter.value) {
      // Formatear la fecha como YYYY-MM-DD para el backend
      const year = dateFilter.value.getFullYear();
      const month = String(dateFilter.value.getMonth() + 1).padStart(2, "0");
      const day = String(dateFilter.value.getDate()).padStart(2, "0");
      props.value.search.date = `${year}-${month}-${day}`;
    } else {
      props.value.search.date = null;
    }

    // Reiniciar a página 1 cuando se hace una búsqueda
    props.value.search.page = 1;

    // Asegurar que branch_id esté definido
    props.value.search.branch_id = branchId.value;

    // console.log(props.value.search);

    await list();
  } catch (err) {
    console.error("Error en búsqueda:", err);
  } finally {
    globalState.isLoading = false;
  }
};

const clear = async () => {
  try {
    // Limpiar todos los filtros
    dateFilter.value = null;
    props.value.search.date = null;
    props.value.search.name = null;
    props.value.search.phone = null;
    props.value.search.table_number = null;

    // Reiniciar a página 1
    props.value.search.page = 1;

    // Asegurar que branch_id esté definido
    props.value.search.branch_id = branchId.value;

    await list();
  } catch (err) {
    console.error("Error al limpiar filtros:", err);
  }
};

const statusClass = (status) => {
  return appService.reserveStatusClass(status);
};

const pushHandle = async () => {
  const res = await axios.get("/admin/reserves/event_push");
};

const validateAndFormatTableNumber = (event) => {
  const formatNumber = validateAndFormatNumber(event.target.value);
  event.target.value = formatNumber;
  props.value.search.table_number = formatNumber;
};

const phoneNumber = (e) => {
  return appService.phoneNumber(e);
};

// Watcher para viewFilter que actualiza el estado y recarga la lista
watch(viewFilter, async (newViewFilter) => {
  globalState.isLoading = true;
  props.value.search.page = 1;

  // Asegurar que branch_id esté definido
  props.value.search.branch_id = branchId.value;

  // Actualizar el filtro de estado basado en la vista seleccionada
  if (newViewFilter === "reservas") {
    // Reservas activas: solo pending
    props.value.search.state = [reserveStatusEnum.PENDING];
  } else if (newViewFilter === "historial") {
    // Historial: cancelled y completed
    props.value.search.state = [
      reserveStatusEnum.CANCELLED,
      reserveStatusEnum.COMPLETED,
      reserveStatusEnum.EXPIRED,
    ];
  } else if (newViewFilter === "sin_asignar") {
    // Sin asignar: to_assign
    props.value.search.state = [reserveStatusEnum.TO_ASSIGN];
  } else {
    props.value.search.state = null;
  }

  await list();
  globalState.isLoading = false;
});

watch(
  () => branchId.value,
  (newBranch, oldBranch) => {
    if (newBranch != oldBranch) {
      props.value.search.page = 1;
      // Aplicar el filtro de estado basado en la vista actual
      if (viewFilter.value === "reservas") {
        props.value.search.state = [reserveStatusEnum.PENDING];
      } else if (viewFilter.value === "historial") {
        props.value.search.state = [
          reserveStatusEnum.CANCELLED,
          reserveStatusEnum.COMPLETED,
        ];
      } else if (viewFilter.value === "sin_asignar") {
        props.value.search.state = [reserveStatusEnum.TO_ASSIGN];
      }
      list();
    }
  },
);

const infoModalShow = (reserveIdLocal, action) => {
  reserveId.value = reserveIdLocal;
  if (action === "delete") {
    showDeleteModal.value = true;
  } else if (action === "cancelled") {
    showCancelModal.value = true;
  } else if (action === "completed") {
    showCompleteModal.value = true;
  }
};

const infoModalHide = (action) => {
  reserveId.value = null;
  if (action === "delete") {
    showDeleteModal.value = false;
  } else if (action === "cancelled") {
    showCancelModal.value = false;
  } else if (action === "completed") {
    showCompleteModal.value = false;
  }
};

onMounted(async () => {
  globalState.isLoading = true;

  toastHandlerTenantStore.toastServiceTenant = toastService;
  props.value.search.page = 1;

  // Establecer el estado inicial basado en viewFilter SIEMPRE
  if (viewFilter.value === "reservas") {
    // Reservas activas: solo pending
    props.value.search.state = [reserveStatusEnum.PENDING];
  } else if (viewFilter.value === "historial") {
    // Historial: cancelled y completed
    props.value.search.state = [
      reserveStatusEnum.CANCELLED,
      reserveStatusEnum.COMPLETED,
    ];
  } else if (viewFilter.value === "sin_asignar") {
    // Sin asignar: to_assign
    props.value.search.state = [reserveStatusEnum.TO_ASSIGN];
  }

  // Solo cargar si tenemos branchId disponible
  if (branchId.value != null) {
    await list();
  }

  globalState.isLoading = false;
});
</script>

<template>
  <button class="db-btn bg-primary py-2 text-white" @click="pushHandle">
    <i class="lab lab-search-line lab-font-size-16"></i>
    <span>PUSH</span>
  </button>

  <div class="col-12">
    <div class="db-card">
      <div class="db-card-header border-none">
        <div class="col-12 sm:col-6 md:col-4 xl:col-3">
          <Select
            class="db-field-control"
            v-model="viewFilter"
            :options="enums.viewFilterEnum"
            optionLabel="name"
            optionValue="id"
            placeholder="Seleccione vista"
          />
        </div>
        <div class="db-card-filter">
          <FilterComponent />
          <div class="dropdown-group">
            <ExportComponent />
            <div class="dropdown-list db-card-filter-dropdown-list">
              <PrintComponent :props="printObj" />
              <ExcelComponent :method="xls" />
            </div>
          </div>
          <ReserveCreateComponent :props="props" />
        </div>
      </div>

      <!-- Filtros -->
      <div class="table-filter-div">
        <form class="mb-5 p-4 sm:p-5" @submit.prevent="search">
          <div class="row">
            <!-- Fecha -->
            <div class="col-12 sm:col-6 md:col-4 xl:col-3">
              <label for="date" class="db-field-title after:hidden">{{
                $t("label.date")
              }}</label>
              <VueDatePicker
                v-model="dateFilter"
                auto-apply
                :enable-time-picker="false"
                placeholder="--/--/--/"
                :format="format"
                :locale="datepickerLocale"
                text-input
              >
              </VueDatePicker>
            </div>

            <!-- Cliente -->
            <div class="col-12 sm:col-6 md:col-4 xl:col-3">
              <label for="name" class="db-field-title after:hidden">{{
                $t("label.client")
              }}</label>
              <input
                type="text"
                name="name"
                class="db-field-control"
                v-model="props.search.name"
              />
            </div>

            <!-- Teléfono -->
            <div class="col-12 sm:col-6 md:col-4 xl:col-3">
              <label for="phone" class="db-field-title after:hidden">{{
                $t("label.phone")
              }}</label>
              <input
                v-on:keypress="phoneNumber($event)"
                type="text"
                name="phone"
                class="db-field-control"
                v-model="props.search.phone"
              />
            </div>

            <!-- Mesa/Taburete-->
            <div class="col-12 sm:col-6 md:col-4 xl:col-3">
              <label for="tableOrStool" class="db-field-title after:hidden">
                {{ $t("label.tableOrStool") }}
              </label>
              <input
                type="text"
                name="table_number"
                class="db-field-control"
                v-model="props.search.table_number"
                @input="validateAndFormatTableNumber"
                maxlength="3"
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
                {{ $t("label.date") }}
              </th>
              <th class="db-table-head-th">
                {{ $t("label.time") }}
              </th>
              <th class="db-table-head-th">
                {{ $t("label.client") }}
              </th>
              <th class="db-table-head-th">
                {{ $t("label.phone") }}
              </th>
              <th class="db-table-head-th">
                {{ $t("label.diners") }}
              </th>
              <th class="db-table-head-th">
                {{ $t("label.table") + "/" + $t("label.stool") }}
              </th>
              <th class="db-table-head-th">
                {{ $t("label.observations_client") }}
              </th>
              <th class="db-table-head-th">
                {{ $t("label.status") }}
              </th>

              <!-- Acciones -->
              <th
                v-if="viewFilter !== 'historial'"
                class="db-table-head-th hidden-print"
              >
                {{ $t("label.action") }}
              </th>
            </tr>
          </thead>

          <tbody class="db-table-body" v-if="reserves.length > 0">
            <tr
              class="db-table-body-tr"
              v-for="reserve in reserves"
              :key="reserve"
            >
              <!-- Fecha -->
              <td class="db-table-body-td">
                {{ format(new Date(reserve.date)) }}
              </td>
              <!-- Hora -->
              <td class="db-table-body-td">{{ reserve.time }}</td>

              <!-- Nombre del cliente -->
              <td class="db-table-body-td">{{ reserve.user_name }}</td>

              <!-- Teléfono -->
              <td class="db-table-body-td">
                {{ reserve.country_code + " " + reserve.phone }}
              </td>

              <!-- Cantidad de comensales -->
              <td class="db-table-body-td">{{ reserve.number_diners }}</td>

              <!-- Mesa/Taburete -->
              <td class="db-table-body-td">{{ getDiningTables(reserve) }}</td>

              <!-- Observaciones del cliente -->
              <td class="db-table-body-td">{{ reserve.client_observation }}</td>

              <!-- Estado -->
              <td class="db-table-body-td">
                <span :class="statusClass(reserve.state)">
                  <!-- {{
                    $t(
                      `label.${reserve.state === reserveStatusEnum.COMPLETED ? "expired" : reserve.state}`,
                    )
                  }} -->
                  {{ $t(`label.${reserve.state}`) }}
                </span>
              </td>

              <!-- Acciones -->
              <td class="db-table-body-td hidden-print">
                <div
                  class="flex items-center justify-start gap-1.5 sm:items-start sm:justify-start"
                >
                  <template v-if="viewFilter === 'reservas'">
                    <!-- Vencido -->
                    <SmIconCompletedComponent
                      @click.stop="infoModalShow(reserve.id, 'completed')"
                    />

                    <!-- Cancelar -->
                    <SmIconCancelComponent
                      @click.stop="infoModalShow(reserve.id, 'cancelled')"
                    />

                    <!-- Editar -->
                    <SmIconSidebarModalEditComponent @click="edit(reserve)" />
                  </template>

                  <template v-else-if="viewFilter === 'sin_asignar'">
                    <!-- Cancelar -->
                    <SmIconCancelComponent
                      @click.stop="infoModalShow(reserve.id, 'cancelled')"
                    />

                    <!-- Editar -->
                    <SmIconSidebarModalEditComponent @click="edit(reserve)" />
                  </template>

                  <!-- <template v-else-if="viewFilter === 'historial'">
                    <SmIconDeleteComponent
                      @click.stop="infoModalShow(reserve.id, 'delete')"
                    />
                  </template> -->
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <div
        v-if="showPagination"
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

  <ReserveEditComponent :props="props" />

  <!-- Modal para confirmar eliminación -->
  <ModalConfirmDelete
    :is-visible="showDeleteModal"
    :message="$t('message.confirm_delete_reserve')"
    @confirm="confirmDestroy"
    @cancel="infoModalHide('delete')"
  />

  <!-- Modal para confirmar cancelación -->
  <ModalConfirmCancel
    :is-visible="showCancelModal"
    :message="$t('message.confirm_cancel_reserve')"
    @confirm="confirmCancel"
    @cancel="infoModalHide('cancelled')"
  />

  <!-- Modal para confirmar completación -->
  <ModalConfirmComplete
    :is-visible="showCompleteModal"
    :message="$t('message.confirm_complete_reserve')"
    @confirm="confirmComplete"
    @cancel="infoModalHide('completed')"
  />
</template>

<style scoped>
@media print {
  .hidden-print {
    display: none !important;
  }
}
.active {
  overflow: visible;
}
.modal-cancel-div {
  width: 550px;
  height: 300px;
}
</style>
