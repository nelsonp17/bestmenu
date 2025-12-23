import { defineStore } from 'pinia';
import axios from 'axios';

export const useUserItemsStore = defineStore('userItems', {
    state: () => ({
        lists: [],
    }),
    getters: {
        list: (state) => state.lists,
    },
});
