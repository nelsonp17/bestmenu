<script setup lang="ts">
import { onMounted, onUnmounted, ref, provide } from "vue";
import { useDashboardStore } from "@/stores/central/dashboard";
import { useRouter, useRoute } from "vue-router";
import { useToastService } from "@/components_central/services/useToastService";
import * as Yup from "yup";
import {
  Button,
  ConfirmDialog,
  Dialog,
  InputText,
  MultiSelect,
  Select,
  Textarea,
  ToggleButton,
} from "primevue";
// Importando Editor directamente
import Editor from "primevue/editor";
import {
  Service,
  ServiceForm,
  useServiceStore,
} from "@/stores/central/services";

import Prism from "prismjs";
import "prismjs/components/prism-json";
import "prismjs/themes/prism-okaidia.min.css";
const codeJson = ref<HTMLElement | null>();
const preJson = ref<HTMLElement | null>();
const textareaJson = ref<HTMLTextAreaElement | null>();

const highlightSyntax = (): void => {
  if (codeJson.value && textareaJson.value) {
    // if(plan.value[plan.value.length-1] == "\n") { // If the last character is a newline character
    //     plan.value += " "; // Add a placeholder space character to the final line
    // }
    // plan.value = editorJson.value.innerText;
    const json = Prism.highlight(plan.value, Prism.languages.json, "json");
    codeJson.value.innerHTML = json;
    Prism.highlightElement(codeJson.value);
  }
  //Prism.highlightAll();
};
const syncScroll = (): void => {
  if (preJson.value && textareaJson.value) {
    preJson.value.scrollTop = textareaJson.value.scrollTop;
    preJson.value.scrollLeft = textareaJson.value.scrollLeft;
  }
};
const checkTab = (event: KeyboardEvent) => {
  // Asegurarse de que el target del evento es un HTMLTextAreaElement
  if (!(event.target instanceof HTMLTextAreaElement)) {
    return;
  }
  const textarea = event.target as HTMLTextAreaElement;

  if (event.key === "Tab") {
    event.preventDefault(); // Prevenir el comportamiento por defecto (cambiar foco)

    const start = textarea.selectionStart;
    const end = textarea.selectionEnd;
    const currentValue = textarea.value;

    // Construir el nuevo valor con el carácter de tabulación
    // Esto reemplaza el texto seleccionado con un tab, o inserta un tab si no hay texto seleccionado.
    const newValue =
      currentValue.substring(0, start) + "\t" + currentValue.substring(end);

    // Actualizar el valor del textarea directamente
    textarea.value = newValue;

    // Actualizar manualmente la ref 'plan' (asociada con v-model)
    plan.value = newValue;

    // Establecer la posición del cursor justo después del tab insertado
    textarea.selectionStart = start + 1;
    textarea.selectionEnd = start + 1;
  }
};
const validationError = ref("");
const validateJSON = (): void => {
  validationError.value = "";
  try {
    JSON.parse(plan.value);
    validationError.value = "";
  } catch (error: any) {
    validationError.value = error.message;
  }
};
// Interfaz para errores de validación
interface ValidationErrors {
  [key: string]: string;
}

// Interfaz para opciones de selección
interface SelectOption {
  name: string;
  value: string | number;
}

const dashboardStore = useDashboardStore();
const serviceStore = useServiceStore();
const router = useRouter();
const route = useRoute();
const toastService = useToastService();

// Modal para añadir/editar servicio
const showModal = ref(false);
const isEditing = ref(false);
const modalTitle = ref("Añadir servicio");
const plan = ref();
// Formulario de servicio
const newService = ref<ServiceForm>({
  id: 0,
  name: "",
  description: "",
  term: "",
  billing_cycle: [], // Asegurar que sea un array
  trial_period: false,
  trial_duration: 1,
  is_test_instance: false,
  plan: {},
  data: {},
});

// Opciones para selects
const maxTimeTrial: SelectOption[] = [
  { name: "No aplica", value: 0 },
  { name: "14 días", value: 14 },
  { name: "7 días", value: 7 },
  { name: "1 mes", value: 30 },
  { name: "2 meses", value: 60 },
];
const billingCycleList: SelectOption[] = [
  { name: "1 mes", value: "1 month" },
  { name: "3 meses", value: "3 months" },
  { name: "6 meses", value: "6 months" },
  { name: "1 año", value: "1 year" },
];

// Errores de validación
const errors = ref<ValidationErrors>({});

// Esquema de validación
const validationSchema = Yup.object().shape({
  name: Yup.string().required("El nombre del servicio es requerido"),
  description: Yup.string().required("La descripción es requerida"),
  type: Yup.string().required("El tipo de servicio es requerido"),
});

// Función para abrir el modal en modo edición
const openEditModal = (service: Service): void => {
  errors.value = {};

  // Inicializar el formulario con valores base
  newService.value = {
    id: service.id,
    name: service.name,
    description: service.description,
    term: service.term,
    // Asegurar que billing_cycle sea un array
    billing_cycle: Array.isArray(service.billing_cycle)
      ? service.billing_cycle
      : service.billing_cycle
        ? [service.billing_cycle]
        : [],
    trial_period: service.trial_period,
    trial_duration: service.trial_duration,
    is_test_instance: service.is_test_instance,
    plan: service.plan,
    data: service.data,
  };
  plan.value = JSON.stringify(service.plan);

  isEditing.value = true;
  modalTitle.value = "Editar servicio";
  showModal.value = true;
  setTimeout(() => highlightSyntax(), 500);
};

// Función para abrir el modal en modo creación
const openNewModal = (): void => {
  errors.value = {};
  newService.value = {
    id: 0,
    name: "",
    description: "",
    term: "",
    billing_cycle: [], // Inicializar como array vacío
    trial_period: false,
    trial_duration: 0,
    is_test_instance: false,
    plan: {},
    data: {},
  };
  plan.value = "{}";
  isEditing.value = false;
  modalTitle.value = "Añadir servicio";
  showModal.value = true;

  setTimeout(() => highlightSyntax(), 500);
};

// Proporcionar funciones a componentes hijos
provide("openEditModal", openEditModal);
provide("openNewModal", openNewModal);

const saveService = async (): Promise<void> => {
  errors.value = {};
  try {
    newService.value.plan = JSON.parse(plan.value);
  } catch (err: any) {
    toastService.error("Ah ocurrido un error inesperado", "Error");
    return;
  }

  try {
    // Validar el formulario
    await validationSchema.validate(newService.value, { abortEarly: false });
  } catch (err: any) {
    const validationErrors: ValidationErrors = {};
    if (err.inner && Array.isArray(err.inner)) {
      err.inner.forEach((error: any) => {
        if (error.path) {
          validationErrors[error.path] = error.message;
        }
      });
    }
    errors.value = validationErrors;
  }
  // newService.value.plan = JSON.stringify(plan.value);
  // newService.value.data = JSON.stringify(newService.value.data)

  try {
    // Aquí iría la lógica para guardar el servicio en el backend
    let res: any = null;
    if (isEditing.value) {
      res = await serviceStore.updateService(newService.value);
    } else {
      res = await serviceStore.createService(newService.value);
    }

    if (res.status === 200 || res.status === 201) {
      toastService.success("Operación realizada", "Éxito");
      showModal.value = false;
      // Si estamos en la vista de detalle, redirigir a la vista actualizada
      if (route.name === "dashboard.services.show") {
        router.push({
          name: "dashboard.services.show",
          params: { serviceId: newService.value.id.toString() },
        });
      }
      return;
    }

    if (res?.response.status === 422 && res?.response.data.errors) {
      toastService.error(res?.response.data.message, "Error de validación");
    } else {
      toastService.error("Ah ocurrido un error inesperado", "Error");
    }
  } catch (err: any) {
    if (err.response.status === 422 && err.response.data.errors) {
      toastService.error(err.response.data.message, "Error de validación");
    } else {
      toastService.error("Ah ocurrido un error inesperado", "Error");
    }
  }
};
const getServices = async () => {
  try {
    await serviceStore.fetchServices();
  } catch (err: any) {
    // console.log(err)
    if (err.response.status === 422 && err.response.data.errors) {
      toastService.error(err.response.data.message, "Error de validación");
    } else {
      toastService.error("Ah ocurrido un error inesperado", "Error");
    }
  }
};
onMounted(async () => {
  dashboardStore.isLoaded = true;
  await getServices();
});

onUnmounted(() => {
  dashboardStore.isLoaded = false;
});
</script>

<template>
  <div class="px-4 pb-10 pt-4">
    <h2 class="mb-4 text-xl font-bold">Gestión de Servicios</h2>

    <!-- Componente de confirmación para diálogos -->
    <ConfirmDialog />

    <!-- Aquí se renderizarán los componentes hijos -->
    <router-view @edit-service="openEditModal"></router-view>

    <!-- Modal para añadir/editar servicio -->
    <Dialog
      v-model:visible="showModal"
      :modal="true"
      :closable="true"
      :style="{ width: '1200px' }"
    >
      <template #header>
        <h3 class="text-lg font-medium">{{ modalTitle }}</h3>
      </template>
      <form @submit.prevent="saveService">
        <div class="flex flex-col gap-4">
          <!-- Información general -->
          <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <div class="col-span-2">
              <label
                for="name"
                class="required block text-sm font-medium text-gray-700"
                >Nombre del servicio</label
              >
              <InputText
                id="name"
                v-model="newService.name"
                :class="{ 'p-invalid': errors['name'] }"
                class="mt-1 w-full"
              />
              <small class="p-error block" v-if="errors['name']">{{
                errors["name"]
              }}</small>
            </div>

            <div class="col-span-2">
              <label
                for="description"
                class="required block text-sm font-medium text-gray-700"
                >Descripción</label
              >
              <Textarea
                id="description"
                v-model="newService.description"
                rows="3"
                :class="{ 'p-invalid': errors['description'] }"
                class="mt-1 w-full"
              />
              <small class="p-error block" v-if="errors['description']">{{
                errors["description"]
              }}</small>
            </div>

            <div class="contents">
              <div class="block">
                <div>
                  <label
                    for="trial_period"
                    class="block text-sm font-medium text-gray-700"
                    >Permitir periodo de prueba</label
                  >
                  <div class="mt-2">
                    <ToggleButton
                      v-model="newService.trial_period"
                      onLabel="Si"
                      offLabel="No"
                    />
                  </div>
                </div>
              </div>

              <div class="block">
                <label
                  for="trial_duration"
                  class="required block text-sm font-medium text-gray-700"
                  >Max. Duración del tiempo de prueba</label
                >
                <Select
                  id="trial_duration"
                  v-model="newService.trial_duration"
                  :options="maxTimeTrial"
                  optionLabel="name"
                  optionValue="value"
                  :class="{ 'p-invalid': errors['trial_duration'] }"
                  class="mt-1 w-full"
                />
                <small class="p-error block" v-if="errors['trial_duration']">{{
                  errors["trial_duration"]
                }}</small>
              </div>
            </div>

            <div class="contents">
              <div class="block">
                <div>
                  <label
                    for="is_test_instance"
                    class="block text-sm font-medium text-gray-700"
                    >Instancia de prueba</label
                  >
                  <div class="mt-2">
                    <ToggleButton
                      v-model="newService.is_test_instance"
                      onLabel="Si"
                      offLabel="No"
                    />
                  </div>
                </div>
              </div>

              <div class="block">
                <label
                  for="billing_cycle"
                  class="required block text-sm font-medium text-gray-700"
                  >Ciclo de facturación</label
                >
                <MultiSelect
                  id="billing_cycle"
                  v-model="newService.billing_cycle"
                  :options="billingCycleList"
                  optionLabel="name"
                  optionValue="value"
                  :class="{ 'p-invalid': errors['billing_cycle'] }"
                  class="mt-1 w-full"
                />
                <small class="p-error block" v-if="errors['billing_cycle']">{{
                  errors["billing_cycle"]
                }}</small>
              </div>
            </div>
          </div>

          <!-- Plan -->
          <div>
            <label for="plan" class="block text-sm font-medium text-gray-700"
              >Planes de precios (JSON)</label
            >
            <div v-if="validationError" style="color: red">
              Error de JSON: {{ validationError }}
            </div>

            <div
              class=""
              style="position: relative; width: 100%; height: 400px"
            >
              <textarea
                id="editing"
                ref="textareaJson"
                v-model="plan"
                class="language-json mb-4 mt-1 w-full"
                spellcheck="false"
                @input="highlightSyntax"
                @scroll="syncScroll"
                @blur="validateJSON"
                @keydown="checkTab($event)"
              ></textarea>
              <pre
                ref="preJson"
                id="highlighting"
              ><code class="language-json" ref="codeJson"></code></pre>
            </div>

            <!-- <Textarea id="plan" v-model="plan" showButtons class="mt-1 w-full" :min="1" /> -->

            <small class="p-error block" v-if="errors['plan']">{{
              errors["plan"]
            }}</small>
          </div>

          <!-- Términos y condiciones -->
          <div>
            <h4 class="mb-2 mt-4 text-lg font-semibold">
              Términos y condiciones
            </h4>
            <div class="mb-4">
              <Editor v-model="newService.term" editorStyle="height: 200px" />
            </div>
          </div>

          <!-- Documentación del servicio -->
          <div>
            <h4 class="mb-2 mt-4 text-lg font-semibold">Documentación</h4>
            <div class="mb-4">
              <Editor
                v-model="newService.data.documentation"
                editorStyle="height: 200px"
              />
            </div>
          </div>
        </div>

        <div class="mt-6 flex justify-end gap-2">
          <Button
            label="Cancelar"
            severity="secondary"
            @click="showModal = false"
            type="button"
          />
          <Button
            type="submit"
            :label="isEditing ? 'Actualizar servicio' : 'Guardar servicio'"
            severity="info"
          />
        </div>
      </form>
    </Dialog>
  </div>
</template>

<style scoped>
@import url(https://fonts.googleapis.com/css?family=Questrial);
@import url(https://fonts.googleapis.com/css?family=Arvo);

#editing,
#highlighting {
  /* Both elements need the same text and space styling so they are directly on top of each other */
  margin: 10px;
  padding: 10px;
  border: 0;
  width: calc(100% - 32px);
  height: 400px;
}

#editing,
#highlighting,
#highlighting * {
  /* Also add text styles to highlighting tokens */
  font-size: 12pt;
  font-family: monospace;
  line-height: 20pt;
}
#editing,
#highlighting {
  position: absolute;
  top: 0;
  left: 0;
  overflow: auto;
  white-space: pre; /* Allows textarea to scroll horizontally */
}
/* Move the textarea in front of the result */
#editing {
  z-index: 1;
  color: transparent;
  background: transparent;
  caret-color: white; /* Or choose your favorite color */
}

#highlighting {
  z-index: 0;
}
/* No resize on textarea */
#editing {
  resize: none;
}
</style>
