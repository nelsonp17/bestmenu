<script setup>
import { ref, watch, onMounted } from "vue";
import { useI18n } from "vue-i18n";

const { t: $t } = useI18n();

const props = defineProps({
  // ID para identificar el modal
  modalId: {
    type: String,
    default: "modal-confirm-complete",
  },
  // Mensaje a mostrar en la confirmación
  message: {
    type: String,
    default: "",
  },
  // Si el modal está visible
  isVisible: {
    type: Boolean,
    default: false,
  },

  phoneNumber: {
    type: String,
    default: "",
  },
});

const emit = defineEmits(["confirm", "cancel"]);

const modalRef = ref(null);
const disabledButtonConfirm = ref(false);

// Mostrar el modal
const showModal = () => {
  if (modalRef.value) {
    modalRef.value.classList.add("active");
    document.body.style.overflowY = "hidden";
  }
};

// Ocultar el modal
const hideModal = () => {
  if (modalRef.value) {
    modalRef.value.classList.remove("active");
    document.body.style.overflowY = "auto";
  }
  emit("cancel");
};

// Confirmar la acción
const confirmAction = () => {
  if (disabledButtonConfirm.value) return;

  disabledButtonConfirm.value = true;

  emit("confirm");
  hideModal();

  setTimeout(() => {
    disabledButtonConfirm.value = false;
  }, 500);
};

// Observar cambios en la propiedad isVisible - sin immediate para evitar el error
watch(
  () => props.isVisible,
  (newValue) => {
    if (newValue) {
      showModal();
    } else {
      hideModal();
    }
  },
);

onMounted(() => {
  if (props.isVisible) {
    showModal();
  }
});
</script>

<template>
  <!-- Modal Confirm Update Zone -->
  <div
    :id="modalId"
    ref="modalRef"
    class="modal flex items-center justify-center bg-black bg-opacity-50 backdrop-blur-sm"
  >
    <div
      class="modal-cancel-div relative mx-4 w-full max-w-md transform rounded-2xl bg-white p-8 shadow-2xl transition-all"
    >
      <div class="text-center">
        <!-- Warning Icon -->
        <div
          class="mx-auto mb-6 flex h-20 w-20 items-center justify-center rounded-full bg-negative-light"
        >
          <div
            class="flex h-12 w-12 items-center justify-center rounded-full bg-negative"
          >
            <span class="text-2xl font-bold text-white">!</span>
          </div>
        </div>

        <!-- Title -->
        <h2 class="mb-3 text-2xl font-bold text-heading">
          Antes de modificar la zona, contacta al comensal para asegurarte de
          que está de acuerdo
          <span class="text-primary">{{ phoneNumber }}</span>
        </h2>

        <!-- Message -->
        <p class="mb-8 text-base leading-relaxed text-paragraph">
          {{ message }}
        </p>

        <!-- Action Buttons -->
        <div class="flex flex-col gap-3 sm:flex-row sm:gap-4">
          <button
            @click.stop="hideModal"
            class="flex-1 rounded-xl border-2 border-gray-300 bg-white px-6 py-3 text-base font-semibold text-gray-700 transition-all duration-200 hover:border-gray-400 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-gray-300 focus:ring-offset-2"
          >
            {{ $t("label.no") }}
          </button>
          <button
            :disabled="disabledButtonConfirm"
            @click.prevent="confirmAction"
            class="flex-1 transform rounded-xl bg-negative px-6 py-3 text-base font-semibold text-white shadow-lg transition-all duration-200 hover:shadow-xl focus:outline-none focus:ring-2 focus:ring-negative focus:ring-offset-2"
          >
            {{ $t("label.yes") }}
          </button>
        </div>
      </div>
    </div>
  </div>
</template>
