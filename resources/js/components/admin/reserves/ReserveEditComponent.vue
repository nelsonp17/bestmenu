<script setup>
import ReserveFormComponent from "./ReserveFormComponent.vue";
import "@vuepic/vue-datepicker/dist/main.css";
import alertService from "../../../services/alertService";
import appService from "../../../services/appService";
import { ref, reactive, computed, watch, onMounted, nextTick } from "vue";
import {
  useGlobalStateStore,
  useZonesTableStore,
  useZonesBarStore,
  useTablesOrStoolsStore,
  useReserveStore,
  useDiningTableStore,
  useStoolsStore,
  useBackendGlobalStateStore,
} from "@/stores";
import { useI18n } from "vue-i18n";
import axios from "axios";

import { useToastServiceTenant } from "@/services/useToastServiceTenant";
import { useToastHandlerTenantStore } from "@/stores/tenant/toast_handler";
import { useToast } from "vue-toastification";
import * as yup from "yup";
import { getCountriesWithCodes } from "@/utils/countryHelper";
import ModalConfirmUpdateZone from "@/components/frontend/components/ModalConfirmUpdateZone.vue";

const { t: $t } = useI18n();

const props = defineProps(["props"]);

const disabledButtonSave = ref(false);

const disabledDates = ref([]);
const showCalendar = ref(false);
const search = reactive({
  branch_id: null,
  order_column: "id",
  order_type: "desc",
  status: 5,
});
const errors = ref({});
const schedules = ref([]);
const maxDiners = ref(0);
const maxDinersStool = ref(0);
const maxDinersDining = ref(0);
const countries = ref([]);
const noResultsFound = ref("No se encontraron resultados");
const showModalConfirmUpdateZone = ref(false);
const modalConfirmUpdateZoneId = ref("modal-confirm-update-zone");
const modalConfirmUpdateZoneMessage = ref("");
const previousZoneId = ref(null);
const pendingZoneId = ref(null);
const reserveFormRef = ref(null);

const maxDate = computed(() => {
  const date = new Date();
  date.setMonth(date.getMonth() + 11);
  return date;
});

const diningTableStore = useDiningTableStore();
const stoolStore = useStoolsStore();
const globalStateStore = useGlobalStateStore();
const backendGlobalState = useBackendGlobalStateStore();
const reserveStore = useReserveStore();
const zoneStore = useZonesTableStore();
const zoneBarStore = useZonesBarStore();
const tablesOrStoolsStore = useTablesOrStoolsStore();
const toastService = useToastServiceTenant();
const toastHandlerTenantStore = useToastHandlerTenantStore();
const toast = useToast();

const language = computed(() => globalStateStore.lists);
const branch = computed(() => backendGlobalState.branchShow || {});
const diningTableZones = computed(() => zoneStore.lists);
const diningTableBarZones = computed(() => zoneBarStore.lists);

const filteredDiningTables = computed(() => {
  const selectedZoneId = props.props.form.zone_id;
  if (!selectedZoneId) {
    return [];
  }

  const endpointTables = tablesOrStoolsStore.list || [];

  // Si estamos editando, agregar las mesas actuales a la lista aunque no estén disponibles
  if (
    props.props.form.dining_table_id &&
    props.props.form.dining_table_id.length > 0
  ) {
    const selectedTables = props.props.form.dining_table_id;
    const combinedTables = [...endpointTables];

    selectedTables.forEach((selectedTable) => {
      const exists = combinedTables.find(
        (table) => table.id === selectedTable.id,
      );
      if (!exists) {
        const tableToAdd = {
          id: selectedTable.id,
          table_number: selectedTable.table_number,
          maximum_capacity: selectedTable.maximum_capacity,
          minimum_capacity: selectedTable.minimum_capacity || 1,
          zone_id: selectedTable.zone_id,
          status: "occupied",
        };
        combinedTables.push(tableToAdd);
      }
    });

    return combinedTables;
  }

  if (endpointTables.length === 0) {
    return [];
  }

  return endpointTables;
});

const hasTablesOrStools = computed(() => {
  const allReservableItems = (diningTableStore.lists || []).concat(
    stoolStore.lists || [],
  );
  return allReservableItems.length > 0;
});

const formattedDiningTableZones = computed(() => {
  const options = [];
  const tableZones = diningTableZones.value || [];

  if (tableZones.length > 0) {
    options.push(...tableZones.map((zone) => ({ ...zone, zoneType: "table" })));
  }

  const barZones = diningTableBarZones.value || [];
  options.push(...barZones.map((zone) => ({ ...zone, zoneType: "bar" })));

  return options;
});

const _label = (table) => {
  let label = "";
  if (table.zone_id) {
    label =
      $t("label.table") +
      " " +
      table.table_number +
      "(cap. " +
      table.minimum_capacity +
      "-" +
      table.maximum_capacity +
      ")";
  } else {
    label = $t("label.stool") + " " + table.table_number;
  }

  if (table.status === "occupied") {
    label += " (Actual)";
  }

  return label;
};

const diningTablesWithOptions = computed(() => {
  const tables = filteredDiningTables.value || [];

  if (!Array.isArray(tables)) {
    return [];
  }

  return tables.map((table) => ({
    ...table,
    displayLabel: _label(table),
  }));
});

const totalCapacity = computed(() => {
  const selectedTables = props.props.form.dining_table_id || [];
  if (!selectedTables.length) {
    return { min: 0, max: 0 };
  }
  return selectedTables.reduce(
    (acc, table) => {
      acc.min += table.minimum_capacity || 1;
      acc.max += table.maximum_capacity || 1;
      return acc;
    },
    { min: 0, max: 0 },
  );
});

const isCapacityValid = computed(() => {
  if (!hasTablesOrStools.value) {
    return false;
  }

  const diners = props.props.form.numberDiners;
  const selectedTables = props.props.form.dining_table_id || [];

  if (!diners || selectedTables.length === 0) {
    return true;
  }

  const isMinOk = totalCapacity.value.min <= diners;
  const isMaxOk = totalCapacity.value.max >= diners;
  return isMinOk && isMaxOk;
});

// Schema de validación con Yup
const validationSchema = yup.object({
  date: yup.date().required($t("error.required")),
  time: yup.mixed().required($t("error.required")),
  numberDiners: yup
    .number()
    .required($t("error.required"))
    .min(1, "Debe seleccionar al menos 1 comensal"),
  name: yup
    .string()
    .required($t("error.required"))
    .min(1, $t("error.min_length", { min: 1 })),
  phone: yup
    .string()
    .required($t("error.required"))
    .min(3, $t("error.min_length", { min: 3 })),
  clientObservation: yup.string().nullable(),
  zone_id: yup.mixed().required($t("error.required")),
  dining_table_id: yup
    .array()
    .required($t("error.required"))
    .min(1, $t("error.required")),
});

const validateForm = async () => {
  errors.value = {};
  try {
    const dataToValidate = {
      date: props.props.form.date,
      time: props.props.form.time,
      numberDiners: props.props.form.numberDiners,
      name: props.props.form.name,
      phone: props.props.form.phone,
      clientObservation: props.props.form.clientObservation,
      zone_id: props.props.form.zone_id,
      dining_table_id: props.props.form.dining_table_id,
    };

    // Validar usando Yup
    await validationSchema.validate(dataToValidate, { abortEarly: false });

    return true;
  } catch (err) {
    if (err.inner) {
      // Mapear errores de Yup al formato esperado
      err.inner.forEach((error) => {
        errors.value[error.path] = [error.message];
      });
    }
    return false;
  }
};

const handleZoneChange = (zoneData) => {
  // Si newValue es null, es solo el click inicial del selector, mostrar modal
  if (zoneData.newValue === null) {
    // Solo mostrar modal si estamos editando Y el estado es "to_assign"
    if (reserveStore.temp.isEditing && props.props.form.state === "to_assign") {
      previousZoneId.value = props.props.form.zone_id;
      pendingZoneId.value = null;
      modalConfirmUpdateZoneMessage.value = "¿Quieres continuar con el cambio?";
      showModalConfirmUpdateZone.value = true;
    }
  } else {
    // newValue tiene un valor, es una selección del dropdown
    if (reserveStore.temp.isEditing) {
      // Aplicar el cambio de zona en edición
      props.props.form.zone_id = zoneData.newValue;
      props.props.form.dining_table_id = [];
      clearFieldError("zone_id");
    } else {
      // Si no estamos editando, aplicar el cambio directamente
      props.props.form.zone_id = zoneData.newValue;
      props.props.form.dining_table_id = [];
      clearFieldError("zone_id");
    }
  }
};

const openZoneSelectAfterConfirm = () => {
  // Llamar al método expuesto del hijo para abrir el selector
  if (reserveFormRef.value && reserveFormRef.value.openZoneSelect) {
    reserveFormRef.value.openZoneSelect();
  }
};

const handleUpdateZoneConfirm = () => {
  // Usuario confirmó: abrir el selector para que pueda elegir la nueva zona
  showModalConfirmUpdateZone.value = false;
  previousZoneId.value = null;
  pendingZoneId.value = null;
  // Abrir el selector después de cerrar el modal
  openZoneSelectAfterConfirm();
};

const handleUpdateZoneCancel = () => {
  // Usuario canceló: mantener zona anterior, el v-model no cambió
  showModalConfirmUpdateZone.value = false;
  pendingZoneId.value = null;
  previousZoneId.value = null;
};

const setMaxDiners = () => {
  if (!props.props.form.time) return;

  maxDiners.value = props.props.form.time.max_diners;
  maxDinersStool.value = props.props.form.time.max_diners_stools;
  maxDinersDining.value = props.props.form.time.max_diners_tables;
  props.props.form.duration_minutes = props.props.form.time.duration_minutes;
  // En edición no resetear a 1, mantener el valor actual
  if (!reserveStore.temp.isEditing && !props.props.form.numberDiners) {
    props.props.form.numberDiners = 1;
  }
};

const fetchAvailableDates = async () => {
  if (!branch.value || !branch.value.id) return;
  try {
    const res = await axios.get(
      `/admin/reserves/available-dates/${branch.value.id}`,
    );
    const enabledDates = res.data;

    const disabled = [];
    const startDate = new Date();
    const endDate = new Date();
    endDate.setMonth(startDate.getMonth() + 11);

    for (
      let d = new Date(startDate);
      d <= endDate;
      d.setDate(d.getDate() + 1)
    ) {
      const year = d.getFullYear();
      const month = String(d.getMonth() + 1).padStart(2, "0");
      const day = String(d.getDate()).padStart(2, "0");
      const dateStr = `${year}-${month}-${day}`;

      if (!enabledDates.includes(dateStr)) {
        disabled.push(new Date(d));
      }
    }
    disabledDates.value = disabled;
  } catch (err) {
    console.error(err);
    alertService.error("No se pudieron cargar las fechas disponibles.");
  }
};

const fetchTablesOrStools = async () => {
  if (!branch.value || !branch.value.id) return;

  try {
    const date = props.props.form.date;
    const time = props.props.form.time?.time_obj;
    const zoneId = props.props.form.zone_id;

    if (!date || !time || !zoneId) {
      tablesOrStoolsStore.list = [];
      return;
    }

    const year = date.getFullYear();
    const month = String(date.getMonth() + 1).padStart(2, "0");
    const day = String(date.getDate()).padStart(2, "0");
    const dateString = `${year}-${month}-${day}`;

    const params = {
      date: dateString,
      hour: `${String(time.hours).padStart(2, "0")}:${String(time.minutes).padStart(2, "0")}`,
      branch_id: branch.value.id,
      reserve_id: reserveStore.temp.temp_id,
    };

    if (zoneId === "all_tables") {
      const allTableZoneIds = (diningTableZones.value || []).map(
        (zone) => zone.id,
      );
      params.zones_id = allTableZoneIds;
    } else {
      const selectedZone = formattedDiningTableZones.value.find(
        (z) => z.id === zoneId,
      );

      if (selectedZone?.zoneType === "bar") {
        params.zones_bars_id = [zoneId];
      } else {
        params.zones_id = [zoneId];
      }
    }

    await tablesOrStoolsStore.fetchLists(params);

    // Si estamos editando, buscar y asignar las mesas/taburetes correctas del listado disponible
    if (
      reserveStore.temp.isEditing &&
      props.props.form.dining_table_id &&
      props.props.form.dining_table_id.length > 0
    ) {
      // Esperar a que se actualice diningTablesWithOptions
      await nextTick();
      const currentTableIds = props.props.form.dining_table_id.map(
        (table) => table.id,
      );
      const matchingTables = diningTablesWithOptions.value.filter((table) =>
        currentTableIds.includes(table.id),
      );
      if (matchingTables.length > 0) {
        props.props.form.dining_table_id = matchingTables;
      }
    }
  } catch (err) {
    console.error("❌ Error cargando mesas/taburetes:", err);
    tablesOrStoolsStore.list = [];
  }
};

const list = async (page = 1) => {
  search.page = page;
  search.branch_id = branch.value.id;

  try {
    await Promise.all([
      zoneBarStore.fetchLists(search, branch.value.id),
      diningTableStore.fetchLists(search),
      stoolStore.fetchLists(search),
      zoneStore.fetchLists(search, branch.value.id),
    ]);
  } catch (err) {
    console.error(err);
  }
};

const reset = () => {
  appService.sideDrawerHide();
  reserveStore.reset();
  errors.value = {};

  props.props.form = {
    branch_id: backendGlobalState.branchShow?.id || null,
    date: null,
    time: {},
    name: null,
    country_code: "+34",
    phone: null,
    zone_id: null,
    diningTable: null,
    dining_table_id: [],
    numberDiners: null,
    zone_notes: "",
    clientObservation: "",
  };

  setTimeout(() => {
    disabledButtonSave.value = false;
  }, 1500);
};

const phoneNumber = (e) => {
  return appService.phoneNumber(e);
};

const save = async () => {
  let res;

  disabledButtonSave.value = true;

  // Validar capacidad antes de enviar
  if (!isCapacityValid.value) {
    disabledButtonSave.value = false;
    return;
  }

  // Validar formulario antes de enviar
  const isValid = await validateForm();
  if (!isValid) {
    disabledButtonSave.value = false;
    return;
  }

  try {
    toast.info($t("message.loading_data_please_wait"));

    // Determinar el estado a enviar
    let statusToSend = reserveStore.temp.originalStatus;

    // Si estamos editando una reserva "sin asignar" (to_assign)
    // y se le está asignando una mesa, cambiar a "pending"
    if (
      reserveStore.temp.isEditing &&
      reserveStore.temp.originalStatus === "to_assign" &&
      props.props.form.dining_table_id.length > 0
    ) {
      statusToSend = "pending";
    }

    // Preparar formulario con campos separados
    const formData = {
      date: props.props.form.date,
      time: props.props.form.time,
      numberDiners: props.props.form.numberDiners,
      dining_table_id: props.props.form.dining_table_id.map(
        (table) => table.id,
      ),
      name: props.props.form.name,
      country_code: props.props.form.country_code,
      phone: props.props.form.phone,
      clientObservation: props.props.form.clientObservation,
      customer_id: null,
      duration_minutes: props.props.form.duration_minutes,
      branch_id: branch.value.id,
      status: statusToSend,
    };

    res = await reserveStore.save({
      form: formData,
      search: props.props.search,
    });

    if (res.status == 200 || res.status == 201) {
      reset();
    }
  } catch (err) {
    res = err;
    setTimeout(() => {
      disabledButtonSave.value = false;
    }, 1500);
  } finally {
    toastHandlerTenantStore.handleAlertRes(res);
  }
};

const fetchAvailableSlots = async (date) => {
  schedules.value = [];
  props.props.form.time = null;
  try {
    const year = date.getFullYear();
    const month = String(date.getMonth() + 1).padStart(2, "0");
    const day = String(date.getDate()).padStart(2, "0");
    const dateString = `${year}-${month}-${day}`;
    const res = await axios.get(
      `/admin/reserves/available-slots/${branch.value.id}/${dateString}`,
    );

    schedules.value = res.data.map((slot) => {
      const timeObj = slot.time;
      return {
        time: `${String(timeObj.hours).padStart(2, "0")}:${String(timeObj.minutes).padStart(2, "0")}`,
        max_diners: slot.max_diners_remaining,
        max_diners_tables: slot.max_diners_tables,
        max_diners_stools: slot.max_diners_stools,
        time_obj: timeObj,
        duration_minutes: slot.max_time_at_table,
      };
    });

    // Si estamos editando y hay schedules disponibles, buscar y asignar el tiempo correcto
    if (
      reserveStore.temp.isEditing &&
      props.props.form.time &&
      typeof props.props.form.time === "object" &&
      props.props.form.time.time
    ) {
      const currentTimeString = props.props.form.time.time; // ej: "22:00"
      const matchingSchedule = schedules.value.find(
        (schedule) => schedule.time === currentTimeString,
      );
      if (matchingSchedule) {
        props.props.form.time = matchingSchedule;
      }
    }

    if (schedules.value.length === 0) {
      alertService.info("No hay horas disponibles para esta fecha.");
    }
  } catch (err) {
    console.error(err);
    alertService.error("No se pudieron cargar los horarios disponibles.");
  } finally {
    props.props.loadedTime = true;
  }
};

const onDayClick = async (value) => {
  if (value.isDisabled) return;

  showCalendar.value = false;
  props.props.form.numberDiners = null;
  maxDiners.value = 0;

  props.props.form.zone_id = null;
  props.props.form.dining_table_id = [];

  await fetchAvailableSlots(value.date);

  props.props.form.date = value.date;
};

const clearFieldError = (fieldName) => {
  if (errors.value[fieldName]) {
    delete errors.value[fieldName];
  }
};

watch(
  () => branch.value?.id,
  (newValue) => {
    if (newValue === undefined) return;

    if (newValue != undefined) {
      fetchAvailableDates();
    }
    list();
  },
  { immediate: true },
);

watch(
  () => props.props.form.date,
  () => {
    if (props.props.form.date) {
      fetchTablesOrStools();
    }
  },
  { immediate: true },
);

watch(
  () => props.props.form.time,
  () => {
    if (props.props.form.time) {
      fetchTablesOrStools();
    }
  },
  { immediate: true },
);

watch(
  () => props.props.form.zone_id,
  () => {
    if (props.props.form.zone_id) {
      fetchTablesOrStools();
    }
  },
  { immediate: true },
);

// Watcher específico para edición: cuando se carga una reserva para editar
watch(
  () => reserveStore.temp.isEditing,
  async (isEditing) => {
    if (isEditing && props.props.form.date) {
      const currentTime = props.props.form.time;

      // Primero cargar los horarios disponibles
      await fetchAvailableSlots(props.props.form.date);

      if (schedules.value.length > 0) {
        const selectedTime = schedules.value.find(
          (s) => s.time === currentTime?.time,
        );
        if (selectedTime) {
          props.props.form.time = selectedTime;
          setMaxDiners();
        } else {
          // Mantener el tiempo actual sin cambios
          if (currentTime && currentTime.time_obj) {
            props.props.form.time = currentTime;
            setMaxDiners();
          }
        }
      } else {
        if (currentTime && currentTime.time_obj) {
          props.props.form.time = currentTime;
          setMaxDiners();
        }
      }

      if (props.props.form.zone_id) {
        await fetchTablesOrStools();
      }
    }
  },
  { immediate: true },
);

onMounted(async () => {
  toastHandlerTenantStore.toastServiceTenant = toastService;
  countries.value = getCountriesWithCodes();

  if (!props.props.form.country_code) {
    props.props.form.country_code = "+34";
  }

  if (!branch.value || !branch.value.id) return;

  try {
    await fetchAvailableDates();
    await list();
  } catch (err) {
    console.error(err);
  } finally {
  }
});
</script>

<template>
  <!-- <SmSidebarModalCreateComponent :props="editButton" drawer-id="#sidebar-edit" /> -->
  <div id="sidebar-edit" class="drawer">
    <div class="drawer-header">
      <h3 class="drawer-title">{{ $t("menu.edit_reserve") }}</h3>
      <button class="fa-solid fa-xmark close-btn" @click="reset"></button>
    </div>
    <div class="drawer-body">
      <!-- Mensaje de alerta si no hay mesas o taburetes disponibles -->
      <div
        v-if="!hasTablesOrStools"
        class="mb-4 rounded-lg bg-[#f8e9ca] p-4 text-yellow-800"
      >
        <span class="font-medium">{{ $t("message.no_tables_available") }}</span>
      </div>

      <ReserveFormComponent
        ref="reserveFormRef"
        :form="props.props.form"
        :errors="errors"
        :has-tables-or-stools="hasTablesOrStools"
        :schedules="schedules"
        :max-diners="maxDiners"
        :max-diners-dining="maxDinersDining"
        :max-diners-stool="maxDinersStool"
        :countries="countries"
        :formatted-dining-table-zones="formattedDiningTableZones"
        :dining-tables-with-options="diningTablesWithOptions"
        :total-capacity="totalCapacity"
        :is-capacity-valid="isCapacityValid"
        :language="language"
        :disabled-dates="disabledDates"
        :max-date="maxDate"
        :show-calendar="showCalendar"
        :no-results-found="noResultsFound"
        :submit-button-disabled="!hasTablesOrStools || !isCapacityValid"
        @submit="save"
        @close="reset"
        @toggle-calendar="showCalendar = !showCalendar"
        @day-click="onDayClick"
        @zone-change="handleZoneChange"
        @max-diners-change="setMaxDiners"
        @phone-number-input="phoneNumber"
        :is-editing="true"
      />
    </div>
  </div>

  <!-- Modal de confirmación para cambio de zona -->
  <ModalConfirmUpdateZone
    :modal-id="modalConfirmUpdateZoneId"
    :is-visible="showModalConfirmUpdateZone"
    :message="modalConfirmUpdateZoneMessage"
    @confirm="handleUpdateZoneConfirm"
    @cancel="handleUpdateZoneCancel"
    :phone-number="props.props.form.country_code + ' ' + props.props.form.phone"
  />
</template>
