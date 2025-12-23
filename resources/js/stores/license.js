import { defineStore } from 'pinia';
import axios from "axios";

export const useLicenseStore = defineStore('license', {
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
                const res = await axios.get("admin/setting/license");
                this.lists = res.data.data;
                return res;
            } catch (err) {
                return err;
            }
        },
        async save(payload) {
            try {
                const res = await axios.put(`/admin/setting/license`, payload);
                this.lists = payload;
                return res;
            } catch (err) {
                return err;
            }
        },
    },
});
