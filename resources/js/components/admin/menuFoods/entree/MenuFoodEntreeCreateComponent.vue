<script setup>
import LoadingComponent from "../../components/LoadingComponent.vue";
import appService from "../../../../services/appService";
import statusEnum from "../../../../enums/modules/statusEnum";
import preparedBy from "../../../../enums/modules/preparedBy";
import Select from "primevue/select";
import { ref, reactive, computed, onMounted, watch } from "vue";
import { useI18n } from "vue-i18n";
import { useMenuFoodEntreeStore } from "@/stores";
import { useToastServiceTenant } from "@/services/useToastServiceTenant";
import { useToastHandlerTenantStore } from "@/stores/tenant/toast_handler";
import * as yup from "yup";
import {
  validateAndFormatPrice,
  validateAndFormatMinutes,
} from "@/tools/validated";

const { t: $t } = useI18n();
const toastService = useToastServiceTenant();
const toastHandlerTenantStore = useToastHandlerTenantStore();

const menuFoodEntreeStore = useMenuFoodEntreeStore();

const props = defineProps(["props", "foodPrep", "categoryName"]);

const emit = defineEmits();

// Schema de validación con Yup
const validationSchema = yup.object({
  name: yup
    .string()
    .required($t("error.required"))
    .trim()
    .min(1, $t("error.required"))
    .max(40, $t("error.max_length", { max: 40 })),

  price: yup
    .string()
    .nullable()
    .trim()
    .test("is-valid-price", $t("error.numeric"), function (value) {
      // Si el campo está vacío, es válido (opcional)
      if (!value || value.trim() === "") {
        return true;
      }
      const priceValue = parseFloat(value.replace(",", "."));
      return !isNaN(priceValue) && priceValue >= 0;
    }),

  prepared_by: yup
    .mixed()
    .required($t("error.required"))
    .test("is-selected", $t("error.required"), function (value) {
      return value !== null && value !== undefined && value !== "";
    }),

  food_prep: yup
    .string()
    .required($t("error.required"))
    .trim()
    .test("not-cero", $t("error.not_cero"), function (value) {
      // Solo validar formato si el campo no está vacío
      if (!value || value.toString().trim() === "") {
        return true; // Dejar que required() maneje los campos vacíos
      }
      const prepTime = parseInt(value);
      return !isNaN(prepTime) && prepTime !== 0;
    })
    .test("is-valid-time", $t("error.numeric"), function (value) {
      // Solo validar formato si el campo no está vacío
      if (!value || value.toString().trim() === "" || value !== 0) {
        return true; // Dejar que required() maneje los campos vacíos
      }
      const prepTime = parseInt(value);
      return !isNaN(prepTime) && prepTime > 0;
    }),
});

const disabledButtonSave = ref(false);

const showSelectPrepared = ref(null);
const loading = reactive({
  isActive: false,
});
const addButton = reactive({
  title: $t("button.add"),
});
const enums = reactive({
  statusEnum: statusEnum,
  statusEnumArray: {
    [statusEnum.ACTIVE]: $t("label.active"),
    [statusEnum.INACTIVE]: $t("label.inactive"),
  },
  preparedBy: preparedBy,
  preparedByArray: [
    { id: preparedBy.KITCHEN, name: $t("menu.kitchen") },
    { id: preparedBy.WAITER, name: $t("label.waiter") },
  ],
});
const errors = ref({});

const food_prep = ref(props.foodPrep);

// Estado para detectar cambios
const originalForm = ref({});
const hasChanges = ref(false);

// Computed para determinar si el botón debe estar deshabilitado
const isFormUnchanged = computed(() => {
  if (!originalForm.value || Object.keys(originalForm.value).length === 0) {
    return false; // Si no hay formulario original, no está deshabilitado
  }

  const current = props.props.form;
  const original = originalForm.value;

  // Comparar cada campo
  const fieldsToCompare = [
    "name",
    "price",
    "food_prep",
    "status",
  ];

  // Verificar campos simples
  for (const field of fieldsToCompare) {
    if (current[field] !== original[field]) {
      return false; // Hay cambios
    }
  }

  // Comparar prepared_by usando showSelectPrepared
  if (showSelectPrepared.value !== original.prepared_by) {
    return false; // Hay cambios
  }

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

// Watcher para detectar cambios en showSelectPrepared
watch(
  () => showSelectPrepared.value,
  (newValue) => {
    // Actualizar prepared_by en el formulario en tiempo real
    props.props.form.prepared_by = newValue;
    hasChanges.value = !isFormUnchanged.value;
  }
);

const validateAndFormatPriceLocal = (event) => {
  let value = event.target.value;
  const formatPrice = validateAndFormatPrice(value);
  event.target.value = formatPrice;
  props.props.form.price = formatPrice;

  // Limpiar error de precio si existe
  if (errors.value.price) {
    delete errors.value.price;
  }
};

const validateAndFormatMinutesLocal = (event) => {
  const formatMinutes = validateAndFormatMinutes(event.target.value);

  event.target.value = formatMinutes;
  props.props.form.food_prep = formatMinutes;

  // Limpiar error de food_prep si existe
  if (errors.value.food_prep) {
    delete errors.value.food_prep;
  }
};

const add = () => {
  appService.modalShow("#entreeModal");
};

const validateForm = async () => {
  errors.value = {};

  try {
    // Preparar datos para validación
    const dataToValidate = {
      name: props.props.form.name,
      price: props.props.form.price,
      prepared_by: showSelectPrepared.value,
      food_prep: props.props.form.food_prep,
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

const setOriginalForm = () => {
  // Crear una copia profunda del formulario actual
  originalForm.value = {
    name: props.props.form.name,
    price: props.props.form.price,
    food_prep: props.props.form.food_prep,
    status: props.props.form.status,
    prepared_by: props.props.form.prepared_by,
  };
};

const reset = () => {
  appService.modalHide("#entreeModal");
  menuFoodEntreeStore.resetTemp();
  errors.value = {};
  props.props.form = {
    name: "",
    price: null,
    food_prep: 5,
    status: statusEnum.ACTIVE,
  };
  food_prep.value = props.foodPrep;

  // Resetear el formulario original
  originalForm.value = {};
  hasChanges.value = false;

  setTimeout(() => {
    disabledButtonSave.value = false;
  }, 1500);
};

const save = async () => {
  // Evitar múltiples clics si ya se está mostrando una alerta
  if (disabledButtonSave.value) return;

  // Si no hay cambios y estamos editando, no hacer nada
  if (
    originalForm.value &&
    Object.keys(originalForm.value).length > 0 &&
    isFormUnchanged.value
  ) {
    return;
  }

  disabledButtonSave.value = true;

  // Validar formulario antes de enviar
  const isValid = await validateForm();
  if (!isValid) {
    disabledButtonSave.value = false;
    return;
  }

  loading.isActive = true;
  props.props.form.prepared_by = showSelectPrepared.value;
  let res = null;
  try {
    if (props.props.form.price) {
      props.props.form.price = props.props.form.price.replace(",", ".");
    }
    res = await menuFoodEntreeStore.save(props.props);

    // Cerrar modal si se crea o edita bien
    if (res.status === 200 || res.status === 201) {
      reset();
    }
  } catch (error) {
    res = error;
    setTimeout(() => {
      disabledButtonSave.value = false;
    }, 1500);
  } finally {
    loading.isActive = false;
    toastHandlerTenantStore.handleAlertRes(res);
  }
};

watch(
  () => props.foodPrep,
  (newVal) => {
    food_prep.value = newVal;
  },
);

// Exponer función para que el componente padre pueda establecer el formulario original al editar
const initializeForEdit = () => {
  // Sincronizar showSelectPrepared con el valor del formulario
  showSelectPrepared.value = props.props.form.prepared_by;
  setOriginalForm();
};

// Hacer la función disponible para el componente padre
defineExpose({
  initializeForEdit,
});

// Función para determinar si usar traducción o nombre personalizado
const transName = (name) => {
  if (
    name == "salads" ||
    name == "entrees" ||
    name == "desserts" ||
    name == "drinks" ||
    name == "main_dish"
  ) {
    return true;
  }
  return false;
};

// Computed para el título del modal
const modalTitle = computed(() => {
  if (props.categoryName) {
    return transName(props.categoryName)
      ? $t(`label.${props.categoryName}`)
      : props.categoryName;
  }
  return $t("menu.entrees");
});

onMounted(() => {
  toastHandlerTenantStore.toastServiceTenant = toastService;
  let preparedOption = enums.preparedByArray.find(
    (option) => option.id === preparedBy.KITCHEN,
  );
  showSelectPrepared.value = preparedOption ? preparedOption.id : null;
});
</script>

<template>
  <LoadingComponent :props="loading" />

  <button
    type="button"
    @click="add"
    data-modal="#entreeModal"
    class="db-btn h-[37px] bg-primary text-white"
  >
    <i class="lab lab-add-circle-line"></i>
    <span>{{ addButton.title }}</span>
  </button>

  <div id="entreeModal" class="modal">
    <div class="modal-dialog">
      <div class="modal-header">
        <h3 class="modal-title">{{ modalTitle }}</h3>
        <button
          class="modal-close fa-solid fa-xmark text-xl text-slate-400 hover:text-red-500"
          @click="reset"
        ></button>
      </div>
      <div class="modal-body">
        <form @submit.prevent="save">
          <div class="form-row">
            <div class="form-col-12 sm:form-col-6">
              <label for="name" class="db-field-title required">{{
                $t("label.name")
              }}</label>
              <input
                v-model="props.props.form.name"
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

            <div class="form-col-12 sm:form-col-6">
              <label for="price" class="db-field-title">{{
                $t("label.additional_price")
              }}</label>
              <input
                v-model="props.props.form.price"
                v-bind:class="errors.price ? 'invalid' : ''"
                type="text"
                id="price"
                class="db-field-control"
                :placeholder="$t('label.should_be_a_number')"
                @input="validateAndFormatPriceLocal"
              />
              <small class="db-field-alert" v-if="errors.price">{{
                errors.price[0]
              }}</small>
            </div>

            <div class="form-col-12 sm:form-col-6">
              <label for="prepared_by" class="db-field-title required">
                {{ $t("label.prepared_by") }}
              </label>
              <Select
                id="prepared_by"
                v-model="showSelectPrepared"
                :options="enums.preparedByArray"
                optionLabel="name"
                optionValue="id"
                placeholder="--"
                class="db-field-control"
                :class="errors.prepared_by ? 'invalid' : ''"
                dropdownIcon="pi pi-sort-down-fill"
                @change="clearFieldError('prepared_by')"
              />
              <small class="db-field-alert" v-if="errors.prepared_by">{{
                errors.prepared_by[0]
              }}</small>
            </div>

            <div class="form-col-12 sm:form-col-6">
              <label for="food_time" class="db-field-title required">{{
                $t("label.preparation_time_minutes")
              }}</label>
              <input
                v-model="props.props.form.food_prep"
                v-bind:class="errors.food_prep ? 'invalid' : ''"
                type="text"
                id="food_time"
                class="db-field-control"
                :placeholder="$t('label.should_be_a_number')"
                @input="validateAndFormatMinutesLocal"
              />
              <small class="db-field-alert" v-if="errors.food_prep">{{
                errors.food_prep[0]
              }}</small>
            </div>

            <div class="form-col-12 sm:form-col-6">
              <label class="db-field-title required" for="entreeActive">{{
                $t("label.status")
              }}</label>
              <div class="db-field-radio-group">
                <div class="db-field-radio">
                  <div class="custom-radio">
                    <input
                      :value="enums.statusEnum.ACTIVE"
                      v-model="props.props.form.status"
                      id="entreeActive"
                      type="radio"
                      class="custom-radio-field"
                    />
                    <span class="custom-radio-span"></span>
                  </div>
                  <label for="entreeActive" class="db-field-label">{{
                    $t("label.active")
                  }}</label>
                </div>
                <div class="db-field-radio">
                  <div class="custom-radio">
                    <input
                      :value="enums.statusEnum.INACTIVE"
                      v-model="props.props.form.status"
                      type="radio"
                      id="entreeInactive"
                      class="custom-radio-field"
                    />
                    <span class="custom-radio-span"></span>
                  </div>
                  <label for="entreeInactive" class="db-field-label">{{
                    $t("label.inactive")
                  }}</label>
                </div>
              </div>
            </div>

            <div class="form-col-12">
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
                    isFormUnchanged &&
                    originalForm &&
                    Object.keys(originalForm).length > 0
                      ? 'cursor-not-allowed bg-gray-400'
                      : 'bg-primary'
                  "
                  :disabled="
                    disabledButtonSave ||
                    loading.isActive ||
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
                      loading.isActive
                        ? $t("button.saving") + "..."
                        : isFormUnchanged &&
                            originalForm &&
                            Object.keys(originalForm).length > 0
                          ? $t("label.no_changes")
                          : $t("button.save")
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
