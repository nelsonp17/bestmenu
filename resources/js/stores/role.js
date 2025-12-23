import { defineStore } from "pinia";
import axios from "axios";
import appService from "../services/appService"; // Ajusta la ruta si es necesario

export const useRoleStore = defineStore("role", {
  // Estado: Equivalente a `state` en Vuex
  state: () => ({
    lists: [],
    page: {}, // Contiene `from`, `to`, `total`
    pagination: [], // Contiene todos los datos de paginación (links, etc.)
    show: {}, // Para mostrar un único elemento
    temp: {
      // Para manejar el estado de edición
      temp_id: null,
      isEditing: false,
    },
  }),

  // Getters: Equivalente a `getters` en Vuex
  getters: {
    // Si un getter simplemente devuelve una parte del estado, podrías acceder
    // directamente al estado en tus componentes (ej. `roleStore.lists`).
    // Los mantengo aquí por paridad con tu código original.
    getLists: (state) => state.lists,
    getPagination: (state) => state.pagination,
    getPage: (state) => state.page,
    getShow: (state) => state.show,
    getTemp: (state) => state.temp,
  },

  // Acciones: Equivalente a `actions` y `mutations` en Vuex
  actions: {
    /**
     * Obtiene la lista de roles con paginación y/o filtros.
     * @param {object} [payload] Objeto con parámetros de búsqueda y `vuex` flag.
     */
    async fetchLists(payload = {}) {
      try {
        let url = "admin/setting/role";
        if (payload) {
          url = url + appService.requestHandler(payload);
        }
        const res = await axios.get(url);

        // Asignar datos igual que en otros stores
        if (typeof payload?.vuex === "undefined" || payload?.vuex === true) {
          this.lists = res.data.data;
          this.page = res.data.meta; // Metadatos de paginación
          this.pagination = res.data; // Datos completos de paginación
        }

        return res;
      } catch (err) {
        return err;
      }
    },

    /**
     * Guarda o actualiza un rol.
     * @param {object} payload Objeto con `form` (datos del rol) y `search` (parámetros para refrescar la lista).
     */
    async save(payload) {
      try {
        let method = axios.post;
        let url = "/admin/setting/role";

        // Accediendo al estado de la store directamente con `this`
        if (this.temp.isEditing) {
          method = axios.put;
          url = `/admin/setting/role/${this.temp.temp_id}`;
        }

        const res = await method(url, payload.form);

        // Llamando a otra acción dentro de la misma store
        await this.fetchLists(payload.search);
        this.resetTemp(); // Llama a la acción `resetTemp`
        return res;
      } catch (err) {
        return err;
      }
    },

    /**
     * Establece un rol para edición.
     * @param {number|string} id El ID del rol a editar.
     */
    edit(id) {
      this.temp.temp_id = id;
      this.temp.isEditing = true;
    },

    /**
     * Elimina un rol.
     * @param {object} payload Objeto con `id` (ID del rol) y `search` (parámetros para refrescar la lista).
     */
    async destroy(payload) {
      try {
        const res = await axios.delete(`admin/setting/role/${payload.id}`);
        await this.fetchLists(payload.search); // Refresca la lista después de eliminar
        return res;
      } catch (err) {
        return err;
      }
    },

    /**
     * Obtiene los detalles de un rol específico.
     * @param {number|string} id El ID del rol a mostrar.
     */
    async fetchShow(id) {
      try {
        const res = await axios.get(`admin/setting/role/show/${id}`);
        this.show = res.data.data; // Actualiza el estado `show`
        return res;
      } catch (err) {
        return err;
      }
    },

    /**
     * Reinicia el estado `temp` de edición.
     */
    resetTemp() {
      // Renombrada de 'reset' para evitar conflictos con otras acciones si las hubiera
      this.temp.temp_id = null;
      this.temp.isEditing = false;
    },
  },
});
