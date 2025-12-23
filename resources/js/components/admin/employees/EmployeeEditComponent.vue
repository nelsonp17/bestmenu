<script setup>
import { ref, reactive, computed, onMounted, watch } from "vue";
import statusEnum from "../../../enums/modules/statusEnum";
import {
  useEmployeeStore,
  useBranchStore,
  useRoleStore,
  useToastHandlerTenantStore,
  useCountryCodeStore,
  useCompanyStore,
} from "@/stores";
import { useI18n } from "vue-i18n";
import Select from "primevue/select";
import LoadingComponent from "../components/LoadingComponent.vue";
import { useToastServiceTenant } from "@/services/useToastServiceTenant";
import * as yup from "yup";
import appService from "../../../services/appService";
import { useDefaultAccessStore } from "../../../stores/defaultAccess";
import { getCountriesWithCodes } from "@/utils/countryHelper";

// Inicialización de i18n
const { t: $t } = useI18n();

// * Toast Service
const toastService = useToastServiceTenant();
const toastHandlerTenantStore = useToastHandlerTenantStore();

// * Store
const employeeStore = useEmployeeStore();
const branchStore = useBranchStore();
const roleStore = useRoleStore();
const countryCodeStore = useCountryCodeStore();
const companyStore = useCompanyStore();
const defaultAccessStore = useDefaultAccessStore();

const props = defineProps({
  employee: Object,
});

const countries = ref([]);
const noResultsFound = ref("No se encontraron resultados");

// Schema de validación con Yup
const validationSchema = yup.object({
  name: yup
    .string()
    .required($t("error.required"))
    .trim()
    .min(1, $t("error.required")),

  email: yup
    .string()
    .required($t("error.required"))
    .trim()
    .email($t("error.email")),

  role_id: yup
    .mixed()
    .required($t("error.required"))
    .test("is-selected", $t("error.required"), function (value) {
      return value !== null && value !== undefined && value !== "" && value > 0;
    }),

  branch_id: yup
    .mixed()
    .required($t("error.required"))
    .test("is-selected", $t("error.required"), function (value) {
      return value !== null && value !== undefined && value !== "";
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
});

// * Data
const isDisabled = ref(true);
const disabledButtonSave = ref(false);
const errors = ref({});
const formEmployee = ref({});
const originalForm = ref(null);
const hasChanges = ref(false);

// Estado reactivo
const loading = reactive({
  isActive: false,
});

const currentBranchData = computed(() => {
  return branchStore.show;
});

// Computed para obtener la sucursal actual
// const currentBranchId = computed(() => {
//   return defaultAccessStore.show?.branch_id || null;
// });

// Verificar si el employee existe y tiene las propiedades necesarias
const employeeExists = computed(() => {
  return props.employee && typeof props.employee === "object";
});

// Observa cambios en props.employee y actualiza formEmployee
watch(
  () => props.employee,
  (newVal) => {
    if (newVal && Object.keys(newVal).length > 0) {
      formEmployee.value = { ...newVal };

      // branch_id es UUID, mantenerlo como string
      if (newVal.branch_id) {
        formEmployee.value.branch_id = newVal.branch_id;
      }

      // role_id es numérico, convertir a número
      if (newVal.role_id) {
        formEmployee.value.role_id = Number(newVal.role_id);
      }
    }
  },
  { immediate: true },
);

// Añadir las variables para el código de país y la bandera
const flag = ref("");
const country_code = ref("");

onMounted(async () => {
  toastHandlerTenantStore.toastServiceTenant = toastService;

  // Inicializar la lista de países
  countries.value = getCountriesWithCodes();

  await branchStore.fetchLists({
    order_column: "id",
    order_type: "asc",
    status: statusEnum.ACTIVE,
  });

  await roleStore.fetchLists({
    order_column: "id",
    order_type: "asc",
    excepts: "1",
  });

  // Obtener el código de país
  const companyRes = await companyStore.companyInstance();
  const res = await countryCodeStore.adminCodeShow(companyRes?.country?.iso3);

  // Actualizar las variables locales para la visualización
  country_code.value =
    formEmployee.value.country_code || res?.data?.data?.calling_code;
  flag.value = res?.data?.data?.flag;

  // Si el componente se desmonta durante estas operaciones asíncronas, no continuar
  if (!employeeExists.value) return;

  // Asegurar que branch_id esté correctamente asignado después de cargar las listas
  if (props.employee.branch_id) {
    formEmployee.value.branch_id = props.employee.branch_id; // Mantener como UUID
  }

  if (props.employee.role_id) {
    formEmployee.value.role_id = Number(props.employee.role_id);
  }

  // Asegurar que country_code esté inicializado en formEmployee
  if (!formEmployee.value.country_code && country_code.value) {
    formEmployee.value.country_code = country_code.value;
  }
});

const allRoles = computed(() => roleStore.lists);

const translatedRoles = computed(() => {
  return allRoles.value.map((role) => ({
    ...role,
    name: $t(`roles.${role.name}`, role.name),
  }));
});

const allBranches = computed(() => branchStore.lists);

const enums = reactive({
  statusEnum: statusEnum,
  statusEnumArray: {
    [statusEnum.ACTIVE]: "active",
    [statusEnum.INACTIVE]: "inactive",
  },
});

// Función para comparar el formulario actual con el original
const compareForms = () => {
  if (!originalForm.value || !employeeExists.value) return false;

  const currentForm = {
    name: formEmployee.value.name,
    email: formEmployee.value.email,
    country_code: formEmployee.value.country_code,
    phone: formEmployee.value.phone,
    branch_id: formEmployee.value.branch_id,
    role_id: formEmployee.value.role_id,
    status: formEmployee.value.status,
  };

  return JSON.stringify(currentForm) !== JSON.stringify(originalForm.value);
};

// Observa cambios en el formulario de manera segura
watch(
  () => formEmployee.value,
  () => {
    if (!isDisabled.value && employeeExists.value) {
      hasChanges.value = compareForms();
    }
  },
  { deep: true },
);

// * Methods
const editEmployee = () => {
  if (!employeeExists.value) return;

  isDisabled.value = false;

  // Guardar el estado original del formulario - asegurarse de hacer una copia profunda
  originalForm.value = JSON.parse(
    JSON.stringify({
      name: formEmployee.value.name,
      email: formEmployee.value.email,
      country_code: formEmployee.value.country_code,
      phone: formEmployee.value.phone,
      branch_id: formEmployee.value.branch_id,
      role_id: formEmployee.value.role_id,
      status: formEmployee.value.status,
    }),
  );
};

const cancelEditEmployee = () => {
  restoreOriginalValues();
  reset();
};

const restoreOriginalValues = () => {
  if (originalForm.value && employeeExists.value) {
    // Restaurar todos los valores al estado original
    formEmployee.value = {
      ...formEmployee.value,
      name: originalForm.value.name,
      email: originalForm.value.email,
      country_code: originalForm.value.country_code,
      phone: originalForm.value.phone,
      branch_id: originalForm.value.branch_id,
      role_id: originalForm.value.role_id,
      status: originalForm.value.status,
    };

    // Forzar actualización de la UI
    setTimeout(() => {
      hasChanges.value = false;
    }, 0);
  }
};

const reset = () => {
  isDisabled.value = true;
  errors.value = {};
  hasChanges.value = false;
  originalForm.value = null;
};

const save = async () => {
  if (!employeeExists.value) return;

  const isValid = await validateForm();
  if (!isValid) {
    return;
  }

  if (!hasChanges.value) {
    return;
  }

  // Guardar una copia completa del estado original
  const originalFormCopy = JSON.parse(JSON.stringify(originalForm.value));

  loading.isActive = true;
  disabledButtonSave.value = true;
  let res = null;

  const jsonPayload = {
    name: formEmployee.value.name,
    email: formEmployee.value.email,
    phone: formEmployee.value.phone || "",
    branch_id: formEmployee.value.branch_id,
    role_id: formEmployee.value.role_id,
    status: formEmployee.value.status,
  };

  // Solo enviar country_code si hay teléfono
  if (formEmployee.value.phone && formEmployee.value.phone !== "") {
    jsonPayload.country_code =
      formEmployee.value.country_code || country_code.value;
  }

  if (formEmployee.value.id) {
    jsonPayload.id = formEmployee.value.id;
  }

  try {
    // Configurar el modo de edición
    employeeStore.edit(formEmployee.value.id);

    // Enviar la actualización
    res = await employeeStore.save({
      form: jsonPayload,
      search: {},
    });

    // Si el guardado es exitoso, actualizar el store show con los nuevos datos
    if (res?.data?.data) {
      // Actualizar el store show con la respuesta del servidor
      employeeStore.show = res.data.data;

      // branch_id es UUID (mantener como string), role_id es numérico
      if (res.data.data.role_id) {
        employeeStore.show.role_id = Number(res.data.data.role_id);
      }
    }

    // Resetear solo los flags pero NO los valores
    reset();
  } catch (err) {
    res = err;
    // Restaurar los valores originales
    if (originalFormCopy && employeeExists.value) {
      formEmployee.value = {
        ...formEmployee.value,
        name: originalFormCopy.name,
        email: originalFormCopy.email,
        country_code: originalFormCopy.country_code,
        phone: originalFormCopy.phone,
        branch_id: originalFormCopy.branch_id,
        role_id: originalFormCopy.role_id,
        status: originalFormCopy.status,
      };
      hasChanges.value = false;
    }
  } finally {
    loading.isActive = false;
    disabledButtonSave.value = false;
    toastHandlerTenantStore.handleAlertRes(res, $t("message.employee_updated"));
  }
};

const validateForm = async () => {
  if (!employeeExists.value) return false;

  errors.value = {};

  try {
    // Preparar datos para validación
    const dataToValidate = {
      name: formEmployee.value.name,
      email: formEmployee.value.email,
      phone: formEmployee.value.phone,
      branch_id: formEmployee.value.branch_id,
      role_id: formEmployee.value.role_id,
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

const clearFieldError = (fieldName) => {
  if (errors.value[fieldName]) {
    delete errors.value[fieldName];
  }
};

// Añadir la función phoneNumber
const phoneNumber = (e) => {
  return appService.phoneNumber(e);
};
</script>

<template>
  <LoadingComponent :props="loading" />

  <form v-if="employeeExists" @submit.prevent="save" class="row py-2">
    <!-- Nombre -->
    <div class="col-12 sm:col-4">
      <label
        for="name"
        class="db-field-title"
        :class="isDisabled ? '' : 'required'"
        >{{ $t("label.name") }}</label
      >
      <input
        :disabled="isDisabled"
        type="text"
        v-model="formEmployee.name"
        class="db-field-control"
        :class="
          isDisabled
            ? 'border-transparent bg-[#F7F7FC]'
            : errors.name
              ? 'invalid'
              : ''
        "
        @input="clearFieldError('name')"
      />
      <small class="db-field-alert" v-if="errors.name">
        {{ errors.name[0] }}
      </small>
    </div>

    <!-- Email -->
    <div class="col-12 sm:col-4">
      <label
        for="email"
        class="db-field-title"
        :class="isDisabled ? '' : 'required'"
        >{{ $t("label.email") }}</label
      >
      <input
        :disabled="isDisabled"
        type="email"
        v-model="formEmployee.email"
        class="db-field-control"
        :class="
          isDisabled
            ? 'border-transparent bg-[#F7F7FC]'
            : errors.email
              ? 'invalid'
              : ''
        "
        @input="clearFieldError('email')"
      />
      <small class="db-field-alert" v-if="errors.email">
        {{ errors.email[0] }}
      </small>
    </div>

    <!-- * Phone -->
    <div class="form-col-12 sm:form-col-4">
      <label class="db-field-title">{{ $t("label.phone") }}</label>
      <div
        class="db-field-control relative m-0 flex items-center gap-1 p-0"
        :class="[
          errors.phone ? 'invalid' : '',
          isDisabled ? 'border-transparent bg-[#F7F7FC]' : '',
          'db-field-control flex items-center',
        ]"
      >
        <Select
          :disabled="isDisabled"
          v-model="formEmployee.country_code"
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
            <span v-if="slotProps.value" class="">{{ slotProps.value }}</span>
            <span v-else>--</span>
          </template>
          <template #option="slotProps">
            <div>{{ slotProps.option.code }} {{ slotProps.option.name }}</div>
          </template>
        </Select>
        <input
          :disabled="isDisabled"
          v-on:keypress="phoneNumber($event)"
          :class="[errors.phone ? 'invalid' : '']"
          type="text"
          name="phone"
          v-model="formEmployee.phone"
          maxlength="12"
        />
      </div>
      <small class="db-field-alert" v-if="errors.phone">
        {{ errors.phone[0] }}
      </small>
    </div>

    <!-- Teléfono -->
    <!-- <div class="col-12 sm:col-4">
      <label for="phone" class="db-field-title">{{ $t("label.phone") }}</label>
      <div
        :class="[
          errors.phone ? 'invalid' : '',
          isDisabled ? 'border-transparent bg-[#F7F7FC]' : '',
          'db-field-control flex items-center',
        ]"
      >
        <div class="dropdown-group w-fit flex-shrink-0" v-if="!isDisabled">
          <button type="button" class="dropdown-btn flex items-center gap-1">
            {{ flag }}
            <span class="flex-shrink-0 whitespace-nowrap text-xs">
              {{ formEmployee.country_code || country_code }}
            </span>
            <input type="hidden" v-model="formEmployee.country_code" />
          </button>
        </div>
        <div class="dropdown-group w-fit flex-shrink-0" v-else>
          <div class="flex items-center gap-1">
            {{ flag }}
            <span class="flex-shrink-0 whitespace-nowrap text-xs">
              {{ formEmployee.country_code || country_code }}
            </span>
          </div>
        </div>
        <input
          :disabled="isDisabled"
          type="text"
          v-model="formEmployee.phone"
          v-on:keypress="phoneNumber($event)"
          class="h-full w-full pl-2 text-sm"
          :class="errors.phone ? 'invalid' : ''"
          @input="clearFieldError('phone')"
        />
      </div>
      <small class="db-field-alert" v-if="errors.phone">
        {{ errors.phone[0] }}
      </small>
    </div> -->

    <!-- Rol -->
    <div class="col-12 sm:col-6">
      <label
        for="role_id"
        class="db-field-title"
        :class="isDisabled ? '' : 'required'"
      >
        {{ $t("label.role") }}
      </label>

      <!-- Mostrar el selector cuando está habilitado para edición -->
      <Select
        v-if="!isDisabled"
        id="role_id"
        v-model="formEmployee.role_id"
        :invalid="!!errors.role_id"
        :options="translatedRoles"
        optionLabel="name"
        optionValue="id"
        placeholder="--"
        class="db-field-control"
        :class="errors.role_id ? 'invalid' : ''"
        dropdownIcon="pi pi-sort-down-fill"
        @change="clearFieldError('role_id')"
      />

      <!-- Mostrar el nombre del rol cuando está deshabilitado -->
      <div
        v-else
        class="db-field-control flex items-center border-transparent bg-[#F7F7FC]"
      >
        {{
          allRoles.find((r) => r.id === Number(formEmployee.role_id))?.name ||
          formEmployee.role ||
          "--"
        }}
      </div>

      <small class="db-field-alert" v-if="errors.role_id">
        {{ errors.role_id[0] }}
      </small>
    </div>

    <!-- Sucursal -->
    <div class="col-12 sm:col-6">
      <label
        for="branch_id"
        class="db-field-title"
        :class="isDisabled ? '' : 'required'"
      >
        {{ $t("label.branch") }}
      </label>

      <!-- Mostrar el selector cuando está habilitado para edición -->
      <Select
        v-if="!isDisabled"
        id="branch_id"
        v-model="formEmployee.branch_id"
        :invalid="!!errors.branch_id"
        :options="allBranches"
        optionLabel="name"
        optionValue="id"
        placeholder="--"
        class="db-field-control"
        :class="errors.branch_id ? 'invalid' : ''"
        dropdownIcon="pi pi-sort-down-fill"
        @change="clearFieldError('branch_id')"
      />

      <!-- Mostrar el nombre de la sucursal cuando está deshabilitado -->
      <div
        v-else
        class="db-field-control flex items-center border-transparent bg-[#F7F7FC]"
      >
        {{
          allBranches.find((b) => b.id === formEmployee.branch_id)?.name || "--"
        }}
      </div>

      <small class="db-field-alert" v-if="errors.branch_id">
        {{ errors.branch_id[0] }}
      </small>
    </div>

    <div class="col-12 sm:col-8 sm:flex sm:justify-start sm:gap-x-12">
      <!-- Estado -->
      <div class="pt-3 sm:px-3 sm:pt-0">
        <label class="db-field-title">{{ $t("label.status") }}</label>
        <div class="db-field-radio-group">
          <div class="db-field-radio">
            <div class="custom-radio">
              <input
                :disabled="isDisabled"
                type="radio"
                id="active"
                class="custom-radio-field"
                v-model="formEmployee.status"
                :value="enums.statusEnum.ACTIVE"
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
                :disabled="isDisabled"
                type="radio"
                class="custom-radio-field"
                id="inactive"
                v-model="formEmployee.status"
                :value="enums.statusEnum.INACTIVE"
              />
              <span class="custom-radio-span"></span>
            </div>
            <label for="inactive" class="db-field-label">{{
              $t("label.inactive")
            }}</label>
          </div>
        </div>
      </div>
    </div>

    <!-- * Botones -->
    <div class="col-12 sm:col-4 sm:flex">
      <div class="mt-4 flex w-full flex-wrap gap-3 sm:justify-end">
        <!-- * Editar -->
        <button
          v-if="isDisabled"
          type="button"
          class="db-btn bg-[#22c55e] py-2 text-white"
          @click="editEmployee"
        >
          <i class="lab lab-edit-line" />
          <span>{{ $t("button.edit") }}</span>
        </button>

        <!-- * Cancelar -->
        <button
          v-if="!isDisabled"
          type="button"
          class="modal-btn-outline modal-close"
          @click="cancelEditEmployee"
        >
          <i class="lab lab-close"></i>
          <span>{{ $t("button.cancel") }}</span>
        </button>

        <!-- * Guardar -->
        <button
          v-if="!isDisabled"
          type="submit"
          class="db-btn py-2 text-white"
          :class="hasChanges ? 'bg-primary' : 'cursor-not-allowed bg-gray-400'"
          :disabled="!hasChanges || disabledButtonSave"
          :title="!hasChanges ? $t('message.no_changes_to_save') : ''"
        >
          <i class="lab lab-save"></i>
          <span>{{
            hasChanges ? $t("label.save") : $t("label.no_changes")
          }}</span>
        </button>
      </div>
    </div>
  </form>

  <div v-else class="p-4 text-center">
    <p>{{ $t("message.loading_data") }}</p>
  </div>
</template>
