<script setup>
import LoadingComponent from "../../components/LoadingComponent.vue";
import appService from "../../../../services/appService";
import statusEnum from "../../../../enums/modules/statusEnum";
import Select from "primevue/select";
import { ref, reactive, computed, onMounted, watch } from "vue";
import { useItemStore } from "../../../../stores/item";
import { useItemAddonStore } from "../../../../stores/itemAddon";
import { useItemVariationStore } from "../../../../stores/itemVariation";
import { useI18n } from "vue-i18n";
import { useToastServiceTenant } from "@/services/useToastServiceTenant";
import { useToastHandlerTenantStore } from "@/stores/tenant/toast_handler";
import * as yup from "yup";

const { t: $t } = useI18n();

const itemStore = useItemStore();
const itemAddonStore = useItemAddonStore();
const itemVariationStore = useItemVariationStore();
const toastService = useToastServiceTenant();
const toastHandlerTenantStore = useToastHandlerTenantStore();

const props = defineProps(["props"]);

// Schema de validación con Yup
const validationSchema = yup.object({
  addon_item_id: yup
    .mixed()
    .required($t("error.required"))
    .nullable()
    .test("is-selected", $t("error.required"), function (value) {
      return value !== null && value !== undefined && value !== "";
    })
    .test("item-exists", $t("error.no_items_available"), function (value) {
      // Verificar que existan items disponibles
      if (items.value.length === 0) {
        return this.createError({
          message: $t("error.no_items_available"),
        });
      }
      return true;
    }),
});

const disabledButtonSave = ref(false);

const loading = reactive({
  isActive: false,
});

const addButton = computed(() => {
  return {
    title: $t("button.add_addon"),
  };
});

const errors = ref({});
const variations = ref([]);

const items = computed(() => {
  return itemStore.lists;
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

  // Comparar campos básicos
  if (current.addon_item_id !== original.addon_item_id) {
    return false; // Hay cambios
  }

  // Comparar el objeto de variaciones
  const currentVarKeys = Object.keys(current.addon_item_variation || {});
  const originalVarKeys = Object.keys(original.addon_item_variation || {});

  if (currentVarKeys.length !== originalVarKeys.length) {
    return false;
  }

  for (const key of currentVarKeys) {
    if (
      current.addon_item_variation[key] !== original.addon_item_variation[key]
    ) {
      return false;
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

const add = () => {
  appService.modalShow("#addonModal");
};

const clearFieldError = (fieldName) => {
  if (errors.value[fieldName]) {
    delete errors.value[fieldName];
  }
};

const setOriginalForm = () => {
  // Crear una copia profunda del formulario actual
  originalForm.value = {
    addon_item_id: props.props.form.addon_item_id,
    addon_item_variation: JSON.parse(
      JSON.stringify(props.props.form.addon_item_variation || {}),
    ),
  };
};

// Función para cargar variaciones desde el componente padre
const loadVariations = (variationsData, selectedVariations) => {
  // Asegurarse de que variationsData sea un array
  if (Array.isArray(variationsData)) {
    variations.value = variationsData;
  } else {
    variations.value = [];
  }

  // Asegurarse de que selectedVariations sea un objeto
  if (selectedVariations && typeof selectedVariations === "object") {
    // Asegurarse de que props.props.form.addon_item_variation esté inicializado
    props.props.form.addon_item_variation = { ...selectedVariations };
  } else {
    props.props.form.addon_item_variation = {};
  }
};

// Exponer función para que el componente padre pueda establecer el formulario original al editar
const initializeForEdit = () => {
  setOriginalForm();
};

// Hacer la función disponible para el componente padre
defineExpose({
  initializeForEdit,
  loadVariations,
});

const variation = async (id) => {
  if (!id) {
    variations.value = [];
    return;
  }

  try {
    props.props.form.addon_item_variation = {};
    errors.value = {};

    const res = await itemVariationStore.listGroupByAttributesFn({
      id: id,
      paginate: 0,
      order_column: "id",
      order_type: "asc",
      vuex: false,
    });

    if (res && res.data && res.data.data) {
      variations.value = res.data.data;
    } else {
      variations.value = [];
    }

    // Limpiar el error de addon_item_id si existe
    clearFieldError("addon_item_id");
  } catch (err) {
    variations.value = [];
    toastHandlerTenantStore.handleAlertRes(err);
  }
};

const validateForm = async () => {
  errors.value = {};

  try {
    // Preparar datos para validación
    const dataToValidate = {
      addon_item_id: props.props.form.addon_item_id,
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
  appService.modalHide("#addonModal");
  itemAddonStore.reset();

  errors.value = {};
  variations.value = [];
  props.props.form = {
    addon_item_id: null,
    addon_item_variation: {},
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

    // Crear una copia del formulario para no modificar el original
    const formData = {
      addon_item_id: props.props.form.addon_item_id,
      addon_item_variation: props.props.form.addon_item_variation,
    };

    // Convertir las variaciones a JSON string para enviar al servidor
    if (formData.addon_item_variation) {
      formData.addon_item_variation = JSON.stringify(
        formData.addon_item_variation,
      );
    }

    // Crear un objeto con la misma estructura que props.props pero con el formulario modificado
    const payload = {
      ...props.props,
      form: formData,
    };

    res = await itemAddonStore.save(payload);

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

onMounted(async () => {
  toastHandlerTenantStore.toastServiceTenant = toastService;

  try {
    loading.isActive = true;
    await itemStore.fetchLists({
      paginate: 0,
      order_column: "id",
      order_type: "asc",
      status: statusEnum.ACTIVE,
      except: props.props.id,
    });
    loading.isActive = false;
  } catch (err) {
    loading.isActive = false;
    toastHandlerTenantStore.handleAlertRes(err);
  }
});
</script>

<template>
  <LoadingComponent :props="loading" />

  <button
    type="button"
    @click="add"
    data-modal="#addonModal"
    class="db-btn h-[37px] bg-primary text-white"
  >
    <i class="lab lab-add-circle-line"></i>
    <span>{{ addButton.title }}</span>
  </button>

  <div id="addonModal" class="modal">
    <div class="modal-dialog">
      <div class="modal-header">
        <h3 class="modal-title">{{ $t("menu.addons") }}</h3>
        <button
          class="modal-close fa-solid fa-xmark text-xl text-slate-400 hover:text-red-500"
          @click="reset"
        ></button>
      </div>
      <div class="modal-body">
        <form @submit.prevent="save">
          <div class="form-row">
            <div class="form-col-12 sm:form-col-6">
              <label for="addon_item_id" class="db-field-title required">
                {{ $t("label.addon_item") }}
              </label>
              <Select
                :filter="true"
                id="addon_item_id"
                v-model="props.props.form.addon_item_id"
                :options="items"
                optionLabel="name"
                optionValue="id"
                placeholder="--"
                class="db-field-control"
                :class="errors.addon_item_id ? 'invalid' : ''"
                dropdownIcon="pi pi-sort-down-fill"
                @change="variation($event.value)"
              />
              <small class="db-field-alert" v-if="errors.addon_item_id">
                {{ errors.addon_item_id[0] }}
              </small>
            </div>

            <!-- <template v-if="variations.length > 0">
              <div
                class="form-col-12 sm:form-col-6"
                v-for="variation in variations"
                :key="variation"
              >
                <label
                  :for="'addon_item_id_' + variation.item_attribute_id"
                  class="db-field-title"
                >
                  {{ variation.name }}
                </label>

                <select
                  class="db-field-control f-b-custom-select"
                  :id="'addon_item_id_' + variation.item_attribute_id"
                  v-model="
                    props.props.form.addon_item_variation[
                      variation.item_attribute_id
                    ]
                  "
                >
                  <option value="0">--</option>
                  <option
                    v-for="child in variation.children"
                    :key="child.id"
                    :value="child.id"
                  >
                    {{ child.name }}
                  </option>
                </select>
              </div>
            </template> -->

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
                    loading.isActive ||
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
