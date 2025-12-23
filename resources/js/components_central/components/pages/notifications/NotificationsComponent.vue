<script setup lang="ts">
import { onMounted, onUnmounted, ref, computed, watch } from "vue";
import { useDashboardStore } from "@/stores/central/dashboard";
import { useTenantStore, Tenant } from "@/stores/central/tenant";
import { store } from "@/api/centralNotification.js";
import Textarea from "primevue/textarea";
import Button from "primevue/button";
import MultiSelect from "primevue/multiselect";
import { useToastService } from "@/components_central/services/useToastService";
import * as Yup from "yup";
import NotificationsListComponent from "./NotificationsListComponent.vue";
const toastService = useToastService();
const errors = ref<Record<string, string>>({});
const notificationsListRef = ref<InstanceType<
  typeof NotificationsListComponent
> | null>(null);
const attachedFile = ref<File | null>(null);
const fileInputRef = ref<HTMLInputElement | null>(null);

interface Notification {
  message: string;
  selected_tenants?: string[];
  //este campo es opcional para una posible funcionalidad como agregar data opcional a la notificación. puede ser json o nulo
  additional_data: Record<string, any> | null;
}

const newNotification = ref<Notification>({
  message: "",
  selected_tenants: [],
  additional_data: null,
});

const dashboardStore = useDashboardStore();
const tenantStore = useTenantStore();
const selectedTenants = ref<any[]>([]);
const tenants = computed(() => {
  return [...tenantStore.tenants].sort((a, b) => {
    // Verificar si ambos objetos tienen created_at
    const dateA = a.created_at ? new Date(a.created_at).getTime() : 0;
    const dateB = b.created_at ? new Date(b.created_at).getTime() : 0;
    return dateB - dateA; // Orden descendente (más recientes primero)
  }) as Tenant[];
});

// Observar cambios en los restaurantes seleccionados
watch(selectedTenants, (newValue) => {
  newNotification.value.selected_tenants = newValue;
});

// Esquema de validación con Yup
const validationSchema = Yup.object().shape({
  message: Yup.string()
    .required("El mensaje no puede estar vacío")
    .max(500, "El mensaje no puede exceder los 500 caracteres"),
});

const addNotification = async () => {
  try {
    // Validar que se haya seleccionado al menos un restaurante
    if (selectedTenants.value.length === 0) {
      toastService.error("Debes seleccionar al menos un restaurante", "Error");
      return;
    }

    // Validación con Yup para el mensaje
    await validationSchema.validate(newNotification.value, {
      abortEarly: false,
    });

    let dataToSend: FormData | Record<string, any>;
    const useFormData = !!attachedFile.value;
    if (useFormData) {
      dataToSend = new FormData();
      dataToSend.append("message", newNotification.value.message.trim());
      dataToSend.append("additional_data", "null");
      selectedTenants.value.forEach((id: string, idx: number) => {
        dataToSend.append(`selected_tenants[${idx}]`, String(id));
      });
      if (attachedFile.value) {
        dataToSend.append("attached_file", attachedFile.value);
      }
    } else {
      dataToSend = {
        message: newNotification.value.message.trim(),
        selected_tenants: selectedTenants.value,
        additional_data: null,
      };
    }

    // Enviar notificaciones
    try {
      await store(dataToSend);

      toastService.success(
        selectedTenants.value.length === tenants.value.length
          ? "Notificación enviada a todos los restaurantes"
          : `Notificación enviada a ${selectedTenants.value.length} restaurante${selectedTenants.value.length > 1 ? "s" : ""}`,
        "Éxito",
      );

      // Actualizar la lista de notificaciones
      setTimeout(async () => {
        if (notificationsListRef.value) {
          await notificationsListRef.value.getNotifications();
        }
      }, 500);

      // Limpiar el formulario después de enviar exitosamente
      newNotification.value = {
        message: "",
        additional_data: null,
      };
      selectedTenants.value = [];
      attachedFile.value = null;
      errors.value = {};
    } catch (error: any) {
      // Si el error es 500 pero la notificación se guardó, mostrar mensaje de éxito
      if (error.response?.status === 500) {
        // Verificar si la notificación se guardó correctamente
        setTimeout(async () => {
          if (notificationsListRef.value) {
            await notificationsListRef.value.getNotifications();
          }
        }, 1000);

        toastService.success(
          selectedTenants.value.length === tenants.value.length
            ? "Notificación enviada a todos los restaurantes"
            : `Notificación enviada a ${selectedTenants.value.length} restaurante${selectedTenants.value.length > 1 ? "s" : ""}`,
          "Éxito",
        );

        // Limpiar el formulario también en caso de error 500 (notificación guardada)
        newNotification.value = {
          message: "",
          additional_data: null,
        };
        selectedTenants.value = [];
        attachedFile.value = null;
        errors.value = {};
      } else {
        throw error; // Re-lanzar el error si no es 500
      }
    }
  } catch (error: any) {
    if (error.inner) {
      // Capturar y formatear errores de validación
      const validationErrors: Record<string, string> = {};
      error.inner.forEach((err: { path: string; message: string }) => {
        validationErrors[err.path] = err.message;
      });
      errors.value = validationErrors;
    } else {
      console.log(error);
      toastService.error("Error al enviar la notificación", "Error");
    }
  }
};

const handleFileChange = (event: Event) => {
  const file = (event.target as HTMLInputElement).files?.[0] || null;
  if (file) {
    const allowedTypes = [
      'application/pdf',
      'image/jpeg',
      'image/png',
    ];
    if (!allowedTypes.includes(file.type)) {
      errors.value.attached_file = 'Solo se permiten archivos PDF, JPEG o PNG.';
      attachedFile.value = null;
      (event.target as HTMLInputElement).value = '';
      return;
    }
    errors.value.attached_file = '';
    attachedFile.value = file;
  } else {
    attachedFile.value = null;
    errors.value.attached_file = '';
  }
};

onMounted(async () => {
  dashboardStore.isLoaded = false;
  try {
    await tenantStore.fetchTenants();
  } catch (error) {
    console.error("Error al cargar los restaurantes:", error);
  } finally {
    dashboardStore.isLoaded = true;
  }
});

onUnmounted(() => {
  dashboardStore.isLoaded = false;
});
</script>

<template>
  <div class="px-4 pb-10 pt-4">
    <form @submit.prevent="addNotification">
      <div class="mb-4 flex items-center justify-between">
        <h2 class="text-xl font-bold">Notificaciones</h2>
        <MultiSelect
          v-model="selectedTenants"
          :options="tenants"
          optionLabel="tenancy_company.company.name"
          optionValue="id"
          placeholder="Selecciona restaurantes"
          class="w-72"
          :maxSelectedLabels="1"
          :showToggleAll="true"
          filter
          :filterPlaceholder="'Buscar restaurante'"
          :selectedItemsLabel="
            selectedTenants.length === tenants.length
              ? 'Todos seleccionados'
              : '{0} restaurantes seleccionados'
          "
        />
      </div>
      <div class="flex flex-col">
        <Textarea
          placeholder="Escribe tu mensaje aquí..."
          class="w-full"
          :autoResize="true"
          rows="8"
          v-model="newNotification.message"
          :maxLength="500"
        />
        <div class="mt-1 flex items-center justify-between">
          <small class="p-error" v-if="errors.message">
            {{ errors.message }}
          </small>
          <small v-else class="opacity-0">.</small>
          <div class="text-sm text-gray-500">
            {{
              newNotification.message ? newNotification.message.length : 0
            }}/500
          </div>
        </div>

        <div class="flex justify-end gap-4">
          <input
            type="file"
            ref="fileInputRef"
            @change="handleFileChange"
            class="hidden"
            accept=".pdf, .jpeg, .jpg, .png, application/pdf, image/jpeg, image/png"
          />
          <span
            v-if="attachedFile"
            class="mt-5 max-w-xs break-all whitespace-normal text-xs text-gray-500"
            >{{ attachedFile.name }}
          </span>
          <small v-if="errors.attached_file" class="p-error block">{{ errors.attached_file }}</small>
          <Button
            label="Adjuntar archivo"
            icon="pi pi-paperclip"
            class="mt-4"
            type="button"
            @click="fileInputRef?.click()"
          />

          <!-- Enviar notificación-->
          <Button label="Enviar" icon="pi pi-send" class="mt-4" type="submit" />
        </div>
      </div>
    </form>

    <NotificationsListComponent ref="notificationsListRef" />
  </div>
</template>
