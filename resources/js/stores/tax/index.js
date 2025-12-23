import { defineStore } from "pinia";
import axios from "axios";

export const useTaxStore = defineStore("taxes", {
    state: () => ({
        taxes: [],
    }),
    getters: {
        allTaxes: (state) => state.taxes,
    },

    actions: {
        async fetchAllTaxes() {
            try {
                const response = await axios.get("admin/setting/tax");
                this.taxes = response.data.data;
                return response;
            } catch (err) {
                return err;
            }
        },

        // async updateNameMenuCategory(payload) {
        //     try {
        //         return await axios.post(
        //             `admin/administrations/menu-edit`,
        //             payload,
        //         );
        //     } catch (err) {
        //         return err;
        //     }
        // },
    },
});
