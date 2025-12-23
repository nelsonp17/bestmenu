import { defineStore } from 'pinia';
import axios from "axios";
import appService from "../services/appService";

export const useCustomerAddressStore = defineStore('customerAddress', {
    state: () => ({
        lists: [],
        page: {},
        pagination: [],
        show: {},
        temp: {
            temp_id: null,
            isEditing: false,
        },
        id: "",
    }),
    actions: {
        async fetchLists(payload) {
            try {
                let url = `admin/customer/address/${payload.id}`;
                if (payload) {
                    url = url + appService.requestHandler(payload.search);
                }
                const res = await axios.get(url);
                if (
                    typeof payload?.vuex === "undefined" ||
                    payload?.vuex === true
                ) {
                    this.lists = res.data.data;
                    this.page = res.data.meta;
                    this.pagination = res.data;
                }
                return res;
            } catch (err) {
                return err;
            }
        },
        async save(payload) {
            try {
                let method = axios.post;
                let url = `/admin/customer/address/${payload.id}`;
                if (this.temp.isEditing) {
                    method = axios.put;
                    url = `/admin/customer/address/${payload.id}/${this.temp.temp_id}`;
                }
                console.log('Datos enviados en la solicitud:', payload.form);
                const res = await method(url, payload.form);
                await this.fetchLists({id: payload.id, search: payload.search});
                return res;
            } catch (err) {
                console.log(err);
                return err;
            } finally {
                this.reset();
            }
        },
        edit(payload) {
            this.temp = { temp_id: payload, isEditing: true };
        },
        async destroy(payload) {
            try {
                const res = await axios.delete(`admin/customer/address/${payload.id}/${payload.addressId}`);
                await this.fetchLists({id: payload.id, search: payload.search});
                return res;
            } catch (err) {
                return err;
            }
        },
        async fetchShow(payload) {
            try {
                const res = await axios.get(`admin/customer/address/show/${payload.id}/${payload.addressId}`);
                this.show = res.data.data;
                return res;
            } catch (err) {
                return err;
            }
        },
        reset() {
            this.temp = { temp_id: null, isEditing: false };
        },
    },
});
