<script setup>
import { ref, onMounted, computed } from "vue";
import { useMenuEditStore } from "../../../stores/menuEdit";
import { useI18n } from "vue-i18n";
import { useToastServiceTenant } from "@/services/useToastServiceTenant";
import { useToastHandlerTenantStore } from "@/stores/tenant/toast_handler";

// Inicialización de i18n
const { t: $t } = useI18n();

// * Store
const menuEditStore = useMenuEditStore();
const toastService = useToastServiceTenant();
const toastHandlerTenantStore = useToastHandlerTenantStore();

// * Props
const props = defineProps({
  itemInfo: {
    type: Object,
    default: () => ({}),
  },
});

// * Emits
const emit = defineEmits(["update"]);

// * Data
const infoModal = ref(null);
const nameMenuCategory = ref("");
const disabledButtonSave = ref(false);

// * Computed
const isInputEmpty = computed(() => {
  return !nameMenuCategory.value || nameMenuCategory.value.trim() === "";
});

const buttonText = computed(() => {
  return isInputEmpty.value ? $t("button.reset") : $t("label.save");
});

const helpMessage = computed(() => {
  return isInputEmpty.value
    ? $t("message.empty_name_will_reset")
    : $t("message.new_name_will_be_saved");
});

// * Methods
const updateName = async () => {
  disabledButtonSave.value = true;
  let res = null;

  const fd = new FormData();
  fd.append("new_name", nameMenuCategory.value);
  fd.append("slug", props.itemInfo.slug);

  try {
    res = await menuEditStore.updateNameMenuCategory(fd);
    infoModalHide();
    nameMenuCategory.value = "";
  } catch (error) {
    res = error;
    // console.error("Error updating name:", error); // Opcional para depuración
  } finally {
    disabledButtonSave.value = false;
    emit("update");
    toastHandlerTenantStore.handleAlertRes(res, $t("message.name_updated"));
  }
};

const infoModalShow = () => {
  if (infoModal.value) {
    infoModal.value.classList.add("active");
    document.body.style.overflowY = "hidden";
  }
};

const infoModalHide = () => {
  if (infoModal.value) {
    infoModal.value.classList.remove("active");
    document.body.style.overflowY = "auto";
  }
};

const transName = (name) => {
  if (
    name == "salads" ||
    name == "starters" ||
    name == "desserts" ||
    name == "drinks" ||
    name == "main_dish"
  ) {
    return true;
  }
  return false;
};

onMounted(() => {
  toastHandlerTenantStore.toastServiceTenant = toastService;
});

defineExpose({
  infoModalShow,
});
</script>

<template>
  <div ref="infoModal" class="modal z-[90] flex items-center justify-center">
    <div class="modal-dialog">
      <div class="modal-header">
        <h3 class="modal-title px-3 text-base font-medium">
          {{
            transName(props.itemInfo.name)
              ? $t(`label.${props.itemInfo.name}`)
              : props.itemInfo.name
          }}
        </h3>
        <button
          @click.stop="infoModalHide"
          class="modal-close fa-regular fa-circle-xmark"
        ></button>
      </div>

      <div class="modal-body">
        <form @submit.prevent="updateName">
          <!-- Nombre -->
          <div class="col-12">
            <label for="name" class="db-field-title required">{{
              $t("label.name")
            }}</label>
            <input
              type="text"
              class="db-field-control"
              v-model="nameMenuCategory"
              :placeholder="$t('label.enter_new_name')"
            />
            <!-- Mensaje de ayuda -->
            <small class="block mt-2 text-sm" :class="isInputEmpty ? 'text-amber-600' : 'text-green-600'">
              <i :class="isInputEmpty ? 'lab lab-information' : 'lab lab-check-circle'" class="mr-1"></i>
              {{ helpMessage }}
            </small>
          </div>
          <div class="col-12">
            <div class="mt-4 flex flex-wrap gap-3">
              <button
                type="submit"
                class="db-btn py-2 text-white"
                :class="isInputEmpty ? 'bg-amber-500 hover:bg-amber-600' : 'bg-primary hover:bg-primary-dark'"
                :disabled="disabledButtonSave"
              >
                <i :class="isInputEmpty ? 'lab lab-refresh' : 'lab lab-save'"></i>
                <span>{{ buttonText }}</span>
              </button>

              <button
                type="button"
                class="modal-btn-outline modal-close"
                @click.stop="infoModalHide"
              >
                <i class="lab lab-close"></i>
                <span>{{ $t("button.close") }}</span>
              </button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>
