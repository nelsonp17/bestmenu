import { defineStore } from 'pinia';
import axios from 'axios';
import appService from '../../services/appService'; // Assuming you still need this service

export const useFrontendPageStore = defineStore('frontendPage', {
    state: () => ({
        lists: [],
        show: {},
        pageInfo: {},
    }),
    getters: {
        getLists: (state) => state.lists,
        getShow: (state) => state.show,
        getPageInfo: (state) => state.pageInfo,
    },
    actions: {
        async fetchLists(payload) {
            try {
                let url = "frontend/page";
                if (payload) {
                    url += appService.requestHandler(payload);
                }
                const response = await axios.get(url);
                this.lists = response.data.data;
                return response;
            } catch (err) {
                return err; // Re-throw the error for handling in the component
            }
        },
        async fetchShow(payload) {
            try {
                const response = await axios.get(`frontend/page/show/${payload}`);
                this.show = response.data.data;
                return response;
            } catch (err) {
                return err; // Re-throw the error for handling in the component
            }
        },
        async fetchPageInfo(payload) {
            try {
                const response = await axios.get(`frontend/page/page-info/${payload}`);
                this.pageInfo = response.data.data;
                return response;
            } catch (err) {
                return err; // Re-throw the error for handling in the component
            }
        },
    },
});
