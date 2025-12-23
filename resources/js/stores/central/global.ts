import { defineStore } from 'pinia';

interface GlobalState {
    lists: Record<string, any>; // Ajusta el tipo según la estructura de tus listas
}

export const useGlobalStore = defineStore('global', {
    state: (): GlobalState => ({
        lists: {},
    }),
    getters: {
        getLists: (state) => state.lists,
    },
    actions: {
        async init(payload: Record<string, any>): Promise<Record<string, any>> {
            return new Promise((resolve, reject) => {
                if (typeof payload === 'object') {
                    this.initMutation(payload);
                    resolve(payload);
                } else {
                    reject('object not found');
                }
            });
        },
        async set(payload: Record<string, any>): Promise<Record<string, any>> {
            return new Promise((resolve, reject) => {
                if (typeof payload === 'object') {
                    this.listsMutation(payload);
                    resolve(payload);
                } else {
                    reject('object not found');
                }
            });
        },
        initMutation(payload: Record<string, any>): void {
            if (typeof payload === 'object') {
                for (const key in payload) {
                    if (payload.hasOwnProperty(key)) {
                        if (!this.lists[key]) {
                            this.lists[key] = payload[key];
                        }
                    }
                }
            }
        },
        listsMutation(payload: Record<string, any>): void {
            if (typeof payload === 'object') {
                for (const key in payload) {
                    if (payload.hasOwnProperty(key)) {
                        this.lists[key] = payload[key];
                    }
                }
            }
        },
    },
});