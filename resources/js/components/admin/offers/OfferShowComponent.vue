<script setup>
import LoadingComponent from "../components/LoadingComponent.vue";
import alertService from "../../../services/alertService";
import appService from "../../../services/appService";
import statusEnum from "../../../enums/modules/statusEnum";
import OfferItemListComponent from "./item/OfferItemListComponent.vue";
import { ref, reactive, computed, onMounted, watch } from "vue";
import { useI18n } from "vue-i18n";
import { useRoute } from "vue-router";
import { useOfferStore, useGlobalStateStore } from "@/stores";

const { t: $t } = useI18n();
const offerStore = useOfferStore();
const route = useRoute();

const loading = reactive({
  isActive: false,
});
const globalStateStore = useGlobalStateStore();

const enums = reactive({
  statusEnum: statusEnum,
  statusEnumArray: {
    [statusEnum.ACTIVE]: $t("label.active"),
    [statusEnum.INACTIVE]: $t("label.inactive"),
  },
});

const offer = computed(() => {
  return offerStore.getShow || {};
});

// Reset image error when offer changes
watch(
  () => offer.value.image,
  () => {
    imageError.value = false;
  },
);

onMounted(() => {
  globalStateStore.isLoading = true;
  loading.isActive = true;
  imageError.value = false; // Reset image error state

  if (!route.params.id) {
    console.error("No offer ID provided");
    loading.isActive = false;
    return;
  }

  offerStore
    .fetchShow(route.params.id)
    .then(() => {
      loading.isActive = false;
    })
    .catch((error) => {
      console.error("Error loading offer:", error);
      alertService.error(
        error.response?.data?.message || "Error al cargar la oferta",
      );
      loading.isActive = false;
    }).finally(() => {
      globalStateStore.isLoading = false;
    });
});

const statusClass = (status) => {
  return appService.statusClass(status);
};

const imageError = ref(false);

const getImageUrl = (imageUrl) => {
  if (!imageUrl || imageUrl === "null" || imageUrl === null) {
    return null;
  }

  // Para URLs de Appwrite, intentar mostrarlas directamente
  return imageUrl;
};

const handleImageError = () => {
  imageError.value = true;
};
defineOptions({
  name: "OfferShowComponent",
  components: {
    LoadingComponent,
    OfferItemListComponent,
  },
});
</script>

<template>
  <LoadingComponent :props="loading" />

  <div class="col-12" v-if="!loading.isActive">
    <div class="mb-4 grid grid-cols-1 sm:mb-0 sm:grid-cols-1">
      <button type="button" class="db-tabBtn active" data-tab="#information">
        <i class="lab lab-information lab-font-size-16"></i
        >{{ $t("label.information") }}
      </button>
      <!-- <button type="button" class="db-tabBtn" data-tab="#image">
        <i class="lab lab-image lab-font-size-16"></i>
        {{ $t("label.images") }}
      </button> -->
      <!-- <button type="button" class="db-tabBtn" data-tab="#item"><i class="lab lab-bag-2 lab-font-size-16"></i>
                {{ $t('label.items') }}
            </button> -->
    </div>
    <div class="db-tabDiv active" id="information">
      <div class="row py-2" v-if="offer && Object.keys(offer).length > 0">
        <div class="col-12 sm:col-6 !py-1.5">
          <div class="db-list-item p-0">
            <span class="db-list-item-title w-full sm:w-1/2">{{
              $t("label.name")
            }}</span>
            <span class="db-list-item-text w-full sm:w-1/2">{{
              offer.name || ""
            }}</span>
          </div>
        </div>
        <div class="col-12 sm:col-6 !py-1.5">
          <div class="db-list-item p-0">
            <span class="db-list-item-title w-full sm:w-1/2">{{
              $t("label.amount")
            }}</span>
            <span class="db-list-item-text w-full sm:w-1/2"
              >{{ offer.convert_amount || ""
              }}{{ offer.convert_amount ? "€" : "" }}</span
            >
          </div>
        </div>

        <div class="col-12 sm:col-6 !py-1.5">
          <div class="db-list-item p-0">
            <span class="db-list-item-title w-full sm:w-1/2">{{
              $t("label.start_date")
            }}</span>
            <span class="db-list-item-text w-full sm:w-1/2">{{
              offer.convert_start_date || ""
            }}</span>
          </div>
        </div>

        <div class="col-12 sm:col-6 !py-1.5">
          <div class="db-list-item p-0">
            <span class="db-list-item-title w-full sm:w-1/2"
              >% {{ $t("label.discount") }}</span
            >
            <span class="db-list-item-text w-full sm:w-1/2">
              {{ offer.discount ? parseFloat(offer.discount).toFixed(0) : "" }}
            </span>
          </div>
        </div>

        <div class="col-12 sm:col-6 !py-1.5">
          <div class="db-list-item p-0">
            <span class="db-list-item-title w-full sm:w-1/2">{{
              $t("label.end_date")
            }}</span>
            <span class="db-list-item-text w-full sm:w-1/2">{{
              offer.convert_end_date || ""
            }}</span>
          </div>
        </div>

        <div class="col-12 sm:col-6 !py-1.5">
          <div class="db-list-item p-0">
            <span class="db-list-item-title w-full sm:w-1/2">{{
              $t("label.status")
            }}</span>
            <span class="db-list-item-text">
              <span v-if="offer.status" :class="statusClass(offer.status)">{{
                enums.statusEnumArray[offer.status]
              }}</span>
            </span>
          </div>
        </div>
      </div>

      <!-- Loading state -->
      <div v-else class="row py-2">
        <div class="col-12 text-center">
          <p>{{ $t("message.loading_data_please_wait") }}</p>
        </div>
      </div>
    </div>

    <div class="db-tabDiv" id="image">
      <div class="row py-2">
        <div class="col-12">
          <div class="text-center">
            <img
              v-if="
                offer &&
                offer.image &&
                offer.image !== 'null' &&
                offer.image !== null &&
                !imageError
              "
              class="db-image mx-auto"
              alt="offer"
              :src="getImageUrl(offer.image)"
              @error="handleImageError"
            />
            <div
              v-else
              class="db-image mx-auto flex items-center justify-center bg-gray-200"
            >
              <span class="text-gray-500">
                {{
                  imageError ? "Error al cargar imagen" : $t("label.no_image")
                }}
              </span>
            </div>
            <p class="mt-2 text-gray-600">
              {{ $t("label.size") }}: (548px,140px)
            </p>
          </div>
        </div>
      </div>
    </div>
    <!-- <div class="db-tabDiv" id="item">
            <OfferItemListComponent :offer="parseInt($route.params.id)" />
        </div> -->
  </div>
</template>
