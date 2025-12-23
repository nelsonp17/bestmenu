<script setup>
import LoadingComponent from "../components/LoadingComponent.vue";
import statusEnum from "../../../enums/modules/statusEnum";
import schedulesEnum from "../../../enums/modules/schedulesEnum.js";
import alertService from "../../../services/alertService";
import { ref, computed, onMounted } from "vue";
import { useRoute } from "vue-router";
import { useI18n } from "vue-i18n";
import { useDiningTableStore, useGlobalStateStore } from "@/stores";

const globalState = useGlobalStateStore();
const diningTableStore = useDiningTableStore();
const route = useRoute();
const { t: $t } = useI18n();

const loading = ref({
  isActive: false,
});

const enums = ref({
  statusEnum: statusEnum,
  statusEnumArray: {
    [statusEnum.ACTIVE]: $t("label.active"),
    [statusEnum.INACTIVE]: $t("label.inactive"),
  },

  schedulesEnum: schedulesEnum,
  schedulesEnumArray: {
    [schedulesEnum.FLEXIBLE]: $t("label.flexible_schedule"),
    [schedulesEnum.FIXED]: $t("label.fixed_schedule"),
  },
});

// Variables de imagen comentadas temporalmente
// const defaultImage = ref(null);
// const previewImage = ref(null);
// const uploadButton = ref(true);
// const resetButton = ref(false);
// const saveButton = ref(false);
// const imageProperty = ref(null);

const diningTables = computed(() => {
  return diningTableStore.show;
});

onMounted(async () => {
  globalState.isLoading = true;
  loading.value.isActive = true;

  diningTableStore
    .fetchShow(route.params.id)
    .then((res) => {
      // Código de imagen comentado temporalmente
      // defaultImage.value = res.data.data.cover;
      // previewImage.value = res.data.data.cover;
      loading.value.isActive = false;
    })
    .catch((error) => {
      loading.value.isActive = false;
      alertService.error(
        error.response?.data?.message || "Error al cargar la mesa",
      );
    });
  globalState.isLoading = false;
});

// Funciones de imagen comentadas temporalmente
/*
const changePreviewImage = (e) => {
  if (e.target.files[0]) {
    previewImage.value = URL.createObjectURL(e.target.files[0]);
    saveButton.value = true;
    resetButton.value = true;
  }
};

const resetPreviewImage = () => {
  imageProperty.value.value = null;
  previewImage.value = defaultImage.value;
  saveButton.value = false;
  resetButton.value = false;
};

const saveImage = () => {
  if (imageProperty.value.files[0]) {
    try {
      loading.value.isActive = true;
      const formData = new FormData();
      formData.append("image", imageProperty.value.files[0]);
      diningTableStore
        .changeImage({
          id: route.params.id,
          form: formData,
        })
        .then((res) => {
          alertService.success($t("message.image_update"));
          defaultImage.value = res.data.data.cover;
          previewImage.value = res.data.data.cover;
          imageProperty.value.value = null;
          saveButton.value = false;
          resetButton.value = false;
          loading.value.isActive = false;
        })
        .catch((err) => {
          loading.value.isActive = false;
          imageErrors.value = err.response.data.errors;
        });
    } catch (err) {
      loading.value.isActive = false;
      alertService.error(err.response.data.message);
    }
  }
};

const imageErrors = ref({});
*/
</script>

<template>
  <LoadingComponent :props="loading" />

  <div class="col-12">
    <div class="mb-4 grid grid-cols-1 sm:mb-0 sm:grid-cols-1">
      <button type="button" class="db-tabBtn active" data-tab="#information">
        <i class="lab lab-information lab-font-size-16"></i>
        {{ $t("label.information") }}
      </button>
      <!-- <button type="button" class="db-tabBtn" data-tab="#image">
        <i class="lab lab-image lab-font-size-16"></i>
        {{ $t("label.images") }}
      </button> -->
    </div>
    <div class="db-tabDiv active" id="information">
      <div class="row py-2">
        <div class="col-12 sm:col-6 !py-1.5">
          <div class="db-list-item p-0">
            <span class="db-list-item-title w-full sm:w-1/2">{{
              $t("label.table_number")
            }}</span>
            <span class="db-list-item-text w-full sm:w-1/2">{{
              diningTables.table_number
            }}</span>
          </div>
        </div>

        <div class="col-12 sm:col-6 !py-1.5">
          <div class="db-list-item p-0">
            <span class="db-list-item-title w-full sm:w-1/2">{{
              $t("label.zone")
            }}</span>
            <span class="db-list-item-text w-full sm:w-1/2">{{
              diningTables.zone_name
            }}</span>
          </div>
        </div>

        <div class="col-12 sm:col-6 !py-1.5">
          <div class="db-list-item p-0">
            <span class="db-list-item-title w-full sm:w-1/2">{{
              $t("label.maximum_capacity")
            }}</span>
            <span class="db-list-item-text w-full sm:w-1/2">
              {{ diningTables.maximum_capacity }}
            </span>
          </div>
        </div>

        <div class="col-12 sm:col-6 !py-1.5">
          <div class="db-list-item p-0">
            <span class="db-list-item-title w-full sm:w-1/2">{{
              $t("label.minimum_capacity")
            }}</span>
            <span class="db-list-item-text w-full sm:w-1/2">{{
              diningTables.minimum_capacity
            }}</span>
          </div>
        </div>

        <!-- <div class="col-12 sm:col-6 !py-1.5">
          <div class="db-list-item p-0">
            <span class="db-list-item-title w-full sm:w-1/2">{{
              $t("label.waiter")
            }}</span>
            <div>
              <span
                v-for="(waiter, waiterIndex) in diningTables.waiter"
                :key="waiterIndex"
              >
                {{ waiter.name }}
                {{
                  waiterIndex < diningTables.waiter.length - 1 ? ",&nbsp;" : ""
                }}
              </span>
            </div>
          </div>
        </div> -->

        <div class="col-12 sm:col-6 !py-1.5">
          <div class="db-list-item p-0">
            <span class="db-list-item-title w-full sm:w-1/2">{{
              $t("label.status")
            }}</span>
            <span class="db-list-item-text w-full sm:w-1/2">{{
              enums.statusEnumArray[diningTables.status]
            }}</span>
          </div>
        </div>

        <!-- <div class="col-12 sm:col-6 !py-1.5">
          <div class="db-list-item p-0">
            <span class="db-list-item-title w-full sm:w-1/2">{{
              $t("label.allow_to_join")
            }}</span>
            <span class="db-list-item-text w-full sm:w-1/2">
              {{ diningTables.join ? "Si" : "No" }}
            </span>
          </div>
        </div> -->

        <div class="col-12 !py-1.5">
          <div class="db-list-item p-0">
            <span class="db-list-item-text mt-2 w-full">
              <span class="db-list-item-title mt-2">{{
                $t("label.description")
              }}</span
              ><br />
              <span class="mt-2">{{ diningTables.description }}</span>
            </span>
          </div>
        </div>
      </div>
    </div>

    <!-- Sección de imagen comentada temporalmente -->
    <!--
    <div class="db-tabDiv" id="image">
      <div class="row py-2">
        <div class="col-12 sm:col-5">
          <img class="db-image" alt="slider" :src="previewImage" />
        </div>
        <form @submit.prevent="saveImage">
          <p class="mt-2">{{ $t("label.size") }}: (262px,182px)</p>
          <div class="flex gap-3 py-4 md:gap-4">
            <label
              for="photo"
              class="db-btn relative h-[38px] cursor-pointer bg-primary text-white shadow-[0px_6px_10px_rgba(23,_114,_255,_0.24)]"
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
              class="db-btn h-[38px] bg-[#1AB759] text-white shadow-[0px_6px_10px_rgba(26,_183,_89,_0.24)]"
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
        </form>
      </div>
    </div>
    -->
  </div>
</template>
