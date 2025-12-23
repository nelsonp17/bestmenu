import { defineStore } from 'pinia';
import axios from "axios";
import appService from "../services/appService";

export const useUserStore = defineStore('user', {
    state: () => ({
        lists: [],
        waiterLists: [],
        page: {},
        pagination: [],
    }),
    getters: {
        getLists: (state) => state.lists,
        getWaiterLists: (state) => state.waiterLists,
        getPagination: (state) => state.pagination,
        getPage: (state) => state.page,
    },
    actions: {
        async fetchLists(payload) {
            let url = "admin/users";
            if (payload) {
                url = url + appService.requestHandler(payload);
            }
            try {
                const res = await axios.get(url);
                if (
                    typeof payload?.vuex === "undefined" ||
                    payload?.vuex === true
                ) {
                    this.lists = res.data.data;
                    this.page = res.data.meta;
                    this.pagination = res.data;
                }
                return res;
            } catch (err) {
                return err;
            }
        },
        async fetchWaiterLists(payload) {
            let url = "admin/employee/"+payload.role_id;
            if (payload) {
                url = url + appService.requestHandler(payload);
            }
            try {
                const res = await axios.get(url);
                if (
                    typeof payload?.vuex === "undefined" ||
                    payload?.vuex === true
                ) {
                    // La respuesta puede ser directamente un array o tener estructura data/meta
                    if (Array.isArray(res.data)) {
                        this.waiterLists = res.data;
                        this.page = {};
                        this.pagination = res.data;
                    } else {
                        this.waiterLists = res.data.data;
                        this.page = res.data.meta;
                        this.pagination = res.data;
                    }
                }
                return res;
            } catch (err) {
                return err;
            }
        },
    },
});
