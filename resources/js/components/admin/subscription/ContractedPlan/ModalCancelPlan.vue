<script setup>
import { ref } from "vue";

// Props del componente
const props = defineProps({
  show: {
    type: Boolean,
    default: false,
  },
  processing: {
    type: Boolean,
    default: false,
  },
});

// Estado interno
const confirmCancellation = ref(false);

// Eventos que emite el componente
const emit = defineEmits(["confirm", "cancel"]);

// Watch para resetear la confirmación cuando se cierra el modal
import { watch } from "vue";
watch(
  () => props.show,
  (newValue) => {
    if (!newValue) {
      confirmCancellation.value = false;
    }
  },
);
</script>

<template>
  <div
    v-if="show"
    class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50"
  >
    <div class="mx-4 w-full max-w-2xl rounded-lg bg-white p-8 relative">
      <!-- Botón cerrar (X) -->
      <button
        @click="$emit('cancel')"
        class="absolute top-4 right-4 flex h-8 w-8 items-center justify-center rounded-full text-gray-400 hover:bg-gray-100 hover:text-gray-600 transition-colors"
        type="button"
      >
        <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
          <path
            fill-rule="evenodd"
            d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
            clip-rule="evenodd"
          ></path>
        </svg>
      </button>

      <!-- Encabezado con ícono de advertencia -->
      <div class="mb-6 flex items-center justify-center gap-2 text-center">
        <i class="pi pi-exclamation-triangle !text-2xl text-red-500"></i>
        <h3 class="text-xl font-bold text-heading">
          ¿Estás seguro de que quieres darte de baja?
        </h3>
      </div>

      <!-- Subtítulo -->
      <div class="mb-4 text-center">
        <p class="text-base font-medium text-heading">
          Al darte de baja de este plan:
        </p>
      </div>

      <!-- Lista de consecuencias -->
      <div class="mb-6">
        <div class="space-y-3">
          <div class="flex items-start">
            <div
              class="mr-3 mt-1.5 h-2 w-2 flex-shrink-0 rounded-full bg-red-500"
            ></div>
            <span class="text-sm text-paragraph">
              Perderás el acceso a los beneficios incluidos.
            </span>
          </div>
          <div class="flex items-start">
            <div
              class="mr-3 mt-1.5 h-2 w-2 flex-shrink-0 rounded-full bg-red-500"
            ></div>
            <span class="text-sm text-paragraph">
              No se te cobrará en el próximo ciclo de facturación.
            </span>
          </div>
          <div class="flex items-start">
            <div
              class="mr-3 mt-1.5 h-2 w-2 flex-shrink-0 rounded-full bg-red-500"
            ></div>
            <span class="text-sm font-medium text-paragraph">
              Dejarás de tener acceso a la aplicación.
            </span>
          </div>
        </div>
      </div>

      <!-- Información importante -->
      <div class="mb-6 rounded-lg border border-red-200 bg-red-50 p-4">
        <div class="flex items-center">
          <svg
            class="mr-2 h-5 w-5 text-red-600"
            fill="currentColor"
            viewBox="0 0 20 20"
          >
            <path
              fill-rule="evenodd"
              d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z"
              clip-rule="evenodd"
            ></path>
          </svg>
          <p class="text-sm font-medium text-red-800">
            Esta acción no se puede deshacer.
          </p>
        </div>
      </div>

      <!-- Confirmación -->
      <div class="mb-6">
        <div class="flex items-center">
          <input
            type="radio"
            id="confirm_cancellation"
            v-model="confirmCancellation"
            :value="true"
            class="mr-3 h-4 w-4 border-gray-300"
          />
          <label
            for="confirm_cancellation"
            class="cursor-pointer text-sm font-medium text-gray-700"
          >
            ¿Deseas continuar con la baja del plan?
          </label>
        </div>
      </div>

      <!-- Botones -->
      <div class="flex justify-center space-x-4">
        <button
          @click="$emit('cancel')"
          class="rounded-lg border border-gray-300 bg-gray-100 px-6 py-2 text-sm font-medium text-paragraph transition-colors hover:bg-gray-200"
        >
          Cancelar
        </button>
        <button
          @click="$emit('confirm')"
          :disabled="!confirmCancellation || processing"
          :class="[
            'rounded-lg border border-transparent px-6 py-2 text-sm font-medium text-white transition-colors',
            !confirmCancellation || processing
              ? 'cursor-not-allowed bg-gray-400'
              : 'bg-red-600 hover:bg-red-700',
          ]"
        >
          <span v-if="processing" class="flex items-center">
            <i class="pi pi-spin pi-spinner mr-2"></i>
            Procesando...
          </span>
          <span v-else> Sí, darme de baja </span>
        </button>
      </div>
    </div>
  </div>
</template>
