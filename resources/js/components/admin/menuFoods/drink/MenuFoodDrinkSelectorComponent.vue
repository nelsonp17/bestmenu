<script setup>
import Select from "primevue/select";
import { ref, computed, watch, onMounted } from "vue";
import { useI18n } from "vue-i18n";
import { useMenuEditStore } from "@/stores/menuEdit";

const menuEditStore = useMenuEditStore();

const props = defineProps({
  drinks: { type: Array, required: true },
  menuId: { type: [String, Number], required: true },
});

const emit = defineEmits(['selection-changed']);

const selected = ref({});

// Variable para controlar si es la inicialización
const isInitializing = ref(true);

const { t } = useI18n();

// Generar opciones dinámicamente basadas en la cantidad de bebidas (ya filtradas como activas)
const options = computed(() => {
  const drinksCount = props.drinks.length;

  const dynamicOptions = [];

  // Agregar opciones según la cantidad de bebidas disponibles
  for (let i = 1; i <= drinksCount; i++) {
    if (i === 1) {
      dynamicOptions.push({
        name: `${i} ${t("label.drink_select")}`,
        value: i,
      });
    } else {
      dynamicOptions.push({
        name: `${i} ${t("label.drinks_select")}`,
        value: i,
      });
    }
  }

  return dynamicOptions;
});

// Función para obtener el número de bebidas de la opción seleccionada
const getSelectedNumber = (selectedValue) => {
  // Con optionValue="value", selectedValue ya es el valor numérico
  return selectedValue;
};

// Watcher para ajustar automáticamente la selección cuando cambian las bebidas
watch(
  () => props.drinks.length,
  (newCount, oldCount) => {
    if (selected.value !== null && selected.value !== 0) {
      const selectedNumber = getSelectedNumber(selected.value);

      // Si la opción seleccionada ya no existe (porque se eliminaron bebidas)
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
  () => menuEditStore.includeDrink,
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
      emit('selection-changed', {
        menuId: props.menuId,
        include: newValue
      });
    }
  },
  { immediate: false }
);

onMounted(() => {
  // Inicializar con "1" por defecto (value: 1)
  selected.value = menuEditStore.includeDrink;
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
