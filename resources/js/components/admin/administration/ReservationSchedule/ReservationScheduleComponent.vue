<script setup>
import { ref, reactive, onMounted, computed, watch } from "vue";
import { useI18n } from "vue-i18n";
import alertService from "../../../../services/alertService";
import SmIconDeleteComponent from "../../components/buttons/SmIconDeleteComponent.vue";
import SmIconAddComponent from "../../components/buttons/SmIconAddComponent.vue";
import VueDatePicker from "@vuepic/vue-datepicker";
import ToggleButton from "../Schedule/ToggleButton.vue";
import "@vuepic/vue-datepicker/dist/main.css";
import ModalConfirmDelete from "@/components/frontend/components/ModalConfirmDelete.vue";
import { useScheduleStore } from "@/stores/schedules";
import { useBranchStore } from "@/stores/branch";
import { useGlobalStateStore } from "@/stores";
import Select from "primevue/select";

const { t } = useI18n();

// Pinia Stores
const scheduleStore = useScheduleStore();
const branchStore = useBranchStore();
const globalState = useGlobalStateStore();

const days = ref([]);
const max_time_select = ref(0);

// Opciones para el selector de tiempo máximo
const maxTimeOptions = ref([
  { label: "1 Hora", value: 60 },
  { label: "1 Hora y media", value: 90 },
  { label: "2 Horas", value: 120 },
  { label: "2 Horas y media", value: 150 },
]);

// Variables para el modal de confirmación de eliminación
const showDeleteModal = ref(false);
const scheduleToDelete = ref(null);

// Computed Properties (equivalent to computed:)
const currentBranch = computed(() => branchStore.currentBranch);

// Watchers (equivalent to watch:)
watch(currentBranch, async (newBranch) => {
  if (newBranch && newBranch.id !== undefined) {
    await list();
  }
});

// Methods (equivalent to methods:)
const list = async () => {
  if (currentBranch.value?.id === undefined) return;
  globalState.isLoading = true;
  try {
    const res = await scheduleStore.fetchReservationHours(
      currentBranch.value.id,
    );
    const processedDays = res.map((day) => {
      let reservationTimes = [];
      try {
        // Parse reservation_times if it's a string
        reservationTimes =
          typeof day.reservation_times === "string"
            ? JSON.parse(day.reservation_times)
            : day.reservation_times;
      } catch (e) {
        console.error(
          "Error parsing reservation_times:",
          day.reservation_times,
          e,
        );
      }

      // If there are no reservation times, add a default one to render the inputs
      if (!Array.isArray(reservationTimes) || reservationTimes.length === 0) {
        reservationTimes = [
          {
            max_diners: null,
            time: null,
            is_active: true,
            max_time_at_table: null,
            is_time_valid: false,
          },
        ];
      } else {
        // Marcar como válidas las horas existentes ya que vienen del backend
        reservationTimes.forEach((slot) => {
          slot.is_time_valid = slot.time !== null && slot.time !== "";
        });
      }

      return { ...day, reservation_times: reservationTimes };
    });

    const sortedDays = processedDays.sort((a, b) => {
      if (a.id < b.id) {
        return -1;
      } else if (a.id > b.id) {
        return 1;
      }
      return 0;
    });
    days.value = sortedDays;
    // days.value = assignMaxTimeAtTable(days.value, max);
    max_time_select.value = extractFirstMatchingMaxTime(
      days.value,
      [40, 60, 90, 120, 150],
      60,
    );
  } catch (err) {
    console.error(err);
    // Consider adding user-facing error feedback here if appropriate
    // alertService.error(t('errors.load_schedules_error') || 'Error loading schedules');
  } finally {
    globalState.isLoading = false;
  }
};

const handleDate = async (modelData, day, scheduleIndex, index) => {
  const slot = day.reservation_times[scheduleIndex];
  if (!slot) return;

  // Marcar la hora como válida inicialmente cuando se pone una hora
  // Solo se marcará como inválida si hay error de validación del backend
  if (slot.time !== null && slot.time !== "") {
    slot.is_time_valid = true;
  }

  // Siempre verificar el estado del slot después de cualquier cambio
  // Usar setTimeout para esperar a que se complete la actualización del v-model
  setTimeout(async () => {
    const updatedSlot = day.reservation_times[scheduleIndex];
    if (!updatedSlot) return;

    const isComplete = updatedSlot.time !== null && updatedSlot.time !== "";

    // Guardar siempre que haya cambios en el campo de tiempo
    if (isComplete) {
      await save(day, true, scheduleIndex);
    }
  }, 100);
};

const save = async (payload, valid = true, scheduleIndex = null) => {
  globalState.isLoading = true;

  if (valid) {
    try {
      payload.branch_id = currentBranch.value.id;

      for(const day of payload.reservation_times){
        if(!day.max_time_at_table){
          day.max_time_at_table = max_time_select.value;
        }
      }

      console.log(payload);

      const res = await scheduleStore.updateReservationHours(payload);
      if (res.status == 422) {
        alertService.error(res?.response?.data?.message);
        // Mantener is_time_valid como false SOLO para el slot específico si se proporciona scheduleIndex
        if (scheduleIndex !== null) {
          const slot = payload.reservation_times[scheduleIndex];
          if (slot && slot.time !== null && slot.time !== "") {
            slot.is_time_valid = false;
          }
        } else {
          // Si no se especifica scheduleIndex, marcar todas como inválidas (comportamiento anterior)
          payload.reservation_times.forEach((slot) => {
            if (slot.time !== null && slot.time !== "") {
              slot.is_time_valid = false;
            }
          });
        }
        globalState.isLoading = false;
        return;
      }
      // Marcar como válidas las horas que se guardaron correctamente
      if (scheduleIndex !== null) {
        // Solo marcar válida la hora específica que se guardó
        const slot = payload.reservation_times[scheduleIndex];
        if (slot && slot.time !== null && slot.time !== "") {
          slot.is_time_valid = true;
        }
      } else {
        // Marcar todas como válidas (comportamiento anterior)
        payload.reservation_times.forEach((slot) => {
          if (slot.time !== null && slot.time !== "") {
            slot.is_time_valid = true;
          }
        });
      }
      alertService.successFlip(t("menu.reservation_schedule"));
    } catch (err) {
      console.log(err);
      // En caso de error, marcar como inválida SOLO la hora específica si se proporciona scheduleIndex
      if (scheduleIndex !== null) {
        const slot = payload.reservation_times[scheduleIndex];
        if (slot && slot.time !== null && slot.time !== "") {
          slot.is_time_valid = false;
        }
      } else {
        // Si no se especifica scheduleIndex, marcar todas como inválidas (comportamiento anterior)
        payload.reservation_times.forEach((slot) => {
          if (slot.time !== null && slot.time !== "") {
            slot.is_time_valid = false;
          }
        });
      }
    } finally {
      globalState.isLoading = false;
    }
  } else {
    payload = {
      days: payload,
      branch_id: currentBranch.value.id,
    };

    try {
      const res = await scheduleStore.updateReservationHoursDays(payload);
      if (res.status == 422) {
        alertService.error(res?.response?.data?.message);
        globalState.isLoading = false;
        return;
      }
      alertService.successFlip(t("menu.reservation_schedule"));
    } catch (err) {
      console.log(err);
    } finally {
      globalState.isLoading = false;
    }
  }
};

const add = (day) => {
  // Verificar que no haya campos vacíos antes de agregar uno nuevo
  const hasEmptyFields = day.reservation_times.some(
    (slot) => slot.time === null || slot.time === "",
  );

  if (hasEmptyFields) {
    alertService.error("Completa la hora antes de agregar una nueva");
    return;
  }

  if (day.opening_hour_active) {
    day.reservation_times.push({
      max_diners: null,
      time: null,
      is_active: true,
      max_time_at_table: max_time_select.value,
      is_time_valid: false,
    });
  }
};

/**
 * Asigna el valor proporcionado de 'max_time_at_table' a cada uno de los
 * elementos dentro de 'reservation_times' en el arreglo de objetos.
 * * @param {Array<Object>} openingHours - El arreglo de objetos que contiene los días y horarios de reserva.
 * @param {number} newMaxTime - El nuevo valor para la propiedad 'max_time_at_table'.
 * @returns {Array<Object>} Una copia modificada del arreglo de objetos.
 */
function assignMaxTimeAtTable(openingHours, newMaxTime) {
  // Utilizamos map para crear un nuevo arreglo y evitar modificar el original directamente.
  return openingHours.map((day) => {
    // Creamos una copia superficial del objeto 'day'
    const newDay = { ...day };

    // Verificamos si 'reservation_times' existe y es un arreglo antes de iterar
    if (Array.isArray(newDay.reservation_times)) {
      // Iteramos sobre los horarios de reserva
      newDay.reservation_times.forEach((timeSlot) => {
        // Asignamos el nuevo valor a la propiedad 'max_time_at_table'
        timeSlot.max_time_at_table = newMaxTime;
      });
    }

    return newDay;
  });
}

/**
 * Busca el valor de 'max_time_at_table' en el primer elemento no null
 * y verifica si coincide con alguno de los valores en 'allowedTimes'.
 *
 * @param {Array<Object>} data - El arreglo de objetos de días y horarios de reserva.
 * @param {Array<number>} allowedTimes - El arreglo de números que se consideran una "coincidencia".
 * @param {number} defaultValue - El número a devolver si no se encuentra ninguna coincidencia.
 * @returns {number} El valor encontrado que coincide con 'allowedTimes' o el 'defaultValue'.
 */
function extractFirstMatchingMaxTime(data, allowedTimes, defaultValue) {
  let firstValidMaxTime = null;

  // 1. Encontrar el primer valor no nulo
  for (const day of data) {
    if (Array.isArray(day.reservation_times)) {
      console.log(day.reservation_times);
      const timeSlotWithMaxTime = day.reservation_times.find(
        (timeSlot) => timeSlot.max_time_at_table !== null,
      );

      // Si encontramos el primer valor válido, lo guardamos y salimos del bucle principal
      if (timeSlotWithMaxTime) {
        firstValidMaxTime = parseInt(timeSlotWithMaxTime.max_time_at_table);
        break;
      }
    }
  }

  // 2. Evaluar la coincidencia

  // Si encontramos un valor (firstValidMaxTime no es null),
  // verificamos si está incluido en el array de tiempos permitidos.
  if (firstValidMaxTime !== null) {
    // Usamos .includes() para buscar la coincidencia
    const isMatch = allowedTimes.includes(firstValidMaxTime);

    if (isMatch) {
      // Coincidencia encontrada: devolvemos el valor
      return firstValidMaxTime;
    }
  }

  // Si no se encontró ningún valor no nulo, o si el valor encontrado no coincidió,
  // devolvemos el valor por defecto.
  return defaultValue;
}

const addMaxTime = () => {
  days.value = assignMaxTimeAtTable(days.value, max_time_select.value);
  save(days.value, false);
};

const inputEvent = (value, day, scheduleIndex) => {
  if (value) save(day, true, scheduleIndex);
};

// Función para mostrar el modal de confirmación de eliminación
function showDeleteConfirmation(day, scheduleIndex) {
  // Verificar que no haya campos vacíos antes de permitir la eliminación
  if (hasEmptyFields(day)) {
    alertService.error("Completa todos los horarios antes de eliminar");
    return;
  }

  scheduleToDelete.value = { day, scheduleIndex };
  showDeleteModal.value = true;
}

// Función para ocultar el modal de confirmación de eliminación
function hideDeleteModal() {
  scheduleToDelete.value = null;
  showDeleteModal.value = false;
}

// Verificar si un día tiene campos vacíos
const hasEmptyFields = (day) => {
  return day.reservation_times.some(
    (slot) => slot.time === null || slot.time === "",
  );
};

// Función para confirmar y ejecutar la eliminación
const confirmDestroy = async () => {
  if (!scheduleToDelete.value) return;

  const { day, scheduleIndex } = scheduleToDelete.value;

  globalState.isLoading = true;
  try {
    if (day.reservation_times.length > 1) {
      day.reservation_times.splice(scheduleIndex, 1);
      await save(day, true);
    } else {
      console.log("Ya todo esta borrado");
    }
  } catch (error) {
    console.error(error);
  } finally {
    globalState.isLoading = false;
    hideDeleteModal();
  }
};

// Lifecycle Hooks (equivalent to mounted())
onMounted(async () => {
  await list();
});
</script>

<template>
  <div id="company" class="db-card db-tab-div active">
    <div class="db-card-header">
      <h3 class="db-card-title">{{ $t("menu.reservation_schedule") }}</h3>
    </div>
    <div class="db-card-body">
      <!-- Put a form tag if it is required -->
      <form @submit.prevent="">
        <div class="form-col sm:form-row">
          <div class="mb-10">
            <label for="max_time_select" class="db-field-title required">
              Duración de la Mesa Ocupada
            </label>
            <Select
              id="max_time_select"
              v-model="max_time_select"
              :options="maxTimeOptions"
              optionLabel="label"
              optionValue="value"
              class="db-field-control"
              dropdownIcon="pi pi-sort-down-fill"
              @change="addMaxTime"
            />
          </div>

          <div v-for="(day, index) in days">
            <div
              class="mb-2 grid items-center justify-center justify-items-center sm:grid-cols-[1fr_3.5fr_1fr]"
              v-for="(schedule, scheduleIndex) in day.reservation_times"
              v-show="day.opening_hour_active"
            >
              <div
                class="mb-2 mr-0 flex h-full w-full items-end justify-center sm:flex"
                :class="{
                  hidden: scheduleIndex !== 0,
                }"
              >
                <div
                  class="mb-4 grid items-center justify-center py-2 sm:mb-0 sm:grid-cols-2 sm:items-center sm:justify-center"
                >
                  <label
                    v-show="scheduleIndex === 0"
                    for="name"
                    class="db-field-title mb-0 text-center"
                  >
                    {{ $t(`label.${day.day_of_week}`) }}
                  </label>
                  <div class="hidden h-[30px] w-[88px] sm:flex"></div>
                </div>
              </div>

              <div
                class="grid grid-cols-3 items-end justify-start gap-2 border-black py-2 sm:items-start sm:justify-center sm:gap-4"
              >
                <div class="w-full">
                  <label
                    class="db-field-title text-left"
                    :class="{
                      hidden: scheduleIndex !== 0,
                    }"
                    >{{ $t("label.hour") }}
                    <span class="text-red-500">*</span></label
                  >
                  <VueDatePicker
                    hideInputIcon
                    :clearable="false"
                    placeholder="--:--"
                    v-model="days[index].reservation_times[scheduleIndex].time"
                    @update:model-value="
                      handleDate($event, days[index], scheduleIndex, index)
                    "
                    :is-24="true"
                    time-picker
                  >
                  </VueDatePicker>
                </div>

                <div class="w-full">
                  <label
                    class="db-field-title text-left"
                    :class="{
                      hidden: scheduleIndex !== 0,
                    }"
                    >Máximo comensales</label
                  >
                  <input
                    :disabled="
                      !days[index].reservation_times[scheduleIndex].time ||
                      !days[index].reservation_times[scheduleIndex]
                        .is_time_valid
                    "
                    @change="
                      inputEvent(
                        $event.target.value,
                        days[index],
                        scheduleIndex,
                      )
                    "
                    v-model="
                      days[index].reservation_times[scheduleIndex].max_diners
                    "
                    type="number"
                    :class="[
                      'db-field-control',
                      !days[index].reservation_times[scheduleIndex].time ||
                      !days[index].reservation_times[scheduleIndex]
                        .is_time_valid
                        ? 'input-disabled-style'
                        : '',
                    ]"
                    max="9999"
                  />
                </div>

                <div class="w-full">
                  <label
                    class="db-field-title text-left"
                    :class="{
                      hidden: scheduleIndex !== 0,
                    }"
                    >Estado <span class="text-red-500">*</span></label
                  >
                  <div class="pt-1">
                    <ToggleButton
                      :activeLabel="$t('label.active')"
                      :inactiveLabel="$t('label.inactive')"
                      @update:modelValue="save(days[index], true)"
                      v-model="
                        days[index].reservation_times[scheduleIndex].is_active
                      "
                    ></ToggleButton>
                  </div>
                </div>

                <div class="mb-1 flex h-full w-2/4 items-end sm:hidden">
                  <div class="flex w-16 items-end gap-1">
                    <!-- Caso 1: Solo botón agregar (1 slot) → [➕, invisible] -->
                    <template v-if="day.reservation_times.length === 1">
                      <SmIconAddComponent
                        v-if="scheduleIndex === 0"
                        @click="add(day)"
                      />
                      <div class="invisible">
                        <SmIconDeleteComponent />
                      </div>
                    </template>

                    <!-- Caso 2: Múltiples slots → [❌, ➕] -->
                    <template v-else>
                      <SmIconDeleteComponent
                        v-if="scheduleIndex < day.reservation_times.length"
                        @click="showDeleteConfirmation(day, scheduleIndex)"
                      />
                      <SmIconAddComponent
                        v-if="
                          scheduleIndex === day.reservation_times.length - 1
                        "
                        @click="add(day)"
                      />
                    </template>
                  </div>
                </div>
              </div>

              <div
                v-if="day.opening_hour_active"
                class="hidden h-full w-full items-end justify-start sm:flex"
              >
                <div class="mb-3 ml-4 grid grid-cols-1 gap-1.5 sm:flex">
                  <SmIconDeleteComponent
                    v-show="
                      day.reservation_times.length > 1 &&
                      scheduleIndex < day.reservation_times.length
                    "
                    @click="showDeleteConfirmation(day, scheduleIndex)"
                  />

                  <SmIconAddComponent
                    v-show="
                      (day.reservation_times.length === 1 &&
                        scheduleIndex === 0) ||
                      (day.reservation_times.length > 1 &&
                        scheduleIndex === day.reservation_times.length - 1)
                    "
                    @click="add(day)"
                  />
                </div>
              </div>
            </div>
            <hr />
            <br />
          </div>
        </div>
      </form>
    </div>
  </div>

  <!-- Modal para confirmar eliminación de horarios -->
  <ModalConfirmDelete
    :is-visible="showDeleteModal"
    :message="$t('message.safe_to_delete_schedule_slot')"
    @confirm="confirmDestroy"
    @cancel="hideDeleteModal"
  />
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

/* Estilos para cambiar el color de los números en el time picker overlay */
:deep(.dp__selection_preview),
:deep(.dp__time_col_reg_block),
:deep(.dp-text-color) {
  @apply text-paragraph;
}

:deep(.dp__btn.dp__inc_dec_button),
:deep(.dp__btn.dp__inc_asc_button),
:deep(.dp__overlay_cell),
:deep(.dp__time_display.dp__time_display_block.dp--time-overlay-btn),
:deep(.dp__btn.dp__button.dp__overlay_action) {
  @apply text-paragraph hover:bg-primary-light hover:text-primary;
}

:deep(.dp__action_button.dp__action_select) {
  @apply bg-primary text-white;
}

:deep(.dp__action_button.dp__action_cancel),
:deep(.dp__pointer.dp__input_readonly.dp__input.dp__input_reg) {
  @apply bg-white text-paragraph hover:border-[#ddd];
}
</style>
