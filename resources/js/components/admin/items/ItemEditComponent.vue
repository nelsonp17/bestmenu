<script setup>
import { ref, reactive, computed, onMounted, watch } from "vue";
import statusEnum from "../../../enums/modules/statusEnum";
import preparedBy from "../../../enums/modules/preparedBy";
import { useTaxStore } from "@/stores/tax/index";
import { useLetterSectionsStore } from "../../../stores/letterSections";
import { useI18n } from "vue-i18n";
import { useItemEditStore } from "@/stores/itemEdit";
import { useBranchStore } from "@/stores/branch";
import { useBackendGlobalStateStore } from "../../../stores/backendGlobalState";
import Select from "primevue/select";
import MultiSelect from "primevue/multiselect";
import { useToastServiceTenant } from "@/services/useToastServiceTenant";
import { useToastHandlerTenantStore } from "@/stores/tenant/toast_handler";
import {
  validateAndFormatPrice,
  validateAndFormatMinutes,
} from "@/tools/validated";
import LoadingComponent from "../components/LoadingComponent.vue";

// Inicialización de i18n
const { t: $t } = useI18n();

// * Store
const taxStore = useTaxStore();
const itemEditStore = useItemEditStore();
const letterSectionsStore = useLetterSectionsStore();
const backendGlobalStateStore = useBackendGlobalStateStore();
const branchStore = useBranchStore();
const toastService = useToastServiceTenant();
const toastHandlerTenantStore = useToastHandlerTenantStore();

const props = defineProps({
  item: Object,
});

const emit = defineEmits(["updateItem"]);

// * Data
const showSelectPrepared = ref(null);
const isDisabled = ref(true);
const disabledButtonSave = ref(false);
const errors = ref({});
const formItem = ref({});
const branches = ref([]);
const originalForm = ref(null);
const hasChanges = ref(false);

// Estado reactivo
const loading = reactive({
  isActive: false,
});
const branch = computed(() => branchStore.currentBranch.id || undefined);

const currentBranchData = computed(() => {
  return branchStore.show;
});

const list = async () => {
  if (branch > 0) return;
  await letterSectionsStore.fetchLists({}, branchStore.currentBranch.id);
};

// Observa cambios en props.item y actualiza formItem
watch(
  () => props.item,
  (newVal) => {
    if (newVal && Object.keys(newVal).length > 0) {
      formItem.value = { ...newVal };
      // Inicializar branches con los valores de props.item.branches
      if (newVal.branches && Array.isArray(newVal.branches)) {
        branches.value = newVal.branches.map(branch => branch.id || branch);
      } else {
        branches.value = [];
      }
    }
  },
  { immediate: true },
);

watch(branch, async (newVal) => {
  if (newVal > 0) {
    await list();
  }
});

onMounted(async () => {
  toastHandlerTenantStore.toastServiceTenant = toastService;

  await taxStore.fetchAllTaxes();

  if (branchStore.currentBranch.id === undefined) return;
  await list();
});

const noAvailableOptions = computed(() => {
  return $t("label.no_available_options") || "No hay opciones disponibles";
});

const allTaxes = computed(() => {
  const res = taxStore.allTaxes;
  return res;
});

const allBranches = computed(() => {
  return backendGlobalStateStore.branches;
});

const allLetterSections = computed(() => {
  const res = letterSectionsStore.lists;
  return res;
});

const formattedPrice = computed({
  get() {
    return props.item.flat_price
      ? props.item.flat_price.replace(/\./g, ",")
      : "";
  },
  set(value) {
    props.item.flat_price = value.replace(/[^0-9,]/g, "").replace(/,/g, ".");
  },
});

const enums = reactive({
  statusEnum: statusEnum,
  statusEnumArray: {
    [statusEnum.ACTIVE]: "active",
    [statusEnum.INACTIVE]: "inactive",
  },

  preparedBy: preparedBy,
  preparedByArray: [
    { id: preparedBy.KITCHEN, name: $t("menu.kitchen") },
    { id: preparedBy.WAITER, name: $t("label.waiter") },
  ],
});

// Función para comparar el formulario actual con el original
const compareForms = () => {
  if (!originalForm.value) return false;

  const currentForm = {
    name: props.item.name,
    flat_price: props.item.flat_price,
    tax_id: props.item.tax_id,
    letter_section_id: props.item.letter_section_id,
    prepared_by: props.item.prepared_by,
    food_prep: props.item.food_prep,
    description: props.item.description,
    caution: props.item.caution,
    status: props.item.status,
    branches: branches.value,
  };

  return JSON.stringify(currentForm) !== JSON.stringify(originalForm.value);
};

// Observa cambios en el formulario
watch(
  [
    () => props.item.name,
    () => props.item.flat_price,
    () => props.item.tax_id,
    () => props.item.letter_section_id,
    () => props.item.prepared_by,
    () => props.item.food_prep,
    () => props.item.description,
    () => props.item.caution,
    () => props.item.status,
    () => branches.value,
  ],
  () => {
    if (!isDisabled.value) {
      hasChanges.value = compareForms();
    }
  },
  { deep: true },
);

// * Methods
const editItem = () => {
  isDisabled.value = false;
  // Guardar el estado original del formulario - asegurarse de hacer una copia profunda
  originalForm.value = JSON.parse(JSON.stringify({
    name: props.item.name,
    flat_price: props.item.flat_price,
    tax_id: props.item.tax_id,
    letter_section_id: props.item.letter_section_id,
    prepared_by: props.item.prepared_by,
    food_prep: props.item.food_prep,
    description: props.item.description,
    caution: props.item.caution,
    status: props.item.status,
    branches: branches.value ? [...branches.value] : [],
  }));
};

const cancelEditItem = () => {
  restoreOriginalValues();
  reset();
};

const restoreOriginalValues = () => {
  if (originalForm.value) {
    // Restaurar todos los valores al estado original
    props.item.name = originalForm.value.name;
    props.item.flat_price = originalForm.value.flat_price;
    props.item.tax_id = originalForm.value.tax_id;
    props.item.letter_section_id = originalForm.value.letter_section_id;
    props.item.prepared_by = originalForm.value.prepared_by;
    props.item.food_prep = originalForm.value.food_prep;
    props.item.description = originalForm.value.description;
    props.item.caution = originalForm.value.caution;
    props.item.status = originalForm.value.status;

    // Asegurarse de que branches se restaure correctamente
    branches.value = originalForm.value.branches ? [...originalForm.value.branches] : [];

    // Actualizar también props.item.branches para mantener consistencia
    if (props.item.branches) {
      props.item.branches = originalForm.value.branches ? [...originalForm.value.branches] : [];
    }

    // Actualizar el formulario con los valores restaurados - usando copia profunda
    formItem.value = JSON.parse(JSON.stringify(props.item));

    // Forzar actualización de la UI
    setTimeout(() => {
      hasChanges.value = false;
      // Segunda actualización para asegurar que la UI refleje los cambios
      formItem.value = JSON.parse(JSON.stringify(props.item));
    }, 0);
  }
};

const reset = () => {
  isDisabled.value = true;
  errors.value = {};
  hasChanges.value = false;
  originalForm.value = null;
  formItem.value = { ...props.item };
};

const save = async () => {
  if (!hasChanges.value) {
    toastService.warning($t("message.no_changes_detected"));
    return;
  }

  // Guardar una copia completa del estado original
  const originalFormCopy = JSON.parse(JSON.stringify(originalForm.value));

  loading.isActive = true;
  disabledButtonSave.value = true;
  let res = null;

  // Crear un objeto JSON con los datos
  const jsonPayload = {
    name: props.item.name,
    price: parseFloat(formattedPrice.value.replace(",", ".")),
    tax_id: props.item.tax_id,
    letter_section_id: props.item.letter_section_id,
    prepared_by: props.item.prepared_by,
    food_prep: props.item.food_prep,
    description: props.item.description,
    caution: props.item.caution,
    status: props.item.status,
  };

  if (branches.value.length > 0) {
    jsonPayload.branches = branches.value;
  }

  if (props.item.id) {
    jsonPayload.id = props.item.id;
  }

  try {
    res = await itemEditStore.updateItem(jsonPayload);
    // Emitir evento de actualización con los datos actualizados
    emit("updateItem", { ...props.item, branches: branches.value });
    reset();
  } catch (err) {
    res = err;
    // Restaurar los valores originales
    props.item.name = originalFormCopy.name;
    props.item.flat_price = originalFormCopy.flat_price;
    props.item.tax_id = originalFormCopy.tax_id;
    props.item.letter_section_id = originalFormCopy.letter_section_id;
    props.item.prepared_by = originalFormCopy.prepared_by;
    props.item.food_prep = originalFormCopy.food_prep;
    props.item.description = originalFormCopy.description;
    props.item.caution = originalFormCopy.caution;
    props.item.status = originalFormCopy.status;
    branches.value = originalFormCopy.branches ? [...originalFormCopy.branches] : [];
    // Actualizar también props.item.branches para mantener consistencia
    if (props.item.branches) {
      props.item.branches = originalFormCopy.branches ? [...originalFormCopy.branches] : [];
    }
    formItem.value = JSON.parse(JSON.stringify(props.item));
    hasChanges.value = false;
  } finally {
    loading.isActive = false;
    disabledButtonSave.value = false;
    toastHandlerTenantStore.handleAlertRes(res, $t("message.item_updated"));
  }
};

const flatPrice = (event) => {
  let value = event.target.value;

  const formatPrice = validateAndFormatPrice(value);

  event.target.value = formatPrice;
  props.item.flat_price = formatPrice;
};

const minutes = (event) => {
  let value = event.target.value;

  const formatMinutes = validateAndFormatMinutes(value);

  event.target.value = formatMinutes;
  props.item.food_prep = formatMinutes;
};

watch(
  () => props.form?.prepared_by,
  (newVal) => {
    const selectedOption = enums.preparedByArray.find(
      (option) => option.id === newVal,
    );

    // Establezca el valor predeterminado a Cocina si newVal está vacío
    showSelectPrepared.value = selectedOption
      ? selectedOption.id
      : preparedBy.KITCHEN;
  },
);
</script>

<template>
  <LoadingComponent :props="loading" />

  <form @submit.prevent="save" class="row py-2">
    <!-- Nombre -->
    <div class="col-12 sm:col-4">
      <label
        for="name"
        class="db-field-title"
        :class="isDisabled ? '' : 'required'"
        >{{ $t("label.name") }}</label
      >
      <input
        :disabled="isDisabled"
        v-model="props.item.name"
        type="text"
        class="db-field-control"
        :class="
          isDisabled
            ? 'border-transparent bg-[#F7F7FC]'
            : errors.name
              ? 'invalid'
              : ''
        "
      />
      <small class="db-field-alert" v-if="errors.name">
        {{ errors.name[0] }}
      </small>
    </div>

    <!-- Precio -->
    <div class="col-12 sm:col-4">
      <label
        for="price"
        class="db-field-title"
        :class="isDisabled ? '' : 'required'"
        >{{ $t("label.price") }}</label
      >
      <input
        :disabled="isDisabled"
        class="db-field-control"
        type="text"
        v-model="formattedPrice"
        @input="flatPrice"
        :placeholder="$t('label.should_be_a_number')"
        :class="
          isDisabled
            ? 'border-transparent bg-[#F7F7FC]'
            : errors.price
              ? 'invalid'
              : ''
        "
      />
      <small class="db-field-alert" v-if="errors.price">
        {{ errors.price[0] }}
      </small>
    </div>

    <!-- IVA incluido -->
    <div class="col-12 sm:col-4">
      <label
        for="tax_id"
        class="db-field-title"
        :class="isDisabled ? '' : 'required'"
      >
        {{ $t("label.tax") }} ({{ $t("label.including") }})
      </label>
      <Select
        :disabled="isDisabled"
        id="tax_id"
        v-model="props.item.tax_id"
        :options="allTaxes"
        optionLabel="code"
        optionValue="id"
        placeholder="--"
        class="db-field-control"
        dropdownIcon="pi pi-sort-down-fill"
      />
    </div>

    <!-- Sección -->
    <div class="col-12 sm:col-4">
      <label
        for="item_section_id"
        class="db-field-title"
        :class="isDisabled ? '' : 'required'"
        >Sección</label
      >
      <Select
        :disabled="isDisabled"
        id="item_section_id"
        v-model="props.item.letter_section_id"
        :options="allLetterSections"
        optionLabel="name"
        optionValue="id"
        placeholder="--"
        class="db-field-control"
        dropdownIcon="pi pi-sort-down-fill"
      />
    </div>

    <!-- * Preparado por -->
    <div class="col-12 sm:col-4">
      <label
        for="prepared_by"
        class="db-field-title"
        :class="isDisabled ? '' : 'required'"
      >
        {{ $t("label.prepared_by") }}
      </label>
      <Select
        :disabled="isDisabled"
        id="prepared_by"
        v-model="props.item.prepared_by"
        :options="enums.preparedByArray"
        optionLabel="name"
        optionValue="id"
        placeholder="--"
        class="db-field-control"
        dropdownIcon="pi pi-sort-down-fill"
      />
    </div>

    <!-- Tiempo -->
    <div class="col-12 sm:col-4">
      <label
        for="food_prep"
        class="db-field-title"
        :class="isDisabled ? '' : 'required'"
        >{{ $t("label.preparation_time_minutes") }}</label
      >
      <input
        :disabled="isDisabled"
        v-model="props.item.food_prep"
        type="number"
        min="1"
        id="food_prep"
        @input="minutes"
        class="db-field-control"
        :placeholder="$t('label.should_be_a_number')"
        :class="
          isDisabled
            ? 'border-transparent bg-[#F7F7FC]'
            : errors.food_prep
              ? 'invalid'
              : ''
        "
      />
      <small class="db-field-alert" v-if="errors.food_prep">
        {{ errors.food_prep[0] }}
      </small>
    </div>

    <!-- Precaución -->
    <div class="col-12 sm:col-6">
      <label for="caution" class="db-field-title">{{
        $t("label.allergies_and_intolerances")
      }}</label>
      <textarea
        :disabled="isDisabled"
        id="caution"
        v-model="props.item.caution"
        class="db-field-control resize-none"
        :class="isDisabled ? 'border-transparent bg-[#F7F7FC]' : ''"
      ></textarea>
    </div>

    <!-- Descripción -->
    <div class="col-12 sm:col-6">
      <label for="description" class="db-field-title">{{
        $t("label.description")
      }}</label>
      <textarea
        :disabled="isDisabled"
        id="description"
        class="db-field-control resize-none"
        :class="isDisabled ? 'border-transparent bg-[#F7F7FC]' : ''"
        v-model="props.item.description"
      ></textarea>
    </div>

    <div class="col-12 sm:col-8 sm:flex sm:justify-start sm:gap-x-12">
      <!-- Estado -->
      <div class="py-3 sm:px-3 sm:pt-0">
        <label class="db-field-title">{{ $t("label.status") }}</label>
        <div class="db-field-radio-group">
          <div class="db-field-radio">
            <div class="custom-radio">
              <input
                :disabled="isDisabled"
                type="radio"
                id="active"
                class="custom-radio-field"
                v-model="props.item.status"
                :value="enums.statusEnum.ACTIVE"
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
                :disabled="isDisabled"
                type="radio"
                class="custom-radio-field"
                id="inactive"
                v-model="props.item.status"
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

      <!-- Activo en -->
      <!-- <div class="col-12 sm:col-6 p-0 pt-3 sm:pt-0">
        <label
          for="branch_id"
          class="db-field-title"
          :class="isDisabled ? '' : 'required'"
        >
          {{ $t("label.active_in") }}
        </label>
        <MultiSelect
          :disabled="isDisabled"
          id="branch_id"
          v-model="branches"
          :options="allBranches"
          :emptyMessage="noAvailableOptions"
          optionLabel="name"
          optionValue="id"
          :showToggleAll="false"
          display="chip"
          placeholder="--"
          :maxSelectedLabels="3"
          class="db-field-control"
          dropdownIcon="pi pi-sort-down-fill"
        />
      </div> -->
    </div>

    <!-- * Botones -->
    <div class="col-12 sm:col-4 sm:flex" v-if="currentBranchData.option != 1">
      <div class="mt-4 flex w-full flex-wrap gap-3 sm:justify-end">
        <!-- * Editar -->
        <button
          v-if="isDisabled"
          type="button"
          class="db-btn bg-[#22c55e] py-2 text-white"
          @click="editItem"
        >
          <i class="lab lab-edit-line" />
          <span>{{ $t("button.edit") }}</span>
        </button>

        <!-- * Cancelar -->
        <button
          v-if="!isDisabled"
          type="button"
          class="modal-btn-outline modal-close"
          @click="cancelEditItem"
        >
          <i class="lab lab-close"></i>
          <span>{{ $t("button.cancel") }}</span>
        </button>

        <!-- * Guardar -->
        <button
          v-if="!isDisabled"
          type="submit"
          class="db-btn py-2 text-white"
          :class="hasChanges ? 'bg-primary' : 'cursor-not-allowed bg-gray-400'"
          :disabled="!hasChanges || disabledButtonSave"
          :title="!hasChanges ? $t('message.no_changes_to_save') : ''"
        >
          <i class="lab lab-save"></i>
          <span>{{
            hasChanges ? $t("label.save") : $t("label.no_changes")
          }}</span>
        </button>
      </div>
    </div>
  </form>
</template>

<style scoped>
option.selected {
  @apply bg-primary-light text-primary;
}
</style>
