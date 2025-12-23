<script setup>
import { reactive, ref, computed, watch, onMounted } from "vue";
import { useI18n } from "vue-i18n";
import MultiSelect from "primevue/multiselect";
import SmModalCreateComponent from "../../components/buttons/SmModalCreateComponent.vue";
import LoadingComponent from "../../components/LoadingComponent.vue";
import alertService from "../../../../services/alertService";
import appService from "../../../../services/appService";
import { usePaymentMethodStore } from "@/stores/paymentMethodStore";

const { t } = useI18n();

const paymentMethodStore = usePaymentMethodStore();
const paymentMethods = computed(() => paymentMethodStore.lists);
const pagination = computed(() => paymentMethodStore.pagination);
const paginationPage = computed(() => paymentMethodStore.page);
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
  title: t("button.add_payment_type"),
});

const paymentMethodOptions = ref([
  { name: "Tarjeta de débito" },
  { name: "Tarjeta de crédito" },
  { name: "Efectivo" },
]);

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

  // Comparación para el multiselect (array)
  if (Array.isArray(current.name) && Array.isArray(original.name)) {
    if (current.name.length !== original.name.length) return false;
    const sortedCurrent = [...current.name].sort();
    const sortedOriginal = [...original.name].sort();
    return JSON.stringify(sortedCurrent) === JSON.stringify(sortedOriginal);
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

const setOriginalForm = () => {
  // Crear una copia profunda del formulario actual
  originalForm.value = {
    name: [...props.props.form.name], // Copia profunda para el array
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
  errors.value = {};
  if (props.props) {
    props.props.form = {
      name: [],
    };
  }

  // Resetear el formulario original
  originalForm.value = {};
  hasChanges.value = false;

  setTimeout(() => {
    disabledButtonSave.value = false;
  }, 1500);
};

const emit = defineEmits(["paymentMethodSaved"]);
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

  errors.value = {}; // Limpiar errores previos

  try {
    loading.isActive = true;
    const res = await paymentMethodStore.save(props.props);

    if (res.status === 200 || res.status === 201) {
      reset();
      alertService.successFlip(
        originalForm.value && Object.keys(originalForm.value).length > 0 ? 1 : 0,
        t("menu.payment_types"),
      );
      // emitimos un evento para que el componente padre se actualice
      emit("paymentMethodSaved");
    }
  } catch (err) {
    errors.value = err.response?.data?.errors || {};
    setTimeout(() => {
      disabledButtonSave.value = false;
    }, 1500);
  } finally {
    loading.isActive = false;
  }
};

onMounted(async () => {
  // if(paymentMethods.value.length > 0) {
  //   props.props.form.name = paymentMethods.value.map(method => ({
  //     name: method.name,
  //   }));
  // }
  // console.log(props.props.form.name);
});
</script>

<template>
  <LoadingComponent :props="loading" />
  <SmModalCreateComponent :props="addButton" />

  <div id="modal" class="modal">
    <div class="modal-dialog">
      <div class="modal-header">
        <h3 class="modal-title">{{ $t("menu.payment_types") }}</h3>
        <button
          class="modal-close fa-solid fa-xmark text-xl text-slate-400 hover:text-red-500"
          @click="reset"
        ></button>
      </div>
      <div class="modal-body">
        <form @submit.prevent="save">
          <div class="form-row">
            <div class="form-col-12">
              <label for="name" class="db-field-title required">{{
                $t("label.name")
              }}</label>
              <MultiSelect
                v-model="props.props.form.name"
                :options="paymentMethodOptions"
                optionLabel="name"
                optionValue="name"
                :placeholder="$t('button.add_payment_type')"
                :class="errors?.name ? 'p-invalid' : ''"
                class="w-full"
              />
              <small class="db-field-alert" v-if="errors?.name">{{
                errors?.name[0]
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
