import { defineStore } from 'pinia';
import axios from 'axios';
import appService from '../services/appService';

export const usePaymentMethodStore = defineStore('paymentMethod', {
    state: () => ({
        lists: [],
        page: {},
        pagination: [],
        show: {},
        temp: {
            temp_id: null,
            isEditing: false,
        }
    }),

    getters: {
        getLists: (state) => state.lists,
        getPagination: (state) => state.pagination,
        getPage: (state) => state.page,
        getShow: (state) => state.show,
        getTemp: (state) => state.temp,
        activePaymentMethods: (state) => {
            return state.lists.filter(list => list.status == true).map(list => list.name);
        }
    },

    actions: {
        async fetchLists(payload) {
            try {
                let url = `admin/payment-methods`;
                if (payload) {
                    url = url + appService.requestHandler(payload);
                }
                const res = await axios.get(url);

                if (typeof payload.vuex === "undefined" || payload.vuex === true) {
                    this.lists = res.data.data;
                    this.page = res.data.meta;
                    this.pagination = res.data;
                }
                return res;
            } catch (error) {
                console.error('Error fetching payment methods:', error);
                this.lists = [];
                this.page = {};
                this.pagination = [];
                throw error;
            }
        },

        async save(payload) {
            try {
                const res = await axios.post('/admin/payment-methods', payload.form);
                // await this.fetchLists(payload.search);
                this.reset();
                return res;
            } catch (error) {
                throw error;
            }
        },

        async destroy(payload) {
            try {
                const res = await axios.delete(`admin/payment-methods/${payload.id}`);
                // await this.fetchLists(payload.search);
                return res;
            } catch (error) {
                throw error;
            }
        },

        reset() {
            this.temp.temp_id = null;
            this.temp.isEditing = false;
        }
    }
});
