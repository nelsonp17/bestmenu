<template>
    <LoadingComponent :props="loading" />
    <div class="col-12 xl:col-6">
        <div class="db-card">
            <div class="db-card-header">
                <div class="db-card-title">{{ $t('label.featured_menu_foods') }}</div>
            </div>
            <div class="db-card-body">
                <ul class="grid grid-cols-2 sm:grid-cols-4 gap-[18px]">
                    <li class="w-full rounded-xl border border-[#D9DBE9]" v-if="featured_menu_foods.length > 0"
                        v-for="featured_menu_food in featured_menu_foods" :key="featured_menu_food">
                        <img class="w-full rounded-t-[11px]" :src="featured_menu_food.thumb" alt="product">
                        <h4 class="text-xs p-2 font-medium capitalize">{{ featured_menu_food.name }}</h4>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { useI18n } from 'vue-i18n';
import LoadingComponent from "../components/LoadingComponent.vue";
import { useDashboardStore } from '@/stores/dashboard'; // O la ruta correcta a tu store

const { t } = useI18n();
const dashboardStore = useDashboardStore();

const loading = ref({
    isActive: false,
});
const featuredMenuFoods = ref([]); // Initialize as an empty array

const fetchFeaturedMenuFoods = async () => {
    loading.value.isActive = true;
    try {
        const res = await dashboardStore.fetchFeaturedMenuFoods(); // Asegúrate que esta acción exista
        featuredMenuFoods.value = res.data.data || []; // Ensure it's an array
    } catch (error) {
        console.error("Error fetching featured menu foods:", error);
        featuredMenuFoods.value = []; 
    } finally {
        loading.value.isActive = false;
    }
};

onMounted(() => {
    fetchFeaturedMenuFoods();
});
</script>
