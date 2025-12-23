const dotenv = require('dotenv');
const dotenvExpand = require('dotenv-expand').expand;

const env = dotenv.config({ path: '../.env' });
dotenvExpand(env);

module.exports = {
    PORT: process.env.WEBSOCKET_PORT || 8081,
    APP_ENV: process.env.WEBSOCKET_APP_ENV, // 'local' or 'prod'
    TIMEZONE: process.env.WEBSOCKET_TIMEZONE,
    AllowOrigins: () => {
        if(process.env.WEBSOCKET_ALLOW_ORIGINS) {
            return process.env.WEBSOCKET_ALLOW_ORIGINS.split(',');
        }
        return [
            'http://bestmenu.es',
            'http://besmenu.site',
            'http://localhost:8080',
            'http://localhost:8081',
            'http://localhost:8001',
            // 'https://quick-kingfish-desired.ngrok-free.app',
            // 'https://centrally-dear-raccoon.ngrok-free.app',
            'https://167.86.78.70:8001',
            'http://167.86.78.70:8001',
            'http://developed.bestmenu.site',

        ];
    },
    REDIS_HOST: process.env.WEBSOCKET_REDIS_HOST,
    REDIS_PORT: process.env.WEBSOCKET_REDIS_PORT,
    REDIS_PASSWORD: process.env.WEBSOCKET_REDIS_PASSWORD,
    REDIS_DB: process.env.WEBSOCKET_REDIS_DB || 0, // Base de datos de Redis (por defecto es 0)
    JWT_SECRET: process.env.WEBSOCKET_JWT_SECRET || 'default_jwt_secret',
    REDIS_PREFIX: process.env.WEBSOCKET_REDIS_PREFIX,
}
