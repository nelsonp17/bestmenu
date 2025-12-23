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
const popular_items = ref([]); // Initialize as an empty array

const fetchPopularItems = async () => {
  loading.value.isActive = true;
  try {
    // Asumiendo que la acción en tu store de Pinia se llama 'fetchMostPopularItems'
    // y que fue definida como en el ejemplo anterior de la migración del store.
    const res = await dashboardStore.fetchMostPopularItems();
    popular_items.value = res?.data?.data || []; // Ensure it's an array
  } catch (error) {
    console.error("Error fetching most popular items:", error);
    popular_items.value = []; // Clear items on error
    // Opcional: mostrar un mensaje de error al usuario
  } finally {
    loading.value.isActive = false;
  }
};

onMounted(() => {
  fetchPopularItems();
});
</script>

<template>
  <LoadingComponent :props="loading" />
  <div class="col-12 xl:col-6">
    <div class="db-card">
      <div class="db-card-header">
        <div class="db-card-title">
          {{ $t("label.best_selling_items") }}
        </div>
      </div>
      <div class="db-card-body">
        <ul class="grid grid-cols-1 gap-[18px] sm:grid-cols-2">
          <li
            class="flex w-full rounded-xl border border-[#D9DBE9]"
            v-if="popular_items.length > 0"
            v-for="popular_item in popular_items"
            :key="popular_item"
          >
            <img
              class="flex h-20 w-20 rounded-l-[11px] object-cover"
              :src="popular_item.thumb"
              alt="product"
            />
            <div
              class="flex flex-col justify-between overflow-hidden px-3 py-2"
            >
              <h4
                class="overflow-hidden text-ellipsis whitespace-nowrap text-sm font-medium capitalize"
              >
                {{ popular_item.name }}
              </h4>
              <h5 class="text-xs font-medium capitalize text-[#008BBA]">
                {{ popular_item.category_name }}
              </h5>
              <h6 class="text-sm font-bold">
                {{ popular_item.currency_price }}
              </h6>
            </div>
          </li>
        </ul>
        <div v-if="popular_items.length === 0 && !loading.isActive" class="text-center py-4 text-gray-500">
          {{ $t("message.no_items_available") }}
        </div>
      </div>
    </div>
  </div>
</template>
