import { defineStore } from 'pinia';
import axios from 'axios';

export const useTableDiningOrderStore = defineStore('tableDiningOrder', {
    state: () => ({
        show: {},
        orderItems: {},
        orderBranch: {},
        orderUser: {},
    }),
    getters: {
        getShow: (state) => state.show,
        getOrderItems: (state) => state.orderItems,
        getOrderBranch: (state) => state.orderBranch,
        getOrderUser: (state) => state.orderUser,
    },
    actions: {
        async saveOrder(payload) {
            try {
                const response = await axios.post('table/dining-order', payload);
                return response;
            } catch (err) {
                return err; // Re-throw for handling in the component
            }
        },
        async fetchOrder(orderId) {
            try {
                const response = await axios.get(`table/dining-order/show/${orderId}`);
                this.show = response.data.data;
                this.orderItems = response.data.data.order_items;
                this.orderBranch = response.data.data.branch;
                this.orderUser = response.data.data.user;
                return response;
            } catch (err) {
                return err; // Re-throw for handling in the component
            }
        },
    },
});
