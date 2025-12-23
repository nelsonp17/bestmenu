import { defineStore } from 'pinia';
import axios from 'axios';
import appService from "../services/appService";


export const useTableOrderStore = defineStore('tableOrder', {
    namespaced: true,
    state: () => ({
        lists: [],
        page: {},
        pagination: [],
        show: {},
        orderItems: {},
        orderBranch: {},
        orderUser: {},
        orderAddress: {},
        temp: {
            temp_id: null,
            isEditing: false,
        },
    }),
    actions: {
        async fetchLists(payload) {
            try {
                let url = 'admin/table-orders';
                if (payload) {
                    url = url + appService.requestHandler(payload);
                }
                const res = await axios.get(url);

                
                if (typeof payload?.vuex === "undefined" || payload?.vuex === true) {
                    this.lists = res.data.data;
                    this.page = {
                        current_page: res.data.current_page,
                        from: res.data.from,
                        last_page: res.data.last_page,
                        path: res.data.path,
                        per_page: res.data.per_page,
                        to: res.data.to,
                        total: res.data.total,
                        last_page_url: res.data.last_page_url,
                        prev_page_url: res.data.prev_page_url,

                    };
                    this.pagination = res.data;
                }
                return res;
            } catch (err) {
                return err;
            }
        },
        async save(payload) {
            try {
                const res = await axios.post("admin/table-order", payload);
                return res;
            } catch (err) {
                return err;
            }
        },
        async fetchshow(payload) {
            try {
                const res = await axios.get(`admin/table-orders/show/${payload}`);
                this.show = res.data.data;
                this.orderItems = res.data.data.order_items;
                this.orderBranch = res.data.data.branch;
                this.orderUser = res.data.data.user;
                this.orderAddress = res.data.data.order_address;
                return res;
            } catch (err) {
                return err;
            }
        },
        async destroy(payload) {
            try {
                const res = await axios.delete(`admin/pos-order/${payload}`);
                await this.fetchLists();
                return res;
            } catch (err) {
                return err;
            }
        },
        async changeStatus(payload) {
            try {
                const res = await axios.post(`admin/table-orders/change-status/${payload.id}`, payload);
                this.show = res.data.data;
                return res;
            } catch (err) {
                return err;
            }
        },
        async changePaymentStatus(payload) {
            try {
                const res = await axios.post(`admin/table-orders/change-payment-status/${payload.id}`, payload);
                this.show = res.data.data;
                return res;
            } catch (err) {
                return err;
            }
        },
        async tokenCreate(payload) {
            try {
                const res = await axios.post(`admin/table-order/token-create/${payload.id}`, payload);
                this.show = res.data.data;
                return res;
            } catch (err) {
                return err;
            }
        },
        reset() {
            this.temp = { temp_id: null, isEditing: false };
        },
        async export(payload) {
            try {
                let url = 'admin/table-order/export';
                if (payload) {
                    url = url + appService.requestHandler(payload);
                }
                const res = await axios.get(url, { responseType: 'blob' });
                return res;
            } catch (err) {
                return err;
            }
        },
    },
});
