import { defineStore } from 'pinia';

export const useUserRestaurantNameStore = defineStore('userRestaurantName', {
    state: () => ({
        lists: '',
    }),
    getters: {
        lists: (state) => state.lists,
    },
    actions: {
        save(context, payload) {
            // console.log(payload);
            context.commit('setLists', payload);
        },
    },
    mutations: {
        setLists(state, payload) {
            state.lists = payload;
        },
        resetLists(state) {
            state.lists = '';
        },
    },
});
