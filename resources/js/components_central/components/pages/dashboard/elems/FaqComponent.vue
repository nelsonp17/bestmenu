<script setup lang="ts">
import { computed, nextTick, onMounted, ref, watch } from "vue";
import {
  Button,
  InputText,
  Textarea,
  Accordion,
  AccordionTab,
  Tab,
  TabList,
  TabPanel,
  TabPanels,
  Tabs,
} from "primevue";
import { useToastService } from "@/components_central/services/useToastService";
import axios from "axios";
import { useDashboardStore } from "@/stores/central/dashboard";

interface FaqItem {
  question: string;
  answer: string;
}

const toastService = useToastService();
const id = ref("");
const { title } = defineProps({
  title: {
    type: String,
    default: "faq",
  },
});

const faqs = ref<FaqItem[]>([]);
const slug = ref("");

const emit = defineEmits(["success"]);

const addFaq = () => {
  faqs.value.push({ question: "", answer: "" });
};

const removeFaq = (index: number) => {
  faqs.value.splice(index, 1);
};

const save = async () => {
  try {
    let response;
    const form = {
      id: id.value,
      title,
      description: JSON.stringify(faqs.value), // Guardamos el array como JSON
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
    console.error(error);
    toastService.error("No se pudo guardar el contenido", "Error");
  }
};

const dashboardStore = useDashboardStore();
const pages = computed(() => dashboardStore.pages);

const loadPageData = () => {
  if (pages.value.length > 0) {
    const page = pages.value.find((p) => p.title === title);
    if (page) {
      id.value = page.id;
      slug.value = page.slug || "";
      if (page.description) {
        try {
          // Intentamos parsear el JSON
          const parsedFaqs = JSON.parse(page.description);
          if (Array.isArray(parsedFaqs)) {
            faqs.value = parsedFaqs;
          } else {
            faqs.value = [];
          }
        } catch (e) {
          // Si no es un JSON válido, inicializamos vacío
          console.warn("El contenido de la página no es un JSON de FAQs válido.");
          faqs.value = [];
        }
      } else {
        faqs.value = [];
      }
    } else {
      // Si no existe la página, inicializar valores por defecto
      id.value = "";
      slug.value = "";
      faqs.value = [];
    }
  }
};

watch(() => title, loadPageData, { immediate: true });
watch(() => pages.value, loadPageData, { deep: true });

onMounted(async () => {
  await nextTick();
  loadPageData();
});
</script>

<template>
  <div>
    <div class="mb-5 flex flex-col gap-2">
      <h1 class="text-2xl font-semibold">{{ title }} / Gestor de Contenido</h1>
      <p class="text-sm text-gray-500">
        Añade, edita o elimina las preguntas y respuestas de tu sitio web.
      </p>

      <router-link
        v-if="slug"
        :to="{ name: 'route.page', params: { pageName: slug } }"
        target="_blank"
      >
        <Button
          label="Vista previa de la página"
          icon="pi pi-eye"
          class="p-button-secondary mt-2 w-full"
        />
      </router-link>
    </div>

    <Tabs value="0">
      <TabList>
        <Tab value="0">Editor</Tab>
        <Tab value="1">Previsualización</Tab>
      </TabList>
      <TabPanels>
        <TabPanel value="0">
          <div class="flex flex-col gap-6">
            <div
              v-for="(faq, index) in faqs"
              :key="index"
              class="rounded-lg border p-4"
            >
              <div class="flex items-center justify-between">
                <h3 class="text-lg font-medium">Pregunta #{{ index + 1 }}</h3>
                <Button
                  icon="pi pi-trash"
                  class="p-button-danger p-button-text"
                  @click="removeFaq(index)"
                />
              </div>
              <div class="mt-4 flex flex-col gap-4">
                <div>
                  <label :for="`question-${index}`" class="mb-2 block font-semibold">Pregunta</label>
                  <InputText
                    :id="`question-${index}`"
                    v-model="faq.question"
                    class="w-full"
                    placeholder="Escribe la pregunta"
                  />
                </div>
                <div>
                  <label :for="`answer-${index}`" class="mb-2 block font-semibold">Respuesta</label>
                  <Textarea
                    :id="`answer-${index}`"
                    v-model="faq.answer"
                    class="w-full"
                    rows="4"
                    placeholder="Escribe la respuesta"
                  />
                </div>
              </div>
            </div>

            <Button
              label="Añadir Pregunta"
              icon="pi pi-plus"
              class="p-button-outlined"
              @click="addFaq"
            />
          </div>

          <Button
            label="Guardar Cambios"
            icon="pi pi-save"
            class="p-button-success mt-8 w-full"
            @click="save"
          />
        </TabPanel>
        <TabPanel value="1">
          <div v-if="faqs.length > 0">
            <Accordion :active-index="0">
              <AccordionTab
                v-for="(faq, index) in faqs"
                :key="index"
                :header="faq.question || 'Pregunta vacía'"
              >
                <p>{{ faq.answer }}</p>
              </AccordionTab>
            </Accordion>
          </div>
          <div v-else class="text-center text-gray-500 mt-8">
            <p>No hay preguntas y respuestas para previsualizar.</p>
            <p>Añade algunas en la pestaña "Editor".</p>
          </div>
        </TabPanel>
      </TabPanels>
    </Tabs>
  </div>
</template>