<script setup>
import SmSidebarModalCreateComponent from "../components/buttons/SmSidebarModalCreateComponent.vue";
import Datepicker from "@vuepic/vue-datepicker";
import "@vuepic/vue-datepicker/dist/main.css";
import LoadingComponent from "../components/LoadingComponent.vue";
import statusEnum from "../../../enums/modules/statusEnum";
import appService from "../../../services/appService";
import dayjs from "dayjs";
import Select from "primevue/select";
import { ref, reactive, computed, onMounted, onUnmounted, watch } from "vue";
import {
  useMenuFoodStore,
  useOfferStore,
  useItemStore,
  useBranchStore,
} from "@/stores";
import { useI18n } from "vue-i18n";
import { validateAndFormatPrice } from "@/tools/validated";
import * as yup from "yup";
import { useToastServiceTenant } from "@/services/useToastServiceTenant";
import { useToastHandlerTenantStore } from "@/stores/tenant/toast_handler";
import { useToast } from "vue-toastification";
import { useDatepickerLocale } from "@/utils/composables/useDatepickerLocale";
import { getCustomDatepickerConfig, getMinDateForEndDate } from "@/config/datepickerConfig";

const { t: $t } = useI18n();
const menuFoodStore = useMenuFoodStore();
const itemStore = useItemStore();
const offerStore = useOfferStore();
const branchStore = useBranchStore();
const toastService = useToastServiceTenant();
const toastHandlerTenantStore = useToastHandlerTenantStore();
const toast = useToast();
const { datepickerLocale } = useDatepickerLocale();

// Configuración para deshabilitar solo fechas pasadas
const datepickerConfig = getCustomDatepickerConfig();

// Función para validar fechas en tiempo real
const validateDateRange = (selectedDate, isEndDate = false) => {
  if (!selectedDate) return true;

  if (isEndDate && props.props.form.start_date) {
    // Para fecha final, debe ser posterior a la fecha inicial (al menos 1 minuto)
    const startDate = dayjs(props.props.form.start_date);
    const endDate = dayjs(selectedDate);
    return endDate.isAfter(startDate);
  }

  if (!isEndDate && props.props.form.end_date) {
    // Para fecha inicial, debe ser anterior a la fecha final
    const startDate = dayjs(selectedDate);
    const endDate = dayjs(props.props.form.end_date);
    return startDate.isBefore(endDate);
  }

  return true;
};

// Función para obtener la fecha mínima para el datepicker de fecha final
const getMinDateForEndDateLocal = () => {
  return getMinDateForEndDate(props.props.form.start_date);
};

const loading = ref({
  isActive: false,
});

const branchId = computed(() => branchStore.currentBranch?.id);

const isFormReady = computed(() => !!branchId.value);

const disabledButtonSave = ref(false);

const addButton = reactive({
  title: $t("button.add_offer"),
  sideDrawer: "#offerCreateComponent",
});

const enums = reactive({
  statusEnum: statusEnum,
  statusEnumArray: {
    [statusEnum.ACTIVE]: $t("label.active"),
    [statusEnum.INACTIVE]: $t("label.inactive"),
  },
});

const image = ref("");
const selectedItemImage = ref("");
const errors = ref({});
const listAsSelected = ref([]);
const showListAsSelected = ref(null);
const imageProperty = ref(null);

// Estado para detectar cambios
const originalForm = ref({});
const hasChanges = ref(false);

const optionListFetch = reactive({
  paginate: 1,
  order_column: "id",
  order_type: "asc",
  status: statusEnum.ACTIVE,
});

const categoryOptions = ref([
  { name: $t("label.menu"), id: 2 },
  { name: $t("label.item"), id: 1 },
]);

const serviceOptions = ref([
  { name: "Todos los servicios", id: "all" },
  { name: "En mesa", id: "dine_in" },
  { name: "Recoger", id: "takeaway" },
]);

const props = defineProps({
  props: {
    type: Object,
    required: true,
  },
});

// Schema de validación con Yup
const validationSchema = yup.object({
  category_id: yup
    .mixed()
    .required($t("error.required"))
    .test("is-selected", $t("error.required"), function (value) {
      return value !== null && value !== undefined && value !== "";
    }),

  name: yup
    .string()
    .required($t("error.required"))
    .trim()
    .test("is-not-empty", $t("error.required"), function (value) {
      return value && value.trim() !== "";
    }),

  amount: yup
    .string()
    .required($t("error.required"))
    .trim()
    .test("is-valid-amount", $t("error.numeric"), function (value) {
      if (!value || value.trim() === "") {
        return true; // Dejar que required() maneje los campos vacíos
      }
      // Convertir coma a punto para validación numérica
      const amount = parseFloat(value.replace(",", "."));
      return !isNaN(amount) && amount > 0;
    }),

  discount: yup
    .string()
    .required($t("error.required"))
    .trim()
    .test("is-valid-discount", $t("error.numeric"), function (value) {
      if (!value || value.trim() === "") {
        return true; // Dejar que required() maneje los campos vacíos
      }
      // Convertir coma a punto para validación numérica
      const discount = parseFloat(value.replace(",", "."));
      return !isNaN(discount) && discount > 0;
    }),

  start_date: yup
    .mixed()
    .required($t("error.required"))
    .test("is-valid-date", $t("error.required"), function (value) {
      return value !== null && value !== undefined && value !== "";
    })
    .test(
      "is-future-date",
      $t("error.start_date_must_be_future"),
      function (value) {
        if (!value) return true; // Dejar que required() maneje los valores vacíos

        const startDate = dayjs(value);
        const now = dayjs();

        // Permitir fechas desde hoy en adelante (incluyendo el día actual)
        return startDate.isAfter(now.subtract(1, "day"));
      },
    ),

  end_date: yup
    .mixed()
    .required($t("error.required"))
    .test("is-valid-date", $t("error.required"), function (value) {
      return value !== null && value !== undefined && value !== "";
    })
    .test(
      "is-after-start-date",
      $t("error.end_date_must_be_after_start"),
      function (value) {
        if (!value || !this.parent.start_date) return true; // Dejar que required() maneje los valores vacíos

        const startDate = dayjs(this.parent.start_date);
        const endDate = dayjs(value);

        // La fecha final debe ser posterior a la fecha inicial (al menos 1 minuto después)
        return endDate.isAfter(startDate);
      },
    ),
});

// Computed para determinar si el botón debe estar deshabilitado
const isFormUnchanged = computed(() => {
  if (!originalForm.value || Object.keys(originalForm.value).length === 0) {
    return false; // Si no hay formulario original, no está deshabilitado
  }

  const current = props.props.form;
  const original = originalForm.value;

  // Comparar cada campo
  const fieldsToCompare = [
    "category_id",
    "name",
    "amount",
    "discount",
    "start_date",
    "end_date",
    "status",
    "service_id",
  ];

  // Verificar campos simples
  for (const field of fieldsToCompare) {
    let currentValue = current[field];
    let originalValue = original[field];

    // Para fechas, convertir a string para comparar
    if (field === "start_date" || field === "end_date") {
      currentValue = currentValue
        ? dayjs(currentValue).format("YYYY-MM-DD HH:mm")
        : "";
      originalValue = originalValue
        ? dayjs(originalValue).format("YYYY-MM-DD HH:mm")
        : "";
    }

    if (currentValue !== originalValue) {
      return false; // Hay cambios
    }
  }

  // Verificar el campo seleccionado (puede ser offert_carta_id o offert_menu_id)
  const currentSelected = showListAsSelected.value;
  const originalSelected =
    current.category_id == 1
      ? original.offert_carta_id
      : original.offert_menu_id;

  if (currentSelected !== originalSelected) {
    return false; // Hay cambios en la selección
  }

  return true; // No hay cambios
});

// Watcher para detectar cambios en el formulario
watch(
  () => [props.props.form, showListAsSelected.value],
  () => {
    if (originalForm.value && Object.keys(originalForm.value).length > 0) {
      // Pequeño delay para evitar detección falsa de cambios durante la inicialización
      setTimeout(() => {
        hasChanges.value = !isFormUnchanged.value;
      }, 50);
    }
  },
  { deep: true },
);

watch(
  () => props.props.form.offert_carta_id,
  (val, oldVal) => {
    if (val != oldVal && props.props.form.category_id == 1) {
      showListAsSelected.value = props.props.form.offert_carta_id || null;
    }
  },
);

watch(
  () => props.props.form.offert_menu_id,
  (val, oldVal) => {
    if (val != oldVal && props.props.form.category_id == 2) {
      showListAsSelected.value = props.props.form.offert_menu_id || null;
    }
  },
);

watch(
  () => props.props.form.category_id,
  (val, oldVal) => {
    if (val != oldVal) {
      getListAsSelected();
      props.props.form.name = "";
      props.props.form.amount = "";
      showListAsSelected.value = null;
      selectedItemImage.value = "";

      // Limpiar errores cuando se cambia la categoría
      clearFieldError("name");
      clearFieldError("amount");
    }
  },
);

const getListAsSelected = async () => {
  if (props.props.form.category_id == 2) {
    try {
      const res = await menuFoodStore.offerSelect({
        opc: "offer-select",
        branch_id: branchId.value,
      });
      listAsSelected.value = res?.data?.data;
      setTimeout(
        () =>
          (showListAsSelected.value = props.props.form.offert_menu_id || null),
        100,
      );
    } catch (error) {
      console.error(error);
    }
  } else {
    try {
      const res = await itemStore.fetchLists({
        opc: "items-select",
        branch_id: branchId.value,
      });
      listAsSelected.value = res?.data?.data;
      setTimeout(
        () =>
          (showListAsSelected.value = props.props.form.offert_carta_id || null),
        100,
      );
    } catch (error) {
      console.error(error);
    }
  }
};

const updateFormAsSelected = (e) => {
  const filters = listAsSelected.value.filter((elem) => {
    if (elem.id == e.value) {
      return elem;
    }
  });
  const filter = filters[0];
  // console.log("Objeto seleccionado:", filter); // <-- Agrega esto

  props.props.form.amount = filter?.flat_price;
  props.props.form.name = filter?.name;

  // Asigna la imagen si existe
  if (filter && filter.image) {
    selectedItemImage.value = filter.image;
    // console.log("Imagen seleccionada:", selectedItemImage.value);
  } else {
    selectedItemImage.value = "";
    // console.warn("No se encontró imagen para el elemento seleccionado");
  }

  // Actualizar también los campos correspondientes según la categoría
  if (props.props.form.category_id == 1) {
    props.props.form.offert_carta_id = e.value;
    props.props.form.offert_menu_id = null;
  } else if (props.props.form.category_id == 2) {
    props.props.form.offert_menu_id = e.value;
    props.props.form.offert_carta_id = null;
  }

  // Limpiar errores de los campos que se auto-completan
  clearFieldError("name");
  clearFieldError("amount");
};

const format = (date) => {
  return dayjs(date).format("DD/MM/YYYY, HH:mm");
};

const floatNumber = (e) => {
  return appService.floatNumber(e);
};

const clearFieldError = (fieldName) => {
  if (errors.value[fieldName]) {
    delete errors.value[fieldName];
  }
};

const validateAndFormatDiscount = (event) => {
  const formatNumber = validateAndFormatPrice(event.target.value);

  event.target.value = formatNumber;
  props.props.form.discount = formatNumber;

  // Limpiar error de discount si existe
  clearFieldError("discount");
};

const changeImage = (e) => {
  image.value = e.target.files[0];
};

const validateForm = async () => {
  errors.value = {};

  try {
    // Preparar datos para validación
    const dataToValidate = {
      category_id: props.props.form.category_id,
      name: props.props.form.name,
      amount: props.props.form.amount,
      discount: props.props.form.discount,
      start_date: props.props.form.start_date,
      end_date: props.props.form.end_date,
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
    category_id: props.props.form.category_id,
    name: props.props.form.name,
    amount: props.props.form.amount,
    discount: props.props.form.discount,
    start_date: props.props.form.start_date,
    end_date: props.props.form.end_date,
    status: props.props.form.status,
    service_id: props.props.form.service_id,
    offert_carta_id: props.props.form.offert_carta_id,
    offert_menu_id: props.props.form.offert_menu_id,
  };
  // Inicializar hasChanges como false cuando se establece el formulario original
  hasChanges.value = false;

  // Forzar actualización del estado del componente
  setTimeout(() => {
    hasChanges.value = false;
  }, 10);
};

const reset = async () => {
  appService.sideDrawerHide("#offerCreateComponent");
  try {
    offerStore.reset();
  } catch (error) {
    console.error(error);
  }
  errors.value = {};
  showListAsSelected.value = null;
  selectedItemImage.value = "";

  // Resetear completamente el formulario
  props.props.form = {
    category_id: null, // Cambiar a null para que esté limpio
    name: "",
    discount: "",
    amount: "",
    start_date: null, // Cambiar a null para que esté limpio
    end_date: null, // Cambiar a null para que esté limpio
    start_time: "",
    end_time: "",
    service_id: "all",
    status: statusEnum.ACTIVE,
  };

  if (image.value) {
    image.value = "";
    imageProperty.value.value = null;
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
    !hasChanges.value
  ) {
    disabledButtonSave.value = false;
    return;
  }

  loading.value.isActive = true;

  try {
    toast.info($t("message.loading_data_please_wait"));

    const fd = new FormData();
    fd.append("name", props.props.form.name);
    fd.append("category_id", props.props.form.category_id);
    // Convertir coma a punto para el backend
    fd.append("discount", props.props.form.discount.replace(",", "."));
    fd.append("amount", props.props.form.amount);
    fd.append("start_date", props.props.form.start_date);
    fd.append("end_date", props.props.form.end_date);
    fd.append("start_time", dayjs(props.props.form.start_date).format("HH:mm"));
    fd.append("end_time", dayjs(props.props.form.end_date).format("HH:mm"));
    fd.append("status", props.props.form.status);
    fd.append("applies_to", props.props.form.service_id);
    if (image.value) fd.append("image", image.value);
    if (selectedItemImage.value)
      fd.append("selected_item_image", selectedItemImage.value);
    if (props.props.form.category_id == 1)
      fd.append("offert_carta_id", showListAsSelected.value);
    else fd.append("offert_menu_id", showListAsSelected.value);

    if (branchId.value) {
      fd.append("branch_id", branchId.value);
    }

    for (let pair of fd.entries()) {
      console.log(pair[0] + ":", pair[1]);
    }

    res = await offerStore.save({
      form: fd,
      search: props.props.search,
    });

    // for (let pair of fd.entries()) {
    //   console.log(pair[0] + ":", pair[1]);
    // }

    if (res.status === 200 || res.status === 201) {
      reset();
      // Limpiar formulario original después del éxito
      originalForm.value = {};
      hasChanges.value = false;
    }
  } catch (err) {
    if (err.response && err.response.status === 422 && err.response.data.errors) {
      errors.value = err.response.data.errors;
    }
    res = err;
    setTimeout(() => {
      disabledButtonSave.value = false;
    }, 1500);
  } finally {
    loading.value.isActive = false;
    toastHandlerTenantStore.handleAlertRes(res);
  }
};

// Manejar el evento de edición para cargar los datos en los selects
const handleOfferEditData = async (event) => {
  try {
    const { category_id, offert_menu_id, offert_carta_id } = event.detail;

    // Limpiar errores existentes
    errors.value = {};

    // Establecer inmediatamente el formulario original para mostrar "Sin cambios"
    setOriginalForm();

    // Cargar las opciones para el select según la categoría
    await getListAsSelected();

    // Establecer el valor seleccionado después de cargar las opciones
    setTimeout(() => {
      const selectedId = category_id == 2 ? offert_menu_id : offert_carta_id;

      if (selectedId) {
        // Establecer el valor en el select
        showListAsSelected.value = selectedId;

        // Buscar el item seleccionado y actualizar los campos relacionados
        const selectedItem = listAsSelected.value.find(
          (item) => item.id === selectedId,
        );
        if (selectedItem) {
          // Actualizar los campos del formulario manualmente
          // Solo actualizar amount si no tiene valor o está vacío (para no sobrescribir valor de edición)
          if (!props.props.form.amount || props.props.form.amount === "") {
            props.props.form.amount =
              selectedItem.flat_price || selectedItem.price || "";
          }

          props.props.form.name = selectedItem.name;
          selectedItemImage.value = selectedItem.image || "";

          // Actualizar también los campos correspondientes según la categoría
          if (category_id == 1) {
            props.props.form.offert_carta_id = selectedId;
            props.props.form.offert_menu_id = null;
          } else if (category_id == 2) {
            props.props.form.offert_menu_id = selectedId;
            props.props.form.offert_carta_id = null;
          }
        }
      }

      // Actualizar el formulario original después de cargar todo
      setTimeout(() => {
        setOriginalForm();
      }, 100);
    }, 200);
  } catch (error) {
    console.error("Error al cargar datos de edición:", error);
  }
};

onMounted(async () => {
  toastHandlerTenantStore.toastServiceTenant = toastService;

  // Agregar listener para el evento de edición
  window.addEventListener("offerEditData", handleOfferEditData);

  // Establecer valor por defecto para service_id si no está definido y no estamos en modo edición
  if (!props.props.form.service_id || props.props.form.service_id === "") {
    props.props.form.service_id = "all";
  }

  getListAsSelected();
  try {
    await offerStore.fetchLists(optionListFetch);
  } catch (error) {
    console.error(error);
  }
});

// Limpiar el listener cuando el componente se desmonte
onUnmounted(() => {
  window.removeEventListener("offerEditData", handleOfferEditData);
});
</script>

<template>
  <LoadingComponent :props="loading" />
  <SmSidebarModalCreateComponent :props="addButton" />

  <div id="offerCreateComponent" class="backdrop" @click="reset()"></div>
  <div id="sidebar" class="drawer">
    <div class="drawer-header">
      <h3 class="drawer-title">{{ $t("menu.offers") }}</h3>
      <button class="fa-solid fa-xmark close-btn" @click="reset()"></button>
    </div>
    <div class="drawer-body">
      <form @submit.prevent="save">
        <div class="form-row">
          <!-- <div class="form-col-12">
            <label for="offert_title" class="db-field-title required">{{
              $t("label.offert_title")
            }}</label>
            <input
              v-model="props.props.form.title"
              :class="errors?.title ? 'invalid' : ''"
              type="text"
              id="offert_title"
              class="db-field-control"
            />
            <small class="db-field-alert" v-if="errors?.title">{{
              errors?.title[0]
            }}</small>
          </div> -->

          <!-- Categoría -->
          <div class="form-col-12 sm:form-col-6">
            <label for="offer_categories" class="db-field-title required">{{
              $t("label.category")
            }}</label>
            <!-- Referencia del componente MenuFoodCreateComponent - menu_food_category_id -->
            <Select
              class="db-field-control"
              inputId="offer_categories"
              v-model="props.props.form.category_id"
              :class="errors?.category_id ? 'invalid' : ''"
              :options="categoryOptions"
              optionLabel="name"
              optionValue="id"
              placeholder="--"
              @change="clearFieldError('category_id')"
            />
            <small class="db-field-alert" v-if="errors?.category_id">{{
              errors?.category_id[0]
            }}</small>
          </div>
          <div class="form-col-12 sm:form-col-6">
            <label for="name" class="db-field-title required">{{
              $t("label.offert_name")
            }}</label>
            <Select
              @change="updateFormAsSelected"
              class="db-field-control"
              inputId="name"
              v-model="showListAsSelected"
              optionLabel="name"
              optionValue="id"
              placeholder="--"
              :class="errors?.name ? 'invalid' : ''"
              :options="listAsSelected"
              filter
            />
            <small class="db-field-alert" v-if="errors?.name">{{
              errors?.name[0]
            }}</small>
          </div>
          <div class="form-col-12 sm:form-col-6">
            <label for="amount" class="db-field-title required">{{
              $t("label.amount")
            }}</label>
            <input
              :disabled="true"
              v-model="props.props.form.amount"
              :class="errors?.amount ? 'invalid' : ''"
              type="text"
              id="amount"
              class="db-field-control"
            />
            <small class="db-field-alert" v-if="errors?.amount">{{
              errors?.amount[0]
            }}</small>
          </div>

          <!-- Descuento -->
          <div class="form-col-12 sm:form-col-6">
            <label for="discount" class="db-field-title required">
              {{ $t("label.offert_discount") }}
            </label>
            <input
              v-model="props.props.form.discount"
              :class="errors?.discount ? 'invalid' : ''"
              type="text"
              id="discount"
              class="db-field-control"
              :placeholder="$t('label.should_be_a_number')"
              @input="validateAndFormatDiscount"
            />
            <small class="db-field-alert" v-if="errors?.discount">{{
              errors?.discount[0]
            }}</small>
          </div>

          <div class="form-col-12 sm:form-col-6">
            <label for="start_date" class="db-field-title required">{{
              $t("label.start_date")
            }}</label>
            <Datepicker
              hideInputIcon
              autoApply
              v-model="props.props.form.start_date"
              :enableTimePicker="true"
              :monthChangeOnScroll="false"
              utc="false"
              :locale="datepickerLocale"
              :format="format"
              :input-class-name="errors?.start_date ? 'invalid' : ''"
              :minDate="datepickerConfig.minDate"
              @update:model-value="(value) => { clearFieldError('start_date'); }"
            >
              <template #am-pm-button="{ toggle, value }">
                <button @click="toggle">{{ value }}</button>
              </template>
            </Datepicker>
            <small class="db-field-alert" v-if="errors?.start_date">{{
              errors?.start_date[0]
            }}</small>
          </div>
          <div class="form-col-12 sm:form-col-6">
            <label for="end_date" class="db-field-title required">{{
              $t("label.end_date")
            }}</label>
            <Datepicker
              hideInputIcon
              autoApply
              v-model="props.props.form.end_date"
              :enableTimePicker="true"
              :monthChangeOnScroll="false"
              utc="false"
              :locale="datepickerLocale"
              :format="format"
              :input-class-name="errors?.end_date ? 'invalid' : ''"
              :minDate="getMinDateForEndDateLocal()"
              @update:model-value="(value) => { clearFieldError('end_date'); }"
            >
              <template #am-pm-button="{ toggle, value }">
                <button @click="toggle">{{ value }}</button>
              </template>
            </Datepicker>
            <small class="db-field-alert" v-if="errors?.end_date">{{
              errors?.end_date[0]
            }}</small>
          </div>

          <!-- <div class="form-col-12 sm:form-col-6">
            <label class="db-field-title required"
              >{{ $t("label.image") }} (548px,140px)</label
            >
            <input
              @change="changeImage"
              :class="errors?.image ? 'invalid' : ''"
              id="image"
              type="file"
              class="db-field-control"
              ref="imageProperty"
              accept="image/png, image/jpeg, image/jpg"
            />
            <small class="db-field-alert" v-if="errors?.image">{{
              errors?.image[0]
            }}</small>
          </div> -->

          <!-- Aplicar a -->
          <div class="form-col-12 sm:form-col-6">
            <label for="offer_services" class="db-field-title required">{{
              $t("label.apply_to")
            }}</label>
            <Select
              class="db-field-control"
              inputId="offer_services"
              v-model="props.props.form.service_id"
              :class="errors?.service_id ? 'invalid' : ''"
              :options="serviceOptions"
              optionLabel="name"
              optionValue="id"
              placeholder="--"
              @change="clearFieldError('service_id')"
            />
            <small class="db-field-alert" v-if="errors?.service_id">{{
              errors?.service_id[0]
            }}</small>
          </div>

          <!-- Estado -->
          <div class="form-col-12 sm:form-col-6">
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
                    checked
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
          <div class="form-col-12">
            <div class="mt-4 flex flex-wrap gap-3">
              <button
                type="submit"
                class="db-btn py-2 text-white"
                :class="
                  originalForm &&
                  Object.keys(originalForm).length > 0 &&
                  !hasChanges
                    ? 'cursor-not-allowed bg-gray-400'
                    : 'bg-primary'
                "
                :disabled="
                  (originalForm &&
                    Object.keys(originalForm).length > 0 &&
                    !hasChanges) ||
                  disabledButtonSave
                "
                :title="
                  originalForm &&
                  Object.keys(originalForm).length > 0 &&
                  !hasChanges
                    ? $t('message.no_changes_to_save')
                    : ''
                "
              >
                <i class="lab lab-save"></i>
                <span>
                  {{
                    originalForm &&
                    Object.keys(originalForm).length > 0 &&
                    !hasChanges
                      ? $t("label.no_changes")
                      : $t("label.save")
                  }}
                </span>
              </button>

              <button
                type="button"
                class="modal-btn-outline modal-close"
                @click="reset()"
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
