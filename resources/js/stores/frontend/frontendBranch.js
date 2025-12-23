import { defineStore } from 'pinia';
import axios from 'axios';
import appService from '../../services/appService';

export const useFrontendBranchStore = defineStore('frontendBranch', {
    state: () => ({
        lists: [],
        show: {},
    }),
    actions: {
        async fetchLists(payload) {
            try {
                let url = "frontend/branch";
                if (payload) {
                    url += appService.requestHandler(payload);
                }
                const response = await axios.get(url);
                if (typeof payload?.vuex === "undefined" || payload.vuex === true) {
                    this.lists = response.data.data;
                }
                return response;
            } catch (err) {
                return err; // Re-throw the error for handling in the component
            }
        },
        async fetchShow(payload) {
            if (payload) {
                try {
                    const response = await axios.get(`frontend/branch/show/${payload}`);
                    this.show = response.data.data;
                    return response;
                } catch (err) {
                    return err; // Re-throw the error for handling in the component
                }
            }
        },
    },
});
