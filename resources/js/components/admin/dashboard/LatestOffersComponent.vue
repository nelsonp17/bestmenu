<script setup>
import { ref, onMounted } from "vue";
import { useI18n } from "vue-i18n";
import LoadingComponent from "../components/LoadingComponent.vue";
// Asegúrate de que la ruta al store de Pinia sea correcta
import { useDashboardStore } from "@/stores/dashboard"; // O la ruta correcta a tu store

const { t } = useI18n();
const dashboardStore = useDashboardStore();

const loading = ref({
  isActive: false,
});
const latest_offers = ref([]); // Initialize as an empty array

const fetchLatestOffers = async () => {
  loading.value.isActive = true;
  try {
    // Usando la nueva acción en el store de Pinia para obtener las últimas ofertas
    const res = await dashboardStore.fetchLatestOffers();
    latest_offers.value = res?.data?.data || []; // Ensure it's an array
  } catch (error) {
    console.error("Error fetching latest offers:", error);
    latest_offers.value = []; // Clear items on error
    // Opcional: mostrar un mensaje de error al usuario
  } finally {
    loading.value.isActive = false;
  }
};

onMounted(() => {
  fetchLatestOffers();
});
</script>

<template>
  <LoadingComponent :props="loading" />
  <div class="col-12 xl:col-6">
    <div class="db-card">
      <div class="db-card-header">
        <div class="db-card-title flex items-center gap-2">
          <i class="lab lab-offer lab-font-size-20 lab-color-primary"></i>
          {{ $t("label.latest_offers") }}
        </div>
      </div>
      <div class="db-card-body">
        <ul class="grid grid-cols-4 gap-3">
          <li
            class="pos-card-height rounded-2xl border transition border-[#EFF0F6] bg-white hover:shadow-xs"
            v-if="latest_offers.length > 0"
            v-for="offer in latest_offers"
            :key="offer.id"
          >
            <!-- Badge de descuento -->
            <!-- <div
              class="absolute left-4 top-4 z-10 rounded-full bg-negative px-2.5 py-1 text-sm font-bold text-white shadow-lg"
            >
              -{{ Number(offer.discount).toFixed(0) }}%
            </div> -->

            <!-- Imagen grande -->
            <img
              class="pos-image-height w-full rounded-t-2xl"
              :src="offer.image"
              alt="offer"
            />

            <div class="py-3 px-3 rounded-b-2xl">
              <!-- Nombre del producto -->
              <h3 class="text-sm font-semibold text-heading text-ellipsis mb-1">
                {{ offer.name }}
              </h3>
              <!-- Precio -->
              <h4 class="text-heading mb-4">
                ${{ Number(offer.flat_amount_with_discount).toLocaleString("es-ES", { minimumFractionDigits: 2 }) }}
              </h4>
            </div>
          </li>
        </ul>

        <!-- Estado vacío mejorado -->
        <div
          v-if="latest_offers.length === 0 && !loading.isActive"
          class="py-12 text-center"
        >
          <div class="mb-4">
            <i class="lab lab-offer lab-font-size-48 text-gray-300"></i>
          </div>
          <h3 class="mb-1 text-lg font-semibold text-gray-600">
            {{ $t("message.no_offers_available") }}
          </h3>
          <p class="text-sm text-gray-400">
            Crea nuevas ofertas para que aparezcan aquí
          </p>
        </div>
      </div>
    </div>
  </div>
</template>
