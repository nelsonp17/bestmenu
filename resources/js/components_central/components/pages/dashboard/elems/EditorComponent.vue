<script setup lang="ts">
import { computed, nextTick, onMounted, ref, watch } from "vue";
import Editor from "primevue/editor";
import {
  Button,
  Select,
  Tab,
  TabList,
  TabPanel,
  TabPanels,
  Tabs,
  ToggleSwitch,
} from "primevue";
import { useToastService } from "@/components_central/services/useToastService";
import axios from "axios";
import { useDashboardStore } from "@/stores/central/dashboard";

const toastService = useToastService();
const id = ref("");
const { title } = defineProps({
  title: {
    type: String,
    default: "Editor",
  },
});
const text = ref("");
const slug = ref("");
const config = ref({
  notifications: true,
  status: null,
});

// no son los estados (cambiar)
const statusOptions = ref([
  { label: "Activo", value: "active" },
  { label: "Inactivo", value: "inactive" },
  { label: "Borrador", value: "draft" },
]);

const emit = defineEmits(["success"]);
const save = async () => {
  try {
    let response;

    if (
      title === "Términos y condiciones" ||
      title === "Políticas de Privacidad"
    ) {
      const fiscalInfoValue = title === "Términos y condiciones";
      const res1 = await axios.post(
        "/dashboard/central_notification/fiscalForm",
        { fiscalInfo: fiscalInfoValue },
      );
      console.log("guardando notificación test", res1);
    }

    const form = {
      id: id.value,
      title,
      description: text.value,
      status: "Active",
    };

    if (id.value === "" || !id.value) {
      // creamos
      response = await axios.post("/dashboard/page", form);
    } else {
      // actualizamos
      response = await axios.put(`/dashboard/page/${id.value}`, form);
    }

    if (response.status === 201 || response.status === 200) {
      slug.value = response.data.data.slug;
      // Actualizar el store con la página modificada
      dashboardStore.updatePage(response.data.data);
      toastService.success("Contenido guardado correctamente", "Éxito");
      emit("success");
    } else {
      toastService.error("No se pudo guardar el contenido", "Error");
    }
  } catch (error) {
    console.log(error);
    toastService.error("No se pudo guardar el contenido", "Error");
  }
};

const dashboardStore = useDashboardStore(); // Instanciar el store
const pages = computed(() => {
  return dashboardStore.pages;
});

const submitForm = () => {
  console.log("Configuración actualizada:", config.value);
};

const deleteConfig = () => {
  console.log("Configuración eliminada");
};

// Función para cargar los datos de la página
const loadPageData = () => {
  if (pages.value.length > 0) {
    const page = pages.value.find((page) => page.title === title);
    if (page) {
      id.value = page.id;
      text.value = page.description || "";
      slug.value = page.slug || "";
    } else {
      // Si no existe la página, inicializar valores por defecto
      id.value = "";
      text.value = "";
      slug.value = "";
    }
  }
};

// Watcher para detectar cambios en el título
watch(() => title, () => {
  loadPageData();
}, { immediate: true });

// Watcher para detectar cambios en las páginas del store
watch(() => pages.value, () => {
  loadPageData();
}, { deep: true });

onMounted(async () => {
  await nextTick();
  loadPageData();
});
</script>

<template>
  <div>
    <div class="mb-5 flex flex-col gap-2">
      <h1 class="text-2xl font-semibold">{{ title }} / Editor de contenido</h1>
      <p class="text-sm text-gray-500">
        Edita el contenido de tu sitio web de manera sencilla y rápida.
      </p>

      <router-link
        v-if="slug != ''"
        :to="{ name: 'route.page', params: { pageName: slug } }"
        target="_blank"
      >
        <Button
          label="Vista previa"
          icon="pi pi-eye"
          class="p-button-secondary mt-2 w-full"
        />
      </router-link>
    </div>

    <Tabs value="0">
      <TabList>
        <Tab value="0">Editor</Tab>
        <Tab value="1">Previsualización</Tab>
        <Tab value="2">Configuración</Tab>
      </TabList>
      <TabPanels>
        <TabPanel value="0">
          <Editor v-model="text" style="height: 350px" />
          <Button
            label="Guardar"
            icon="pi pi-save"
            class="p-button-success mt-[4em] w-full"
            @click="save"
          />
        </TabPanel>
        <TabPanel value="1">
          <div v-html="text" class="rendered-html mt-4 border p-4" />
        </TabPanel>
        <TabPanel value="2">
          <div class="p-4">
            <h2 class="mb-4 text-lg font-semibold">Configuración</h2>

            <form @submit.prevent="submitForm" class="mt-4">
              <div class="mb-4 flex items-center">
                <ToggleSwitch
                  id="notifications"
                  v-model="config.notifications"
                />
                <label for="notifications" class="ml-2"
                  >Notificaciones al actualizar</label
                >
              </div>

              <div class="mb-4 flex items-center">
                <label
                  for="status"
                  class="mr-5 block text-sm font-medium text-gray-700"
                  >Estado</label
                >
                <Select
                  id="status"
                  v-model="config.status"
                  :options="statusOptions"
                  optionLabel="label"
                  class="db-field-control mt-1 w-full"
                />
              </div>

              <div class="mb-4">
                <Button
                  label="Eliminar"
                  class="p-button-danger w-full"
                  @click="deleteConfig"
                />
                <p class="text-small py-2 text-center text-gray-500">
                  Eliminar esta página por completo, no se puede revertir el
                  cambio.
                </p>
              </div>
            </form>
          </div>
        </TabPanel>
      </TabPanels>
    </Tabs>
  </div>
</template>
