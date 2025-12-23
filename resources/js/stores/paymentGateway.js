import { defineStore } from 'pinia';
import axios from "axios";
import appService from "../services/appService";

export const usePaymentGatewayStore = defineStore('paymentGateway', {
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
        async fetchLists(payload) {
            try {
                let url = "admin/setting/payment-gateway";
                if (payload) {
                    url = url + appService.requestHandler(payload);
                }
                // axios.get(url).then((res) => {
                //     if (typeof payload.vuex === "undefined" || payload.vuex === true) {
                //         context.commit("lists", res.data.data);
                //         context.commit("page", res.data.meta);
                //         context.commit("pagination", res.data);
                //     }
                //     resolve(res);
                // }).catch((err) => {
                //     reject(err);
                // });
            } catch (err) {
                return err;
            }
        },
        async save(payload) {
            try {
                const res = await axios.put(`/admin/setting/payment-gateway`, payload.form);
                // context.dispatch("lists", payload.search).then().catch();
                return res;
            } catch (err) {
                return err;
            }
        },
    },

    mutations: {
        lists: function (state, payload) {
            state.lists = payload;
        },
        pagination: function (state, payload) {
            state.pagination = payload;
        },
        page: function (state, payload) {
            if (typeof payload !== "undefined" && payload !== null) {
                state.page = {
                    from: payload.from,
                    to: payload.to,
                    total: payload.total,
                };
            }
        },
        show: function (state, payload) {
            state.show = payload;
        },
        temp: function (state, payload) {
            state.temp.temp_id = payload;
            state.temp.isEditing = true;
        },
    },
});
