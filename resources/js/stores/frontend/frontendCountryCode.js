import { defineStore } from 'pinia';
import axios from 'axios';

export const useFrontendCountryCodeStore = defineStore('frontendCountryCode', {
    state: () => ({
        show: [],
    }),
    actions: {
        async fetchShow(payload) {
            try {
                const url = `admin/country-code/show/${payload}`;
                const response = await axios.get(url);
                this.show = response.data.data;
                return response;
            } catch (err) {
                return err; // Re-throw the error for handling in the component
            }
        },
    },
});
