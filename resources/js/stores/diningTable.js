import { defineStore } from 'pinia';
import axios from 'axios';
import appService from '../services/appService';

export const useDiningTableStore = defineStore('diningTable', {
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
        let url = 'admin/dining-table';
        if (payload) {
          url = url + appService.requestHandler(payload);
        }
        const res = await axios.get(url);
        if (typeof payload?.vuex === 'undefined' || payload?.vuex === true) {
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
        let url = '/admin/dining-table';

        if (this.temp.isEditing) {
          method = axios.post;
          url = `/admin/dining-table/${this.temp.temp_id}`;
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
      this.temp = { temp_id: payload, isEditing: true };
    },
    async destroy(payload) {
      try {
        const res = await axios.delete(`admin/dining-table/${payload.id}`);
        await this.fetchLists(payload.search);
        return res;
      } catch (err) {
        return err;
      }
    },
    async fetchShow(payload) {
      try {
        const res = await axios.get(`admin/dining-table/show/${payload}`);
        this.show = res.data.data;
        return res;
      } catch (err) {
        return err;
      }
    },

    async changeImage(payload) {
      try {
        const res = await axios.post(
          `/admin/dining-table/change-image/${payload.id}`,
          payload.form,
          {
            headers: {
              'Content-Type': 'multipart/form-data',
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
      this.temp = { temp_id: null, isEditing: false };
    },
    async export(payload) {
      try {
        let url = 'admin/dining-table/export';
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
