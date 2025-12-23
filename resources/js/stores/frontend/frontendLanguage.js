import { defineStore } from 'pinia';
import axios from 'axios';
import appService from '../../services/appService';

export const useFrontendLanguageStore = defineStore('frontendLanguage', {
    state: () => ({
        lists: [],
        show: {},
    }),
    actions: {
        async fetchLists(payload) {
            try {
                let url = APP_URL + "/api/frontend/language";
                if (payload) {
                    url += appService.requestHandler(payload);
                }
                const response = await axios.get(url);
                // if (typeof payload?.vuex === "undefined" || payload.vuex === true) {
                //     this.lists = response.data.data;
                // }
                this.lists = response.data.data;

                return response;
            } catch (err) {
                return err; // Re-throw the error for handling in the component
            }
        },
        async fetchShow(payload) {
            if (payload) {
                try {

                    const response = await axios.get(APP_URL + `/api/frontend/language/show/${payload}`);
                    this.show = response.data.data;
                    return response;
                } catch (err) {
                    return err; // Re-throw the error for handling in the component
                }
            }
        },
        async getUserLanguage() {
            try {

                const response = await axios.get(APP_URL + `/api/frontend/language/user`);
                this.show = response.data.data;
                return response;
            } catch (err) {
                return err; // Re-throw the error for handling in the component
            }
        },
        async setUserLanguage(payload) {
            if (payload) {
                try {

                    const response = await axios.put(APP_URL + `/api/frontend/language/user/update/${payload}`);
                    this.show = response.data.data;
                    return response;
                } catch (err) {
                    return err; // Re-throw the error for handling in the component
                }
            }
        },
    },
});
