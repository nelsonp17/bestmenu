<script setup lang="ts">
import { useDashboardStore } from "@/stores/central/dashboard";
import {
  Button,
  Column,
  ConfirmDialog,
  DataTable,
  Dialog,
  InputText,
  Select,
  SplitButton,
  Tab,
  TabList,
  TabPanel,
  TabPanels,
  Tabs,
} from "primevue";
import { computed, onMounted, ref } from "vue";
import { useRoute } from "vue-router";
import { useToastService } from "@/components_central/services/useToastService";
import { useConfirm } from "primevue/useconfirm";
import { type Tenant, useTenantStore } from "@/stores/central/tenant";
import { humanReadableDate, linkDomain } from "@/utils/format";
import WarningAlertComponent from "../../alerts/WarningAlertComponent.vue";
import ErrorAlertComponent from "../../alerts/ErrorAlertComponent.vue";
import axios from "axios";
import * as Yup from "yup";
import { forEach } from "lodash";
import { useAuthStore } from "@/stores/central/auth";

const toastService = useToastService();
const dashboardStore = useDashboardStore();
const auth = useAuthStore();
const route = useRoute();
const tenantId = route.params.tenantId;
const confirm = useConfirm();
const tenantStore = useTenantStore();
const lastPayment = ref("Ninguno");
const calculateAverageMonthly = ref("0.00");
const tenant = computed(
  () => tenantStore.tenants.find((tenant) => tenant.id === tenantId) as Tenant,
);
const tenantLink = computed(() => {
  if (tenant.value && tenant.value.domain) {
    return linkDomain(tenant.value.domain.domain);
  }
  return ""; // O un valor predeterminado si no hay dominio
});
const testingTime = ref("");
const remainingTime = ref("");
const testingPhase = ref(false);
const dataTest = ref(false);
const backups = ref([]);

const code2fa = ref("");
const newSubdomain = ref("");
const modalChangeSubdomain = ref("");
const currentSubdomain = computed(() => tenant.value?.domain?.domain || "");
const contact = computed(() => tenantStore.contact || {});
const domains = ref([]);
const baseDomain = ref("");
const closeModal = () => {
  modalVisible.value = false;
};
const enable_f2a = computed(() => auth.authInfo.enable_f2a || false);

const confirmChange = async () => {
  if (
    newSubdomain.value &&
    newSubdomain.value !== currentSubdomain.value &&
    code2fa.value.length == 6
  ) {
    await changeSubdomain();
    closeModal();
  }
};

const modalVisible = ref(false);

const items = [
  {
    label: "Enviar credenciales",
    icon: "pi pi-envelope",
    command: async () => {
      confirm4();
    },
  },
  {
    label: "Cambiar subdominio",
    icon: "pi pi-pencil",
    command: () => {
      newSubdomain.value = tenant.value.domain?.domain || "";
      newSubdomain.value = newSubdomain.value.replaceAll(
        "." + baseDomain.value,
        "",
      );

      modalVisible.value = true;
    },
  },
];

// Variables para el control del diálogo de seguridad
const showSecurityDialog = ref(false);
const securityForm = ref({
  two_factor_code: "",
});
const securityErrors = ref<Record<string, string>>({});
const securityFormBeingSent = ref(false);

const confirmDelete = (event: any) => {
  confirm.require({
    target: event.currentTarget,
    message: `¿Está seguro que desea eliminar el inquilino "${tenant.value?.tenancy_company?.company?.name}"?`,
    header: "Confirmación de eliminación",
    icon: "pi pi-exclamation-triangle",
    acceptClass: "p-button-danger",
    acceptLabel: "Sí, eliminar",
    rejectLabel: "No",
    accept: () => {
      showSecurityDialog.value = true;
    },
    reject: () => {
      // No hacer nada si rechaza
    },
  });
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

const confirm2 = (event: any, id: number) => {
  confirm.require({
    target: event.currentTarget,
    message: "¿Estas seguro que quiere restaurar el respaldo?",
    icon: "pi pi-exclamation-triangle",
    rejectProps: {
      label: "Cancelar",
      severity: "secondary",
      outlined: true,
    },
    acceptProps: {
      label: "Continuar",
    },
    accept: async () => {
      await handleRestore(id);
    },
    reject: () => {},
  });
};

const confirm3 = (event: any, id: number) => {
  confirm.require({
    target: event.currentTarget,
    message: "¿Estas seguro que quieres eliminar el respaldo?",
    icon: "pi pi-exclamation-triangle",
    rejectProps: {
      label: "Cancelar",
      severity: "secondary",
      outlined: true,
    },
    acceptProps: {
      label: "Continuar",
    },
    accept: async () => {
      await handleDeleteBackup(id);
    },
    reject: () => {},
  });
};

const confirm4 = () => {
  confirm.require({
    message:
      "¿Estas seguro que quieres continuar, esto restablecerá la contraseña?",
    header: "Enviar credenciales",
    icon: "pi pi-exclamation-triangle",
    rejectProps: {
      label: "Cancelar",
      severity: "secondary",
      outlined: true,
    },
    acceptProps: {
      label: "Enviar",
    },
    accept: async () => {
      await sendCredentials();
    },
    reject: () => {},
  });
};

// Validación y eliminación con código de seguridad
const validateSecurityAndDelete = async () => {
  try {
    securityFormBeingSent.value = true;
    securityErrors.value = {};

    // Esquema de validación para el código de seguridad
    const securitySchema = Yup.object().shape({
      two_factor_code: Yup.string().required(
        "El código de doble factor es obligatorio",
      ),
    });

    // Validar formulario
    await securitySchema.validate(securityForm.value, { abortEarly: false });

    try {
      // Llamar a la API para eliminar con verificación 2FA
      const response = await axios.delete(
        `/dashboard/tenant/${tenantId}?code=${securityForm.value.two_factor_code}`,
      );

      if (response.status === 200) {
        // Actualizar la lista de tenants en el store
        await tenantStore.fetchTenants();

        toastService.success(`Inquilino eliminado correctamente`);
        showSecurityDialog.value = false;

        // Redirigir después de un breve retraso
        setTimeout(() => {
          back();
        }, 1500);
      }
    } catch (error) {
      if (axios.isAxiosError(error)) {
        toastService.error(
          error.response?.data?.message || "Error al eliminar el inquilino",
        );
        console.log(error.response?.data?.message);
      } else {
        console.log(error);
        toastService.error("Error al eliminar el inquilino");
      }
    }

    securityFormBeingSent.value = false;
  } catch (err: any) {
    if (err.inner) {
      // Capturar errores de validación de Yup
      const validationErrors: Record<string, string> = {};
      err.inner.forEach((error: { path: string | number; message: string }) => {
        validationErrors[error.path] = error.message;
      });
      securityErrors.value = validationErrors;
    } else {
      toastService.error("No se pudo eliminar el inquilino", "Error");
    }
    securityFormBeingSent.value = false;
  }
};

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

const handleFetchBackups = async () => {
  try {
    const res = await axios.post("/dashboard/backup/list");
    if (res.status === 200) {
      backups.value = res.data.data;
    }
  } catch (e) {
    console.log(e);
  }
};

const handleBackup = async () => {
  try {
    const res = await axios.post("/dashboard/backup/create", {
      database_name: tenant.value?.tenancy_db_name,
    });
    if (res.status === 200) {
      await handleFetchBackups();
      toastService.success("Respaldo realizado con éxito", "Éxito", 3000);
    } else {
      toastService.warning("Error al realizar el respaldo", "Error", 3000);
    }
  } catch (e) {
    console.log(e);
    toastService.error("Error al realizar el respaldo", "Error", 3000);
  }
};

const handleRestore = async (id: number) => {
  try {
    const res = await axios.post("/dashboard/backup/restore", {
      id: id,
    });
    if (res.status === 200) {
      await handleFetchBackups();
      toastService.success("Restauración realizada con éxito", "Éxito", 3000);
    } else {
      toastService.warning("Error al realizar la restauración", "Error", 3000);
    }
  } catch (e) {
    console.log(e);
    toastService.error("Error al realizar la restauración", "Error", 3000);
  }
};
const handleCloseConnection = async () => {
  try {
    const res = await axios.post("/dashboard/backup/close", {
      database_name: tenant.value?.tenancy_db_name,
    });
    if (res.status === 200) {
      toastService.success("Conexión cerrada con éxito", "Éxito", 3000);
    } else {
      toastService.warning("Error al cerrar la conexión", "Error", 3000);
    }
  } catch (e) {
    console.log(e);
    toastService.error("Error al cerrar la conexión", "Error", 3000);
  }
};
const handleDeleteBackup = async (id: number) => {
  try {
    const res = await axios.post("/dashboard/backup/delete", {
      id: id,
    });
    if (res.status === 200) {
      await handleFetchBackups();
      toastService.success("Respaldo eliminado con éxito", "Éxito", 3000);
    } else {
      toastService.warning("Error al eliminar el respaldo", "Error", 3000);
    }
  } catch (e) {
    console.log(e);
    toastService.error("Error al eliminar el respaldo", "Error", 3000);
  }
};
const handleDownload = async (id: number) => {
  try {
    const res = await axios.post(
      "/dashboard/backup/download",
      {
        id: id,
      },
      {
        responseType: "blob",
      },
    );
    if (res.status === 200) {
      const url = window.URL.createObjectURL(new Blob([res.data]));
      const link = document.createElement("a");
      link.href = url;
      link.setAttribute("download", "backup.sql");
      document.body.appendChild(link);
      link.click();
      document.body.removeChild(link);

      toastService.success("Respaldo descargado con éxito", "Éxito", 3000);
    } else {
      toastService.warning("Error al descargar el respaldo", "Error", 3000);
    }
  } catch (e) {
    console.log(e);
    toastService.error("Error al descargar el respaldo", "Error", 3000);
  }
};

const accessTenant = async () => {
  // const tenant = tenantStore.tenants.find((tenant) => tenant.id === tenantId);
  if (tenantLink.value) {
    try {
      const res = await axios.post("/dashboard/tenant/access/" + tenantId);

      if (res.status === 200) {
        const token = res.data.data;
        window.open(tenantLink.value + "/access?token=" + token, "_blank");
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

const changeSubdomain = async () => {
  try {
    const res = await axios.post(
      "/dashboard/tenant/change_subdomain/" + tenantId,
      {
        subdomain: newSubdomain.value + "." + baseDomain.value,
        code: code2fa.value,
      },
    );
    if (res.status == 200) {
      await tenantStore.fetchTenants();
      toastService.success("Subdominio cambiado con éxito", "Éxito");
    } else {
      toastService.warning("Error al cambiar el subdominio", "Error");
    }
    newSubdomain.value = "";
  } catch (e: any) {
    if (e.response.data?.message) {
      toastService.error(
        e.response.data?.message,
        "Error al cambiar el subdominio",
      );
    } else {
      toastService.error("Error al cambiar el subdominio", e);
    }
  }
};
const sendCredentials = async () => {
  try {
    const res = await axios.post(
      "/dashboard/tenant/send_credentials/" + tenantId,
    );
    if (res.status == 200) {
      await tenantStore.fetchTenants();
      toastService.success("Credenciales creadas con éxito", "Éxito");
    } else {
      toastService.warning(
        "Error al restablecer y enviar las credenciales de acceso",
        "Error",
      );
    }
    newSubdomain.value = "";
  } catch (e: any) {
    toastService.error(
      "Error al restablecer y enviar las credenciales de acceso",
      e,
    );
  }
};
const getDomains = async () => {
  try {
    const res = await axios.get("/dashboard/domains");
    const data = res.data.data || [];
    if (data?.length > 0 && res.status == 200) {
      domains.value = data;
      forEach(domains.value, (domain: any) => {
        const search = tenant.value?.domain?.domain.search(domain.domain);
        if (search && search > 0) {
          baseDomain.value = domain.domain;
        }
      });
    }
  } catch (e) {
    console.error(e);
  }
};

// Datos de prueba para allPayments
const allPayments: any = ref([
  //   { payment_date: '2025-01-01', amount: 29.99, status: 'paid' },
  //   { payment_date: '2025-02-01', amount: 29.99, status: 'paid' },
  //   { payment_date: '2025-03-01', amount: 29.99, status: 'pending' },
  //   { payment_date: '2025-04-01', amount: 29.99, status: 'paid' },
  //   { payment_date: '2025-05-01', amount: 29.99, status: 'failed' },
  //   { payment_date: '2025-06-01', amount: 29.99, status: 'paid' },
  //   { payment_date: '2025-07-01', amount: 29.99, status: 'pending' },
  //   { payment_date: '2025-08-01', amount: 29.99, status: 'paid' },
  //   { payment_date: '2025-09-01', amount: 29.99, status: 'refunded' },
  //   { payment_date: '2025-10-01', amount: 29.99, status: 'paid' },
]);

const back = () => {
  window.history.back();
};

onMounted(async () => {
  dashboardStore.isLoaded = true;
  // console.log('Tenant ID:', tenantId);
  // console.log('Tenant:', tenant.value);

  if (!tenant.value) {
    await tenantStore.fetchTenants();
  }
  await handleFetchBackups();
  await getDomains();
  await tenantStore.fetchContact(tenant.value.id);
});
</script>

<template>
  <div
    class="mb-5 flex items-center justify-between rounded-lg bg-white p-6 shadow"
  >
    <div>
      <h5 class="mb-4 text-xl font-semibold text-gray-800">Editar Inquilino</h5>
      <p class="text-gray-600">
        Inquilino:
        <a
          :href="tenantLink"
          target="_blank"
          class="font-medium text-gray-900"
          >{{ tenantId }}</a
        >
      </p>
    </div>
    <!-- Componente de confirmación -->
    <ConfirmDialog />

    <SplitButton
      label="Volver"
      icon="pi pi-arrow-left"
      @click="back"
      :model="items"
    />
  </div>

  <div class="mb-2 p-6" v-if="dataTest">
    <ErrorAlertComponent
      title="Inquilino de Pruebas"
      description="Este inquilino no es oficial, solo está disponible para testing."
    />
  </div>

  <div class="mb-2 p-6" v-else>
    <h5 class="mb-4 text-xl font-semibold text-gray-800">Estadísticas</h5>
    <div>
      <template v-if="allPayments.length > 0">
        <div>
          <h2>Estadísticas de Pagos Mensuales</h2>
          <div class="mt-2 flex gap-4">
            <div class="border p-3">
              <strong>Último pago:</strong> {{ lastPayment }}
            </div>
            <div class="border p-3">
              <strong>Promedio Mensual (Último Año):</strong>
              {{ calculateAverageMonthly }}
            </div>
          </div>

          <h2 class="mt-5">Detalle de Pagos Mensuales</h2>
          <DataTable :value="allPayments">
            <Column field="payment_date" header="Fecha de Pago"></Column>
            <Column field="amount" header="Monto"></Column>
            <Column field="status" header="Estado"></Column>
          </DataTable>
        </div>
      </template>
      <template v-else>
        <WarningAlertComponent
          title="No se encontraron pagos."
          description="Este inquilino no tiene pagos asociados."
        />
        <WarningAlertComponent
          v-if="testingPhase"
          title="Fase de Pruebas"
          :description="`Este inquilino está en fase de pruebas por ${testingTime}. Tiempo restante ${remainingTime}`"
        />
      </template>
    </div>
  </div>

  <div class="mb-[10em] px-6 pb-[10em]" v-if="tenant">
    <h5 class="mb-4 text-xl font-semibold text-gray-800">Gestión</h5>
    <Tabs value="0">
      <TabList>
        <Tab value="0">Tenant</Tab>
        <Tab value="1">Responsables</Tab>
        <Tab value="2">Acceso</Tab>
        <Tab value="3">Base de datos</Tab>
        <Tab value="4">Estadísticas</Tab>
        <Tab value="5">Eliminar</Tab>
      </TabList>
      <TabPanels>
        <TabPanel value="0">
          <h1 class="mb-4 text-lg font-semibold text-gray-800">
            Datos del Tenant
          </h1>
          <p class="m-0"><strong>Tenant ID:</strong> {{ tenantId }}</p>
          <p class="m-0">
            <strong>Creado:</strong> {{ humanReadableDate(tenant.created_at) }}
          </p>
          <p class="m-0">
            <strong>Actualizado:</strong>
            {{ humanReadableDate(tenant.updated_at) }}
          </p>
          <p class="m-0">
            <strong>Dominio:</strong>
            <a :href="tenantLink" target="_blank">{{
              tenant.domain?.domain
            }}</a>
          </p>

          <h1 class="mb-4 mt-8 text-lg font-semibold text-gray-800">
            Datos de la compañía
          </h1>
          <ul class="list-disc pl-5">
            <li>
              <strong>NIF:</strong> {{ tenant.tenancy_company.company.nif }}
            </li>
            <li>
              <strong>Dirección:</strong>
              {{ tenant.tenancy_company.company.address }}
            </li>
            <li>
              <strong>País:</strong>
              {{ tenant.tenancy_company.company.country?.name_es }}
            </li>
            <li>
              <strong>Estado:</strong>
              {{ tenant.tenancy_company.company.state?.name }}
            </li>
            <li>
              <strong>Ciudad:</strong>
              {{ tenant.tenancy_company.company.city?.name }}
            </li>
            <li>
              <strong>Código Postal:</strong>
              {{ tenant.tenancy_company.company.zip_code }}
            </li>
            <li>
              <strong>Correo Electrónico:</strong>
              {{ tenant.tenancy_company.company.email }}
            </li>
            <li>
              <strong>Nombre:</strong> {{ tenant.tenancy_company.company.name }}
            </li>
            <li>
              <strong>Teléfono:</strong>
              {{ tenant.tenancy_company.company.phone }}
            </li>
            <li>
              <strong>Estado:</strong>
              {{ tenant.tenancy_company.company.status }}
            </li>
            <li>
              <strong>Sitio Web:</strong>
              {{ tenant.tenancy_company.company.website }}
            </li>
            <li>
              <strong>Creado:</strong>
              {{ humanReadableDate(tenant.tenancy_company.company.created_at) }}
            </li>
            <li>
              <strong>Actualizado:</strong>
              {{ humanReadableDate(tenant.tenancy_company.company.updated_at) }}
            </li>
          </ul>

          <Button
            :label="
              tenant.maintenance_mode?.time
                ? 'Quitar mantenimiento'
                : 'Colocar en mantenimiento'
            "
            class="mt-4"
            :disabled="clickToToggleMaintenance"
            :severity="tenant.maintenance_mode?.time ? 'warn' : 'success'"
            @click="confirm1($event, tenant)"
          />
        </TabPanel>
        <TabPanel value="1">
          <h1 class="mb-4 text-lg font-semibold text-gray-800">
            Datos del Contacto
          </h1>
          <p class="m-0"><strong>Sr. (a):</strong> {{ contact.name }}</p>
          <p class="m-0"><strong>Correo:</strong> {{ contact.email }}</p>
          <p class="m-0"><strong>Teléfono:</strong> {{ contact.phone }}</p>
        </TabPanel>
        <TabPanel value="2">
          <h1 class="mb-4 text-lg font-semibold text-gray-800">
            Acceder al tenant
          </h1>
          <p>
            Utiliza el enlace a continuación para acceder al tenant con
            privilegios de super-administrador. Asegúrate de proceder con
            precaución al realizar cambios en este entorno.
          </p>
          <Button
            label="Acceder al Tenant"
            class="mt-4"
            @click="accessTenant"
          />
        </TabPanel>
        <TabPanel value="3">
          <h1 class="mb-4 text-lg font-semibold text-gray-800">
            Base de datos
          </h1>
          <p class="mb-8">
            Nombre de la base de datos:
            <code>{{ tenant.tenancy_db_name }}</code>
          </p>
          <Button
            label="Hacer Respaldo"
            icon="pi pi-save"
            class="p-button-success"
            @click="handleBackup"
          />
          <Button
            label="Cerrar Conexión"
            icon="pi pi-times"
            class="p-button-info ml-2"
            @click="handleCloseConnection"
          />

          <div class="flex flex-col gap-4" v-if="backups.length > 0">
            <h1 class="mb-4 mt-8 text-lg font-semibold text-gray-800">
              Gestionar Respaldo
            </h1>
            <DataTable :value="backups" responsiveLayout="scroll">
              <Column field="diff" header="Hace"></Column>
              <Column field="date" header="Fecha"></Column>
              <Column field="file_size" header="Tamaño"></Column>
              <Column header="Acciones">
                <template #body="slotProps">
                  <div class="flex gap-2">
                    <Button
                      icon="pi pi-download"
                      v-tooltip="'Descargar el respaldo'"
                      class="p-button-rounded p-button-info p-button-sm"
                      @click="handleDownload(slotProps.data.id)"
                    />
                    <Button
                      icon="pi pi-refresh"
                      v-tooltip.top="'Restaurar el respaldo'"
                      class="p-button-rounded p-button-warning p-button-sm"
                      @click="confirm2($event, slotProps.data.id)"
                    />
                    <Button
                      icon="pi pi-trash"
                      v-tooltip.top="'Eliminar el respaldo'"
                      class="p-button-rounded p-button-danger p-button-sm"
                      @click="confirm3($event, slotProps.data.id)"
                    />
                  </div>
                </template>
              </Column>
            </DataTable>
          </div>
          <div class="mt-4" v-else>
            <WarningAlertComponent
              title="No respaldos"
              description="No hay respaldos creados de esta empresa."
            />
          </div>
        </TabPanel>
        <TabPanel value="4">
          <h1 class="mb-4 text-lg font-semibold text-gray-800">
            Estadísticas del Tenant
          </h1>
          <ul class="list-disc pl-5">
            <li>
              <strong>Total de Productos:</strong>
              {{ tenant.statistics?.products || 0 }}
            </li>
            <li>
              <strong>Total de Imágenes Subidas:</strong>
              {{ tenant.statistics?.images || 0 }}
            </li>
            <li>
              <strong>Total de Menús:</strong>
              {{ tenant.statistics?.menus || 0 }}
            </li>
            <li>
              <strong>Total de Ofertas:</strong>
              {{ tenant.statistics?.offers || 0 }}
            </li>
            <li>
              <strong>Total de Transacciones:</strong>
              {{ tenant.statistics?.transactions || 0 }}
            </li>
            <li>
              <strong>Total de Sucursales:</strong>
              {{ tenant.statistics?.branches || 0 }}
            </li>
            <li>
              <strong>Total de Usuarios:</strong>
              {{ tenant.statistics?.users || 0 }}
            </li>
            <li>
              <strong>Total de Reservas:</strong>
              {{ tenant.statistics?.reservations || 0 }}
            </li>
          </ul>
        </TabPanel>
        <TabPanel value="5">
          <div class="mb-5 border-l-4 border-red-500 bg-red-50 p-4">
            <div class="mb-3 flex items-center">
              <i
                class="pi pi-exclamation-triangle mr-2 text-xl text-red-500"
              ></i>
              <h2 class="text-lg font-semibold text-red-700">
                Advertencia: Acción irreversible
              </h2>
            </div>
            <div class="space-y-3 text-gray-700">
              <p>
                Estás a punto de <strong>eliminar permanentemente</strong> el
                inquilino
                <strong>{{ tenant?.tenancy_company?.company?.name }}</strong
                >.
              </p>

              <p>Esta acción tendrá las siguientes consecuencias:</p>

              <ul class="ml-5 list-disc space-y-1">
                <li>
                  Todos los datos asociados serán eliminados definitivamente
                </li>
                <li>No habrá posibilidad de recuperar la información</li>
                <li>
                  La operación no se puede deshacer bajo ninguna circunstancia
                </li>
              </ul>

              <p>Antes de continuar, te recomendamos:</p>

              <ul class="ml-5 list-disc space-y-1">
                <li>
                  Realizar una copia de seguridad de la información importante
                </li>
                <li>Verificar que no necesitas conservar ningún dato</li>
                <li>
                  Consultar con los responsables correspondientes si tienes
                  dudas
                </li>
              </ul>
            </div>
          </div>

          <Button
            @click="confirmDelete($event)"
            label="Eliminar"
            severity="danger"
            class="mt-4"
            icon="pi pi-trash"
            outlined
          ></Button>
        </TabPanel>
      </TabPanels>
    </Tabs>
  </div>

  <Dialog
    ref="modalChangeSubdomain"
    v-model:visible="modalVisible"
    modal
    header="Cambiar Subdominio"
    :style="{ width: '30rem' }"
  >
    <div class="mb-3 flex flex-col gap-3">
      <label for="currentSubdomain" class="font-semibold"
        >Subdominio Actual</label
      >
      <InputText id="currentSubdomain" :value="currentSubdomain" disabled />
    </div>
    <div class="mb-5 flex flex-col gap-3">
      <label for="newSubdomain" class="font-semibold">Nuevo Subdominio</label>
      <InputText
        id="newSubdomain"
        v-model="newSubdomain"
        class="flex-auto"
        autocomplete="off"
      />
      <Select
        id="baseDomain"
        v-model="baseDomain"
        :options="domains"
        optionLabel="domain"
        optionValue="domain"
        class="flex-auto"
        autocomplete="off"
      />
      <small v-if="newSubdomain" id="newSubdomain-help"
        >El nuevo dominio completo será:
        <code>{{ newSubdomain }}.{{ baseDomain }}</code></small
      >
    </div>
    <div class="mb-5 flex flex-col gap-3">
      <label
        for="two_factor_code"
        class="required block text-sm font-medium text-gray-700"
        >Código de doble factor (2FA)</label
      >
      <InputText id="two_factor_code" v-model="code2fa" class="mt-1 w-full" />
    </div>
    <div class="flex justify-end gap-2">
      <Button
        type="button"
        label="Cancelar"
        severity="secondary"
        @click="closeModal"
      ></Button>
      <Button
        type="button"
        label="Guardar"
        @click="confirmChange"
        :disabled="!newSubdomain || newSubdomain === currentSubdomain"
      ></Button>
    </div>
  </Dialog>

  <!-- Diálogo de doble factor para eliminación -->
  <Dialog
    v-model:visible="showSecurityDialog"
    :modal="true"
    :closable="true"
    :style="{ width: '500px' }"
  >
    <template #header>
      <h3 class="text-lg font-medium">Verificación de seguridad</h3>
    </template>
    <div class="flex flex-col gap-4" v-if="enable_f2a">
      <p class="text-sm text-gray-700">
        Para eliminar el inquilino
        <strong>{{ tenant?.tenancy_company?.company?.name }}</strong
        >, por favor, ingrese el código de verificación:
      </p>
      <div>
        <label
          for="two_factor_code"
          class="required block text-sm font-medium text-gray-700"
          >Código de doble factor (2FA)</label
        >
        <InputText
          id="two_factor_code"
          v-model="securityForm.two_factor_code"
          :class="{ 'p-invalid': securityErrors.two_factor_code }"
          :disabled="securityFormBeingSent"
          class="mt-1 w-full"
        />
        <small class="p-error block" v-if="securityErrors.two_factor_code">{{
          securityErrors.two_factor_code
        }}</small>
      </div>
      <div class="flex justify-end gap-2">
        <Button
          label="Cancelar"
          severity="secondary"
          @click="showSecurityDialog = false"
          type="button"
        />
        <Button
          label="Eliminar inquilino"
          severity="danger"
          :disabled="securityFormBeingSent"
          @click="validateSecurityAndDelete"
        />
      </div>
    </div>
    <div class="flex flex-col gap-4" v-else>
      <WarningAlertComponent
        description="Debe activar la verificación de doble factor en su perfil"
        title="Alerta:"
      />
    </div>
  </Dialog>
</template>
