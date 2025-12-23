<script setup>
import SmSidebarModalCreateComponent from "../components/buttons/SmSidebarModalCreateComponent.vue";
import LoadingComponent from "../components/LoadingComponent.vue";
import itemTypeEnum from "../../../enums/modules/itemTypeEnum";
import statusEnum from "../../../enums/modules/statusEnum";
import appService from "../../../services/appService";
import Select from "primevue/select";
import { validateAndFormatPrice } from "@/tools/validated";
import { ref, reactive, computed, onMounted, watch } from "vue";
import { useI18n } from "vue-i18n";
import { useTaxStore } from "../../../stores/tax.js";
import { useMenuFoodStore } from "../../../stores/menuFood.js";
import { useToastHandlerTenantStore } from "@/stores/tenant/toast_handler";
import { useToastServiceTenant } from "@/services/useToastServiceTenant";
import { useToast } from "vue-toastification";
import { useDefaultAccessStore } from "../../../stores/defaultAccess.js";
import * as yup from "yup";

const { t: $t } = useI18n();

const taxStore = useTaxStore();
const menuFoodStore = useMenuFoodStore();
const toastHandlerTenantStore = useToastHandlerTenantStore();
const toastService = useToastServiceTenant();
const toast = useToast();
const defaultAccessStore = useDefaultAccessStore();

const disabledButtonSave = ref(false);
const loading = reactive({ isActive: false });
const addButton = reactive({ title: $t("button.add_menu") });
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

  image: yup
    .mixed()
    .required($t("error.required"))
    .test("fileRequired", $t("error.required"), function (value) {
      return value && value instanceof File;
    }),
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
});

const image = ref("");
const errors = ref({});

const taxes = computed(() => taxStore.lists);

const emit = defineEmits(["menu-restored"]);
const props = defineProps(["props"]);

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
      price: props.props.form.price,
      tax_id: props.props.form.tax_id,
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
  menuFoodStore.reset();
  errors.value = {};

  props.props.form = {
    name: "",
    price: "",
    tax_id: null,
    food_prep: 1,
    caution: "",
    description: "",
    status: statusEnum.ACTIVE,
    branch_id: null,
    order: 1,
  };

  image.value = "";
  // branchAvailability.value = "current"; // Reset a todas las sucursales por defecto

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
    // loading.isActive = true;
    const fd = new FormData();

    fd.append("name", props.props.form.name);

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

    fd.append("image", image.value);
    fd.append("status", props.props.form.status);
    fd.append("branch_id", currentBranchId.value || "");
    fd.append("description", props.props.form.description);
    fd.append("caution", props.props.form.caution);
    fd.append("food_prep", props.props.form.food_prep);
    fd.append("order", props.props.form.order);

    toast.info($t("message.loading_data_please_wait"));

    // Imprimir cada entrada de formData en la consola para debugging
    // for (const [key, value] of fd.entries()) {
    //   console.log(key, value);
    // }

    res = await menuFoodStore.save({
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

const formDisabled = ref(false);
const deletedMenuFoodData = ref(null);

// Función para consultar si el menú está eliminado
const checkIfMenuFoodDeleted = async () => {
  const name = props.props.form.name?.trim();
  if (!name) {
    formDisabled.value = false;
    deletedMenuFoodData.value = null;
    return;
  }

  // Mostrar indicador de carga mientras busca
  loading.isActive = true;

  try {
    const response = await menuFoodStore.checkIfMenuFoodDeleted(
      name,
      currentBranchId.value,
    );
    if (response.status == 200 && response.data?.data) {
      deletedMenuFoodData.value = response;
      formDisabled.value = true;
    } else {
      formDisabled.value = false;
      deletedMenuFoodData.value = null;
    }
  } catch (e) {
    formDisabled.value = false;
    deletedMenuFoodData.value = null;
  } finally {
    loading.isActive = false;
  }
};

// Función para verificar elementos borrados cuando se hace click fuera del input
const checkDeletedOnBlur = () => {
  checkIfMenuFoodDeleted();
};

const restoreDeletedMenuFood = async () => {
  if (!deletedMenuFoodData.value) return;
  formDisabled.value = true;
  const name = props.props.form.name?.trim();
  if (!name) {
    formDisabled.value = false;
    deletedMenuFoodData.value = null;
    return;
  }

  loading.isActive = true;

  try {
    const restored = await menuFoodStore.restore(
      name,
      props.props.search,
      currentBranchId.value,
    );

    if (restored.data && restored.data.data) {
      // Cerrar el drawer y resetear el formulario
      reset();

      // Mostrar mensaje de éxito
      toast.success($t("message.menu_restored_successfully"));

      // Emitir evento para actualizar la lista en el componente padre (scroll y reset de página)
      emit("menu-restored");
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
  deletedMenuFoodData.value = null;
};

onMounted(() => {
  loading.isActive = true;

  // Cargar datos de defaultAccess para obtener la sucursal actual
  defaultAccessStore.fetchAccessData().finally(() => {
    // Continuar con la carga de impuestos después de obtener defaultAccess
    taxStore
      .fetchLists({
        order_column: "id",
        order_type: "asc",
      })
      .finally(() => {
        loading.isActive = false;
      });
  });

  toastHandlerTenantStore.toastServiceTenant = toastService;
});

// Watcher para limpiar datos de restauración cuando el nombre cambia
watch(
  () => props.props.form.name,
  (newName, oldName) => {
    // Limpiar datos de restauración cuando el nombre cambia completamente
    if (!newName || newName.trim() === "") {
      formDisabled.value = false;
      deletedMenuFoodData.value = null;
    }
  },
);
</script>

<template>
  <LoadingComponent :props="loading" />
  <SmSidebarModalCreateComponent :props="addButton" />

  <div id="sidebar" class="drawer">
    <div class="drawer-header">
      <h3 class="drawer-title">
        {{ $t("menu.menu_foods") }}
      </h3>
      <button class="fa-solid fa-xmark close-btn" @click="reset"></button>
    </div>
    <div class="drawer-body">
      <form @submit.prevent="save">
        <div class="form-row">
          <template v-if="deletedMenuFoodData">
            <div
              class="mb-4 w-full rounded-lg border border-blue-200 bg-gradient-to-r from-blue-50 to-indigo-50 p-4 shadow-sm"
            >
              <div class="flex items-start space-x-3">
                <div class="flex-1">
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
                    @click="restoreDeletedMenuFood"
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
          </template>
          <!-- Nombre -->
          <div class="form-col-12 sm:form-col-12">
            <label for="name" class="db-field-title required">{{
              $t("label.name")
            }}</label>
            <input
              v-model="props.props.form.name"
              v-bind:class="errors.name ? 'invalid' : ''"
              :disabled="formDisabled"
              type="text"
              id="name"
              class="db-field-control"
              @input="clearFieldError('name')"
              @blur="checkDeletedOnBlur"
              :placeholder="
                formDisabled ? $t('message.form_disabled_restore_first') : ''
              "
            />
            <small class="db-field-alert" v-if="errors.name">{{
              errors.name[0]
            }}</small>
          </div>

          <div class="form-col-12 sm:form-col-6">
            <label for="price" class="db-field-title required">{{
              $t("label.price")
            }}</label>
            <input
              v-model="props.props.form.price"
              v-bind:class="errors.price ? 'invalid' : ''"
              :disabled="formDisabled"
              type="text"
              id="price"
              class="db-field-control"
              :class="formDisabled ? 'input-disabled-style' : ''"
              :placeholder="$t('label.should_be_a_number')"
              @input="validateAndFormatPriceLocal"
            />
            <small class="db-field-alert" v-if="errors.price">{{
              errors.price[0]
            }}</small>
          </div>

          <div class="form-col-12 sm:form-col-6">
            <label for="tax_id" class="db-field-title required">
              {{ $t("label.tax") }} ({{ $t("label.including") }})
            </label>
            <Select
              id="tax_id"
              :invalid="!!errors.tax_id"
              v-model="props.props.form.tax_id"
              :options="taxes"
              :disabled="formDisabled"
              optionLabel="code"
              optionValue="id"
              placeholder="--"
              inputId="tax_id"
              class="db-field-control"
              :class="errors.tax_id ? 'invalid' : ''"
              dropdownIcon="pi pi-sort-down-fill"
              @change="clearFieldError('tax_id')"
            />
            <small class="db-field-alert" v-if="errors.tax_id">{{
              errors.tax_id[0]
            }}</small>
          </div>

          <div class="form-col-12">
            <label for="caution" class="db-field-title">{{
              $t("label.allergies_and_intolerances")
            }}</label>
            <textarea
              v-model="props.props.form.caution"
              v-bind:class="errors.caution ? 'invalid' : ''"
              :disabled="formDisabled"
              id="caution"
              rows="2"
              class="db-field-control resize-none"
              :class="formDisabled ? 'input-disabled-style' : ''"
            ></textarea>
            <small class="db-field-alert" v-if="errors.caution">{{
              errors.caution[0]
            }}</small>
          </div>

          <!-- Descripción -->
          <div class="form-col-12">
            <label for="description" class="db-field-title">{{
              $t("label.description")
            }}</label>
            <textarea
              v-model="props.props.form.description"
              v-bind:class="errors.description ? 'invalid' : ''"
              :disabled="formDisabled"
              id="description"
              class="db-field-control resize-none"
              :class="formDisabled ? 'input-disabled-style' : ''"
            ></textarea>
            <small class="db-field-alert" v-if="errors.description">{{
              errors.description[0]
            }}</small>
          </div>

          <div v-if="!formDisabled" class="form-col-12 sm:form-col-12">
            <label class="db-field-title required">{{
              $t("label.image")
            }}</label>
            <input
              @change="changeImageLocal"
              v-bind:class="errors.image ? 'invalid' : ''"
              :disabled="formDisabled"
              id="image"
              type="file"
              class="db-field-control"
              :class="formDisabled ? 'input-disabled-style' : ''"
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

          <div v-if="!formDisabled" class="form-col-0 sm:form-col-6"></div>

          <!-- * Todos los locales o Local actual -->
          <!-- <div v-if="currentBranchId === 1" class="form-col-12 sm:form-col-6">
            <label class="db-field-title">
              {{ $t("label.active_in_branch") }}
            </label>
            <div class="db-field-radio-group">
              <div class="db-field-radio">
                <div class="custom-radio">
                  <input
                    type="radio"
                    class="custom-radio-field"
                    v-model="branchAvailability"
                    id="current_branch"
                    value="current"
                  />
                  <span class="custom-radio-span"></span>
                </div>
                <label for="current_branch" class="db-field-label">{{
                  $t("label.current")
                }}</label>
              </div>
              <div class="db-field-radio">
                <div class="custom-radio">
                  <input
                    type="radio"
                    v-model="branchAvailability"
                    id="all_branches"
                    value="all"
                    class="custom-radio-field"
                  />
                  <span class="custom-radio-span"></span>
                </div>
                <label for="all_branches" class="db-field-label">{{
                  $t("label.all_branches")
                }}</label>
              </div>
            </div>
          </div> -->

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
                    :disabled="formDisabled"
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
                    :disabled="formDisabled"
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

.p-highlight .p-checkbox-box {
  background-color: #1671ff;
}
:root {
  --primary-color: #1671ff;
}

.p-checkbox-box {
  border: 1px solid #96a5b9;
}

#multi-selector {
  height: 2.5rem;
  width: 100%;
  border-radius: 0.375rem;
  border-width: 1px;
  font-size: 0.8rem;
  --tw-border-opacity: 1;
  border-color: rgb(229 231 235 / var(--tw-border-opacity));
  --tw-bg-opacity: 1;
  background-color: rgb(255 255 255 / var(--tw-bg-opacity));
  padding-bottom: 2px;
  font-family:
    Public Sans,
    sans-serif;
  transition-property:
    color,
    background-color,
    border-color,
    text-decoration-color,
    fill,
    stroke,
    opacity,
    box-shadow,
    transform,
    filter,
    -webkit-backdrop-filter;
  transition-property:
    color, background-color, border-color, text-decoration-color, fill, stroke,
    opacity, box-shadow, transform, filter, backdrop-filter;
  transition-property:
    color,
    background-color,
    border-color,
    text-decoration-color,
    fill,
    stroke,
    opacity,
    box-shadow,
    transform,
    filter,
    backdrop-filter,
    -webkit-backdrop-filter;
  transition-property: all;
  transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
  transition-duration: 300ms;
  transition-timing-function: linear;
}
</style>
