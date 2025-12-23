<script setup>
import SmSidebarModalCreateComponent from "../components/buttons/SmSidebarModalCreateComponent.vue";
import statusEnum from "../../../enums/modules/statusEnum";
import joinEnum from "../../../enums/modules/joinEnum";
import alertService from "../../../services/alertService";
import appService from "../../../services/appService";
import {
  useZonesTableStore,
  useDefaultAccessStore,
  useDiningTableStore,
  useBackendGlobalStateStore,
} from "@/stores";
import Select from "primevue/select";
import { ref, computed, watch, onMounted, reactive, nextTick } from "vue";
import { useI18n } from "vue-i18n";
import { useToastServiceTenant } from "@/services/useToastServiceTenant";
import { useToastHandlerTenantStore } from "@/stores/tenant/toast_handler";
import { useToast } from "vue-toastification";
import * as yup from "yup";
import { validateAndFormatNumber } from "@/tools/validated";
import ZoneCreateComponent from "../administration/ZonesTable/ZonesTableCreateComponent.vue";

const props = defineProps(["props"]);
const emit = defineEmits(["created"]);

const zoneStore = useZonesTableStore();
const defaultAccess = useDefaultAccessStore();
const diningTableStore = useDiningTableStore();
const backendGlobalState = useBackendGlobalStateStore();

const toastService = useToastServiceTenant();
const toastHandlerTenantStore = useToastHandlerTenantStore();
const toast = useToast();

const { t: $t } = useI18n();

const disabledButtonSave = ref(false);

const addButton = ref({
  title: $t("button.add_dining_table"),
});
const enums = ref({
  statusEnum: statusEnum,
  statusEnumArray: {
    [statusEnum.ACTIVE]: $t("label.active"),
    [statusEnum.INACTIVE]: $t("label.inactive"),
  },

  joinEnum: joinEnum,
  joinEnumArray: {
    [joinEnum.YES]: $t("label.yes"),
    [joinEnum.NO]: $t("label.no"),
  },
});
const errors = ref({});
const selectKey = ref(0);

// Estado para detectar cambios
const originalForm = ref({});
const hasChanges = ref(false);

const zoneCreateRef = ref(null);

// Props para el modal de crear zona
const zoneProps = reactive({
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

// Función para abrir el modal de crear zona
const addZone = async () => {
  // Resetear el store de zonas para asegurar que esté en modo crear
  zoneStore.reset();

  // Resetear el formulario de zona
  zoneProps.form = {
    name: "",
    status: statusEnum.ACTIVE,
    description: "",
  };

  // Esperar a que Vue actualice el DOM
  await nextTick();

  // Abrir el modal
  const modal = document.getElementById("modal");
  if (modal) {
    modal.classList.add("active");
    document.body.style.overflow = "hidden";
  } else {
    appService.modalShow();
  }

  // Escuchar cuando se cierre el modal para recargar las zonas
  const checkModalClosed = setInterval(() => {
    const modalCheck = document.getElementById("modal");
    if (!modalCheck || !modalCheck.classList.contains("active")) {
      clearInterval(checkModalClosed);
      document.body.style.overflow = "";
      // Recargar la lista de zonas
      zoneList();
    }
  }, 100);
};

// Schema de validación con Yup
const validationSchema = yup.object({
  table_number: yup
    .string()
    .required($t("error.required"))
    .trim()
    .test("is-valid-table-number", $t("error.numeric"), function (value) {
      if (!value || value.trim() === "") {
        return true; // Dejar que required() maneje los campos vacíos
      }
      const tableNumber = parseFloat(value.replace(",", "."));
      return !isNaN(tableNumber) && tableNumber > 0;
    }),

  zone_id: yup
    .mixed()
    .required($t("error.required"))
    .test("is-selected", $t("error.required"), function (value) {
      return value !== null && value !== undefined;
    }),

  minimum_capacity: yup
    .string()
    .required($t("error.required"))
    .trim()
    .test("is-valid-minimum-capacity", $t("error.numeric"), function (value) {
      if (!value || value.trim() === "") {
        return true; // Dejar que required() maneje los campos vacíos
      }
      const minimumCapacity = parseFloat(value.replace(",", "."));
      return !isNaN(minimumCapacity) && minimumCapacity > 0;
    })
    .test(
      "min-less-than-max",
      $t("error.minimum_greater_than_maximum"),
      function (value) {
        const { maximum_capacity } = this.parent;
        if (!maximum_capacity || !value) return true;

        const minCapacity = parseFloat(value.replace(",", "."));
        const maxCapacity = parseFloat(maximum_capacity.replace(",", "."));

        if (isNaN(minCapacity) || isNaN(maxCapacity)) return true;

        return minCapacity <= maxCapacity;
      },
    ),

  maximum_capacity: yup
    .string()
    .required($t("error.required"))
    .trim()
    .test("is-valid-maximum-capacity", $t("error.numeric"), function (value) {
      if (!value || value.trim() === "") {
        return true; // Dejar que required() maneje los campos vacíos
      }
      const maximumCapacity = parseFloat(value.replace(",", "."));
      return !isNaN(maximumCapacity) && maximumCapacity > 0;
    }),

  /**user_id: yup
    .mixed()
    .required($t("error.required"))
    .test("is-array-with-items", $t("error.required"), function (value) {
      // Verificar si es un array con al menos un elemento
      return Array.isArray(value) && value.length > 0;
    }),**/
});

const diningTableZones = computed(() => {
  return zoneStore.lists || [];
});

const branch = computed(() => backendGlobalState.branchShow || {});

// Computed para determinar si el botón debe estar deshabilitado
const isFormUnchanged = computed(() => {
  if (!originalForm.value || Object.keys(originalForm.value).length === 0) {
    return false; // Si no hay formulario original, no está deshabilitado
  }

  const current = props.props.form;
  const original = originalForm.value;

  // Comparar cada campo
  const fieldsToCompare = [
    "table_number",
    "zone_id",
    "maximum_capacity",
    "minimum_capacity",
    "status",
    "join",
    "description",
  ];

  // Verificar campos simples
  for (const field of fieldsToCompare) {
    if (current[field] !== original[field]) {
      return false; // Hay cambios
    }
  }

  // Verificar user_id (array)
  // const currentUserIds = Array.isArray(current.user_id)
  //   ? current.user_id.slice().sort()
  //   : [];
  // const originalUserIds = Array.isArray(original.user_id)
  //   ? original.user_id.slice().sort()
  //   : [];

  // if (JSON.stringify(currentUserIds) !== JSON.stringify(originalUserIds)) {
  //   return false; // Hay cambios en user_id
  // }

  return true; // No hay cambios
});

// Watcher para detectar cambios en el formulario
watch(
  () => props.props.form,
  () => {
    hasChanges.value = !isFormUnchanged.value;
  },
  { deep: true },
);

watch(
  () => branch.value,
  (newValue) => {
    if (newValue && newValue.id) {
      zoneList();
    }
  },
);

const validateAndFormatTableNumber = (event) => {
  const formatNumber = validateAndFormatNumber(event.target.value);

  event.target.value = formatNumber;
  props.props.form.table_number = formatNumber;

  // Limpiar error de table_number si existe
  if (errors.value.table_number) {
    delete errors.value.table_number;
  }
};

const validateAndFormatMinimumCapacity = (event) => {
  const formatNumber = validateAndFormatNumber(event.target.value);

  event.target.value = formatNumber;
  props.props.form.minimum_capacity = formatNumber;

  // Limpiar error de minimum_capacity si existe
  if (errors.value.minimum_capacity) {
    delete errors.value.minimum_capacity;
  }
};

const validateAndFormatMaximumCapacity = (event) => {
  const formatNumber = validateAndFormatNumber(event.target.value);

  event.target.value = formatNumber;
  props.props.form.maximum_capacity = formatNumber;

  // Limpiar error de maximum_capacity si existe
  if (errors.value.maximum_capacity) {
    delete errors.value.maximum_capacity;
  }
};

const zoneList = async () => {
  if (!branch.value || !branch.value.id) return Promise.resolve();

  return await zoneStore
    .fetchLists(
      {
        order_column: "id",
        order_type: "asc",
        status: enums.value.statusEnum.ACTIVE,
      },
      branch.value.id,
    )
    .catch((error) => {
      console.error("Error loading zones:", error);
      throw error;
    });
};

const clearFieldError = (fieldName) => {
  if (errors.value[fieldName]) {
    delete errors.value[fieldName];
  }
};

const validateForm = async () => {
  errors.value = {};

  try {
    // Preparar datos para validación
    const dataToValidate = {
      table_number: props.props.form.table_number,
      zone_id: props.props.form.zone_id,
      minimum_capacity: props.props.form.minimum_capacity,
      maximum_capacity: props.props.form.maximum_capacity,
      //user_id: props.props.form.user_id,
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

const setOriginalForm = () => {
  // Crear una copia profunda del formulario actual
  originalForm.value = {
    table_number: props.props.form.table_number,
    zone_id: props.props.form.zone_id,
    maximum_capacity: props.props.form.maximum_capacity,
    minimum_capacity: props.props.form.minimum_capacity,
    //user_id: Array.isArray(props.props.form.user_id)
    //  ? [...props.props.form.user_id]
    //  : [],
    status: props.props.form.status,
    join: props.props.form.join,
    description: props.props.form.description,
  };
};

const reset = () => {
  appService.sideDrawerHide();
  diningTableStore.reset();
  errors.value = {};

  props.props.form = {
    table_number: "",
    maximum_capacity: "",
    minimum_capacity: "",
    //user_id: [],
    description: "",
    zone_id: null,
    status: enums.value.statusEnum.ACTIVE,
    branch_id: backendGlobalState.branchShow?.id || null,
    join: enums.value.joinEnum.YES,
  };

  // Resetear el formulario original
  originalForm.value = {};
  hasChanges.value = false;

  setTimeout(() => {
    disabledButtonSave.value = false;
  }, 1500);
};

const save = async () => {
  let res;

  disabledButtonSave.value = true;

  // Validar formulario antes de enviar
  const isValid = await validateForm();
  if (!isValid) {
    disabledButtonSave.value = false;
    return;
  }

  // Si no hay cambios y estamos editando, no hacer nada
  if (
    originalForm.value &&
    Object.keys(originalForm.value).length > 0 &&
    isFormUnchanged.value
  ) {
    return;
  }

  try {
    toast.info($t("message.loading_data_please_wait"));

    res = await diningTableStore.save(props.props);

    if (res.status === 200 || res.status === 201) {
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

// Exponer función para que el componente padre pueda establecer el formulario original al editar
const initializeForEdit = () => {
  setOriginalForm();
};

// Hacer la función disponible para el componente padre
defineExpose({
  initializeForEdit,
});

onMounted(async () => {
  toastHandlerTenantStore.toastServiceTenant = toastService;

  // loading.value.isActive = true;

  try {
    await defaultAccess.fetchAccessData();

    if (branch.value && branch.value.id) {
      await zoneList();
    } else {
      setTimeout(async () => {
        if (branch.value && branch.value.id) {
          try {
            await zoneList();
          } catch (error) {
            console.error("Error in retry:", error);
          }
        }
      }, 500);
    }
  } catch (err) {
    console.error("Error in onMounted:", err);
    alertService.error(
      err?.response?.data?.message || "Error loading initial data",
    );
  } finally {
    // loading.value.isActive = false;
  }
});
</script>

<template>
  <SmSidebarModalCreateComponent :props="addButton" />
  <ZoneCreateComponent
    ref="zoneCreateRef"
    :props="zoneProps"
    :show-button="false"
  />

  <div id="sidebar" class="drawer">
    <div class="drawer-dialog">
      <div class="drawer-header">
        <h3 class="drawer-title">{{ $t("menu.dining_tables") }}</h3>
        <button class="fa-solid fa-xmark close-btn" @click="reset"></button>
      </div>

      <div class="drawer-body">
        <form @submit.prevent="save">
          <div class="form-row">
            <div class="form-col-12 sm:form-col-6">
              <label for="table_number" class="db-field-title required">{{
                $t("label.table_number")
              }}</label>
              <!-- Numero de mesa -->
              <input
                v-model="props.props.form.table_number"
                v-bind:class="errors.table_number ? 'invalid' : ''"
                type="text"
                id="table_number"
                class="db-field-control"
                :placeholder="$t('label.should_be_a_number')"
                @input="validateAndFormatTableNumber"
                maxlength="3"
              />
              <small class="db-field-alert" v-if="errors.table_number">{{
                errors.table_number[0]
              }}</small>
            </div>

            <div class="form-col-12 sm:form-col-6">
              <label
                for="zone_id"
                class="db-field-title required flex items-center gap-1"
              >
                {{ $t("label.table_areas") }}
                <i
                  class="lab lab-add-circle-line cursor-pointer text-primary"
                  @click="addZone"
                ></i>
              </label>
              <Select
                class="db-field-control"
                id="zone_id"
                v-bind:class="errors.zone_id ? 'invalid' : ''"
                v-model="props.props.form.zone_id"
                :options="diningTableZones"
                optionLabel="name"
                optionValue="id"
                placeholder="--"
                required
                @change="clearFieldError('zone_id')"
              />
              <small class="db-field-alert" v-if="errors.zone_id">{{
                errors.zone_id[0]
              }}</small>
            </div>

            <!-- * Capacidad mínima -->
            <div class="form-col-12 sm:form-col-6">
              <label for="minimum_capacity" class="db-field-title required">{{
                $t("label.minimum_capacity")
              }}</label>
              <input
                v-model="props.props.form.minimum_capacity"
                v-bind:class="errors.minimum_capacity ? 'invalid' : ''"
                type="text"
                id="minimum_capacity"
                class="db-field-control"
                :placeholder="$t('label.should_be_a_number')"
                @input="validateAndFormatMinimumCapacity"
              />
              <small class="db-field-alert" v-if="errors.minimum_capacity">{{
                errors.minimum_capacity[0]
              }}</small>
            </div>

            <!-- * Capacidad máxima -->
            <div class="form-col-12 sm:form-col-6">
              <label for="maximum_capacity" class="db-field-title required">{{
                $t("label.maximum_capacity")
              }}</label>
              <input
                v-model="props.props.form.maximum_capacity"
                v-bind:class="errors.maximum_capacity ? 'invalid' : ''"
                type="text"
                id="maximum_capacity"
                class="db-field-control"
                :placeholder="$t('label.should_be_a_number')"
                @input="validateAndFormatMaximumCapacity"
              />
              <small class="db-field-alert" v-if="errors.maximum_capacity">{{
                errors.maximum_capacity[0]
              }}</small>
            </div>

            <!-- * Estado de Activo e Inactivo    -->
            <div class="form-col-12 sm:form-col-6">
              <label class="db-field-title required">{{
                $t("label.status")
              }}</label>
              <div class="db-field-radio-group">
                <div class="db-field-radio">
                  <div class="custom-radio">
                    <input
                      v-model="props.props.form.status"
                      :value="enums.statusEnum.ACTIVE"
                      id="active"
                      type="radio"
                      class="custom-radio-field"
                    />
                    <span class="custom-radio-span"></span>
                  </div>
                  <label for="active" class="db-field-label">{{
                    $t("label.active")
                  }}</label>
                </div>

                <div class="db-field-radio">
                  <div class="custom-radio">
                    <input
                      v-model="props.props.form.status"
                      :value="enums.statusEnum.INACTIVE"
                      type="radio"
                      id="inactive"
                      class="custom-radio-field"
                    />
                    <span class="custom-radio-span"></span>
                  </div>
                  <label for="inactive" class="db-field-label">{{
                    $t("label.inactive")
                  }}</label>
                </div>
              </div>
            </div>

            <!-- * Descripción -->
            <div class="form-col-12 pt-5">
              <label for="description" class="db-field-title">{{
                $t("label.description")
              }}</label>
              <textarea
                v-model="props.props.form.description"
                :class="errors.description ? 'invalid' : ''"
                id="description"
                class="db-field-control resize-none"
              ></textarea>
              <small class="db-field-alert" v-if="errors.description">{{
                errors.description[0]
              }}</small>
            </div>

            <!-- * Botones -->
            <div class="form-col-12">
              <div class="mt-4 flex flex-wrap gap-3">
                <button
                  type="submit"
                  class="db-btn py-2 text-white"
                  :class="
                    isFormUnchanged &&
                    originalForm &&
                    Object.keys(originalForm).length > 0
                      ? 'cursor-not-allowed bg-gray-400'
                      : 'bg-primary'
                  "
                  :disabled="disabledButtonSave"
                  :title="
                    isFormUnchanged &&
                    originalForm &&
                    Object.keys(originalForm).length > 0
                      ? $t('message.no_changes_to_save')
                      : ''
                  "
                >
                  <i class="lab lab-save"></i>
                  <span>
                    {{
                      isFormUnchanged &&
                      originalForm &&
                      Object.keys(originalForm).length > 0
                        ? $t("label.no_changes")
                        : $t("label.save")
                    }}
                  </span>
                </button>
                <button
                  type="button"
                  class="modal-btn-outline modal-close"
                  @click="reset"
                >
                  <i class="lab lab-close"></i>
                  <span>{{ $t("button.close") }}</span>
                </button>
              </div>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>
