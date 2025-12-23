import { defineStore } from 'pinia';
import axios from 'axios';
import appService from "../services/appService";

export const useEmployeeAddressStore = defineStore('employeeAddress', {
    state: () => ({
        lists: [],
        page: {},
        pagination: [],
        show: {},
        temp: {
            temp_id: null,
            isEditing: false,
        },
    }),
    actions: {
        async fetchLists(payload) {
            try {
                let url = `admin/employee/address/${payload.id}`;
                if (payload) {
                    url = url + appService.requestHandler(payload.search);
                }
                const res = await axios.get(url);
                if (typeof payload?.vuex === "undefined" || payload?.vuex === true) {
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
                let url = `/admin/employee/address/${payload.id}`;
                if (this.temp.isEditing) {
                    method = axios.put;
                    url = `/admin/employee/address/${payload.id}/${this.temp.temp_id}`;
                }
                const res = await method(url, payload.form);
                await this.fetchLists({id: payload.id, search: payload.search});
                this.reset();
                return res;
            } catch (err) {
                return err;
            }
        },
        edit(payload) {
            this.temp = { temp_id: payload, isEditing: true };
        },
        async destroy(payload) {
            try {
                const res = await axios.delete(`admin/employee/address/${payload.id}/${payload.addressId}`);
                await this.fetchLists({id: payload.id, search: payload.search});
                return res;
            } catch (err) {
                return err;
            }
        },
        async fetchShow(payload) {
            try {
                const res = await axios.get(`admin/employee/address/show/${payload.id}/${payload.addressId}`);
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
