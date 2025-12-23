import { defineStore } from 'pinia';
import axios from "axios";
import appService from "../services/appService";

export const useSmsGatewayStore = defineStore('smsGateway', {
    namespaced: true,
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

    actions: {
        async fetchLists(payload) {
            try {
                let url = "admin/setting/sms-gateway";
                if (payload) {
                    url = url + appService.requestHandler(payload);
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
                const res = await axios.put(`/admin/setting/sms-gateway`, payload.form);
                await this.fetchLists(payload.search);
                return res;
            } catch (err) {
                return err;
            }
        },
    },
});
