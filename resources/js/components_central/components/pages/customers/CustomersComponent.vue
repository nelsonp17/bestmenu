<script setup lang="ts">
import { ref, onMounted, onUnmounted, computed } from "vue";
import DataTable from "primevue/datatable";
import Column from "primevue/column";
import Tag from "primevue/tag";
import ConfirmDialog from "primevue/confirmdialog";
import InputText from "primevue/inputtext";
import Button from "primevue/button";
import { useToastService } from "@/components_central/services/useToastService";
import { useDashboardStore } from "@/stores/central/dashboard";
import { useCentralCustomerStore } from "@/stores/central/customers";
import WarningAlertComponent from "../../alerts/WarningAlertComponent.vue";

// Stores
const dashboardStore = useDashboardStore();
const customerStore = useCentralCustomerStore();
const toastService = useToastService();

// Estado local
const isLoaded = ref(false);
const selectedCustomers = ref([]);
const searchNif = ref("");
const isSearching = ref(false);

// Variables de paginación
const currentPage = ref(1);
const rowsPerPage = ref(20);
const totalRecords = ref(0);

// Computed properties del store
const customers = computed(() => customerStore.lists);
const mobileCustomers = computed(() => customerStore.mobileUsersCount);
const webCustomers = computed(() => customerStore.webUsersCount);

// Función para formatear fechas
const formatDate = (dateString?: string) => {
  if (!dateString) return "Sin fecha";
  const date = new Date(dateString);
  return date.toLocaleDateString("es-ES", {
    year: "numeric",
    month: "short",
    day: "numeric",
    hour: "2-digit",
    minute: "2-digit",
  });
};

// Cargar los clientes desde GraphQL con paginación
const fetchCustomers = async (page = 1, perPage = 20) => {
  isLoaded.value = false;
  try {
    await customerStore.fetchUserCustomersGraphql({
      first: perPage,
      page: page,
    });

    // Actualizar variables de paginación
    currentPage.value = customerStore.page?.currentPage || 1;
    totalRecords.value = customerStore.page?.total || 0;
    rowsPerPage.value = customerStore.page?.perPage || 20;

    if (customers.value.length > 0) {
      toastService.success(
        `${customers.value.length} clientes cargados (página ${currentPage.value} de ${customerStore.page?.lastPage || 1})`,
      );
    } else {
      toastService.info("No se encontraron clientes registrados");
    }
  } catch (error) {
    console.error("Error al cargar clientes:", error);
    toastService.error("No se pudieron cargar los clientes", "Error");
  } finally {
    isLoaded.value = true;
  }
};

// Manejar cambio de página
const onPageChange = async (event: any) => {
  const newPage = event.page + 1; // PrimeVue usa base 0, GraphQL usa base 1
  await fetchCustomers(newPage, event.rows);
};

// Buscar por NIF
const searchByNif = async () => {
  if (!searchNif.value.trim()) {
    // Si el campo está vacío, cargar todos los clientes
    await fetchCustomers(1, rowsPerPage.value);
    return;
  }

  isSearching.value = true;
  try {
    const results = await customerStore.searchByNif(searchNif.value.trim());

    if (results.length > 0) {
      toastService.success(`Cliente encontrado con NIF: ${searchNif.value}`);
      // Actualizar variables de paginación para búsqueda
      currentPage.value = 1;
      totalRecords.value = results.length;
    } else {
      toastService.warning(`No se encontró ningún cliente con NIF: ${searchNif.value}`);
      totalRecords.value = 0;
    }
  } catch (error) {
    console.error("Error al buscar por NIF:", error);
    toastService.error("Error al buscar el cliente");
  } finally {
    isSearching.value = false;
  }
};

// Limpiar búsqueda
const clearSearch = async () => {
  searchNif.value = "";
  await fetchCustomers(1, rowsPerPage.value);
};

onMounted(async () => {
  dashboardStore.isLoaded = false;
  await fetchCustomers(1, rowsPerPage.value);
  dashboardStore.isLoaded = true;
});

onUnmounted(() => {
  dashboardStore.isLoaded = false;
});
</script>

<template>
  <div class="px-4 pb-10 pt-4">
    <!-- Componente de confirmación -->
    <ConfirmDialog />

    <div class="mb-4 flex items-center justify-between">
      <div class="flex items-center gap-5">
        <h2 class="text-xl font-bold">Gestión de Clientes</h2>

        <!-- Información total de clientes -->
        <div class="flex items-center gap-2">
          <span
            class="rounded bg-blue-100 px-2.5 py-0.5 text-sm font-medium text-blue-800"
          >
            Total: {{ totalRecords.toLocaleString() }}
          </span>
          <span
            v-if="totalRecords > 0"
            class="rounded bg-green-100 px-2.5 py-0.5 text-sm font-medium text-green-800"
          >
            Web: {{ webCustomers }}
          </span>
          <span
            v-if="totalRecords > 0"
            class="rounded bg-purple-100 px-2.5 py-0.5 text-sm font-medium text-purple-800"
          >
            Móvil: {{ mobileCustomers }}
          </span>
          <span
            v-if="totalRecords > 0 && customerStore.page"
            class="rounded bg-gray-100 px-2.5 py-0.5 text-sm font-medium text-gray-800"
          >
            Página {{ customerStore.page.currentPage }} de {{ customerStore.page.lastPage }}
          </span>
        </div>
      </div>

      <!-- Futuro botón para agregar clientes (deshabilitado por ahora) -->
      <!-- <Button label="Registrar cliente" icon="pi pi-plus" class="p-button-success" @click="openModal" /> -->
    </div>

    <!-- Buscador por NIF -->
    <div class="mb-4 flex items-center gap-2">
      <div class="flex-1 max-w-md">
        <label for="searchNif" class="block text-sm font-medium text-gray-700 mb-1">
          Buscar por NIF:
        </label>
        <div class="flex gap-2">
          <InputText
            id="searchNif"
            v-model="searchNif"
            placeholder="Ingrese el NIF del cliente..."
            class="flex-1"
            :disabled="isSearching"
            @keyup.enter="searchByNif"
          />
          <Button
            label="Buscar"
            icon="pi pi-search"
            :loading="isSearching"
            @click="searchByNif"
            class="p-button-primary"
          />
          <Button
            v-if="searchNif"
            label="Limpiar"
            icon="pi pi-times"
            @click="clearSearch"
            class="p-button-secondary"
          />
        </div>
      </div>
    </div>

    <!-- Información de paginación -->
    <div v-if="totalRecords > 1000" class="mb-4 p-3 bg-blue-50 border border-blue-200 rounded-lg">
      <div class="flex items-center gap-2">
        <i class="pi pi-info-circle text-blue-600"></i>
        <span class="text-sm text-blue-800">
          Se encontraron {{ totalRecords.toLocaleString() }} clientes. Usa la paginación para navegar por todos los registros.
          Puedes cambiar el número de registros por página usando el selector.
        </span>
      </div>
    </div>

    <WarningAlertComponent
      v-if="totalRecords === 0"
      description="No hay clientes registrados."
      title="Aviso:"
    />

    <DataTable
      v-else
      :value="customers"
      v-model:selection="selectedCustomers"
      dataKey="id"
      class="p-datatable-sm"
      :paginator="true"
      :rows="rowsPerPage"
      :rowsPerPageOptions="[10, 20, 50, 100]"
      :totalRecords="totalRecords"
      :lazy="true"
      :loading="!isLoaded"
      currentPageReportTemplate="Mostrando {first} a {last} de {totalRecords} clientes"
      paginatorTemplate="RowsPerPageDropdown FirstPageLink PrevPageLink PageLinks NextPageLink LastPageLink CurrentPageReport"
      @page="onPageChange"
    >
      <Column selectionMode="multiple" headerStyle="width: 3rem"></Column>
      <Column field="name" header="Nombre">
        <template #body="slotProps">
          <div class="flex items-center">
            <div>
              <div class="font-medium">{{ slotProps.data.name }}</div>
              <div class="text-sm text-gray-500">
                {{ slotProps.data.email }}
              </div>
            </div>
          </div>
        </template>
      </Column>
      <Column field="nif" header="NIF/DNI" />
      <Column field="phone" header="Teléfono">
        <template #body="slotProps">
          <span v-if="slotProps.data.phone">
            {{
              slotProps.data.country_code
                ? `${slotProps.data.country_code}`
                : ""
            }}
            {{ slotProps.data.phone }}
          </span>
          <span v-else class="text-gray-400">Sin teléfono</span>
        </template>
      </Column>
              <Column field="address" header="Dirección">
          <template #body="slotProps">
            <div v-if="slotProps.data.address">
              <div class="font-medium">{{ slotProps.data.address }}</div>
              <div class="text-sm text-gray-500">
                {{ slotProps.data.city?.name }}{{ slotProps.data.country?.name_es ? `, ${slotProps.data.country.name_es}` : '' }}
              </div>
              <div class="text-sm text-gray-500">
                CP: {{ slotProps.data.zip_code }}
              </div>
            </div>
            <span v-else class="text-gray-400">Sin dirección</span>
          </template>
        </Column>
      <Column field="created_at" header="Fecha registro">
        <template #body="slotProps">
          {{ formatDate(slotProps.data.created_at) }}
        </template>
      </Column>
      <Column field="is_mobile" header="Tipo">
        <template #body="slotProps">
          <Tag v-if="slotProps.data.is_mobile" value="Móvil" severity="info" />
          <Tag v-else value="Web" severity="success" />
        </template>
      </Column>
      <!-- Futuras acciones (deshabilitadas por ahora) -->
      <!-- <Column field="actions" header="Acciones">
                <template #body="slotProps">
                    <div class="flex gap-2">
                        <Button icon="pi pi-eye" severity="info" class="p-button-rounded p-button-sm"
                            @click="viewCustomer(slotProps.data)" />
                        <Button icon="pi pi-pencil" severity="warning" class="p-button-rounded p-button-sm"
                            @click="editCustomer(slotProps.data)" />
                        <Button icon="pi pi-trash" severity="danger" class="p-button-rounded p-button-sm"
                            @click="confirmDeleteCustomer(slotProps.data)" />
                    </div>
                </template>
            </Column> -->
    </DataTable>
  </div>
</template>
