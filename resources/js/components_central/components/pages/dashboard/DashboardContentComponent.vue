<script setup lang="ts">
import { computed, onMounted, onUnmounted, ref } from "vue";
import Button from "primevue/button";

import axios from "axios";
import { useToastService } from "@/components_central/services/useToastService";
import { useDashboardStore } from "@/stores/central/dashboard";
import Tree from "primevue/tree";
import HeadersComponent from "./elems/HeadersComponent.vue";
import LogosComponent from "./elems/LogosComponent.vue";
import EditorComponent from "./elems/EditorComponent.vue";
import FormCompany from "./elems/FormCompany.vue";
import AddPageComponent from "./elems/AddPageComponent.vue";
import SocialComponent from "./elems/SocialComponent.vue";
import CurrenciesComponent from "./elems/CurrenciesComponent.vue";
import KitchensComponent from "./elems/KitchensComponent.vue";
import TaxesComponent from "./elems/TaxesComponent.vue";
import EmailsComponent from "./elems/EmailsComponent.vue";
import FaqComponent from "./elems/FaqComponent.vue";

const toastService = useToastService();
const dashboardStore = useDashboardStore(); // Instancia el store

const getContent = async () => {
  try {
    const response = await axios.get("/dashboard/page");
    console.log("probando:", response.data);
    if (response.status === 200) {
      dashboardStore.pages = response.data.data;
    } else {
      toastService.error("No se pudo obtener el contenido", "Error");
    }
  } catch (error) {
    toastService.error("No se pudo obtener el contenido " + error);
  }
};
const selectedKeys = ref();
const selectKey = computed(() => {
  if (typeof selectedKeys.value == "object") {
    const keys = Object.keys(selectedKeys.value);
    const key = keys.length > 0 ? keys[0] : "";

    if (key == "0" || key == "1" || key == "2" || key == "3" || key == "4") {
      return "";
    }
    return key;
  }
  return "";
});
const computedPages = computed(() => {
  const pages = [
    { key: "Terms", label: "Términos y condiciones", icon: "pi pi-globe" },
    { key: "Politics", label: "Políticas de Privacidad", icon: "pi pi-globe" },
  ];

  dashboardStore.pages.forEach((page) => {
    if (
      page.title !== "Términos y condiciones" &&
      page.title !== "Políticas de Privacidad"
    ) {
      pages.push({
        key: page.title,
        label: page.title,
        icon: "pi pi-globe",
      });
    }
  });

  return pages.filter((page) => page !== undefined);
});
const isPage = computed(() => {
  const page = dashboardStore.pages.filter(
    (page) => page.title === selectKey.value,
  );

  if (page.length > 0) {
    return true;
  }
  return false;
});
const treeData = computed(() => [
  {
    key: "0",
    label: "Sitio",
    children: [
      {
        key: "Encabezado",
        label: "Encabezado",
        icon: "pi pi-code",
      },
      {
        key: "Logos",
        label: "Logos",
        icon: "pi pi-image",
      },
    ],
  },
  {
    key: "Páginas",
    label: "Páginas",
    children: computedPages.value,
  },
  {
    key: "2",
    label: "Compañía",
    children: [
      {
        key: "Registro fiscal",
        label: "Registro fiscal",
        icon: "pi pi-briefcase",
      },
      { key: "Redes Sociales", label: "Redes sociales", icon: "pi pi-hashtag" },
    ],
  },

  {
    key: "3",
    label: "Configuración",
    children: [
      { key: "Monedas", label: "Monedas", icon: "pi pi-money-bill" },
      {
        key: "Tipos de cocina",
        label: "Tipos de cocina",
        icon: "pi pi-th-large",
      },
      { key: "Impuestos", label: "Impuestos", icon: "pi pi-percentage" },
    ],
  },

  {
    key: "4",
    label: "Datos de soporte",
    children: [{ key: "Correos", label: "Correos", icon: "pi pi-envelope" }],
  },
]);

onMounted(async () => {
  dashboardStore.isLoaded = false;
  await getContent();
  dashboardStore.isLoaded = true;
});

onUnmounted(() => {
  dashboardStore.isLoaded = false;
});
</script>

<template>
  <div class="p-4">
    <div class="mb-4 grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-4">
      <div class="flex flex-col items-center rounded-lg bg-white p-4 shadow">
        <i class="pi pi-globe mb-2 text-4xl text-blue-500"></i>
        <h3 class="text-lg font-semibold">Dominios</h3>
        <p class="text-gray-600">Total: {{ dashboardStore.domainsCount }}</p>
      </div>
      <div class="flex flex-col items-center rounded-lg bg-white p-4 shadow">
        <i class="pi pi-sitemap mb-2 text-4xl text-green-500"></i>
        <h3 class="text-lg font-semibold">Tenants</h3>
        <p class="text-gray-600">Total: {{ dashboardStore.tenantsCount }}</p>
      </div>
      <div class="flex flex-col items-center rounded-lg bg-white p-4 shadow">
        <i class="pi pi-users mb-2 text-4xl text-purple-500"></i>
        <h3 class="text-lg font-semibold">
          Superadmin {{ dashboardStore.usersCount > 1 ? "s" : "" }}
        </h3>
        <p class="text-gray-600">Total: {{ dashboardStore.usersCount }}</p>
      </div>
      <div class="flex flex-col items-center rounded-lg bg-white p-4 shadow">
        <i class="pi pi-check-circle mb-2 text-4xl text-teal-500"></i>
        <h3 class="text-lg font-semibold">Verificados</h3>
        <p class="text-gray-600">Total: {{ dashboardStore.verifiedCount }}</p>
      </div>
    </div>
    <div class="mb-4 flex items-center justify-between">
      <h2 class="text-xl font-bold">Configuración del sitio</h2>
      <router-link :to="{ name: 'dashboard.tenants' }">
        <Button
          label="Agregar Tenant"
          icon="pi pi-plus"
          class="p-button-success"
        />
      </router-link>
    </div>

    <div class="grid grid-cols-1 gap-4 pb-[10em] lg:grid-cols-4">
      <!-- Left Section: Tree -->
      <div class="rounded-lg bg-white shadow lg:col-span-1">
        <h3 class="mt-3 px-6 text-lg font-semibold">Navegación</h3>
        <Tree
          :value="treeData"
          class="w-full"
          selectionMode="single"
          v-model:selectionKeys="selectedKeys"
        />
      </div>

      <!-- Right Section: Content -->
      <div class="rounded-lg bg-white p-4 shadow lg:col-span-3">
        <template v-if="selectKey">
          <template v-if="selectKey == 'Encabezado'">
            <HeadersComponent />
          </template>
          <template v-if="selectKey == 'Logos'">
            <LogosComponent />
          </template>

          <template v-if="selectKey == 'Páginas'">
            <AddPageComponent v-on:success="getContent" />
          </template>
          <template v-if="selectKey == 'Terms'">
            <EditorComponent
              v-on:success="getContent"
              title="Términos y condiciones"
            />
          </template>
          <template v-if="selectKey == 'Politics'">
            <EditorComponent
              v-on:success="getContent"
              title="Políticas de Privacidad"
            />
          </template>
          <template v-if="selectKey == 'faq'">
            <FaqComponent
              v-on:success="getContent"
              title="faq"
            />
          </template>
          <template v-if="selectKey == 'faq_diner'">
            <FaqComponent
              v-on:success="getContent"
              title="faq_diner"
            />
          </template>
          <template v-if="isPage && selectKey != 'faq' && selectKey != 'faq_diner'">
            <EditorComponent :title="selectKey" v-on:success="getContent" />
          </template>

          <template v-if="selectKey == 'Registro fiscal'">
            <FormCompany />
          </template>
          <template v-if="selectKey == 'Redes Sociales'">
            <SocialComponent />
          </template>

          <template v-if="selectKey == 'Monedas'">
            <CurrenciesComponent />
          </template>
          <template v-if="selectKey == 'Tipos de cocina'">
            <KitchensComponent />
          </template>
          <template v-if="selectKey == 'Impuestos'">
            <TaxesComponent />
          </template>

          <template v-if="selectKey == 'Correos'">
            <EmailsComponent />
          </template>
        </template>

        <template v-else>
          <h3 class="mb-4 text-lg font-semibold">Contenido</h3>
          <p class="text-gray-600">
            Selecciona un elemento del árbol para ver más detalles aquí.
          </p>
        </template>
      </div>
    </div>
  </div>
</template>
