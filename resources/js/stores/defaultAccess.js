import axios from "axios";
import { defineStore } from 'pinia';

export const useDefaultAccessStore = defineStore('defaultAccess', {
    state: () => ({
        show: [],
    }),

    getters: {
        getAccessData: (state) => state.show,
    },

    actions: {
        async fetchAccessData() {
            try {
                const res = await axios.get("admin/default-access");
                this.show = res.data.data; // Mutación directa del estado
                return res; // Puedes devolver la respuesta completa si es necesario
            } catch (err) {
                console.error("Error fetching default access data:", err);
                return err; // Propagar el error para que el componente lo maneje
            }
        },
        async saveOrUpdateAccessData(payload) {
            console.log("Payload para saveOrUpdate:", payload);
            try {
                const res = await axios.post("admin/default-access", payload);
                this.show = res.data.data; // Actualizar el estado con la nueva data
                return res;
            } catch (err) {
                console.error("Error saving or updating default access data:", err);
                return err;
            }
        },
    },
});
