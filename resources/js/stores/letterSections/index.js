import { defineStore } from "pinia";
import axios from "axios";
import appService from "../../services/appService"; // Assuming you still need this service

export const useLetterSectionsStore = defineStore("letterSections", {
  state: () => ({
    lists: [],
    show: {},
  }),
  getters: {
    getLists: (state) => state.lists,
    getShow: (state) => state.show,
  },
  actions: {
    async saveLetterSection(payload, branch) {
      try {
        return await axios.post("admin/letter_section/" + branch, payload);
      } catch (err) {
        return err;
      }
    },

    async updateOrder(payload) {
      const item_one_id = payload.item_one.id;
      const item_two_id = payload.item_two.id;

      const item_one_order = payload.item_one.order;
      const item_two_order = payload.item_two.order;

      try {
        const response = await axios.post(
          `admin/letter_section/change_order/${item_one_id}/${item_two_id}`,
          {
            item_one_order: item_two_order,
            item_two_order: item_one_order,
          },
        );
        return response;
      } catch (err) {
        return err;
      }
    },

    async fetchLists(payload, branch) {
      try {
        let url = `admin/letter_section/${branch}?order_column=order&order_type=asc`;
        if (payload) {
          url += appService.requestHandler(payload);
        }
        const response = await axios.get(url);
        if (typeof payload?.vuex === "undefined" || payload.vuex === true) {
          // this.lists = response.data.data;

          // Ordena los datos por el campo 'order' de manera ascendente
          this.lists = response.data.data.sort((a, b) => a.order - b.order);
        }
        return response;
      } catch (err) {
        return err; // Re-throw the error for handling in the component
      }
    },
    async getLetterSectionById(payload) {
      try {
        const response = await axios.get(
          `admin/letter_section/show/${payload}`,
        );
        this.show = response.data.data; // Almacena la respuesta en el estado `show`
        return response;
      } catch (err) {
        return err;
      }
    },
    async updateLetterSection(payload) {
      try {
        const id = payload.get("id");
        console.log(`admin/letter_section/update/${id}`);
        return await axios.post(`admin/letter_section/update/${id}`, payload);

        // const response = await axios.put(`admin/letter_section/${id}`, {
        //     ...payload,
        //     name: payload.get("name"),
        //     status: payload.get("status"),
        //     order: payload.get("order"),
        // });

        //return response;
      } catch (err) {
        return err;
      }
    },
    async destroy(payload) {
      try {
        const response = await axios.delete(
          `admin/letter_section/${payload.id}`,
        );

        return response;
      } catch (err) {
        throw err;
      }
    },
  },
});
