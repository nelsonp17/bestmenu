import { defineStore } from "pinia";
import axios from "axios";

export const useTablesOrStoolsStore = defineStore("tablesOrStools", {
  state: () => ({
    list: [],
  }),
  actions: {
    async fetchLists(payload) {
      try {
        // Construir el body para el POST
        const body = {
          date: payload?.date || null,
          hour: payload?.hour || null,
          branch_id: payload?.branch_id || null,
          reserve_id: payload?.reserve_id || null,
        };

        // Agregar zones_id como array si existe
        if (payload?.zones_id) {
          const zonesId = Array.isArray(payload.zones_id)
            ? payload.zones_id
            : [payload.zones_id];
          body.zones_id = zonesId;
        }

        // Agregar zones_bars_id como array si existe (solo uno de los dos debe estar presente)
        if (payload?.zones_bars_id) {
          const zonesBarsId = Array.isArray(payload.zones_bars_id)
            ? payload.zones_bars_id
            : [payload.zones_bars_id];
          body.zones_bars_id = zonesBarsId;
        }

        const url = `admin/dining_table_free`;
        const res = await axios.post(url, body);

        // Guardar la respuesta en el estado
        if (typeof payload?.vuex === "undefined" || payload?.vuex === true) {
          // Validar que la respuesta sea un array
          if (Array.isArray(res.data)) {
            this.list = res.data;
          } else {
            this.list = [];
          }
        }
        return res;
      } catch (err) {
        console.error("Error fetching available tables:", err);
        return err;
      }
    },
  },
});
