import { defineStore } from 'pinia';
import axios from 'axios';

export const useTimezoneStore = defineStore('timezone', {
    state: () => ({
        lists: []
    }),
    getters: {
        getLists: (state) => state.lists,
    },
    actions: {
        async fetchLists() {
            try {
                const res = await axios.get('admin/timezone');
                this.lists = res.data.data;
                return res;
            } catch (err) {
                return err;
            }
        }
    },
});
