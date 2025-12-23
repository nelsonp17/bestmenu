import ENV from '@/config/env';
import { defineStore } from 'pinia';
import { ref } from 'vue';

export const useWebSocketStore = defineStore('websocketStore', () => {
    const socket = ref(null);
    const isConnected = ref(false);
    const reconnect = ref(true);
    const messages = ref([]);
    const setTimeoutId = ref(null); // Para almacenar el ID del timeout de reconexión
    const url = ENV.WEBSOCKET_SERVER + '/tenant'; // Define tu URL en las variables de entorno
    const channels = ref({}); // Almacena los canales a los que te suscribes
    const heartbeatIntervalId = ref(null); // Para almacenar el ID del intervalo de ping

    

    function connect() {
        // console.log(ENV.WEBSOCKET_SERVER);
        // console.log(ENV.WEBSOCKET_SERVER + '/tenant')
        if (socket.value) {
            console.info('ya esta conectado al WebSocket desde el store tenant:', url);
            return; // Ya conectado
        }
        // console.info('Intentando conectar al WebSocket desde el store tenant:', url);
        socket.value = new WebSocket(url);
        reconnect.value = true; // Reiniciar la bandera de reconexión

        if (setTimeoutId.value) {
            clearTimeout(setTimeoutId.value); // Limpiar el timeout si existe
            setTimeoutId.value = null;
        }

        socket.value.onopen = () => {
            // console.info('Conexión WebSocket abierta desde el store tenant');
            isConnected.value = true;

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
            console.error('Conexión WebSocket cerrada desde el store');
            isConnected.value = false;
            if(reconnect.value) {
                setTimeoutId.value = setTimeout(connect, 5000);
            }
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
                // console.log('Mensaje recibido desde el store:', data);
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
            //     setTimeoutId.value = null;
            // }
        }
    }

    function sendMessage(message) {
        if (socket.value && isConnected.value) {
            socket.value.send(JSON.stringify(message));
        } else {
            console.warn('No se puede enviar el mensaje. WebSocket no conectado.');
        }
    }

    return { socket, isConnected, messages, connect, disconnect, sendMessage, channels, reconnect };
});