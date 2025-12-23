<script setup>
import Select from "primevue/select";
import { ref, computed, watch, onMounted } from "vue";
import { useI18n } from "vue-i18n";
import { useMenuEditStore } from "@/stores/menuEdit";

const menuEditStore = useMenuEditStore();

const props = defineProps({
  entrees: { type: Array, required: true },
  menuId: { type: [String, Number], required: true },
});

const emit = defineEmits(["selection-changed"]);

const selected = ref({});

// Variable para controlar si es la inicialización
const isInitializing = ref(true);

const { t } = useI18n();

// Generar opciones dinámicamente basadas en la cantidad de entrantes (ya filtrados como activos)
const options = computed(() => {
  const entreesCount = props.entrees.length;

  const dynamicOptions = [];

  // Agregar opciones según la cantidad de entrantes disponibles
  for (let i = 1; i <= entreesCount; i++) {
    if (i === 1) {
      dynamicOptions.push({
        name: `${i} ${t("label.entree_select")}`,
        value: i,
      });
    } else {
      dynamicOptions.push({
        name: `${i} ${t("label.entrees_select")}`,
        value: i,
      });
    }
  }

  return dynamicOptions;
});

// Función para obtener el número de entrantes de la opción seleccionada
const getSelectedNumber = (selectedValue) => {
  // Con optionValue="value", selectedValue ya es el valor numérico
  return selectedValue;
};

// Watcher para ajustar automáticamente la selección cuando cambian los entrantes
watch(
  () => props.entrees.length,
  (newCount, oldCount) => {
    if (selected.value !== null && selected.value !== 0) {
      const selectedNumber = getSelectedNumber(selected.value);

      // Si la opción seleccionada ya no existe (porque se eliminaron entrantes)
      if (selectedNumber !== null && selectedNumber > newCount) {
        // Cambiar automáticamente a la opción anterior disponible
        selected.value = newCount;
      }
    }
  },
  { immediate: false },
);

// Watcher para actualizar el selector cuando cambie el valor en el store
watch(
  () => menuEditStore.includeStarter,
  (newValue) => {
    if (newValue !== selected.value) {
      // Marcar como inicialización para evitar emitir evento
      isInitializing.value = true;
      selected.value = newValue;
    }
  },
  { immediate: false },
);

// Watcher para detectar cambios en la selección y emitir evento
watch(
  selected,
  (newValue, oldValue) => {
    // No emitir evento durante la inicialización
    if (isInitializing.value) {
      isInitializing.value = false;
      return;
    }

    if (newValue !== null && newValue !== oldValue) {
      emit("selection-changed", {
        menuId: props.menuId,
        include: newValue,
      });
    }
  },
  { immediate: false },
);

onMounted(() => {
  // Inicializar con el valor del store sin emitir evento
  selected.value = menuEditStore.includeStarter;
});
</script>

<template>
  <Select
    class="db-field-control"
    v-model="selected"
    :options="options"
    optionLabel="name"
    optionValue="value"
  ></Select>
</template>
