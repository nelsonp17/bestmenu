<template>
    <Tag icon="pi pi-check" v-if="status == 'ACTIVE'">Activado</Tag>
    <Tag icon="pi pi-exclamation-triangle" severity="warn" v-else-if="status == 'EXPIRED'">Expirado</Tag>
    <Tag icon="pi pi-info-circle" severity="warn" v-else-if="status == 'SUSPENDED'">Suspendido</Tag>
    <Tag icon="pi pi-times" value="Danger" v-else-if="status == 'MARKED FOR DELETION'">Por Eliminar</Tag>
    <Tag icon="pi pi-times" value="Danger" v-else-if="status == 'ELIMINATION PROCESS'">Por Eliminar</Tag>
    <Tag icon="pi pi-times" value="Danger" v-else>Eliminado</Tag>
</template>
<script setup lang="ts">
import { Tag } from 'primevue';

defineProps({
    status: String,
})

</script>