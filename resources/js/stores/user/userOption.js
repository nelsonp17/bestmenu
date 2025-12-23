import { defineStore } from 'pinia';

export const useUserOptionStore = defineStore('userOption', {
    state: () => ({
        lists: '',
        selection: null,
    }),
    getters: {
        lists: (state) => state.lists,
        selection: (state) => state.selection,
    },
    actions: {
        save(context, payload) {
            context.commit('setLists', payload);
        },
        saveSelection(context, payload) {
            context.commit('setSelection', payload);
        },
    },
    mutations: {
        setLists(state, payload) {
            state.lists = payload;
        },
        setSelection(state, payload) {
            state.selection = payload;
        },
    },
});
