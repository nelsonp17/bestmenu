<template>
    <div>
        <div v-if="loading" class="flex justify-center items-center h-[300px]">
            <i class="pi pi-spin pi-spinner text-3xl"></i>
        </div>

        <div v-else-if="service">
            <!-- Cabecera con nombre y estado -->
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h3 class="text-lg font-medium">{{ service.name }}</h3>
                    <p class="text-gray-600 mt-1">{{ service.description }}</p>
                </div>
                <div class="flex items-center gap-3">
                    <Tag :severity="!service.deleted_at ? 'success' : 'warning'"
                        :value="!service.deleted_at ? 'Activo' : 'Inactivo'" />
                    <Button icon="pi pi-arrow-left" label="Volver" class="p-button-outlined" @click="goBack" />
                </div>
            </div>

            <!-- Tarjetas con información -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
                <!-- Tarjeta de información general -->
                <Card class="h-full">
                    <template #title>
                        <div class="flex items-center gap-2">
                            <i class="pi pi-info-circle text-primary"></i>
                            <span>Información General</span>
                        </div>
                    </template>
                    <template #content>
                        <div class="flex flex-col gap-3">
                            <div>
                                <span class="font-semibold block text-sm text-gray-500 mb-1">ID</span>
                                <span>{{ service.id }}</span>
                            </div>
                            <div>
                                <span class="font-semibold block text-sm text-gray-500 mb-1">Ciclo de facturación</span>
                                <span v-if="Array.isArray(service.billing_cycle) && service.billing_cycle.length > 0">
                                    {{ formatBillingCycles(service.billing_cycle) }}
                                </span>
                                <span v-else-if="typeof service.billing_cycle === 'string' && service.billing_cycle">
                                    {{ formatBillingCycles([service.billing_cycle]) }} <!-- Para compatibilidad con datos antiguos -->
                                </span>
                                <span v-else>
                                    N/A
                                </span>
                            </div>
                            <div>
                                <span class="font-semibold block text-sm text-gray-500 mb-1">¿Permite periodo de
                                    prueba?</span>
                                <Tag :severity="!service.trial_period ? 'danger' : 'success'"
                                    :value="service.trial_period ? 'Sí' : 'No'" />
                            </div>
                            <div v-if="service.trial_period">
                                <span class="font-semibold block text-sm text-gray-500 mb-1">Duración del periodo de
                                    prueba</span>
                                <span>{{ service.trial_duration }} días</span>
                            </div>
                            <div>
                                <span class="font-semibold block text-sm text-gray-500 mb-1">¿Es instancia de prueba?</span>
                                <Tag :severity="!service.is_test_instance ? 'danger' : 'success'"
                                    :value="service.is_test_instance ? 'Sí' : 'No'" />
                            </div>
                        </div>
                    </template>
                </Card>

                <!-- Añadir después de la primera tarjeta -->
                <Card class="h-full">
                    <template #title>
                        <div class="flex items-center gap-2">
                            <i class="pi pi-list text-primary"></i>
                            <span>Planes de Precios</span>
                        </div>
                    </template>
                    <template #content>
                        <div v-if="service.plan" class="p-4 border rounded-lg bg-gray-50 overflow-auto">
                            <pre class="text-sm">{{ JSON.stringify(service.plan, null, 2) }}</pre>
                        </div>
                        <div v-else class="p-4 text-gray-500 italic">
                            No hay planes de precios definidos para este servicio.
                        </div>
                    </template>
                </Card>

                <!-- Tarjeta de configuración específica según tipo de servicio -->
                <!-- <Card class="h-full" v-if="service.type !== 'restaurant_management'">
                    <template #title>
                        <div class="flex items-center gap-2">
                            <i class="pi pi-cog text-primary"></i>
                            <span>Configuración Específica</span>
                        </div>
                    </template>
                    <template #content>
                        <div v-if="service.type === 'backup_service'" class="flex flex-col gap-3">
                            <div>
                                <span class="font-semibold block text-sm text-gray-500">Frecuencia de respaldo</span>
                                <span>{{ getBackupFrequencyName(service.backup_frequency) }}</span>
                            </div>
                            <div>
                                <span class="font-semibold block text-sm text-gray-500">Cantidad de respaldos</span>
                                <span>{{ service.backup_quantity }}</span>
                            </div>
                        </div>
                        <div v-if="service.type === 'extra_users'" class="flex flex-col gap-3">
                            <div>
                                <span class="font-semibold block text-sm text-gray-500">Cantidad de usuarios</span>
                                <span>{{ service.user_quantity }}</span>
                            </div>
                            <div>
                                <span class="font-semibold block text-sm text-gray-500">Precio por usuario</span>
                                <span>{{ formatCurrency(service.price_per_user) }}</span>
                            </div>
                        </div>
                        <div v-if="service.type === 'google_reservations'" class="flex flex-col gap-3">
                            <div>
                                <span class="font-semibold block text-sm text-gray-500">Tarifa por reserva</span>
                                <span>{{ formatCurrency(service.reservation_fee) }}</span>
                            </div>
                        </div>
                    </template>
                </Card> -->
            </div>

            <!-- Pestañas con documentación y términos -->
            <Card>
                <template #title>
                    <div class="flex items-center gap-2">
                        <i class="pi pi-file-pdf text-primary"></i>
                        <span>Documentación y Términos</span>
                    </div>
                </template>
                <template #content>
                    <Tabs value="documentation">
                        <TabPanel header="Documentación" value="documentation">
                            <div v-if="service.data?.documentation" class="p-4 border rounded-lg bg-gray-50">
                                <div v-html="service.data?.documentation" class="rendered-content"></div>
                            </div>
                            <div v-else class="p-4 text-gray-500 italic">
                                No hay documentación disponible para este servicio.
                            </div>
                        </TabPanel>
                        <TabPanel header="Términos y Condiciones" value="terms">
                            <div v-if="service.term" class="p-4 border rounded-lg bg-gray-50">
                                <div v-html="service.term" class="rendered-content"></div>
                            </div>
                            <div v-else class="p-4 text-gray-500 italic">
                                No hay términos y condiciones disponibles para este servicio.
                            </div>
                        </TabPanel>
                    </Tabs>
                </template>
            </Card>

            <!-- Acciones -->
            <div class="flex justify-end gap-3 mt-6">
                <Button icon="pi pi-pencil" label="Editar" severity="info" @click="editService" />
                <Button icon="pi pi-trash" label="Eliminar" severity="danger" @click="confirmDeleteService" />
            </div>
        </div>

        <div v-else class="flex flex-col items-center justify-center p-8">
            <i class="pi pi-exclamation-triangle text-yellow-500 text-5xl mb-4"></i>
            <h2 class="text-xl font-bold mb-2">Servicio no encontrado</h2>
            <p class="text-gray-600 mb-4">El servicio que estás buscando no existe o ha sido eliminado.</p>
            <Button label="Volver a la lista" icon="pi pi-arrow-left" @click="goBack" />
        </div>
    </div>
</template>

<script setup lang="ts">
import { ref, onMounted, computed } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import {
    Button,
    Card,
    TabPanel,
    Tabs,
    Tag
} from 'primevue';
import { useConfirm } from 'primevue/useconfirm';
import { useToastService } from '@/components_central/services/useToastService';
import { useDashboardStore } from '@/stores/central/dashboard';
import { Service, useServiceStore } from '@/stores/central/services';

// Define emits
const emit = defineEmits<{
    (e: 'edit-service', service: Service): void
}>();

const serviceStore = useServiceStore();

// Instancias
const route = useRoute();
const router = useRouter();
const confirm = useConfirm();
const toastService = useToastService();
const dashboardStore = useDashboardStore();

// Estado
const loading = ref(true);
const service = computed(() => serviceStore.service);

// Navegación
const goBack = (): void => {
    router.push({ name: 'dashboard.services' });
};

// Acciones
const editService = (): void => {
    if (service.value) {
        // Emitir evento para abrir el modal desde el componente padre
        emit('edit-service', service.value);
    }
};

interface SelectOption {
    name: string;
    value: string|number;
}

// Lista de opciones de ciclo de facturación para mapeo de nombres
const billingCycleList = ref<SelectOption[]>([
    { name: '1 mes', value: '1 month' },
    { name: '3 meses', value: '3 months' },
    { name: '6 meses', value: '6 months' },
    { name: '1 año', value: '1 year' },
]);
// Función para formatear los ciclos de facturación para visualización
const formatBillingCycles = (cycles: string[]): string => {
    if (!cycles || cycles.length === 0) {
        return 'N/A';
    }
    return cycles.map(cycleValue => {
        const option = billingCycleList.value.find(opt => opt.value === cycleValue);
        return option ? option.name : cycleValue; // Devuelve el nombre amigable o el valor si no se encuentra
    }).join(', ');
};

const confirmDeleteService = (): void => {
    if (!service.value) return;

    confirm.require({
        message: `¿Está seguro de enviar el servicio "${service.value.name}" a la papelera?`,
        header: 'Confirmar eliminación',
        icon: 'pi pi-exclamation-triangle',
        acceptLabel: 'Sí, eliminar',
        rejectLabel: 'Cancelar',
        accept: () => deleteService()
    });
};

const deleteService = (): void => {
    if (!service.value) return;

    // Aquí iría la lógica para eliminar el servicio
    toastService.info(`Servicio "${service.value.name}" enviado a la papelera`, 'Información');
    router.push({ name: 'dashboard.services' });
};

// Cargar los datos
onMounted(async () => {
    dashboardStore.isLoaded = false;

    try {
        const serviceId = parseInt(route.params.serviceId as string);
        await serviceStore.fetchService(serviceId);

        dashboardStore.isLoaded = true;
        loading.value = false;
        // const foundService = services.find(s => s.id === serviceId);



        // Simulamos una llamada a la API
        // setTimeout(() => {
        //     // Buscar el servicio en los datos de ejemplo
        //     const foundService = services.find(s => s.id === serviceId);
        //     service.value = foundService || null;
        //     loading.value = false;
        //     dashboardStore.isLoaded = true;
        // }, 500);
    } catch (error) {
        console.error('Error al cargar el servicio:', error);
        loading.value = false;
        dashboardStore.isLoaded = true;
    }
});
</script>

<style scoped>
.rendered-content :deep(h3) {
    font-size: 1.25rem;
    font-weight: 600;
    margin-bottom: 0.75rem;
    margin-top: 1.5rem;
}

.rendered-content :deep(p) {
    margin-bottom: 1rem;
}

.rendered-content :deep(ul) {
    list-style-type: disc;
    padding-left: 1.5rem;
    margin-bottom: 1rem;
}

.rendered-content :deep(li) {
    margin-bottom: 0.5rem;
}
</style>
