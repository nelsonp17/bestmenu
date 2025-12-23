import { defineStore } from "pinia";
import axios from "axios";
import appService from "../services/appService";

export const useReserveStore = defineStore("reserve", {
  state: () => ({
    lists: [],
    page: {},
    pagination: [],
    show: {},
    temp: {
      temp_id: null,
      isEditing: false,
      originalStatus: null,
    },
  }),
  actions: {
    async fetchLists(payload) {
      try {
        let url = "admin/reserve";
        if (payload) {
          url = url + appService.requestHandler(payload);
        }
        const res = await axios.get(url);
        if (typeof payload?.vuex === "undefined" || payload?.vuex === true) {
          this.lists = res.data.data;
          this.page = {
            current_page: res.data.current_page,
            last_page: res.data.last_page,
            total: res.data.total,
            per_page: res.data.per_page,
            from: res.data.from,
            to: res.data.to,
            prev_page_url: res.data.prev_page_url,
            next_page_url: res.data.next_page_url,
          };
          this.pagination = res.data;
        }
        return res;
      } catch (err) {
        return err;
      }
    },

    clearLists() {
      this.lists = [];
      this.page = {};
      this.pagination = [];
    },

    async save(payload) {
      console.log("payload original: ", payload);
      try {
        let method = axios.post;
        let url = "/admin/reserve";

        if (this.temp.isEditing) {
          method = axios.put;
          url = `/admin/reserve/${this.temp.temp_id}`;
        }

        // Transformar los datos del formulario al formato que el backend espera
        const transformedData = this.transformFormData(payload.form);

        console.log("payload transformado: ", transformedData);

        const res = await method(url, transformedData);
        await this.fetchLists(payload.search);
        this.reset();
        return res;
      } catch (err) {
        throw err;
      }
    },
    transformFormData(formData) {
      // Extraer el día de la fecha en formato local (evitar problemas de zona horaria)
      const dateObj = new Date(formData.date);
      const year = dateObj.getFullYear();
      const month = String(dateObj.getMonth() + 1).padStart(2, "0");
      const day = String(dateObj.getDate()).padStart(2, "0");
      const dateString = `${year}-${month}-${day}`;

      // Extraer solo los IDs del array de mesas/taburetes
      const diningTableIds = formData.dining_table_id.map((item) => {
        return typeof item === "string" ? item : item.id;
      });

      console.log(formData.status);

      // Transformar los datos al formato esperado por el backend
      return {
        date: dateString,
        time: {
          hours: formData.time.time_obj.hours,
          minutes: formData.time.time_obj.minutes,
          seconds: formData.time.time_obj.seconds || 0,
        },
        duration_minutes: formData.duration_minutes,
        number_diners: formData.numberDiners,
        customer_id: formData.customer_id || null,
        customer_name: formData.name,
        customer_country_code: formData.country_code, // ← El código de país
        customer_phone: formData.phone, // ← Solo el número
        dining_table_id: diningTableIds,
        client_observation: formData.clientObservation,
        branch_id: formData.branch_id,
        status: formData.status || "pending", // Incluir status, por defecto 'pending' para creación
      };
    },
    edit(payload) {
      this.temp = {
        temp_id: payload.id,
        isEditing: true,
        originalStatus: payload.status,
      };
    },
    async destroy(payload) {
      try {
        const res = await axios.delete(`admin/reserve/${payload.id}`);
        await this.fetchLists(payload.search);
        return res;
      } catch (err) {
        return err;
      }
    },
    async fetchShow(payload) {
      try {
        const res = await axios.get(`admin/reserve/${payload}`);
        this.show = res.data;
        return res;
      } catch (err) {
        console.error("Error fetching reserve details:", err);
        throw err;
      }
    },

    reset() {
      this.temp = { temp_id: null, isEditing: false, originalStatus: null };
    },
    async export(payload) {
      try {
        let url = "admin/item/export";
        if (payload) {
          url = url + appService.requestHandler(payload);
        }
        const res = await axios.get(url, { responseType: "blob" });
        return res;
      } catch (err) {
        return err;
      }
    },
  },
});
