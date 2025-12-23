const ENV = {
    API_URL: import.meta.env.VITE_HOST,
    API_KEY: import.meta.env.VITE_API_KEY,
    GOOGLE_MAP_KEY: import.meta.env.VITE_GOOGLE_MAP_KEY,
    DEMO: import.meta.env.VITE_DEMO,
    WEBSOCKET_SERVER: import.meta.env.VITE_WEBSOCKET_SERVER + '/bestmenu' || 'ws://localhost:8080/bestmenu',
};
export default ENV;
