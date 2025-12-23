<script setup>
import { computed, onMounted, ref } from "vue";
// import { useCompanyStore } from '@/stores/company';

// Props del componente
const props = defineProps({
  planId: {
    type: String,
    required: true,
  },
  selectedPlan: {
    type: String,
    required: true,
  },
  isSubscribed: {
    type: String,
    required: true,
  },
  title: {
    type: String,
    required: true,
  },
  planDisplayName: {
    type: String,
    required: true,
  },
  badgeClasses: {
    type: String,
    required: true,
  },
  features: {
    type: Array,
    required: true,
  },
  price: {
    type: Number,
    required: true,
  },
  additionalUsers: {
    type: Number,
    default: 0,
  },
  additionalUsersCost: {
    type: Number,
    default: 0,
  },
  gradientClasses: {
    type: String,
    required: true,
  },
  offerText: {
    type: String,
    required: true,
  },
  hasPaymentMethod: {
    type: Boolean,
    required: true,
  },
});

// Computed properties
const isActive = computed(() => props.selectedPlan === props.planId);

const isCurrentPlan = computed(() => props.isSubscribed === props.planId);

const displayPrice = computed(() => {
  if (props.planId === "premium") {
    return props.price + props.additionalUsersCost;
  }
  return props.price;
});

const buttonText = computed(() => {
  return isCurrentPlan.value ? "Suscrito a este plan" : "Cambiar a este plan";
});

const buttonClasses = computed(() => {
  return isCurrentPlan.value ? "bg-green-500" : "bg-gray-800 hover:bg-gray-900";
});

// Métodos
const handleButtonClick = () => {
  emit("show-confirmation", props.planId);
  // if (!isCurrentPlan.value) {
  //   if (!hasPaymentMethod.value) {
  //     // No hacer nada, el mensaje ya está visible
  //     return;
  //   }
  //   emit("show-confirmation", props.planId);
  // }
};

// Eventos que emite el componente
const emit = defineEmits([
  "show-confirmation",
  "cancel-plan",
  "increment-users",
  "decrement-users",
]);
</script>

<template>
  <div
    v-if="isActive"
    :key="planId"
    class="plan-detail-card overflow-hidden rounded-lg bg-white shadow-2xl"
  >
    <div class="p-8">
      <!-- Encabezado -->
      <div class="mb-6 flex items-center justify-between">
        <h2 class="text-2xl font-bold text-heading">
          {{ title }}
        </h2>
        <span
          class="rounded-lg px-4 py-2 text-sm font-bold uppercase"
          :class="badgeClasses"
        >
          {{ planDisplayName }}
        </span>
      </div>

      <!-- Lista de características -->
      <div class="mb-8 space-y-4">
        <div
          v-for="(feature, index) in features"
          :key="index"
          class="flex items-center space-x-3 py-3"
          :class="[
            index < features.length - 1 ? 'border-b border-gray-100' : '',
            { 'opacity-50': !feature.included },
          ]"
        >
          <!-- Ícono -->
          <svg
            class="h-6 w-6"
            :class="feature.included ? 'text-green-500' : 'text-red-500'"
            fill="currentColor"
            viewBox="0 0 20 20"
          >
            <path
              v-if="feature.included"
              fill-rule="evenodd"
              d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
              clip-rule="evenodd"
            ></path>
            <path
              v-else
              fill-rule="evenodd"
              d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
              clip-rule="evenodd"
            ></path>
          </svg>

          <!-- Texto de característica -->
          <span class="font-medium text-gray-700">
            {{ feature.text }}
          </span>

          <!-- Controles adicionales para premium -->
          <div
            v-if="feature.type === 'additional-users'"
            class="ml-9 flex items-center space-x-4"
          >
            <button
              @click="$emit('decrement-users')"
              class="flex h-6 w-6 items-center justify-center rounded-full bg-primary/90 transition-colors hover:bg-primary"
              :class="{
                'cursor-not-allowed opacity-50': additionalUsers === 0,
              }"
              :disabled="additionalUsers === 0"
            >
              <svg
                class="h-4 w-4 text-white"
                fill="currentColor"
                viewBox="0 0 20 20"
              >
                <path
                  fill-rule="evenodd"
                  d="M3 10a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z"
                  clip-rule="evenodd"
                ></path>
              </svg>
            </button>
            <span class="text-sm font-medium text-gray-700">
              {{ additionalUsers }}
            </span>
            <button
              @click="$emit('increment-users')"
              class="flex h-6 w-6 items-center justify-center rounded-full bg-primary/90 transition-colors hover:bg-primary"
            >
              <svg
                class="h-4 w-4 text-white"
                fill="currentColor"
                viewBox="0 0 20 20"
              >
                <path
                  fill-rule="evenodd"
                  d="M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z"
                  clip-rule="evenodd"
                ></path>
              </svg>
            </button>
            <span class="ml-2 text-sm text-gray-600">
              {{ additionalUsersCost }}€/mes
            </span>
          </div>
        </div>
      </div>

      <!-- Sección inferior con gradiente -->
      <div class="rounded-lg p-6" :class="gradientClasses">
        <div
          class="mb-4 flex flex-col items-center justify-between sm:flex-row"
        >
          <!-- Botón de acción -->
          <button
            @click="handleButtonClick"
            class="mb-3 w-full rounded-full px-8 py-3 font-bold text-white transition-colors sm:w-auto"
            :class="buttonClasses"
          >
            <i
              v-if="!hasPaymentMethod && !isCurrentPlan"
              class="pi pi-exclamation-triangle mr-2"
            ></i>
            {{ buttonText }}
          </button>

          <!-- Precio -->
          <div class="text-right">
            <div class="text-sm text-gray-600">Precio total:</div>
            <div class="text-2xl font-bold">
              {{ displayPrice }}€<span class="text-sm font-normal">/mes</span>
            </div>
          </div>
        </div>

        <!-- Fila inferior con oferta y botón de cancelar -->
        <div class="mt-2 flex justify-between text-sm text-gray-600">
          <span class="font-semibold">{{ offerText }}</span>
          <button
            v-if="isCurrentPlan"
            @click="$emit('cancel-plan')"
            class="btn"
          >
            <span class="font-semibold text-negative"
              >Darse de baja en el plan</span
            >
          </button>
        </div>

        <div class="mt-2 flex">
          <!-- Mensaje de método de pago requerido -->
          <div
            v-if="!hasPaymentMethod"
            class="mt-3 rounded-lg border border-orange-200 bg-orange-50 p-3"
          >
            <div class="flex items-start">
              <i
                class="pi pi-exclamation-triangle mr-2 mt-0.5 text-orange-500"
              ></i>
              <div>
                <p class="text-sm font-medium text-orange-800">
                  Método de pago requerido
                </p>
                <p class="mt-1 text-xs text-orange-600">
                  Para suscribirte a este plan, primero debes agregar un método
                  de pago en
                  <strong>Configuración > Métodos de Pago</strong>
                </p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>
