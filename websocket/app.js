// require('dotenv').config({ path: '../.env' }); // Cargar variables de entorno desde ../.env
const env = require('./config/env'); // Cargar variables de entorno desde el archivo .env

const express = require('express');
const expressWs = require('express-ws');
const cors = require('cors');
const PORT = env.PORT;
const winston = require('winston');

const app = express();
const wsInstance = expressWs(app);
// Importar el cliente Redis
const redisClient = require('./redis/client');

process.env.TZ = env.TIMEZOME; // Configurar la zona horaria desde las variables de entorno

// Configurar winston
const logger = winston.createLogger({
    level: 'info',
    format: winston.format.combine(
        winston.format.timestamp(),
        winston.format.printf(({ timestamp, level, message }) => {
            return `${timestamp} [${level}]: ${message}`;
        })
    ),
    transports: [
        new winston.transports.Console(),
        new winston.transports.File({ filename: 'websocket.log' }),
    ],
});

const { publisher, subscriber, channels } = redisClient(logger)

// Usar el cliente Redis
// redis.set('key', 'value', (err, result) => {
//     if (err) {
//         console.error('Error al establecer clave en Redis:', err);
//     } else {
//         console.log('Clave establecida en Redis:', result);
//     }
// });

// redis.get('key', (err, result) => {
//     if (err) {
//         console.error('Error al obtener clave de Redis:', err);
//     } else {
//         console.log('Valor obtenido de Redis:', result);
//     }
// });



var router = express.Router();
wsInstance.applyTo(router); // Extender el router con express-ws

// Obtén el router de WebSocket del archivo separado y úsalo en la app
const bestmenuRouter = require('./routes/bestmenu');
const wsBestmenuRouter = bestmenuRouter(app, logger, { publisher, subscriber, channels });

// Configuración de CORS
const allowedOrigins = env.AllowOrigins(); // Esto ya lo tienes
app.use(cors({
    origin: (origin, callback) => {
        // Permitir solicitudes sin origen (por ejemplo, herramientas como Postman o curl)
        if (!origin) {
            return callback(null, true);
        }

        const isAllowed = allowedOrigins.some(allowedDomain => {
            try {
                const originUrl = new URL(origin);
                const allowedUrl = new URL(allowedDomain);

                // Comprobar que el protocolo sea el mismo
                if (originUrl.protocol !== allowedUrl.protocol) {
                    return false;
                }

                // Comprobar si es el mismo dominio o un subdominio
                // ej. originUrl.hostname = "sub.dominio.com"
                //     allowedUrl.hostname = "dominio.com"
                return (
                    originUrl.hostname === allowedUrl.hostname ||
                    originUrl.hostname.endsWith('.' + allowedUrl.hostname)
                );
            } catch (e) {
                // Si allowedDomain o origin no son URLs válidas, la construcción de URL fallará.
                // Esto es improbable para el 'origin' de una solicitud válida.
                logger.warn(`Error al parsear URLs para CORS: origin='${origin}', allowedDomain='${allowedDomain}'. Error: ${e.message}`);
                return false;
            }
        });

        if (isAllowed) {
            callback(null, true);
        } else {
            logger.warn(`CORS: Origen no permitido '${origin}'`);
            callback(new Error('No permitido por CORS'));
        }
    },
    credentials: true, // Permitir cookies y encabezados de autenticación
}));


app.use("/bestmenu", wsBestmenuRouter);
app.use("/", router); // Usar el router de WebSocket en la raíz
app.listen(PORT, () => console.log(`Servidor con WebSockets (express-ws) en ${PORT}`));
