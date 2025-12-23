import { defineStore } from "pinia";
import axios from "axios";
import appService from "../services/appService";

export const useItemExtraStore = defineStore("itemExtra", {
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
    async listsFn(payload) {
      try {
        let url = `admin/item/extra/${payload.id}`;
        if (payload) {
          url = url + appService.requestHandler(payload);
        }
        const res = await axios.get(url);
        this.lists = res.data.data;
        this.page = res.data.meta;
        this.pagination = res.data;
        return res;
      } catch (err) {
        return err;
      }
    },
    async save(payload) {
      try {
        let method = axios.post;
        let url = `/admin/item/extra/${payload.id}`;
        if (this.temp.isEditing) {
          method = axios.put;
          url = `/admin/item/extra/${payload.id}/${this.temp.temp_id}`;
        }
        const res = await method(url, payload.form);
        await this.listsFn(payload.search);
        return res;
      } catch (err) {
        throw err;
      }
    },
    editFn(payload) {
      this.temp.temp_id = payload;
      this.temp.isEditing = true;
    },
    async destroyFn(payload) {
      try {
        const res = await axios.delete(
          `admin/item/extra/${payload.item}/${payload.id}`,
        );
        await this.listsFn(payload.search);
        return res;
      } catch (err) {
        return err;
      }
    },
    async showFn(payload) {
      try {
        const res = await axios.get(
          `admin/item/extra/${payload.item}/show/${payload.id}`,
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
  },
});
