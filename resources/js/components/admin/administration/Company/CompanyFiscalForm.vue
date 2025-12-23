<script setup>
import { ref, reactive, computed, onMounted, watch, nextTick } from "vue";
import { useI18n } from "vue-i18n";
import alertService from "../../../../services/alertService";
import {
  useGeoDataStore,
  useCountryCodeStore,
  useCompanyStore,
  useFrontendLanguageStore,
} from "@/stores";
import { useGeoDataFrontendStore } from "@/stores/frontend/geoDataFrontend.js";
import LoadingComponent from "../../components/LoadingComponent.vue";
import appService from "../../../../services/appService";
import {
  validateNif,
  validatePhone,
  valideWebsite,
} from "../../../../tools/validated.js";
import Select from "primevue/select";
import * as yup from "yup";
import { useToastServiceTenant } from "@/services/useToastServiceTenant";
import { useToastHandlerTenantStore } from "@/stores/tenant/toast_handler";

const { t: $t } = useI18n();

const geoDataStore = useGeoDataFrontendStore();
const countryCodeStore = useCountryCodeStore();
const companyStore = useCompanyStore();
const frontendLanguageStore = useFrontendLanguageStore();
const toastService = useToastServiceTenant();
const toastHandlerTenantStore = useToastHandlerTenantStore();

const loading = reactive({
  isActive: false,
});
const company_id = ref("");
const form = reactive({
  id: "",
  name: "",
  website: "",
  email: "",
  phone: "",
  cod_country: null,
  cod_state: null,
  city_id: null,
  zip_code: "",
  address: "",
  nif: "",
});

// Referencias para los selectores PrimeVue
const countrySelect = ref(null);
const stateSelect = ref(null);
const citySelect = ref(null);

// Validación con Yup
const validationSchema = yup.object({
  name: yup
    .string()
    .nullable()
    .required($t("error.required"))
    .transform((value) => (value === "" ? null : value))
    .min(1, $t("error.min_length", { min: 1 }))
    .max(80, $t("error.max_length", { max: 80 })),

  email: yup
    .string()
    .nullable()
    .required($t("error.required"))
    .transform((value) => (value === "" ? null : value))
    .email($t("error.email")),

  nif: yup
    .string()
    .nullable()
    .required($t("error.required"))
    .transform((value) => (value === "" ? null : value))
    .test({
      name: "valid-nif",
      message: $t("error.nif"),
      test: function (value) {
        return !value || validateNif(value);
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
        return !value || validatePhone(value);
      },
    }),

  website: yup
    .string()
    .nullable(),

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

  address: yup
    .string()
    .nullable()
    .required($t("error.required"))
    .transform((value) => (value === "" ? null : value))
    .max(100, $t("error.max_length", { max: 100 })),
});

const errors = ref({});

const countries = ref([]);
const states = ref([]);
const cities = ref([]);

// const countryCodes = computed(() => countryCodeStore.list);
const language = computed(() => frontendLanguageStore.show); // Assuming 'show' is a getter/state in Pinia store
const noResultsFound = computed(() => $t("label.no_results_found"));

const countryLabel = computed(() => {
  if (language.value && language.value.code) {
    return `name_${language.value.code}`;
  }
  return `name_es`;
});

// Funciones para resetear filtros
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

// Función para limpiar errores específicos
const clearFieldError = (fieldName) => {
  if (errors.value[fieldName]) {
    delete errors.value[fieldName];
  }
};

const getStateByCountry = async (cod_country) => {
  if (!cod_country) {
    states.value = [];
    cities.value = [];
    form.cod_state = "";
    form.city_id = "";
    return;
  }

  try {
    loading.isActive = true;

    // const res = await geoDataStore.fetchStates(cod_country);
    const res = await geoDataStore.statesGraphql(cod_country);

    states.value = res
      .filter((state) => state && state.name && state.name.trim() !== "")
      .sort((a, b) => a.name.localeCompare(b.name));
    if (res.length === 0) {
      alertService.warning($t("error.empty_state"));
    }
  } catch (err) {
    console.error("Error fetching states:", err);
    alertService.error(err.message || $t("error.fetch_states_failed"));
  } finally {
    loading.isActive = false;
  }
};

const getCitiesByState = async (id_state) => {
  if (!id_state) {
    cities.value = [];
    form.city_id = "";
    return;
  }
  cities.value = [];
  try {
    loading.isActive = true;
    // Assuming geoDataStore has a method like fetchCities(id_state)
    // const res = await geoDataStore.fetchCities(id_state);
    const res = await geoDataStore.citiesGraphql(id_state);

    cities.value = res
      .filter((city) => city && city.name && city.name.trim() !== "")
      .sort((a, b) => a.name.localeCompare(b.name));
    if (res.length === 0) {
      alertService.warning($t("error.empty_city"));
    }
  } catch (err) {
    console.error("Error fetching cities:", err);
    alertService.error(err.message || $t("error.fetch_cities_failed"));
  } finally {
    loading.isActive = false;
  }
};

const handleChangeCountry = async () => {
  await getStateByCountry(form.cod_country);
};

const handleChangeState = async () => {
  await getCitiesByState(form.cod_state);
};

const phoneNumber = (e) => {
  return appService.phoneNumber(e);
};

// Validar formulario
const validateForm = async () => {
  errors.value = {};

  try {
    // Validar usando Yup
    await validationSchema.validate(form, { abortEarly: false });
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

// Inicializar variables para control del botón
const disabledButtonSave = ref(true); // Iniciar como deshabilitado
const originalForm = ref({});
const hasChanges = ref(false);

// Computed para determinar si el formulario ha cambiado
const isFormUnchanged = computed(() => {
  if (!originalForm.value || Object.keys(originalForm.value).length === 0) {
    return true; // Si no hay formulario original, mantener deshabilitado
  }

  // Comparar cada campo
  const current = form;
  const original = originalForm.value;

  // Verificar campos simples
  const fieldsToCompare = [
    "name",
    "email",
    "phone",
    "website",
    "address",
    "cod_country",
    "cod_state",
    "city_id",
    "zip_code",
    "nif",
  ];

  // Verificar campos simples
  for (const field of fieldsToCompare) {
    if (current[field] !== original[field]) {
      return false; // Hay cambios
    }
  }

  return true; // No hay cambios
});

// Watcher para detectar cambios en el formulario
watch(
  () => ({ ...form }),
  () => {
    if (originalForm.value && Object.keys(originalForm.value).length > 0) {
      hasChanges.value = !isFormUnchanged.value;
      disabledButtonSave.value = isFormUnchanged.value;
    }
  },
  { deep: true }
);

// Función para guardar el estado original del formulario
const setOriginalForm = () => {
  // Crear una copia del formulario actual
  originalForm.value = {
    name: form.name,
    email: form.email,
    phone: form.phone,
    website: form.website,
    address: form.address,
    cod_country: form.cod_country,
    cod_state: form.cod_state,
    city_id: form.city_id,
    zip_code: form.zip_code,
    nif: form.nif,
  };
  // Asegurarse de que el botón esté deshabilitado inicialmente
  disabledButtonSave.value = true;
};

function defaultFormState() {
  hasChanges.value = false;
  originalForm.value = {};
  disabledButtonSave.value = true; // Asegurarse de que esté deshabilitado
}

const save = async () => {
  let res;
  disabledButtonSave.value = true;

  // Validar formulario antes de enviar
  const isValid = await validateForm();
  if (!isValid) {
    disabledButtonSave.value = false;
    return;
  }

  // Si no hay cambios, no hacer nada
  if (isFormUnchanged.value) {
    return;
  }

  const payload = { ...form };

  // Convertir city_id de vuelta a número para el backend
  if (payload.city_id) {
    payload.city_id = parseInt(payload.city_id);
  }

  payload.current = true; // actualizar en tabla section

  try {
    loading.isActive = true;
    errors.value = {};

    // Asegurarse de que company_id sea válido
    const id = company_id.value;
    if (!id || id === "") {
      throw new Error("ID de empresa inválido");
    }

    // Usar el store para actualizar la compañía
    // toast.info($t("message.loading_data_please_wait"));
    const response = await companyStore.update(id, payload);

    if (response && response.errors) {
      errors.value = response.errors;
      return;
    }

    // Actualizar el estado original después de guardar
    setOriginalForm();
    alertService.successFlip($t("menu.company"));
  } catch (err) {
    console.error("Error completo:", err);
    if (err.response) {
      console.error("Detalles del error:", {
        status: err.response.status,
        statusText: err.response.statusText,
        data: err.response.data,
      });
      if (err.response.data && err.response.data.errors) {
        errors.value = err.response.data.errors;
      } else if (err.response.data && err.response.data.message) {
        alertService.error(err.response.data.message);
      }
    } else if (err.errors) {
      errors.value = err.errors;
    } else {
      alertService.error(
        err.message || "An unexpected error occurred while saving.",
      );
    }

    // Reactivar el botón en caso de error
    setTimeout(() => {
      disabledButtonSave.value = false;
    }, 1500);
  } finally {
    loading.isActive = false;
    if (res) {
      toastHandlerTenantStore.handleAlertRes(res);
    }
  }
};

onMounted(async () => {
  defaultFormState(); // Asegura que el botón esté deshabilitado al inicio
  toastHandlerTenantStore.toastServiceTenant = toastService;

  try {
    loading.isActive = true;
    // countries.value = await countryCodeStore.fetchLists("?enable=true");

    const companyRes = await companyStore.company();
    const companyList = companyRes.data.data;

    if (!companyList.id) {
      console.warn("Company data is not an array or is empty.");
      loading.isActive = false;
      return;
    }

    form.id = companyList.id;
    form.name = companyList.name;
    form.email = companyList.email;
    form.phone = companyList.phone;
    form.website = companyList.website;
    form.zip_code = companyList.zip_code;
    form.address = companyList.address;
    form.nif = companyList.nif;
    form.cod_country = companyList.cod_country;
    form.cod_state = companyList.cod_state;
    form.city_id = companyList.city_id;

    company_id.value = companyList.id;

    if (companyList.select) {
      states.value = companyList.select.states || [];
      cities.value = companyList.select.cities || [];
      countries.value = companyList.select.country || [];
    }

    // cities.value = companyList.select.cities
    //   .filter((city) => city && city.name && city.name.trim() !== "")
    //   .sort((a, b) => a.name.localeCompare(b.name));

    // Set country and fetch states
    // if (companyList.cod_country) {
    //   form.cod_country = companyList.cod_country;
      // await getStateByCountry(companyList.cod_country);
    // }

    // // Set state and fetch cities
    // if (companyList.cod_state) {
    //   form.cod_state = companyList.cod_state;
    //   await getCitiesByState(companyList.cod_state);
    // }

    // // Set city after cities have been loaded
    // if (companyList.city_id) {
    //   // Usar nextTick para asegurar que las ciudades estén disponibles
    //   await nextTick();

    //   // Convertir city_id a string para que coincida con los IDs de GraphQL
    //   const cityIdString = String(companyList.city_id);
    //   form.city_id = cityIdString;
    // }

    // Guardar el estado original del formulario después de cargar los datos
    setOriginalForm();
    hasChanges.value = false; // Asegura que el botón siga deshabilitado tras la carga
  } catch (err) {
    console.error("Error in onMounted:", err);
    alertService.error(err.message || "Failed to load company data.");
  } finally {
    loading.isActive = false; // Ensure loading is false at the end
  }
});
</script>

<template>
  <LoadingComponent :props="loading" />
  <form @submit.prevent="save">
    <div class="flex flex-col">
      <div class="flex gap-4 py-2">
        <!-- name -->
        <div class="w-full sm:w-1/2">
          <label for="name" class="db-field-title required">
            <!-- {{ $t("menu.trade_name") }} -->
            Nombre fiscal
          </label>
          <input
            v-model="form.name"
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
        <!-- nif -->
        <div class="w-full sm:w-1/2">
          <label for="nif" class="db-field-title required">
            {{ $t("label.nif") }}</label
          >
          <input
            v-model="form.nif"
            v-bind:class="errors.nif ? 'invalid' : ''"
            type="text"
            id="nif"
            class="db-field-control"
            @input="clearFieldError('nif')"
          />
          <small class="db-field-alert" v-if="errors.nif">{{
            errors.nif[0]
          }}</small>
        </div>
      </div>

      <!-- address -->
      <div class="w-full py-2">
        <label for="address" class="db-field-title required">
          {{ $t("label.address") }}
        </label>
        <input
          v-model="form.address"
          v-bind:class="errors.address ? 'invalid' : ''"
          id="address"
          class="db-field-control"
          @input="clearFieldError('address')"
        />
        <small class="db-field-alert" v-if="errors.address">{{
          errors.address[0]
        }}</small>
      </div>

      <div class="flex gap-4 py-2">
        <!-- country -->
        <div class="w-full sm:w-1/2">
          <label for="cod_country" class="db-field-title required">
            {{ $t("label.country") }}
          </label>
          <Select
            ref="countrySelect"
            :options="countries"
            :optionLabel="countryLabel"
            optionValue="cod_country"
            v-model="form.cod_country"
            filter
            :emptyFilterMessage="noResultsFound"
            class="db-field-control"
            v-bind:class="errors.cod_country ? 'invalid' : ''"
            placeholder="--"
            dropdownIcon="pi pi-sort-down-fill"
            @change="handleChangeCountry"
            @hide="resetCountryFilter"
            @input="clearFieldError('cod_country')"
            :disabled="true"
          />
          <small class="db-field-alert" v-if="errors.cod_country">{{
            errors.cod_country[0]
          }}</small>
        </div>
        <!-- province -->
        <div class="w-full sm:w-1/2">
          <label for="cod_state" class="db-field-title required">
            {{ $t("label.province") }}
          </label>
          <Select
            ref="stateSelect"
            :disabled="states.length === 0"
            :options="states"
            class="db-field-control"
            filter
            :emptyFilterMessage="noResultsFound"
            v-bind:class="errors.cod_state ? 'invalid' : ''"
            optionLabel="name"
            optionValue="codigo_state"
            v-model="form.cod_state"
            placeholder="--"
            dropdownIcon="pi pi-sort-down-fill"
            @change="handleChangeState"
            @hide="resetStateFilter"
            @input="clearFieldError('cod_state')"
          />
          <small class="db-field-alert" v-if="errors.cod_state">{{
            errors.cod_state[0]
          }}</small>
        </div>
      </div>

      <div class="flex gap-4 py-2">
        <!-- population -->
        <div class="w-full sm:w-1/2">
          <label for="city" class="db-field-title required">
            {{ $t("label.population") }}
          </label>
          <Select
            ref="citySelect"
            id="city_id"
            :disabled="cities.length === 0"
            v-model="form.city_id"
            :options="cities"
            filter
            :emptyFilterMessage="noResultsFound"
            optionLabel="name"
            optionValue="id"
            placeholder="--"
            class="db-field-control"
            v-bind:class="errors.city_id ? 'invalid' : ''"
            dropdownIcon="pi pi-sort-down-fill"
            @input="clearFieldError('city_id')"
            @hide="resetCityFilter"
          />
          <small class="db-field-alert" v-if="errors.city_id">{{
            errors.city_id[0]
          }}</small>
        </div>
        <!-- zip_code -->
        <div class="w-full sm:w-1/2">
          <label for="zip_code" class="db-field-title required">
            {{ $t("label.zip_code") }}</label
          >
          <input
            v-model="form.zip_code"
            v-bind:class="errors.zip_code ? 'invalid' : ''"
            type="text"
            id="zip_code"
            name="zip_code"
            class="db-field-control"
            @input="clearFieldError('zip_code')"
          />
          <small class="db-field-alert" v-if="errors.zip_code">{{
            errors.zip_code[0]
          }}</small>
        </div>
      </div>

      <div class="flex gap-4 py-2">
        <!-- phone -->
        <div class="w-full sm:w-1/2">
          <label for="phone" class="db-field-title required">
            {{ $t("label.phone") }}
          </label>
          <input
            v-on:keypress="phoneNumber($event)"
            v-model="form.phone"
            v-bind:class="errors.phone ? 'invalid' : ''"
            type="text"
            id="phone"
            class="db-field-control"
            @input="clearFieldError('phone')"
          />
          <small class="db-field-alert" v-if="errors.phone">{{
            errors.phone[0]
          }}</small>
        </div>
        <!-- email -->
        <div class="w-full sm:w-1/2">
          <label for="email" class="db-field-title required">
            {{ $t("label.email") }}
          </label>
          <input
            v-model="form.email"
            v-bind:class="errors.email ? 'invalid' : ''"
            type="text"
            id="email"
            class="db-field-control"
            @input="clearFieldError('email')"
          />
          <small class="db-field-alert" v-if="errors.email">{{
            errors.email[0]
          }}</small>
        </div>
      </div>

      <!-- button -->
      <div class="w-full py-2">
        <button
          type="submit"
          class="db-btn py-2 text-white"
          :class="
            isFormUnchanged
              ? 'cursor-not-allowed bg-gray-400'
              : 'bg-primary'
          "
          :disabled="disabledButtonSave || isFormUnchanged"
          :title="
            isFormUnchanged
              ? $t('message.no_changes_to_save')
              : ''
          "
        >
          <i class="lab lab-save"></i>
          <span>
            {{
              isFormUnchanged
                ? $t("label.no_changes")
                : $t("button.save")
            }}
          </span>
        </button>
      </div>
      <!-- / button -->
    </div>
  </form>
</template>
