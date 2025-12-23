<script setup>
import { Calendar } from "v-calendar";
import "v-calendar/style.css";
import MultiSelect from "primevue/multiselect";
import Select from "primevue/select";
import InputNumber from "primevue/inputnumber";
import { useI18n } from "vue-i18n";
import { computed, ref } from "vue";

const { t: $t } = useI18n();

const props = defineProps({
  form: {
    type: Object,
    required: true,
  },
  errors: {
    type: Object,
    required: true,
  },
  hasTablesOrStools: {
    type: Boolean,
    required: true,
  },
  schedules: {
    type: Array,
    required: true,
  },
  maxDiners: Number,
  maxDinersDining: Number,
  maxDinersStool: Number,
  countries: {
    type: Array,
    required: true,
  },
  formattedDiningTableZones: {
    type: Array,
    required: true,
  },
  diningTablesWithOptions: {
    type: Array,
    required: true,
  },
  totalCapacity: {
    type: Object,
    required: true,
  },
  isCapacityValid: {
    type: Boolean,
    required: true,
  },
  language: {
    type: Object,
    required: true,
  },
  disabledDates: {
    type: Array,
    required: true,
  },
  maxDate: {
    type: Date,
    required: true,
  },
  showCalendar: {
    type: Boolean,
    required: true,
  },
  noResultsFound: {
    type: String,
    default: "No se encontraron resultados",
  },
  submitButtonDisabled: {
    type: Boolean,
    required: true,
  },

  isEditing: {
    type: Boolean,
    default: false,
  },

  disabledZoneSelectWhileModal: {
    type: Boolean,
    default: false,
  },
});

const emit = defineEmits([
  "submit",
  "close",
  "toggle-calendar",
  "day-click",
  "zone-change",
  "max-diners-change",
  "phone-number-input",
]);

const zoneSelectRef = ref(null);
const isPendingZoneConfirmation = ref(false);

// Propiedad computada para verificar si fecha y hora están rellenos
const isDateAndTimeFilled = computed(() => {
  return props.form.date && props.form.time;
});

// Método para manejar el mousedown en el selector de zona (ocurre antes que click)
const handleZoneSelectMouseDown = (event) => {
  // Si estamos editando, prevenir que se abra el dropdown
  if (props.isEditing) {
    event.preventDefault();
    event.stopPropagation();

    // Emitir el evento para mostrar el modal
    isPendingZoneConfirmation.value = true;
    emit("zone-change", { newValue: null, isEditing: true });
  }
};

// Método para abrir el selector después de confirmar
const openZoneSelect = () => {
  isPendingZoneConfirmation.value = false;
  setTimeout(() => {
    zoneSelectRef.value?.show?.();
  }, 100);
};

// Exponer el método para que el padre pueda llamarlo
defineExpose({
  openZoneSelect,
});
</script>

<template>
  <form @submit.prevent="$emit('submit')">
    <div class="form-row">
      <div class="form-col-12 sm:form-col-6">
        <label class="db-field-title required">{{ $t("label.date") }}</label>
        <div
          :disabled="!hasTablesOrStools"
          :class="[
            'db-field-control',
            errors.date ? 'invalid' : '',
            !hasTablesOrStools ? 'input-disabled-style' : '',
          ]"
          @click="hasTablesOrStools ? $emit('toggle-calendar') : null"
          style="padding: 3%"
        >
          <div v-if="form.date">
            {{ form.date.toLocaleDateString() }}
          </div>
        </div>

        <div v-show="showCalendar" style="position: absolute; z-index: 1">
          <Calendar
            :first-day-of-week="2"
            :min-date="new Date()"
            :max-date="maxDate"
            :locale="language.language_code"
            :disabled-dates="disabledDates"
            @dayclick="$emit('day-click', $event)"
          />
        </div>

        <small class="db-field-alert" v-if="errors.date">
          {{ errors.date[0] }}
        </small>
      </div>

      <div class="form-col-12 sm:form-col-6">
        <label class="db-field-title required">{{ $t("label.time") }}</label>
        <Select
          v-model="form.time"
          :options="schedules"
          optionLabel="time"
          :disabled="schedules.length == 0"
          placeholder="--:--"
          dropdownIcon="pi pi-sort-down-fill"
          @change="$emit('max-diners-change')"
          :class="['db-field-control', errors.time ? 'invalid' : '']"
        />
        <small class="db-field-alert" v-if="errors.time">
          {{ errors.time[0] }}
        </small>
      </div>

      <div class="form-col-12">
        <label class="db-field-title required">{{ $t("label.name") }}</label>
        <input
          :disabled="!hasTablesOrStools || !isDateAndTimeFilled"
          :class="[
            'db-field-control',
            errors.name ? 'invalid' : '',
            (!hasTablesOrStools || !isDateAndTimeFilled) ? 'input-disabled-style' : '',
          ]"
          type="text"
          name="name"
          v-model="form.name"
        />
        <small class="db-field-alert" v-if="errors.name">
          {{ errors.name[0] }}
        </small>
      </div>

      <!-- * Phone -->
      <div class="form-col-12 sm:form-col-6">
        <label class="db-field-title required">{{ $t("label.phone") }}</label>
        <div
          class="db-field-control relative m-0 flex items-center gap-1 p-0"
          :class="[
            errors.phone ? 'invalid' : '',
            (!hasTablesOrStools || !isDateAndTimeFilled) ? 'input-disabled-style' : '',
          ]"
        >
          <Select
            v-model="form.country_code"
            class="!border-none !bg-transparent"
            :options="countries"
            optionLabel="code"
            optionValue="code"
            placeholder="--"
            dropdownIcon="pi pi-sort-down-fill"
            filter
            :filterFields="['code', 'name']"
            :emptyFilterMessage="noResultsFound"
          >
            <template #value="slotProps">
              <span v-if="slotProps.value" class="">{{ slotProps.value }}</span>
              <span v-else>--</span>
            </template>
            <template #option="slotProps">
              <div>{{ slotProps.option.code }} {{ slotProps.option.name }}</div>
            </template>
          </Select>
          <input
            v-on:keypress="$emit('phone-number-input', $event)"
            :disabled="!hasTablesOrStools || !isDateAndTimeFilled"
            :class="[
              errors.phone ? 'invalid' : '',
              (!hasTablesOrStools || !isDateAndTimeFilled) ? 'input-disabled-style' : '',
            ]"
            type="text"
            name="phone"
            v-model="form.phone"
            maxlength="12"
          />
        </div>
        <small class="db-field-alert" v-if="errors.phone">
          {{ errors.phone[0] }}
        </small>
      </div>

      <!-- * Zona de mesas/taburetes -->
      <div class="form-col-12 sm:form-col-6">
        <label
          for="zone_id"
          class="db-field-title required flex items-center gap-1"
        >
          {{ $t("label.table_areas") + "/" + $t("label.bars") }}
        </label>
        <Select
          ref="zoneSelectRef"
          :disabled="!hasTablesOrStools || !isDateAndTimeFilled"
          class="db-field-control"
          id="zone_id"
          v-bind:class="errors.zone_id ? 'invalid' : ''"
          :modelValue="form.zone_id"
          @mousedown="handleZoneSelectMouseDown"
          @update:modelValue="$emit('zone-change', { newValue: $event, isEditing })"
          :options="formattedDiningTableZones"
          optionLabel="name"
          optionValue="id"
          placeholder="--"
          required
          dropdownIcon="pi pi-sort-down-fill"
        />
        <small class="db-field-alert" v-if="errors.zone_id">{{
          errors.zone_id[0]
        }}</small>
      </div>

      <div class="form-col-12 sm:form-col-6">
        <label for="table" class="db-field-title required">{{
          $t("label.table") + "/" + $t("label.stool")
        }}</label>
        <MultiSelect
          :disabled="!hasTablesOrStools || !isDateAndTimeFilled"
          v-model="form.dining_table_id"
          :options="diningTablesWithOptions"
          optionLabel="displayLabel"
          :filter="true"
          placeholder="--"
          :maxSelectedLabels="3"
          dropdownIcon="pi pi-sort-down-fill"
          :class="['db-field-control', errors.dining_table_id ? 'invalid' : '']"
          display="chip"
        >
        </MultiSelect>

        <small class="db-field-alert" v-if="errors.dining_table_id">
          {{ errors.dining_table_id[0] }}
        </small>
        <small
          class="db-field-alert mt-1"
          v-if="
            form.numberDiners &&
            !isCapacityValid &&
            form.dining_table_id.length > 0 &&
            !errors.dining_table_id
          "
        >
          {{
            $t("message.not_enough_capacity", {
              min: totalCapacity.min,
              max: totalCapacity.max,
              diners: form.numberDiners,
            })
          }}
        </small>
      </div>

      <div class="form-col-12 sm:form-col-6">
        <label class="db-field-title required"
          >N° {{ $t("label.people") }}</label
        >
        <InputNumber
          class="w-full"
          :disabled="maxDiners === 0 || !isDateAndTimeFilled"
          v-model="form.numberDiners"
          :min="1"
          :max="maxDiners"
          :class="[
            (maxDiners === 0 || !isDateAndTimeFilled) ? 'input-disabled-style' : '',
            errors.numberDiners ? 'invalid' : '',
          ]"
        />
        <small class="db-field-alert" v-if="errors.numberDiners">
          {{ errors.numberDiners[0] }}
        </small>
        <div
          class="mt-1 flex justify-between"
          v-if="
            maxDiners > 0 &&
            maxDinersDining !== undefined &&
            maxDinersStool !== undefined
          "
        >
          <small class="text-gray-600">Cap. Mesas: {{ maxDinersDining }}</small>
          <small class="text-gray-600"
            >Cap. Taburetes: {{ maxDinersStool }}</small
          >
        </div>
      </div>

      <!-- * Peticiones de la reserva -->
      <div class="form-col-12">
        <label for="observations" class="db-field-title">{{
          $t("label.reservation_requests")
        }}</label>
        <textarea
          :disabled="!hasTablesOrStools || !isDateAndTimeFilled"
          v-model="form.clientObservation"
          :class="[
            'db-field-control resize-none',
            (!hasTablesOrStools || !isDateAndTimeFilled) ? 'input-disabled-style' : '',
          ]"
        ></textarea>
      </div>

      <div class="col-12">
        <div class="mt-4 flex flex-wrap gap-3">
          <button
            type="submit"
            :disabled="submitButtonDisabled"
            :class="[
              'db-btn',
              'py-2',
              'text-white',
              submitButtonDisabled ? 'bg-gray-400' : 'bg-primary',
            ]"
          >
            <i class="lab lab-save"></i>
            <span>{{ $t("label.save") }}</span>
          </button>
          <button
            type="button"
            class="modal-btn-outline modal-close"
            @click="$emit('close')"
          >
            <i class="lab lab-close"></i>
            <span>{{ $t("button.close") }}</span>
          </button>
        </div>
      </div>
    </div>
  </form>
</template>

<style scoped>
.db-field-radio {
  display: block ruby;
}
.modal {
  position: fixed;
  z-index: 10000;
}
.input-disabled-style:disabled {
  background-color: #f8f6fc !important;
  border: none !important;
}
div.input-disabled-style {
  background-color: #f8f6fc !important;
  border: none !important;
}

/* Estilos específicos para InputNumber de PrimeVue deshabilitado */
.p-inputnumber.input-disabled-style :deep(.p-inputnumber-input:disabled) {
  background-color: #f8f6fc !important;
  border: none !important;
  box-shadow: none !important;
  color: #6b7280 !important;
}

.p-inputnumber.input-disabled-style :deep(.p-inputnumber-input) {
  background-color: #f8f6fc !important;
  border: none !important;
}

/* Label de codigo de teléfono */
:deep(.p-select-label) {
  @apply !pr-0;
}
</style>
