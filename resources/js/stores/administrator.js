import { defineStore } from 'pinia';
import axios from 'axios';
import appService from '../services/appService';

export const useAdministratorStore = defineStore('administrator', {
  state: () => ({
    lists: [],
    page: {},
    pagination: [],
    show: {},
    temp: {
      temp_id: null,
      isEditing: false,
    },
    myOrders: [],
    orderPage: {},
    orderPagination: [],
  }),
  getters: {
    getLists: (state) => state.lists,
    getPagination: (state) => state.pagination,
    getPage: (state) => state.page,
    getShow: (state) => state.show,
    getTemp: (state) => state.temp,
    getMyOrders: (state) => state.myOrders,
    getOrderPagination: (state) => state.orderPagination,
    getOrderPage: (state) => state.orderPage,
  },
  actions: {
    async fetchLists(payload) {
      try {
        let url = "admin/administrator";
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
        let url = "/admin/administrator";
        if (this.temp.isEditing) {
          method = axios.post;
          url = `/admin/administrator/${this.temp.temp_id}`;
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
        const res = await axios.delete(`admin/administrator/${payload.id}`);
        await this.fetchLists(payload.search);
        return res;
      } catch (err) {
        return err;
      }
    },
    async fetchShow(payload) {
      try {
        const res = await axios.get(`admin/administrator/show/${payload}`);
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
        let url = 'admin/administrator/export';
        if (payload) {
          url = url + appService.requestHandler(payload);
        }
        const res = await axios.get(url, { responseType: 'blob' });
        return res;
      } catch (err) {
        return err;
      }
    },
    async changePassword(payload) {
      try {
        const res = await axios.post(`/admin/administrator/change-password/${payload.id}`, payload.form);
        await this.fetchShow(payload.id);
        return res;
      } catch (err) {
        return err;
      }
    },
    async changeImage(payload) {
      try {
        const res = await axios.post(`/admin/administrator/change-image/${payload.id}`, payload.form, {
          headers: {
            "Content-Type": "multipart/form-data",
          },
        });
        this.show = res.data.data;
        return res;
      } catch (err) {
        return err;
      }
    },
    async myOrders(payload) {
      try {
        let url = `admin/administrator/my-order/${payload.id}`;
        if (payload.search) {
          url = url + appService.requestHandler(payload.search);
        }
        const res = await axios.get(url);
        
        if (typeof payload?.vuex === "undefined" || payload?.vuex === true) {
          this.myOrders = res.data.data;
          this.orderPage = res.data.meta;
          this.orderPagination = res.data;
        }

        return res;
      } catch (err) {
        return err;
      }
    }
  }
});
