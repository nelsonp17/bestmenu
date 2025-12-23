import { defineStore } from 'pinia';
import axios from "axios";
import appService from "../services/appService";

export const useMyOrderDetailsStore = defineStore('myOrderDetails', {
    namespaced: true,
    state: () => ({
        orderDetails: {},
        orderItems: {},
        orderBranch: {},
        orderUser: {},
        orderAddress: {},
    }),
    getters: {
        getOrderDetails: (state) => state.orderDetails,
        getOrderItems: (state) => state.orderItems,
        getOrderBranch: (state) => state.orderBranch,
        getOrderUser: (state) => state.orderUser,
        getOrderAddress: (state) => state.orderAddress,
    },
    actions: {
        async orderDetails(payload) {
            try {
                const res = await axios.get(`admin/my-order/show/${payload.id}/${payload.orderId}`);
                this.orderDetails = res.data.data;
                this.orderItems = res.data.data.order_items;
                this.orderBranch = res.data.data.branch;
                this.orderUser = res.data.data.user;
                this.orderAddress = res.data.data.order_address;
                return res;
            } catch (err) {
                return err;
            }
        },
    },
    mutations: {
        orderDetails: function (state, payload) {
            state.orderDetails = payload;
        },
        orderItems: function (state, payload) {
            state.orderItems = payload;
        },
        orderBranch: function (state, payload) {
            state.orderBranch = payload;
        },
        orderUser: function (state, payload) {
            state.orderUser = payload;
        },
        orderAddress: function (state, payload) {
            state.orderAddress = payload;
        },
    },
});
