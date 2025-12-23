import { defineStore } from 'pinia';
import axios from "axios";

export const useOtpStore = defineStore('otp', {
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
                const res = await axios.get("admin/setting/otp");
                this.lists = res.data.data;
                return res;
            } catch (err) {
                return err;
            }
        },
        async save(payload) {
            try {
                const res = await axios.put(`/admin/setting/otp`, payload);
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
