<script setup>
import { ref, computed, watch, onBeforeMount, onMounted } from "vue";
import { useRoute } from "vue-router";

import BackendNavbarComponent from "./layouts/backend/BackendNavbarComponent.vue";
import BackendMenuComponent from "./layouts/backend/BackendMenuComponent.vue";
import TableNavbarComponent from "./layouts/table/TableNavBarComponent.vue";
import TableCartComponent from "./layouts/table/TableCartComponent.vue";
import TableNavbarMobileComponent from "./layouts/table/TableNavbarMobileComponent.vue";
import SelectCityModal from "./user/components/organisms/modal/SelectCityModal.vue";
import {
  useGlobalStateStore,
  useWebSocketStore,
  useFrontendLanguageStore,
  useSiteAdministrationStore,
  useFrontendSettingStore,
  useAuthStore,
} from "@/stores/";

const route = useRoute();
const authStore = useAuthStore();
const frontendSetting = useFrontendSettingStore();
const siteAdministration = useSiteAdministrationStore();
const frontendLanguage = useFrontendLanguageStore();
const globalState = useGlobalStateStore();

const theme = ref("frontend");
const isLoading = computed(() => globalState.isLoading);
// Assuming modalCity state is now in globalState store
const modalCity = computed(() => globalState.modalCity);
const logged = computed(() => authStore.authStatus);

const cargaDeDatos = async () => {
  try {
    const res = await frontendSetting.fetchLists();
    const data = res?.data?.data;
    if (!data) {
      return;
    }
    const branch_id = data.site_default_branch;

    try {
      const res2 = await siteAdministration.fetchLists(
        data.site_default_branch,
      );
      const data2 = res2?.data?.data;
      if (!data2) {
        console.error("siteAdministration.lists did not return data2");
        return;
      }
      const language_id = data2.default_language;

      try {
        await frontendLanguage.fetchShow(language_id);
      } catch (err) {
        console.error("frontendLanguage.show error:", err);
      }

      try {
        await globalState.initialize({
          branch_id: branch_id,
          language_id: language_id,
        });
      } catch (err) {
        console.error("globalState.init error:", err);
      }
    } catch (err) {
      console.error("siteAdministration.lists error:", err);
    }
  } catch (err) {
    console.error("frontendSetting.fetchLists error:", err);
  }
};

onBeforeMount(() => {
  cargaDeDatos();
});

watch(logged, (newValue) => {
  console.log(newValue);
  if (newValue === true) {
    cargaDeDatos();
  }
});

watch(route, (newRoute) => {
  if (newRoute.meta.isFrontend === true) {
    theme.value = "frontend";
  } else if (newRoute.meta.isTable === true) {
    theme.value = "table";
  } else if (newRoute.meta.isTableMobile === true) {
    theme.value = "tableMobile";
  } else if (newRoute.meta.isMain === true) {
    theme.value = "main";
  } else if (newRoute.meta.isEditTemplate === true) {
    theme.value = "editTemplate";
  } else {
    theme.value = "backend";
  }
});

const webSocketStore = useWebSocketStore();
onMounted(() => {
  webSocketStore.connect();
});

// The commented-out modalCity watcher logic would be:
// watch(modalCity, (newValue) => {
//     console.log(newValue)
//     if (newValue) {
//         // Assuming infoModalShow and firstTime were part of this component's state/methods
//         // infoModalShow();
//         // firstTime.value = false; // if firstTime was a ref
//     }
// });
</script>

<template>

  <LoaderComponent v-if="isLoading" />
  <div v-if="theme === 'frontend'">
    <router-view></router-view>
  </div>

  <div v-if="theme === 'backend'">
    <main class="db-main" v-if="logged">
      <BackendNavbarComponent />
      <BackendMenuComponent />
      <router-view></router-view>
    </main>

    <div v-if="!logged">
      <router-view></router-view>
    </div>
  </div>

  <div v-if="theme === 'table'">
    <div class="hidden lg:block">
      <TableNavbarComponent />
    </div>
    <TableCartComponent />
    <router-view></router-view>
    <div class="block lg:hidden">
      <TableNavbarMobileComponent />
    </div>
  </div>

  <div v-if="theme === 'tableMobile'">
    <TableNavbarComponent />

    <TableCartComponent />
    <router-view></router-view>
    <div class="block lg:hidden">
      <TableNavbarMobileComponent />
    </div>
  </div>

  <div v-if="theme === 'main'">
    <!-- <TableNavbarComponent /> -->
    <router-view></router-view>
  </div>

  <div v-if="theme === 'editTemplate'">
    <router-view></router-view>
  </div>
  <SelectCityModal v-if="modalCity" />
</template>
