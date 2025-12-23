<template>
    <router-view></router-view>
</template>


<script setup lang="ts">
import { useWebSocketStore } from '@/stores/central/websocket';
import { onBeforeMount, onMounted} from 'vue';


onBeforeMount(() => {
    cargaDeDatos();
});

const socket = useWebSocketStore();
function cargaDeDatos() {
}

onMounted(() => {
    socket.connect();
});

// onUnmounted(()=>{
//     socket.disconnect();
// })
</script>