import { defineStore } from 'pinia';
import axios from 'axios';
import appService from '../services/appService';

export const useItemStore = defineStore('item', {
  state: () => ({
    lists: [],
    itemAll: [],
    page: {},
    pagination: [],
    show: {},
    temp: {
      temp_id: null,
      isEditing: false,
    },
  }),
  getters: {
    getLists: (state) => state.lists,
    getPagination: (state) => state.pagination,
    getPage: (state) => state.page,
    getShow: (state) => state.show,
    getTemp: (state) => state.temp,
  },
  actions: {
    async fetchAll(branchId = null) {
      try {
        let url = 'admin/item';
        if (branchId) {
          url += `?branch_id=${branchId}`;
        }

        const res = await axios.get(url);
        this.itemAll = res.data.data;
        return res;
      } catch (err) {
        return err;
      }
    },
    async fetchLists(payload) {
      try {
        let url = 'admin/item';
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
        let url = '/admin/item';
        if (this.temp.isEditing) {
          method = axios.post;
          url = `/admin/item/${this.temp.temp_id}`;
        }
        const res = await method(url, payload.form);
        await this.fetchLists(payload.search);
        this.reset();
        return res;
      } catch (err) {
        throw err;
      }
    },
    async checkIfItemDeleted(name, branchId = null){
      try{
        let url = "/admin/item/check_if_item_deleted/?name=" + name;
        if (branchId) {
          url += "&branch_id=" + branchId;
        }

        const res = await axios.get(url);
        return res;
      }catch(err){
        return err;
      }
    },
    async restore(name, searchPayload = null){
      try{
        const res = await axios.get("/admin/item/restore/?name=" + name);

        // Si se proporciona searchPayload, actualizar la lista
        if (searchPayload) {
          const listRes = await this.fetchLists(searchPayload);
          return listRes;
        }

        return res;
      }catch(err){
        return err;
      }
    },
    edit(payload) {
      this.temp.temp_id = payload;
      this.temp.isEditing = true;
    },
    async destroy(payload) {
      try {
        const res = await axios.delete(`admin/item/${payload.id}`);
        await this.fetchLists(payload.search);
        return res;
      } catch (err) {
        return err;
      }
    },
    async fetchShow(payload) {
      try {
        const res = await axios.get(`admin/item/show/${payload}`);
        this.show = res.data.data;
        return res;
      } catch (err) {
        return err;
      }
    },
    async changeImage(payload) {
      try {
        const res = await axios.post(
          `/admin/item/change-image/${payload.id}`,
          payload.form,
          {
            headers: {
              "Content-Type": "multipart/form-data",
            },
          }
        );
        this.show = res.data.data;
        return res;
      } catch (err) {
        return err;
      }
    },
    reset() {
      this.temp.temp_id = null;
      this.temp.isEditing = false;
    },
    async export(payload) {
      try {
        let url = 'admin/item/export';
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
