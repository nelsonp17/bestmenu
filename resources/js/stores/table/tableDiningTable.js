import { defineStore } from 'pinia';
import axios from 'axios';
import appService from '../../services/appService'; // Assuming appService is defined

export const useTableDiningTableStore = defineStore('tableDiningTable', {
    state: () => ({
        lists: [],
        pagination: {},
        page: {},
        show: {},
    }),
    getters: {
        getLists: (state) => state.lists,
        getPagination: (state) => state.pagination,
        getPage: (state) => state.page,
        getShow: (state) => state.show,
    },
    actions: {
        async fetchLists(payload) {
            try {
                let url = "table/dining-table";
                if (payload) {
                    url = url + appService.requestHandler(payload);
                }
                const response = await axios.get(url);

                if (typeof payload?.vuex !== 'undefined' && payload.vuex === true) {
                    this.lists = response.data.data;
                    this.page = response.data.meta;
                    this.pagination = response.data;
                }

                return response; // Useful for accessing raw data in component
            } catch (err) {
                return err; // Re-throw for handling in the component
            }
        },
        async fetchShow(payload) {
            try {
                const response = await axios.get(`table/dining-table/show/${payload}`);
                this.show = response.data.data;
                return response; // Useful for accessing raw data in component
            } catch (err) {
                return err; // Re-throw for handling in the component
            }
        },
    },
});
