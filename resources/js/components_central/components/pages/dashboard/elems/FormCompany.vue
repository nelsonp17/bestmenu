<script setup lang="ts">
import { computed, onMounted, ref, nextTick } from "vue";
import { InputText, Select, Button } from "primevue";
import { useGeoDataStore } from "@/stores/geoData";
import { useCompanyCentralStore } from "@/stores/central/company";
import * as Yup from "yup";
import { useToastService } from "@/components_central/services/useToastService";
import { useToastHandlerStore } from "@/stores/central/toast_handler";

const errors = ref<Record<string, string[]>>({});
const toastService = useToastService();
const toastHandlerStore = useToastHandlerStore();
const disabledButtonSave = ref(false);

const formData = ref({
  id: "",
  name: "",
  nif: "",
  website: "",
  address: "",
  zip_code: "",
  phone: "",
  cod_country: null,
  cod_state: null,
  city_id: null as number | null,
  email: "",
});

const companyStore = useCompanyCentralStore();
const geoDataStore = useGeoDataStore();
const countries = computed(() => geoDataStore.countries);
const states = ref([]);
const cities = ref([]);
const superCompany = computed(() => companyStore.superCompany as any);

// Refs para los componentes Select de PrimeVue
const countrySelect = ref(null);
const stateSelect = ref(null);
const citySelect = ref(null);

// Funciones de validación personalizadas (puedes moverlas a un archivo aparte si lo prefieres)
function validateNif(value: string) {
  // Ejemplo simple: NIF español (puedes mejorar la lógica)
  return /^[0-9A-Za-z]{8,10}$/.test(value);
}
function validatePhone(value: string) {
  // Ejemplo simple: solo dígitos y longitud mínima
  return /^\d{7,15}$/.test(value);
}
function validateWebsite(value: string) {
  // Permitir URLs válidas
  try {
    new URL(value);
    return true;
  } catch {
    return false;
  }
}

const validationSchema = Yup.object().shape({
  name: Yup.string()
    .nullable()
    .required("El nombre comercial es requerido.")
    .min(1, "Debe tener al menos 1 carácter.")
    .max(80, "No puede superar los 80 caracteres."),
  nif: Yup.string()
    .nullable()
    .required("El NIF es requerido.")
    .test(
      "valid-nif",
      "NIF inválido.",
      (value) => !value || validateNif(value),
    ),
  website: Yup.string()
    .nullable()
    .required("El sitio web es requerido.")
    .test(
      "valid-website",
      "Ingrese una URL válida.",
      (value) => !value || validateWebsite(value),
    ),
  address: Yup.string()
    .nullable()
    .required("La dirección es requerida.")
    .max(100, "No puede superar los 100 caracteres."),
  zip_code: Yup.string()
    .nullable()
    .required("El código postal es requerido.")
    .min(3, "Debe tener al menos 3 caracteres.")
    .max(10, "No puede superar los 10 caracteres."),
  phone: Yup.string()
    .nullable()
    .required("El teléfono es requerido.")
    .test(
      "valid-phone",
      "Teléfono inválido.",
      (value) => !value || validatePhone(value),
    ),
  cod_country: Yup.mixed().nullable().required("El país es requerido."),
  cod_state: Yup.mixed().nullable().required("El estado es requerido."),
  city_id: Yup.mixed().nullable().required("La ciudad es requerida."),
  email: Yup.string()
    .nullable()
    .required("El correo electrónico es requerido.")
    .email("Ingrese un correo electrónico válido."),
});

const changeCountry = async () => {
  const selectedCountry = formData.value.cod_country;
  if (selectedCountry) {
    // Resetear provincia y ciudad cuando cambia el país
    formData.value.cod_state = null;
    formData.value.city_id = null;
    cities.value = [];

    const res = await geoDataStore.fetchStates(selectedCountry);
    // Filtrar y ordenar alfabéticamente las provincias
    states.value = res
      .filter((state: any) => state && state.name && state.name.trim() !== "")
      .sort((a: any, b: any) => a.name.localeCompare(b.name));
  }
};

const changeState = async () => {
  const selectedState = formData.value.cod_state;
  if (selectedState) {
    // Resetear ciudad cuando cambia la provincia
    formData.value.city_id = null;

    const res = await geoDataStore.fetchCities(selectedState);
    // Filtrar y ordenar alfabéticamente las ciudades
    cities.value = res
      .filter((city: any) => city && city.name && city.name.trim() !== "")
      .sort((a: any, b: any) => a.name.localeCompare(b.name));
  } else {
    // Si no hay provincia seleccionada, limpiar ciudades
    cities.value = [];
  }
};

// Limpiar error de campo al editar
function clearFieldError(field: string) {
  if (errors.value[field]) {
    delete errors.value[field];
  }
}

// Funciones para resetear filtros de los Select
const resetCountryFilter = () => {
  if (countrySelect.value) {
    (countrySelect.value as any).filterValue = "";
  }
};

const resetStateFilter = () => {
  if (stateSelect.value) {
    (stateSelect.value as any).filterValue = "";
  }
};

const resetCityFilter = () => {
  if (citySelect.value) {
    (citySelect.value as any).filterValue = "";
  }
};

// Función para validar el formulario usando Yup
async function validateForm() {
  errors.value = {};
  try {
    await validationSchema.validate(formData.value, { abortEarly: false });
    return true;
  } catch (err: any) {
    if (err.inner) {
      err.inner.forEach((error: { path: string | number; message: string }) => {
        if (!errors.value[error.path]) errors.value[error.path] = [];
        errors.value[error.path].push(error.message);
      });
    }
    return false;
  }
}

const resetForm = async () => {
  const company = superCompany.value;
  formData.value = {
    id: company.id,
    name: company.name,
    nif: company.nif,
    website: company.website,
    address: company.address,
    zip_code: company.zip_code,
    phone: company.phone,
    cod_country: company.cod_country,
    cod_state: company.cod_state,
    city_id: company.city_id,
    email: company.email,
  };

  // Cargar estados si hay un país seleccionado
  if (company.cod_country) {
    const statesRes = await geoDataStore.fetchStates(company.cod_country);
    states.value = statesRes
      .filter((state: any) => state && state.name && state.name.trim() !== "")
      .sort((a: any, b: any) => a.name.localeCompare(b.name));
  }

  // Cargar ciudades si hay una provincia seleccionada
  if (company.cod_state) {
    const citiesRes = await geoDataStore.fetchCities(company.cod_state);
    cities.value = citiesRes
      .filter((city: any) => city && city.name && city.name.trim() !== "")
      .sort((a: any, b: any) => a.name.localeCompare(b.name));
  }

  setTimeout(() => {
    disabledButtonSave.value = false;
  }, 1500);
};

const submitForm = async () => {
  let res;

  disabledButtonSave.value = true;

  // Validar formulario antes de enviar
  const isValid = await validateForm();
  if (!isValid) {
    disabledButtonSave.value = false;
    return;
  }

  errors.value = {};
  try {
    await validationSchema.validate(formData.value, { abortEarly: false });

    res = (await companyStore.updateCompany(formData.value, true)) as any;

    if (res?.status === 200 || res?.status === 201) {
      await resetForm();
      document.title = formData.value.name;
    }
  } catch (err: any) {
    if (err.inner) {
      err.inner.forEach((error: { path: string | number; message: string }) => {
        if (!errors.value[error.path]) errors.value[error.path] = [];
        errors.value[error.path].push(error.message);
      });
    } else {
      res = err;
      setTimeout(() => {
        disabledButtonSave.value = false;
      }, 1500);
    }
  } finally {
    toastHandlerStore.handleAlertRes(res);
  }
};

onMounted(async () => {
  toastHandlerStore.toastService = toastService;

  await companyStore.fetchSuperCompany();
  await resetForm();

  // Fetch initial data or perform any setup needed
  if (!countries.value.length) {
    await geoDataStore.fetchCountries("?enable=true");
  }
});
</script>

<template>
  <div class="p-4">
    <h2 class="mb-4 text-2xl font-semibold">Datos Fiscales</h2>
    <form @submit.prevent="submitForm" class="space-y-4">
      <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
        <!-- Nombre fiscal -->
        <div>
          <label
            for="name"
            class="required block text-sm font-medium text-gray-700"
            >Nombre fiscal</label
          >
          <InputText
            id="name"
            v-model="formData.name"
            :class="{ 'p-invalid': errors.name && errors.name.length > 0 }"
            class="mt-1 w-full"
            @input="clearFieldError('name')"
          />
          <small class="p-error block" v-for="msg in errors.name" :key="msg">{{
            msg
          }}</small>
        </div>
        <!-- NIF -->
        <div>
          <label
            for="nif"
            class="required block text-sm font-medium text-gray-700"
            >NIF</label
          >
          <InputText
            id="nif"
            v-model="formData.nif"
            :class="{ 'p-invalid': errors.nif && errors.nif.length > 0 }"
            class="mt-1 w-full"
            @input="clearFieldError('nif')"
          />
          <small class="p-error block" v-for="msg in errors.nif" :key="msg">{{
            msg
          }}</small>
        </div>
        <!-- País -->
        <div>
          <label
            for="country"
            class="required block text-sm font-medium text-gray-700"
            >País</label
          >
          <Select
            ref="countrySelect"
            id="country"
            v-model="formData.cod_country"
            @change="
              changeCountry();
              clearFieldError('cod_country');
            "
            @hide="resetCountryFilter"
            :options="countries"
            option-value="cod_country"
            optionLabel="name_es"
            filter
            :class="{
              'p-invalid': errors.cod_country && errors.cod_country.length > 0,
            }"
            class="db-field-control mt-1 w-full"
          />
          <small
            class="p-error block"
            v-for="msg in errors.cod_country"
            :key="msg"
            >{{ msg }}</small
          >
        </div>
        <!-- Provincia -->
        <div>
          <label
            for="state"
            class="required block text-sm font-medium text-gray-700"
            >Provincia</label
          >
          <Select
            ref="stateSelect"
            id="state"
            filter
            v-model="formData.cod_state"
            @change="
              changeState();
              clearFieldError('cod_state');
            "
            @hide="resetStateFilter"
            :options="states"
            option-value="cod_state"
            optionLabel="name"
            :class="{ 'p-invalid': errors.cod_state && errors.cod_state.length > 0 }"
            class="db-field-control mt-1 w-full"
          />
          <small class="p-error block" v-for="msg in errors.cod_state" :key="msg">{{
            msg
          }}</small>
        </div>
        <!-- Población -->
        <div>
          <label
            for="city"
            class="required block text-sm font-medium text-gray-700"
            >Población</label
          >
          <Select
            ref="citySelect"
            id="city"
            v-model="formData.city_id"
            :options="cities"
            option-value="id"
            optionLabel="name"
            filter
            :class="{ 'p-invalid': errors.city_id && errors.city_id.length > 0 }"
            class="db-field-control mt-1 w-full"
            @change="clearFieldError('city_id')"
            @hide="resetCityFilter"
          />
          <small class="p-error block" v-for="msg in errors.city_id" :key="msg">{{
            msg
          }}</small>
        </div>
        <!-- Dirección -->
        <div>
          <label
            for="address"
            class="required block text-sm font-medium text-gray-700"
            >Dirección</label
          >
          <InputText
            id="address"
            v-model="formData.address"
            :class="{
              'p-invalid': errors.address && errors.address.length > 0,
            }"
            class="mt-1 w-full"
            @input="clearFieldError('address')"
          />
          <small
            class="p-error block"
            v-for="msg in errors.address"
            :key="msg"
            >{{ msg }}</small
          >
        </div>
        <!-- Código Postal -->
        <div>
          <label
            for="zip_code"
            class="required block text-sm font-medium text-gray-700"
            >Código Postal</label
          >
          <InputText
            id="zip_code"
            v-model="formData.zip_code"
            :class="{
              'p-invalid': errors.zip_code && errors.zip_code.length > 0,
            }"
            class="mt-1 w-full"
            @input="clearFieldError('zip_code')"
          />
          <small
            class="p-error block"
            v-for="msg in errors.zip_code"
            :key="msg"
            >{{ msg }}</small
          >
        </div>
        <!-- Teléfono -->
        <div>
          <label
            for="phone"
            class="required block text-sm font-medium text-gray-700"
            >Teléfono</label
          >
          <InputText
            id="phone"
            v-model="formData.phone"
            :class="{ 'p-invalid': errors.phone && errors.phone.length > 0 }"
            class="mt-1 w-full"
            @input="clearFieldError('phone')"
          />
          <small class="p-error block" v-for="msg in errors.phone" :key="msg">{{
            msg
          }}</small>
        </div>
        <!-- Correo electrónico -->
        <div>
          <label
            for="email"
            class="required block text-sm font-medium text-gray-700"
            >Correo electrónico</label
          >
          <InputText
            id="email"
            v-model="formData.email"
            :class="{ 'p-invalid': errors.email && errors.email.length > 0 }"
            class="mt-1 w-full"
            @input="clearFieldError('email')"
          />
          <small class="p-error block" v-for="msg in errors.email" :key="msg">{{
            msg
          }}</small>
        </div>
        <!-- Sitio Web -->
        <div>
          <label
            for="website"
            class="required block text-sm font-medium text-gray-700"
            >Sitio Web</label
          >
          <InputText
            id="website"
            v-model="formData.website"
            :class="{
              'p-invalid': errors.website && errors.website.length > 0,
            }"
            class="mt-1 w-full"
            @input="clearFieldError('website')"
          />
          <small
            class="p-error block"
            v-for="msg in errors.website"
            :key="msg"
            >{{ msg }}</small
          >
        </div>
      </div>
      <Button
        label="Guardar"
        type="submit"
        class="w-full py-2"
        :disabled="disabledButtonSave"
      />
    </form>
  </div>
</template>
