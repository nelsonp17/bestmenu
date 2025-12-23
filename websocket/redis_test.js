
const Redis = require('ioredis');

const redis = new Redis({
        host: 'localhost',
        port: '6379',
        password: '1234567b',
    });

const main = () => {
  redis.subscribe("foodscan_database_tenant-storage", (err, count) => {
    if (err) console.error(err.message);
    console.log(`Subscribed to ${count} channels.`);
  });

  redis.on("message", (channel, message) => {
    console.log(`Received message from ${channel} channel.`);
    console.log(JSON.parse(message));
  });
};

main();