import { defineStore } from "pinia";
import axios from "axios";
import appService from "../services/appService";
import { useAuthStore } from "./auth";

export const useDashboardStore = defineStore("dashboard", {
  state: () => ({
    totalSales: [],
    totalOrders: [],
    totalCustomers: [],
    totalMenuItems: [],
    salesSummary: [],
    customerStates: [],
    mostPopularItems: [],
    latestOffers: [],
    authStore: useAuthStore(),
  }),

  getters: {
    // Getters in Pinia receive the state as the first argument
    // Or you can directly access state properties via `this` in actions
    // For consistency with Vuex, this format is fine, but often not strictly necessary
    // if you're just returning a state property.
    getTotalSales: (state) => state.totalSales,
    getTotalOrders: (state) => state.totalOrders,
    getTotalCustomers: (state) => state.totalCustomers,
    getTotalMenuItems: (state) => state.totalMenuItems,
    getSalesSummary: (state) => state.salesSummary,
    getCustomerStates: (state) => state.customerStates,
    getMostPopularItems: (state) => state.mostPopularItems,
    getLatestOffers: (state) => state.latestOffers,
  },

  actions: {
    async fetchTotalSales(payload) {
      if(this.authStore.authStatus === false) return null;
      try {
        let url = "admin/dashboard/total-sales";
        if (payload) {
          url = url + appService.requestHandler(payload);
        }
        const res = await axios.get(url);
        this.totalSales = res?.data?.data; // Direct state mutation
        return res;
      } catch (err) {
        console.error("Error fetching total sales:", err);
        return err; // Re-throw to allow component to handle
      }
    },
    async fetchTotalOrders(payload) {
      if(this.authStore.authStatus === false) return null;
      try {
        let url = "admin/dashboard/total-orders";
        if (payload) {
          url = url + appService.requestHandler(payload);
        }
        const res = await axios.get(url);
        this.totalOrders = res?.data?.data;
        return res;
      } catch (err) {
        console.error("Error fetching total orders:", err);
        return err;
      }
    },
    async fetchTotalCustomers(payload) {
      if(this.authStore.authStatus === false) return null;
      try {
        let url = "admin/dashboard/total-customers";
        if (payload) {
          url = url + appService.requestHandler(payload);
        }
        const res = await axios.get(url);
        this.totalCustomers = res?.data?.data;
        return res;
      } catch (err) {
        console.error("Error fetching total customers:", err);
        return err;
      }
    },
    async fetchTotalMenuItems(payload) {
      if(this.authStore.authStatus === false) return null;
      try {
        let url = "admin/dashboard/total-menu-items";
        if (payload) {
          url = url + appService.requestHandler(payload);
        }
        const res = await axios.get(url);
        this.totalMenuItems = res?.data?.data;
        return res;
      } catch (err) {
        console.error("Error fetching total menu items:", err);
        return err;
      }
    },
    async fetchSalesSummary(payload) {
      if(this.authStore.authStatus === false) return null;
      try {
        let url = "admin/dashboard/sales-summary";
        if (payload) {
          url = url + appService.requestHandler(payload);
        }
        const res = await axios.get(url);
        this.salesSummary = res?.data?.data;
        return res;
      } catch (err) {
        console.error("Error fetching sales summary:", err);
        return err;
      }
    },
    async fetchCustomerStates(payload) {
      if(this.authStore.authStatus === false) return null;
      try {
        let url = "admin/dashboard/customer-states";
        if (payload) {
          url = url + appService.requestHandler(payload);
        }
        const res = await axios.get(url);
        this.customerStates = res?.data?.data;
        return res;
      } catch (err) {
        console.error("Error fetching customer states:", err);
        return err;
      }
    },

    async fetchMostPopularItems() {
      if(this.authStore.authStatus === false) return null;
      // Payload is not used here
      try {
        const res = await axios.get("admin/dashboard/popular-items");
        this.mostPopularItems = res?.data?.data;
        return res;
      } catch (err) {
        console.error("Error fetching most popular items:", err);
        return err;
      }
    },

    async fetchLatestOffers() {
      if(this.authStore.authStatus === false) return null;
      try {
        const res = await axios.get("admin/offer", {
          params: {
            limit: 4,
            orderColumn: "created_at",
            orderType: "desc",
          },
        });
        this.latestOffers = res?.data?.data || [];
        console.log(this.latestOffers);
        return res;
      } catch (err) {
        console.error("Error fetching latest offers:", err);
        return err;
      }
    },
  },
  // Mutations are not needed in Pinia as actions can directly mutate the state.
});
