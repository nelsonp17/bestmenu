<script setup>
import SmSidebarModalCreateComponent from "../components/buttons/SmSidebarModalCreateComponent.vue";
import ReserveFormComponent from "./ReserveFormComponent.vue";
import "@vuepic/vue-datepicker/dist/main.css";
import alertService from "../../../services/alertService";
import appService from "../../../services/appService";
import { ref, reactive, computed, watch, onMounted } from "vue";
import { useDiningTableStore, useStoolsStore } from "@/stores";
import { useGlobalStateStore } from "@/stores";
import {
  useZonesTableStore,
  useZonesBarStore,
  useTablesOrStoolsStore,
  useReserveStore,
  useBackendGlobalStateStore,
} from "@/stores";
import { useI18n } from "vue-i18n";
import axios from "axios";
import { useToastServiceTenant } from "@/services/useToastServiceTenant";
import { useToastHandlerTenantStore } from "@/stores/tenant/toast_handler";
import { useToast } from "vue-toastification";
import * as yup from "yup";
import { getCountriesWithCodes } from "@/utils/countryHelper";

const { t: $t } = useI18n();

const props = defineProps(["props"]);

const disabledButtonSave = ref(false);

const disabledDates = ref([]);
const showCalendar = ref(false);
const addButton = reactive({
  title: $t("button.add_reserve"),
});

const errors = ref({});
const schedules = ref([]);
const maxDiners = ref(0);
const maxDinersStool = ref(0);
const maxDinersDining = ref(0);
const countries = ref([]);
const noResultsFound = ref("No se encontraron resultados");

const maxDate = computed(() => {
  const date = new Date();
  date.setMonth(date.getMonth() + 11);
  return date;
});

const toastService = useToastServiceTenant();
const diningTableStore = useDiningTableStore();
const stoolStore = useStoolsStore();
const globalStateStore = useGlobalStateStore();
const zoneStore = useZonesTableStore();
const zoneBarStore = useZonesBarStore();
const tablesOrStoolsStore = useTablesOrStoolsStore();
const toastHandlerTenantStore = useToastHandlerTenantStore();
const toast = useToast();
const backendGlobalState = useBackendGlobalStateStore();

const reserveStore = useReserveStore();

const language = computed(() => globalStateStore.lists);
const diningTableZones = computed(() => zoneStore.lists);
const diningTableBarZones = computed(() => zoneBarStore.lists);

const branch = computed(() => backendGlobalState.branchShow || {});

const filteredDiningTables = computed(() => {
  const selectedZoneId = props.props.form.zone_id;
  if (!selectedZoneId) {
    return [];
  }

  const endpointTables = tablesOrStoolsStore.list || [];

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
      " (cap. " +
      table.minimum_capacity +
      "-" +
      table.maximum_capacity +
      ")";
  } else {
    label = $t("label.stool") + " " + table.table_number;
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

const handleZoneChange = (zoneData) => {
  // En la creación de reserva, aplicar el cambio directamente sin modal
  props.props.form.zone_id = zoneData.newValue;
  props.props.form.dining_table_id = [];
  clearFieldError("zone_id");
};

const setMaxDiners = () => {
  if (!props.props.form.time) return;

  maxDiners.value = props.props.form.time.max_diners;
  maxDinersStool.value = props.props.form.time.max_diners_stools;
  maxDinersDining.value = props.props.form.time.max_diners_tables;
  props.props.form.duration_minutes = props.props.form.time.duration_minutes;
  props.props.form.numberDiners = 1;
};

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
  } catch (error) {
    console.error(error);
    alertService.error("Could not load available dates.");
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
  } catch (error) {
    console.error("Error cargando mesas/taburetes:", error);
    tablesOrStoolsStore.list = [];
  }
};

const list = async (page = 1) => {
  try {
    await Promise.all([
      zoneBarStore.fetchLists({}, branch.value.id),
      diningTableStore.fetchLists({}),
      stoolStore.fetchLists({}),
      zoneStore.fetchLists({}, branch.value.id),
    ]);
  } catch (err) {
    console.log(err);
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

    // Preparar datos del formulario
    const formData = {
      form: {
        ...props.props.form,
        branch_id: branch.value.id,
        status: "pending",
      },
      search: props.props.search,
    };

    res = await reserveStore.save(formData);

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

const phoneNumber = (e) => {
  return appService.phoneNumber(e);
};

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

watch(
  () => branch.value?.id,
  async (newBranchId) => {
    if (newBranchId) {
      props.props.form.branch_id = newBranchId;
      // Llamar a fetchAvailableDates cuando el branch esté disponible
      await fetchAvailableDates();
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
  } catch (error) {
    console.error(error);
  }
});
</script>

<template>
  <SmSidebarModalCreateComponent :props="addButton" />
  <div id="sidebar" class="drawer">
    <div class="drawer-header">
      <h3 class="drawer-title">{{ $t("menu.reserve") }}</h3>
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
        :is-editing="false"
      />
    </div>
  </div>
</template>
