import { defineStore } from "pinia";
import axios from "axios";
import appService from "../services/appService";

export const useMenuFoodSaladStore = defineStore("menuFoodSalad", {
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
      let url = `admin/menu-food/salad/${payload.id}`;

      if (payload) {
        url = url + appService.requestHandler(payload);
      }

      const res = await axios.get(url);

      this.lists = res.data.data;
      this.page = res.data.meta;
      this.pagination = res.data;

      return res;
    },

    async save(payload) {
      try {
        let method = axios.post;
        let url = `admin/menu-food/salad/${payload.id}`;
        if (this.temp.isEditing) {
          method = axios.put;
          url = `admin/menu-food/salad/${payload.id}/${this.temp.temp_id}`;
        }
        const res = await method(url, payload.form);
        await this.fetchLists(payload.search);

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
        const res = await axios.delete(
          `admin/menu-food/salad/${payload.item}/${payload.id}`,
        );
        await this.fetchLists(payload.search);
        return res;
      } catch (err) {
        throw err;
      }
    },
    async fetchShow(payload) {
      try {
        const res = await axios.get(
          `admin/menu-food/salad/${payload.item}/show/${payload.id}`,
        );
        this.show = res.data.data;
        return res;
      } catch (err) {
        return err;
      }
    },
    resetTemp() {
      this.temp = { temp_id: null, isEditing: false };
    },
  },
});
