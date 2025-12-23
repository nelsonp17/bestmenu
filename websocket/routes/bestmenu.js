const express = require('express');
const expressWs = require('express-ws');

module.exports = (app, logger, { publisher, subscriber, channels }) => {
    const router = express.Router();
    const wsInstance = expressWs(app);
    wsInstance.applyTo(router);

    const tenantClients = new Set();
    const centralClients = new Set();
    const mobileClients = new Set();

    // Single Redis subscriber to handle all channels and broadcast to relevant clients
    subscriber.on("message", (channel, message) => {
        let payload;
        let clients;
        let parsedMessage;

        try {
            // Assume all messages from Redis are JSON strings
            parsedMessage = JSON.parse(message);
        } catch (e) {
            logger.error(`Failed to parse JSON message from Redis on channel ${channel}: ${message}`);
            // If parsing fails, send the raw message.
            parsedMessage = message;
        }

        const routeMapping = {
            [channels.notifications]: {
                payload: JSON.stringify({ channel: 'notifications', data: parsedMessage }),
                clients: tenantClients
            },
            [channels.tenantStorage]: {
                payload: JSON.stringify({ channel: 'tenant-storage', data: parsedMessage }),
                clients: centralClients
            },
            [channels.queue]: {
                payload: JSON.stringify({ channel: 'queue', data: parsedMessage }),
                clients: centralClients
            },
            [channels.mobile]: {
                payload: JSON.stringify({ type: 'broadcast', data: parsedMessage, channel: 'mobile' }),
                clients: mobileClients
            },
            [channels.mobile_notification]: {
                payload: JSON.stringify({ type: 'broadcast', data: parsedMessage, channel: 'mobile_notification' }),
                clients: mobileClients
            }
        };

        const route = routeMapping[channel];

        if (route) {
            route.clients.forEach(client => {
                if (client.readyState === 1) { // 1 === WebSocket.OPEN
                    client.send(route.payload);
                }
            });
        }
    });

    router.ws('/tenant', function(ws, req) {
        logger.info(`New WebSocket connection for /tenant from ${req.connection.remoteAddress}`);
        tenantClients.add(ws);

        ws.on('message', function(msg) {
            logger.info(`Message received on /tenant: ${msg}`);
            ws.send("Message from bestmenu tenant: " + msg);

            // Broadcast the message to all connected clients on the server
            wsInstance.getWss().clients.forEach(client => {
                if (client.readyState === 1) { // 1 === WebSocket.OPEN
                    client.send(JSON.stringify({ type: 'broadcast', data: msg }));
                }
            });
        });

        ws.on('close', () => {
            logger.info('WebSocket connection for /tenant closed');
            tenantClients.delete(ws);
        });

        ws.on('error', (err) => {
            logger.error(`WebSocket error on /tenant: ${err.message}`);
        });
    });

    router.ws('/central', function(ws, req) {
        logger.info(`New WebSocket connection for /central from ${req.connection.remoteAddress}`);
        centralClients.add(ws);

        ws.on('message', function(msg) {
            logger.info(`Message received on /central: ${msg}`);
            ws.send("Message from bestmenu central: " + msg);
        });

        ws.on('close', () => {
            logger.info('WebSocket connection for /central closed');
            centralClients.delete(ws);
        });

        ws.on('error', (err) => {
            logger.error(`WebSocket error on /central: ${err.message}`);
        });
    });

    router.ws('/mobile', function(ws, req) {
        logger.info(`New WebSocket connection for /mobile from ${req.connection.remoteAddress}`);
        mobileClients.add(ws);

        ws.on('message', function(msg) {
            try {
                logger.info(`Message received on /mobile: ${msg}`);
                // Publish message to Redis for Laravel to process
                publisher.publish(channels.laravel_request, msg);
            }
            catch (e) {
                logger.error(`Error processing message on /mobile: ${e.message}`);
                logger.error(msg);
            }
        });

        ws.on('close', () => {
            logger.info('WebSocket connection for /mobile closed');
            mobileClients.delete(ws);
        });

        ws.on('error', (err) => {
            logger.error(`WebSocket error on /mobile: ${err.message}`);
        });
    });

    router.ws('/test', function(ws, req) {
        logger.info(`New WebSocket connection for /test from ${req.connection.remoteAddress}`);

        ws.on('message', function(msg) {
            logger.info(`Message received on /test: ${msg}`);
            ws.send("Message from bestmenu test: " + msg);
        });

        ws.on('close', () => {
            logger.info('WebSocket connection for /test closed');
        });

        ws.on('error', (err) => {
            logger.error(`WebSocket error on /test: ${err.message}`);
        });
    });

    return router;
};