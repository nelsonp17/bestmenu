import { defineStore } from 'pinia';
import axios from "axios";

export const useScheduleReservationStore = defineStore('scheduleReservation', {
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
                const res = await axios.get("admin/schedulereservation");
                this.lists = res.data.data;
                return res;
            } catch (err) {
                return err;
            }
        },
        async show(payload) {
            try {
                const res = await axios.get(`admin/schedulereservation/show/${payload}`);
                return res;
            } catch (err) {
                return err;
            }
        },
        async save() {
            try {
                const res = await axios.post(`admin/schedulereservation`);
                return res;
            } catch (err) {
                return err;
            }
        },
        async update(payload) {
            try {
                const res = await axios.put(`admin/schedulereservation/${payload.id}`, payload);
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
