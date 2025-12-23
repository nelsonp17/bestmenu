import { defineStore } from 'pinia';
import axios from 'axios';
import appService from '../../services/appService';

export const useFrontendSettingStore = defineStore('frontendSetting', {
    state: () => ({
        lists: [],
        theme: [],
    }),
    actions: {
        async fetchLists(payload) {
            try {
                let url = APP_URL + '/api/frontend/setting';
                if (payload) {
                    url += appService.requestHandler(payload);
                }
                const response = await axios.get(url);
                this.lists = response.data.data;
                return response.data.data;
            } catch (err) {
                // Pinia maneja la propagación de errores por defecto.
                // Re-lanzar el error es una buena práctica para que el componente lo capture.
                throw err;
            }
        },

        async fetchTheme() {
            try {
                const res = await axios.get(APP_URL + '/api/frontend/theme');
                this.theme = res.data.data;
                return res.data.data;
            } catch (err) {
                // Re-lanzar el error es una buena práctica.
                throw err;
            }
        }
    },
});