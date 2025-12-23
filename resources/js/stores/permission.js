import { defineStore } from 'pinia';
import axios from 'axios';

export const usePermissionStore = defineStore('permission', {
  // Estado: Equivalente a `state` en Vuex
  state: () => ({
    lists: [],
  }),

  // Getters: Equivalente a `getters` en Vuex
  getters: {
    // Si un getter simplemente devuelve una parte del estado,
    // puedes acceder directamente al estado en tus componentes (ej. `permissionStore.lists`).
    // Lo mantengo aquí por paridad con tu código original.
    getLists: (state) => state.lists,
  },

  // Acciones: Equivalente a `actions` y `mutations` en Vuex
  actions: {
    /**
     * Obtiene la lista de permisos para un ID dado (probablemente un ID de rol).
     * @param {string|number} payload El ID para el cual obtener los permisos.
     * @returns {Promise<any>}
     */
    async fetchLists(payload) {
      try {
        // La URL no usa appService.requestHandler, solo el payload directo
        const res = await axios.get(`admin/setting/permission/${payload}`);

        // La lógica de `payload.vuex` se maneja directamente
        if (typeof payload.vuex === 'undefined' || payload.vuex === true) {
          this.lists = res.data.data; // Modifica el estado directamente
        }
        return res; // Devuelve la respuesta si es necesario
      } catch (err) {
        return err; // Lanza el error para que sea manejado por el componente que llama
      }
    },

    /**
     * Guarda los permisos actualizados para un ID dado.
     * @param {object} payload Objeto que contiene `id` (ID del elemento) y `form` (los permisos a guardar).
     * @param {string|number} payload.id El ID del rol o entidad a la que pertenecen los permisos.
     * @param {object} payload.form El objeto de permisos a guardar.
     * @returns {Promise<any>}
     */
    async save(payload) {
      try {
        const res = await axios.put(`admin/setting/permission/${payload.id}`, { permissions: payload.form });
        return res;
      } catch (err) {
        return err;
      }
    },
  },
});