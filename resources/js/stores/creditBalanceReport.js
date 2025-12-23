import { defineStore } from 'pinia';
import axios from 'axios';
import appService from "../services/appService";

export const useCreditBalanceReportStore = defineStore('creditBalanceReport', {
    state: () => ({
        lists: [],
        page: {},
        pagination: [],
    }),
    getters: {
        getLists: (state) => state.lists,
        getPagination: (state) => state.pagination,
        getPage: (state) => state.page,
    },
    actions: {
        async lists(payload) {
            try {
                let url = 'admin/credit-balance-report';
                if (payload) {
                    url = url + appService.requestHandler(payload);
                }
                const res = await axios.get(url);
                if(typeof payload?.vuex === "undefined" || payload?.vuex === true) {
                    this.lists = res.data.data;
                    this.page = res.data.meta;
                    this.pagination = res.data;
                }
                return res;
            } catch (err) {
                return err;
            }
        },

        async export(payload) {
            try {
                let url = 'admin/credit-balance-report/export';
                if (payload) {
                    url = url + appService.requestHandler(payload);
                }
                const res = await axios.get(url, { responseType: 'blob' });
                return res;
            } catch (err) {
                return err;
            }
        },
    },
});
