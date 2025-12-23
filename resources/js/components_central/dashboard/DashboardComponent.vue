<template>
    <NavbarComponent/>
    <div class="flex h-screen">

        <SidebarComponent v-model:isSidebarOpen="isSidebarOpen" />
        <div :class="['mt-[4.5rem] flex-1 p-4 transition-all duration-300', isSidebarOpen ? 'ml-[16rem]' : 'ml-[4rem]',]">
            <h1 class="mb-3 font-semibold">Panel de control</h1>

            <!-- Spinner de carga -->
            <div v-if="!isLoaded" class="flex h-1/2 justify-center items-center">
                <LoadSpinnerComponent/>
            </div>

            <!-- Contenido -->
            <div :class="[isLoaded ? 'block' : 'd-none', 'transition-all duration-300']">
                <router-view></router-view>
            </div>
        </div>
    </div>
    <Toast/>
</template>

<script setup lang="ts">
import Toast from 'primevue/toast';
import NavbarComponent from '../components/navbar/NavbarComponent.vue';
import { computed, ref} from 'vue';
import LoadSpinnerComponent from '../components/load_spinner/LoadSpinnerComponent.vue';
import {useDashboardStore} from '@/stores/central/dashboard';
import SidebarComponent from '../components/Sidebar/SidebarComponent.vue';

const dashboardStore = useDashboardStore()
const isLoaded = computed(()=> dashboardStore.isLoaded)
const isSidebarOpen = ref(true);

</script>
<style scoped>
    .d-none{
        display: none;
    }
</style>