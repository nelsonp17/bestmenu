<script setup>
import SmModalCreateComponent from "../../components/buttons/SmModalCreateComponent.vue";
import LoadingComponent from "../../components/LoadingComponent.vue";
import appService from "../../../../services/appService";
import statusEnum from "../../../../enums/modules/statusEnum";
import { validateAndFormatPrice } from "@/tools/validated";
import Select from "primevue/select";
import { useItemAttributeStore } from "@/stores/itemAttribute";
import { useBranchStore } from "@/stores/branch";
import { useI18n } from "vue-i18n";
import { reactive, ref, computed, onMounted, watch } from "vue";
import { useItemVariationStore } from "../../../../stores/itemVariation";
import { useToastServiceTenant } from "@/services/useToastServiceTenant";
import { useToastHandlerTenantStore } from "@/stores/tenant/toast_handler";
import * as yup from "yup";

const props = defineProps(["props"]);

const itemAttributeStore = useItemAttributeStore();
const branchStore = useBranchStore();
const itemVariationStore = useItemVariationStore();
const { t: $t } = useI18n();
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

  item_attribute_id: yup
    .mixed()
    .required($t("error.required"))
    .nullable()
    .test("is-selected", $t("error.required"), function (value) {
      return value !== null && value !== undefined && value !== "";
    })
    .test(
      "attribute-exists",
      $t("error.no_attributes_available"),
      function (value) {
        // Verificar que existan atributos disponibles
        if (itemAttributes.value.length === 0) {
          return this.createError({
            message: $t("error.no_attributes_available"),
          });
        }
        return true;
      },
    ),
});

const disabledButtonSave = ref(false);

const loading = reactive({
  isActive: false,
});

const errors = ref({});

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
    "item_attribute_id",
    "caution",
    "status",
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
  () => props.props.form,
  () => {
    hasChanges.value = !isFormUnchanged.value;
  },
  { deep: true },
);

const addButton = {
  title: $t("button.add_variation"),
};

const enums = {
  statusEnum: statusEnum,
  statusEnumArray: {
    [statusEnum.ACTIVE]: $t("label.active"),
    [statusEnum.INACTIVE]: $t("label.inactive"),
  },
};

const itemAttributes = computed(() => {
  return itemAttributeStore.lists;
});

const branchID = computed(() => {
  return branchStore.currentBranch.id;
});

watch(branchID, (newVal) => {
  if (newVal) {
    listFn();
  }
});

const listFn = () => {
  // Validar que branchID esté disponible antes de hacer la petición
  if (!branchID.value) {
    console.warn("branchID no está disponible aún, esperando...");
    return;
  }

  itemAttributeStore.fetchLists(
    {
      paginate: 0,
      order_column: "id",
      order_type: "desc",
      status: statusEnum.ACTIVE,
    },
    branchID.value,
  );
};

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

const validateForm = async () => {
  errors.value = {};

  try {
    // Preparar datos para validación
    const dataToValidate = {
      name: props.props.form.name,
      price: props.props.form.price,
      item_attribute_id: props.props.form.item_attribute_id,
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
    item_attribute_id: props.props.form.item_attribute_id,
    caution: props.props.form.caution,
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
  appService.modalHide();
  itemVariationStore.reset();
  errors.value = {};
  props.props.form = {
    name: "",
    price: null,
    item_attribute_id: null,
    caution: "",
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

  // Deshabilitar el botón inmediatamente para evitar múltiples clics
  disabledButtonSave.value = true;

  // Validar formulario antes de enviar
  const isValid = await validateForm();
  if (!isValid) {
    disabledButtonSave.value = false;
    return;
  }

  let res;
  errors.value = {}; // Limpiar errores previos

  try {
    loading.isActive = true;
    if (props.props.form.price) {
      props.props.form.price = props.props.form.price.replace(",", ".");
    }
    res = await itemVariationStore.save(props.props);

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

onMounted(() => {
  toastHandlerTenantStore.toastServiceTenant = toastService;

  // Solo cargar atributos si branchID ya está disponible
  if (branchID.value) {
    listFn();
  }
  // Si no está disponible, el watcher se encargará de llamar listFn() cuando esté listo
});
</script>

<template>
  <LoadingComponent :props="loading" />
  <SmModalCreateComponent :props="addButton" />

  <div id="modal" class="modal">
    <div class="modal-dialog">
      <div class="modal-header">
        <h3 class="modal-title">{{ $t("menu.variations") }}</h3>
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
                @input="validateAndFormatPriceFn"
              />
              <small class="db-field-alert" v-if="errors.price">{{
                errors.price[0]
              }}</small>
            </div>

            <div class="form-col-12 sm:form-col-6">
              <label for="item_attribute" class="db-field-title required">{{
                $t("label.attribute")
              }}</label>
              <Select
                id="item_attribute"
                v-model="props.props.form.item_attribute_id"
                :options="itemAttributes"
                optionLabel="name"
                optionValue="id"
                placeholder="--"
                class="db-field-control"
                :class="errors.item_attribute_id ? 'invalid' : ''"
                dropdownIcon="pi pi-sort-down-fill"
                @change="clearFieldError('item_attribute_id')"
              />
              <small class="db-field-alert" v-if="errors.item_attribute_id">{{
                errors.item_attribute_id[0]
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
                      v-model="props.props.form.status"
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
                      v-model="props.props.form.status"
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

            <!-- <div class="form-col-12">
              <label for="caution" class="db-field-title">{{
                $t("label.caution")
              }}</label>
              <textarea
                v-model="props.props.form.caution"
                v-bind:class="errors.caution ? 'invalid' : ''"
                id="caution"
                class="db-field-control"
              ></textarea>
              <small class="db-field-alert" v-if="errors.caution">{{
                errors.caution[0]
              }}</small>
            </div> -->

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
