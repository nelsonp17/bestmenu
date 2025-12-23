import { defineStore } from 'pinia';
import axios from "axios";

export const useThemeStore = defineStore('theme', {
    namespaced: true,
    state: () => ({
        lists: [],
    }),

    getters: {
        getLists: (state) => state.lists,
    },

    actions: {
        async lists() {
            try {
                const res = await axios.get("admin/setting/theme");
                this.lists = res.data.data;
                return res;
            } catch (err) {
                return err;
            }
        },
        async save(payload) {
            try {
                let method = axios.post;
                let url = "/admin/setting/theme";
                const res = await method(url, payload.form);
                this.lists = payload;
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
    },
});
