import { defineStore } from "pinia";
import appService from "../services/appService";
import { useBranchStore } from '@/stores/branch'

// Convención: 'use' + NombreDelStore + 'Store'
export const useBackendGlobalStateStore = defineStore("backendGlobalState", {
  state: () => ({
    branches: [],
    branchShow: {},
    branchStore: useBranchStore(),
  }),

  getters: {
    // Los getters en Pinia reciben el estado como primer argumento
    getBranches: (state) => state.branches,
    getBranchShow: (state) => state.branchShow,
  },

  actions: {
    async fetchBranches(payload) {
      let params = payload;
      if (
        payload &&
        typeof payload === "object" &&
        Object.keys(payload).length > 0
      ) {
        params = appService.requestHandler(payload);
      }

      try {
        this.branches = await this.branchStore.fetchLists();
        return this.branches;
      } catch (error) {
        console.error("Error fetching branches:", error);
        throw error;
      }
    },

    async fetchBranchShow(id) {
      try {
        const res = await this.branchStore.fetchShow(id);
        this.branchShow = res;
        return res;
      } catch (error) {
        console.error(`Error fetching branch with id ${id}:`, error);
        throw error;
      }
    },
  },
});
