const preLoad = function () {
    return caches.open("v1.2").then(function (cache) {
        // caching index and important routes
        return cache.addAll(filesToCache);
    });
};

self.addEventListener("install", function (event) {
    event.waitUntil(preLoad());
});

const filesToCache = [
    '/',
    '/offline.html'
];

const checkResponse = function (request) {
    return new Promise(function (fulfill, reject) {
        fetch(request).then(function (response) {
            if (response.status !== 404) {
                fulfill(response);
            } else {
                reject();
            }
        }, reject);
    });
};

const addToCache = function (requestUrl) {
    let urlToCache;

    // Verificar si requestUrl es una cadena de texto o un objeto Request
    if (typeof requestUrl === 'string') {
        urlToCache = requestUrl;
    } else if (requestUrl instanceof Request) {
        urlToCache = requestUrl.url;
    } else {
        return Promise.resolve(); // Devolver una promesa resuelta si requestUrl no es válido
    }

    // Verificar si la solicitud es una URL válida para almacenar en caché
    if (urlToCache.startsWith('http://') || urlToCache.startsWith('https://')) {
        return caches.open("v1.2").then(function (cache) {
            return fetch(new Request(urlToCache)).then(function (response) {
                return cache.put(urlToCache, response);
            });
        });
    } else {
        // No almacenar en caché solicitudes que no sean HTTP o HTTPS
        return Promise.resolve();
    }
};

const returnFromCache = function (request) {
    return caches.open("v1.2").then(function (cache) {
        return cache.match(request).then(function (matching) {
            if (!matching || matching.status === 404) {
                return cache.match("offline.html");
            } else {
                return matching;
            }
        });
    });
};

self.addEventListener("fetch", function (event) {
    event.respondWith(checkResponse(event.request).catch(function () {
        return returnFromCache(event.request);
    }));
    event.waitUntil(addToCache(event.request));
});