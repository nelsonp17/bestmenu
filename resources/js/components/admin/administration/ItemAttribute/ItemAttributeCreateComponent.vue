<script setup>
import { reactive, ref, computed, watch } from "vue";
import { useI18n } from "vue-i18n";
import SmModalCreateComponent from "../../components/buttons/SmModalCreateComponent.vue";
import LoadingComponent from "../../components/LoadingComponent.vue";
import statusEnum from "../../../../enums/modules/statusEnum";
import alertService from "../../../../services/alertService";
import appService from "../../../../services/appService";
import { useItemAttributeStore } from "@/stores/itemAttribute";
import { useBranchStore } from "@/stores/branch";

const { t } = useI18n();

const props = defineProps({
  props: {
    type: Object,
    required: true,
  },
});

const loading = reactive({
  isActive: false,
});

const addButton = reactive({
  title: t("button.add_item_attribute"),
});

const enums = {
  statusEnum: statusEnum,
  statusEnumArray: {
    [statusEnum.ACTIVE]: t("label.active"),
    [statusEnum.INACTIVE]: t("label.inactive"),
  },
};

const errors = ref({});
const disabledButtonSave = ref(false);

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
  const fieldsToCompare = ['name', 'status'];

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

const itemAttributeStore = useItemAttributeStore();
const branchStore = useBranchStore();

const setOriginalForm = () => {
  // Crear una copia profunda del formulario actual
  originalForm.value = {
    name: props.props.form.name,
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
  itemAttributeStore.reset();
  errors.value = {};
  if (props.props) {
    props.props.form = {
      name: "",
      status: statusEnum.ACTIVE,
    };
  }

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

  let res;
  errors.value = {}; // Limpiar errores previos

  try {
    const tempId = itemAttributeStore.temp.temp_id;
    loading.isActive = true;
    res = await itemAttributeStore.save(props.props, branchStore.currentBranch.id);

    if (res.status === 200 || res.status === 201) {
      reset();
      alertService.successFlip(
        tempId === null ? 0 : 1,
        t("menu.item_attributes"),
      );
    }
  } catch (err) {
    res = err;
    errors.value = err.response?.data?.errors || {};
    setTimeout(() => {
      disabledButtonSave.value = false;
    }, 1500);
  } finally {
    loading.isActive = false;
  }
};
</script>

<template>
  <LoadingComponent :props="loading" />
  <SmModalCreateComponent :props="addButton" />

  <div id="modal" class="modal">
    <div class="modal-dialog">
      <div class="modal-header">
        <h3 class="modal-title">{{ $t("menu.item_attributes") }}</h3>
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
                v-bind:class="errors?.name ? 'invalid' : ''"
                type="text"
                id="name"
                class="db-field-control"
              />
              <small class="db-field-alert" v-if="errors?.name">{{
                errors?.name[0]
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
