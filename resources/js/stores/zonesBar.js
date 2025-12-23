import { defineStore } from "pinia";
import axios from "axios";
import appService from "../services/appService";

export const useZonesBarStore = defineStore("zonesBar", {
  state: () => ({
    lists: [],
    pagination: {},
    page: {},
    show: {},
    temp: {
      temp_id: null,
      isEditing: false,
    },
    branch_id: null,
  }),
  actions: {
    async fetchLists(payload = {}, branch) {
      try {
        let url = `admin/zone_bar/${branch}`;
        if (payload) {
          url = url + appService.requestHandler(payload);
        }
        const response = await axios.get(url);

        this.lists = response.data.data;
        this.page = response.data.meta;
        this.pagination = response.data;
        this.branch_id = branch;

        return response;
      } catch (error) {
        throw error;
      }
    },
    async save(payload) {
      try {
        //const method = this.temp.isEditing ? axios.put : axios.post;
        if (this.temp.isEditing) {
          payload.form._method = "PUT";
        }
        const url = this.temp.isEditing
          ? `/admin/zone_bar/${this.temp.tempId}`
          : "/admin/zone_bar";

        const response = await axios.post(url, payload.form, {
          headers: { "Content-Type": "multipart/form-data" },
        });

        await this.fetchLists(payload.search, this.branch_id);
        this.reset();

        return response;
      } catch (error) {
        throw error;
      }
    },
    async checkIfZoneDeleted(name, branchId = null){
        try{
            // let url = "admin/zone_bar/check_if_zone_deleted?name=" + name;
            // if (branchId) {
            //     url += "&branch_id=" + branchId;
            // }

            const res = await axios.post("admin/zone_bar/check_if_zone_deleted", {
              branch_id: branchId,
              name: name,
            });
            return res;
        }catch(err){
            return err;
        }
    },
    async restore(name, branchId, searchPayload = null){
        try{
            const res = await axios.post("admin/zone_bar/restore", {
              branch_id: branchId,
              name: name,
            });

            // Si se proporciona searchPayload, actualizar la lista
            if (searchPayload) {
                const listRes = await this.fetchLists(searchPayload, branchId);
                return listRes;
            }

            return res;
        }catch(err){
            return err;
        }
    },
    edit(payload) {
      this.temp = payload;
    },
    async destroy(payload) {
      try {
        const response = await axios.delete(`admin/zone_bar/${payload.id}`);
        await this.fetchLists(payload.search, this.branch_id);
        return response;
      } catch (error) {
        throw error;
      }
    },
    async fetchShow(payload) {
      try {
        const response = await axios.get(`admin/zone_bar/show/${payload}`);
        this.show = response.data.data;
        return response;
      } catch (error) {
        throw error;
      }
    },
    reset() {
      this.temp.temp_id = null;
      this.temp.isEditing = false;
    },
  },
});

