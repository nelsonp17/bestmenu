<script setup>
import { ref, reactive, computed, onMounted, watch } from "vue";
import statusEnum from "../../../../enums/modules/statusEnum";
import LoadingComponent from "../../components/LoadingComponent.vue";
import alertService from "../../../../services/alertService";
import Select from "primevue/select";
import ToggleSwitch from "primevue/toggleswitch";
import {
  useBranchStore,
  useSiteAdministrationStore,
  useLanguageStore,
  useCurrencyStore,
  useBackendGlobalStateStore,
  useFrontendSettingStore,
  useGlobalStateStore,
} from "@/stores";
import { useFrontendLanguageStore } from "@/stores/frontend/frontendLanguage";
import { useI18n } from "vue-i18n";
import i18n from "@/i18n";
import * as yup from "yup";
import {  timezonesList } from "@/utils/timezoneFormatter"
const { t: $t } = useI18n();

const branchStore = useBranchStore();
const siteAdministrationStore = useSiteAdministrationStore();
const languageStore = useLanguageStore();
const currencyStore = useCurrencyStore();
const backendGlobalStateStore = useBackendGlobalStateStore();
const frontendSettingStore = useFrontendSettingStore();
const frontendLanguageStore = useFrontendLanguageStore();
const globalState = useGlobalStateStore();

const loading = reactive({
  isActive: false,
});

const disabledButtonSave = ref(true); // Iniciar como deshabilitado

const estimated_pickup_time = ref([
  { id: 1, name: "10 minutos" },
  { id: 2, name: "20 minutos" },
  { id: 3, name: "30 minutos" },
  { id: 4, name: "40 minutos" },
  { id: 5, name: "50 minutos" },
  { id: 6, name: "60 minutos" },
]);
    // { name: "(UTC-12:00) International Date Line West", value: "Etc/GMT+12" },
    // { name: "(UTC-11:00) Coordinated Universal Time-11", value: "Etc/GMT+11" },
    // { name: "(UTC-10:00) Hawaii", value: "Pacific/Honolulu" },
    // { name: "(UTC-09:00) Alaska", value: "America/Anchorage" },
    // { name: "(UTC-08:00) Pacific Time (US & Canada)", value: "America/Los_Angeles" },
    // { name: "(UTC-07:00) Mountain Time (US & Canada)", value: "America/Denver" },
    // { name: "(UTC-06:00) Central Time (US & Canada)", value: "America/Chicago" },
    // { name: "(UTC-05:00) Eastern Time (US & Canada)", value: "America/New_York" },
    // { name: "(UTC-04:00) Atlantic Time (Canada)", value: "America/Halifax" },
    // { name: "(UTC-03:00) Buenos Aires", value: "America/Argentina/Buenos_Aires" },
    // { name: "(UTC-02:00) Coordinated Universal Time-02", value: "Etc/GMT+2" },
    // { name: "(UTC-01:00) Azores", value: "Atlantic/Azores" },
    // { name: "(UTC+00:00) Greenwich Mean Time : Dublin, Edinburgh, Lisbon, London", value: "Etc/GMT" },
    // { name: "(UTC+01:00) Amsterdam, Berlin, Bern, Rome, Stockholm, Vienna", value: "Europe/Berlin" },
    // { name: "(UTC+02:00) Athens, Bucharest, Istanbul", value: "Europe/Athens" },
    // { name: "(UTC+03:00) Moscow, St. Petersburg, Volgograd", value: "Europe/Moscow" },
    // { name: "(UTC+04:00) Abu Dhabi, Muscat", value: "Asia/Dubai" },
    // { name: "(UTC+05:00) Islamabad, Karachi, Tashkent", value: "Asia/Karachi" },
    // { name: "(UTC+05:30) Chennai, Kolkata, Mumbai, New Delhi", value: "Asia/Kolkata" },
    // { name: "(UTC+06:00) Astana, Dhaka", value: "Asia/Dhaka" },
    // { name: "(UTC+07:00) Bangkok, Hanoi, Jakarta", value: "Asia/Bangkok" },
    // { name: "(UTC+08:00) Beijing, Chongqing, Hong Kong, Urumqi", value: "Asia/Hong_Kong" },
    // { name: "(UTC+09:00) Osaka, Sapporo, Tokyo", value: "Asia/Tokyo" },
    // { name: "(UTC+10:00) Brisbane", value: "Australia/Brisbane" },
    // { name: "(UTC+11:00) Magadan, Solomon Is., New Caledonia", value: "Pacific/Noumea" },
    // { name: "(UTC+12:00) Auckland, Wellington", value: "Pacific/Auckland" },
const timezones = ref([

]);

const form = ref({
  eat_at_table: false,
  local_pickup: false,
  reserve_table: false,
  pay_reservation: false,
  online_payment: false,
  change_language: false, // Assuming this is a boolean toggle
  default_language: null, // Changed from false to null
  default_branch: false,
  default_currency: "",
  reserve_deposit: false,
  deposit_amount: null,
  estimated_pickup_time: estimated_pickup_time.value[2].id, // 30 minutos por defecto (id: 5)
  timezone: "", // Default a UTC
  popup_message_reservation: "",
});

const errors = ref({});

// Validación con Yup
const validationSchema = yup.object({
  popup_message_reservation: yup.string().when("$reserve_table", {
    is: true,
    then: (schema) => schema.required($t("error.required")),
    otherwise: (schema) => schema.optional(),
  }),
  timezone: yup.string().required($t("error.required")),

});


const languages = computed(() => {
  return languageStore.lists;
});

// Computed para idiomas con traducciones
const translatedLanguages = computed(() => {
  return languages.value.map((language) => ({
    ...language,
    translatedName: $t(`button.${language.name}`) || language.name,
  }));
});

// Computed para validar que al menos una opción de servicio esté activa
const serviceValidationError = computed(() => {
  return !form.value.eat_at_table && !form.value.local_pickup;
});

const branch = computed(() => backendGlobalStateStore.branchShow);

// Función para limpiar errores específicos
const clearFieldError = (fieldName) => {
  if (errors.value[fieldName]) {
    delete errors.value[fieldName];
  }
};

// Validar formulario
const validateForm = async () => {
  errors.value = {};

  try {
    // Validar usando Yup con contexto para validación condicional
    await validationSchema.validate(form.value, {
      abortEarly: false,
      context: {
        reserve_table: form.value.reserve_table,
      },
    });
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

onMounted(async () => {
  globalState.isLoading = true;
  timezones.value = timezonesList;
  try {
    loading.isActive = true;

    // Cargar datos básicos primero
    if (languageStore.lists.length === 0) {
      await languageStore.fetchLists({
        order_column: "id",
        order_type: "asc",
        status: statusEnum.ACTIVE,
      });
    }

    await currencyStore.fetchLists({
      order_column: "id",
      order_type: "asc",
      status: statusEnum.ACTIVE,
    });

    // Cargar branches
    await branchStore.fetchLists();

    // Si branch ya está disponible, cargar los datos del sitio
    if (branch.value && branch.value.id) {
      await list();
    }
  } catch (err) {
    console.error(err); // It's good practice to log errors
  } finally {
    loading.isActive = false;
    globalState.isLoading = false;
  }

});

// Watcher para cargar datos cuando branch esté disponible
watch(
  branch,
  (newValue) => {
    if (newValue && newValue.id !== undefined) {
      list();
    }
  },
  { immediate: true },
);

// **NUEVO: Watcher para sincronizar el formulario cuando cambie el store de siteAdministration**
watch(
  () => siteAdministrationStore.lists,
  (newSite) => {
    // Verificar que newSite sea un objeto y no un array vacío
    if (
      newSite &&
      typeof newSite === "object" &&
      !Array.isArray(newSite) &&
      Object.keys(newSite).length > 0
    ) {
      mapSiteDataToForm(newSite);
    }
  },
  { deep: true },
);

// Función helper compartida para mapear datos del site al formulario
function mapSiteDataToForm(data) {
  // Los datos vienen en data.config según el modelo SiteAdmin
  const config = data.config || data;

  form.value = {
    eat_at_table: config.eat_at_table || false,
    local_pickup: config.local_pickup || false,
    reserve_table: config.reserve_table || false,
    pay_reservation: config.pay_reservation || false,
    online_payment: config.online_payment || false,
    change_language: config.change_language || false,
    // Convertir valores falsy (false, 0, "0", null) a null para que los selectores funcionen correctamente
    default_language:
      config.default_language &&
      config.default_language !== 0 &&
      config.default_language !== "0"
        ? config.default_language
        : null,
    default_branch: config.default_branch || false,
    // Convertir valores falsy (false, 0, "0", null) a null para que los selectores funcionen correctamente
    default_currency:
      config.default_currency &&
      config.default_currency !== 0 &&
      config.default_currency !== "0"
        ? config.default_currency
        : null,
    reserve_deposit: config.reserve_deposit || false,
    deposit_amount: config.deposit_amount || null,
    estimated_pickup_time:
      config.estimated_pickup_time || estimated_pickup_time.value[2].id, // 30 minutos por defecto (id: 5)
    timezone: config.timezone,
    popup_message_reservation: config.popup_message_reservation || "",
  };
}

async function list() {
  if (!branch.value || !branch.value.id) return;

  globalState.isLoading = true;
  loading.isActive = true;

  try {
    const res = await siteAdministrationStore.fetchLists(branch.value.id);
    const data = res?.data?.data;
    if (data) {
      mapSiteDataToForm(data);
    }
  } catch (err) {
    console.error(err);
  } finally {
    loading.isActive = false;
    globalState.isLoading = false;
  }
}

async function save() {
  // let res;
  disabledButtonSave.value = true;

  // Validar formulario antes de enviar
  const isValid = await validateForm();
  if (!isValid) {
    disabledButtonSave.value = false;
    return;
  }
  globalState.isLoading = true;
  try {
    // Validación: al menos una opción de servicio debe estar activa
    if (!form.value.eat_at_table && !form.value.local_pickup) {
      globalState.isLoading = false;
      return;
    }

    loading.isActive = true;

    const res = await siteAdministrationStore.save({
      payload: form.value,
      branch: branch.value.id,
    }); // Assuming save
    loading.isActive = false;
    alertService.successFlip(
      res.config.method === "put" ? 1 : 0, // Original logic kept
      $t("menu.site"),
    );
    await list();
    await frontendSettingStore.fetchLists(); // Assuming fetchLists

    // Actualizar el idioma activo si ha cambiado
    if (form.value.default_language) {
      // Obtener el código del idioma seleccionado
      const selectedLanguage = languages.value.find(
        (lang) => lang.id === form.value.default_language,
      );
      if (selectedLanguage && selectedLanguage.code) {
        // Cambiar el idioma activo en i18n
        i18n.global.locale.value = selectedLanguage.code;

        // Opcional: guardar la preferencia del usuario
        localStorage.setItem("user_language", selectedLanguage.code);

        // **NUEVO: Actualizar el frontendLanguage store para sincronizar con BackendNavbar**
        await frontendLanguageStore.fetchShow(form.value.default_language);

        // Recargar los datos del site para que BackendNavbar vea el cambio
        await siteAdministrationStore.fetchLists(branch.value.id);
      }
    }

    errors.value = {};
  } catch (err) {
    loading.isActive = false;
    // errors.value = err?.response?.data?.errors;
    if (!errors.value) {
      // If errors are not in the expected structure
      alertService.error(err);
    }
    // Reactivar el botón en caso de error
    setTimeout(() => {
      disabledButtonSave.value = false;
    }, 1500);
  } finally {
    globalState.isLoading = false;
  }
}
</script>

<template>
  <LoadingComponent :props="loading" />

  <div class="db-card db-tab-div active">
    <div class="db-card-header">
      <h3 class="db-card-title">{{ $t("menu.other_configurations") }}</h3>
    </div>
    <div class="db-card-body">
      <form @submit.prevent="save">
        <div class="form-row">
          <!-- * Activar sucursal -->
          <div class="form-col-12 sm:form-col-12">
            <label class="db-field-title flex items-end">
              {{ $t("label.activate_branch") }}

              <ToggleSwitch class="mx-2" v-model="form.activate_branch" />
            </label>
          </div>

          <!-- Mensaje de error de validación de servicios -->
          <div class="form-col-12" v-if="serviceValidationError">
            <div class="mb-4 rounded-lg border border-red-200 bg-red-50 p-4">
              <div class="flex items-start">
                <i
                  class="fa fa-exclamation-triangle mt-[2px] text-[16px] text-negative"
                ></i>
                <div class="ml-2">
                  <h3 class="text-sm text-negative">
                    {{ $t("error.at_least_one_service_required") }}
                  </h3>
                </div>
              </div>
            </div>
          </div>

          <!-- * Comer en la mesa -->
          <div class="form-col-12 sm:form-col-6">
            <label class="db-field-title flex items-end">
              {{ $t("label.eat_at_table") }}
              <ToggleSwitch class="mx-2" v-model="form.eat_at_table" />
            </label>
          </div>

          <!-- * Recoger en el local -->
          <div class="form-col-12 sm:form-col-6">
            <label class="db-field-title flex items-end">
              {{ $t("label.local_pickup") }}

              <ToggleSwitch class="mx-2" v-model="form.local_pickup" />
            </label>
          </div>

          <!-- Mensaje de error de validación de servicios -->
          <div class="form-col-12" v-if="serviceValidationError">
            <div class="mb-4 rounded-lg border border-red-200 bg-red-50 p-4">
              <div class="flex items-start">
                <i
                  class="fa fa-exclamation-triangle mt-[2px] text-[16px] text-negative"
                ></i>
                <div class="ml-2">
                  <h3 class="text-sm text-negative">
                    {{ $t("error.at_least_one_service_required") }}
                  </h3>
                </div>
              </div>
            </div>
          </div>

          <!-- * Reservar mesa -->
          <div class="form-col-12 sm:form-col-6">
            <label class="db-field-title flex items-end">
              {{ $t("label.reserve_table") }}

              <ToggleSwitch class="mx-2" v-model="form.reserve_table" />
            </label>
          </div>

          <!-- * Cambiar idioma -->
          <div class="form-col-12 sm:form-col-6">
            <label class="db-field-title flex items-end">
              {{ $t("label.change_language") }}
              <ToggleSwitch class="mx-2" v-model="form.change_language" />
            </label>
          </div>

          <!-- * Idioma por defecto -->
          <div class="form-col-12 sm:form-col-6 flex">
            <div></div>
            <label
              for="site_default_language"
              class="db-field-title required mr-4 py-1"
            >
              {{ $t("label.default_language") }}
            </label>
            <div class="mb-px-4 relative bottom-2">
              <Select
                id="site_default_language"
                v-model="form.default_language"
                :options="translatedLanguages"
                optionLabel="translatedName"
                optionValue="id"
                placeholder="--"
                class="db-field-control"
                :class="errors?.default_language ? 'is-invalid' : ''"
                dropdownIcon="pi pi-sort-down-fill"
              />
            </div>

            <small class="db-field-alert" v-if="errors?.default_language">{{
              errors?.default_language[0]
            }}</small>
          </div>

          <!-- Tiempo estimado de recogida -->
          <div v-if="form.local_pickup" class="form-col-12 sm:form-col-6 flex">
            <label
              for="estimated_pickup_time"
              class="db-field-title db-field-title required mr-4 py-1"
            >
              {{ $t("label.estimated_pickup_time") }}
            </label>
            <div class="mb-px-4 relative bottom-2">
              <Select
                id="estimated_pickup_time"
                v-model="form.estimated_pickup_time"
                :options="estimated_pickup_time"
                optionLabel="name"
                optionValue="id"
                placeholder="--"
                class="db-field-control"
                :class="errors?.estimated_pickup_time ? 'is-invalid' : ''"
                dropdownIcon="pi pi-sort-down-fill"
              />
            </div>
            <small
              class="db-field-alert"
              v-if="errors?.estimated_pickup_time"
              >{{ errors?.estimated_pickup_time[0] }}</small
            >
          </div>

          <!-- POP-UP de reservas -->
          <div v-if="form.reserve_table" class="w-full py-2">
            <label
              for="popup_message_reservation"
              class="db-field-title required"
            >
              {{ $t("label.popup_message_reservation") }}
            </label>
            <input
              v-model="form.popup_message_reservation"
              v-bind:class="errors.popup_message_reservation ? 'invalid' : ''"
              id="popup_message_reservation"
              class="db-field-control"
              @input="clearFieldError('popup_message_reservation')"
            />
            <small
              class="db-field-alert"
              v-if="errors.popup_message_reservation"
              >{{ errors.popup_message_reservation[0] }}</small
            >
          </div>

          <!-- * Zona horaria por defecto -->
          <div class="form-col-12">
            <label
              for="default_timezone"
              class="db-field-title required py-1"
            >
              {{ $t("label.default_timezone") }}
            </label>
            <div class="pb-4 relative bottom-2">
              <Select
                id="default_timezone"
                v-model="form.timezone"
                :options="timezones"
                optionLabel="name"
                optionValue="value"
                placeholder="--"
                class="db-field-control"
                :class="errors?.timezone ? 'is-invalid' : ''"
                dropdownIcon="pi pi-sort-down-fill"
              />
            </div>

            <small class="db-field-alert" v-if="errors?.timezone">{{
              errors?.timezone[0]
            }}</small>
          </div>

          <div class="form-col-12">
            <button
              type="submit"
              class="db-btn text-white"
              :class="
                serviceValidationError
                  ? 'cursor-not-allowed bg-gray-400'
                  : 'bg-primary'
              "
              :disabled="serviceValidationError"
            >
              <i class="lab lab-save"></i>
              <span>{{ $t("button.save") }}</span>
            </button>
          </div>
        </div>
      </form>
    </div>
  </div>
</template>

<style scoped>
.toggle {
  margin-left: 20px;
}
</style>
