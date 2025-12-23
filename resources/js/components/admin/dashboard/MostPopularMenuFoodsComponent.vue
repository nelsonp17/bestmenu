<script setup>
import { ref, onMounted } from "vue";
import { useI18n } from "vue-i18n";
import LoadingComponent from "../components/LoadingComponent.vue";
import { useDashboardStore } from "@/stores/dashboard";

const { t } = useI18n();
const dashboardStore = useDashboardStore();

const loading = ref({
  isActive: false,
});
const popularMenuFoods = ref([]); // Initialize as an empty array

const fetchPopularMenuFoods = async () => {
  loading.value.isActive = true;
  try {
    const res = await dashboardStore.fetchMostPopularMenuFoods(); // Asegúrate que esta acción exista y tenga el nombre correcto
    popularMenuFoods.value = res.data.data || []; // Ensure it's an array
  } catch (error) {
    console.error("Error fetching most popular menu foods:", error);
    popularMenuFoods.value = []; // Clear items on error
  } finally {
    loading.value.isActive = false;
  }
};

onMounted(() => {
  fetchPopularMenuFoods();
});
</script>

<template>
  <LoadingComponent :props="loading" />
  <div class="col-12 xl:col-6">
    <div class="db-card">
      <div class="db-card-header">
        <div class="db-card-title">
          {{ $t("label.most_popular_menu_foods") }}
        </div>
      </div>
      <div class="db-card-body">
        <ul class="grid grid-cols-1 gap-[18px] sm:grid-cols-2">
          <li
            class="flex w-full rounded-xl border border-[#D9DBE9]"
            v-if="popular_menu_foods.length > 0"
            v-for="popular_menu_food in popular_menu_foods"
            :key="popular_menu_food"
          >
            <img
              class="flex h-20 w-20 rounded-l-[11px] object-cover"
              :src="popular_menu_food.thumb"
              alt="product"
            />
            <div
              class="flex flex-col justify-between overflow-hidden px-3 py-2"
            >
              <h4
                class="overflow-hidden text-ellipsis whitespace-nowrap text-sm font-medium capitalize"
              >
                {{ popular_menu_food.name }}
              </h4>
              <h5 class="text-xs font-medium capitalize text-[#008BBA]">
                {{ popular_menu_food.category_name }}
              </h5>
              <h6 class="text-sm font-bold">
                {{ popular_menu_food.currency_price }}
              </h6>
            </div>
          </li>
        </ul>
      </div>
    </div>
  </div>
</template>
