<!-- eslint-disable vue/block-lang -->
<script setup>
import { ref, reactive, computed, onMounted, watch } from "vue";
import { useRoute } from "vue-router";
import LoadingComponent from "../components/LoadingComponent.vue";
import alertService from "../../../services/alertService";
import ItemVariationListComponent from "./variation/ItemVariationListComponent.vue";
import ItemExtraListComponent from "./extra/ItemExtraListComponent.vue";
import ItemAddonListComponent from "./addon/ItemAddonListComponent.vue";
import ItemEditComponent from "./ItemEditComponent.vue";
import { useI18n } from "vue-i18n";
import { useItemEditStore } from "@/stores/itemEdit";
import ModalAlert from "@/components/ModalAlert.vue";
import { useToastServiceTenant } from "@/services/useToastServiceTenant";
import { useToastHandlerTenantStore } from "@/stores/tenant/toast_handler";
import { useToast } from "vue-toastification";
import { useGlobalStateStore, useBranchStore } from "@/stores";

// Inicialización de i18n
const { t: $t } = useI18n();

// * Stores
const globalState = useGlobalStateStore();
const itemEditStore = useItemEditStore();
const branchStore = useBranchStore();

// Toast Service
const toastService = useToastServiceTenant();
const toastHandlerTenantStore = useToastHandlerTenantStore();
const toast = useToast();

// Estado reactivo
const loading = reactive({
  isActive: false,
});

const currentBranchData = computed(() => {
  return branchStore.show;
});

const showAlertModal = ref(null);

const mainImage = ref(false);
const defaultImage = ref(null);
const previewImage = ref(null);
const uploadButton = ref(true);
const resetButton = ref(false);
const saveButton = ref(false);
const imageProperty = ref(null); // Referencia para el input de imagen
const newImage = ref(null);

const disabledButtonSaveImage = ref(false);

const route = useRoute();

// * Computed
const item = computed(() => itemEditStore.itemShow);

// * Methods
const list = async () => {
  loading.isActive = true;
  try {
    const res = await itemEditStore.fetchItemById(route.params.id);
    defaultImage.value = res.preview;
    previewImage.value = res.preview;
    mainImage.value = res.is_main_image;
  } catch (error) {
    console.log(error);
    alertService.error("error.response.data.message");
  } finally {
    loading.isActive = false;
  }
};

const changePreviewImage = (e) => {
  if (e.target.files[0]) {
    previewImage.value = URL.createObjectURL(e.target.files[0]);
    saveButton.value = true;
    resetButton.value = true;

    newImage.value = imageProperty.value.files[0];

    // Restablecer el valor del input de archivo
    e.target.value = null;
  }
};

const resetPreviewImage = () => {
  imageProperty.value.value = null;
  previewImage.value = defaultImage.value;
  saveButton.value = false;
  resetButton.value = false;
};

const saveImage = async () => {
  let res;
  disabledButtonSaveImage.value = true;

  const fd = new FormData();

  fd.append("image", newImage.value);

  try {
    loading.isActive = true;

    toast.info($t("message.loading_data_please_wait"));

    res = await itemEditStore.changeImage(route.params.id, fd);

    saveButton.value = false;
    resetButton.value = false;
  } catch (err) {
    res = err;
  } finally {
    loading.isActive = false;
    disabledButtonSaveImage.value = false;
    toastHandlerTenantStore.handleAlertRes(res, $t("message.image_update"));
  }
};

const revertMainImage = () => {
  mainImage.value = false;
};

watch(mainImage, (newValue) => {
  if (newValue === true && !item.value.is_main_image) {
    showAlert();
  }
});

const showAlert = () => {
  if (showAlertModal.value) {
    showAlertModal.value.alertModalShow();
  }
};

onMounted(async () => {
  globalState.isLoading = false;
  toastHandlerTenantStore.toastServiceTenant = toastService;
  await list();
  showAlertModal.value = ref(null);
  globalState.isLoading = false;
});
</script>

<template>
  <LoadingComponent :props="loading" />

  <div class="col-12" v-if="item">
    <div class="mb-4 grid grid-cols-1 sm:mb-0 sm:grid-cols-5">
      <button type="button" class="db-tabBtn active" data-tab="#information">
        <i class="lab lab-information lab-font-size-16"></i>
        {{ $t("label.information") }}
      </button>
      <button type="button" class="db-tabBtn" data-tab="#image">
        <i class="lab lab-image lab-font-size-16"></i>
        {{ $t("label.images") }}
      </button>
      <button type="button" class="db-tabBtn" data-tab="#variations">
        <i class="lab lab-variation lab-font-size-16"></i>
        {{ $t("label.variation") }}
      </button>
      <button type="button" class="db-tabBtn" data-tab="#extra">
        <i class="lab lab-extra lab-font-size-16"></i>
        {{ $t("label.extra") }}
      </button>
      <button type="button" class="db-tabBtn" data-tab="#addon">
        <i class="lab lab-addon lab-font-size-16"></i>
        {{ $t("label.addon") }}
      </button>
    </div>

    <!-- Information -->
    <div class="db-tabDiv active" id="information">
      <ItemEditComponent :item="item" @updateItem="list" />
    </div>

    <!-- Image -->
    <div class="db-tabDiv" id="image">
      <div class="row py-2">
        <div class="col-12 sm:col-5">
          <img class="db-image" alt="slider" :src="previewImage" />
        </div>
        <form @submit.prevent="saveImage" v-if="currentBranchData.option != 1">
          <p class="mt-2">{{ $t("label.size") }}: (512px,512px)</p>
          <div class="flex gap-3 py-4 md:gap-4">
            <label
              for="photo"
              class="db-btn relative h-[38px] cursor-pointer bg-[#22c55e] text-white shadow-[0px_6px_10px_rgba(23,_114,_255,_0.24)]"
            >
              <i class="lab lab-upload-image"></i>
              <span class="hidden sm:inline-block">{{
                $t("button.upload_new_image")
              }}</span>
              <input
                v-if="uploadButton"
                @change="changePreviewImage"
                ref="imageProperty"
                accept="image/png, image/jpeg, image/jpg"
                type="file"
                id="photo"
                class="absolute left-0 top-0 -z-10 h-full w-full opacity-0"
              />
            </label>
            <button
              v-if="saveButton"
              type="submit"
              class="db-btn h-[38px] bg-primary text-white shadow-[0px_6px_10px_rgba(26,_183,_89,_0.24)]"
              :disabled="disabledButtonSaveImage"
            >
              <i class="lab lab-tick-circle-2"></i>
              <span class="hidden sm:inline-block">{{
                $t("button.save")
              }}</span>
            </button>
            <button
              v-if="resetButton"
              @click="resetPreviewImage"
              type="button"
              class="db-btn-outline h-[38px] !border-[#FB4E4E] !bg-white !text-[#FB4E4E] shadow-[0px_6px_10px_rgba(251,_78,_78,_0.24)]"
            >
              <i class="lab lab-reset"></i>
              <span class="hidden sm:inline-block">{{
                $t("button.reset")
              }}</span>
            </button>
          </div>

          <!-- <label class="flex items-center gap-1">
            <input :disabled="mainImage" type="checkbox" v-model="mainImage" />
            {{ $t("label.set_main_image") }}
          </label> -->
        </form>
      </div>
    </div>

    <div class="db-tabDiv" id="variations">
      <ItemVariationListComponent :item="$route.params.id" />
    </div>
    <div class="db-tabDiv" id="extra">
      <ItemExtraListComponent :item="$route.params.id" />
    </div>
    <div class="db-tabDiv" id="addon">
      <ItemAddonListComponent :item="$route.params.id" />
    </div>
  </div>

  <!-- * Modal -->
  <ModalAlert
    title="item"
    ref="showAlertModal"
    @cancelMainImage="revertMainImage"
  />
</template>
