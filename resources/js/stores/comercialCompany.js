import { defineStore } from 'pinia'
import axios from 'axios'

export const useComercialCompanyStore = defineStore('comercialCompany', {
    state: () => ({
        company: {}
    }),
    getters: {
        getCompany: (state) => state.company
    },
    actions: {
        async fetchCompany() {
            try {
                const res = await axios.get('admin/administrations/company');
                this.company = res.data.data;
                return res;
            } catch (err) {
                return err;
            }
        },
        async saveCompany(payload, id) {
            try {
                const res = await axios.put(`admin/administrations/company/${id}`, payload);
                this.company = payload;
                return res;
            } catch (err) {
                return err;
            }
        },
        setCompany(payload) {
            this.company = payload;
        }
    }
})
