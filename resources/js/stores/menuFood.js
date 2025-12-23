import { defineStore } from "pinia";
import axios from "axios";
import appService from "../services/appService";

export const useMenuFoodStore = defineStore("menuFood", {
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
        let url = "admin/menu-food";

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

    async offerSelect(payload) {
      try {
        let url = "admin/menu-food";
        if (payload) {
          url = url + appService.requestHandler(payload);
        }
        const res = await axios.get(url);
        return res;
      } catch (err) {
        return err;
      }
    },
    async save(payload) {
      try {
        let method = axios.post;
        let url = "/admin/menu-food";
        if (this.temp.isEditing) {
          method = axios.post;
          url = `/admin/menu-food/${this.temp.temp_id}`;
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
        const res = await axios.delete(`admin/menu-food/${payload.id}`);
        await this.fetchLists(payload.search);
        return res;
      } catch (err) {
        return err;
      }
    },
    async fetchShow(payload) {
      try {
        const res = await axios.get(`admin/menu-food/show/${payload}`);
        this.show = res.data.data;
        return res;
      } catch (err) {
        return err;
      }
    },
    async changeImage(payload) {
      try {
        const res = await axios.post(
          `/admin/menu-food/change-image/${payload.id}`,
          payload.form,
          {
            headers: {
              "Content-Type": "multipart/form-data",
            },
          },
        );
        this.show = res.data.data;
        return res;
      } catch (err) {
        return err;
      }
    },
    async setMainImage() {
      try {
        const res = await axios.put(
          `admin/menu-food/selected-image/${this.show.id}`,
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
        const res = await axios.post("admin/menu-food/export", payload, {
          responseType: "blob"
        });
        return res;
      } catch (err) {
        return err;
      }
    },
    async checkIfMenuFoodDeleted(name, branchId = null){
      try{
        let url = "/admin/menu-food/check_if_item_deleted/?name=" + name;
        if (branchId) {
          url += "&branch_id=" + branchId;
        }

        const res = await axios.get(url);
        return res;
      }catch(err){
        return err;
      }
    },
    async restore(name, searchPayload = null, branchId = null){
      try{
        let url = "/admin/menu-food/restore/?name=" + name;
        if (branchId) {
          url += "&branch_id=" + branchId;
        }

        const res = await axios.get(url);

        // Si se proporciona searchPayload, actualizar la lista
        if (searchPayload) {
          const listRes = await this.fetchLists(searchPayload);
          return listRes;
        }

        return res;
      }catch(err){
        return err;
      }
    },
  },
});
