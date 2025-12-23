<script setup lang="ts">
import { onMounted, onUnmounted, inject, computed, ref } from "vue";
import { useDashboardStore } from "@/stores/central/dashboard";
import { useRouter } from "vue-router";
import {
  Button,
  Column,
  DataTable,
  Tab,
  TabList,
  TabPanel,
  TabPanels,
  Tabs,
  Tag,
} from "primevue";
import { useConfirm } from "primevue/useconfirm";
import { useToastService } from "@/components_central/services/useToastService";
import WarningAlertComponent from "../../alerts/WarningAlertComponent.vue";
import { Service, useServiceStore } from "@/stores/central/services";

// Interfaz para opciones de selección (similar a la de ServicesLayoutComponent)
interface SelectOption {
  name: string;
  value: string | number;
}

// Lista de opciones de ciclo de facturación para mapeo de nombres
const billingCycleList = ref<SelectOption[]>([
  { name: "1 mes", value: "1 month" },
  { name: "3 meses", value: "3 months" },
  { name: "6 meses", value: "6 months" },
  { name: "1 año", value: "1 year" },
]);

const dashboardStore = useDashboardStore();
const serviceStore = useServiceStore();
const confirm = useConfirm();
const toastService = useToastService();
const router = useRouter();

// Obtener funciones desde el componente padre
const openEditModal = inject<(service: Service) => void>("openEditModal");
const openNewModal = inject<() => void>("openNewModal");

// Estados
const services = computed(() => serviceStore.services);

const trashedServices = computed(() => serviceStore.trashedServices);

// Función para mostrar el detalle de un servicio
const showServiceDetail = (service: Service): void => {
  router.push({
    name: "dashboard.services.show",
    params: { serviceId: service.id.toString() },
  });
};

// Función para formatear los ciclos de facturación para visualización
const formatBillingCycles = (cycles: string[]): string => {
  if (!cycles || cycles.length === 0) {
    return "N/A";
  }
  return cycles
    .map((cycleValue) => {
      const option = billingCycleList.value.find(
        (opt) => opt.value === cycleValue,
      );
      return option ? option.name : cycleValue; // Devuelve el nombre amigable o el valor si no se encuentra
    })
    .join(", ");
};

// Funciones para el CRUD
const openNewService = (): void => {
  if (openNewModal) {
    openNewModal();
  }
};

const editService = (service: Service): void => {
  if (openEditModal) {
    openEditModal(service);
  }
};

const confirmDeleteService = (service: Service): void => {
  confirm.require({
    message: `¿Está seguro de enviar el servicio "${service.name}" a la papelera?`,
    header: "Confirmar eliminación",
    icon: "pi pi-exclamation-triangle",
    acceptLabel: "Sí, eliminar",
    rejectLabel: "Cancelar",
    accept: async () => await deleteService(service),
  });
};

const deleteService = async (service: Service) => {
  if (!services.value || !trashedServices.value) {
    return;
  }
  try {
    const res: any = await serviceStore.deleteService(service.id);
    if (res.status === 202) {
      toastService.success("Servicio eliminado correctamente", "Éxito");
    } else {
      if (res.response && res.response?.status === 404) {
        toastService.error("Servicio no encontrado", "Error");
      } else if (res?.response?.message) {
        toastService.error(res.response.message, "Error");
      } else {
        toastService.error("Error al restaurar el servicio", "Error");
      }
    }
  } catch (error: any) {
    if (error.response && error.response?.status === 404) {
      toastService.error("Servicio no encontrado", "Error");
    } else if (error?.response?.message) {
      toastService.error(error.response.message, "Error");
    } else {
      toastService.error("Error al restaurar el servicio", "Error");
    }
  }
};

const confirmRestoreService = (service: Service): void => {
  confirm.require({
    message: `¿Está seguro de restaurar el servicio "${service.name}"?`,
    header: "Confirmar restauración",
    icon: "pi pi-info-circle",
    acceptLabel: "Sí, restaurar",
    rejectLabel: "Cancelar",
    accept: async () => await restoreService(service),
  });
};

const restoreService = async (service: Service) => {
  if (!services.value || !trashedServices.value) {
    return;
  }
  try {
    const res: any = await serviceStore.recover(service.id);
    if (res.status === 200) {
      toastService.success("Servicio restaurado correctamente", "Éxito");
    } else {
      if (res.response && res.response?.status === 404) {
        toastService.error("Servicio no encontrado", "Error");
      } else if (res?.response?.message) {
        toastService.error(res.response.message, "Error");
      } else {
        toastService.error("Error al restaurar el servicio", "Error");
      }
    }
  } catch (error: any) {
    if (error.response && error.response?.status === 404) {
      toastService.error("Servicio no encontrado", "Error");
    } else if (error?.response?.message) {
      toastService.error(error.response.message, "Error");
    } else {
      toastService.error("Error al restaurar el servicio", "Error");
    }
  }
};

const confirmPermanentDeleteService = (service: Service): void => {
  confirm.require({
    message: `¿Está seguro de eliminar permanentemente el servicio "${service.name}"? Esta acción no se puede deshacer.`,
    header: "Confirmar eliminación permanente",
    icon: "pi pi-exclamation-triangle",
    acceptLabel: "Sí, eliminar permanentemente",
    rejectLabel: "Cancelar",
    acceptClass: "p-button-danger",
    accept: async () => await permanentDeleteService(service),
  });
};

const permanentDeleteService = async (service: Service) => {
  if (!services.value || !trashedServices.value) {
    return;
  }
  try {
    const res: any = await serviceStore.deleteForce(service.id);
    if (res.status === 202 || res.status === 200) {
      toastService.success("Servicio eliminado correctamente", "Éxito");
    } else {
      if (res.response && res.response?.status === 404) {
        toastService.error("Servicio no encontrado", "Error");
      } else if (res?.response?.message) {
        toastService.error(res.response.message, "Error");
      } else {
        toastService.error("Error al eliminar el servicio", "Error");
      }
    }
  } catch (error: any) {
    if (error.response && error.response?.status === 404) {
      toastService.error("Servicio no encontrado", "Error");
    } else if (error?.response?.message) {
      toastService.error(error.response.message, "Error");
    } else {
      toastService.error("Error al eliminar el servicio", "Error");
    }
  }
};

// Formateador de fechas
const formatDate = (dateString: string): string => {
  const date = new Date(dateString);
  return date.toLocaleDateString("es-ES", {
    day: "2-digit",
    month: "2-digit",
    year: "numeric",
    hour: "2-digit",
    minute: "2-digit",
  });
};

onMounted(async () => {
  dashboardStore.isLoaded = true;
  // Aquí se cargarían los datos de servicios desde el backend
});

onUnmounted(() => {
  dashboardStore.isLoaded = false;
});
</script>

<template>
  <div>
    <!-- Tabs principales: Servicios activos y Papelera -->
    <Tabs value="services">
      <TabList>
        <Tab value="services">Servicios</Tab>
        <Tab value="trash">Papelera de reciclaje</Tab>
      </TabList>
      <TabPanels>
        <!-- Panel de servicios activos -->
        <TabPanel value="services">
          <!-- Encabezado y botón para añadir servicio -->
          <div class="mb-4 flex items-center justify-between">
            <h3 class="text-lg font-medium">Listado de servicios</h3>
            <Button
              label="Añadir servicio"
              icon="pi pi-plus"
              severity="info"
              @click="openNewService()"
            />
          </div>

          <!-- Tabla de servicios -->
          <template v-if="services && services.length > 0">
            <DataTable
              :value="services"
              responsiveLayout="scroll"
              :paginator="services.length > 0"
              :rows="10"
              :rowsPerPageOptions="[10, 20, 50]"
              class="p-datatable-sm"
              currentPageReportTemplate="Mostrando {first} a {last} de {totalRecords} servicios"
              paginatorTemplate="RowsPerPageDropdown FirstPageLink PrevPageLink PageLinks NextPageLink LastPageLink CurrentPageReport"
            >
              <Column field="name" header="Nombre"></Column>
              <Column field="billing_cycle" header="Ciclo de facturación">
                <template #body="slotProps">
                  <span
                    v-if="
                      Array.isArray(slotProps.data.billing_cycle) &&
                      slotProps.data.billing_cycle.length > 0
                    "
                  >
                    {{ formatBillingCycles(slotProps.data.billing_cycle) }}
                  </span>
                  <span
                    v-else-if="
                      typeof slotProps.data.billing_cycle === 'string' &&
                      slotProps.data.billing_cycle
                    "
                  >
                    {{ formatBillingCycles([slotProps.data.billing_cycle]) }}
                    <!-- Para compatibilidad con datos antiguos -->
                  </span>
                  <span v-else> N/A </span>
                </template>
              </Column>
              <Column field="trial_period" header="Periodo de prueba">
                <template #body="slotProps">
                  <Tag
                    :severity="
                      !slotProps.data.trial_period ? 'danger' : 'success'
                    "
                    :value="slotProps.data.trial_period ? 'Sí' : 'No'"
                  />
                </template>
              </Column>
              <Column header="Opciones">
                <template #body="slotProps">
                  <div class="flex gap-2">
                    <Button
                      icon="pi pi-eye"
                      class="p-button-rounded p-button-sm"
                      severity="success"
                      v-tooltip.top="'Ver detalle'"
                      @click="showServiceDetail(slotProps.data)"
                    />
                    <Button
                      icon="pi pi-pencil"
                      class="p-button-rounded p-button-sm"
                      severity="info"
                      @click="editService(slotProps.data)"
                    />
                    <Button
                      icon="pi pi-trash"
                      class="p-button-rounded p-button-sm"
                      severity="danger"
                      @click="confirmDeleteService(slotProps.data)"
                    />
                  </div>
                </template>
              </Column>
              <template #empty>
                <div class="p-2 text-center text-sm text-gray-400">
                  No hay servicios registrados
                </div>
              </template>
            </DataTable>
          </template>
          <template v-else>
            <WarningAlertComponent
              title="Alerta: "
              description="No hay servicios."
            />
          </template>
        </TabPanel>

        <!-- Panel de papelera de reciclaje -->
        <TabPanel value="trash">
          <div class="mb-4 flex items-center justify-between">
            <h2 class="text-xl font-bold">Papelera de Servicios</h2>
          </div>

          <template v-if="trashedServices && trashedServices.length > 0">
            <DataTable
              :value="trashedServices"
              responsiveLayout="scroll"
              :paginator="trashedServices.length > 0"
              :rows="10"
              :rowsPerPageOptions="[10, 20, 50]"
              class="p-datatable-sm"
              currentPageReportTemplate="Mostrando {first} a {last} de {totalRecords} servicios eliminados"
              paginatorTemplate="RowsPerPageDropdown FirstPageLink PrevPageLink PageLinks NextPageLink LastPageLink CurrentPageReport"
            >
              <Column field="name" header="Nombre"></Column>
              <Column field="billing_cycle" header="Ciclo de facturación">
                <template #body="slotProps">
                  <span
                    v-if="
                      Array.isArray(slotProps.data.billing_cycle) &&
                      slotProps.data.billing_cycle.length > 0
                    "
                  >
                    {{ formatBillingCycles(slotProps.data.billing_cycle) }}
                  </span>
                  <span v-else> N/A </span>
                </template>
              </Column>
              <Column field="trial_period" header="Periodo de prueba">
                <template #body="slotProps">
                  <Tag
                    :severity="
                      !slotProps.data.trial_period ? 'danger' : 'success'
                    "
                    :value="slotProps.data.trial_period ? 'Sí' : 'No'"
                  />
                </template>
              </Column>
              <Column field="deleted_at" header="Fecha de eliminación">
                <template #body="slotProps">
                  {{ formatDate(slotProps.data.deleted_at) }}
                </template>
              </Column>
              <Column header="Opciones">
                <template #body="slotProps">
                  <div class="flex gap-2">
                    <Button
                      icon="pi pi-refresh"
                      class="p-button-rounded p-button-sm"
                      severity="success"
                      v-tooltip.top="'Restaurar servicio'"
                      @click="confirmRestoreService(slotProps.data)"
                    />
                    <Button
                      icon="pi pi-trash"
                      class="p-button-rounded p-button-sm"
                      severity="danger"
                      v-tooltip.top="'Eliminar permanentemente'"
                      @click="confirmPermanentDeleteService(slotProps.data)"
                    />
                  </div>
                </template>
              </Column>
              <template #empty>
                <div class="p-2 text-center text-sm text-gray-400">
                  No hay servicios en la papelera
                </div>
              </template>
            </DataTable>
          </template>
          <template v-else>
            <WarningAlertComponent
              title="Alerta: "
              description="No hay servicios en la papelera."
            />
          </template>
        </TabPanel>
      </TabPanels>
    </Tabs>
  </div>
</template>
