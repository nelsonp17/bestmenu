import { defineStore } from 'pinia';
import axios from 'axios';

export const useUserReservesStore = defineStore('userReserves', {
    state: () => ({
        lists: [
            {
                id: 1,
                date: '01-01-2024',
                time: '12:00',
                restaurant: 'Restaurant Test',
                phone: '+1234567',
                diners: 14,
                zone: 3,
                client_observations: 'This is a Test',
                state: 5,
            },
        ],
        page: {},
        pagination: [],
        show: {},
        temp: {
            temp_id: null,
            isEditing: false,
        },
    }),
    getters: {
        lists: (state) => state.lists,
        pagination: (state) => state.pagination,
        page: (state) => state.page,
    },
    actions: {
        async fetchLists() {
            // Replace with your actual API call
            const response = await axios.get('/api/user-reserves');
            this.lists = response.data;
        },
    },
    mutations: {
        setLists(state, payload) {
            state.lists = payload;
        },
        setPagination(state, payload) {
            state.pagination = payload;
        },
        setPage(state, payload) {
            state.page = payload;
        },
        setShow(state, payload) {
            state.show = payload;
        },
        // Add mutation for temp state if needed
    },
});
