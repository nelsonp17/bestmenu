<script setup>
import { ref, reactive, computed, onMounted, watch } from "vue";
import statusEnum from "../../../enums/modules/statusEnum";
import {
  useTaxStore,
  useMenuEditStore,
  useBackendGlobalStateStore,
  useToastHandlerTenantStore,
} from "@/stores";
import { useI18n } from "vue-i18n";
import Select from "primevue/select";
import { validateAndFormatPrice } from "@/tools/validated";
import LoadingComponent from "../components/LoadingComponent.vue";
import { useToastServiceTenant } from "@/services/useToastServiceTenant";
import * as yup from "yup";
import { useBranchStore } from "@/stores";

// Inicialización de i18n
const { t: $t } = useI18n();

// * Toast Service
const toastService = useToastServiceTenant();
const toastHandlerTenantStore = useToastHandlerTenantStore();

// * Store
const taxStore = useTaxStore();
const menuEditStore = useMenuEditStore();
const backendGlobalStateStore = useBackendGlobalStateStore();
const branchStore = useBranchStore();

const props = defineProps({
  menuFood: Object,
});

const emit = defineEmits(["updateMenu"]);

const currentBranchData = computed(() => {
  return branchStore.show;
});

// Schema de validación con Yup
const validationSchema = yup.object({
  name: yup
    .string()
    .required($t("error.required"))
    .trim()
    .min(1, $t("error.required")),

  price: yup
    .string()
    .required($t("error.required"))
    .trim()
    .test("is-valid-price", $t("error.numeric"), function (value) {
      // Solo validar formato si el campo no está vacío
      if (!value || value.trim() === "") {
        return true; // Dejar que required() maneje los campos vacíos
      }
      const priceValue = parseFloat(value.replace(",", "."));
      return !isNaN(priceValue) && priceValue > 0;
    }),

  tax_id: yup
    .mixed()
    .required($t("error.required"))
    .test("is-selected", $t("error.required"), function (value) {
      return value !== null && value !== undefined && value !== "";
    }),
});

// * Data
const isDisabled = ref(true);
const disabledButtonSave = ref(false);
const errors = ref({});
const formMenuFood = ref({});
const originalForm = ref(null);
const hasChanges = ref(false);

// Estado reactivo
const loading = reactive({
  isActive: false,
});

// Observa cambios en props.menuFood y actualiza formMenuFood
watch(
  () => props.menuFood,
  (newVal) => {
    if (newVal && Object.keys(newVal).length > 0) {
      formMenuFood.value = { ...newVal };
    }
  },
  { immediate: true },
);

onMounted(async () => {
  await taxStore.fetchAllTaxes();
  toastHandlerTenantStore.toastServiceTenant = toastService;
});

const allTaxes = computed(() => {
  return taxStore.allTaxes;
});

const allBranches = computed(() => {
  return backendGlobalStateStore.branches; // Obtén las branches desde el store
});

const formattedPrice = computed({
  get() {
    if (props.menuFood.flat_price) {
      // Convertir a string si es número y luego formatear
      return String(props.menuFood.flat_price).replace(/\./g, ",");
    }
    return "";
  },
  set(value) {
    props.menuFood.flat_price = value.replace(/[^0-9,]/g, "").replace(/,/g, ".");
  },
});

const enums = reactive({
  statusEnum: statusEnum,
  statusEnumArray: {
    [statusEnum.ACTIVE]: "active",
    [statusEnum.INACTIVE]: "inactive",
  },
});

// Función para comparar el formulario actual con el original
const compareForms = () => {
  if (!originalForm.value) return false;

  const currentForm = {
    name: props.menuFood.name,
    flat_price: props.menuFood.flat_price,
    tax_id: props.menuFood.tax_id,
    description: props.menuFood.description,
    caution: props.menuFood.caution,
    status: props.menuFood.status,
    branches: props.menuFood.branches,
    // is_featured: props.menuFood.is_featured,
  };

  return JSON.stringify(currentForm) !== JSON.stringify(originalForm.value);
};

// Observa cambios en el formulario
watch(
  [
    () => props.menuFood.name,
    () => props.menuFood.flat_price,
    () => props.menuFood.tax_id,
    () => props.menuFood.description,
    () => props.menuFood.caution,
    () => props.menuFood.status,
    () => props.menuFood.branches,
    // () => props.menuFood.is_featured,
  ],
  () => {
    if (!isDisabled.value) {
      hasChanges.value = compareForms();
    }
  },
  { deep: true },
);

// * Methods
const editMenu = () => {
  isDisabled.value = false;

  // Guardar el estado original del formulario - asegurarse de hacer una copia profunda
  originalForm.value = JSON.parse(
    JSON.stringify({
      name: props.menuFood.name,
      flat_price: props.menuFood.flat_price,
      tax_id: props.menuFood.tax_id,
      description: props.menuFood.description,
      caution: props.menuFood.caution,
      status: props.menuFood.status,
      branches: props.menuFood.branches ? [...props.menuFood.branches] : [],
      // is_featured: props.menuFood.is_featured,
    }),
  );
};

const cancelEditMenu = () => {
  restoreOriginalValues();
  reset();
};

const restoreOriginalValues = () => {
  if (originalForm.value) {
    // Restaurar todos los valores al estado original
    props.menuFood.name = originalForm.value.name;
    props.menuFood.flat_price = originalForm.value.flat_price;
    props.menuFood.tax_id = originalForm.value.tax_id;
    props.menuFood.description = originalForm.value.description;
    props.menuFood.caution = originalForm.value.caution;
    props.menuFood.status = originalForm.value.status;
    // props.menuFood.is_featured = originalForm.value.is_featured;

    // Asegurarse de que branches se restaure correctamente
    props.menuFood.branches = originalForm.value.branches
      ? [...originalForm.value.branches]
      : [];

    // Actualizar el formulario con los valores restaurados - usando copia profunda
    formMenuFood.value = JSON.parse(JSON.stringify(props.menuFood));

    // Forzar actualización de la UI
    setTimeout(() => {
      hasChanges.value = false;
      // Segunda actualización para asegurar que la UI refleje los cambios
      formMenuFood.value = JSON.parse(JSON.stringify(props.menuFood));
    }, 0);
  }
};

const reset = () => {
  isDisabled.value = true;
  errors.value = {};
  hasChanges.value = false;
  originalForm.value = null;
  formMenuFood.value = { ...props.menuFood };
};

const save = async () => {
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
    name: props.menuFood.name,
    price: parseFloat(formattedPrice.value.replace(",", ".")),
    tax_id: props.menuFood.tax_id,
    description: props.menuFood.description,
    caution: props.menuFood.caution,
    status: props.menuFood.status,
    branches: props.menuFood.branches || [],
    // is_featured: props.menuFood.is_featured,
  };

  if (props.menuFood.id) {
    jsonPayload.id = props.menuFood.id;
  }

  try {
    res = await menuEditStore.updateMenu(jsonPayload);
    reset();
  } catch (err) {
    res = err;
    // Restaurar los valores originales de manera simple
    props.menuFood.name = originalFormCopy.name;
    props.menuFood.flat_price = originalFormCopy.flat_price;
    props.menuFood.tax_id = originalFormCopy.tax_id;
    props.menuFood.description = originalFormCopy.description;
    props.menuFood.caution = originalFormCopy.caution;
    props.menuFood.status = originalFormCopy.status;
    // props.menuFood.is_featured = originalFormCopy.is_featured;
    props.menuFood.branches = originalFormCopy.branches
      ? [...originalFormCopy.branches]
      : [];
    formMenuFood.value = JSON.parse(JSON.stringify(props.menuFood));
    hasChanges.value = false;
  } finally {
    loading.isActive = false;
    disabledButtonSave.value = false;
    toastHandlerTenantStore.handleAlertRes(res, $t("message.menu_updated"));
  }
};

const validateForm = async () => {
  errors.value = {};

  try {
    // Preparar datos para validación
    const dataToValidate = {
      name: props.menuFood.name,
      price: formattedPrice.value,
      tax_id: props.menuFood.tax_id,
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

const flatPrice = (event) => {
  let value = event.target.value;

  const formatPrice = validateAndFormatPrice(value);

  event.target.value = formatPrice;
  props.menuFood.flat_price = formatPrice;
};
</script>

<template>
  <LoadingComponent :props="loading" />

  <form @submit.prevent="save" class="row py-2">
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
        v-model="props.menuFood.name"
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

    <!-- Precio -->
    <div class="col-12 sm:col-4">
      <label
        for="price"
        class="db-field-title"
        :class="isDisabled ? '' : 'required'"
        >{{ $t("label.price") }}</label
      >
      <input
        :disabled="isDisabled"
        type="text"
        v-model="formattedPrice"
        @input="flatPrice"
        :placeholder="$t('label.should_be_a_number')"
        class="db-field-control"
        :class="
          isDisabled
            ? 'border-transparent bg-[#F7F7FC]'
            : errors.price
              ? 'invalid'
              : ''
        "
      />
      <small class="db-field-alert" v-if="errors.price">
        {{ errors.price[0] }}
      </small>
    </div>

    <!-- IVA incluido -->
    <div class="col-12 sm:col-4">
      <label
        for="tax_id"
        class="db-field-title"
        :class="isDisabled ? '' : 'required'"
      >
        {{ $t("label.tax") }} ({{ $t("label.including") }})
      </label>
      <Select
        :disabled="isDisabled"
        id="tax_id"
        v-model="props.menuFood.tax_id"
        :invalid="!!errors.tax_id"
        :options="allTaxes"
        optionLabel="code"
        optionValue="id"
        placeholder="--"
        class="db-field-control"
        :class="errors.tax_id ? 'invalid' : ''"
        dropdownIcon="pi pi-sort-down-fill"
        @change="clearFieldError('tax_id')"
      />
      <small class="db-field-alert" v-if="errors.tax_id">
        {{ errors.tax_id[0] }}
      </small>
    </div>

    <!-- Precaución -->
    <div class="col-12 sm:col-6">
      <label for="caution" class="db-field-title">{{
        $t("label.allergies_and_intolerances")
      }}</label>
      <textarea
        :disabled="isDisabled"
        id="caution"
        class="db-field-control resize-none"
        :class="isDisabled ? 'border-transparent bg-[#F7F7FC]' : ''"
        v-model="props.menuFood.caution"
      ></textarea>
    </div>

    <!-- Descripción -->
    <div class="col-12 sm:col-6">
      <label for="description" class="db-field-title">{{
        $t("label.description")
      }}</label>
      <textarea
        :disabled="isDisabled"
        id="description"
        class="db-field-control resize-none"
        :class="isDisabled ? 'border-transparent bg-[#F7F7FC]' : ''"
        v-model="props.menuFood.description"
      ></textarea>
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
                v-model="props.menuFood.status"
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
                v-model="props.menuFood.status"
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

      <!-- Es Menu destacado -->
      <!-- <div class="col-12 sm:col-4 pt-3 sm:pt-0">
        <div class="db-field-radio-group">
          <div class="db-field-radio">
            <div class="custom-radio">
              <input
                :disabled="isDisabled"
                type="checkbox"
                id="is_featured"
                class="custom-radio-field"
                v-model="props.menuFood.is_featured"
              />
              <span class="custom-radio-span"></span>
            </div>
            <label for="is_featured" class="db-field-label">Es Menu destacado</label>
          </div>
        </div>
      </div> -->
    </div>

    <!-- * Botones -->
    <div class="col-12 sm:col-4 sm:flex" v-if="currentBranchData.option != 1">
      <div class="mt-4 flex w-full flex-wrap gap-3 sm:justify-end">
        <!-- * Editar -->
        <button
          v-if="isDisabled"
          type="button"
          class="db-btn bg-[#22c55e] py-2 text-white"
          @click="editMenu"
        >
          <i class="lab lab-edit-line" />
          <span>{{ $t("button.edit") }}</span>
        </button>

        <!-- * Cancelar -->
        <button
          v-if="!isDisabled"
          type="button"
          class="modal-btn-outline modal-close"
          @click="cancelEditMenu"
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
</template>
