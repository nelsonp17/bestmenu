const Redis = require('ioredis');
const env = require('../config/env'); // Importar las variables de entorno

const prefix = env.REDIS_PREFIX;

module.exports = (logger) => {
    const redisOptions = {
        host: env.REDIS_HOST,
        port: env.REDIS_PORT,
        password: env.REDIS_PASSWORD,
        db: env.REDIS_DB,
        retryStrategy: (times) => {
            return Math.min(times * 50, 2000);
        },
    };

    // Cliente para publicar
    const publisher = new Redis(redisOptions);
    publisher.on('connect', () => logger.info('Redis publisher conectado'));
    publisher.on('error', (err) => logger.error(`Error en Redis publisher: ${err}`));

    // Cliente para suscribir
    const subscriber = new Redis(redisOptions);
    subscriber.on('connect', () => logger.info('Redis subscriber conectado'));
    subscriber.on('error', (err) => logger.error(`Error en Redis subscriber: ${err}`));

    const channels = {
        tenantStorage: prefix + "tenant-storage",
        queue: prefix + "queue",
        notifications: prefix + "notifications",
        mobile: prefix + "mobile",
        mobile_notification: prefix + "mobile_notification",
        laravel_request: prefix + "laravel_request"
    };

    subscriber.on("message", (channel, message) => {
        console.log(`Received message from ${channel} channel.`);
        console.log(JSON.parse(message));
    });

    subscriber.subscribe(channels.tenantStorage, (err, count) => {
        if (err) console.error(err.message);
        console.log(`Subscribed to ${count} channels.`);
    });
    subscriber.subscribe(channels.queue, (err, count) => {
        if (err) console.error(err.message);
        console.log(`Subscribed to ${count} channels.`);
    });
    subscriber.subscribe(channels.notifications, (err, count) => {
        if (err) console.error(err.message);
        console.log(`Subscribed to ${count} channels.`);
    });
    subscriber.subscribe(channels.mobile, (err, count) => {
        if (err) console.error(err.message);
        console.log(`Subscribed to ${count} channels.`);
    });
    subscriber.subscribe(channels.mobile_notification, (err, count) => {
        if (err) console.error(err.message);
        console.log(`Subscribed to ${count} channels.`);
    });

    return { publisher, subscriber, channels };
};
