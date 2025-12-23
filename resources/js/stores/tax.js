import { defineStore } from 'pinia';
import axios from 'axios';
import appService from "../services/appService";

export const useTaxStore = defineStore('tax', {
    namespaced: true,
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
                let url = "admin/setting/tax";
                if (payload) {
                    url = url + appService.requestHandler(payload);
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
                let url = "/admin/setting/tax";
                if (this.temp.isEditing) {
                    method = axios.put;
                    url = `/admin/setting/tax/${this.temp.temp_id}`;
                }
                const res = await method(url, payload.form);
                await this.fetchLists(payload.search);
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
                const res = await axios.delete(`admin/setting/tax/${payload.id}`);
                await this.fetchLists(payload.search);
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
