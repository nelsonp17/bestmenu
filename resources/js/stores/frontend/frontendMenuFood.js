import { defineStore } from "pinia";
import axios from "axios";
import appService from "../../services/appService"; // Assuming you still need this service

export const useFrontendMenuFoodStore = defineStore("frontendMenuFood", {
  state: () => ({
    lists: [],
    popular: {},
  }),
  getters: {
    getLists: (state) => state.lists,
    getPopular: (state) => state.popular,
  },
  actions: {
    async fetchLists(payload) {
      try {
        let url = "frontend/menu-food";
        if (payload) {
          url += appService.requestHandler(payload);
        }
        const response = await axios.get(url);
        if (typeof payload?.vuex === "undefined" || payload.vuex === true) {
          this.lists = response.data.data;
        }
        return response;
      } catch (err) {
        return err; // Re-throw the error for handling in the component
      }
    },

    async fetchPopular(payload) {
      try {
        let url = "frontend/menu-food/popular-menu-foods";
        if (payload) {
          url += appService.requestHandler(payload);
        }
        const response = await axios.get(url);
        if (typeof payload?.vuex === "undefined" || payload.vuex === true) {
          this.popular = response.data.data;
        }
        return response;
      } catch (err) {
        return err; // Re-throw the error for handling in the component
      }
    },
  },
});
