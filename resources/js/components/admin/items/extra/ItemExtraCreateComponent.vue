<script setup>
import LoadingComponent from "../../components/LoadingComponent.vue";
import { useI18n } from "vue-i18n";
import { reactive, ref, onMounted, computed, watch } from "vue";
import { useItemExtraStore } from "../../../../stores/itemExtra";
import appService from "../../../../services/appService";
import statusEnum from "../../../../enums/modules/statusEnum";
import { validateAndFormatPrice } from "@/tools/validated";
import { useToastServiceTenant } from "@/services/useToastServiceTenant";
import { useToastHandlerTenantStore } from "@/stores/tenant/toast_handler";
import * as yup from "yup";

const props = defineProps(["props"]);

const loading = reactive({
  isActive: false,
});
const { t: $t } = useI18n();
const errors = ref({});
const itemExtraStore = useItemExtraStore();
const disabledButtonSave = ref(false);
const toastService = useToastServiceTenant();
const toastHandlerTenantStore = useToastHandlerTenantStore();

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
    .required($t("error.required"))
    .trim()
    .test("is-valid-price", $t("error.numeric"), function (value) {
      // Solo validar formato si el campo no está vacío
      if (!value || value.toString().trim() === "") {
        return true; // Dejar que required() maneje los campos vacíos
      }
      const priceValue = parseFloat(value.toString().replace(",", "."));
      return !isNaN(priceValue) && priceValue >= 0;
    }),
});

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
  const fieldsToCompare = ["name", "price", "status"];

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
  () => props.props.form,
  () => {
    hasChanges.value = !isFormUnchanged.value;
  },
  { deep: true },
);

const validateAndFormatPriceFn = (event) => {
  let value = event.target.value;

  const formatPrice = validateAndFormatPrice(value);

  event.target.value = formatPrice;
  props.props.form.price = formatPrice;

  // Limpiar error de precio si existe
  if (errors.value.price) {
    delete errors.value.price;
  }
};

const clearFieldError = (fieldName) => {
  if (errors.value[fieldName]) {
    delete errors.value[fieldName];
  }
};

const addFn = () => {
  appService.modalShow("#extraModal");
};

const validateForm = async () => {
  errors.value = {};

  try {
    // Preparar datos para validación
    const dataToValidate = {
      name: props.props.form.name,
      price: props.props.form.price,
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
    name: props.props.form.name,
    price: props.props.form.price,
    status: props.props.form.status,
  };
};

// Exponer función para que el componente padre pueda establecer el formulario original al editar
const initializeForEdit = () => {
  setOriginalForm();
};

// Hacer la función disponible para el componente padre
defineExpose({
  initializeForEdit,
});

const reset = () => {
  appService.modalHide("#extraModal");
  itemExtraStore.reset();
  errors.value = {};
  props.props.form = {
    name: "",
    price: null,
    status: statusEnum.ACTIVE,
  };

  // Resetear el formulario original
  originalForm.value = {};
  hasChanges.value = false;

  setTimeout(() => {
    disabledButtonSave.value = false;
  }, 1500);
};

const save = async () => {
  // Evitar múltiples clics si ya está deshabilitado
  if (disabledButtonSave.value) return;

  // Si no hay cambios y estamos editando, no hacer nada
  if (
    originalForm.value &&
    Object.keys(originalForm.value).length > 0 &&
    isFormUnchanged.value
  ) {
    return;
  }

  // Deshabilitar el botón inmediatamente para evitar múltiples clics
  disabledButtonSave.value = true;

  // Validar formulario antes de enviar
  const isValid = await validateForm();
  if (!isValid) {
    disabledButtonSave.value = false;
    return;
  }

  let res;
  errors.value = {};

  try {
    loading.isActive = true;
    if (props.props.form.price) {
      props.props.form.price = props.props.form.price.replace(",", ".");
    }
    res = await itemExtraStore.save(props.props);

    if (res.status === 200 || res.status === 201) {
      reset();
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

const enums = {
  statusEnum: statusEnum,
  statusEnumArray: {
    [statusEnum.ACTIVE]: $t("label.active"),
    [statusEnum.INACTIVE]: $t("label.inactive"),
  },
};

const addButton = {
  title: $t("button.add_extra"),
};

onMounted(() => {
  toastHandlerTenantStore.toastServiceTenant = toastService;
});
</script>

<template>
  <LoadingComponent :props="loading" />

  <button
    type="button"
    @click="addFn"
    data-modal="#extraModal"
    class="db-btn h-[37px] bg-primary text-white"
  >
    <i class="lab lab-add-circle-line"></i>
    <span>{{ addButton.title }}</span>
  </button>

  <div id="extraModal" class="modal">
    <div class="modal-dialog">
      <div class="modal-header">
        <h3 class="modal-title">{{ $t("menu.extras") }}</h3>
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
              <label for="price" class="db-field-title required">{{
                $t("label.additional_price")
              }}</label>
              <input
                v-model="props.props.form.price"
                v-bind:class="errors.price ? 'invalid' : ''"
                type="text"
                id="price"
                class="db-field-control"
                :placeholder="$t('label.should_be_a_number')"
                @input="validateAndFormatPriceFn"
              />
              <small class="db-field-alert" v-if="errors.price">{{
                errors.price[0]
              }}</small>
            </div>

            <div class="form-col-12 sm:form-col-6">
              <label class="db-field-title required" for="extraActive">{{
                $t("label.status")
              }}</label>
              <div class="db-field-radio-group">
                <div class="db-field-radio">
                  <div class="custom-radio">
                    <input
                      :value="enums.statusEnum.ACTIVE"
                      v-model="props.props.form.status"
                      id="extraActive"
                      type="radio"
                      class="custom-radio-field"
                    />
                    <span class="custom-radio-span"></span>
                  </div>
                  <label for="extraActive" class="db-field-label">{{
                    $t("label.active")
                  }}</label>
                </div>
                <div class="db-field-radio">
                  <div class="custom-radio">
                    <input
                      :value="enums.statusEnum.INACTIVE"
                      v-model="props.props.form.status"
                      type="radio"
                      id="extraInactive"
                      class="custom-radio-field"
                    />
                    <span class="custom-radio-span"></span>
                  </div>
                  <label for="extraInactive" class="db-field-label">{{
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
