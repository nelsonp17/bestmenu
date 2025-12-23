import { defineStore } from 'pinia';
import axios from 'axios';

export const useSiteAdministrationStore = defineStore('siteAdministration', {
    // State is a function that returns the initial state
    state: () => ({
        lists: [],
    }),

    // Getters are like computed properties for your store
    getters: {
        getLists: (state) => state.lists,
    },

    // Actions are where you define methods that can mutate the state
    actions: {
        async fetchLists(branch) {
            try {
                const res = await axios.get(`admin/administrations/site-admin/${branch}`);
                this.lists = res.data.data; // Directly mutate state
                return res; // Optionally return the response
            } catch (err) {
                return err; // Re-throw to allow components to handle it
            } finally {
            }
        },

        async save(obj = {}) {
            const { payload, branch } = obj;
            try {
                const res = await axios.put(`/admin/administrations/site-admin/${branch}`, payload);
                this.lists = payload;
                return res;
            } catch (err) {
                return err;
            } finally {
            }
        },
    },
});

