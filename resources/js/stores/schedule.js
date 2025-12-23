import { defineStore } from 'pinia';
import axios from "axios";

export const useScheduleStore = defineStore('schedule', {
    namespaced: true,
    state: () => ({
        lists: []
    }),

    getters: {
        getList: (state) => state.lists,
        getListConverted: (state) => state.lists
    },

    actions: {
        async lists() {
            try {
                const res = await axios.get("admin/opening_hours/1");
                this.lists = res.data.data;
                return res;
            } catch (err) {
                return err;
            }
        },
        async save(payload) {
            try {
                const res = await axios.post(`admin/scheduleopeninghour/array`, payload);
                return res;
            } catch (err) {
                return err;
            }
        }
    },
    mutations: {
        listsMutation(payload) {
            const days = payload.sort((a, b) => {
                if (a.id < b.id) {
                    return -1;
                } else if (a.id > b.id) {
                    return 1;
                }
                return 0
            });
            this.lists = days;
        }
    }
});
