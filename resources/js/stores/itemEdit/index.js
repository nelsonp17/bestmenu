import { defineStore } from "pinia";
import axios from "axios";

export const useItemEditStore = defineStore("itemEdit", {
    state: () => ({
        itemCategories: [],
        itemShow: {},
    }),
    getters: {},
    actions: {
        async fetchItemById(id) {
            try {
                const response = await axios.get(`/admin/item/show/${id}`);
                this.itemShow = response.data.data;
                return this.itemShow;
            } catch (err) {
                return err;
            }
        },
        async updateItem(payload) {
            try {
                const res = await axios.put(`/admin/item/${payload.id}`, payload);
                return res;
            } catch (err) {
                throw err;
            }
        },
        async changeImage(id, form) {
            try {
                return await axios.post(
                    `/admin/item/change-image/${id}`,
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
            console.log(this.itemShow.id);

            try {
                const res = await axios.put(
                    `admin/item/selected-image/${this.itemShow.id}`,
                );

                return res;
            } catch (err) {
                return err;
            }
        },
    },
});
