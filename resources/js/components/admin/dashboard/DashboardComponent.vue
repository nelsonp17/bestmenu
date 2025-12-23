<script setup>
import LoadingComponent from "../components/LoadingComponent.vue";
import OverviewComponent from "./OverviewComponent.vue";
import SalesSummaryComponent from "./SalesSummaryComponent.vue";
import CustomerStatsComponent from "./CustomerStatsComponent.vue";
import { useI18n } from "vue-i18n";
import ENV from "../../../config/env";
import { useAuthStore } from "@/stores/central/auth";
import { computed, onMounted, reactive } from "vue";
import BestSellingItemsComponent from "./BestSellingItemsComponent.vue";
import LatestOffersComponent from "./LatestOffersComponent.vue";
import { useGlobalStateStore } from "@/stores";

// Inicialización de i18n
const { t: $t, locale } = useI18n();
const globalState = useGlobalStateStore();

const loading = reactive({
  isActive: false,
});
const authStore = useAuthStore();

const authInfo = computed(() => {
  return authStore.getAuthInfo;
});

const visitorMessage = () => {
  let greet;
  const myDate = new Date();
  const hrs = myDate.getHours();
  if (hrs < 12) {
    greet = $t("message.good_morning");
  } else if (hrs >= 12 && hrs <= 17) {
    greet = $t("message.good_afternoon");
  } else if (hrs >= 17 && hrs <= 24) {
    greet = $t("message.good_evening");
  }
  return greet;
};


onMounted(async () => {
  globalState.isLoading = false;
});

</script>

<template>
  <LoadingComponent :props="loading" />
  <!-- <div v-if="demo === 'true' || demo === 'TRUE' || demo === 'True' || demo === '1' || demo === 1"
        class="mb-4 bg-red-100 p-2 pl-4  rounded">
        <h2 class="mb-1">{{ $t('label.reminder') }}</h2>
        <p>{{ $t('label.data_reset') }}</p>
    </div> -->

  <div class="mb-8">
    <h3 class="text-[26px] font-semibold capitalize leading-10 text-primary">
      {{ visitorMessage() }}
    </h3>
    <h4 class="text-[22px] font-medium capitalize leading-[34px]">
      {{ authInfo.name }}
    </h4>
  </div>
  <!--========OVERVIEW START=============-->
  <OverviewComponent />

  <div class="row">
    <!--========SALES SUMMARY START=============-->
    <SalesSummaryComponent />

    <!--========CUSTOMER STATS START=============-->
    <CustomerStatsComponent />

    <!-- Productos más vendidos -->
    <BestSellingItemsComponent />

    <!-- Ofertas más actuales -->
    <LatestOffersComponent />
  </div>
</template>
