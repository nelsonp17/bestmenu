import { defineStore } from 'pinia';

export const useUserRestaurantStore = defineStore('userRestaurant', {
    state: () => ({
        restaurantId: null,
        restaurantTableId: null,
    }),
    getters: {
        restaurantId: (state) => state.restaurantId,
        restaurantTableId: (state) => state.restaurantTableId,
    },
    actions: {
    },
    mutations: {
        setRestaurantId(state, payload) {
            state.restaurantId = payload;
        },
        setRestaurantTableId(state, payload) {
            state.restaurantTableId = payload;
        },
    },
});
