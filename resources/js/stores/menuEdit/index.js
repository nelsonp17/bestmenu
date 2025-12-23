import { defineStore } from "pinia";
import axios from "axios";

export const useMenuEditStore = defineStore("menuEdit", {
    state: () => ({
        menuCategories: [],
        menuShow: {},
        includeStarter: 1,
        includeDrink: 1,
    }),
    actions: {
        async fetchMenuById(id) {
            try {
                const response = await axios.get(`admin/menu-food/show/${id}`);
                // Mapear el campo price a flat_price para consistencia con el frontend
                const menuData = {
                    ...response.data.data,
                    flat_price: response.data.data.price
                };
                this.menuShow = menuData;
                this.includeStarter = response.data.data.include_starter?.include || 1;
                this.includeDrink = response.data.data.include_drink?.include || 1;
                return response;
            } catch (err) {
                return err;
            }
        },

        async updateMenu(payload) {
            try {
                const res = await axios.put(
                    `admin/menu-food/${payload.id}`,
                    payload,
                );
                return res;
            } catch (err) {
                throw err;
            }
        },

        async changeImage(id, form) {
            try {
                return await axios.post(
                    `admin/menu-food/change-image/${id}`,
                    form,
                    {
                        headers: {
                            "Content-Type": "multipart/form-data",
                        },
                    },
                );
            } catch (err) {
                return err;
            }
        },

        async setMainImage() {
            try {
                const res = await axios.put(
                    `admin/menu-food/selected-image/${this.menuShow.id}`,
                );

                return res;
            } catch (err) {
                return err;
            }
        },

        async fetchMenuCategories() {
            try {
                const response = await axios.get(
                    "admin/administrations/menu-edit",
                );
                this.menuCategories = response.data.data;
                return response;
            } catch (err) {
                return err;
            }
        },

        async updateNameMenuCategory(payload) {
            try {
                return await axios.post(
                    `admin/administrations/menu-edit`,
                    payload,
                );
            } catch (err) {
                return err;
            }
        },
    },
});
