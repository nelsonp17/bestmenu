<script setup>
import { ref, computed, onMounted, watch } from "vue";
import { useI18n } from "vue-i18n";
import ToggleButton from "./ToggleButton.vue";
import alertService from "../../../../services/alertService";
import SmIconDeleteComponent from "../../components/buttons/SmIconDeleteComponent.vue";
import SmIconAddComponent from "../../components/buttons/SmIconAddComponent.vue";
import VueDatePicker from "@vuepic/vue-datepicker";
import "@vuepic/vue-datepicker/dist/main.css";
import ModalConfirmDelete from "@/components/frontend/components/ModalConfirmDelete.vue";
import {
  useScheduleStore,
  useBackendGlobalStateStore,
  useGlobalStateStore,
  useDefaultAccessStore,
} from "@/stores"; // Assuming useBackendGlobalStateStore exists in @/stores

const { t } = useI18n();
const $t = t; // Alias for $t to match example usage if needed, or use t() directly

const scheduleStore = useScheduleStore();
const backendGlobalStateStore = useBackendGlobalStateStore(); // Instantiate the store
const globalState = useGlobalStateStore();
const defaultAccessStore = useDefaultAccessStore();

const loaded = ref(false);
const days = ref([]);

// Flag para evitar guardado automático durante la carga inicial
const isInitialLoad = ref(true);

// Variables para el modal de confirmación de eliminación
const showDeleteModal = ref(false);
const scheduleToDelete = ref(null);

const branch = computed(() => backendGlobalStateStore.branchShow);

// Computed para obtener la sucursal actual del defaultAccessStore
const currentBranchId = computed(() => {
  return defaultAccessStore.show?.branch_id || null;
});

watch(branch, async (newValue, oldValue) => {
  if (newValue && newValue.id !== undefined) {
    await list();
  }
});

// Watcher simple solo para eliminación de slots (botón X)
watch(
  days,
  async (newDays, oldDays) => {
    if (loaded.value && !isInitialLoad.value && newDays && oldDays) {
      for (let i = 0; i < newDays.length; i++) {
        const newDay = newDays[i];
        const oldDay = oldDays[i];

        if (newDay && oldDay) {
          // Solo detectar eliminación de slots (botón X)
          const slotsCountChanged = newDay.hours.length !== oldDay.hours.length;

          if (slotsCountChanged && newDay.is_active) {
            await save(newDay);
            break;
          }
        }
      }
    }
  },
  { deep: true },
);

async function list() {
  if (!branch.value || branch.value.id === undefined) return;
  globalState.isLoading = true;

  try {
    const res = await scheduleStore.fetchOpeningHours(branch.value.id);

    const processedDays = res.map((day) => {
      let currentHours = [];
      if (typeof day.hours === "string") {
        try {
          currentHours = JSON.parse(day.hours);
        } catch (e) {
          console.error("Error parsing hours for day:", day.day_of_week, e);
        }
      } else if (Array.isArray(day.hours)) {
        currentHours = day.hours;
      }

      if (currentHours.length === 0) {
        currentHours.push({ start_time: null, end_time: null });
      }
      return { ...day, hours: currentHours };
    });
    days.value = processedDays;

    setTimeout(() => {
      loaded.value = true;
    }, 500);
  } catch (err) {
    console.error(err);
  } finally {
    globalState.isLoading = false;
  }
}

function add(day) {
  var noNull = false;
  day.hours.forEach((element) => {
    if (element.start_time == null || element.end_time == null) {
      noNull = true;
      return alertService.error("Completa los horarios actuales antes de agregar uno nuevo");
    }
  });

  if (noNull) return;
  if (day.hours.length < 4 && day.is_active) {
    day.hours.push({
      start_time: null,
      end_time: null,
    });
  }
}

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

// Función para verificar si un día tiene campos vacíos
function hasEmptyFields(day) {
  return day.hours.some(
    (slot) => slot.start_time === null || slot.end_time === null,
  );
}

// Función para manejar el cambio del toggle (activar/desactivar día)
async function handleToggleChange(day) {
  // Determinar el nuevo estado propuesto
  const newState = !day.is_active;

  // Verificar que no haya campos vacíos antes de cambiar el estado
  if (hasEmptyFields(day)) {
    // Mostrar alerta diferente según si se intenta abrir o cerrar
    const message = newState
      ? "Completa los horarios para abrir este día"
      : "Completa todos los horarios antes de cerrar";
    alertService.error(message);
    return; // No actualizar day.is_active
  }

  // Si no hay problemas, actualizar el estado y guardar
  day.is_active = newState;
  await save(day);
}

// Función para confirmar y ejecutar la eliminación
async function confirmDestroy() {
  if (!scheduleToDelete.value) return;

  const { day, scheduleIndex } = scheduleToDelete.value;

  globalState.isLoading = true;
  try {
    if (day.hours.length > 1) {
      day.hours.splice(scheduleIndex, 1);
    } else {
      day.hours = [];
    }

    await scheduleStore.updateOpeningHours(day);

    alertService.successFlip($t("menu.opening_hours"));
  } catch (error) {
    console.error(error);
  } finally {
    globalState.isLoading = false;
    hideDeleteModal();
  }
}

async function handleDate(modelData, day, scheduleIndex, index) {
  const slot = day.hours[scheduleIndex];
  if (!slot) return;

  // Siempre verificar el estado del slot después de cualquier cambio
  // Usar setTimeout para esperar a que se complete la actualización del v-model
  setTimeout(async () => {
    const updatedSlot = day.hours[scheduleIndex];
    if (!updatedSlot) return;

    const isComplete =
      updatedSlot.start_time !== null && updatedSlot.end_time !== null;

    // Guardar siempre que haya cambios en los campos de tiempo,
    // independientemente del estado activo del día
    if (isComplete) {
      await save(day);
    }
  }, 100);
}

async function save(day) {
  globalState.isLoading = true;

  // Ensure hours array is correctly initialized/cleared based on is_active
  if ((!day.hours || day.hours.length === 0)) {
    day.hours = [{ start_time: null, end_time: null }];
  }

  // Si el día está activo, validar que tenga al menos un horario válido
  if (day.is_active && day.hours.length > 0) {
    const hasValidSlots = day.hours.some(
      (item) => item.start_time !== null && item.end_time !== null,
    );

    if (
      !hasValidSlots &&
      day.hours.length === 1 &&
      day.hours[0].start_time === null &&
      day.hours[0].end_time === null
    ) {
      // Allow saving active state with empty slots (aunque esto no debería pasar por la validación del toggle)
    } else if (!hasValidSlots) {
      // But don't allow saving if there are multiple empty slots or invalid data
      globalState.isLoading = false;
      alertService.error("Completa al menos un horario válido");
      return;
    }
  }

  try {
    const dayToSave = { ...day }; // Create a shallow copy to avoid direct mutation if needed
    await scheduleStore.updateOpeningHours(dayToSave);

    alertService.successFlip($t("menu.opening_hours"));
  } catch (err) {
    console.log(err);
  } finally {
    globalState.isLoading = false;
  }
}

onMounted(async () => {
  console.log("Horarios de apertura - onMounted");

  // Limpiar cache y recargar datos frescos cuando se vuelve a la vista
  scheduleStore.openingHours = [];
  globalState.isLoading = true;

  try {
    // PRIMERO cargar datos de defaultAccess para obtener la sucursal actual
    await defaultAccessStore.fetchAccessData();

    // Si tenemos el ID de la sucursal actual pero no los datos completos de la sucursal,
    // obtener los datos de la sucursal del backendGlobalStateStore
    if (currentBranchId.value && (!branch.value || !branch.value.id)) {
      console.log("Obteniendo datos de la sucursal actual...");
      await backendGlobalStateStore.fetchBranchShow(currentBranchId.value);
    }

    // Ahora que tenemos la sucursal, cargar los horarios
    await list();

    // Marcar que la carga inicial está completa
    setTimeout(() => {
      isInitialLoad.value = false;
    }, 1000);
  } catch (err) {
    console.error("Error en onMounted:", err);
  } finally {
    globalState.isLoading = false;
  }
});
</script>

<template>
  <div id="company" class="db-card db-tab-div active">
    <div class="db-card-header">
      <h3 class="db-card-title">{{ $t("menu.opening_hours") }}</h3>
    </div>
    <div class="db-card-body">
      <form>
        <div class="form-col sm:form-row" v-if="days.length > 0">
          <div v-for="(day, index) in days">
            <div
              class="mb-2 grid items-center justify-center justify-items-center sm:grid-cols-[2fr_2.5fr_1fr]"
              v-for="(schedule, scheduleIndex) in day.hours"
              :key="scheduleIndex"
            >
              <div
                class="mb-2 mr-2 flex h-full w-full items-end justify-center sm:flex"
                :class="{
                  hidden: scheduleIndex !== 0,
                }"
              >
                <div
                  class="mb-4 grid grid-cols-2 items-center justify-center py-2 sm:mb-0 sm:items-center sm:justify-center"
                >
                  <label
                    v-show="scheduleIndex === 0"
                    for="name"
                    class="db-field-title mb-0 text-center"
                  >
                    {{ $t("label." + day.day_of_week) }}
                  </label>

                  <ToggleButton
                    :activeLabel="$t('button.open')"
                    :inactiveLabel="$t('button.closed')"
                    v-show="scheduleIndex === 0"
                    :modelValue="day.is_active"
                    @change="handleToggleChange(day)"
                  />
                </div>
              </div>

              <div>
                <label
                  class="db-field-title text-left"
                  :class="{
                    hidden: scheduleIndex !== 0,
                  }"
                  >{{ $t("label.schedule") }}</label
                >
                <div
                  class="flex items-end justify-start gap-2 py-2 sm:items-start sm:justify-start sm:gap-4"
                >
                  <div class="w-full">
                    <VueDatePicker
                      @update:model-value="
                        handleDate($event, day, scheduleIndex, index)
                      "
                      hideInputIcon
                      :clearable="false"
                      :start-time="
                        scheduleIndex > 0
                          ? day.hours[scheduleIndex - 1].end_time
                          : {
                              hours: 0,
                              minutes: 0,
                              seconds: 0,
                            }
                      "
                      :min-time="
                        scheduleIndex > 0
                          ? day.hours[scheduleIndex - 1].end_time
                          : null
                      "
                      placeholder="--:--"
                      v-model="schedule.start_time"
                      :max-time="schedule.end_time"
                      :is-24="true"
                      time-picker
                    >
                    </VueDatePicker>
                  </div>

                  <div class="w-full">
                    <VueDatePicker
                      :disabled="!schedule.start_time"
                      hideInputIcon
                      :clearable="false"
                      placeholder="--:--"
                      v-model="schedule.end_time"
                      @update:model-value="
                        handleDate($event, day, scheduleIndex, index)
                      "
                      :start-time="
                        schedule.start_time ? schedule.start_time : null
                      "
                      :min-time="schedule.start_time"
                      :max-time="
                        day.hours.length > 1 &&
                        scheduleIndex != day.hours.length - 1
                          ? day.hours[scheduleIndex + 1].start_time
                          : null
                      "
                      :is-24="true"
                      time-picker
                    ></VueDatePicker>
                  </div>
                  <div class="mb-1 flex h-full w-2/4 items-end sm:hidden">
                    <div class="flex w-16 items-end gap-1">
                      <!-- Caso 1: Solo botón agregar (1 slot) → [➕, invisible] -->
                      <template v-if="day.hours.length === 1">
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
                          v-if="scheduleIndex < day.hours.length"
                          @click="showDeleteConfirmation(day, scheduleIndex)"
                        />
                        <SmIconAddComponent
                          v-if="
                            scheduleIndex === day.hours.length - 1 &&
                            day.hours.length < 4
                          "
                          @click="add(day)"
                        />
                      </template>
                    </div>
                  </div>
                </div>
              </div>

              <div
                v-if="day.is_active"
                class="hidden h-full w-full items-end justify-start sm:flex"
              >
                <div class="mb-3 ml-4 grid grid-cols-1 gap-1.5 sm:flex">
                  <SmIconDeleteComponent
                    v-show="
                      day.hours.length > 1 && scheduleIndex < day.hours.length
                    "
                    @click="showDeleteConfirmation(day, scheduleIndex)"
                  />

                  <SmIconAddComponent
                    v-show="
                      (day.hours.length === 1 && scheduleIndex === 0) ||
                      (day.hours.length > 1 &&
                        scheduleIndex === day.hours.length - 1 &&
                        day.hours.length < 4)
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
