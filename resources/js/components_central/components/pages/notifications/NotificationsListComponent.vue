<script setup lang="ts">
import { onMounted, ref, defineExpose } from 'vue';
import DataTable from 'primevue/datatable';
import Column from 'primevue/column';
import Button from 'primevue/button';
import ConfirmDialog from 'primevue/confirmdialog';
import { useConfirm } from 'primevue/useconfirm';
import { useToastService } from '@/components_central/services/useToastService';
import { get, destroy } from '@/api/centralNotification.js';

// Variables reactivas
const notifications = ref<any[]>([]);
const rows = ref(10);
const confirmService = useConfirm();
const toastService = useToastService();

// Formatear fecha
const formatDate = (dateString: string) => {
    if (!dateString) return 'N/A';

    const date = new Date(dateString);
    return date.toLocaleString('es-ES', {
        day: '2-digit',
        month: '2-digit',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
};

// Extraer el contenido del mensaje desde JSON
const getMessageContent = (messageData: string | any) => {
    try {
        // Si ya es un string simple, devolverlo
        if (typeof messageData === 'string' && !messageData.startsWith('{')) {
            return messageData;
        }

        // Si es un string JSON, parsearlo
        if (typeof messageData === 'string') {
            const parsed = JSON.parse(messageData);
            return parsed.message || messageData;
        }

        // Si ya es un objeto, extraer el mensaje
        if (typeof messageData === 'object' && messageData !== null) {
            return messageData.message || JSON.stringify(messageData);
        }

        return messageData || 'Sin mensaje';
    } catch (error) {
        // Si no se puede parsear, devolver el contenido original
        return messageData || 'Sin mensaje';
    }
};

// Extraer el archivo del mensaje JSON
const getFileFromMessage = (messageData: string | any) => {
    try {
        // Si es un string JSON, parsearlo
        if (typeof messageData === 'string' && messageData.startsWith('{')) {
            const parsed = JSON.parse(messageData);
            return parsed.file || null;
        }

        // Si ya es un objeto, extraer el archivo
        if (typeof messageData === 'object' && messageData !== null) {
            return messageData.file || null;
        }

        return null;
    } catch (error) {
        return null;
    }
};

// Función para descargar archivo
const downloadFile = async (filePath: string) => {
    if (!filePath) return;

    try {
        // Hacer una petición fetch para obtener el archivo
        const response = await fetch(filePath);

        if (!response.ok) {
            throw new Error('Error al descargar el archivo');
        }

        // Obtener el blob del archivo
        const blob = await response.blob();

        // Crear un enlace temporal para descargar
        const link = document.createElement('a');
        const url = window.URL.createObjectURL(blob);

        link.href = url;
        link.download = filePath.split('/').pop() || 'archivo';

        document.body.appendChild(link);
        link.click();

        // Limpiar
        document.body.removeChild(link);
        window.URL.revokeObjectURL(url);

        toastService.success('Archivo descargado correctamente', 'Éxito');

    } catch (error) {
        console.error('Error al descargar el archivo:', error);
        toastService.error('No se pudo descargar el archivo', 'Error');
    }
};

// Obtener notificaciones
const getNotifications = async () => {
    try {
        const response = await get({});
        console.log(response);
        if (response && response.data && response.data.data) {
            // Ordenar las notificaciones de la más nueva a la más vieja
            notifications.value = [...response.data.data].sort((a, b) => {
                const dateA = new Date(a.sent_date || a.created_at).getTime();
                const dateB = new Date(b.sent_date || b.created_at).getTime();
                return dateB - dateA; // Ordenar de forma descendente (más recientes primero)
            });
        } else {
            notifications.value = [];
        }
    } catch (error) {
        console.error('Error al cargar las notificaciones:', error);
        toastService.error('No se pudieron cargar las notificaciones', 'Error');
    }
};

// Confirmar eliminación de notificación
const confirmDeleteNotification = (notification: any) => {
    confirmService.require({
        message: '¿Está seguro que desea eliminar esta notificación?',
        header: 'Confirmación de eliminación',
        icon: 'pi pi-exclamation-triangle',
        acceptClass: 'p-button-danger',
        acceptLabel: 'Sí, eliminar',
        rejectLabel: 'No',
        accept: () => deleteNotification(notification),
        reject: () => {
            // No hacer nada si rechaza
        }
    });
};

// Eliminar notificación
const deleteNotification = async (notification: any) => {
    try {
        if (!notification.tenant_id) {
            toastService.error('No se puede eliminar: falta el ID del restaurante', 'Error');
            return;
        }

        // Llamar a la API para eliminar la notificación usando tenant_id
        await destroy(notification.tenant_id, notification.id);

        // Eliminar de la vista
        const index = notifications.value.findIndex(n => n.id === notification.id);
        if (index !== -1) {
            notifications.value.splice(index, 1);
            toastService.success('Notificación eliminada correctamente', 'Éxito');
        }
    } catch (error) {
        console.error('Error al eliminar la notificación:', error);
        toastService.error('No se pudo eliminar la notificación', 'Error');
    }
};

onMounted(async () => {
    await getNotifications();
});

// Exponer métodos para que el componente padre pueda acceder a ellos
defineExpose({
    getNotifications
});
</script>

<template>
    <div>
        <!-- Componente de confirmación -->
        <ConfirmDialog />

        <!-- Encabezado y botón para abrir el modal -->
        <div class="flex justify-between items-center my-4">
            <h2 class="text-xl font-bold">Lista de notificaciones enviadas</h2>
        </div>

        <!-- Tabla de notificaciones -->
        <DataTable
            :value="notifications"
            responsiveLayout="scroll"
            :paginator="notifications.length > 0"
            :rows="rows"
            :rowsPerPageOptions="[10, 20, 50]"
            class="p-datatable-sm"
            currentPageReportTemplate="Mostrando {first} a {last} de {totalRecords} notificaciones"
            paginatorTemplate="RowsPerPageDropdown FirstPageLink PrevPageLink PageLinks NextPageLink LastPageLink CurrentPageReport"
        >
            <!-- Nombre del restaurante -->
            <Column field="tenant" header="Restaurante">
                <template #body="slotProps">
                    {{ slotProps.data.tenant }}
                </template>
            </Column>

            <!-- Mensaje -->
            <Column field="message" header="Mensaje">
                <template #body="slotProps">
                    <div class="max-w-lg truncate">{{ getMessageContent(slotProps.data.message) }}</div>
                </template>
            </Column>

            <Column field="file" header="Archivo">
                <template #body="slotProps">
                    <div v-if="getFileFromMessage(slotProps.data.message)" class="flex items-center gap-2">
                        <Button
                            icon="pi pi-download"
                            label="Descargar"
                            size="small"
                            outlined
                            severity="info"
                            @click="downloadFile(getFileFromMessage(slotProps.data.message))"
                        />
                    </div>
                    <div v-else class="text-gray-400 text-sm">
                        Sin archivo
                    </div>
                </template>
            </Column>

            <!-- Fecha de envío -->
            <Column field="sent_date" header="Fecha de envío">
                <template #body="slotProps">
                    {{ formatDate(slotProps.data.sent_date || slotProps.data.created_at) }}
                </template>
            </Column>

            <!-- Acciones -->
            <Column header="Acciones">
                <template #body="slotProps">
                    <div class="flex gap-2">
                        <Button
                            icon="pi pi-trash"
                            class="p-button-rounded p-button-sm"
                            severity="danger"
                            @click="confirmDeleteNotification(slotProps.data)"
                        />
                    </div>
                </template>
            </Column>

            <template #empty>
                <div class="text-center text-gray-400 text-sm p-2">No hay notificaciones registradas</div>
            </template>
        </DataTable>
    </div>
</template>
