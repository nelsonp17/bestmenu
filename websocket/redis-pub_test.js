
const Redis = require('ioredis');

const redis = new Redis({
        host: 'localhost',
        port: '6379',
        password: '1234567b',
    });

const main = () => {
    redis.publish("foodscan_database_tenant-storage", JSON.stringify({ 'hola': 'mundo' }));
};

main();