<script setup>
import SmSidebarModalCreateComponent from "../components/buttons/SmSidebarModalCreateComponent.vue";
import statusEnum from "../../../enums/modules/statusEnum";
import appService from "../../../services/appService";
import Select from "primevue/select";
import { ref, reactive, computed, onMounted, toRefs, watch } from "vue";
import {
  useEmployeeStore,
  useBranchStore,
  useDefaultAccessStore,
  useRoleStore,
  useCompanyStore,
  useCountryCodeStore,
} from "@/stores";
import { useI18n } from "vue-i18n";
import { useToastServiceTenant } from "@/services/useToastServiceTenant";
import { useToastHandlerTenantStore } from "@/stores/tenant/toast_handler";
import { useToast } from "vue-toastification";
import * as yup from "yup";
import { getCountriesWithCodes } from "@/utils/countryHelper";

const { t: $t } = useI18n();

const props = defineProps(["props"]);

// Crear un objeto local reactivo que referencia las props
const { props: employeeProps } = toRefs(props);
const form = computed(() => employeeProps.value.form);

const branchStore = useBranchStore();
const countryCodeStore = useCountryCodeStore();
const companyStore = useCompanyStore();
const employeeStore = useEmployeeStore();
const roleStore = useRoleStore();
const defaultAccessStore = useDefaultAccessStore();
const toastService = useToastServiceTenant();
const toastHandlerTenantStore = useToastHandlerTenantStore();
const toast = useToast();

const disabledButtonSave = ref(false);
const showPassword = ref(false);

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
const noResultsFound = ref("No se encontraron resultados");
// Estado para detectar cambios
const originalForm = ref({});
const hasChanges = ref(false);

// Computed para obtener la sucursal actual
const currentBranchData = computed(() => {
  console.log("currentBranchData", branchStore.show);
  return branchStore.show;
});

// Computed para obtener la sucursal actual
const currentBranchId = computed(() => {
  console.log("defaultAccessStore.show", defaultAccessStore.show);
  return defaultAccessStore.show?.branch_id || null;
});

const addButton = computed(() => {
  return {
    title: $t("button.add_user"),
  };
});

const roles = computed(() => roleStore.lists);

// Computed para roles con traducciones
const translatedRoles = computed(() => {
  return roles.value.map((role) => ({
    ...role,
    name: $t(`roles.${role.name}`, role.name),
  }));
});

const branches = computed(() => branchStore.lists);

// Computed para determinar si el botón debe estar deshabilitado
const isFormUnchanged = computed(() => {
  if (!originalForm.value || Object.keys(originalForm.value).length === 0) {
    return false; // Si no hay formulario original, no está deshabilitado
  }

  const current = form.value;
  const original = originalForm.value;

  // Comparar cada campo
  const fieldsToCompare = [
    "name",
    "email",
    "phone",
    "password",
    "branch_id",
    "status",
    "role_id",
    "country_code",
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
  () => form.value,
  () => {
    hasChanges.value = !isFormUnchanged.value;
  },
  { deep: true },
);

const phoneNumber = (e) => {
  return appService.phoneNumber(e);
};

const clearFieldError = (fieldName) => {
  if (errors.value[fieldName]) {
    delete errors.value[fieldName];
  }
};

const togglePasswordVisibility = () => {
  showPassword.value = !showPassword.value;
};

// Schema de validación con Yup
const validationSchema = yup.object({
  name: yup
    .string()
    .nullable()
    .required($t("error.required"))
    .transform((value) => (value === "" ? null : value)),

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

  password: yup
    .string()
    .nullable()
    .transform((value) => (value === "" ? null : value))
    .required($t("error.required"))
    .test({
      name: "password-min-length",
      message: $t("error.password_min_length"),
      test: function (value) {
        return value && value.length >= 6;
      },
    }),

  role_id: yup
    .mixed()
    .nullable()
    .required($t("error.required"))
    .test({
      name: "is-selected",
      message: $t("error.required"),
      test: function (value) {
        return value !== null && value !== undefined && value !== "";
      },
    }),

  branch_id: yup
    .mixed()
    .nullable()
    .required($t("error.required"))
    .test({
      name: "is-selected",
      message: $t("error.required"),
      test: function (value) {
        return value !== null && value !== undefined && value !== "";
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
        return !value || value.length >= 7;
      },
    }),

  status: yup.mixed().nullable().required($t("error.required")),
});

const validateForm = async () => {
  errors.value = {};

  try {
    // Preparar datos para validación
    const dataToValidate = {
      name: form.value.name,
      email: form.value.email,
      password: form.value.password,
      role_id: form.value.role_id,
      branch_id: form.value.branch_id,
      phone: form.value.phone,
      status: form.value.status,
    };

    // Validar usando Yup
    await validationSchema.validate(dataToValidate, { abortEarly: false });

    // Retorna true si no hay errores
    return Object.keys(errors.value).length === 0;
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
    name: form.value.name,
    email: form.value.email,
    phone: form.value.phone,
    password: form.value.password,
    branch_id: form.value.branch_id,
    status: form.value.status,
    role_id: form.value.role_id,
    country_code: form.value.country_code,
  };
};

const reset = () => {
  appService.sideDrawerHide();
  employeeStore.reset();
  errors.value = {};

  // Limpiar las propiedades del formulario una por una
  form.value.name = "";
  form.value.email = "";
  form.value.phone = "";
  form.value.password = "";
  form.value.branch_id = currentBranchId.value;
  form.value.status = statusEnum.ACTIVE;
  form.value.role_id = null;
  form.value.country_code = country_code.value;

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

  // Si no hay cambios, no hacer nada
  if (
    originalForm.value &&
    Object.keys(originalForm.value).length > 0 &&
    isFormUnchanged.value
  ) {
    return;
  }

  try {
    toast.info($t("message.loading_data_please_wait"));

    // Crear un objeto directo con los datos del formulario (sin pasar por props)
    const formData = {
      name: form.value.name,
      email: form.value.email,
      country_code: form.value.country_code,
      phone: form.value.phone || "",
      password: form.value.password,
      branch_id: form.value.branch_id,
      status: form.value.status,
      role_id: Number(form.value.role_id),
    };

    // Si no hay teléfono, no enviar country_code
    if (!formData.phone || formData.phone === "") {
      delete formData.country_code;
    }

    // Pasar el objeto formData directamente como form
    res = await employeeStore.save({
      form: formData,
      search: employeeProps.value.search,
    });

    // Si llegamos aquí, la operación fue exitosa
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

onMounted(async () => {
  toastHandlerTenantStore.toastServiceTenant = toastService;

  countries.value = getCountriesWithCodes();
  if (!defaultAccessStore.show?.country_code) {
    defaultAccessStore.show.country_code = "+34";
  }

  country_code.value = defaultAccessStore.show.country_code;

  // Asegurar que defaultAccess esté cargado
  await defaultAccessStore.fetchAccessData();

  // Inicializar branch_id con la sucursal actual
  form.value.branch_id = currentBranchId.value;

  // Obtener los datos de branches primero
  await branchStore.fetchLists({
    order_column: "id",
    order_type: "asc",
    status: statusEnum.ACTIVE,
  });

  const companyRes = await companyStore.companyInstance();
  const res = await countryCodeStore.adminCodeShow(companyRes?.country?.iso3);

  // Siempre actualizar las variables locales para la visualización
  country_code.value = form.value.country_code || res?.data?.data?.calling_code;
  flag.value = res?.data?.data?.flag;

  // Guardar el estado original del formulario después de inicializar todos los valores
  setOriginalForm();
});
</script>

<template>
  <SmSidebarModalCreateComponent :props="addButton" />

  <div id="sidebar" class="drawer">
    <div class="drawer-header">
      <h3 class="drawer-title">{{ $t("menu.employees") }}</h3>
      <button class="fa-solid fa-xmark close-btn" @click="reset"></button>
    </div>
    <div class="drawer-body">
      <form @submit.prevent="save">
        <div class="form-row">
          <div class="form-col-12 sm:form-col-6">
            <label for="name" class="db-field-title required">{{
              $t("label.name")
            }}</label>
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

          <!-- * Phone -->
          <div class="form-col-12 sm:form-col-6">
            <label class="db-field-title">{{
              $t("label.phone")
            }}</label>
            <div
              class="db-field-control relative m-0 flex items-center gap-1 p-0"
              :class="[errors.phone ? 'invalid' : '']"
            >
              <Select
                v-model="props.props.form.country_code"
                class="!border-none !bg-transparent"
                :options="countries"
                optionLabel="code"
                optionValue="code"
                placeholder="--"
                dropdownIcon="pi pi-sort-down-fill"
                filter
                :filterFields="['code', 'name']"
                :emptyFilterMessage="noResultsFound"
              >
                <template #value="slotProps">
                  <span v-if="slotProps.value" class="">{{
                    slotProps.value
                  }}</span>
                  <span v-else>--</span>
                </template>
                <template #option="slotProps">
                  <div>
                    {{ slotProps.option.code }} {{ slotProps.option.name }}
                  </div>
                </template>
              </Select>
              <input
                v-on:keypress="phoneNumber($event)"
                :class="[
                  errors.phone ? 'invalid' : '',
                ]"
                type="text"
                name="phone"
                v-model="props.props.form.phone"
                maxlength="12"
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

          <!-- * Contraseña -->
          <div class="form-col-12 sm:form-col-6">
            <label for="password" class="db-field-title required">{{
              $t("label.password")
            }}</label>
            <div class="relative">
              <input
                v-model="form.password"
                v-bind:class="errors.password ? 'invalid' : ''"
                :type="showPassword ? 'text' : 'password'"
                id="password"
                class="db-field-control pr-10"
                autocomplete="off"
                @input="clearFieldError('password')"
                placeholder="Mínimo 6 caracteres"
              />
              <button
                type="button"
                @click="togglePasswordVisibility"
                class="absolute inset-y-0 right-0 flex items-center pr-3 text-gray-400 hover:text-gray-600"
              >
                <i
                  :class="showPassword ? 'lab lab-close' : 'lab lab-view'"
                  class="lab-font-size-16"
                ></i>
              </button>
            </div>
            <small class="db-field-alert" v-if="errors.password">{{
              errors.password[0]
            }}</small>
          </div>

          <!-- * Rol -->
          <div class="form-col-12 sm:form-col-6">
            <label for="role_id" class="db-field-title required">
              {{ $t("label.role") }}
            </label>

            <Select
              class="db-field-control"
              id="role_id"
              v-bind:class="errors.role_id ? 'invalid' : ''"
              v-model="form.role_id"
              :options="translatedRoles"
              optionLabel="name"
              optionValue="id"
              placeholder="--"
              dropdownIcon="pi pi-sort-down-fill"
              @change="clearFieldError('role_id')"
            />
            <small class="db-field-alert" v-if="errors.role_id">{{
              errors.role_id[0]
            }}</small>
          </div>

          <!-- * Sucursal/Local -->
          <div class="form-col-12 sm:form-col-6">
            <label for="branch_id" class="db-field-title required">{{
              $t("label.branch")
            }}</label>
            <Select
              class="db-field-control"
              id="branch_id"
              v-bind:class="errors.branch_id ? 'invalid' : ''"
              v-model="form.branch_id"
              :options="branches"
              optionLabel="name"
              optionValue="id"
              placeholder="--"
              dropdownIcon="pi pi-sort-down-fill"
              @change="clearFieldError('branch_id')"
              :disabled="currentBranchData.is_main !== true"
            />
            <small class="db-field-alert" v-if="errors.branch_id">{{
              errors.branch_id[0]
            }}</small>
          </div>

          <div class="form-col-12 sm:form-col-6">
            <label class="db-field-title required" for="active">{{
              $t("label.status")
            }}</label>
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
          </div>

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
                :disabled="
                  disabledButtonSave ||
                  (isFormUnchanged &&
                    originalForm &&
                    Object.keys(originalForm).length > 0)
                "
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
</template>

<style scoped>
/* Label de codigo de teléfono */
:deep(.p-select-label) {
  @apply !pr-0;
}
</style>
