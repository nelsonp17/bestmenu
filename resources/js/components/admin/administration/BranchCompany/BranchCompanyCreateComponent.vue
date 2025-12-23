<script setup>
import SmModalCreateComponent from "../../components/buttons/SmModalCreateComponent.vue";
import LoadingComponent from "../../components/LoadingComponent.vue";
import statusEnum from "../../../../enums/modules/statusEnum";
import alertService from "../../../../services/alertService";
import appService from "../../../../services/appService";
import MapComponent from "../../../admin/components/MapComponent.vue";
import Select from "primevue/select";
import { ref, reactive, onMounted, computed, watch } from "vue";
import { useI18n } from "vue-i18n";
import {
  useBranchStore,
  useCountryCodeStore,
  useCompanyStore,
  useGeoDataStore,
  useBackendGlobalStateStore,
} from "@/stores";
import { useGeoDataFrontendStore } from "@/stores/frontend/geoDataFrontend.js";
import * as yup from "yup";
import { useToastServiceTenant } from "@/services/useToastServiceTenant";
import { useToastHandlerTenantStore } from "@/stores/tenant/toast_handler";
import { useToast } from "vue-toastification";

// Props
const definedProps = defineProps({
  props: { type: Object, required: true },
});
// To match template usage of `props.form.name` where `props` was `this.props`
const props = definedProps.props;

// Stores
const branchStore = useBranchStore();
const countryCodeStore = useCountryCodeStore();
const companyStore = useCompanyStore();
// const geoDataStore = useGeoDataStore();
const geoDataStore = useGeoDataFrontendStore();

// const frontendLanguageStore = useFrontendLanguageStore();
// const backendGlobalStateStore = useBackendGlobalStateStore();
const toastService = useToastServiceTenant();
const toastHandlerTenantStore = useToastHandlerTenantStore();
const toast = useToast();

// i18n
const { t } = useI18n();
const $t = t;

// Data
const loading = reactive({ isActive: false });
const addButton = reactive({ title: $t("button.add_branch") });
const enums = reactive({
  statusEnum: statusEnum,
  statusEnumArray: {
    [statusEnum.ACTIVE]: $t("label.active"),
    [statusEnum.INACTIVE]: $t("label.inactive"),
  },
});
const isMap = ref(false);
const address = ref("");
const errors = ref({});
const flag = ref("");
const country_code = ref(""); // This is for the phone input, distinct from props.form.country_code
const countries = ref([]);
const states = ref([]);
const cities = ref([]);
const disabledButtonSave = ref(false);
const isSaving = ref(false);

// Estado para detectar cambios
const originalForm = ref({});
const hasChanges = ref(false);

// Refs for PrimeVue Select components
const countrySelect = ref(null);
const stateSelect = ref(null);
const citySelect = ref(null);
const editing = ref(false);

// Stepper state - 2 steps form
const currentStep = ref(1);
const totalSteps = ref(2);

// Product configuration for step 2 - Ya no necesitamos esto, usamos props.form.option directamente
// const productConfig = ref({
//   option: 1, // 'inherit' o 'independent'
// });

const productOptions = reactive({
  inherit: {
    label:
      "Tendrá la misma carta y menús que la sucursal principal. Se actualizarán directamente con los cambios que se hagan en la principal y no se podrán personalizar.",
    value: "inherit",
  },
  independent: {
    label:
      "Tendrá una carta y menús independientes de la sucursal principal. Se crearán dentro de la propia sucursal y se podrán personalizar.",
    value: "independent",
  },
});

// Computed
const noResultsFound = computed(() => $t("label.no_results_found"));

// Validación con Yup
// const validationSchema = yup.object({
//   name: yup
//     .string()
//     .nullable()
//     .required($t("error.required"))
//     .transform((value) => (value === "" ? null : value))
//     .test({
//       name: "min-length",
//       message: $t("error.min_length", { min: 2 }),
//       test: function (value) {
//         return !value || value.trim().length >= 2;
//       },
//     }),

//   email: yup
//     .string()
//     .nullable()
//     .transform((value) => (value === "" ? null : value))
//     .test({
//       name: "valid-email",
//       message: $t("error.email"),
//       test: function (value) {
//         return !value || /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value);
//       },
//     }),

//   address: yup
//     .string()
//     .nullable()
//     .required($t("error.required"))
//     .transform((value) => (value === "" ? null : value))
//     .test({
//       name: "min-length",
//       message: $t("error.min_length", { min: 1 }),
//       test: function (value) {
//         return !value || value.trim().length >= 1;
//       },
//     }),

//   cod_country: yup
//     .mixed()
//     .nullable()
//     .required($t("error.required"))
//     .test({
//       name: "is-selected",
//       message: $t("error.required"),
//       test: function (value) {
//         return value !== null && value !== undefined;
//       },
//     }),

//   cod_state: yup
//     .mixed()
//     .nullable()
//     .required($t("error.required"))
//     .test({
//       name: "is-selected",
//       message: $t("error.required"),
//       test: function (value) {
//         return (
//           value !== null && value !== undefined && value !== "" && value !== 0
//         );
//       },
//     }),

//   city_id: yup
//     .mixed()
//     .nullable()
//     .required($t("error.required"))
//     .test({
//       name: "is-selected",
//       message: $t("error.required"),
//       test: function (value) {
//         return (
//           value !== null && value !== undefined && value !== "" && value !== 0
//         );
//       },
//     }),

//   zip_code: yup
//     .string()
//     .nullable()
//     .required($t("error.required"))
//     .transform((value) => (value === "" ? null : value))
//     .test({
//       name: "min-length",
//       message: $t("error.min_length", { min: 3 }),
//       test: function (value) {
//         return !value || value.trim().length >= 3;
//       },
//     })
//     .test({
//       name: "max-length",
//       message: $t("error.max_length", { max: 10 }),
//       test: function (value) {
//         return !value || value.trim().length <= 10;
//       },
//     }),

//   phone: yup
//     .string()
//     .nullable()
//     .required($t("error.required"))
//     .transform((value) => (value === "" ? null : value))
//     .test({
//       name: "valid-phone",
//       message: $t("error.phone"),
//       test: function (value) {
//         return !value || /^[0-9+\-\s()]*$/.test(value);
//       },
//     })
//     .test({
//       name: "min-length",
//       message: $t("error.min_length", { min: 6 }),
//       test: function (value) {
//         return !value || value.trim().length >= 6;
//       },
//     })
//     .test({
//       name: "max-length",
//       message: $t("error.max_length", { max: 15 }),
//       test: function (value) {
//         return !value || value.trim().length <= 15;
//       },
//     }),

//   description: yup
//     .string()
//     .nullable()
//     .required($t("error.required"))
//     .transform((value) => (value === "" ? null : value)),
// });

// Computed para determinar si el botón debe estar deshabilitado

const isFormUnchanged = computed(() => {
  if (!originalForm.value || Object.keys(originalForm.value).length === 0) {
    return false; // Si no hay formulario original, no está deshabilitado
  }

  const current = props.form;
  const original = originalForm.value;

  // Comparar cada campo
  const fieldsToCompare = [
    "name",
    "email",
    "phone",
    "latitude",
    "longitude",
    "address",
    "cod_country",
    "cod_state",
    "city_id",
    "zip_code",
    "status",
    "description",
    "option",
  ];

  // Verificar campos simples
  for (const field of fieldsToCompare) {
    // Convertir a string para comparación más robusta
    const currentValue = current[field]?.toString() || "";
    const originalValue = original[field]?.toString() || "";

    if (currentValue !== originalValue) {
      console.log(`Field ${field} changed:`, {
        current: currentValue,
        original: originalValue,
      });
      return false; // Hay cambios
    }
  }

  return true; // No hay cambios
});

// Computed para detectar si estamos en modo edición
const isEditMode = computed(() => {
  return branchStore.temp.isEditing;
});

// Computed para determinar si el botón debe estar deshabilitado (versión simplificada)
const shouldDisableButton = computed(() => {
  const result =
    isFormUnchanged.value &&
    originalForm.value &&
    Object.keys(originalForm.value).length > 0;
  return result;
});

// Watcher para detectar cambios en el formulario
watch(
  () => props.form,
  (newVal, oldVal) => {
    hasChanges.value = !isFormUnchanged.value;
  },
  { deep: true, immediate: true },
);

// Watcher para detectar cambios en originalForm
watch(
  () => originalForm.value,
  (newVal) => {},
  { deep: true, immediate: true },
);

const setOriginalForm = () => {
  // Crear una copia profunda del formulario actual
  originalForm.value = {
    name: props.form.name,
    email: props.form.email,
    phone: props.form.phone,
    latitude: props.form.latitude,
    longitude: props.form.longitude,
    address: props.form.address,
    cod_country: props.form.cod_country,
    cod_state: props.form.cod_state,
    city_id: props.form.city_id,
    zip_code: props.form.zip_code,
    status: props.form.status,
    description: props.form.description,
    option: props.form.option,
  };
};

// Methods
const phoneNumber = (e) => appService.phoneNumber(e);

const resetCountryFilter = () => {
  if (countrySelect.value) {
    countrySelect.value.filterValue = "";
  }
};
const resetStateFilter = () => {
  if (stateSelect.value) {
    stateSelect.value.filterValue = "";
  }
};
const resetCityFilter = () => {
  if (citySelect.value) {
    citySelect.value.filterValue = "";
  }
};

const clearFieldError = (fieldName) => {
  if (errors.value[fieldName]) {
    delete errors.value[fieldName];
  }
};

const getCountries = async () => {
  try {
    // const res = await countryCodeStore.fetchList();

    const res = await geoDataStore.countriesGraphql();
    countries.value = res
      .filter(
        (country) =>
          country && country.name_es && country.name_es.trim() !== "",
      )
      .sort((a, b) => a.name_es.localeCompare(b.name_es));
  } catch (err) {
    alertService.error(err);
  }
};

const getStatesByCountry = async (countryId) => {
  if (!countryId) {
    states.value = [];
    cities.value = []; // Also clear cities if country changes to nothing
    props.form.cod_state = ""; // Reset form state
    props.form.city_id = ""; // Reset form city
    return;
  }

  const orderStates = (res) => {
    return res
      .filter((state) => state && state.name && state.name.trim() !== "")
      .sort((a, b) => a.name.localeCompare(b.name));
  };

  if (geoDataStore.statesDefault.length != 0) {
    states.value = orderStates(geoDataStore.statesDefault);
    return;
  }

  try {
    // const res = await geoDataStore.fetchStates(countryId);
    const res = await geoDataStore.statesGraphql(countryId);

    if (countryId == 782) {
      geoDataStore.statesDefault = res;
    }

    states.value = orderStates(res);

    // If the current form state is not in the new list of states, reset it
    if (
      props.form.cod_state &&
      !res.some((s) => s.codigo_state === props.form.cod_state)
    ) {
      props.form.cod_state = "";
      cities.value = [];
      props.form.city_id = "";
    }
  } catch (err) {
    alertService.error(err);
  }
};

const getCitiesByState = async (stateId) => {
  if (!stateId) {
    cities.value = [];
    props.form.city_id = ""; // Reset form city
    return;
  }
  cities.value = []; // Clear previous cities
  try {
    // const res = await geoDataStore.fetchCities(stateId);
    const res = await geoDataStore.citiesGraphql(stateId);

    cities.value = res
      .filter((city) => city && city.name && city.name.trim() !== "")
      .sort((a, b) => a.name.localeCompare(b.name));
    // If the current form city is not in the new list of cities, reset it
    if (props.form.city_id && !res.some((c) => c.id === props.form.city_id)) {
      props.form.city_id = "";
    }
  } catch (err) {
    alertService.error(err);
  }
};

const getLocation = async (codeCountry, codigoState) => {
  try {
    editing.value = true;
    const res = await countryCodeStore.fetchLocation(codeCountry, codigoState);
    countries.value = res.data.data?.country;
    states.value = res.data.data?.states;
    cities.value = res.data.data?.cities;
  } catch (err) {
    alertService.error(err);
  }
};

// Step navigation methods
const nextStep = async () => {
  if (currentStep.value === 1) {
    const isStep1Valid = await validateStep1();
    if (isStep1Valid) {
      currentStep.value = 2;
    }
  }
};

const prevStep = () => {
  if (currentStep.value > 1) {
    currentStep.value--;
  }
};

// Validación paso 1 (Dirección)
const step1ValidationSchema = yup.object({
  name: yup
    .string()
    .nullable()
    .required($t("error.required"))
    .transform((value) => (value === "" ? null : value))
    .test({
      name: "min-length",
      message: $t("error.min_length", { min: 2 }),
      test: function (value) {
        return !value || value.trim().length >= 2;
      },
    }),

  address: yup
    .string()
    .nullable()
    .required($t("error.required"))
    .transform((value) => (value === "" ? null : value))
    .test({
      name: "min-length",
      message: $t("error.min_length", { min: 1 }),
      test: function (value) {
        return !value || value.trim().length >= 1;
      },
    }),

  cod_country: yup
    .mixed()
    .nullable()
    .required($t("error.required"))
    .test({
      name: "is-selected",
      message: $t("error.required"),
      test: function (value) {
        return value !== null && value !== undefined;
      },
    }),

  cod_state: yup
    .mixed()
    .nullable()
    .required($t("error.required"))
    .test({
      name: "is-selected",
      message: $t("error.required"),
      test: function (value) {
        return (
          value !== null && value !== undefined && value !== "" && value !== 0
        );
      },
    }),

  city_id: yup
    .mixed()
    .nullable()
    .required($t("error.required"))
    .test({
      name: "is-selected",
      message: $t("error.required"),
      test: function (value) {
        return (
          value !== null && value !== undefined && value !== "" && value !== 0
        );
      },
    }),

  zip_code: yup
    .string()
    .nullable()
    .required($t("error.required"))
    .transform((value) => (value === "" ? null : value))
    .test({
      name: "min-length",
      message: $t("error.min_length", { min: 3 }),
      test: function (value) {
        return !value || value.trim().length >= 3;
      },
    })
    .test({
      name: "max-length",
      message: $t("error.max_length", { max: 10 }),
      test: function (value) {
        return !value || value.trim().length <= 10;
      },
    }),

  phone: yup
    .string()
    .nullable()
    .required($t("error.required"))
    .transform((value) => (value === "" ? null : value))
    .test({
      name: "valid-phone",
      message: $t("error.phone"),
      test: function (value) {
        return !value || /^[0-9+\-\s()]*$/.test(value);
      },
    })
    .test({
      name: "min-length",
      message: $t("error.min_length", { min: 6 }),
      test: function (value) {
        return !value || value.trim().length >= 6;
      },
    })
    .test({
      name: "max-length",
      message: $t("error.max_length", { max: 15 }),
      test: function (value) {
        return !value || value.trim().length <= 15;
      },
    }),

  email: yup
    .string()
    .nullable()
    .transform((value) => (value === "" ? null : value))
    .test({
      name: "valid-email",
      message: $t("error.email"),
      test: function (value) {
        return !value || /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value);
      },
    }),

  description: yup
    .string()
    .nullable()
    .required($t("error.required"))
    .transform((value) => (value === "" ? null : value)),
});

const step2ValidationSchema = yup.object({
  option: yup.number().required($t("error.required")),
});

// Step validation methods
const validateStep1 = async () => {
  errors.value = {};

  try {
    const dataToValidate = {
      name: props.form.name,
      email: props.form.email,
      phone: props.form.phone,
      address: props.form.address,
      cod_country: props.form.cod_country,
      cod_state: props.form.cod_state,
      city_id: props.form.city_id,
      zip_code: props.form.zip_code,
      description: props.form.description,
    };

    await step1ValidationSchema.validate(dataToValidate, { abortEarly: false });

    // Verificaciones adicionales para los selectores
    if (!dataToValidate.cod_state || dataToValidate.cod_state === "") {
      errors.value.cod_state = [$t("error.required")];
    }

    if (!dataToValidate.city_id || dataToValidate.city_id === "") {
      errors.value.city_id = [$t("error.required")];
    }

    return Object.keys(errors.value).length === 0;
  } catch (err) {
    if (err.inner) {
      err.inner.forEach((error) => {
        errors.value[error.path] = [error.message];
      });
    }

    const dataToValidate = {
      cod_state: props.form.cod_state,
      city_id: props.form.city_id,
    };

    if (!dataToValidate.cod_state || dataToValidate.cod_state === "") {
      errors.value.cod_state = [$t("error.required")];
    }

    if (!dataToValidate.city_id || dataToValidate.city_id === "") {
      errors.value.city_id = [$t("error.required")];
    }

    return false;
  }
};

const validateStep2 = async () => {
  errors.value = {};

  try {
    const dataToValidate = {
      option: props.form.option,
    };

    await step2ValidationSchema.validate(dataToValidate, { abortEarly: false });

    return Object.keys(errors.value).length === 0;
  } catch (err) {
    if (err.inner) {
      err.inner.forEach((error) => {
        errors.value[error.path] = [error.message];
      });
    }
    return false;
  }
};

// const validateForm = async () => {
//   errors.value = {};

//   try {
//     // Preparar datos para validación
//     const dataToValidate = {
//       name: props.form.name,
//       email: props.form.email,
//       phone: props.form.phone,
//       address: props.form.address,
//       cod_country: props.form.cod_country,
//       cod_state: props.form.cod_state,
//       city_id: props.form.city_id,
//       zip_code: props.form.zip_code,
//       description: props.form.description,
//     };

//     // Validar usando Yup
//     await validationSchema.validate(dataToValidate, { abortEarly: false });

//     // Verificaciones adicionales para los selectores después de la validación Yup
//     if (!dataToValidate.cod_state || dataToValidate.cod_state === "") {
//       errors.value.cod_state = [$t("error.required")];
//     }

//     if (!dataToValidate.city_id || dataToValidate.city_id === "") {
//       errors.value.city_id = [$t("error.required")];
//     }

//     // Si hay errores después de todas las validaciones, retornar false
//     return Object.keys(errors.value).length === 0;
//   } catch (err) {
//     if (err.inner) {
//       // Mapear errores de Yup al formato esperado
//       err.inner.forEach((error) => {
//         errors.value[error.path] = [error.message];
//       });
//     }

//     // Verificaciones adicionales para los selectores después de la validación Yup
//     const dataToValidate = {
//       cod_state: props.form.cod_state,
//       city_id: props.form.city_id,
//     };

//     if (!dataToValidate.cod_state || dataToValidate.cod_state === "") {
//       errors.value.cod_state = [$t("error.required")];
//     }

//     if (!dataToValidate.city_id || dataToValidate.city_id === "") {
//       errors.value.city_id = [$t("error.required")];
//     }

//     return false;
//   }
// };

const reset = () => {
  branchStore.reset();
  errors.value = {};

  // Reset form data
  props.form.id = "";
  props.form.name = "";
  props.form.email = "";
  props.form.phone = "";
  props.form.latitude = "";
  props.form.longitude = "";
  props.form.city_id = "";
  props.form.cod_country = 782; // Default or from settings
  props.form.cod_state = "";
  props.form.zip_code = "";
  props.form.address = "";
  props.form.description = "";
  props.form.status = statusEnum.ACTIVE;

  // Reset stepper state
  currentStep.value = 1;

  // Reset product option
  props.form.option = 1;

  states.value = [];
  cities.value = [];

  resetCountryFilter();
  resetStateFilter();
  resetCityFilter();
  // Re-fetch initial states for default country if any
  getStatesByCountry(props.form.cod_country);

  // Resetear el formulario original
  originalForm.value = {};
  hasChanges.value = false;

  setTimeout(() => {
    disabledButtonSave.value = false;
  }, 1500);
  editing.value = false;
  appService.modalHide();
};

const save = async () => {
  let res;
  disabledButtonSave.value = true;
  isSaving.value = true;

  // En modo edición solo validar paso 1, en creación validar ambos pasos
  const isStep1Valid = await validateStep1();
  let isStep2Valid = true; // Por defecto válido para modo edición

  if (!isEditMode.value) {
    // Solo validar paso 2 si NO estamos editando
    isStep2Valid = await validateStep2();
  }

  if (!isStep1Valid || (!isEditMode.value && !isStep2Valid)) {
    // Si falla el paso 1, ir al paso 1
    if (!isStep1Valid) {
      currentStep.value = 1;
    }
    // Si el paso 1 es válido pero falla el paso 2 (y no estamos editando), ir al paso 2
    else if (!isStep2Valid && !isEditMode.value) {
      currentStep.value = 2;
    }

    disabledButtonSave.value = false;
    isSaving.value = false;
    return;
  }

  // Si no hay cambios y estamos editando, no hacer nada
  if (
    originalForm.value &&
    Object.keys(originalForm.value).length > 0 &&
    isFormUnchanged.value
  ) {
    disabledButtonSave.value = false;
    isSaving.value = false;
    return;
  }

  loading.isActive = true;

  try {
    toast.info($t("message.loading_data_please_wait"));

    // Enviar los datos del formulario directamente (option ya está incluido en props.form)
    res = await branchStore.save(props);

    if (res.status === 200 || res.status === 201) {
      reset();
      window.location.reload();
    }
  } catch (err) {
    res = err;
    setTimeout(() => {
      disabledButtonSave.value = false;
      isSaving.value = false;
    }, 1500);
  } finally {
    loading.isActive = false;
    isSaving.value = false;
    toastHandlerTenantStore.handleAlertRes(res);
  }
};

// Exponer función para que el componente padre pueda establecer el formulario original al editar
const initializeForEdit = () => {
  setOriginalForm();
};

// Exponer métodos para uso externo
defineExpose({
  initializeForEdit,
  getStatesByCountry,
  getCitiesByState,
  getLocation,
});

onMounted(async () => {
  loading.isActive = true;
  toastHandlerTenantStore.toastServiceTenant = toastService;

  if (editing.value == false) {
    await getCountries();
    // Ensure props.form.cod_country has a value before fetching states
    if (props.form.cod_country) {
      await getStatesByCountry(props.form.cod_country);
    }
    // Ensure props.form.cod_state has a value before fetching cities
    if (props.form.cod_state) {
      await getCitiesByState(props.form.cod_state);
    }
  }

  try {
    const companyRes = await companyStore.companyInstance();
    if (companyRes?.country?.iso3) {
      const res = await countryCodeStore.adminCodeShow(companyRes.country.iso3);
      if (country_code.value === "") {
        // Check ref's value
        country_code.value = res?.data?.data?.calling_code;
      }
      flag.value = res?.data?.data?.flag;
    }
  } catch (err) {
    alertService.error(err); // Or handle more gracefully
  }

  loading.isActive = false;

  // Si hay datos del formulario al montar, esto probablemente sea edición, así que establecemos originalForm
  if (props.form.id) {
    setOriginalForm();
  }
});
</script>

<template>
  <LoadingComponent :props="loading" />
  <SmModalCreateComponent :props="addButton" />

  <div id="modal" class="modal">
    <div class="modal-dialog modal-lg">
      <div class="modal-header">
        <h3 class="modal-title">{{ $t("label.branch") }}</h3>
        <button
          class="modal-close fa-solid fa-xmark text-xl text-slate-400 hover:text-red-500"
          @click="reset"
        ></button>
      </div>
      <div class="modal-body">
        <!-- Stepper Header - Solo mostrar en modo creación -->
        <div v-if="!isEditMode" class="mb-6">
          <div class="flex items-center justify-center space-x-4">
            <!-- Step 1 -->
            <div class="flex items-center">
              <div
                class="flex h-8 w-8 items-center justify-center rounded-full text-sm font-medium"
                :class="
                  currentStep >= 1
                    ? 'bg-blue-600 text-white'
                    : 'bg-gray-200 text-gray-600'
                "
              >
                1
              </div>
              <span
                class="ml-2 text-sm font-medium"
                :class="currentStep >= 1 ? 'text-blue-600' : 'text-gray-500'"
              >
                {{ $t("label.address") }}
              </span>
            </div>

            <!-- Connector -->
            <div class="h-px w-16 bg-gray-300"></div>

            <!-- Step 2 -->
            <div class="flex items-center">
              <div
                class="flex h-8 w-8 items-center justify-center rounded-full text-sm font-medium"
                :class="
                  currentStep >= 2
                    ? 'bg-blue-600 text-white'
                    : 'bg-gray-200 text-gray-600'
                "
              >
                2
              </div>
              <span
                class="ml-2 text-sm font-medium"
                :class="currentStep >= 2 ? 'text-blue-600' : 'text-gray-500'"
              >
                {{ $t("label.products") }}
              </span>
            </div>
          </div>
        </div>

        <form @submit.prevent="save">
          <!-- Step 1: Dirección - Siempre mostrar en edición, solo cuando currentStep === 1 en creación -->
          <div v-if="isEditMode || currentStep === 1" class="step-content">
            <div class="form-row">
              <!-- Nombre -->
              <div class="form-col-12 sm:form-col-6">
                <label for="name" class="db-field-title required">{{
                  $t("label.name")
                }}</label>
                <input
                  v-model="props.form.name"
                  v-bind:class="errors.name ? 'invalid' : ''"
                  type="text"
                  id="name"
                  class="db-field-control"
                  @input="clearFieldError('name')"
                />
                <small class="db-field-alert" v-if="errors.name">{{
                  errors.name[0]
                }}</small>
              </div>

              <!-- * Teléfono -->
              <div class="form-col-12 sm:form-col-6">
                <label for="phone" class="db-field-title required">{{
                  $t("label.phone")
                }}</label>
                <div
                  :class="errors.phone ? 'invalid' : ''"
                  class="db-field-control flex items-center"
                >
                  <div class="dropdown-group w-fit flex-shrink-0">
                    <button
                      type="button"
                      class="dropdown-btn flex items-center gap-1"
                    >
                      {{ flag }}
                      <span class="flex-shrink-0 whitespace-nowrap text-xs">
                        {{ country_code }}
                      </span>
                    </button>
                  </div>
                  <input
                    v-model="props.form.phone"
                    v-on:keypress="phoneNumber($event)"
                    type="text"
                    id="phone"
                    class="h-full w-full pl-2 text-sm"
                    :class="errors.phone ? 'invalid' : ''"
                    @input="clearFieldError('phone')"
                  />
                </div>
                <small class="db-field-alert" v-if="errors.phone">
                  {{ errors.phone[0] }}
                </small>
              </div>

              <!-- address -->
              <div class="form-col-12">
                <label for="address" class="db-field-title required">{{
                  $t("label.address")
                }}</label>
                <input
                  type="text"
                  v-model="props.form.address"
                  v-bind:class="errors.address ? 'invalid' : ''"
                  id="address"
                  class="db-field-control"
                  @input="clearFieldError('address')"
                />
                <small class="db-field-alert" v-if="errors.address">{{
                  errors.address[0]
                }}</small>
              </div>

              <!-- * País -->
              <div class="form-col-12 sm:form-col-6">
                <label for="cod_country" class="db-field-title required">{{
                  $t("label.country")
                }}</label>

                <Select
                  ref="countrySelect"
                  id="cod_country"
                  v-model="props.form.cod_country"
                  :options="countries"
                  filter
                  :emptyFilterMessage="noResultsFound"
                  optionLabel="name_es"
                  optionValue="cod_country"
                  placeholder="--"
                  class="db-field-control"
                  :class="errors.cod_country ? 'invalid' : ''"
                  dropdownIcon="pi pi-sort-down-fill"
                  @change="
                    getStatesByCountry($event.value);
                    clearFieldError('cod_country');
                  "
                  @hide="resetCountryFilter"
                  :disabled="true"
                />

                <small class="db-field-alert" v-if="errors.cod_country">
                  {{ errors.cod_country[0] }}
                </small>
              </div>

              <!-- state -->
              <div class="form-col-12 sm:form-col-6">
                <label for="cod_state" class="db-field-title required">{{
                  $t("label.province")
                }}</label>

                <Select
                  ref="stateSelect"
                  id="cod_state"
                  :disabled="states.length == 0"
                  v-model="props.form.cod_state"
                  :options="states"
                  filter
                  :emptyFilterMessage="noResultsFound"
                  optionLabel="name"
                  optionValue="codigo_state"
                  placeholder="--"
                  class="db-field-control"
                  :class="errors.cod_state ? 'invalid' : ''"
                  dropdownIcon="pi pi-sort-down-fill"
                  @change="
                    getCitiesByState($event.value);
                    clearFieldError('cod_state');
                  "
                  @hide="resetStateFilter"
                />
                <small class="db-field-alert" v-if="errors.cod_state">
                  {{ errors.cod_state[0] }}
                </small>
              </div>

              <!-- city -->
              <div class="form-col-12 sm:form-col-6">
                <label for="city_id" class="db-field-title required">
                  {{ $t("label.population") }}
                </label>

                <Select
                  ref="citySelect"
                  id="city_id"
                  :disabled="cities.length == 0"
                  v-model="props.form.city_id"
                  :options="cities"
                  filter
                  :emptyFilterMessage="noResultsFound"
                  optionLabel="name"
                  optionValue="id"
                  placeholder="--"
                  class="db-field-control"
                  :class="errors.city_id ? 'invalid' : ''"
                  dropdownIcon="pi pi-sort-down-fill"
                  @change="clearFieldError('city_id')"
                  @hide="resetCityFilter"
                />

                <small class="db-field-alert" v-if="errors.city_id">
                  {{ errors.city_id[0] }}
                </small>
              </div>

              <!-- zip_code -->
              <div class="form-col-12 sm:form-col-6">
                <label for="zip_code" class="db-field-title required">{{
                  $t("label.zip_code")
                }}</label>
                <input
                  v-model="props.form.zip_code"
                  v-bind:class="errors.zip_code ? 'invalid' : ''"
                  type="text"
                  id="zip_code"
                  class="db-field-control"
                  @input="clearFieldError('zip_code')"
                />
                <small class="db-field-alert" v-if="errors.zip_code">{{
                  errors.zip_code[0]
                }}</small>
              </div>

              <!-- email -->
              <div class="form-col-12 sm:form-col-6">
                <label for="email" class="db-field-title">{{
                  $t("label.email")
                }}</label>
                <input
                  v-model="props.form.email"
                  v-bind:class="errors.email ? 'invalid' : ''"
                  type="email"
                  id="email"
                  class="db-field-control"
                  @input="clearFieldError('email')"
                />
                <small class="db-field-alert" v-if="errors.email">{{
                  errors.email[0]
                }}</small>
              </div>

              <!-- status -->
              <div class="form-col-12 sm:form-col-6">
                <label class="db-field-title required" for="active">{{
                  $t("label.status")
                }}</label>
                <div class="db-field-radio-group">
                  <div class="db-field-radio">
                    <div class="custom-radio">
                      <input
                        :value="enums.statusEnum.ACTIVE"
                        v-model="props.form.status"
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
                        :value="enums.statusEnum.INACTIVE"
                        v-model="props.form.status"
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

              <!-- Descripción -->
              <div class="form-col-12 sm:form-col-12">
                <label for="description" class="db-field-title required">{{
                  $t("label.additional_branch_information")
                }}</label>
                <textarea
                  v-model="props.form.description"
                  v-bind:class="errors.description ? 'invalid' : ''"
                  id="description"
                  class="db-field-control resize-none"
                  rows="3"
                  @input="clearFieldError('description')"
                ></textarea>
                <small class="db-field-alert" v-if="errors.description">{{
                  errors.description[0]
                }}</small>
              </div>
            </div>
          </div>

          <!-- Step 2: Productos - Solo mostrar en modo creación -->
          <div v-if="!isEditMode && currentStep === 2" class="step-content">
            <div class="mb-4">
              <p class="mb-4 text-sm text-gray-600">
                Selecciona una opción para los productos de esta sucursal:
              </p>

              <!-- Opción 1: Heredar -->
              <div
                class="mb-4 rounded-lg border p-4"
                :class="
                  props.form.option == 1
                    ? 'border-blue-500 bg-blue-50'
                    : 'border-gray-200'
                "
              >
                <label class="flex cursor-pointer items-start space-x-3">
                  <input
                    type="radio"
                    v-model="props.form.option"
                    :value="1"
                    class="mt-1"
                  />
                  <div>
                    <div class="mb-1 text-sm font-medium">
                      Tendrá la misma carta y menús que la sucursal principal
                    </div>
                    <div class="text-xs text-gray-600">
                      {{ productOptions.inherit.label }}
                    </div>
                  </div>
                </label>
              </div>

              <!-- Opción 2: Independiente -->
              <div
                class="mb-4 rounded-lg border p-4"
                :class="
                  props.form.option == 2
                    ? 'border-blue-500 bg-blue-50'
                    : 'border-gray-200'
                "
              >
                <label class="flex cursor-pointer items-start space-x-3">
                  <input
                    type="radio"
                    v-model="props.form.option"
                    :value="2"
                    class="mt-1"
                  />
                  <div>
                    <div class="mb-1 text-sm font-medium">
                      Tendrá una carta y menús independientes
                    </div>
                    <div class="text-xs text-gray-600">
                      {{ productOptions.independent.label }}
                    </div>
                  </div>
                </label>
              </div>

              <div class="rounded-lg border border-red-200 bg-red-50 p-3">
                <div class="flex items-center">
                  <i class="fas fa-exclamation-triangle mr-2 text-red-500"></i>
                  <span class="text-sm font-medium text-red-700">
                    Una vez elegida una opción NO se podrá cambiar.
                  </span>
                </div>
              </div>
            </div>
          </div>

          <!-- Navigation Buttons -->
          <div class="mt-6 flex justify-between">
            <!-- En modo edición, centrar el botón de guardar -->
            <div v-if="isEditMode" class="form-col-12">
              <div class="modal-btns">
                <button
                  type="button"
                  class="modal-btn-outline modal-close"
                  @click="reset"
                >
                  <i class="lab lab-close"></i>
                  <span>{{ $t("button.close") }}</span>
                </button>
                <button
                  type="submit"
                  class="db-btn py-2 text-white"
                  :class="
                    shouldDisableButton
                      ? 'cursor-not-allowed bg-gray-400'
                      : 'bg-primary'
                  "
                  :disabled="
                    disabledButtonSave || shouldDisableButton || isSaving
                  "
                  :title="
                    shouldDisableButton ? $t('message.no_changes_to_save') : ''
                  "
                >
                  <i v-if="!isSaving" class="lab lab-save"></i>
                  <i v-else class="pi pi-spin pi-spinner"></i>
                  <span>
                    {{
                      isSaving
                        ? $t("button.saving")
                        : shouldDisableButton
                          ? $t("label.no_changes")
                          : $t("button.save")
                    }}
                  </span>
                </button>
              </div>
            </div>

            <!-- En modo creación, mostrar navegación entre pasos -->
            <template v-else>
              <div>
                <button
                  v-if="currentStep > 1"
                  type="button"
                  @click="prevStep"
                  class="rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                >
                  <i class="fas fa-arrow-left mr-2"></i>
                  {{ $t("button.back") }}
                </button>
              </div>

              <div class="flex space-x-3">
                <!-- Close Button -->
                <button
                  v-if="currentStep === 1"
                  type="button"
                  class="modal-btn-outline modal-close"
                  @click="reset"
                >
                  <i class="lab lab-close"></i>
                  <span>{{ $t("button.close") }}</span>
                </button>

                <!-- Next Button -->
                <button
                  v-if="currentStep < totalSteps"
                  type="button"
                  @click="nextStep"
                  class="rounded-md border border-transparent bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                >
                  {{ $t("button.next") }}
                  <i class="fas fa-arrow-right ml-2"></i>
                </button>

                <!-- Save Button -->
                <button
                  v-if="currentStep === totalSteps"
                  type="submit"
                  class="db-btn py-2 text-white"
                  :class="
                    shouldDisableButton
                      ? 'cursor-not-allowed bg-gray-400'
                      : 'bg-primary'
                  "
                  :disabled="
                    disabledButtonSave || shouldDisableButton || isSaving
                  "
                  :title="
                    shouldDisableButton ? $t('message.no_changes_to_save') : ''
                  "
                >
                  <i v-if="!isSaving" class="lab lab-save"></i>
                  <i v-else class="pi pi-spin pi-spinner"></i>
                  <span>
                    {{
                      isSaving
                        ? $t("button.saving")
                        : shouldDisableButton
                          ? $t("label.no_changes")
                          : $t("button.create_branch")
                    }}
                  </span>
                </button>
              </div>
            </template>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- <div id="branchMap" class="modal">
    <div class="modal-dialog">
      <div class="modal-header">
        <h3 class="modal-title">{{ $t("label.address") }}</h3>
      </div>
      <div class="modal-body">
        <form @submit.prevent="save">
          <div class="form-row">
            <div class="form-col-12 map-height">
              <MapComponent
                v-if="isMap"
                :location="{
                  lat: props.form.latitude,
                  lng: props.form.longitude,
                }"
                :position="location"
              />
            </div>

            <div class="form-col-12">
              <label
                for="apartment"
                class="db-field-title my-0 text-sm font-medium"
              >
                {{ address }}
              </label>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div> -->
</template>
