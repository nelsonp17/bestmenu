<script setup>
// Props del componente
const props = defineProps({
  show: {
    type: Boolean,
    default: false,
  },
  planToConfirm: {
    type: String,
    default: "basico",
  },
  additionalUsers: {
    type: Number,
    default: 0,
  },
  additionalUsersCost: {
    type: Number,
    default: 0,
  },
  totalPremiumPrice: {
    type: Number,
    default: 199,
  },
  checkingPaymentMethod: {
    type: Boolean,
    default: false,
  },
  hasPaymentMethod: {
    type: Boolean,
    default: false,
  },
  isSpain: {
    type: Boolean,
    default: false,
  },
});

// Eventos que emite el componente
const emit = defineEmits(["confirm", "cancel"]);
</script>

<template>
  <div
    :class="['fixed inset-0 z-50 flex items-center justify-center bg-black/50 transition-opacity duration-300 overflow-hidden', show ? 'modal-active opacity-100' : 'modal-closed opacity-0 pointer-events-none']"
  >
    <div class="modal-dialog-centered max-h-[90vh] overflow-y-auto py-2">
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

      <!-- Encabezado con ícono de check -->
      <div class="mb-6 flex items-center justify-center gap-2 text-center">
        <i
          class="pi pi-check-circle !text-2xl"
          :class="{
            'text-gray-600': planToConfirm === 'basico',
            'text-blue-600': planToConfirm === 'popular',
            'text-purple-600': planToConfirm === 'plus',
            'text-orange-500': planToConfirm === 'premium',
          }"
        ></i>
        <h3 class="text-xl font-bold text-heading">
          Suscríbete al Plan
          {{ planToConfirm.charAt(0).toUpperCase() + planToConfirm.slice(1) }}
        </h3>
      </div>

      <!-- Mensaje promocional -->
      <div class="mb-6 text-center">
        <p class="text-sm text-paragraph">
          ¡Disfruta de todas las funciones esenciales sin compromiso y con total
          libertad!
        </p>
      </div>

      <!-- Características incluidas -->
      <div class="mb-6">
        <div class="mb-3 flex items-center">
          <svg
            class="mr-2 h-5 w-5 text-primary"
            fill="currentColor"
            viewBox="0 0 20 20"
          >
            <path
              fill-rule="evenodd"
              d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-11a1 1 0 10-2 0v2H7a1 1 0 100 2h2v2a1 1 0 102 0v-2h2a1 1 0 100-2h-2V7z"
              clip-rule="evenodd"
            ></path>
          </svg>
          <span class="font-medium text-heading">Incluye:</span>
        </div>

        <div class="space-y-2 text-sm text-paragraph">
          <!-- Plan Básico -->
          <template v-if="planToConfirm === 'basico'">
            <div>
              - Acceso ilimitado a todas las funcionalidades básicas hasta 2
              usuarios
            </div>
            <div>- Soporte por correo electrónico y teléfono</div>
            <div>- Sin permanencia ni cargos ocultos</div>
          </template>

          <!-- Plan Popular -->
          <template v-else-if="planToConfirm === 'popular'">
            <div>
              - Acceso ilimitado a todas las funcionalidades hasta 5 usuarios
            </div>
            <div>- Soporte por correo electrónico y teléfono</div>
            <div>- Sin permanencia ni cargos ocultos</div>
            <div>- Hasta 2.000 pedidos por mes</div>
          </template>

          <!-- Plan Plus -->
          <template v-else-if="planToConfirm === 'plus'">
            <div>
              - Acceso ilimitado a todas las funcionalidades hasta 20 usuarios
            </div>
            <div>- Soporte por correo electrónico y teléfono</div>
            <div>- Sin permanencia ni cargos ocultos</div>
            <div>- Hasta 10.000 pedidos por mes</div>
            <div>- Dar de alta más sucursales</div>
            <div>- Hacer reservas con google</div>
          </template>

          <!-- Plan Premium -->
          <template v-else-if="planToConfirm === 'premium'">
            <div>
              - Acceso ilimitado a todas las funcionalidades hasta 50 usuarios
            </div>
            <div>- Usuarios adicionales (2€/usuario adicional)</div>
            <div>- Soporte por correo electrónico y teléfono</div>
            <div>- Sin permanencia ni cargos ocultos</div>
            <div>- Pedidos ilimitados</div>
            <div>- Dar de alta más sucursales</div>
            <div>- Hacer reservas con google</div>
            <div>- Sistema de backup</div>
          </template>
        </div>
      </div>

      <!-- Información sobre cancelación -->
      <div class="mb-6 rounded-lg bg-gray-50 p-4">
        <div class="flex items-start">
          <svg
            class="mr-2 mt-0.5 h-5 w-5 text-gray-600"
            fill="currentColor"
            viewBox="0 0 20 20"
          >
            <path
              fill-rule="evenodd"
              d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z"
              clip-rule="evenodd"
            ></path>
          </svg>
          <div>
            <p class="text-sm font-medium text-gray-800">
              Puedes darte de baja en cualquier momento
            </p>
            <p class="text-sm text-gray-600">
              desde tu cuenta, sin penalizaciones.
            </p>
          </div>
        </div>
      </div>

      <!-- Información de precio y usuarios adicionales -->
      <div
        v-if="planToConfirm === 'premium' && additionalUsers > 0"
        class="mb-6 rounded-lg border border-blue-200 bg-blue-50 p-4"
      >
        <p class="text-sm text-blue-800">
          <strong>Usuarios adicionales:</strong> {{ additionalUsers }} ({{
            additionalUsersCost
          }}€/mes)
        </p>
        <p class="text-sm text-blue-800">
          <strong>Total mensual:</strong> {{ totalPremiumPrice }}€
        </p>
      </div>

      <!-- Pregunta de confirmación -->
      <div class="mb-6 text-center">
        <p class="text-sm text-paragraph">
          ¿Deseas confirmar tu suscripción al Plan
          {{ planToConfirm.charAt(0).toUpperCase() + planToConfirm.slice(1) }}?
          Al aceptar, se activará de inmediato y podrás cancelarlo cuando
          quieras.
        </p>
      </div>

      <!-- Indicador de verificación -->
      <div
        v-if="checkingPaymentMethod"
        class="mb-6 rounded-lg border border-blue-200 bg-blue-50 p-4"
      >
        <div class="flex items-center justify-center">
          <i class="pi pi-spin pi-spinner mr-3 text-blue-600"></i>
          <span class="text-sm text-blue-800"
            >Verificando método de pago...</span
          >
        </div>
      </div>

      <!-- Advertencia de método de pago -->
      <div
        v-else-if="!hasPaymentMethod"
        class="mb-6 rounded-lg border border-yellow-200 bg-yellow-50 p-4"
      >
        <div class="flex items-center">
          <svg
            class="mr-2 h-5 w-5 text-yellow-600"
            fill="currentColor"
            viewBox="0 0 20 20"
          >
            <path
              fill-rule="evenodd"
              d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z"
              clip-rule="evenodd"
            ></path>
          </svg>
          <div>
            <p class="text-sm font-medium text-yellow-800">
              Método de pago requerido
            </p>
            <p class="mt-1 text-xs text-yellow-700">
              {{
                isSpain
                  ? "Necesitas configurar tu cuenta bancaria antes de continuar."
                  : "Necesitas configurar tu método de pago antes de continuar."
              }}
            </p>
          </div>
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
          :disabled="checkingPaymentMethod"
          :class="[
            'rounded-lg border border-transparent px-6 py-2 text-sm font-medium text-white transition-colors',
            checkingPaymentMethod
              ? 'cursor-not-allowed bg-gray-400'
              : 'bg-primary hover:bg-primary/90',
          ]"
        >
          <span v-if="checkingPaymentMethod" class="flex items-center">
            <i class="pi pi-spin pi-spinner mr-2"></i>
            Verificando...
          </span>
          <span v-else>
            {{
              hasPaymentMethod
                ? "Aceptar y Suscribirme"
                : "Configurar método de pago"
            }}
          </span>
        </button>
      </div>
    </div>
  </div>
</template>

<style scoped>
.modal-dialog-centered {
  @apply mx-4 w-full max-w-2xl rounded-lg bg-white px-8 pt-6 pb-8 relative shadow-xl;
  transform: translateY(-50px);
  opacity: 0;
  transition-property: all;
  transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
  transition-duration: 300ms;
  transition-timing-function: linear;
  /* Estilos para scroll */
  scrollbar-width: thin;
  scrollbar-color: rgba(156, 163, 175, 0.5) transparent;
}

/* Scrollbar personalizado para webkit */
.modal-dialog-centered::-webkit-scrollbar {
  width: 6px;
}

.modal-dialog-centered::-webkit-scrollbar-track {
  background: transparent;
}

.modal-dialog-centered::-webkit-scrollbar-thumb {
  background-color: rgba(156, 163, 175, 0.5);
  border-radius: 3px;
}

.modal-dialog-centered::-webkit-scrollbar-thumb:hover {
  background-color: rgba(156, 163, 175, 0.7);
}

/* Cuando el modal está activo - animación de entrada */
.modal-active .modal-dialog-centered {
  transform: translateY(0);
  opacity: 1;
}

/* Cuando el modal está cerrado - sin transición (instantáneo) */
.modal-closed .modal-dialog-centered,
.modal-closed {
  transition: none;
}
</style>
