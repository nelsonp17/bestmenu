import { defineStore } from 'pinia';
import axios from 'axios';
import appService from '../services/appService';

export const useItemAttributeStore = defineStore('itemAttribute', {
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
        getTemp: (state) => state.temp
    },

    actions: {
        async fetchLists(payload, branch) {
            try {
                if (!branch) {
                    console.warn('Branch ID no está disponible para cargar atributos');
                    return;
                }

                let url = `admin/setting/item-attribute/${branch}`;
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
                console.error('Error al cargar atributos:', error);
                this.lists = [];
                this.page = {};
                this.pagination = [];
                throw error;
            }
        },

        async save(payload, branch) {
            try {
                let method = axios.post;
                let url = "/admin/setting/item-attribute";

                if (this.temp.isEditing) {
                    method = axios.put;
                    url = `/admin/setting/item-attribute/${this.temp.temp_id}`;
                } else {
                    url = url + `/${branch}`;
                }

                payload.form.branch_id = branch
                const res = await method(url, payload.form);
                await this.fetchLists(payload.search, branch);
                this.reset();
                return res;
            } catch (error) {
                throw error;
            }
        },

        edit(payload) {
            this.temp.temp_id = payload;
            this.temp.isEditing = true;
        },

        async destroy(payload) {
            try {
                const res = await axios.delete(`admin/setting/item-attribute/${payload.id}`);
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
