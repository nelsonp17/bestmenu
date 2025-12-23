import { defineStore } from "pinia";
import appService from "../services/appService";
import axios from 'axios';

export const useBranchStore = defineStore("branch", {
  state: () => ({
    lists: [],
    page: {},
    pagination: [],

    listsPage: [],
    pagePage: {},
    paginationPage: [],

    show: {},
    temp: {
      temp_id: null,
      isEditing: false,
    },
    currentBranch: {},
  }),
  actions: {
    async fetchLists(params = "") {
      let request = appService.requestHandler(params);
      const res = await axios.get(`admin/administrations/branch/${request}`)
      const data = res.data;
      this.lists = data.data;
      this.page = data.meta;
      this.pagination = data.data;

      this.listsPage = data.data;
      this.pagePage = data.meta;
      this.paginationPage = data.data;

      return data.data;
    },

    async fetchListsPage(params = "") {
      let request = appService.requestHandler(params);
      const res = await axios.get(`admin/administrations/branch/${request}`)
      const data = res.data;
      this.listsPage = data.data;
      this.pagePage = data.meta;
      this.paginationPage = data.data;

      return data.data;
    },

    async save(data) {
      try {
        let res;

        if (this.temp.isEditing) {
          res = await axios.put(`admin/administrations/branch/${this.temp.temp_id}`, data.form)
          console.log(res);
        } else {
          res = await axios.post(`admin/administrations/branch/`, data.form)
        }

        await this.fetchLists(data.search);

        this.reset();

        return res;
      } catch (err) {
        throw err;
      }
    },

    async edit(branch) {
      this.temp = branch;
    },
    async destroy(data) {
      const res = await axios.delete(`admin/administrations/branch/${data.id}`)
      await this.fetchLists(data.search);
      return res;
    },
    async fetchShow(id) {
      const res = await axios.get(`admin/administrations/branch/show/${id}`)
      this.show = res.data.data;

      return this.show;
    },
    async reset() {
      this.temp.temp_id = null;
      this.temp.isEditing = false;
    },
  },
});
