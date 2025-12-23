import { defineStore } from 'pinia';
import axios from 'axios'; // Asegúrate de que axios esté configurado globalmente si usas baseURL, etc.

export const useDaysOffStore = defineStore('daysOff', {
  // Estado: Equivalente a `state` en Vuex
  state: () => ({
    lists: [],
  }),

  // Getters: Equivalente a `getters` en Vuex
  getters: {
    // Si un getter simplemente devuelve una parte del estado, puedes acceder directamente al estado
    // en tus componentes y considerar si este getter es realmente necesario.
    // Lo mantengo aquí por paridad con tu código original.
    list: (state) => state.lists,
    listConverted: (state) => state.lists, // Este getter parece idéntico a 'list', revisa si necesitas alguna transformación aquí.
  },

  // Acciones: Equivalente a `actions` y `mutations` en Vuex
  actions: {
    /**
     * Obtiene la lista de días no laborables para una sucursal específica.
     * @param {string} branch El ID o nombre de la sucursal.
     */
    async fetchLists(branch) {
      try {
        const res = await axios.get(`admin/administrations/days-off/fechascierre/${branch}`);
        this.lists = res.data.data; // Modifica el estado directamente
        return res; // Devuelve la respuesta si es necesario
      } catch (err) {
        return err; // Lanza el error para que sea manejado por el componente que llama
      }
    },

    /**
     * Guarda una nueva fecha no laborable.
     * @param {object} obj Objeto que contiene el payload y la sucursal.
     * @param {object} obj.payload Los datos de la fecha a guardar.
     * @param {string} obj.branch El ID o nombre de la sucursal.
     */
    async save({ payload, branch }) {
      try {
        const res = await axios.post(`admin/administrations/days-off/${branch}`, payload);
        // Si después de guardar necesitas actualizar la lista, puedes llamar a fetchLists aquí:
        // await this.fetchLists(branch);
        return res;
      } catch (err) {
        return err;
      }
    },

    /**
     * Elimina una fecha no laborable.
     * @param {string} payload El ID de la fecha a eliminar (asumiendo que es un ID).
     */
    async destroy(payload) {
      try {
        // Tu URL indica `destroy_date/${payload}` y el segundo argumento es `payload`.
        // Si `payload` es el ID, esto está bien. Si es un objeto, revisa la URL.
        const res = await axios.post(`admin/administrations/days-off/destroy_date/${payload}`, payload);
        // Si después de eliminar necesitas actualizar la lista, puedes llamar a fetchLists aquí:
        // Por ejemplo, si tienes el ID de la sucursal disponible:
        // await this.fetchLists(this.currentBranchId); // Asume que tienes `currentBranchId` en el estado o que se pasa.
        return res;
      } catch (err) {
        return err;
      }
    },
  },
});