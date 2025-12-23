import { defineStore } from 'pinia';
import axios from 'axios';
import appService from '../services/appService';

export const useLanguageStore = defineStore('language', {
    state: () => ({
        lists: [],
        page: {},
        pagination: [],
        show: {},
        temp: {
            temp_id: null,
            isEditing: false,
        },
        fileList: [],
        fileText: {}
    }),
    actions: {
        async fetchLists(payload) {
        try {
            let url = "admin/setting/language";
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
            let method = axios.post;
            let url = "/admin/setting/language";
            if (this.temp.isEditing) {
            method = axios.post;
            url = `/admin/setting/language/update/${this.temp.temp_id}`;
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
        this.temp.temp_id = payload;
        this.temp.isEditing = true;
        },
        async destroy(payload) {
        try {
            const res = await axios.delete(`admin/setting/language/${payload.id}`);
            await this.fetchLists(payload.search);
            return res;
        } catch (err) {
            return err;
        }
        },
        async fetchShow(payload) {
        try {
            const res = await axios.get(`admin/setting/language/show/${payload}`);
            this.show = res.data.data;
            return res;
        } catch (err) {
            return err;
        }
        },
        async fetchFileList(payload) {
        try {
            let url = `/admin/setting/language/file-list/${payload}`;
            const res = await axios.get(url);
            this.fileList = res.data.data;
            return res;
        } catch (err) {
            return err;
        }
        },
        async fetchFileText(payload) {
        try {
            let url = `/admin/setting/language/file-text`;
            const res = await axios.post(url, payload);
            this.fileText = res.data;
            return res;
        } catch (err) {
            return err;
        }
        },
        async fileStore(payload) {
        try {
            let url = `/admin/setting/language/file-text/store`;
            const res = await axios.post(url, payload);
            this.resetFileText();
            return res;
        } catch (err) {
            return err;
        }
        },
        reset() {
        this.temp.temp_id = null;
        this.temp.isEditing = false;
        },
        resetFileText() {
        this.fileText = {};
        },
    },
});
