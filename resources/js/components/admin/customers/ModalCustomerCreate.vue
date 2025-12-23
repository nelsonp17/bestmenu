<script setup>
import { ref, reactive, computed, onMounted, watch, nextTick } from "vue";
import LoadingComponent from "../components/LoadingComponent.vue";
import statusEnum from "../../../enums/modules/statusEnum";
import alertService from "../../../services/alertService";
import appService from "../../../services/appService";
import { useCountryCodeStore } from "@/stores/countryCode.js";
import { useCompanyStore } from "@/stores/company.js";
import { useGeoDataFrontendStore } from "@/stores/frontend/geoDataFrontend.js";
import { useCustomerStore } from "@/stores/index";
import { useI18n } from "vue-i18n";
import Select from "primevue/select";
import { useToastServiceTenant } from "@/services/useToastServiceTenant";
import { useToastHandlerTenantStore } from "@/stores/tenant/toast_handler";
import { useToast } from "vue-toastification";
import * as yup from "yup";

const { t: $t } = useI18n();
const customerStore = useCustomerStore();
const countryCodeStore = useCountryCodeStore();
const companyStore = useCompanyStore();
const geoDataStore = useGeoDataFrontendStore();

const toastService = useToastServiceTenant();
const toastHandlerTenantStore = useToastHandlerTenantStore();
const toast = useToast();

const props = defineProps({
  customerData: {
    type: Object,
    default: () => ({}),
  },
  isEditMode: {
    type: Boolean,
    default: false,
  },
  searchParams: {
    type: Object,
    default: () => ({}),
  },
});

const emit = defineEmits(["created", "updated"]);

const disabledButtonSave = ref(false);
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

const errors = ref({});
const flag = ref("");
const country_code = ref("");
const countries = ref([]);
const states = ref([]);
const cities = ref([]);

// Debe estar en true
const userCustomerExists = ref(false);

// Refs para los componentes Select de PrimeVue
const countrySelect = ref(null);
const stateSelect = ref(null);
const citySelect = ref(null);

// Estado para detectar cambios
const originalForm = ref({});
const hasChanges = ref(false);

const noResultsFound = computed(() => $t("label.no_results_found"));

// Formulario reactivo
const form = reactive({
  id: "",
  // status: statusEnum.ACTIVE,
  name: "",
  nif: "",
  address: "",
  cod_country: 782,
  codigo_state: "",
  city_id: "",
  zip_code: "",
  country_code: "",
  phone: "",
  email: "",
});

// Schema de validación con Yup
const validationSchema = yup.object({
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

  nif: yup
    .string()
    .nullable()
    .required($t("error.required"))
    .transform((value) => (value === "" ? null : value))
    .test({
      name: "exact-length",
      message: $t("error.exact_length", { length: 9 }),
      test: function (value) {
        return !value || value.trim().length === 9;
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

  codigo_state: yup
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

  email: yup
    .string()
    .nullable()
    .required($t("error.required"))
    .transform((value) => (value === "" ? null : value))
    .test({
      name: "valid-email",
      message: $t("error.email"),
      test: function (value) {
        return !value || /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value);
      },
    }),

  phone: yup
    .string()
    .nullable()
    .transform((value) => (value === "" ? null : value))
    .test({
      name: "valid-phone",
      message: $t("error.phone"),
      test: function (value) {
        return !value || /^[0-9+\-\s()]*$/.test(value);
      },
    }),
});

// Computed para determinar si el botón debe estar deshabilitado
const isEdit = computed(()=> customerStore.current_customer.id > 0 || false);
const isFormUnchanged = computed(() => {
  if (!originalForm.value || Object.keys(originalForm.value).length === 0) {
    return false;
  }

  const current = form;
  const original = originalForm.value;

  const fieldsToCompare = [
    "name",
    "nif",
    "address",
    "cod_country",
    "codigo_state",
    "city_id",
    "zip_code",
    "phone",
    "email",
    // "status",
  ];

  for (const field of fieldsToCompare) {
    if (current[field] !== original[field]) {
      return false;
    }
  }

  return true;
});

// Computed para verificar si el NIF tiene 9 caracteres
const isNifComplete = computed(() => {
  return form.nif && form.nif.length === 9;
});

// Computed para el título del modal
const modalTitle = computed(() => {
  return props.isEditMode
    ? $t("label.edit_customer")
    : $t("label.add_customer");
});

// Watcher para detectar cambios en el formulario
watch(
  () => form,
  () => {
    hasChanges.value = !isFormUnchanged.value;
  },
  { deep: true },
);

// Watcher para detectar cambios en customerData
watch(
  () => props,
  (newCustomerData) => {
    if (newCustomerData && Object.keys(newCustomerData).length > 0) {
      nextTick(() => {
        initializeForm();
        if (props.isEditMode) {
          setOriginalForm();
        }
      });
    }
  },
  { deep: true, immediate: true },
);

// Watcher para detectar cambios en isEditMode
// watch(
//   () => isEdit.value,
//   (newValue, oldValue) => {
//     console.info("watch: ", newValue)
//     console.info("watch: ", oldValue)
//     if (newValue != oldValue) {
//       nextTick(() => {
//         initializeForm();
//         setOriginalForm();
//       });
//     }
//   },
//   { immediate: true },
// );

const listar = async () => {
  nextTick(() => {
    initializeForm();
    setOriginalForm();
  });
}
// onMounted(() => {});

// Exponer función para inicializar el formulario cuando se abra el modal
const initializeForEdit = () => {
  initializeForm();
  setOriginalForm();
};

// Función para manejar cuando el modal se abre
const handleModalOpen = () => {
  if (props.isEditMode && props.customerData) {
    nextTick(() => {
      initializeForm();
    });
  }
};

const setOriginalForm = () => {
  originalForm.value = {
    name: form.name,
    nif: form.nif,
    address: form.address,
    cod_country: form.cod_country,
    codigo_state: form.codigo_state,
    city_id: form.city_id,
    zip_code: form.zip_code,
    phone: form.phone,
    email: form.email,
    // status: form.status,
  };
};

const initializeForm = () => {
  if (
    props.isEditMode &&
    props.customerData &&
    props.customerData.user_customer
  ) {
    // Modo edición - acceder a los datos del cliente a través de user_customer
    const customerData = props.customerData.user_customer;
    Object.assign(form, {
      id: props.customerData.id || "",
      // status: props.customerData.status || statusEnum.ACTIVE,
      nif: customerData.nif || "",
      name: customerData.name || "",
      address: customerData.address || "",
      cod_country: customerData.city?.cod_country || 782,
      city_id: customerData.city?.id || "",
      zip_code: customerData.zip_code || "",
      codigo_state: customerData.city?.codigo_state || "",
      phone: customerData.phone || "",
      email: customerData.email || "",
    });

    // Cargar datos geográficos
    nextTick(async () => {
      if (form.cod_country) {
        await getStatesByCountry(form.cod_country);
        if (form.codigo_state) {
          await getCitiesByState(form.codigo_state);
        }
      }
      setOriginalForm();
    });
  } else {
    // Modo creación
    resetForm();
  }
};

const resetForm = () => {
  Object.assign(form, {
    id: "",
    // status: statusEnum.ACTIVE,
    name: "",
    nif: "",
    address: "",
    cod_country: 782,
    codigo_state: "",
    city_id: "",
    zip_code: "",
    phone: "",
    email: "",
  });

  cities.value = []; // Solo limpiar ciudades, NO estados
  // states.value = []; // ❌ ELIMINAR ESTA LÍNEA
  errors.value = {};
  originalForm.value = {};
  hasChanges.value = false;

  // Limpiar los filtros de los Select
  if (countrySelect.value) {
    countrySelect.value.filterValue = "";
  }
  if (stateSelect.value) {
    stateSelect.value.filterValue = "";
  }
  if (citySelect.value) {
    citySelect.value.filterValue = "";
  }

  setTimeout(() => {
    disabledButtonSave.value = false;
  }, 1500);
};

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

const getCountries = async () => {
  try {
    const res = await geoDataStore.countriesGraphql();

    if (res) {
      countries.value = res
        .filter(
          (country) =>
            country && country.name_es && country.name_es.trim() !== "",
        )
        .sort((a, b) => a.name_es.localeCompare(b.name_es));
    }
  } catch (err) {
    console.log("Error al cargar países");
    alertService.error(err);
  }
};

const getStatesByCountry = async (countryId) => {
  // Limpiar estados y ciudades cuando cambia el país
  // states.value = [];
  // cities.value = [];
  // form.codigo_state = "";
  // form.city_id = "";

  try {
    const res = await geoDataStore.statesGraphql(countryId);
    states.value = res
      .filter((state) => state && state.name && state.name.trim() !== "")
      .sort((a, b) => a.name.localeCompare(b.name));
  } catch (err) {
    alertService.error(err);
  }
};

const getCitiesByState = async (CodigoState) => {
  // Limpiar ciudades cuando cambia el estado
  cities.value = [];
  // form.city_id = "";

  try {
    const res = await geoDataStore.citiesGraphql(CodigoState);
    cities.value = res
      .filter((city) => city && city.name && city.name.trim() !== "")
      .sort((a, b) => a.name.localeCompare(b.name));
  } catch (err) {
    alertService.error(err);
  }
};

const phoneNumber = (e) => {
  return appService.phoneNumber(e);
};

const clearFieldError = (fieldName) => {
  if (errors.value[fieldName]) {
    delete errors.value[fieldName];
  }
};

const onNifInput = async () => {
  clearFieldError('nif');
  if (form.nif && form.nif.length === 9) {
    try {
      const res = await customerStore.fetchUserCustomerGraphql(form.nif);
      // Si la consulta fue exitosa y hay datos
      if (res?.data?.data?.userCustomer) {
        userCustomerExists.value = true;

        const user = res.data.data.userCustomer;
        // Rellenar los campos del formulario con los datos del usuario encontrado
        form.name = user.name || "";
        form.address = user.address || "";
        form.cod_country = user.city?.cod_country || 782;
        form.codigo_state = user.city?.codigo_state || "";
        form.city_id = user.city?.id || "";
        form.zip_code = user.zip_code || "";
        form.phone = user.phone || "";
        form.email = user.email || "";

        // Cargar estados y ciudades si es necesario
        if (form.cod_country) {
          await getStatesByCountry(form.cod_country);
        }
        if (form.codigo_state) {
          await getCitiesByState(form.codigo_state);
        }
      } else {
        userCustomerExists.value = false;
        // Si no existe, puedes limpiar los campos (excepto el NIF)
        form.name = "";
        form.address = "";
        form.cod_country = 782;
        form.codigo_state = "";
        form.city_id = "";
        form.zip_code = "";
        form.phone = "";
        form.email = "";
      }
    } catch (err) {
      // Manejo de error si la consulta falla
      form.name = "";
      form.address = "";
      form.cod_country = 782;
      form.codigo_state = "";
      form.city_id = "";
      form.zip_code = "";
      form.phone = "";
      form.email = "";
    }
  }
};

const validateForm = async () => {
  errors.value = {};

  try {
    const dataToValidate = {
      name: form.name,
      nif: form.nif,
      address: form.address,
      cod_country: form.cod_country,
      codigo_state: form.codigo_state,
      city_id: form.city_id,
      zip_code: form.zip_code,
      email: form.email,
      phone: form.phone,
    };

    await validationSchema.validate(dataToValidate, { abortEarly: false });

    if (!dataToValidate.codigo_state || dataToValidate.codigo_state === "") {
      errors.value.codigo_state = [$t("error.required")];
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
      codigo_state: form.codigo_state,
      city_id: form.city_id,
    };

    if (!dataToValidate.codigo_state || dataToValidate.codigo_state === "") {
      errors.value.codigo_state = [$t("error.required")];
    }

    if (!dataToValidate.city_id || dataToValidate.city_id === "") {
      errors.value.city_id = [$t("error.required")];
    }

    return false;
  }
};

const closeModal = () => {
  appService.modalHide("#customerModal");
  resetForm();
};

const save = async () => {
  let res;

  disabledButtonSave.value = true;

  const isValid = await validateForm();
  if (!isValid) {
    disabledButtonSave.value = false;
    return;
  }

  if (
    originalForm.value &&
    Object.keys(originalForm.value).length > 0 &&
    isFormUnchanged.value
  ) {
    return;
  }

  loading.isActive = true;

  try {
    toast.info($t("message.loading_data_please_wait"));

    // Crear objeto JSON en lugar de FormData
    const formData = {
      nif: form.nif,
      name: form.name,
      address: form.address,
      cod_country: form.cod_country,
      codigo_state: form.codigo_state,
      city_id: parseInt(form.city_id),
      zip_code: form.zip_code,
      country_code: country_code.value,
      // country_code: form.phone && form.phone !== "" ? country_code.value : "",
      phone: form.phone || "",
      email: form.email,
    };

    console.log("customerStore.current_customer", customerStore.current_customer.user_customer_id);

    if (props.isEditMode) {
      res = await customerStore.updateGraphql({
        id: customerStore.current_customer.user_customer_id,
        form: formData,
        search: props.searchParams,
      });
      emit("updated", res);
    } else {
      res = await customerStore.saveGraphql({
        form: formData,
        search: props.searchParams,
      });
      emit("created", res);
    }

    if (res.status === 200 || res.status === 201) {
      closeModal();
    }
  } catch (err) {
    res = err;
    setTimeout(() => {
      disabledButtonSave.value = false;
    }, 1500);
  } finally {
    loading.isActive = false;
    toastHandlerTenantStore.handleAlertRes(res);
  }
};

onMounted(async () => {
  loading.isActive = true;
  toastHandlerTenantStore.toastServiceTenant = toastService;

  // Watcher para detectar cuando el modal se abre usando MutationObserver
  const modal = document.querySelector("#customerModal");
  if (modal) {
    // const observer = new MutationObserver((mutations) => {
    //   mutations.forEach((mutation) => {
    //     if (
    //       mutation.type === "attributes" &&
    //       mutation.attributeName === "class"
    //     ) {
    //       const isActive = modal.classList.contains("active");
    //       if (isActive && props.isEditMode && props.customerData) {
    //         nextTick(() => {
    //           initializeForm();
    //         });
    //       }
        // }
      // });
    // });

    // observer.observe(modal, { attributes: true });
  }

  await getCountries();

  const companyRes = await companyStore.companyInstance();
  const res = await countryCodeStore.adminCodeShow(companyRes?.country?.iso3);

  if (country_code.value === "") {
    country_code.value = res?.data?.data?.calling_code;
  }

  flag.value = res?.data?.data?.flag;

  loading.isActive = false;

  await getStatesByCountry(form.cod_country);
});

// Exponer métodos para uso externo
defineExpose({
  initializeForEdit,
  handleModalOpen,
  getStatesByCountry,
  getCitiesByState,
  listar,
});
</script>

<template>
  <LoadingComponent :props="loading" />

  <div id="customerModal" class="modal">
    <div class="modal-dialog">
      <div class="modal-header">
        <h3 class="modal-title">{{ modalTitle }}</h3>
        <button
          class="modal-close fa-solid fa-xmark text-xl text-slate-400 hover:text-red-500"
          @click="closeModal"
        ></button>
      </div>

      <div class="modal-body">
        <form @submit.prevent="save">
          <div class="form-row">
            <!-- * NIF  -->
            <div class="form-col-12 sm:form-col-6">
              <label for="nif" class="db-field-title required">{{
                $t("label.nif")
              }}</label>
              <input
                v-model="form.nif"
                :class="[
                  'db-field-control uppercase',
                  errors.nif ? 'invalid' : '',
                  props.isEditMode ? 'input-disabled-style' : '',
                ]"
                type="text"
                id="nif"
                maxlength="9"
                :disabled="props.isEditMode"
                @input="onNifInput"
              />
              <small class="db-field-alert" v-if="errors.nif">{{
                errors.nif[0]
              }}</small>
            </div>

            <!-- * Nombre -->
            <div class="form-col-12 sm:form-col-6">
              <label for="name" class="db-field-title required">{{
                $t("label.name")
              }}</label>
              <input
                v-model="form.name"
                :class="[
                  'db-field-control',
                  errors.name ? 'invalid' : '',
                  !isNifComplete || userCustomerExists ? 'input-disabled-style' : '',
                ]"
                type="text"
                id="name"
                :disabled="!isNifComplete || userCustomerExists"
                @input="clearFieldError('name')"
              />
              <small class="db-field-alert" v-if="errors.name">{{
                errors.name[0]
              }}</small>
            </div>

            <!-- * Direccion -->
            <div class="form-col-12 sm:form-col-12">
              <label for="address" class="db-field-title required">{{
                $t("label.address")
              }}</label>
              <input
                v-model="form.address"
                type="text"
                id="address"
                :class="[
                  'db-field-control',
                  errors.address ? 'invalid' : '',
                  !isNifComplete || userCustomerExists ? 'input-disabled-style' : '',
                ]"
                :disabled="!isNifComplete || userCustomerExists"
                @input="clearFieldError('address')"
              />
              <small class="db-field-alert" v-if="errors.address">{{
                errors.address[0]
              }}</small>
            </div>

            <!-- * País -->
            <div class="form-col-12 sm:form-col-6">
              <label for="country" class="db-field-title required">{{
                $t("label.country")
              }}</label>

              <Select
                ref="countrySelect"
                id="country"
                v-model="form.cod_country"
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
                :disabled="!isNifComplete || userCustomerExists || true"
              />

              <small class="db-field-alert" v-if="errors.cod_country">{{
                errors.cod_country[0]
              }}</small>
            </div>

            <!-- * Provincia -->
            <div class="form-col-12 sm:form-col-6">
              <label for="province" class="db-field-title required">{{
                $t("label.province")
              }}</label>

              <Select
                ref="stateSelect"
                id="province"
                :disabled="states.length == 0 || !isNifComplete || userCustomerExists"
                v-model="form.codigo_state"
                :options="states"
                filter
                :emptyFilterMessage="noResultsFound"
                optionLabel="name"
                optionValue="codigo_state"
                placeholder="--"
                class="db-field-control"
                :class="errors.codigo_state ? 'invalid' : ''"
                dropdownIcon="pi pi-sort-down-fill"
                @change="
                  getCitiesByState($event.value);
                  clearFieldError('codigo_state');
                "
                @hide="resetStateFilter"
              />

              <small class="db-field-alert" v-if="errors.codigo_state">{{
                errors.codigo_state[0]
              }}</small>
            </div>

            <!-- * Población -->
            <div class="form-col-12 sm:form-col-6">
              <label for="population" class="db-field-title required">{{
                $t("label.population")
              }}</label>
              <Select
                ref="citySelect"
                id="population"
                :disabled="cities.length == 0 || !isNifComplete || userCustomerExists"
                v-model="form.city_id"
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

              <small class="db-field-alert" v-if="errors.city_id">{{
                errors.city_id[0]
              }}</small>
            </div>

            <!-- * Código postal -->
            <div class="form-col-12 sm:form-col-6">
              <label for="zip_code" class="db-field-title required">{{
                $t("label.zip_code")
              }}</label>
              <input
                v-model="form.zip_code"
                :class="[
                  'db-field-control',
                  errors.zip_code ? 'invalid' : '',
                  !isNifComplete || userCustomerExists ? 'input-disabled-style' : '',
                ]"
                :disabled="!isNifComplete || userCustomerExists"
                type="text"
                id="zip_code"
                maxlength="10"
                @input="clearFieldError('zip_code')"
              />
              <small class="db-field-alert" v-if="errors.zip_code">{{
                errors.zip_code[0]
              }}</small>
            </div>

            <!-- * Teléfono no obligatorio -->
            <div class="form-col-12 sm:form-col-6">
              <label for="phone" class="db-field-title">{{
                $t("label.phone")
              }}</label>
              <div
                :class="[
                  'db-field-control flex items-center',
                  !isNifComplete || userCustomerExists ? 'input-disabled-style' : '',
                  errors.phone ? 'invalid' : '',
                ]"
                :disabled="!isNifComplete || userCustomerExists"
              >
                <div class="dropdown-group w-fit flex-shrink-0">
                  <button
                    type="button"
                    :class="[
                      'dropdown-btn flex items-center gap-1',
                      !isNifComplete
                        ? 'input-disabled-style cursor-default'
                        : '',
                    ]"
                    :disabled="!isNifComplete"
                  >
                    {{ flag }}
                    <span class="flex-shrink-0 whitespace-nowrap text-xs">
                      {{ country_code }}
                    </span>
                  </button>
                </div>
                <input
                  v-model="form.phone"
                  v-on:keypress="phoneNumber($event)"
                  type="text"
                  id="phone"
                  class="h-full w-full pl-2 text-sm"
                  :class="errors.phone ? 'invalid' : ''"
                  :disabled="!isNifComplete || userCustomerExists"
                  @input="clearFieldError('phone')"
                />
              </div>
              <small class="db-field-alert" v-if="errors.phone">
                {{ errors.phone[0] }}
              </small>
            </div>

            <!-- * Email -->
            <div class="form-col-12 sm:form-col-6">
              <label for="email" class="db-field-title required">{{
                $t("label.email")
              }}</label>
              <input
                v-model="form.email"
                :class="[
                  'db-field-control',
                  errors.email ? 'invalid' : '',
                  !isNifComplete || userCustomerExists ? 'input-disabled-style' : '',
                ]"
                :disabled="!isNifComplete || userCustomerExists"
                type="text"
                id="email"
                @input="clearFieldError('email')"
              />
              <small class="db-field-alert" v-if="errors.email">{{
                errors.email[0]
              }}</small>
            </div>

            <!-- * Status -->
            <!-- <div class="form-col-12 sm:form-col-12">
              <label class="db-field-title required" for="active">
                {{ $t("label.status") }}
              </label>
              <div class="db-field-radio-group">
                <div class="db-field-radio">
                  <div class="custom-radio">
                    <input
                      :value="enums.statusEnum.ACTIVE"
                      v-model="form.status"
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
                      v-model="form.status"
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
              <small class="db-field-alert" v-if="errors.status">{{
                errors.status[0]
              }}</small>
            </div> -->

            <!-- * Botones -->
            <div class="form-col-12">
              <div class="modal-btns">
                <button
                  type="button"
                  class="modal-btn-outline modal-close"
                  @click="closeModal"
                >
                  <i class="lab lab-close"></i>
                  <span>{{ $t("button.close") }}</span>
                </button>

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
              </div>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>

<style scoped>
.input-disabled-style:disabled {
  background-color: #f8f6fc !important;
  border: none !important;
  box-shadow: none !important;
}

div.input-disabled-style {
  background-color: #f8f6fc !important;
  border: none !important;
  box-shadow: none !important;
}

div.input-disabled-style input:disabled {
  background-color: transparent !important;
  border: none !important;
  box-shadow: none !important;
}
</style>
