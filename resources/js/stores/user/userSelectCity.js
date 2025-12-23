import { defineStore } from 'pinia';

export const useUserSelectCityStore = defineStore('userSelectCity', {
    state: () => ({
        city: '',
        modalCity: false,
    }),
    getters: {
        city: (state) => state.city,
        modalCity: (state) => state.modalCity,
    },
    actions: {
        saveCity(context, payload) {
            // console.log(payload);
            this.city = payload; // Use `this` to directly access state
        },
    },
    mutations: {
        openModalCity(state) {
            state.modalCity = true;
        },
        closeModalCity(state) {
            state.modalCity = false;
        },
    },
});
