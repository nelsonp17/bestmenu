import { defineStore } from 'pinia';
import axios from 'axios';
import appService from '../services/appService';

export const useOfferStore = defineStore('offer', {
  state: () => ({
    lists: [],
    offerItems: [],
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
    getOfferItems: (state) => state.offerItems,
    getPagination: (state) => state.pagination,
    getPage: (state) => state.page,
    getShow: (state) => state.show,
    getTemp: (state) => state.temp,
  },
  actions: {
    async fetchLists(payload) {
      if(payload.branch_id === undefined) return;
      try {
        let url = 'admin/offer';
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
        let url = '/admin/offer';
        if (this.temp.isEditing) {
          method = axios.post;
          url = `/admin/offer/${this.temp.temp_id}`;
        }
        const res = await method(url, payload.form);
        await this.fetchLists(payload.search);
        this.reset();
        return res;
      } catch (err) {
        throw err;
      }
    },
    edit(payload) {
      this.temp.temp_id = payload;
      this.temp.isEditing = true;
    },
    async destroy(payload) {
      try {
        const res = await axios.delete(`admin/offer/${payload.id}`);
        await this.fetchLists(payload.search);
        return res;
      } catch (err) {
        return err;
      }
    },
    async fetchShow(payload) {
      try {
        const res = await axios.get(`admin/offer/show/${payload}`);
        this.show = res.data.data;
        return res;
      } catch (err) {
        return err;
      }
    },
    async changeImage(payload) {
      try {
        const res = await axios.post(
          `/admin/offer/change-image/${payload.id}`,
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
        let url = 'admin/offer/export';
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
