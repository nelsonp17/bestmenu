<template>
  <div class="p-6">
    <!-- Header -->
    <div class="flex justify-between items-center mb-6">
      <div>
        <h1 class="text-2xl font-bold text-gray-900">Gestión de Suscripciones</h1>
        <p class="text-gray-600 mt-1">Administra las suscripciones de las compañías</p>
      </div>
    </div>

    <!-- Filtros -->
    <div class="bg-white rounded-lg shadow-sm border p-4 mb-6">
      <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Buscar Compañía</label>
          <InputText
            v-model="filters.company"
            placeholder="Nombre de la compañía..."
            class="w-full"
          />
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Estado</label>
          <Dropdown
            v-model="filters.status"
            :options="statusOptions"
            optionLabel="label"
            optionValue="value"
            placeholder="Todos los estados"
            class="w-full"
          />
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Plan</label>
          <Dropdown
            v-model="filters.plan"
            :options="planOptions"
            optionLabel="label"
            optionValue="value"
            placeholder="Todos los planes"
            class="w-full"
          />
        </div>
        <div class="flex items-end">
          <Button
            @click="clearFilters"
            class="w-full bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-md transition-colors"
            label="Limpiar Filtros"
          />
        </div>
      </div>
    </div>

    <!-- Tabla de Suscripciones -->
    <div class="bg-white rounded-lg shadow-sm border overflow-hidden">
      <DataTable
        :value="displayedSubscriptions"
        :paginator="true"
        :rows="itemsPerPage"
        :totalRecords="totalRecords"
        :lazy="true"
        :rowsPerPageOptions="[10, 20, 50]"
        :loading="loading"
        paginatorTemplate="FirstPageLink PrevPageLink PageLinks NextPageLink LastPageLink CurrentPageReport RowsPerPageDropdown"
        currentPageReportTemplate="Mostrando {first} a {last} de {totalRecords} resultados"
        class="p-datatable-sm"
        @page="onPageChange"
        @sort="onSort"
      >
          <Column field="name" header="Compañía" sortable>
              <template #body="{ data }">
                  <div class="flex items-center">
                      <div class="ml-4">
                          <div class="text-sm font-medium text-gray-900">
                              {{ data.name }}
                          </div>
                          <div class="text-sm text-gray-500">
                              NIF: {{ data.nif }}
                          </div>
                      </div>
                  </div>
              </template>
          </Column>

          <Column field="subscriptions[0].plan" header="Plan" sortable>
              <template #body="{ data }">
                  <span
                      class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium"
                      :class="{
                          'bg-blue-100 text-blue-800': data.subscriptions[0]?.plan?.toLowerCase() === 'demo',
                          'bg-indigo-100 text-indigo-800': data.subscriptions[0]?.plan?.toLowerCase() === 'premium',
                          'bg-gray-100 text-gray-800': !data.subscriptions[0]?.plan
                      }"
                  >
                      {{ data.subscriptions[0]?.plan || 'Sin plan definido' }}
                  </span>
              </template>
          </Column>

          <Column field="subscriptions[0].status" header="Estado" sortable>
              <template #body="{ data }">
                  <span
                      :class="getStatusClasses(data.subscriptions[0]?.status)"
                      class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium"
                  >
                      {{ getStatusLabel(data.subscriptions[0]?.status) }}
                  </span>
              </template>
          </Column>

          <Column field="subscriptions[0].starts_at" header="Fecha Inicio" sortable>
              <template #body="{ data }">
                  {{ formatDate(data.subscriptions[0]?.starts_at) }}
                  <!-- {{ data.subscriptions[0].data?.planDetails?.finalTotal }} -->
              </template>
          </Column>

          <!-- <Column field="subscriptions[0].ends_at" header="Fecha Fin" sortable>
              <template #body="{ data }">
                  {{ formatDate(data.subscriptions[0]?.ends_at) }}
              </template>
          </Column> -->

          <Column field="subscriptions[0].data?.planDetails?.finalTotal" header="Precio" sortable>
              <template #body="{ data }">
                  <span v-if="data.subscriptions[0].data?.planDetails?.finalTotal" class="text-sm font-medium text-gray-900">
                      {{ formatCurrency(data.subscriptions[0].data?.planDetails?.finalTotal) }}
                  </span>
                  <span v-else class="text-sm text-gray-500">
                      N/A
                  </span>
              </template>
          </Column>

          <Column field="subscriptions[0].is_trial" header="Tipo" sortable>
              <template #body="{ data }">
                  <span
                      v-if="data.subscriptions[0]?.is_trial"
                      class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800"
                  >
                      Prueba
                  </span>
                  <span
                      v-else-if="data.subscriptions[0]?.is_demo"
                      class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800"
                  >
                      Demo
                  </span>
                  <span
                      v-else
                      class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800"
                  >
                      Estándar
                  </span>
              </template>
          </Column>

          <Column header="Acciones" :exportable="false" style="min-width:8rem">
              <template #body="{ data }">
                  <Button
                      @click="showContextMenu($event, data)"
                      icon="pi pi-ellipsis-v"
                      class="p-button-text p-button-rounded"
                  />
              </template>
          </Column>
      </DataTable>
    </div>

    <!-- Menú Contextual -->
    <Menu
      ref="contextMenu"
      :model="contextMenuItems"
      :popup="true"
    />
  </div>
</template>

<script setup lang="ts">
import { computed, onMounted, ref, watch } from "vue";
import DataTable from "primevue/datatable";
import Column from "primevue/column";
import Button from "primevue/button";
import InputText from "primevue/inputtext";
import Dropdown from "primevue/dropdown";
import Menu from "primevue/menu";
import { useDashboardStore } from "@/stores/central/dashboard";
import { useSubscriptionStore } from "@/stores/central/subscription";
import { useAuthStore } from "@/stores/central/auth";
import axios from "axios";


const dashboardStore = useDashboardStore();
const subscriptionStore = useSubscriptionStore();
const authStore = useAuthStore();
// Types
interface Company {
  id: string;
  name: string;
  email: string;
  logo?: string;
}

interface Plan {
  id: string;
  name: string;
  price: number;
}

interface Subscription {
  id: string;
  company: Company;
  plan: Plan;
  status: string;
  start_date: string;
  end_date: string;
  price: number;
}

interface Filters {
  company: string;
  status: string;
  plan: string;
}

// Reactive data
const plans = ref<Plan[]>([]);
const loading = ref(false);
const contextMenu = ref();
const selectedSubscription = ref<Subscription | null>(null);

// Paginación
const currentPage = ref(1);
const itemsPerPage = ref(10);
const totalRecords = ref(0);
const orderColumn = ref('id');
const orderType = ref('desc');
const service_id = ref<string | null>(null);

const filters = ref<Filters>({
  company: '',
  status: '',
  plan: ''
});

// Constants - movido arriba como ref reactivo

const availableStatuses = [
  { value: 'active', label: 'Activo', icon: 'pi pi-check-circle' },
  { value: 'suspended', label: 'Suspendido', icon: 'pi pi-pause-circle' },
  { value: 'trialing', label: 'En Prueba', icon: 'pi pi-clock' },
  { value: 'demo', label: 'Demo', icon: 'pi pi-exclamation-circle' },
];

// Computed properties
const paginationParams = computed(() => ({
  paginate: 1,
  page: currentPage.value,
  per_page: itemsPerPage.value,
  order_column: orderColumn.value,
  order_type: orderType.value,
  // Filtros
  // company_search: filters.value.company || undefined,
  // status: filters.value.status || undefined,
  // plan: filters.value.plan || undefined
}));

// Computed para obtener las suscripciones del store
const displayedSubscriptions = computed(() => {
  return subscriptionStore.subscriptions || [];
});

const statusOptions = computed(() => [
  { value: '', label: 'Todos los estados' },
  ...availableStatuses
]);

const planOptions = computed(() => [
  { value: '', label: 'Todos los planes' },
  ...plans.value.map(plan => ({ value: plan.id.toString(), label: plan.name }))
]);


// En tu sección <script setup>
const contextMenuItems = computed(() => {
  if (!selectedSubscription.value) {
    return [];
  }

  // Obtenemos la suscripción seleccionada para usarla en los comandos
  const subscription = selectedSubscription.value;

  return [
    {
      label: 'Cambiar Estado',
      items: [
        // {
        //   label: 'Editar',
        //   icon: 'pi pi-pencil',
        //   // Llama a la nueva función de editar y le pasa el objeto de suscripción
        //   // command: () => editSubscription(subscription)
        // },
        // {
        //   label: 'Ver Detalles',
        //   icon: 'pi pi-eye',
        //   // Ejemplo de otra función, podrías abrir un modal de detalles
        //   command: () => {
        //     // El nombre de la suscripción está en subscription.plan.name según la definición del tipo
        //     console.log('Viendo detalles de:', subscription?.plan?.name);
        //     // Aquí iría la lógica para mostrar los detalles, por ejemplo abrir un modal
        //   }
        // },
        // {
        //   separator: true
        // },
        ...availableStatuses.map(status => ({
          label: `Cambiar a ${status.label}`,
          icon: status.icon,
          command: () => changeStatus(subscription, status.value)
        })),
        // {
        //   separator: true
        // },
        // {
        //   label: 'Eliminar',
        //   icon: 'pi pi-trash',
        //   class: 'p-menuitem-danger',
        //   // Llama a la nueva función de eliminar
        //   // command: () => deleteSubscription(subscription)
        // }
      ]
    }
  ];
});

// Confirm dialog
const formatCurrency = (value:any) => {
    if (value === null || value === undefined) return 'N/A';
    return new Intl.NumberFormat('es-ES', {
        style: 'currency',
        currency: 'EUR', // o la moneda que utilices
        minimumFractionDigits: 2
    }).format(value);
};

// Methods
const loadData = async () => {
  loading.value = true;
  try {
    await Promise.all([
      loadSubscriptions(),
      //loadPlans()
    ]);
  } catch (error) {
    console.error('Error cargando datos:', error);
  } finally {
    loading.value = false;
  }
};

const loadSubscriptions = async () => {
  try {
    const response = await subscriptionStore.fetchAllSubscriptions(paginationParams.value);

    // Actualizar metadatos de paginación si la respuesta los incluye
    const meta = (response as any)?.data?.meta;
    const data = (response as any)?.data?.data;
    const meta2 = (response as any)?.data;

    if (meta) {
      totalRecords.value = meta.total;
      currentPage.value = meta.current_page;
      itemsPerPage.value = meta.per_page;
    } else if(meta2){
      // Si no hay meta pero sí data, usar longitud como aproximación
      totalRecords.value = meta2.total;
      currentPage.value = meta2.current_page
      itemsPerPage.value = meta2.per_page;
    }else if (data) {
      // Si no hay meta pero sí data, usar longitud como aproximación
      totalRecords.value = data.total;
    }
  } catch (error) {
    console.error('Error cargando suscripciones:', error);
  }
};

// const loadPlans = async () => {
//   // Simular datos de planes
//   plans.value = [
//     { id: "1", name: 'Premium', price: 99.99 },
//     { id: "2", name: 'Básico', price: 49.99 },
//     { id: "3", name: 'Enterprise', price: 199.99 }
//   ];
// };

const showContextMenu = (event: Event, subscription: Subscription) => {
  selectedSubscription.value = subscription;
  contextMenu.value.toggle(event);
};

const changeStatus = (subscription: Subscription, newStatus: string) => {
  confirmStatusChange(subscription, newStatus);
};

const loadServiceId = async () => {
  try {
    const ser = await axios.get("/dashboard/services");
    const service = ser?.data?.data?.services?.find(
      (service: any) => service.name == "Gestión de restaurantes"
    );
    service_id.value = service?.id;
  } catch (error) {
    console.error("Error loading service_id:", error);
  }

  console.log("termino")
};

const confirmStatusChange = async (subscription: Subscription, newStatus: string) => {
  loading.value = true;
  if(!service_id.value) {
    await loadServiceId();
  }
  console.log("service_id.value", service_id.value)
  try {
    console.log("newStatus", newStatus)
    console.log("subscription", subscription)
    // Usar las acciones del store según el nuevo estado

    let res = null
    if (newStatus === 'suspended') {
      res = await subscriptionStore.suspendSubscription({
        company_id: subscription.id,
        service_id: service_id.value,
        user_id: authStore.authInfo?.id,
      });
    } else if (newStatus === 'active') {
      res = await subscriptionStore.reactivateSubscription({
        company_id: subscription.id,
        service_id: service_id.value,
        user_id: authStore.authInfo?.id,
      });
    } else if(newStatus == 'trialing'){
      res = await subscriptionStore.createTrialSubscription({
        company_id: subscription.id,
        service_id: service_id.value,
        interval_days: 30,
        user_id: authStore.authInfo?.id,
      });
    } else if(newStatus == 'demo'){
      res = await subscriptionStore.createDemoSubscription({
        company_id: subscription.id,
        service_id: service_id.value,
        user_id: authStore.authInfo?.id,
      });
    }


    // Recargar los datos después del cambio
    await loadSubscriptions();
  } catch (error) {
    console.error('Error cambiando estado:', error);
  } finally {
    loading.value = false;
  }
};

const clearFilters = () => {
  filters.value = {
    company: '',
    status: '',
    plan: ''
  };
  // Recargar datos después de limpiar filtros
  loadSubscriptions();
};

// Función para manejar cambios de página
const onPageChange = (event: any) => {
  currentPage.value = event.page + 1; // PrimeVue usa base 0
  itemsPerPage.value = event.rows;
  loadSubscriptions();
};

// Función para manejar ordenamiento
const onSort = (event: any) => {
  orderColumn.value = event.sortField || 'id';
  orderType.value = event.sortOrder === 1 ? 'asc' : 'desc';
  loadSubscriptions();
};

const getStatusLabel = (status: string): string => {
  const statusMap: Record<string, string> = {
    active: 'Activo',
    suspended: 'Suspendido',
    trialing: 'En Prueba',
    demo: 'Demo'
  };
  return statusMap[status] || status;
};

const getStatusClasses = (status: string): string => {
  const classes: Record<string, string> = {
    active: 'bg-green-100 text-green-800',
    suspended: 'bg-yellow-100 text-yellow-800',
    trialing: 'bg-blue-100 text-blue-800',
    demo: 'bg-orange-100 text-orange-800',
    cancelled: 'bg-red-100 text-red-800',
    unpaid: 'bg-gray-100 text-gray-800'
  };
  return classes[status] || 'bg-gray-100 text-gray-800';
};

const formatDate = (dateString: string): string => {
  if (!dateString) return '-';
  return new Date(dateString).toLocaleDateString('es-ES');
};

// Watch para recargar cuando cambien los filtros
watch(
  () => [filters.value.company, filters.value.status, filters.value.plan],
  () => {
    // Reset página al filtrar
    currentPage.value = 1;
    loadSubscriptions();
  },
  { deep: true }
);

// Lifecycle
onMounted(() => {
  loadData();
  loadServiceId();
  dashboardStore.isLoaded = true;
});
</script>

<style scoped>
/* Estilos adicionales si son necesarios */
</style>
