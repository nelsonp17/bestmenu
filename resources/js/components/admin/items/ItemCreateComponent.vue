<script setup>
import SmSidebarModalCreateComponent from "../components/buttons/SmSidebarModalCreateComponent.vue";
import LoadingComponent from "../components/LoadingComponent.vue";
import itemTypeEnum from "../../../enums/modules/itemTypeEnum";
import statusEnum from "../../../enums/modules/statusEnum";
import appService from "../../../services/appService";
import preparedBy from "../../../enums/modules/preparedBy";
import { useLetterSectionsStore } from "../../../stores/letterSections";
import Select from "primevue/select";
import {
  validateAndFormatPrice,
  validateAndFormatMinutes,
} from "@/tools/validated";
import { ref, reactive, computed, watch, onMounted } from "vue";
import { useItemStore } from "../../../stores/item";
import { useTaxStore } from "../../../stores/tax";
import { useI18n } from "vue-i18n";
import { useToastServiceTenant } from "@/services/useToastServiceTenant";
import { useToastHandlerTenantStore } from "@/stores/tenant/toast_handler";
import { useToast } from "vue-toastification";
import { useDefaultAccessStore } from "../../../stores/defaultAccess.js";
import * as yup from "yup";

const { t: $t } = useI18n();

const itemStore = useItemStore();
const taxStore = useTaxStore();
const letterSectionsStore = useLetterSectionsStore();
const toastService = useToastServiceTenant();
const toastHandlerTenantStore = useToastHandlerTenantStore();
const toast = useToast();
const defaultAccessStore = useDefaultAccessStore();

const disabledButtonSave = ref(false);
const showSelectPrepared = ref(null);
const loading = reactive({
  isActive: false,
});
const addButton = reactive({
  title: $t("button.add_item"),
});
const enums = reactive({
  statusEnum: statusEnum,
  itemTypeEnum: itemTypeEnum,
  statusEnumArray: {
    [statusEnum.ACTIVE]: $t("label.active"),
    [statusEnum.INACTIVE]: $t("label.inactive"),
  },
  itemTypeEnumArray: {
    [itemTypeEnum.VEG]: $t("label.veg"),
    [itemTypeEnum.NON_VEG]: $t("label.non_veg"),
  },
  preparedBy: preparedBy,
  preparedByArray: [
    { id: preparedBy.KITCHEN, name: $t("menu.kitchen") },
    { id: preparedBy.WAITER, name: $t("label.waiter") },
  ],
});
const image = ref("");
const errors = ref({});

const letterSections = computed(() => {
  return letterSectionsStore.lists;
});

const taxes = computed(() => {
  return taxStore.lists;
});

const emit = defineEmits(["created", "item-restored"]);
const props = defineProps(["props"]);
const imageProperty = ref(null);
// Computed para obtener la sucursal actual
const currentBranchId = computed(() => {
  return defaultAccessStore.show?.branch_id || null;
});

// Schema de validación con Yup
const validationSchema = yup.object({
  name: yup
    .string()
    .required($t("error.required"))
    .trim()
    .min(1, $t("error.required")),

  letter_section_id: yup
    .mixed()
    .required($t("error.required"))
    .test("is-selected", $t("error.required"), function (value) {
      return value !== null && value !== undefined && value !== "";
    }),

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
      return !isNaN(priceValue) && priceValue > 0;
    }),

  tax_id: yup
    .mixed()
    .required($t("error.required"))
    .test("is-selected", $t("error.required"), function (value) {
      return value !== null && value !== undefined && value !== "";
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
    .test("is-valid-time", $t("error.numeric"), function (value) {
      // Solo validar formato si el campo no está vacío
      if (!value || value.toString().trim() === "") {
        return true; // Dejar que required() maneje los campos vacíos
      }
      const prepTime = parseInt(value);
      return !isNaN(prepTime) && prepTime > 0;
    }),

  image: yup
    .mixed()
    .required($t("error.required"))
    .test("fileRequired", $t("error.required"), function (value) {
      return value && value instanceof File;
    }),
});

// Estado para deshabilitar el formulario y almacenar datos de ítem eliminado
const formDisabled = ref(false);
const deletedItemData = ref(null);

// Función para consultar si el ítem está eliminado
const checkIfItemDeleted = async () => {
  const name = props.props.form.name?.trim();
  if (!name) {
    formDisabled.value = false;
    deletedItemData.value = null;
    return;
  }

  // Mostrar indicador de carga mientras busca
  loading.isActive = true;

  try {
    const response = await itemStore.checkIfItemDeleted(
      name,
      currentBranchId.value,
    );
    if (response.status == 200 && response.data?.data) {
      deletedItemData.value = response;
      formDisabled.value = true;
    } else {
      formDisabled.value = false;
      deletedItemData.value = null;
    }
  } catch (e) {
    formDisabled.value = false;
    deletedItemData.value = null;
  } finally {
    loading.isActive = false;
  }
};

// Función para verificar elementos borrados cuando se hace click fuera del input
const checkDeletedOnBlur = () => {
  checkIfItemDeleted();
};

// Función para restaurar el ítem eliminado
const restoreDeletedItem = async () => {
  if (!deletedItemData.value) return;
  formDisabled.value = true;
  const name = props.props.form.name?.trim();
  if (!name) {
    formDisabled.value = false;
    deletedItemData.value = null;
    return;
  }

  loading.isActive = true;

  try {
    const restored = await itemStore.restore(
      name,
      props.props.search,
      currentBranchId.value,
    );

    if (restored.data && restored.data.data) {
      // Cerrar el drawer y resetear el formulario
      reset();

      // Mostrar mensaje de éxito
      toast.success($t("message.item_restored_successfully"));

      // Emitir evento para actualizar la lista en el componente padre (scroll y reset de página)
      emit("item-restored");
    }
  } catch (e) {
    toast.error($t("error.restore_failed"));
    formDisabled.value = false;
  } finally {
    loading.isActive = false;
  }
};

// Función para cancelar la restauración
const cancelRestore = () => {
  // Limpiar el input del nombre
  props.props.form.name = "";

  // Resetear el estado de restauración
  formDisabled.value = false;
  deletedItemData.value = null;
};


const validateAndFormatMinutesFn = (event) => {
  const formatMinutes = validateAndFormatMinutes(event.target.value);

  event.target.value = formatMinutes;
  props.props.form.food_prep = formatMinutes;

  // Limpiar error de food_prep si existe
  if (errors.value.food_prep) {
    delete errors.value.food_prep;
  }
};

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

const clearFieldError = (fieldName) => {
  if (errors.value[fieldName]) {
    delete errors.value[fieldName];
  }
};

const changeImageLocal = (e) => {
  image.value = e.target.files[0];
  // Limpiar error de imagen si existe
  if (errors.value.image) {
    delete errors.value.image;
  }
};

const validateForm = async () => {
  errors.value = {};

  try {
    // Preparar datos para validación
    const dataToValidate = {
      name: props.props.form.name,
      letter_section_id: props.props.form.letter_section_id,
      price: props.props.form.price,
      tax_id: props.props.form.tax_id,
      prepared_by: props.props.form.prepared_by,
      food_prep: props.props.form.food_prep,
      image: image.value,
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

const reset = () => {
  appService.sideDrawerHide();
  itemStore.reset();
  errors.value = {};

  props.props.form = {
    name: "",
    letter_section_id: null,
    price: "",
    tax_id: null,
    prepared_by: null,
    food_prep: 5,
    caution: "",
    description: "",
    status: statusEnum.ACTIVE,
    branch_id: null,
    order: 1,
  };

  image.value = "";
  // branchAvailability.value = "current"; // Reset a todas las sucursales por defecto

  // Limpiar la selección del item importado
  // selectedItem.value = null;

  // Limpiar el input file
  if (imageProperty.value) {
    imageProperty.value.value = "";
  }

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

  try {
    const fd = new FormData();

    fd.append("is_update", false);

    fd.append("name", props.props.form.name);

    fd.append(
      "letter_section_id",
      props.props.form.letter_section_id == null
        ? ""
        : props.props.form.letter_section_id,
    );

    // Asegurar que el precio sea una cadena antes de usar replace
    const priceValue =
      typeof props.props.form.price === "string"
        ? props.props.form.price.replace(",", ".")
        : String(props.props.form.price);

    fd.append("price", parseFloat(priceValue));

    fd.append(
      "tax_id",
      props.props.form.tax_id == null ? "" : props.props.form.tax_id,
    );

    fd.append("prepared_by", showSelectPrepared.value);
    fd.append("food_prep", props.props.form.food_prep);
    fd.append("image", image.value);
    fd.append("status", props.props.form.status);
    fd.append("branch_id", currentBranchId.value || "");
    fd.append("description", props.props.form.description);
    fd.append("caution", props.props.form.caution);
    fd.append("order", props.props.form.order);

    toast.info($t("message.loading_data_please_wait"));

    // Imprimir cada entrada de formData en la consola para debugging
    // for (const [key, value] of fd.entries()) {
    //   console.log(key, value);
    // }

    res = await itemStore.save({
      form: fd,
      search: props.props.search,
    });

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

watch(
  () => props.props.form.prepared_by,
  (newVal) => {
    if (!newVal) {
      showSelectPrepared.value = "";
      return;
    }

    const selectedOption = enums.preparedByArray.find((option) => {
      return option.id === newVal;
    });

    showSelectPrepared.value = selectedOption ? selectedOption.id : null;
  },
);

taxStore.fetchLists({
  order_column: "id",
  order_type: "asc",
});

// Watcher para limpiar datos de restauración cuando el nombre cambia
watch(
  () => props.props.form.name,
  (newName, oldName) => {
    // Limpiar datos de restauración cuando el nombre cambia completamente
    if (!newName || newName.trim() === "") {
      formDisabled.value = false;
      deletedItemData.value = null;
    }
  },
);

onMounted(async () => {
  loading.isActive = true;

  // Cargar datos de defaultAccess para obtener la sucursal actual
  await defaultAccessStore.fetchAccessData();

  loading.isActive = false;

  toastHandlerTenantStore.toastServiceTenant = toastService;
});
</script>

<template>
  <LoadingComponent :props="loading" />
  <SmSidebarModalCreateComponent :props="addButton" />

  <div id="sidebar" class="drawer">
    <div class="drawer-header">
      <h3 class="drawer-title">{{ $t("menu.items") }}</h3>
      <button class="fa-solid fa-xmark close-btn" @click="reset"></button>
    </div>
    <div class="drawer-body">
      <form @submit.prevent="save">
        <div class="form-row">
          <template v-if="deletedItemData">
            <div
              class="mb-4 w-full rounded-lg border border-blue-200 bg-gradient-to-r from-blue-50 to-indigo-50 p-4 shadow-sm"
            >
              <div class="flex items-start space-x-3">
                <div class="flex-1">
                  <div class="flex items-center justify-between">
                    <div>
                      <div>
                        <p class="mb-3 text-sm text-primary">
                          {{ $t("message.item_was_deleted_restore_it") }}
                        </p>
                      </div>

                      <div
                        class="inline-block rounded bg-primary-light px-2 py-1 text-xs text-primary"
                      >
                        <i class="fa-solid fa-info-circle mr-1"></i>
                        {{ $t("message.form_disabled_restore_first") }}
                      </div>
                    </div>

                    <div class="flex flex-col items-center space-y-2">
                      <button
                        type="button"
                        @click="restoreDeletedItem"
                        class="db-btn !w-full bg-primary py-2 text-white"
                      >
                        <i class="fa-solid fa-undo"></i>
                        <span>{{ $t("label.restore") }}</span>
                      </button>
                      <button
                        type="button"
                        @click="cancelRestore"
                        class="db-btn !w-full bg-placeholder py-2 text-white"
                      >
                        <i class="fa-solid fa-xmark"></i>
                        <span>{{ $t("label.cancel") }}</span>
                      </button>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </template>

          <!-- * Importar Item (Copiar) -->
          <!-- <div v-if="currentBranchId !== 1" class="form-col-12">
            <label for="item_id" class="db-field-title after:hidden">{{
              $t("label.import")
            }}</label>
            <Select
              id="item_id"
              v-model="selectedItem"
              filter
              :options="items"
              optionLabel="name"
              optionValue="id"
              :placeholder="$t('label.select_item_from_main_branch')"
              class="db-field-control"
              dropdownIcon="pi pi-sort-down-fill"
              @change="useItem"
            />
          </div> -->

          <!-- * Nombre -->
          <div class="form-col-12 sm:form-col-12">
            <label for="name" class="db-field-title required">{{
              $t("label.name")
            }}</label>
            <input
              v-model="props.props.form.name"
              type="text"
              id="name"
              class="db-field-control"
              :class="errors.name ? 'invalid' : ''"
              :disabled="formDisabled"
              @input="clearFieldError('name')"
              @blur="checkDeletedOnBlur"
              :placeholder="
                formDisabled ? $t('message.form_disabled_restore_first') : ''
              "
            />
            <small class="db-field-alert" v-if="errors.name">
              {{ errors.name[0] }}
            </small>
          </div>

          <!-- * Sección -->
          <div class="form-col-12 sm:form-col-12">
            <label for="item_section_id" class="db-field-title required"
              >Sección</label
            >
            <Select
              id="item_section_id"
              v-model="props.props.form.letter_section_id"
              :options="letterSections"
              optionLabel="name"
              optionValue="id"
              placeholder="--"
              class="db-field-control"
              :class="errors.letter_section_id ? 'invalid' : ''"
              dropdownIcon="pi pi-sort-down-fill"
              @change="clearFieldError('letter_section_id')"
              :disabled="formDisabled"
            />
            <small class="db-field-alert" v-if="errors.letter_section_id">{{
              errors.letter_section_id[0]
            }}</small>
          </div>

          <!-- * Precio -->
          <div class="form-col-12 sm:form-col-6">
            <label for="price" class="db-field-title required">{{
              $t("label.price")
            }}</label>
            <input
              v-model="props.props.form.price"
              v-bind:class="errors.price ? 'invalid' : ''"
              type="text"
              id="price"
              class="db-field-control"
              :class="formDisabled ? 'input-disabled-style' : ''"
              :placeholder="$t('label.should_be_a_number')"
              @input="validateAndFormatPriceLocal"
              :disabled="formDisabled"
            />
            <small class="db-field-alert" v-if="errors.price">{{
              errors.price[0]
            }}</small>
          </div>

          <!-- * IVA -->
          <div class="form-col-12 sm:form-col-6">
            <label for="tax_id" class="db-field-title required"
              >{{ $t("label.tax") }} ({{ $t("label.including") }})</label
            >

            <Select
              id="tax_id"
              :invalid="!!errors.tax_id"
              v-model="props.props.form.tax_id"
              :options="taxes"
              optionLabel="code"
              optionValue="id"
              placeholder="--"
              class="db-field-control"
              :class="errors.tax_id ? 'invalid' : ''"
              dropdownIcon="pi pi-sort-down-fill"
              @change="clearFieldError('tax_id')"
              :disabled="formDisabled"
            />
            <small class="db-field-alert" v-if="errors.tax_id">{{
              errors.tax_id[0]
            }}</small>
          </div>

          <!-- * Preparado por -->
          <div class="form-col-12 sm:form-col-6">
            <label for="prepared_by" class="db-field-title required">
              {{ $t("label.prepared_by") }}
            </label>
            <Select
              id="prepared_by"
              v-model="props.props.form.prepared_by"
              :options="enums.preparedByArray"
              optionLabel="name"
              optionValue="id"
              placeholder="--"
              class="db-field-control"
              :class="errors.prepared_by ? 'invalid' : ''"
              dropdownIcon="pi pi-sort-down-fill"
              @change="clearFieldError('prepared_by')"
              :disabled="formDisabled"
            />
            <small class="db-field-alert" v-if="errors.prepared_by">{{
              errors.prepared_by[0]
            }}</small>
          </div>

          <!-- * Tiempo de preparación -->
          <div class="form-col-12 sm:form-col-6">
            <label for="food_prep" class="db-field-title required">{{
              $t("label.preparation_time_minutes")
            }}</label>
            <input
              v-model="props.props.form.food_prep"
              type="text"
              min="1"
              id="food_prep"
              class="db-field-control"
              :class="[
                formDisabled ? 'input-disabled-style' : '',
                errors.food_prep ? 'invalid' : '',
              ]"
              :placeholder="$t('label.should_be_a_number')"
              @input="validateAndFormatMinutesFn"
              :disabled="formDisabled"
            />
            <small class="db-field-alert" v-if="errors.food_prep">{{
              errors.food_prep[0]
            }}</small>
          </div>

          <!-- * Precaución -->
          <div class="form-col-12">
            <label for="caution" class="db-field-title">{{
              $t("label.allergies_and_intolerances")
            }}</label>
            <textarea
              v-model="props.props.form.caution"
              v-bind:class="errors.caution ? 'invalid' : ''"
              id="caution"
              rows="2"
              class="db-field-control resize-none"
              :class="formDisabled ? 'input-disabled-style' : ''"
              :disabled="formDisabled"
            ></textarea>
            <small class="db-field-alert" v-if="errors.caution">{{
              errors.caution[0]
            }}</small>
          </div>

          <!-- * Descripción -->
          <div class="form-col-12">
            <label for="description" class="db-field-title">{{
              $t("label.description")
            }}</label>
            <textarea
              v-model="props.props.form.description"
              v-bind:class="errors.description ? 'invalid' : ''"
              id="description"
              class="db-field-control resize-none"
              :class="formDisabled ? 'input-disabled-style' : ''"
              :disabled="formDisabled"
            ></textarea>
            <small class="db-field-alert" v-if="errors.description">{{
              errors.description[0]
            }}</small>
          </div>

          <!-- * Imagen -->
          <div v-if="!formDisabled" class="form-col-12 sm:form-col-12">
            <label class="db-field-title required">
              {{ $t("label.image") }}
            </label>
            <input
              @change="changeImageLocal"
              v-bind:class="errors.image ? 'invalid' : ''"
              id="image"
              type="file"
              class="db-field-control"
              ref="imageProperty"
              accept="image/png, image/jpeg, image/jpg"
            />
            <small class="db-field-alert mt-1">{{
              $t("label.image_512")
            }}</small>
            <small class="db-field-alert" v-if="errors.image">{{
              errors.image[0]
            }}</small>
          </div>

          <div class="form-col-0 sm:form-col-6"></div>

          <!-- * Estado -->
          <div v-if="!formDisabled" class="form-col-12 sm:form-col-6">
            <label class="db-field-title">{{ $t("label.status") }}</label>
            <div class="db-field-radio-group">
              <div class="db-field-radio">
                <div class="custom-radio">
                  <input
                    type="radio"
                    v-model="props.props.form.status"
                    id="active"
                    :value="enums.statusEnum.ACTIVE"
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
                    type="radio"
                    class="custom-radio-field"
                    v-model="props.props.form.status"
                    id="inactive"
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

          <div class="col-12">
            <div class="mt-4 flex flex-wrap gap-3">
              <button
                v-if="!formDisabled"
                type="submit"
                class="db-btn bg-primary py-2 text-white"
                :disabled="disabledButtonSave || formDisabled"
              >
                <i class="lab lab-save"></i>
                <span>{{ $t("label.save") }}</span>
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
