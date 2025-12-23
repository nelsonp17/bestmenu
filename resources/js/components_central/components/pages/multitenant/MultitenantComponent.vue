<script setup lang="ts">
import { computed, onMounted, onUnmounted, ref, watch } from "vue";
import Button from "primevue/button";
import DataTable from "primevue/datatable";
import Column from "primevue/column";
import MultitenantCreateComponent from "./MultitenantCreateComponent.vue";
import { useDashboardStore } from "@/stores/central/dashboard";
import { Tenant, useTenantStore } from "@/stores/central/tenant";
import { linkDomain, formatDateEnd } from "@/utils/format";
import { QueueT, useWebSocketStore } from "@/stores/central/websocket";
import WarningAlertComponent from "../../alerts/WarningAlertComponent.vue";
import { useToastService } from "@/components_central/services/useToastService";
import ErrorAlertComponent from "../../alerts/ErrorAlertComponent.vue";
import { ConfirmPopup, Tag, useConfirm } from "primevue";
import axios from "axios";
import TenantStatusModal from "./components/TenantStatusModal.vue";
import TagStatus from "./components/TagStatus.vue";
import InputText from "primevue/inputtext";

const dashboardStore = useDashboardStore();
const tenantStore = useTenantStore();
const visible = ref(false);
const socketStore = useWebSocketStore();
const selectedTenants = ref([]); // Aquí se guardarán los seleccionados
const rows = ref(10); // Número de filas por página predeterminado
const confirm = useConfirm();
const mostrarSeleccionados = (nuevoValor: any) => {
  // Imprime el array real, no el Proxy
  console.log(JSON.parse(JSON.stringify(nuevoValor)));
};

const search = ref("");

const tenants = computed(() => {
  console.log(
    "tenants",
    [...tenantStore.tenants].sort(
      (a, b) =>
        new Date(b.created_at).getTime() - new Date(a.created_at).getTime(),
    ) as Tenant[],
  );
  return [...tenantStore.tenants].sort(
    (a, b) =>
      new Date(b.created_at).getTime() - new Date(a.created_at).getTime(),
  ) as Tenant[];
});

const filteredTenants = computed(() => {
  if (!search.value) return tenants.value;
  const term = search.value.toLowerCase();
  return tenants.value.filter((tenant) => {
    const nif = tenant.tenancy_company?.company?.nif?.toLowerCase() || "";
    const domain = tenant.domain?.domain?.toLowerCase() || "";
    const company = tenant.tenancy_company?.company?.name?.toLowerCase() || "";
    return (
      nif.includes(term) ||
      domain.includes(term) ||
      company.includes(term)
    );
  });
});

const accessTenant = async (tenantID: false, tenant: any) => {
  // const tenant = tenantStore.tenants.find((tenant) => tenant.id === tenantId);
  const link = linkDomain(tenant.domain.domain);
  if (tenantID) {
    try {
      const res = await axios.post("/dashboard/tenant/access/" + tenantID);

      if (res.status === 200) {
        const token = res.data.data;
        window.open(link + "/access?token=" + token, "_blank");
      } else {
        toastService.warning("Error al conceder acceso", "Error", 3000);
      }
    } catch (e) {
      console.log(e);
      toastService.error("Error al conceder acceso", "Error", 3000);
    }
  } else {
    toastService.error("Tenant not found", "Error", 3000);
  }
};

const createRecord = () => {
  visible.value = true;
};

const isInsert = computed(() => socketStore.channels["tenant-storage"]);
const queue = computed(() => socketStore.channels["queue"]);
const toastService = useToastService();
const err = ref({
  title: "",
  message: "",
  active: false,
});
const clickToToggleMaintenance = ref(false);
const toggleMaintenance = async (tenant: Tenant) => {
  clickToToggleMaintenance.value = true;
  try {
    const mode = tenant.maintenance_mode?.time ? "off" : "on";
    const tenantId = tenant.id;

    const res = await axios.post(
      "/dashboard/tenant/maintenance_mode/" + tenantId + "/" + mode,
    );
    if (res.status === 200) {
      await tenantStore.fetchTenants();
      toastService.success("Estado Actualizado", "Success");
    } else {
      toastService.warning("Error al actualizar el estado", "Error");
    }
  } catch (e) {
    console.log(e);
    toastService.error("Error al actualizar el estado", "Error");
  }
  clickToToggleMaintenance.value = false;
};
const maintenanceAll = async (mode: string) => {
  clickToToggleMaintenance.value = true;
  try {
    const tenants = selectedTenants.value.map((tenant: Tenant) => tenant.id);

    const res = await axios.post("/dashboard/tenant/maintenance_mode/" + mode, {
      tenants,
    });
    if (res.status === 200) {
      await tenantStore.fetchTenants();
      toastService.success("Estado Actualizado", "Success");
    } else {
      toastService.warning("Error al actualizar el estado", "Error");
    }
  } catch (e) {
    console.log(e);
    toastService.error("Error al actualizar el estado", "Error");
  }
  clickToToggleMaintenance.value = false;
};
const updateDisabled = ref(false);
const updateTenants = async () => {
  updateDisabled.value = true;
  try {
    const tenants = selectedTenants.value.map((tenant: Tenant) => tenant.id);

    const res = await axios.post("/dashboard/tenant/update_migrate", {
      tenants,
    });
    if (res.status === 200) {
      await tenantStore.fetchTenants();
      toastService.success(
        "La actualización de migraciones para los tenants ha sido encolada.",
        "Success",
      );
    } else {
      toastService.warning("Error al actualizar", "Error");
    }
  } catch (e) {
    console.log(e);
    toastService.error("Error al actualizar", "Error");
  }
};
const endUpdateTenants = async () => {
  updateDisabled.value = false;
  selectedTenants.value = [];
  await tenantStore.fetchTenants();
};

const confirm1 = (event: any, tenant: Tenant) => {
  const message = tenant.maintenance_mode?.time
    ? "Desactivar mantenimiento?"
    : "Activar mantenimiento?";
  confirm.require({
    target: event.currentTarget,
    message: message,
    icon: "pi pi-exclamation-triangle",
    rejectProps: {
      label: "Cancelar",
      severity: "secondary",
      outlined: true,
    },
    acceptProps: {
      label: "Continuar",
    },
    accept: () => {
      toggleMaintenance(tenant);
    },
    reject: () => {},
  });
};

watch(
  () => isInsert.value,
  async (newValue) => {
    if (newValue != undefined) {
      // console.log('isInsert: ', newValue)
      const tenantStorage = socketStore.channels["tenant-storage"];
      let data: any;
      if(typeof tenantStorage === 'string') {
        data = JSON.parse(tenantStorage);
      } else {
        data = tenantStorage;
      }
      console.log("tenantStorage", data);


      if (data?.error) {
        const message = data.error;
        toastService.error(message, "Error: ");
        err.value = {
          title: "Error",
          message: message,
          active: true,
        };
      }
      if (data?.tenant) {
        // const tenant = data.tenant // Se comento esta linea porque no se estaba usando, se deja como referencia
        toastService.success(
          "Restaurante creado correctamente, actualizando tabla...",
          "Éxito: ",
        );
        err.value.active = false;
      }
      socketStore.channels["tenant-storage"] = undefined;
      await tenantStore.fetchTenants();
    }
  },
);
watch(
  () => queue.value,
  async (newValue) => {
    if (newValue != undefined) {
      const queue = socketStore.channels["queue"];
      let data: any;
      if(typeof queue === 'string') {
        data = JSON.parse(queue);
      } else {
        data = queue;
      }
      console.log("queue", data);

      const message = data.message;
      const success = data.success;
      const dataJob = data.data;
      const job = data.job;
      const created_at = data.created_at;

      if (message != "") {
        if (success) {
          toastService.success(message, "Éxito: ");
        } else {
          toastService.error(message, "Error: ");
        }
      }
      switch (job) {
        case "UpdateTenantMigrationsJob":
          endUpdateTenants();
          break;
      }
      socketStore.channels["queue"] = undefined;
    }
  },
);

const list = async () => {
  dashboardStore.isLoaded = false;
  await tenantStore.fetchTenants();
  if (socketStore.channels["tenant-storage"]) {
    socketStore.channels["tenant-storage"] = undefined;
  }
  dashboardStore.isLoaded = true;
};
onMounted(async () => {
  await list();
});




onUnmounted(() => {
  dashboardStore.isLoaded = false;
});

const statusModalVisible = ref(false);
const selectedTenant = ref({});

const openModal = (tenant: any) => {
  selectedTenant.value = tenant;
  statusModalVisible.value = true;
};
</script>

<template>
  <div class="px-4 pb-10 pt-4" v-if="err.active">
    <ErrorAlertComponent :title="err.title" :description="err.message" />
  </div>

  <div class="px-4 pb-10 pt-4" v-if="tenants.length > 0">
    <div class="mb-4 flex items-center justify-between">
      <div class="flex items-center gap-5">
        <h2 class="text-xl font-bold">Restaurantes</h2>

        <!-- Contenedor de botones -->
        <Button icon="pi pi-sync" severity="success" @click="list" />
        <div
          class="inline-block transition-all duration-300 ease-in-out"
          :class="
            selectedTenants.length > 0
              ? 'pointer-events-auto opacity-100'
              : 'pointer-events-none opacity-0'
          "
        >
          <Button
            label="Mantenimiento masivo"
            icon="fa-solid fa-screwdriver-wrench"
            severity="warn"
            @click="maintenanceAll('on')"
          />
          <Button
            class="ml-2"
            label="Quitar Mantenimiento"
            icon="fa-solid fa-check"
            severity="success"
            @click="maintenanceAll('off')"
          />
          <Button
            class="ml-2"
            label="Actualizar"
            icon="fa-solid fa-arrows-rotate"
            severity="info"
            :disabled="updateDisabled"
            @click="updateTenants()"
          />
          <!-- @click="updateTenants()" -->
        </div>
      </div>

      <InputText
        v-model="search"
        placeholder="Buscar por NIF, Dominio o Compañía"
        class="w-full max-w-xs mr-4"
      />

      <Button
        label="Agregar"
        icon="pi pi-plus"
        class="p-button-success"
        @click="createRecord"
      />
    </div>
    <DataTable
      :value="filteredTenants"
      paginator
      :rows="rows"
      :rowsPerPageOptions="[10, 20, 50]"
      v-model:selection="selectedTenants"
      dataKey="id"
      class="p-datatable-sm"
      @update:selection="mostrarSeleccionados"
      currentPageReportTemplate="Mostrando {first} a {last} de {totalRecords} restaurantes"
      paginatorTemplate="RowsPerPageDropdown FirstPageLink PrevPageLink PageLinks NextPageLink LastPageLink CurrentPageReport"
    >
      <Column selectionMode="multiple" headerStyle="width: 3rem"></Column>
      <Column field="tenancy_company.company.nif" header="DNI/NIF" />
      <Column field="domain.domain" header="Dominio">
        <template #body="slotProps">
          <a
            :href="linkDomain(slotProps.data.domain.domain || '')"
            target="_blank"
            class="text-sm font-semibold"
            >{{ slotProps.data.domain.domain }}</a
          >
        </template>
      </Column>
      <Column field="tenancy_company.company.name" header="Compañía" />
      <Column field="tenancy_company.company.email" header="Correo" />
      
      <Column field="actions" header="Acciones">
        <template #body="slotProps">
          <div class="flex gap-2">
            <Button
              class="p-button-rounded p-button-sm"
              icon="fa-link fa-solid"
              @click="accessTenant(slotProps.data.id, slotProps.data)"
              severity="primary"
            />
            <router-link
              :to="{
                name: 'dashboard.tenants.tenant',
                params: { tenantId: slotProps.data.id },
              }"
            >
              <Button
                icon="pi pi-pencil"
                severity="info"
                class="p-button-rounded p-button-sm"
              />
            </router-link>
            <!-- Botón condicional según el estado de mantenimiento -->
            <ConfirmPopup></ConfirmPopup>
            <Button
              v-tooltip.top="
                slotProps.data.maintenance_mode?.time
                  ? 'En mantenimiento'
                  : 'Funcionando'
              "
              :icon="
                slotProps.data.maintenance_mode?.time
                  ? 'fa-solid fa-screwdriver-wrench'
                  : 'fa-solid fa-check'
              "
              :severity="
                slotProps.data.maintenance_mode?.time ? 'warn' : 'success'
              "
              class="p-button-rounded p-button-sm"
              :disabled="clickToToggleMaintenance"
              @click="confirm1($event, slotProps.data)"
            />
          </div>
        </template>
      </Column>
    </DataTable>

    <MultitenantCreateComponent v-model:visible="visible" />
  </div>
  
  <div v-else class="px-4 pb-10 pt-4">
    <WarningAlertComponent
      title="No hay restaurantes"
      description="No se han encontrado restaurantes en la base de datos."
    />
    <Button
      label="Registrar restaurante"
      icon="pi pi-plus"
      class="p-button-success"
      @click="createRecord"
    />
    <MultitenantCreateComponent v-model:visible="visible" />
  </div>

  <TenantStatusModal
    v-if="Object.keys(selectedTenant).length > 0"
    v-model:visible="statusModalVisible"
    :tenant="selectedTenant"
  />
</template>
