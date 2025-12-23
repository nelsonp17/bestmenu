import { defineStore } from "pinia";
import appService from "../services/appService";
import axios from "axios";

export const useKitchenStore = defineStore("kitchen", {
    state: () => ({
        lists: [],
        list_of_found: [],
        list_of_found_ids: [],
        list_of_missing_ids: [],
        page: {},
        pagination: [],
        //show_elem: {},

        company_id: null,
        current: null,
        elem_id: null,
        isEditing: false,
    }),
    actions: {
        // todos los tipos de comida del restaurante
        async fetchLists (params='') {
            let request = appService.requestHandler(params) || '';
            const res = await axios.get(`admin/administrations/kitchen/${request}`)

            const data = res.data;
            this.list_of_found = data.list_of_found;

            if(data.list_of_found_ids.length > 0){
                this.list_of_found_ids = data.list_of_found_ids;
            }
            if(data.list_of_missing_ids.length > 0){
                this.list_of_missing_ids = data.list_of_missing_ids;
            }

            this.lists = this.list_of_found.data;
            this.page = this.list_of_found
            this.pagination = {
                data: this.list_of_found.data,
                meta: {
                    'current_page': this.list_of_found.current_page,
                    'from': this.list_of_found.from,
                    'links': this.list_of_found.links,
                    'last_page': this.list_of_found.last_page,
                    'per_page': this.list_of_found.per_page,
                    'to': this.list_of_found.to,
                    'total': this.list_of_found.total,
                },
                links: this.list_of_found.links,
            };

            return res;
        },
        async save (data) {
            let res;
            res = await axios.post(`admin/administrations/kitchen/`, data.form)

            await this.fetchLists(data.search)
            return res;

        },
        async edit(isEditing, id) {
            this.isEditing = isEditing
            this.elem_id = id
        },
        async show(id) {
            const res = await axios.get(`admin/administrations/kitchen/show/${id}`)
            this.current = res.data.data;
            return res;
        },
        async reset () {
            this.isEditing = false;
            this.elem_id = null
        },
        async destroy (data) {
            const res = await axios.delete(`admin/administrations/kitchen/${data.id}`)
            await this.fetchLists(data.search)
            return res
        },

    }
});
