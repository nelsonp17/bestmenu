import { defineStore } from 'pinia';
import axios from 'axios';
import appService from "../../services/appService";


export const useItemsReportStore = defineStore('itemsReport', {
    namespaced: true,
    state: () => ({
        lists: [],
        page: {},
        pagination: [],
        show: {},
        temp: {
            temp_id: null,
            isEditing: false,
        },
    }),
    getters: {
        getLists: (state) => state.lists,
        getPagination: (state) => state.pagination,
        getPage: (state) => state.page,
        getShow: (state) => state.show,
        getTemp: (state) => state.temp,
    },
    actions: {
        async lists(payload) {
            try {
                let url = 'admin/items-report-letter';
                if (payload) {
                    url = url + appService.requestHandler(payload);
                }
                const res = await axios.get(url);
                if (typeof payload?.vuex === "undefined" || payload?.vuex === true) {
                    this.lists = res.data.data;
                    this.page = res.data.meta;
                    this.pagination = res.data;
                }

                return res;
            } catch (err) {
                return err;
            }
        },
        reset() {
            this.temp = { temp_id: null, isEditing: false };
        },

        // export: function (context, payload) {
        //     return new Promise((resolve, reject) => {
        //         let url = 'admin/items-report/export';
        //         if (payload) {
        //             url = url + appService.requestHandler(payload);
        //         }
        //         axios.get(url, {responseType: 'blob'}).then((res) => {
        //             resolve(res);
        //         }).catch((err) => {
        //             reject(err);
        //         });
        //     });
        // },
    },
    mutations: {
        lists: function (state, payload) {
            state.lists = payload
        },
        pagination: function (state, payload) {
            state.pagination = payload;
        },
        page: function (state, payload) {
            if (typeof payload !== "undefined" && payload !== null) {
                state.page = {
                    from: payload.from,
                    to: payload.to,
                    total: payload.total
                }
            }
        },
        show: function (state, payload) {
            state.show = payload;
        },
        temp: function (state, payload) {
            state.temp.temp_id = payload;
            state.temp.isEditing = true;
        },
        reset: function (state) {
            state.temp.temp_id = null;
            state.temp.isEditing = false;
        }
    },
});
