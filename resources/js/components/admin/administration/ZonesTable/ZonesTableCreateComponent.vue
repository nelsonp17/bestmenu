<script setup>
import SmModalCreateComponent from "../../components/buttons/SmModalCreateComponent.vue";
import LoadingComponent from "../../components/LoadingComponent.vue";
import statusEnum from "../../../../enums/modules/statusEnum";
import appService from "../../../../services/appService";
import { useZonesTableStore, useBackendGlobalStateStore } from "@/stores";
import { ref, reactive, computed, onMounted, watch } from "vue";
import { useI18n } from "vue-i18n";
import { useToastServiceTenant } from "@/services/useToastServiceTenant";
import { useToastHandlerTenantStore } from "@/stores/tenant/toast_handler";
import { useToast } from "vue-toastification";
import * as yup from "yup";

const { t: $t } = useI18n();
const zonesTableStore = useZonesTableStore();
const backendGlobalState = useBackendGlobalStateStore();
const toastHandlerTenantStore = useToastHandlerTenantStore();
const toastServiceTenant = useToastServiceTenant();
const toast = useToast();

const props = defineProps({
  props: {
    type: Object,
    required: true,
  },
  showButton: {
    type: Boolean,
    default: true,
  },
});

const disabledButtonSave = ref(false);

const loading = reactive({
  isActive: false,
});

const addButton = reactive({
  title: $t("button.add_zone"),
});

const enums = reactive({
  statusEnum: statusEnum,
  statusEnumArray: {
    [statusEnum.ACTIVE]: $t("label.active"),
    [statusEnum.INACTIVE]: $t("label.inactive"),
  },
});

const image = ref("");
const errors = ref({});
const imageProperty = ref(null);

// Estado para detectar cambios
const originalForm = ref({});
const hasChanges = ref(false);

const formDisabled = ref(false);
const deletedItemData = ref(null);

// Schema de validación con Yup
const validationSchema = yup.object({
  name: yup
    .string()
    .required($t("error.required"))
    .trim()
    .min(1, $t("error.required")),

  status: yup
    .number()
    .required($t("error.required"))
    .oneOf([statusEnum.ACTIVE, statusEnum.INACTIVE], $t("error.invalid_status")),

  description: yup
    .string()
    .trim(),
});

const branch = computed(() => {
  return backendGlobalState.branchShow;
});

// Computed para determinar si el botón debe estar deshabilitado
const isFormUnchanged = computed(() => {
  if (!originalForm.value || Object.keys(originalForm.value).length === 0) {
    return false; // Si no hay formulario original, no está deshabilitado
  }

  const current = props.props.form;
  const original = originalForm.value;

  // Comparar cada campo
  const fieldsToCompare = ["name", "status", "description"];

  // Verificar campos simples
  for (const field of fieldsToCompare) {
    if (current[field] !== original[field]) {
      return false; // Hay cambios
    }
  }

  // Verificar imagen (si se seleccionó una nueva imagen, hay cambios)
  if (image.value && image.value instanceof File) {
    return false; // Hay cambios en imagen
  }

  return true; // No hay cambios
});

// Watcher para detectar cambios en el formulario
watch(
  () => props.props.form,
  () => {
    hasChanges.value = !isFormUnchanged.value;
  },
  { deep: true }
);

// Watcher para detectar cambios en imagen
watch(
  () => image.value,
  () => {
    hasChanges.value = !isFormUnchanged.value;
  }
);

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

const changeImage = (e) => {
  image.value = e.target.files[0];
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
      status: props.props.form.status,
      description: props.props.form.description,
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
    status: props.props.form.status,
    description: props.props.form.description,
  };
  // La imagen original no se guarda porque siempre será nueva al crear/editar
};

const reset = () => {
  appService.modalHide();
  zonesTableStore.reset();
  errors.value = {};
  props.props.form = {
    name: "",
    description: "",
    status: statusEnum.ACTIVE,
  };

  if (image.value) {
    image.value = "";
    if (imageProperty.value) {
      imageProperty.value.value = null;
    }
  }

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

  // Si no hay cambios y estamos editando, no hacer nada
  if (
    originalForm.value &&
    Object.keys(originalForm.value).length > 0 &&
    isFormUnchanged.value
  ) {
    return;
  }

  loading.isActive = true;

  try {
    // toast.info($t("message.loading_data_please_wait"));

    const fd = new FormData();
    if (image.value && image.value instanceof File) {
      fd.append("image", image.value);
    }

    fd.append("name", props.props.form.name);
    fd.append("status", props.props.form.status);
    fd.append("description", props.props.form.description);
    fd.append("branch_id", branch.value.id);

    res = await zonesTableStore.save({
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
    loading.isActive = false;
    toastHandlerTenantStore.handleAlertRes(res);
  }
};

const checkDeletedOnBlur = () => {
  checkIfZoneDeleted();
};

const checkIfZoneDeleted = async () => {
  const name = props.props.form.name?.trim();
  if (!name) {
    formDisabled.value = false;
    deletedItemData.value = null;
    return;
  }
  loading.isActive = true;
  try {
    const response = await zonesTableStore.checkIfZoneDeleted(
      name,
      branch.value.id,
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
    const restored = await zonesTableStore.restore(name, branch.value.id, props.props.search);
    if (restored.data && restored.data.data) {
      // Cerrar el drawer y resetear el formulario
      reset();

      // Mostrar mensaje de éxito
      toast.success($t("message.zone_restored"));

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

// Exponer función para que el componente padre pueda establecer el formulario original al editar
const initializeForEdit = () => {
  setOriginalForm();
};

// Hacer la función disponible para el componente padre
defineExpose({
  initializeForEdit,
});

onMounted(async () => {
  toastHandlerTenantStore.toastServiceTenant = toastServiceTenant;
});
</script>

<template>
  <LoadingComponent :props="loading" />
  <SmModalCreateComponent v-if="showButton" :props="addButton" />

  <div id="modal" class="modal">
    <div class="modal-dialog">
      <div class="modal-header">
        <h3 class="modal-title">{{ $t("menu.table_area") }}</h3>
        <button
          class="modal-close fa-solid fa-xmark text-xl text-slate-400 hover:text-red-500"
          @click="reset"
        ></button>
      </div>
      <div class="modal-body">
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
                        class="db-btn bg-primary py-2 text-white !w-full"
                      >
                        <i class="fa-solid fa-undo"></i>
                        <span>{{ $t("label.restore") }}</span>
                      </button>
                      <button
                        type="button"
                        @click="cancelRestore"
                        class="db-btn bg-placeholder py-2 text-white !w-full"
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
            <div class="form-col-12">
              <label for="name" class="db-field-title required">{{
                $t("label.name")
              }}</label>
              <input
                v-model="props.props.form.name"
                v-bind:class="errors?.name ? 'invalid' : ''"
                type="text"
                id="name"
                class="db-field-control"
                @input="clearFieldError('name')"
                @blur="checkDeletedOnBlur"
                :disabled="formDisabled"
              />
              <small class="db-field-alert" v-if="errors?.name">{{
                errors?.name[0]
              }}</small>
            </div>

            <div class="form-col-12 sm:form-col-6">
              <label for="image" class="db-field-title"
                >{{ $t("label.image") }} (74px,48px)</label
              >
              <input
                @change="changeImage"
                v-bind:class="errors?.image ? 'invalid' : ''"
                id="image"
                type="file"
                class="db-field-control"
                ref="imageProperty"
                accept="image/png, image/jpeg, image/jpg"
                :disabled="formDisabled"
              />
              <small class="db-field-alert" v-if="errors?.image">{{
                errors?.image[0]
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
                      @change="clearFieldError('status')"
                      :disabled="formDisabled"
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
                      @change="clearFieldError('status')"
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

            <div class="form-col-12">
              <label for="description" class="db-field-title">{{
                $t("label.description")
              }}</label>
              <textarea
                v-model="props.props.form.description"
                v-bind:class="errors?.description ? 'invalid' : ''"
                id="description"
                class="db-field-control"
                @input="clearFieldError('description')"
                :disabled="formDisabled"
              ></textarea>
              <small class="db-field-alert" v-if="errors?.description">{{
                errors?.description[0]
              }}</small>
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
                    (isFormUnchanged &&
                    originalForm &&
                    Object.keys(originalForm).length > 0) || formDisabled
                      ? 'cursor-not-allowed bg-gray-400'
                      : 'bg-primary'
                  "
                  :disabled="disabledButtonSave || formDisabled"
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
              </div>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>

