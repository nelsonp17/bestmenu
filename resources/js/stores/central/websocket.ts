import ENV from '@/config/env';
import { defineStore } from 'pinia';
import { ref } from 'vue';

export interface QueueT {
    job: string;
    data: Record<any,any> | null;
    success: boolean;
    message: string;
    created_at: string;
}

export const useWebSocketStore = defineStore('websocket', () => {
    const socket = ref<WebSocket | null>(null);
    const isConnected = ref(false);
    const reconnect = ref(true);
    const messages = ref<any[]>([]);
    const setTimeoutId = ref<number | null>(null); // Para almacenar el ID del timeout de reconexión
    const url = ENV.WEBSOCKET_SERVER + '/central'; // Define tu URL en las variables de entorno
    const channels = ref<Record<string, any>>({}); // Almacena los canales a los que te suscribes
    const heartbeatIntervalId = ref<number | null>(null);
    function connect() {
        if (socket.value) {
            return; // Ya conectado
        }

        socket.value = new WebSocket(url);
        reconnect.value = true; // Reiniciar la bandera de reconexión
        if (setTimeoutId.value) {
            clearTimeout(setTimeoutId.value); // Limpiar el timeout si existe
            setTimeoutId.value = null;
        }

        socket.value.onopen = () => {
            console.info('Conexión WebSocket abierta desde el store');
            isConnected.value = true;
            // Start sending heartbeats
            heartbeatIntervalId.value = setInterval(() => {
                if (socket.value && isConnected.value) {
                    try {
                        socket.value.send(JSON.stringify({ type: 'ping' }));
                        console.info('Enviado ping WebSocket'); // For debugging
                    } catch (e) {
                        console.error('Error al enviar ping:', e);
                    }
                }
            }, 30000); // Send ping every 30 seconds
        };

        socket.value.onclose = () => {
            console.info('Conexión WebSocket cerrada desde el store');
            isConnected.value = false;
            setTimeoutId.value = setTimeout(connect, 5000);
            // if(reconnect.value) {
            //     setTimeoutId.value = setTimeout(connect, 5000);
            // }
        };

        socket.value.onerror = (error) => {
            console.error('Error en la conexión WebSocket desde el store:', error);
            isConnected.value = false;
        };

        socket.value.onmessage = (event) => {
            try {
                const data = JSON.parse(event.data);
                messages.value.push(data);
                
                if(data.channel) {
                    channels.value[data.channel] = data.data;
                }
                // Aquí puedes emitir eventos o realizar otras acciones basadas en el mensaje
                console.info('Mensaje recibido desde el store:', data);
            } catch (error) {
                // console.error('Error al parsear el mensaje WebSocket:', error);
            }
        };
    }

    function disconnect() {
        if (socket.value && isConnected.value) {
            socket.value.close();
            socket.value = null;
            isConnected.value = false;
            reconnect.value = false; // Detener la reconexión

            setTimeoutId.value = setTimeout(connect, 5000);
            
            // if (setTimeoutId.value) {
            //     clearTimeout(setTimeoutId.value); // Limpiar el timeout si existe
            //     setTimeoutId.value = setTimeout(connect, 5000);
            // }
        }
    }

    function sendMessage(message: any) {
        if (socket.value && isConnected.value) {
            socket.value.send(JSON.stringify(message));
        } else {
            console.warn('No se puede enviar el mensaje. WebSocket no conectado.');
        }
    }

    return { socket, isConnected, messages, connect, disconnect, sendMessage, channels, reconnect };
});