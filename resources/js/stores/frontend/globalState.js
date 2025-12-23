import { defineStore } from 'pinia';

export const useGlobalStateStore = defineStore('globalState', {
    state: () => ({
        lists: {},
        isLoading: true,
    }),
    getters: {
        getLists: (state) => state.lists,
    },
    actions: {
        async initialize(payload) {
            if (typeof payload === 'object') {
                this.lists = payload;
                return payload;
            } else {
                throw new Error('Object not found');
            }
        },
        async set(payload) {
            if (typeof payload === 'object') {
                this.lists = payload;
                return payload;
            } else {
                throw new Error('Object not found');
            }
        },
    },
});
